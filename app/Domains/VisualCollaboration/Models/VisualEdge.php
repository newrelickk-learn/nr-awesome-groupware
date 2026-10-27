<?php

namespace App\Domains\VisualCollaboration\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisualEdge extends Model
{
    protected $fillable = ['board_id', 'source_node_id', 'target_node_id', 'label'];

    public function board(): BelongsTo
    {
        return $this->belongsTo(VisualBoard::class, 'board_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(VisualNode::class, 'source_node_id');
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(VisualNode::class, 'target_node_id');
    }
}
