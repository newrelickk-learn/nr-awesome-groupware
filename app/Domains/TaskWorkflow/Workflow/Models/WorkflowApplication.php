<?php

namespace App\Domains\TaskWorkflow\Workflow\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowApplication extends Model
{
    protected $fillable = [
        'template_id', 'applicant_id', 'approver_id',
        'status', 'form_data', 'comment', 'submitted_at',
    ];

    protected $casts = [
        'form_data'    => 'array',
        'submitted_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkflowTemplate::class, 'template_id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
