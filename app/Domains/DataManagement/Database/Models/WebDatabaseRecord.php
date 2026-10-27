<?php

namespace App\Domains\DataManagement\Database\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebDatabaseRecord extends Model
{
    protected $fillable = ['database_id', 'data', 'created_by'];

    protected $casts = [
        'data' => 'array',
    ];

    public function database(): BelongsTo
    {
        return $this->belongsTo(WebDatabase::class, 'database_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
