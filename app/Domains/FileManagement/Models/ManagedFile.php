<?php

namespace App\Domains\FileManagement\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagedFile extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'folder_id',
        'user_id',
        'name',
        'original_name',
        'path',
        'mime_type',
        'size',
        'version',
        'parent_file_id',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(FileFolder::class, 'folder_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(self::class, 'parent_file_id');
    }
}
