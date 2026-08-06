<?php

namespace Database\Seeders;

use App\Models\Garage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $garage = Garage::first();

        // 1. Création de 6 Clients et de leurs Portefeuilles ---
        $clientsData = [
            ['nom' => 'Nkurunziza', 'prenom' => 'Jean', 'email' => 'jean.n@gmail.com', 'phone' => '+257 79 100 001', 'balance' => 850000.00],
            ['nom' => 'Iradukunda', 'prenom' => 'Marie', 'email' => 'marie.i@gmail.com', 'phone' => '+257 79 100 002', 'balance' => 1200000.00],
            ['nom' => 'Mugisha', 'prenom' => 'Pierre', 'email' => 'pierre.m@gmail.com', 'phone' => '+257 79 100 003', 'balance' => 300000.00],
            ['nom' => 'Hakizimana', 'prenom' => 'Alain', 'email' => 'alain.h@gmail.com', 'phone' => '+257 79 100 004', 'balance' => 50000.00],
            ['nom' => 'Niyomwungere', 'prenom' => 'Grace', 'email' => 'grace.n@gmail.com', 'phone' => '+257 79 100 005', 'balance' => 2000000.00],
            ['nom' => 'Kaneza', 'prenom' => 'Clara', 'email' => 'clara.k@gmail.com', 'phone' => '+257 79 100 006', 'balance' => 600000.00],
        ];

        $clientIds = [];
        foreach ($clientsData as $c) {
            $uId = DB::table('users')->insertGetId([
                'nom' => $c['nom'],
                'prenom' => $c['prenom'],
                'email' => $c['email'],
                'telephone' => $c['phone'],
                'password' => Hash::make('password'),
                'is_superuser' => false,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('garage_users')->insert([
                'garage_id' => $garage->id,
                'user_id' => $uId,
                'role' => 'CLIENT',
                'joined_at' => now(),
            ]);

            DB::table('wallets')->insert([
                'owner_type' => 'USER',
                'owner_id' => $uId,
                'code' => 'CLIENT_' . $uId,
                'balance' => $c['balance'],
                'currency' => 'FBu',
                'status' => 'ACTIF',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $clientIds[] = $uId;
        }

        // 2. Création des Véhicules pour ces clients
        $vehiclesList = [
            ['user_id' => $clientIds[0], 'marque' => 'Toyota', 'modele' => 'Hilux D4D', 'annee' => 2019, 'plaque' => 'H 1234 A', 'km' => 110000],
            ['user_id' => $clientIds[1], 'marque' => 'Toyota', 'modele' => 'RAV4', 'annee' => 2017, 'plaque' => 'I 5678 A', 'km' => 82000],
            ['user_id' => $clientIds[2], 'marque' => 'Nissan', 'modele' => 'Patrol Y61', 'annee' => 2014, 'plaque' => 'G 9012 A', 'km' => 195000],
            ['user_id' => $clientIds[3], 'marque' => 'Hyundai', 'modele' => 'Tucson', 'annee' => 2020, 'plaque' => 'H 4321 A', 'km' => 42000],
            ['user_id' => $clientIds[4], 'marque' => 'Suzuki', 'modele' => 'Grand Vitara', 'annee' => 2018, 'plaque' => 'I 8765 A', 'km' => 98000],
            ['user_id' => $clientIds[5], 'marque' => 'Mercedes', 'modele' => 'ML 350', 'annee' => 2016, 'plaque' => 'H 9999 A', 'km' => 130000],
        ];

        $vehicleIds = [];
        foreach ($vehiclesList as $v) {
            $vehicleIds[] = DB::table('vehicles')->insertGetId([
                'user_id' => $v['user_id'],
                'marque' => $v['marque'],
                'modele' => $v['modele'],
                'annee' => $v['annee'],
                'plaque_immatriculation' => $v['plaque'],
                'kilometrage' => $v['km'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Fournisseurs et Stock de Pièces
        $fournisseurId = DB::table('fournisseurs')->insertGetId([
            'garage_id' => $garage->id,
            'nom_complet' => 'Africalube & Spare Parts',
            'telephone' => '+257 22 30 40 50',
            'email' => 'contact@africalube.bi',
            'adresse' => 'Zone Industrielle, Bujumbura',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $piecesData = [
            ['nom' => 'Huile Moteur 5W40 5L', 'ref' => 'P-HUI-01', 'prix' => 120000.00, 'stock' => 25, 'seuil' => 5, 'garantie' => 0],
            ['nom' => 'Filtre à Huile Hilux', 'ref' => 'P-FIL-01', 'prix' => 25000.00, 'stock' => 40, 'seuil' => 10, 'garantie' => 0],
            ['nom' => 'Plaquettes de frein Avant', 'ref' => 'P-FRE-01', 'prix' => 180000.00, 'stock' => 12, 'seuil' => 4, 'garantie' => 6],
            ['nom' => 'Disque de Frein Ventilé', 'ref' => 'P-DIS-01', 'prix' => 220000.00, 'stock' => 8, 'seuil' => 2, 'garantie' => 12],
            ['nom' => 'Batterie 12V 75Ah', 'ref' => 'P-BAT-01', 'prix' => 350000.00, 'stock' => 3, 'seuil' => 5, 'garantie' => 24], // Alerte stock sous seuil !
            ['nom' => 'Filtre à Air Tucson', 'ref' => 'P-AIR-01', 'prix' => 35000.00, 'stock' => 15, 'seuil' => 5, 'garantie' => 0],
        ];

        $pieceIds = [];
        foreach ($piecesData as $p) {
            $pieceIds[] = DB::table('pieces')->insertGetId([
                'garage_id' => $garage->id,
                'reference' => $p['ref'],
                'nom' => $p['nom'],
                'unite' => 'unite',
                'prix_unitaire' => $p['prix'],
                'quantite_stock' => $p['stock'],
                'seuil_minimal' => $p['seuil'],
                'duree_garantie_mois' => $p['garantie'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Services proposés par le garage
        $serviceVidangeId = DB::table('services')->insertGetId([
            'garage_id' => $garage->id,
            'nom' => 'Vidange Complète & Contrôle',
            'description' => 'Remplacement huile, filtre et 15 points de contrôle',
            'prix_base' => 45000.00,
            'duree_estimee' => 60,
            'actif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $serviceFreinageId = DB::table('services')->insertGetId([
            'garage_id' => $garage->id,
            'nom' => 'Système de Freinage',
            'description' => 'Remplacement plaquettes ou disques avec purge',
            'prix_base' => 60000.00,
            'duree_estimee' => 90,
            'actif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Scénarios de Rendez-vous (Différents Statuts)

        // RDV 1 : EN_ATTENTE
        DB::table('rendez_vous')->insert([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[3],
            'vehicle_id' => $vehicleIds[3],
            'service_id' => $serviceVidangeId,
            'probleme_signale' => 'Voyant vidange allumé sur le tableau de bord',
            'service_souhaite' => 'Vidange',
            'date_souhaitee' => now()->addDays(2),
            'statut' => 'EN_ATTENTE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // RDV 2 : REFUSE
        DB::table('rendez_vous')->insert([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[4],
            'vehicle_id' => $vehicleIds[4],
            'service_id' => $serviceFreinageId,
            'probleme_signale' => 'Bruit de grincement à l arriere',
            'date_souhaitee' => now()->subDays(1),
            'statut' => 'REFUSE',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(1),
        ]);

        // RDV 3 : ACCEPTE -> DIAGNOSTIC -> DEVIS -> INTERVENTION PLANIFIEE -> FACTURE
        $rdv3Id = DB::table('rendez_vous')->insertGetId([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[0],
            'vehicle_id' => $vehicleIds[0],
            'service_id' => $serviceFreinageId,
            'probleme_signale' => 'Perte d efficacité du freinage et vibrations',
            'date_souhaitee' => now()->subDays(5),
            'date_confirmee' => now()->subDays(5),
            'statut' => 'ACCEPTE',
            'created_at' => now()->subDays(6),
            'updated_at' => now()->subDays(5),
        ]);

        $diag3Id = DB::table('diagnostics')->insertGetId([
            'garage_id' => $garage->id,
            'vehicle_id' => $vehicleIds[0],
            'rendez_vous_id' => $rdv3Id,
            'constat' => 'Plaquettes entièrement usées, disques voilés à remplacer.',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(5),
        ]);

        $devis3Id = DB::table('devis')->insertGetId([
            'garage_id' => $garage->id,
            'diagnostic_id' => $diag3Id,
            'user_id' => $clientIds[0],
            'vehicle_id' => $vehicleIds[0],
            'main_oeuvre_estimee' => 60000.00,
            'montant_total_estime' => 580000.00,
            'statut' => 'ACCEPTE',
            'created_at' => now()->subDays(4),
            'updated_at' => now()->subDays(4),
        ]);

        // Détails du Devis 3
        DB::table('devis_details')->insert([
            ['devis_id' => $devis3Id, 'piece_id' => $pieceIds[2], 'quantite' => 1, 'prix_unitaire_estime' => 180000.00, 'created_at' => now(), 'updated_at' => now()],
            ['devis_id' => $devis3Id, 'piece_id' => $pieceIds[3], 'quantite' => 1, 'prix_unitaire_estime' => 220000.00, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $interv3Id = DB::table('interventions')->insertGetId([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[0],
            'vehicle_id' => $vehicleIds[0],
            'type_intervention' => 'PLANIFIEE',
            'devis_id' => $devis3Id,
            'rendez_vous_id' => $rdv3Id,
            'date_planifiee' => now()->subDays(3),
            'duree_estimee_minutes' => 120,
            'date_debut' => now()->subDays(3)->addHours(8),
            'date_fin' => now()->subDays(3)->addHours(10),
            'temps_reel_minutes' => 120,
            'travaux_effectues' => 'Remplacement kit freinage avant complet (disques + plaquettes)',
            'observations_techniques' => 'Garantie de 12 mois appliquée sur les disques et 6 mois sur les plaquettes.',
            'statut' => 'TERMINEE',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

        // Détails Intervention 3
        DB::table('intervention_details')->insert([
            ['intervention_id' => $interv3Id, 'piece_id' => $pieceIds[2], 'quantite_utilisee' => 1, 'prix_unitaire' => 180000.00, 'couverte_par_garantie' => false, 'created_at' => now(), 'updated_at' => now()],
            ['intervention_id' => $interv3Id, 'piece_id' => $pieceIds[3], 'quantite_utilisee' => 1, 'prix_unitaire' => 220000.00, 'couverte_par_garantie' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Couverture Garantie enregistrée sur cette intervention
        DB::table('intervention_garanties')->insert([
            'intervention_id' => $interv3Id,
            'duree_garantie_mois' => 6,
            'type_couverture' => 'les_deux',
            'date_debut' => now()->subDays(3)->toDateString(),
            'date_expiration' => now()->addMonths(6)->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Facture de l'Intervention 3
        $facture3Id = DB::table('factures')->insertGetId([
            'garage_id' => $garage->id,
            'intervention_id' => $interv3Id,
            'client_id' => $clientIds[0],
            'sous_total_pieces' => 400000.00,
            'sous_total_main_oeuvre' => 60000.00,
            'montant_taxes' => 0.00,
            'montant_total' => 460000.00,
            'statut' => 1, // Payée
            'date_emission' => now()->subDays(3),
            'numero_recu' => 'REC-2026-0001',
            'date_paiement' => now()->subDays(3),
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

        // Détails de la facture 3
        DB::table('facture_details')->insert([
            ['facture_id' => $facture3Id, 'type_ligne' => 'piece', 'designation' => 'Plaquettes de frein Avant', 'piece_id' => $pieceIds[2], 'quantite' => 1, 'prix_unitaire' => 180000.00, 'montant_ligne' => 180000.00, 'created_at' => now(), 'updated_at' => now()],
            ['facture_id' => $facture3Id, 'type_ligne' => 'piece', 'designation' => 'Disque de Frein Ventilé', 'piece_id' => $pieceIds[3], 'quantite' => 1, 'prix_unitaire' => 220000.00, 'montant_ligne' => 220000.00, 'created_at' => now(), 'updated_at' => now()],
            ['facture_id' => $facture3Id, 'type_ligne' => 'main_oeuvre', 'designation' => 'Main d oeuvre freinage', 'piece_id' => null, 'quantite' => 1, 'prix_unitaire' => 60000.00, 'montant_ligne' => 60000.00, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 6. Intervention Directe (Cas 2 - Sans rendez-vous préalable)
        $intervDirecteId = DB::table('interventions')->insertGetId([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[1],
            'vehicle_id' => $vehicleIds[1],
            'type_intervention' => 'DIRECTE',
            'date_debut' => now()->subHours(4),
            'date_fin' => now()->subHours(3),
            'temps_reel_minutes' => 60,
            'travaux_effectues' => 'Remplacement rapide de la batterie',
            'statut' => 'TERMINEE',
            'created_at' => now()->subHours(4),
            'updated_at' => now()->subHours(3),
        ]);

        DB::table('factures')->insert([
            'garage_id' => $garage->id,
            'intervention_id' => $intervDirecteId,
            'client_id' => $clientIds[1],
            'sous_total_pieces' => 350000.00,
            'sous_total_main_oeuvre' => 20000.00,
            'montant_taxes' => 0.00,
            'montant_total' => 370000.00,
            'statut' => 1, // Payée
            'date_emission' => now()->subHours(3),
            'numero_recu' => 'REC-2026-0002',
            'date_paiement' => now()->subHours(3),
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        // 7. Demande de Garantie (Cas 3 - Sur intervention 3)
        $reclamId = DB::table('reclamations_garanties')->insertGetId([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[0],
            'intervention_origine_id' => $interv3Id,
            'motif' => 'Léger sifflement au freinage après 3 jours de conduite',
            'decision' => 'acceptee',
            'couverture' => 'totale',
            'created_at' => now()->subHours(12),
            'updated_at' => now()->subHours(6),
        ]);

        // Intervention découlant de la Garantie
        $intervGarantieId = DB::table('interventions')->insertGetId([
            'garage_id' => $garage->id,
            'user_id' => $clientIds[0],
            'vehicle_id' => $vehicleIds[0],
            'type_intervention' => 'GARANTIE',
            'reclamation_garantie_id' => $reclamId,
            'intervention_origine_id' => $interv3Id,
            'date_planifiee' => now(),
            'duree_estimee_minutes' => 30,
            'statut' => 'EN_COURS',
            'created_at' => now()->subHours(2),
            'updated_at' => now(),
        ]);

        // Mise à jour de la réclamation avec l'intervention résultante
        DB::table('reclamations_garanties')->where('id', $reclamId)->update([
            'intervention_resultante_id' => $intervGarantieId
        ]);
    }
}