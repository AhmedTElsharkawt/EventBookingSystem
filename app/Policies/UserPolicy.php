<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Event $event)
    {
        return true;
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'organizer']);
    }

    public function update(User $user, Event $event)
    {
        return $user->id === $event->created_by || $user->role === 'admin';
    }

    public function delete(User $user, Event $event)
    {
        return $user->id === $event->created_by || $user->role === 'admin';
    }
}
