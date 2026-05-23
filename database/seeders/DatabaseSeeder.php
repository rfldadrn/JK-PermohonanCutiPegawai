<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            JenisCutiSeeder::class,
            HariLiburSeeder::class,
            RolePermissionSeeder::class,
            UserDemoSeeder::class,
            CutiQuotaSettingSeeder::class,
            RiwayatCutiSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('Database seeding completed successfully!');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('Aplikasi Cuti Pemkot Padang siap digunakan.');
        $this->command->info('Silakan login dengan akun demo yang telah dibuat.');
    }
}
