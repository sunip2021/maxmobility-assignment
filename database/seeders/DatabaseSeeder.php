<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(2)->create();
       
        User::factory()->create([
            'name' => 'Sunip',
            'email' => 'shazrachoudhury2015@gmail.com',
            'password'=>Hash::make(123)
        ]);
         Post::factory(5)->create();
         $this->call(RoleSeeder::class);
    }
}
