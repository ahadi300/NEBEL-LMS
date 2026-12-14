<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nebel.com'],
            [
                'name' => 'NEBEL Super Admin',
                'password' => Hash::make('NebelAdmin@2026'),
                'role' => 'super_admin',
                'institution_id' => null,
            ]
        );
    }
}
