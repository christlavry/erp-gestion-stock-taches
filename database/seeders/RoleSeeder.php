<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Utilisateur',
                'slug' => 'user',
                'description' => 'Utilisateur standard avec accès limité'
            ],
            [
                'name' => 'Magasinier',
                'slug' => 'storekeeper',
                'description' => 'Gestion des stocks et inventaires'
            ],
            [
                'name' => 'Ressources Humaines',
                'slug' => 'rh',
                'description' => 'Gestion du personnel et des employés'
            ],
            [
                'name' => 'Administrateur',
                'slug' => 'admin',
                'description' => 'Accès complet au système'
            ],
            [
                'name' => 'Comptable',
                'slug' => 'comptable',
                'description' => 'Gestion financière et comptable'
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}