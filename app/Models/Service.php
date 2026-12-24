<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'intro',
        'summary',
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

    /**
     * "Think, Plan & Position" as shown on the services page: "Think · Plan · Position".
     */
    protected function tag(): Attribute
    {
        return Attribute::get(fn (): string => str_replace([', ', ' & '], ' · ', $this->tagline));
    }
}
