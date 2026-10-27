<?php

namespace App\Domains\DataManagement\Database\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebDatabase extends Model
{
    protected $fillable = ['name', 'description', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fields(): HasMany
    {
        return $this->hasMany(WebDatabaseField::class, 'database_id')->orderBy('position');
    }

    public function records(): HasMany
    {
        return $this->hasMany(WebDatabaseRecord::class, 'database_id');
    }
}
