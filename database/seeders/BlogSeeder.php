<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // Get all existing register IDs
        $registerIds = DB::table('register')->pluck('id')->toArray();

        // If no users exist, create one to avoid FK error
        if (empty($registerIds)) {
            $newUserId = DB::table('register')->insertGetId([
                'name' => 'Default User',
                'email' => 'defaultuser@example.com',
                'password' => bcrypt('password'),
            ]);
            $registerIds[] = $newUserId;
        }

        // Create 200 blogs
        for ($i = 1; $i <= 200; $i++) {
            Blog::create([
                'register_id' => $faker->randomElement($registerIds),
                'title'       => $faker->sentence(6),
                'content'     => $faker->paragraph(5),
                'image'       => 'default.jpg', // Change to your default image
            ]);
        }
    }
}
