<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationMessage extends Model
{
    protected $fillable = [
        'application_id',
        'title',
        'message',
        'type',
        'response_deadline',
        'read_at',
        'email_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'response_deadline' => 'date',
            'read_at' => 'datetime',
            'email_sent_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
