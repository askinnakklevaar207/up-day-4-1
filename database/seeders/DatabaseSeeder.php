<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'login' => 'Admin26',
            'password' => Hash::make('Demo20'),
            'full_name' => 'Администратор системы',
            'phone' => '+7 (000) 000-00-00',
            'email' => 'admin@uchus.rf',
            'role' => 'admin',
        ]);

        $courses = [
            ['title' => 'Охрана труда для руководителей', 'type' => 'Охрана труда', 'duration_hours' => 72, 'price' => 4500],
            ['title' => 'Охрана труда для специалистов', 'type' => 'Охрана труда', 'duration_hours' => 72, 'price' => 3500],
            ['title' => 'Повышение квалификации педагогов', 'type' => 'Повышение квалификации', 'duration_hours' => 108, 'price' => 5500],
            ['title' => 'Информационные системы и программирование', 'type' => 'Переподготовка', 'duration_hours' => 256, 'price' => 12000],
            ['title' => 'Веб-разработка на Laravel', 'type' => 'Переподготовка', 'duration_hours' => 144, 'price' => 8500],
            ['title' => 'Электробезопасность', 'type' => 'Охрана труда', 'duration_hours' => 72, 'price' => 4000],
        ];

        foreach ($courses as $c) {
            Course::create($c);
        }
    }
}