<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin294'],
            [
                'name' => 'Rizky Rocha',
                'email' => 'rizkycha@gmail.com',
                'password' => Hash::make('Admin12345'),
            ]
        );

        $this->call([
            EventSeeder::class,
        ]);
    }
}