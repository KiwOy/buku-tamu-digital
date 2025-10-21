<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventPolicy
{
    use HandlesAuthorization;

    public function view(Admin $admin, Event $event)
    {
        return $admin->id === $event->admin_id;
    }

    public function update(Admin $admin, Event $event)
    {
        return $admin->id === $event->admin_id;
    }

    public function delete(Admin $admin, Event $event)
    {
        return $admin->id === $event->admin_id;
    }
}
