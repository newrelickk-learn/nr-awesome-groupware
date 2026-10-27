<?php

namespace App\Domains\CalendarManagement\Policies;

use App\Domains\CalendarManagement\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function update(User $user, Event $event): bool
    {
        return $user->id === $event->user_id || $user->is_admin;
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->id === $event->user_id || $user->is_admin;
    }
}
