<?php

namespace App\Domains\Communication\Chat\Models;

use Illuminate\Database\Eloquent\Model;

class ChatGroupMember extends Model
{
    public $timestamps = false;

    protected $fillable = ['chat_group_id', 'user_id', 'last_read_at', 'joined_at'];

    protected $casts = [
        'last_read_at' => 'datetime',
        'joined_at' => 'datetime',
    ];
}
