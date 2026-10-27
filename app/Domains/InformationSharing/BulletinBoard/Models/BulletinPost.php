<?php

namespace App\Domains\InformationSharing\BulletinBoard\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BulletinPost extends Model
{
    protected $fillable = ['category_id', 'user_id', 'title', 'body', 'is_pinned'];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BulletinCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BulletinComment::class, 'post_id');
    }
}
