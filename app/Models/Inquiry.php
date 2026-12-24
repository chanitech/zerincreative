<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'topic',
        'budget',
        'message',
        'consented_at',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
            'read_at' => 'datetime',
        ];
    }
}
