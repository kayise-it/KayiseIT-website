<?php

namespace App\Models;

use App\Support\SlideTemplates;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;

class Carousel extends Model
{
    use HasFactory;

    public const REVIEW_AFTER_DAYS = 90;

    public const TIMED_DEFAULT_DAYS = 31;

    protected $table = 'carousels';

    protected $fillable = [
        'user_id',
        'title',
        'middletxt',
        'btmtxt',
        'image',
        'template',
        'link_type',
        'blog_id',
        'from_blog',
        'cta_url',
        'cta_label',
        'ends_at',
        'review_at',
    ];

    protected $casts = [
        'from_blog' => 'boolean',
        'ends_at' => 'datetime',
        'review_at' => 'datetime',
    ];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }

    public function templateKey(): string
    {
        $key = (string) ($this->template ?? '');

        return in_array($key, SlideTemplates::keys(), true)
            ? $key
            : SlideTemplates::CLASSIC;
    }

    public function linkType(): string
    {
        $type = (string) ($this->link_type ?? '');

        return in_array($type, ['none', 'services', 'blog', 'custom'], true)
            ? $type
            : 'services';
    }

    /**
     * A custom slide link may be a full http(s) address or a path on this site, such as /gallery.
     */
    public static function isSafeCustomUrl(?string $value): bool
    {
        $value = trim((string) $value);
        if ($value === '' || strlen($value) > 500 || preg_match('/\s/', $value)) {
            return false;
        }

        if (str_starts_with($value, '/')) {
            return ! str_starts_with($value, '//')
                && ! str_contains($value, '..')
                && ! str_contains($value, '\\')
                && (bool) preg_match('~^/[\w./?&=+%#:-]*$~', $value);
        }

        if (! filter_var($value, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    public function destinationUrl(): ?string
    {
        return match ($this->linkType()) {
            'none' => null,
            'blog' => $this->blog_id && Route::has('blogs.displayblog')
                ? route('blogs.displayblog', $this->blog_id)
                : null,
            'custom' => $this->cta_url ?: null,
            default => Route::has('services') ? route('services') : url('/services'),
        };
    }

    public function destinationLabel(): ?string
    {
        if (! $this->destinationUrl()) {
            return null;
        }

        if (filled($this->cta_label)) {
            return $this->cta_label;
        }

        return match ($this->linkType()) {
            'blog' => 'Read the story',
            'custom' => 'Learn more',
            'none' => null,
            default => 'Explore services',
        };
    }

    public function templateMeta(): array
    {
        return SlideTemplates::all()[$this->templateKey()];
    }

    public function isTimed(): bool
    {
        return $this->ends_at !== null;
    }

    public function isExpired(): bool
    {
        return $this->ends_at !== null && $this->ends_at->lte(now());
    }

    /**
     * Long-lasting slides stay on the homepage. This is only a reminder to check them.
     */
    public function reviewDue(): bool
    {
        if ($this->ends_at !== null) {
            return false;
        }

        if ($this->review_at) {
            return $this->review_at->lte(now());
        }

        if ($this->created_at === null) {
            return true;
        }

        return $this->created_at->lte(now()->subDays(self::REVIEW_AFTER_DAYS));
    }

    public function lifetimeLabel(): string
    {
        if ($this->isExpired()) {
            return 'Off the homepage · ended '.$this->ends_at->format('j M Y');
        }

        if ($this->isTimed()) {
            return 'On the homepage until '.$this->ends_at->format('j M Y');
        }

        if ($this->reviewDue()) {
            return 'Still on the homepage · review due';
        }

        if ($this->review_at) {
            return 'Long-lasting · review '.$this->review_at->format('j M Y');
        }

        return 'Long-lasting';
    }

    public function scopeVisibleOnSite($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
        });
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('ends_at')->where('ends_at', '<=', now());
    }

    public function scopeReviewDue($query)
    {
        $cutoff = now()->subDays(self::REVIEW_AFTER_DAYS);

        return $query->whereNull('ends_at')->where(function ($q) use ($cutoff) {
            $q->where(function ($inner) {
                $inner->whereNotNull('review_at')->where('review_at', '<=', now());
            })->orWhere(function ($inner) use ($cutoff) {
                $inner->whereNull('review_at')->where(function ($dates) use ($cutoff) {
                    $dates->whereNull('created_at')->orWhere('created_at', '<=', $cutoff);
                });
            });
        });
    }

    public function scopeAttentionFirst($query)
    {
        $now = now();
        $cutoff = now()->subDays(self::REVIEW_AFTER_DAYS);

        return $query->orderByRaw(
            'CASE
                WHEN ends_at IS NOT NULL AND ends_at <= ? THEN 0
                WHEN ends_at IS NULL AND ((review_at IS NOT NULL AND review_at <= ?) OR (review_at IS NULL AND (created_at IS NULL OR created_at <= ?))) THEN 1
                ELSE 2
            END',
            [$now, $now, $cutoff]
        );
    }
}
