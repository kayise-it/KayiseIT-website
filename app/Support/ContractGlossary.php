<?php

namespace App\Support;

/**
 * Reads the Interpretation clause out of a rendered contract so the
 * document can show those meanings as a glossary. The contract HTML
 * itself is not changed.
 */
class ContractGlossary
{
    /**
     * @return array{heading: string, terms: list<array{term: string, meaning: string}>, notes: list<string>}|null
     */
    public static function fromHtml(string $html): ?array
    {
        if (! preg_match('/<section class="clause[^"]*">\s*<h3>([^<]*INTERPRETATION[^<]*)<\/h3>(.*?)<\/section>/si', $html, $section)) {
            return null;
        }

        $terms = [];
        if (preg_match_all('/<li>(.*?)<\/li>/si', $section[2], $items)) {
            foreach ($items[1] as $item) {
                $text = self::plain($item);
                if (preg_match('/^"([^"]+)"\s+means\s+(.+)$/u', $text, $parts)) {
                    $terms[] = [
                        'term' => $parts[1],
                        'meaning' => rtrim($parts[2], " \t;."),
                    ];
                } elseif ($text !== '') {
                    $terms[] = ['term' => '', 'meaning' => rtrim($text, " \t;.")];
                }
            }
        }

        if ($terms === []) {
            return null;
        }

        $notes = [];
        if (preg_match_all('/<p>(.*?)<\/p>/si', $section[2], $paragraphs)) {
            foreach ($paragraphs[1] as $paragraph) {
                $text = self::plain($paragraph);
                if ($text !== '' && ! str_starts_with($text, 'In this Agreement')) {
                    $notes[] = $text;
                }
            }
        }

        return [
            'heading' => self::plain($section[1]),
            'terms' => $terms,
            'notes' => $notes,
        ];
    }

    /**
     * Copy of the contract HTML for display. The cover and glossary already
     * carry the parties and clause 1, so those blocks are left out of the
     * pages that follow. The stored contract text is not modified.
     */
    public static function displayHtml(string $html): string
    {
        if (! self::fromHtml($html)) {
            return $html;
        }

        $html = preg_replace('/<header class="contract-header">.*?<\/header>/s', '', $html, 1) ?? $html;

        return preg_replace(
            '/<section class="clause[^"]*">\s*<h3>[^<]*INTERPRETATION[^<]*<\/h3>.*?<\/section>/si',
            '',
            $html,
            1
        ) ?? $html;
    }

    protected static function plain(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }
}
