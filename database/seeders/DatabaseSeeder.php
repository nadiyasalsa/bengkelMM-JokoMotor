<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo hanya untuk pengembangan
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $users = [
            [
                'name' => 'Admin Gudang',
                'username' => 'admin.gudang',
                'email' => 'gudang@mmjokomotor.test',
                'password' => Hash::make('gudang123'),
                'role' => 'admin_gudang',
            ],
            [
                'name' => 'Admin Bengkel',
                'username' => 'admin.bengkel',
                'email' => 'bengkel@mmjokomotor.test',
                'password' => Hash::make('bengkel123'),
                'role' => 'admin_bengkel',
            ],
            [
                'name' => 'Owner',
                'username' => 'owner',
                'email' => 'owner@mmjokomotor.test',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insertOrIgnore([
                ...$user,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
