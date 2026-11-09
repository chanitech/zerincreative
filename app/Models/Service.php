<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'summary',
        'accent',
        'icon',
        'offerings',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'offerings' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
