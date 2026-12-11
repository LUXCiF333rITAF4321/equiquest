<?php

namespace Tests\Feature;

use App\Models\Cheval;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquiquestDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_creation_cheval_en_base(): void
    {
        $cheval = Cheval::create([
            'nom' => 'Tornado',
            'race' => 'Pur-sang',
            'robe' => 'Noir',
        ]);

        $this->assertDatabaseHas('chevaux', [
            'id_cheval' => $cheval->id_cheval,
            'nom' => 'Tornado',
            'statut' => 'disponible',
        ]);
    }
}