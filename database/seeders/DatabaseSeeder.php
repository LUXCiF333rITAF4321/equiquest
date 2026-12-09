<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;
use App\Models\Gestionnaire;
use App\Models\Moniteur;
use App\Models\Cavalier;
use App\Models\Cheval;
use App\Models\Activite;
use App\Models\Seance;
use App\Models\Reservation;
use App\Models\Paiement;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $motDePasse = Hash::make('password');

        // 1. Gestionnaire (UNIQUE compte admin, créé seulement ici, depuis la base)
        //    Email en @equigest.com (jamais @gmail.com) : impossible à créer via l'inscription.
        $uGest = Utilisateur::create([
            'nom' => 'EquiQuest',
            'prenom' => 'Admin',
            'email' => 'admin@equigest.com',
            'mot_de_passe_hash' => Hash::make('Admin@2026'),
            'role' => 'gestionnaire',
        ]);
        Gestionnaire::create([
            'id_utilisateur' => $uGest->id_utilisateur,
        ]);

        // 2. Moniteurs (Nadia El Fassi et Karim Idrissi)
        $uMon1 = Utilisateur::create([
            'nom' => 'El Fassi',
            'prenom' => 'Nadia',
            'email' => 'nadia.elfassi@equiquest.ma',
            'mot_de_passe_hash' => $motDePasse,
            'role' => 'moniteur',
        ]);
        $mon1 = Moniteur::create([
            'id_utilisateur' => $uMon1->id_utilisateur,
            'specialite' => 'Dressage',
        ]);

        $uMon2 = Utilisateur::create([
            'nom' => 'Idrissi',
            'prenom' => 'Karim',
            'email' => 'karim.idrissi@equiquest.ma',
            'mot_de_passe_hash' => $motDePasse,
            'role' => 'moniteur',
        ]);
        $mon2 = Moniteur::create([
            'id_utilisateur' => $uMon2->id_utilisateur,
            'specialite' => 'Saut d obstacles',
        ]);

        // 3. Cavaliers (4 cavaliers)
        $cavaliersData = [
            ['nom' => 'Bennani', 'prenom' => 'Sara', 'email' => 'sara.bennani@gmail.com', 'niveau' => 'Galop 2', 'date_naissance' => '2005-04-12'],
            ['nom' => 'Tazi', 'prenom' => 'Youssef', 'email' => 'youssef.tazi@gmail.com', 'niveau' => 'Galop 4', 'date_naissance' => '2002-09-23'],
            ['nom' => 'Alaoui', 'prenom' => 'Lina', 'email' => 'lina.alaoui@gmail.com', 'niveau' => 'Debutant', 'date_naissance' => '2010-01-15'],
            ['nom' => 'Chraibi', 'prenom' => 'Mehdi', 'email' => 'mehdi.chraibi@gmail.com', 'niveau' => 'Galop 5', 'date_naissance' => '1999-11-30'],
        ];

        $cavaliers = [];
        foreach ($cavaliersData as $data) {
            $uCav = Utilisateur::create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'mot_de_passe_hash' => $motDePasse,
                'role' => 'cavalier',
            ]);
            $cavaliers[] = Cavalier::create([
                'id_utilisateur' => $uCav->id_utilisateur,
                'niveau' => $data['niveau'],
                'date_naissance' => $data['date_naissance'],
            ]);
        }

        // 4. Chevaux (4 chevaux dont 2 disponibles)
        $cheval1 = Cheval::create(['nom' => 'Atlas', 'race' => 'Barbe', 'robe' => 'Gris', 'statut' => 'disponible']);
        $cheval2 = Cheval::create(['nom' => 'Sultane', 'race' => 'Pur-sang Arabe', 'robe' => 'Alezan', 'statut' => 'disponible']);
        $cheval3 = Cheval::create(['nom' => 'Tonnerre', 'race' => 'Selle Francais', 'robe' => 'Bai', 'statut' => 'au_repos']);
        $cheval4 = Cheval::create(['nom' => 'Etoile', 'race' => 'Poney Welsh', 'robe' => 'Noir', 'statut' => 'blesse']);

        // Affectation moniteurs - chevaux (table pivot affecter)
        $mon1->chevaux()->attach($cheval1->id_cheval, ['date_affectation' => '2026-10-01']);
        $mon2->chevaux()->attach($cheval2->id_cheval, ['date_affectation' => '2026-10-05']);

        // 5. Activités (4 activités)
        $act1 = Activite::create(['libelle' => 'Initiation poney']);
        $act2 = Activite::create(['libelle' => 'Saut']);
        $act3 = Activite::create(['libelle' => 'Dressage']);
        $act4 = Activite::create(['libelle' => 'Balade en forêt']);

        // 6. Séances (4 séances)
        $seance1 = Seance::create([
            'date_seance' => '2026-12-05',
            'heure_debut' => '09:00:00',
            'heure_fin' => '10:30:00',
            'capacite_max' => 8,
            'prix' => 800.00,
            'statut' => 'planifiee',
            'id_activite' => $act1->id_activite,
            'id_moniteur' => $mon1->id_utilisateur,
        ]);

        $seance2 = Seance::create([
            'date_seance' => '2026-12-06',
            'heure_debut' => '10:00:00',
            'heure_fin' => '11:30:00',
            'capacite_max' => 6,
            'prix' => 1500.00,
            'statut' => 'planifiee',
            'id_activite' => $act2->id_activite,
            'id_moniteur' => $mon2->id_utilisateur,
        ]);

        $seance3 = Seance::create([
            'date_seance' => '2026-12-07',
            'heure_debut' => '14:00:00',
            'heure_fin' => '15:30:00',
            'capacite_max' => 5,
            'prix' => 600.00,
            'statut' => 'planifiee',
            'id_activite' => $act3->id_activite,
            'id_moniteur' => $mon1->id_utilisateur,
        ]);

        $seance4 = Seance::create([
            'date_seance' => '2026-12-08',
            'heure_debut' => '16:00:00',
            'heure_fin' => '18:00:00',
            'capacite_max' => 10,
            'prix' => 450.00,
            'statut' => 'planifiee',
            'id_activite' => $act4->id_activite,
            'id_moniteur' => $mon2->id_utilisateur,
        ]);

        // 7. Réservations (une acceptée, une en attente, une refusée)
        $resAcceptee1 = Reservation::create([
            'date_demande' => '2026-11-20',
            'message' => 'Premiere inscription pour initiation',
            'statut' => 'acceptee',
            'date_traitement' => '2026-11-21',
            'id_seance' => $seance1->id_seance,
            'id_cavalier' => $cavaliers[0]->id_utilisateur,
            'id_cheval' => $cheval1->id_cheval,
            'id_gestionnaire' => $uGest->id_utilisateur,
        ]);

        $resAcceptee2 = Reservation::create([
            'date_demande' => '2026-11-22',
            'message' => 'Stage perfectionnement saut',
            'statut' => 'acceptee',
            'date_traitement' => '2026-11-23',
            'id_seance' => $seance2->id_seance,
            'id_cavalier' => $cavaliers[1]->id_utilisateur,
            'id_cheval' => $cheval2->id_cheval,
            'id_gestionnaire' => $uGest->id_utilisateur,
        ]);

        $resEnAttente = Reservation::create([
            'date_demande' => '2026-11-25',
            'message' => 'Souhaite participer au cours de dressage',
            'statut' => 'en_attente',
            'date_traitement' => null,
            'id_seance' => $seance3->id_seance,
            'id_cavalier' => $cavaliers[2]->id_utilisateur,
            'id_cheval' => null,
            'id_gestionnaire' => null,
        ]);

        $resRefusee = Reservation::create([
            'date_demande' => '2026-11-26',
            'message' => 'Demande balade groupe',
            'statut' => 'refusee',
            'date_traitement' => '2026-11-27',
            'id_seance' => $seance4->id_seance,
            'id_cavalier' => $cavaliers[3]->id_utilisateur,
            'id_cheval' => null,
            'id_gestionnaire' => $uGest->id_utilisateur,
        ]);

        // 8. Paiements (total des paiements validés = 800 + 1500 = 2300 MAD)
        Paiement::create([
            'montant' => 800.00,
            'date_paiement' => '2026-11-21',
            'statut' => 'valide',
            'id_reservation' => $resAcceptee1->id_reservation,
        ]);

        Paiement::create([
            'montant' => 1500.00,
            'date_paiement' => '2026-11-23',
            'statut' => 'valide',
            'id_reservation' => $resAcceptee2->id_reservation,
        ]);

        Paiement::create([
            'montant' => 600.00,
            'date_paiement' => '2026-11-25',
            'statut' => 'en_attente',
            'id_reservation' => $resEnAttente->id_reservation,
        ]);
    }
}