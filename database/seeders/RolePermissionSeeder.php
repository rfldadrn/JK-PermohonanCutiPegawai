<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed roles dan permissions untuk aplikasi cuti
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat permissions
        $permissions = [
            // Permohonan Cuti
            'create-permohonan',
            'view-permohonan',
            'edit-permohonan',
            'delete-permohonan',
            
            // Approval
            'approve-as-atasan',
            'approve-as-pejabat',
            
            // Admin
            'manage-pegawai',
            'manage-jenis-cuti',
            'manage-hari-libur',
            'manage-quota-cuti',
            'cetak-surat-cuti',
            'view-all-permohonan',
            'view-laporan',
            'export-laporan',
            
            // Super Admin
            'manage-users',
            'manage-roles',
            'sync-siasn',
            'system-settings',
        ];


        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Buat roles dan assign permissions

        // Role: Pegawai
        $rolePegawai = Role::updateOrCreate(
            ['name' => 'pegawai', 'guard_name' => 'web'],
            ['name' => 'pegawai', 'guard_name' => 'web']
        );
        $rolePegawai->givePermissionTo([
            'create-permohonan',
            'view-permohonan',
            'edit-permohonan',
            'delete-permohonan',
        ]);

        // Role: Atasan
        $roleAtasan = Role::updateOrCreate(
            ['name' => 'atasan', 'guard_name' => 'web'],
            ['name' => 'atasan', 'guard_name' => 'web']
        );
        $roleAtasan->givePermissionTo([
            'create-permohonan',
            'view-permohonan',
            'edit-permohonan',
            'delete-permohonan',
            'approve-as-atasan',
        ]);

        // Role: Pejabat
        $rolePejabat = Role::updateOrCreate(
            ['name' => 'pejabat', 'guard_name' => 'web'],
            ['name' => 'pejabat', 'guard_name' => 'web']
        );
        $rolePejabat->givePermissionTo([
            'create-permohonan',
            'view-permohonan',
            'edit-permohonan',
            'delete-permohonan',
            'approve-as-pejabat',
        ]);

        // Role: Admin
        $roleAdmin = Role::updateOrCreate(
            ['name' => 'admin', 'guard_name' => 'web'],
            ['name' => 'admin', 'guard_name' => 'web']
        );
        $roleAdmin->givePermissionTo([
            'manage-pegawai',
            'manage-jenis-cuti',
            'manage-hari-libur',
            'manage-quota-cuti',
            'cetak-surat-cuti',
            'view-all-permohonan',
            'view-laporan',
            'export-laporan',
        ]);

        // Role: Super Admin
        $roleSuperAdmin = Role::updateOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'web'],
            ['name' => 'super-admin', 'guard_name' => 'web']
        );
        $roleSuperAdmin->givePermissionTo(Permission::all());
    }
}
