<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilisateur Super Admin
        $superAdminId = DB::table('users')->insertGetId([
            'nom' => 'System',
            'prenom' => 'Admin',
            'email' => 'admin@garagecenter.bi',
            'password' => Hash::make('password'),
            'is_superuser' => true,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Portefeuilles de la Plateforme (PLATFORM)
        DB::table('wallets')->insert([
            [
                'owner_type' => 'PLATFORM',
                'owner_id' => $superAdminId,
                'code' => 'REVENUE',
                'balance' => 1500000.00,
                'currency' => 'FBu',
                'status' => 'ACTIF',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'owner_type' => 'PLATFORM',
                'owner_id' => $superAdminId,
                'code' => 'ESCROW',
                'balance' => 500000.00,
                'currency' => 'FBu',
                'status' => 'ACTIF',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 3. Plans d'Abonnement
        $planStarter = DB::table('subscription_plans')->insertGetId([
            'nom' => 'Starter (Standard)',
            'type_periode' => 'mensuel',
            'duree_jours' => 30,
            'prix' => 150000.00,
            'description' => 'Pour petits garages indépendants',
            'actif' => true,
            'max_fournisseur' => 5,
            'max_pieces' => 200,
            'max_services' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $planPro = DB::table('subscription_plans')->insertGetId([
            'nom' => 'Pro Garage',
            'type_periode' => 'mensuel',
            'duree_jours' => 30,
            'prix' => 350000.00,
            'description' => 'Pour garages à fort volume avec gestion de stock',
            'actif' => true,
            'max_fournisseur' => 15,
            'max_pieces' => 1000,
            'max_services' => 50,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Garages et leurs Administrateurs
        $garagesData = [
            ['nom' => 'Garage Express Rohero', 'email' => 'rohero@garage.bi', 'phone' => '+257 22 22 10 01', 'plan' => $planPro],
            ['nom' => 'Auto Service Buyenzi', 'email' => 'buyenzi@garage.bi', 'phone' => '+257 22 22 20 02', 'plan' => $planStarter],
            ['nom' => 'Gihosha Auto Tech', 'email' => 'gihosha@garage.bi', 'phone' => '+257 22 22 30 03', 'plan' => $planPro],
        ];

        foreach ($garagesData as $g) {
            $garageId = DB::table('garages')->insertGetId([
                'nom' => $g['nom'],
                'email' => $g['email'],
                'telephone' => $g['phone'],
                'adresse' => 'Bujumbura, Burundi',
                'responsable' => 'Gérant ' . $g['nom'],
                'statut' => 'ACTIF',
                'date_activation' => now()->subMonths(1),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Utilisateur Admin du Garage
            $adminUser = DB::table('users')->insertGetId([
                'nom' => 'Admin',
                'prenom' => $g['nom'],
                'email' => 'admin.' . $g['email'],
                'password' => Hash::make('password'),
                'is_superuser' => false,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Association de l'Admin au garage
            DB::table('garage_users')->insert([
                'garage_id' => $garageId,
                'user_id' => $adminUser,
                'role' => 'ADMIN',
                'joined_at' => now(),
            ]);

            // Portefeuille du Garage
            DB::table('wallets')->insert([
                'owner_type' => 'GARAGE',
                'owner_id' => $adminUser, // lié à l'admin/garage
                'code' => 'GARAGE_' . $garageId,
                'balance' => 1000000.00,
                'currency' => 'FBu',
                'status' => 'ACTIF',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Abonnement du Garage
            $subId = DB::table('subscriptions')->insertGetId([
                'garage_id' => $garageId,
                'plan_id' => $g['plan'],
                'date_debut' => now()->subDays(10),
                'date_fin' => now()->addDays(20),
                'statut' => 'ACTIF',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Facture d'abonnement payée
            DB::table('subscription_invoices')->insert([
                'subscription_id' => $subId,
                'garage_id' => $garageId,
                'numero_facture' => 'SUB-INV-2026-00' . $garageId,
                'montant' => ($g['plan'] == $planPro) ? 350000.00 : 150000.00,
                'statut' => 'PAYEE',
                'date_emission' => now()->subDays(10),
                'date_paiement' => now()->subDays(10),
                'numero_recu' => 'REC-SUB-00' . $garageId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

