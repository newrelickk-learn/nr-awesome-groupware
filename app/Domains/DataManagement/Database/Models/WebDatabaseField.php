<?php

namespace App\Domains\DataManagement\Database\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebDatabaseField extends Model
{
    protected $fillable = ['database_id', 'name', 'label', 'type', 'options', 'required', 'position'];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
    ];

    public function database(): BelongsTo
    {
        return $this->belongsTo(WebDatabase::class, 'database_id');
    }
}
