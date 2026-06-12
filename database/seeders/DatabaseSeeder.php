<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur
        DB::table('users')->insert([
            'name'              => 'Admin',
            'firstname'         => 'Super',
            'email'             => 'admin@product-app.fr',
            'email_verified_at' => now(),
            'password'          => Hash::make('admin1234'),
            'phone'             => '01 00 00 00 00',
            'adress'            => 'Siège social',
            'type'              => 'admin',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            ClientSeeder::class,
        ]);
    }
}
