<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder {
    public function run(): void {
        DB::table('categories')->insert([
            [
                'name' => 'Work',
                'description' => 'Work-related tasks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Personal',
                'description' => 'Personal development tasks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Project',
                'description' => 'Project management tasks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Meeting',
                'description' => 'Meeting and presentation tasks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Learning',
                'description' => 'Learning and skill development',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shopping',
                'description' => 'Shopping and errands',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}