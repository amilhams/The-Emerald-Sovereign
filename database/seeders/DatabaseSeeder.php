<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Front Desk Receptionist',
            'email' => 'resepsionis',
            'password' => bcrypt('resepsionis123'),
            'role' => 'receptionist',
        ]);
        \App\Models\Room::create([
            'name' => 'The Canopy Suite',
            'capacity' => 2,
            'price' => 1500000,
            'stock' => 5,
            'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCuYVkqlw8kStVrq3lTcrNiq29Xo0e39RzpR8qnfivoMQ0KYq3KWkcMniaR5FvsKl_vwvJidF6w3cRtf0IE5G7R1TKf8EU12ke1Tcy49eUapE997vfIEHrYJ3yMVr-y6FborRYdZ0y-vbroKz-q3k-_bePhZKJvo8SKmNk_i6tSJEZqFV7QTMAPPnAcBF8Z93roHe181EuIS93BXv8MlQWafze52Kk1zTpyuWHVSLprND6MsgXtvkoF2YOklhUkeUfFfDj71mP5kq8',
        ]);

        \App\Models\Room::create([
            'name' => 'The Obsidian Den',
            'capacity' => 3,
            'price' => 2200000,
            'stock' => 3,
            'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZNWtVjwiUQDgwqVE-6aMBLYLbQv6i5N5y7bC5SajqSjHPzt8UJUqbZ8a-gWqAWR8g_8W19q3Tb8vm9vTyl2baTsDYhs1OpShC87JDkEokiOZQ7AyY90B41aIYAEzvLF6z2z2frRWdRJ68lH4cFcwWR2DxUHDLoj8q39x1M9svjMhA7z4_vaC-ITOIKKIg4EnKunc2wSw5ZmKFdEwjFVMISwA5WGYZtUjiRumjSg47NvTkcEUsoOx_JClHtb9Nkq0vXq8eibQ8CI0',
        ]);
    }
}
