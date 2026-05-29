<?php

namespace App\Providers;

use App\Models\Medicine;
use App\Policies\MedicinePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Medicine::class, MedicinePolicy::class);
    }
}
