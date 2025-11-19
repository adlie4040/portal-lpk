<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider; // <- penting
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function register(): void
    {
        // kosong jika tidak perlu
    }

    public function boot(): void
    {
        $this->registerPolicies();

        // Jika kamu ingin menggunakan default permission helper dari package:
        // Permission::defaultPermissions(); // optional
    }
}
