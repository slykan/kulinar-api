<?php

namespace App\Http\Controllers;

use App\Models\MobilePushDevice;
use App\Support\MobilePush;
use Illuminate\Http\Request;

/** Android aplikacija prijavljuje FCM token za trenutnu sesiju; probna obavijest samo sebi. */
class MobilePushController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate(['token' => ['required', 'string', 'min:20', 'max:4096'], 'tiho' => ['nullable', 'boolean']]);
        abort_unless($request->user()->push_obavijesti, 403);
        $sessionHash = hash('sha256', $request->session()->getId());
        $hash = hash('sha256', $data['token']);
        // Kad se token promijeni, stari token iste sesije se briše.
        MobilePushDevice::where('user_id', $request->user()->id)->where('session_hash', $sessionHash)
            ->where('token_hash', '!=', $hash)->delete();
        MobilePushDevice::updateOrCreate(['token_hash' => $hash], [
            'user_id' => $request->user()->id, 'token' => $data['token'], 'session_hash' => $sessionHash,
            // aplikacija 2.0.11+ javlja da zna primiti tihu poruku (samo osvježi widget)
            'tiho' => $request->boolean('tiho'),
        ]);

        return response()->json(['ok' => true]);
    }

    public function test(Request $request)
    {
        $n = MobilePush::korisniku($request->user(), 'Kulinar', 'Obavijesti rade na tvom mobitelu. 🍲', route('moj-kulinar'));

        return redirect()->route('moj-kulinar', ['tab' => 'profil'])->with('poruka', $n
            ? 'Probna obavijest je poslana. Trebala bi stići za nekoliko sekundi.'
            : 'Obavijest nije poslana. Provjeri jesu li obavijesti uključene i jesi li dopustio obavijesti u aplikaciji.');
    }
}
