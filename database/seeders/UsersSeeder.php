<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            [
                'name' => 'Almira',
                'email' => 'almirarahma2004@gmail.com',
                'password' => bcrypt('123456'),
                'role' => 'guru'
            ],

            [
                'name' => 'Rahma',
                'email' => 'dailymiw@gmail.com',
                'password' => bcrypt('123456'),
                'role' => 'siswa'
            ],
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
