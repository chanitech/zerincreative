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
        'message',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function topicLabel(): ?string
    {
        return $this->topic ? config('zarin.enquiry_topics.'.$this->topic, $this->topic) : null;
    }
}
