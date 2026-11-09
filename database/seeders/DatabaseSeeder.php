<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        // User::factory(10)->create();
            $this->call([
                ProjectSeeder::class,
            ]);
        User::factory()->create([
            'name' => 'admin',
            'email' => 'cella@example.com',
            'password' => Hash::make('2806'),
        ]);

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}
