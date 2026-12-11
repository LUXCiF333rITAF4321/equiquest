<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EquiquestUnitTest extends TestCase
{
    public function test_calcul_tarif_seance_equestre(): void
    {
        $heures = 2;
        $tarifHoraire = 150;
        $total = $heures * $tarifHoraire;

        $this->assertEquals(300, $total);
    }
}