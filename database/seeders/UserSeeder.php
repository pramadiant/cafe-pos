<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@cafepos.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('AdminCafe123!'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Akun Kasir
        DB::table('users')->updateOrInsert(
            ['email' => 'kasir@cafepos.test'],
            [
                'name' => 'Kasir Cafe',
                'password' => Hash::make('KasirCafe123!'),
                'role' => 'cashier',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
