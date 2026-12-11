<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GestionnaireAffectationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creates_a_confirmed_assignment_visible_to_the_monitor(): void
    {
        $gestionnaire = $this->creerUtilisateur('gestionnaire');
        $moniteur = $this->creerUtilisateur('moniteur');
        $cavalier = $this->creerUtilisateur('cavalier');
        DB::table('gestionnaires')->insert(['id_utilisateur' => $gestionnaire->id_utilisateur]);
        DB::table('moniteurs')->insert([
            'id_utilisateur' => $moniteur->id_utilisateur,
            'specialite' => 'Dressage',
        ]);
        DB::table('cavaliers')->insert([
            'id_utilisateur' => $cavalier->id_utilisateur,
            'niveau' => 'Débutant',
            'date_naissance' => '2010-01-01',
            'telephone' => '0600000000',
            'forfait' => 'À la séance',
        ]);
        $chevalId = DB::table('chevaux')->insertGetId([
            'nom' => 'Tonnerre',
            'race' => 'Barbe',
            'robe' => 'Baie',
            'statut' => 'disponible',
        ]);
        $activiteId = DB::table('activites')->insertGetId(['libelle' => 'Dressage']);
        Sanctum::actingAs($gestionnaire);

        $this->postJson('/api/gestionnaire/affectations', [
            'id_moniteur' => $moniteur->id_utilisateur,
            'id_cavalier' => $cavalier->id_utilisateur,
            'id_cheval' => $chevalId,
            'id_activite' => $activiteId,
            'date_seance' => '2027-01-15',
            'heure_debut' => '10:00',
            'heure_fin' => '11:00',
        ])->assertCreated()->assertJsonPath('ok', true);

        $this->assertDatabaseHas('seances', [
            'date_seance' => '2027-01-15',
            'heure_debut' => '10:00',
            'capacite_max' => 1,
            'prix' => 0,
            'statut' => 'planifiee',
            'id_moniteur' => $moniteur->id_utilisateur,
            'id_activite' => $activiteId,
        ]);
        $this->assertDatabaseHas('reservations', [
            'id_cavalier' => $cavalier->id_utilisateur,
            'id_cheval' => $chevalId,
            'id_gestionnaire' => $gestionnaire->id_utilisateur,
            'statut' => 'confirmee',
        ]);
        $this->assertDatabaseHas('affecter', [
            'id_moniteur' => $moniteur->id_utilisateur,
            'id_cheval' => $chevalId,
            'date_affectation' => '2027-01-15',
        ]);

        $this->getJson('/api/gestionnaire/affectations')
            ->assertOk()
            ->assertJsonPath('0.moniteur', 'Prenom Nom')
            ->assertJsonPath('0.cavalier', 'Prenom Nom')
            ->assertJsonPath('0.cheval', 'Tonnerre')
            ->assertJsonPath('0.activite', 'Dressage');

        Sanctum::actingAs($moniteur);

        $this->getJson('/api/moniteur/cours')
            ->assertOk()
            ->assertJsonPath('0.reservations.0.cavalier', 'Prenom Nom')
            ->assertJsonPath('0.reservations.0.cheval', 'Tonnerre')
            ->assertJsonPath('0.reservations.0.statut', 'confirmee');
    }

    public function test_rejects_an_unavailable_horse_without_creating_an_assignment(): void
    {
        $gestionnaire = $this->creerUtilisateur('gestionnaire');
        $moniteur = $this->creerUtilisateur('moniteur');
        $cavalier = $this->creerUtilisateur('cavalier');
        DB::table('gestionnaires')->insert(['id_utilisateur' => $gestionnaire->id_utilisateur]);
        DB::table('moniteurs')->insert([
            'id_utilisateur' => $moniteur->id_utilisateur,
            'specialite' => 'Dressage',
        ]);
        DB::table('cavaliers')->insert([
            'id_utilisateur' => $cavalier->id_utilisateur,
            'niveau' => 'Débutant',
            'date_naissance' => '2010-01-01',
            'telephone' => '0600000000',
            'forfait' => 'À la séance',
        ]);
        $chevalId = DB::table('chevaux')->insertGetId([
            'nom' => 'Perle',
            'race' => 'Arabe-barbe',
            'robe' => 'Grise',
            'statut' => 'au_repos',
        ]);
        $activiteId = DB::table('activites')->insertGetId(['libelle' => 'Dressage']);
        Sanctum::actingAs($gestionnaire);

        $this->postJson('/api/gestionnaire/affectations', [
            'id_moniteur' => $moniteur->id_utilisateur,
            'id_cavalier' => $cavalier->id_utilisateur,
            'id_cheval' => $chevalId,
            'id_activite' => $activiteId,
            'date_seance' => '2027-01-15',
            'heure_debut' => '10:00',
            'heure_fin' => '11:00',
        ])->assertUnprocessable()->assertJsonValidationErrors('id_cheval');

        $this->assertDatabaseCount('seances', 0);
        $this->assertDatabaseCount('reservations', 0);
    }

    private function creerUtilisateur(string $role): Utilisateur
    {
        return Utilisateur::create([
            'nom' => 'Nom',
            'prenom' => 'Prenom',
            'email' => $role.'@example.test',
            'mot_de_passe_hash' => bcrypt('password'),
            'role' => $role,
        ]);
    }
}
