<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            ServiceSeeder::class,
            AboutSeeder::class,
            PartnersSeeder::class,
            HomeSeeder::class,
            B2BSeeder::class,
        ]);

        //User::factory()->create([
          //  'name' => 'Test User',
            //'email' => 'test@example.com',
        //]);
        User::updateOrCreate(
            ['email' => 'e.fedyanina@comly.ru'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

    }
}
