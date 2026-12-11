<?php

namespace Tests\Feature;

use Tests\TestCase;

class EquiquestRouteTest extends TestCase
{
    public function test_page_principale_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}