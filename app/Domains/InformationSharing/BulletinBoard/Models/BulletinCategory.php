<?php

namespace App\Domains\InformationSharing\BulletinBoard\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BulletinCategory extends Model
{
    protected $fillable = ['name', 'description'];

    public function posts(): HasMany
    {
        return $this->hasMany(BulletinPost::class, 'category_id');
    }
}
