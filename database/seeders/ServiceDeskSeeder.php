<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceDeskSeeder extends Seeder
{
    public function run(): void
    {
        // Rôles de départ (l'administrateur peut en ajouter d'autres)
        $roles = [
            ['name' => 'Administrateur', 'description' => 'Gère les utilisateurs, les rôles et le paramétrage', 'scope' => 'Toutes les rubriques et tous les tickets', 'is_admin' => true, 'handles_tickets' => false],
            ['name' => 'Demandeur', 'description' => 'Déclare et suit ses propres tickets', 'scope' => 'Mes demandes', 'is_admin' => false, 'handles_tickets' => false],
            ['name' => 'Ingénieur réseau', 'description' => 'Traite les tickets réseau et télécom', 'scope' => 'Réseau et télécom', 'is_admin' => false, 'handles_tickets' => true],
            ['name' => 'Ingénieur système', 'description' => 'Traite les tickets système', 'scope' => 'Système', 'is_admin' => false, 'handles_tickets' => true],
            ['name' => 'Ingénieur développement', 'description' => 'Traite les tickets développement', 'scope' => 'Développement', 'is_admin' => false, 'handles_tickets' => true],
        ];
        foreach ($roles as $r) {
            Role::create($r);
        }

        // Catégories et types d'incidents
        $data = [
            'Système' => ['Écran', 'Carte graphique', 'Le PC ne démarre pas', 'Système d\'exploitation', 'Imprimante'],
            'Développement' => ['Bug applicatif', 'Déploiement', 'Accès au dépôt', 'Base de données'],
            'Réseau et télécom' => ['Pas d\'accès internet', 'Wi-Fi', 'Téléphone', 'VPN'],
            'Non spécifié' => ['Autre'],
        ];
        foreach ($data as $cat => $types) {
            $c = Category::create(['name' => $cat]);
            foreach ($types as $t) {
                $c->incidentTypes()->create(['name' => $t]);
            }
        }

        // Utilisateurs (mot de passe : "password")
        $users = [
            ['S0001', 'Admin', 'Admin', 'admin@test.com', 'Administrateur', []],
            ['S0002', 'Demandeur', 'Test', 'demandeur@test.com', 'Demandeur', []],
            ['S0003', 'Réseau', 'Ingénieur', 'reseau@test.com', 'Ingénieur réseau', ['Réseau et télécom']],
            ['S0004', 'Système', 'Ingénieur', 'systeme@test.com', 'Ingénieur système', ['Système']],
            ['S0005', 'Dév', 'Ingénieur', 'dev@test.com', 'Ingénieur développement', ['Développement']],
        ];
        foreach ($users as [$sona, $last, $first, $email, $roleName, $cats]) {
            $user = User::create([
                'sona' => $sona,
                'last_name' => $last,
                'first_name' => $first,
                'email' => $email,
                'password' => 'password',
                'role_id' => Role::where('name', $roleName)->value('id'),
            ]);
            $user->categories()->sync(Category::whereIn('name', $cats)->pluck('id'));
        }
    }
}