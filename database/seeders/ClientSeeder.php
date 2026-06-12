<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Dupont',    'firstname' => 'Jean',      'email' => 'jean.dupont@email.fr',      'phone' => '06 12 34 56 78', 'adress' => '12 rue de la Paix, 75001 Paris'],
            ['name' => 'Martin',    'firstname' => 'Sophie',    'email' => 'sophie.martin@email.fr',    'phone' => '06 23 45 67 89', 'adress' => '5 avenue Victor Hugo, 69001 Lyon'],
            ['name' => 'Bernard',   'firstname' => 'Pierre',    'email' => 'pierre.bernard@email.fr',   'phone' => '07 34 56 78 90', 'adress' => '8 boulevard Gambetta, 33000 Bordeaux'],
            ['name' => 'Petit',     'firstname' => 'Marie',     'email' => 'marie.petit@email.fr',      'phone' => '06 45 67 89 01', 'adress' => '20 rue du Faubourg, 31000 Toulouse'],
            ['name' => 'Robert',    'firstname' => 'Luc',       'email' => 'luc.robert@email.fr',       'phone' => '07 56 78 90 12', 'adress' => '3 impasse des Lilas, 13001 Marseille'],
            ['name' => 'Leroy',     'firstname' => 'Camille',   'email' => 'camille.leroy@email.fr',    'phone' => '06 67 89 01 23', 'adress' => '45 rue Nationale, 59000 Lille'],
            ['name' => 'Moreau',    'firstname' => 'Thomas',    'email' => 'thomas.moreau@email.fr',    'phone' => '07 78 90 12 34', 'adress' => '17 allée des Roses, 67000 Strasbourg'],
            ['name' => 'Simon',     'firstname' => 'Julie',     'email' => 'julie.simon@email.fr',      'phone' => '06 89 01 23 45', 'adress' => '9 rue des Écoles, 44000 Nantes'],
            ['name' => 'Laurent',   'firstname' => 'Antoine',   'email' => 'antoine.laurent@email.fr',  'phone' => '07 90 12 34 56', 'adress' => '2 place Bellecour, 69002 Lyon'],
            ['name' => 'Lefebvre',  'firstname' => 'Clara',     'email' => 'clara.lefebvre@email.fr',   'phone' => '06 01 23 45 67', 'adress' => '30 rue de la République, 38000 Grenoble'],
            ['name' => 'Michel',    'firstname' => 'Alexis',    'email' => 'alexis.michel@email.fr',    'phone' => '07 12 34 56 79', 'adress' => '14 avenue Foch, 06000 Nice'],
            ['name' => 'Garcia',    'firstname' => 'Isabelle',  'email' => 'isabelle.garcia@email.fr',  'phone' => '06 23 45 67 80', 'adress' => '7 rue des Capucins, 34000 Montpellier'],
            ['name' => 'David',     'firstname' => 'Nicolas',   'email' => 'nicolas.david@email.fr',    'phone' => '07 34 56 78 91', 'adress' => '22 boulevard de la Liberté, 76000 Rouen'],
            ['name' => 'Bertrand',  'firstname' => 'Émilie',    'email' => 'emilie.bertrand@email.fr',  'phone' => '06 45 67 89 02', 'adress' => '11 rue du Commerce, 37000 Tours'],
            ['name' => 'Roux',      'firstname' => 'Maxime',    'email' => 'maxime.roux@email.fr',      'phone' => '07 56 78 90 13', 'adress' => '6 rue des Fleurs, 21000 Dijon'],
        ];

        foreach ($clients as $client) {
            DB::table('users')->insert([
                'name'              => $client['name'],
                'firstname'         => $client['firstname'],
                'email'             => $client['email'],
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'phone'             => $client['phone'],
                'adress'            => $client['adress'],
                'type'              => 'client',
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
