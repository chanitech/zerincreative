<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'slug',
        'discipline',
        'summary',
        'deliverables',
        'cover_image',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
