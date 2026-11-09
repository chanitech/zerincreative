<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Project extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'work_category_id',
        'title',
        'slug',
        'client',
        'discipline',
        'summary',
        'body',
        'deliverables',
        'cover_image',
        'gallery',
        'year',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'gallery' => 'array',
            'year' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WorkCategory::class, 'work_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Absolute URL of the cover image (paths are relative to /public).
     */
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): string => self::imageUrl($this->cover_image));
    }

    /**
     * Gallery images with their intrinsic size (used to lay out justified rows).
     *
     * @return Collection<int, array{src: string, alt: string, width: int, height: int, ratio: float}>
     */
    public function galleryImages(): Collection
    {
        $images = collect($this->gallery ?? []);

        if ($images->isEmpty()) {
            $images = collect([['src' => $this->cover_image]]);
        }

        return $images->map(function (array|string $image): array {
            $path = is_array($image) ? $image['src'] : $image;
            [$width, $height] = self::imageSize($path);

            return [
                'src' => self::imageUrl($path),
                'alt' => is_array($image) && ! empty($image['alt']) ? $image['alt'] : $this->title,
                'width' => $width,
                'height' => $height,
                'ratio' => round($width / max($height, 1), 4),
            ];
        });
    }

    public static function imageUrl(string $path): string
    {
        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset(ltrim($path, '/'));
    }

    /**
     * Intrinsic size of an image in /public (falls back to 4:3 for remote or missing files).
     *
     * @return array{0: int, 1: int}
     */
    public static function imageSize(string $path): array
    {
        static $cache = [];

        if (isset($cache[$path])) {
            return $cache[$path];
        }

        $file = public_path(ltrim($path, '/'));
        $size = ! Str::startsWith($path, ['http://', 'https://']) && is_file($file) ? @getimagesize($file) : false;

        return $cache[$path] = $size ? [(int) $size[0], (int) $size[1]] : [1200, 900];
    }
}
