<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\JobListing;
use App\Policies\ApplicationPolicy;
use App\Policies\JobListingPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        JobListing::class => JobListingPolicy::class,
        Application::class => ApplicationPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}

// <?php

// namespace App\Providers;

// use App\Models\Application;
// use App\Models\JobListing;
// use App\Policies\ApplicationPolicy;
// use App\Policies\JobListingPolicy;
// use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

// class AuthServiceProvider extends ServiceProvider
// {
//     protected $policies = [
//         JobListing::class => JobListingPolicy::class,
//         Application::class => ApplicationPolicy::class,
//     ];

//     public function boot(): void
//     {
//         $this->registerPolicies();
//     }
// }