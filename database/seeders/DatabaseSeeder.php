<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@ruangstok.test'],
            [
                'name' => 'Alya Pratama',
                'password' => Hash::make('ruangstok123'),
            ],
        );

        $this->call(ProductSeeder::class);
    }
}
