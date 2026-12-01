# Kulinar Android aplikacija (2.0, WebView)

Od verzije 2.0.0 (versionCode 14) aplikacija je Android WebView oko https://kulinar.app, po uzoru na AgroLog.
Sve funkcije (recepti, kalkulatori, tablica kalorija, prijava, Moj Kulinar, objava recepata) su Laravel stranice
u ovom repou, pa nova funkcija na webu odmah radi i u aplikaciji, bez novog builda.
Stara Flutter aplikacija (1.0.12, versionCode 13) je u Desktop/CLAUDE/kulinar.app i koristi /api, koji ostaje.

- **ID:** `com.kulinar.app` (isti kao Flutter, nadogradnja na Play Storeu).
- **Ključ:** izvan gita, `Desktop/CLAUDE/kulinar-builds/` (`keystore.properties` + `kulinar-release.jks`), isti upload ključ kao Flutter
  (SHA-256 95:F6:A6:FC:…:0E:61).
- **Google prijava:** WebView otvara `/prijava/google/mobilno` → vanjski preglednik → Google → `/api/auth/google/callback`
  → stranica s gumbom `kulinar://auth/google?code&state` → aplikacija učita `/prijava/google/mobilno/povratak#code…`
  i prijavi sesiju WebViewa (jednokratni kod, 1 minuta, `mobile_google_logins`).
- **Ispis:** web u aplikaciji (user agent `KulinarNative/…`) umjesto `window.print()` otvara `/__aplikacija/ispis`,
  a aplikacija pokreće Androidov ispis / spremanje u PDF.
- **Slike:** `<input type="file">` otvara sistemski odabir (galerija/kamera).

## Izgradnja

```powershell
$env:JAVA_HOME = 'C:\Program Files\Android\Android Studio\jbr'
cd mobile/android
.\gradlew.bat testReleaseUnitTest bundleRelease lintRelease
```

AAB: `app/build/outputs/bundle/release/app-release.aab` (kopija s verzijom u `Desktop/CLAUDE/kulinar-builds/`).
Za svako izdanje povećaj `versionCode` i `versionName` u `app/build.gradle`.
