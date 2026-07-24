<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \App\Models\Barang;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Fauzan Taslim',
            'email' => 'fauzan@gmail.com',
            'password' => bcrypt('password'),
        ]);

        User::factory(10)->create();

        Barang::factory(50)->create();
    }
}
