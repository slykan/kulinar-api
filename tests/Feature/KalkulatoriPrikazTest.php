<?php

namespace Tests\Feature;

use App\Http\Controllers\SiteController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Svaki kalkulator iz popisa ima svoju stranicu koja se otvara. */
class KalkulatoriPrikazTest extends TestCase
{
    use RefreshDatabase;

    public function test_svi_kalkulatori_se_otvaraju(): void
    {
        foreach (array_keys(SiteController::KALKULATORI) as $slug) {
            $this->get('/kalkulatori/'.$slug)->assertOk();
        }
        $this->get('/kalkulatori/kalorije-za-mrsavljenje')->assertSee('Mifflin-St Jeor')->assertSee('og/kalkulatori/kalorije-za-mrsavljenje.png', false);
    }
}
