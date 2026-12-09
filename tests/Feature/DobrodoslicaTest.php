<?php

namespace Tests\Feature;

use App\Mail\DobrodoslicaMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Novi korisnik dobije pozdravni mail, admin skrivenu kopiju. */
class DobrodoslicaTest extends TestCase
{
    use RefreshDatabase;

    public function test_registracija_salje_pozdravni_mail_i_kopiju_adminu(): void
    {
        Mail::fake();
        config(['mail.admin' => 'admin@example.com']);

        $this->withSession(['registracija_od' => time() - 10])->post('/registracija', ['name' => 'Ana Horvat', 'email' => 'ana@example.com', 'password' => 'tajna12345', 'password_confirmation' => 'tajna12345', 'uvjeti' => '1'])->assertRedirect(route('moj-kulinar'));
        app()->terminate();   // mail ide nakon odgovora

        Mail::assertSent(DobrodoslicaMail::class, fn ($m) => $m->hasTo('ana@example.com') && $m->hasBcc('admin@example.com'));
        $this->assertStringContainsString('Dobro došao/la, Ana!', (new DobrodoslicaMail(User::where('email', 'ana@example.com')->firstOrFail()))->render());
    }
}
