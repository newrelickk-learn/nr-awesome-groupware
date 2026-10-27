<?php

namespace App\Domains\VisualCollaboration\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisualBoard extends Model
{
    protected $fillable = ['name', 'user_id', 'template'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nodes(): HasMany
    {
        return $this->hasMany(VisualNode::class, 'board_id');
    }

    public function edges(): HasMany
    {
        return $this->hasMany(VisualEdge::class, 'board_id');
    }
}
