<?php

namespace App\Domains\InformationSharing\FileSharing\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SharedFile extends Model
{
    protected $fillable = [
        'user_id', 'name', 'path', 'size', 'token',
        'is_public', 'password', 'expires_at',
    ];

    protected $casts = [
        'is_public'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
