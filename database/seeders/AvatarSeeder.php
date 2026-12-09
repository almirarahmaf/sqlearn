<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Avatar;

class AvatarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $avatars = [
        [
            'name' => 'Avatar 1',
            'image_path' => 'assets/images/avatars/avatar-1.jpg',
        ],
        [
            'name' => 'Avatar 2',
            'image_path' => 'assets/images/avatars/avatar-2.jpg',
        ],
        [
            'name' => 'Avatar 3',
            'image_path' => 'assets/images/avatars/avatar-3.jpg',
        ],
        [
            'name' => 'Avatar 4',
            'image_path' => 'assets/images/avatars/avatar-4.jpg',
        ],
    ];

    foreach ($avatars as $avatar) {
        Avatar::updateOrCreate(
            ['name' => $avatar['name']],
            ['image_path' => $avatar['image_path']]
         );
    }
}
}
