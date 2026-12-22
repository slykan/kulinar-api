<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Sign in with Apple: gumb samo kad su ključevi postavljeni, nativna prijava iz iOS aplikacije, opoziv pri brisanju računa. */
class AppleLoginTest extends TestCase
{
    use RefreshDatabase;

    private $rsa;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    /** Lažni Apple: RSA ključ za id_token (JWKS) i EC .p8 za client_secret. */
    private function ukljuci(): void
    {
        $this->rsa = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $d = openssl_pkey_get_details($this->rsa)['rsa'];
        $b64 = fn ($v) => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');

        $ec = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']);
        openssl_pkey_export($ec, $p8);
        $put = storage_path('framework/testing-apple.p8');
        @mkdir(dirname($put), 0777, true);
        file_put_contents($put, $p8);

        config(['services.apple' => ['client_id' => 'app.kulinar.web', 'bundle_id' => 'com.kulinar.app', 'team_id' => 'TEAM123456', 'key_id' => 'KEY1234567', 'key_path' => $put]]);
        Http::fake([
            'appleid.apple.com/auth/keys' => Http::response(['keys' => [['kty' => 'RSA', 'kid' => 'k1', 'use' => 'sig', 'alg' => 'RS256', 'n' => $b64($d['n']), 'e' => $b64($d['e'])]]]),
            'appleid.apple.com/auth/token' => Http::response(['refresh_token' => 'osvjezi-123']),
            'appleid.apple.com/auth/revoke' => Http::response('', 200),
        ]);
    }

    private function token(array $claims): string
    {
        openssl_pkey_export($this->rsa, $pem);

        return JWT::encode($claims + ['iss' => 'https://appleid.apple.com', 'aud' => 'com.kulinar.app', 'iat' => time(), 'exp' => time() + 600], $pem, 'RS256', 'k1');
    }

    public function test_bez_kljuceva_nema_gumba(): void
    {
        $this->get('/prijava')->assertOk()->assertDontSee('Nastavi s Appleom');
        $this->get('/prijava/apple')->assertNotFound();
    }

    public function test_gumb_na_webu_i_iphoneu_ali_ne_na_androidu(): void
    {
        $this->ukljuci();
        $this->get('/prijava')->assertSee('Nastavi s Appleom');
        $this->withHeader('User-Agent', 'Mozilla/5.0 (iPhone) KulinarNative/1.0.0 iOS')->get('/prijava')->assertSee('data-apple-prijava', false);
        $this->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14) KulinarNative/2.0.4 Android')->get('/prijava')->assertDontSee('Nastavi s Appleom');
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get('/prijava/apple')->assertRedirectContains('appleid.apple.com/auth/authorize');
    }

    public function test_nativna_prijava_otvori_racun_pa_ga_poveze_i_brisanje_opozove(): void
    {
        $this->ukljuci();
        $prije = User::count();
        $this->postJson('/prijava/apple/aplikacija', [
            'identity_token' => $this->token(['sub' => 'apple-001', 'email' => 'Marija@Privatnost.Example']),
            'authorization_code' => 'kod', 'ime' => 'Marija Kovač',
        ])->assertOk()->assertJson(['ok' => true]);

        $u = User::where('apple_id', 'apple-001')->first();
        $this->assertSame('Marija Kovač', $u->name);
        $this->assertSame('marija@privatnost.example', $u->email);
        $this->assertSame('osvjezi-123', $u->apple_refresh_token);
        $this->assertAuthenticatedAs($u);

        // druga prijava istim Apple računom: isti korisnik, bez novog računa
        $this->postJson('/prijava/apple/aplikacija', ['identity_token' => $this->token(['sub' => 'apple-001'])])->assertOk();
        $this->assertSame($prije + 1, User::count());

        // token za drugu aplikaciju ne prolazi
        $this->postJson('/prijava/apple/aplikacija', ['identity_token' => $this->token(['sub' => 'x', 'email' => 'x@x.hr', 'aud' => 'tudja.aplikacija'])])->assertStatus(422);

        $this->actingAs($u)->post('/moj-kulinar/obrisi-racun', ['potvrda' => 'OBRIŠI'])->assertRedirect('/');
        $this->assertNull(User::find($u->id));
        Http::assertSent(fn ($r) => str_contains($r->url(), '/auth/revoke') && $r['token'] === 'osvjezi-123');
    }

    public function test_postojeci_email_korisnik_dobije_apple_prijavu(): void
    {
        $this->ukljuci();
        $ana = User::factory()->create(['email' => 'ana@primjer.example']);
        $prije = User::count();
        $this->postJson('/prijava/apple/aplikacija', ['identity_token' => $this->token(['sub' => 'apple-ana', 'email' => 'ana@primjer.example'])])->assertOk();
        $this->assertSame('apple-ana', $ana->fresh()->apple_id);
        $this->assertSame($prije, User::count());
    }
}
