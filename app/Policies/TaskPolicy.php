<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return true;
    }

    public function update(User $user, Task $task): bool
    {
        // tik kūrėjas gali redaguoti
        return $user->id === $task->creator_id;
    }

    public function delete(User $user, Task $task): bool
    {
        // tik kūrėjas gali trinti
        return $user->id === $task->creator_id;
    }
}
