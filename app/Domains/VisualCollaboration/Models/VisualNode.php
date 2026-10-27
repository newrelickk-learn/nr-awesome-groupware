<?php

namespace App\Domains\VisualCollaboration\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisualNode extends Model
{
    protected $fillable = ['board_id', 'type', 'content', 'color', 'x', 'y', 'width', 'height'];

    public function board(): BelongsTo
    {
        return $this->belongsTo(VisualBoard::class, 'board_id');
    }
}
