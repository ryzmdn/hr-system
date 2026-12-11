<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'System Administrator', 'email' => 'admin@enterprise.co.id', 'role' => 'super_admin'],
            ['name' => 'Ratna Sari Dewi', 'email' => 'hr.director@enterprise.co.id', 'role' => 'hr_admin'],
            ['name' => 'Hendra Gunawan', 'email' => 'finance.manager@enterprise.co.id', 'role' => 'finance_admin'],
            ['name' => 'Dian Pratama', 'email' => 'tech.lead@enterprise.co.id', 'role' => 'dept_manager'],
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@enterprise.co.id', 'role' => 'employee'],
            ['name' => 'Siti Aminah', 'email' => 'siti.aminah@enterprise.co.id', 'role' => 'employee'],
        ];

        foreach ($users as $data) {
            $role = Role::where('code', $data['role'])->firstOrFail();
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                ]
            );

            $user->roles()->sync([$role->id]);
        }
    }
}
