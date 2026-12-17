<?php

namespace App\Policies;

use App\Models\Jiri;
use App\Models\User;

class JiriPolicy
{
    public function view(User $user, Jiri $jiri): bool
    {
        return $user->id === $jiri->user_id;
    }

    public function update(User $user, Jiri $jiri): bool
    {
        return $user->id === $jiri->user_id;
    }

    public function delete(User $user, Jiri $jiri): bool
    {
        return $user->id === $jiri->user_id;
    }
}
