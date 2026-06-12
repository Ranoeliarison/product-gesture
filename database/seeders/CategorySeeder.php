<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Électronique',
            'Informatique',
            'Téléphonie',
            'Vêtements',
            'Alimentation',
            'Mobilier',
            'Sports & Loisirs',
            'Maison & Jardin',
        ];

        foreach ($categories as $name) {
            DB::table('categories')->insert([
                'name'       => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
