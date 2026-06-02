<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Phase 1 & 2 smoke test.
 * The root URL now serves the landing page.
 */
it('root url serves the landing page', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('ECWA Hills Christian Academy');
});
