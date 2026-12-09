<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Dr. Rajesh Sharma',
                'email' => 'admin@icar.gov.in',
                'password' => Hash::make('Admin@12345'),
            ],
            [
                'name' => 'Dr. Rameshwar Rao',
                'email' => 'editor@icar.gov.in',
                'password' => Hash::make('Editor@12345'),
            ],
            [
                'name' => 'Dr. S. K. Gupta',
                'email' => 'reviewer@icar.gov.in',
                'password' => Hash::make('Reviewer@12345'),
            ],
            [
                'name' => 'Dr. Himanshu Pathak',
                'email' => 'publisher@icar.gov.in',
                'password' => Hash::make('Publisher@12345'),
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], $u);
        }
    }
}

