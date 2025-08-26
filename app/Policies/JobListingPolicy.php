<?php

namespace App\Policies;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobListingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\JobListing  $jobListing
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, JobListing $jobListing)
    {
        return $user->id === $jobListing->user_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\JobListing  $jobListing
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, JobListing $jobListing)
    {
        return $user->id === $jobListing->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\JobListing  $jobListing
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, JobListing $jobListing)
    {
        return $user->id === $jobListing->user_id;
    }
}
