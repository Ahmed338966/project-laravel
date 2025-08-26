<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApplicationPolicy
{
    use HandlesAuthorization;

    public function update(User $user, Application $application)
    {
        // Allow update if user owns the job listing
        return $user->id === $application->jobListing->user_id;
    }
}