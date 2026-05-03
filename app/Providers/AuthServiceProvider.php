<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\PermohonanCuti;
use App\Models\Pegawai;
use App\Policies\PermohonanCutiPolicy;
use App\Policies\PegawaiPolicy;
use App\Policies\LaporanPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        PermohonanCuti::class => PermohonanCutiPolicy::class,
        Pegawai::class => PegawaiPolicy::class,
        // LaporanPolicy tidak memerlukan model mapping
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Additional gates or policies can be defined here
    }
}
