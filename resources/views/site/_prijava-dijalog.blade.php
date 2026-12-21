{{-- Gost klikne „Spremi”, „Dodaj u popis” ili „Spremi izračun”: prijava jednim klikom, nakon nje se radnja sama dovrši (kulinarNakon u localStorageu) --}}
<dialog id="prijavaDijalog" class="pd noprint" aria-labelledby="pdNaslov">
    <button type="button" class="pd-x" aria-label="Zatvori" onclick="this.closest('dialog').close()">×</button>
    <h3 id="pdNaslov">Spremi u svoju kuharicu</h3>
    <p id="pdTekst">Prijavi se jednim klikom i Kulinar će zapamtiti tvoje recepte, popis za kupnju i izračune, na webu i u aplikaciji.</p>
    @include('site.racun._google')
    <div class="pd-ili">ili</div>
    <a href="{{ route('prijava') }}" class="btn ghost" data-dalje>Prijava e-mailom</a>
    <p class="pd-mali">Nemaš račun? <a href="{{ route('registracija') }}" data-dalje>Registriraj se besplatno</a></p>
</dialog>
<style>
    .pd { margin: auto; border: 1px solid var(--line); border-radius: 18px; background: var(--card, #222); color: var(--text); padding: 28px 24px 22px; width: min(420px, calc(100% - 32px)); text-align: center; box-shadow: 0 24px 60px rgba(0,0,0,.5); }
    .pd::backdrop { background: rgba(0,0,0,.6); }
    .pd h3 { font-size: 1.3rem; margin: 0 0 8px; }
    .pd p { color: var(--dim); margin: 0 0 18px; }
    .pd .btn { width: 100%; justify-content: center; }
    .pd-x { position: absolute; top: 8px; right: 10px; background: none; border: 0; color: var(--muted); font-size: 1.6rem; cursor: pointer; width: 40px; height: 40px; }
    .pd-ili { color: var(--muted); font-size: .85rem; margin: 12px 0; }
    .pd-mali { font-size: .9rem; margin: 14px 0 0 !important; }
    .pd-mali a { color: var(--o); font-weight: 700; }
</style>
