<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Task listing
    public function viewAny(User $user): bool
    {
        return $user->isTeamLead();
    }

    // Task detail
    public function view(User $user, Task $task): bool
    {
        return $user->isTeamLead();
    }

    // Create Task
    public function create(User $user): bool
    {
        return $user->isTeamLead();
    }

    // Update Task
    public function update(User $user, Task $task): bool
    {
        return $user->isTeamLead();
    }

    // Delete Task
    public function delete(User $user, Task $task): bool
    {
        return $user->isTeamLead();
    }

    // Review Task
    public function review(User $user): bool
    {
        return $user->isTeamLead();
    }

    // My Tasks
    public function myTasks(User $user): bool
    {
        return $user->isIntern();
    }
}