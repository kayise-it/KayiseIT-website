<?php

namespace App\Support;

/**
 * Keeps the UI/UX guidebooks in step with reusable interface components.
 * A local request rewrites the marked block when a pattern is added or a new component file appears.
 */
class UiUxGuide
{
    public const START = '<!-- ui-ux-guide:patterns:start -->';

    public const END = '<!-- ui-ux-guide:patterns:end -->';

    /**
     * Canonical patterns. Add a row here when a reusable component should be the way the product works.
     *
     * @return list<array{component: string, name: string, use: string, rule: string}>
     */
    public static function patterns(): array
    {
        return [
            [
                'component' => 'phone-input',
                'name' => 'Phone',
                'use' => '<x-phone-input name="phone" :value="$phone" />',
                'rule' => 'Country code plus national number on every phone, cell, telephone, fax, and WhatsApp field. Default +27. The form still posts one international value such as +27 821234567. Do not use a plain tel input.',
            ],
            [
                'component' => 'ki-dropdown',
                'name' => 'Dropdown',
                'use' => '<x-ki-dropdown name="country" :options="$options" searchable />',
                'rule' => 'White panel, ink text, selected row in brand blue. Turn search on for long lists such as countries. The scrollbar shows only the thumb, coloured with var(--ki-blue) from brand settings. Do not use a browser datalist.',
            ],
            [
                'component' => 'quote-request',
                'name' => 'Quote request',
                'use' => '<x-quote-request :service-id="$service->service_id" :service-name="$service->name" />',
                'rule' => 'Service and package requests open this form on the same page. Buttons use data-quote-request. The visitor is not sent to the contact page. The form includes a WhatsApp icon button (ki-icon-btn ki-icon-btn--whatsapp) that opens wa.me with the service named and glows green on hover. Copy stays: Tell us what you need and we will get back to you today.',
            ],
            [
                'component' => 'ki-feature-card',
                'name' => 'Feature card',
                'use' => '<x-ki-feature-card :title="$title" :items="$items">…</x-ki-feature-card>',
                'rule' => 'Public offer card. Put actions in the footer slot. A quote button on the card must use data-quote-request, not a link to the contact page.',
            ],
            [
                'component' => 'ki-space-graph-card',
                'name' => 'Space graph card',
                'use' => '<x-ki-space-graph-card />',
                'rule' => 'Template the space canvas clones for each line. Do not rebuild the card markup in the page.',
            ],
            [
                'component' => 'ki-perspective-grid',
                'name' => 'Perspective grid',
                'use' => '<x-ki-perspective-grid />',
                'rule' => 'One-point perspective guide. Draw it through KiPerspectiveGrid in resources/js/ki-perspective-grid.js. toggleGrid(), toggleLines(), and toggleAnimationLines() turn the depth rectangles, the vanishing lines, and the card paths on and off.',
            ],
        ];
    }

    /**
     * Component files that match the design-system names but have no pattern row yet.
     *
     * @return list<string>
     */
    public static function pending(): array
    {
        $known = array_column(self::patterns(), 'component');
        $found = [];

        foreach (self::componentDirectories() as $directory) {
            foreach (glob($directory.'/{ki-*,phone-input,quote-request}.blade.php', GLOB_BRACE) ?: [] as $file) {
                $name = basename($file, '.blade.php');
                if (! in_array($name, $known, true)) {
                    $found[$name] = $name;
                }
            }
        }

        $pending = array_values($found);
        sort($pending);

        return $pending;
    }

    public static function markdown(): string
    {
        $rows = [];
        foreach (self::patterns() as $pattern) {
            $rows[] = '| '.self::cell($pattern['name'])
                .' | `'.str_replace('|', '\\|', $pattern['use']).'`'
                .' | '.self::cell($pattern['rule']).' |';
        }

        $pendingRows = self::pending() === []
            ? "| — | Every matching component has a pattern row. |\n"
            : implode("\n", array_map(function (string $name) {
                return '| `'.$name.'` | Add a row in `App\\Support\\UiUxGuide::patterns()`, then load any local page. |';
            }, self::pending()))."\n";

        return self::START."\n"
            ."### Living patterns\n\n"
            ."This block is written by `App\\Support\\UiUxGuide` on the next local page load when `patterns()` changes or a new `ki-*`, phone, or quote component file appears. Edit the PHP catalog, not this block.\n\n"
            ."| Pattern | Use | Rule |\n"
            ."|---|---|---|\n"
            .implode("\n", $rows)."\n\n"
            ."### Patterns that still need a line\n\n"
            ."| Component | What to do |\n"
            ."|---|---|\n"
            .$pendingRows
            .self::END."\n";
    }

    /**
     * Rewrite the marked block in each guidebook. Returns the files that changed.
     *
     * @return list<string>
     */
    public static function syncIfStale(): array
    {
        $block = self::markdown();
        $changed = [];

        foreach (self::guideFiles() as $path) {
            $original = (string) file_get_contents($path);
            $updated = self::splice($original, $block);
            if ($updated !== $original) {
                file_put_contents($path, $updated);
                $changed[] = $path;
            }
        }

        return $changed;
    }

    public static function splice(string $document, string $block): string
    {
        $start = strpos($document, self::START);
        $end = strpos($document, self::END);

        if ($start !== false && $end !== false && $end > $start) {
            $end += strlen(self::END);
            $after = $end < strlen($document) ? substr($document, $end) : '';

            return substr($document, 0, $start).rtrim($block)."\n\n".ltrim($after);
        }

        $changelog = strpos($document, '## 14. Change log');
        if ($changelog === false) {
            $changelog = strpos($document, '## 8. Change log');
        }

        if ($changelog === false) {
            return rtrim($document)."\n\n".$block;
        }

        return substr($document, 0, $changelog).$block."\n".substr($document, $changelog);
    }

    /**
     * @return list<string>
     */
    public static function guideFiles(): array
    {
        $files = [];
        foreach ([base_path('docs'), base_path('public/docs')] as $directory) {
            if (! is_dir($directory)) {
                continue;
            }
            foreach (['UI_UX_GUIDEBOOK.md', '_GUIDEBOOK.md'] as $name) {
                $path = $directory.'/'.$name;
                if (is_file($path)) {
                    $files[$path] = $path;
                }
            }
        }

        return array_values($files);
    }

    /**
     * @return list<string>
     */
    private static function componentDirectories(): array
    {
        $directories = [];
        foreach ([resource_path('views/components'), base_path('public/resources/views/components')] as $directory) {
            if (is_dir($directory)) {
                $directories[$directory] = $directory;
            }
        }

        return array_values($directories);
    }

    private static function cell(string $text): string
    {
        $text = preg_replace('/\s+/', ' ', trim($text)) ?? '';

        return str_replace('|', '\\|', $text);
    }
}
