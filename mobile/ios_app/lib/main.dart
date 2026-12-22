import 'dart:convert';
import 'dart:math';

import 'package:crypto/crypto.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_inappwebview/flutter_inappwebview.dart';
import 'package:flutter_web_auth_2/flutter_web_auth_2.dart';
import 'package:sign_in_with_apple/sign_in_with_apple.dart';
import 'package:url_launcher/url_launcher.dart';

import 'firebase_opcije.dart';

/// Kulinar za iPhone: ljuska oko https://kulinar.app (iste stranice kao Android aplikacija),
/// uz nativnu Apple prijavu, Google prijavu preko sustavnog preglednika, push obavijesti i ispis.
/// Donju traku (Početna, Recepti, Računaj, Kalorije, Popis, Profil) crta sam web u načinu aplikacije.
const origin = 'https://kulinar.app';
const verzija = '1.0.0';

const tamna = Color(0xFF181818);
const narancasta = Color(0xFFE85D04);

bool firebaseSpreman = false;

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  if (firebaseOpcije != null) {
    try {
      await Firebase.initializeApp(options: firebaseOpcije);
      firebaseSpreman = true;
    } catch (_) {
      // bez push obavijesti aplikacija i dalje radi
    }
  }
  runApp(const KulinarApp());
}

class KulinarApp extends StatelessWidget {
  const KulinarApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Kulinar',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        brightness: Brightness.dark,
        colorScheme: ColorScheme.fromSeed(seedColor: narancasta, primary: narancasta, brightness: Brightness.dark),
        scaffoldBackgroundColor: tamna,
        useMaterial3: true,
      ),
      home: const Ljuska(),
    );
  }
}

/// Je li adresa na kulinar.app (https, bez porta i korisničkih podataka).
bool jeInterna(Uri? u) =>
    u != null &&
    u.scheme == 'https' &&
    (u.host == 'kulinar.app' || u.host == 'www.kulinar.app') &&
    (!u.hasPort || u.port == 443) &&
    u.userInfo.isEmpty;

class Ljuska extends StatefulWidget {
  const Ljuska({super.key});

  @override
  State<Ljuska> createState() => _LjuskaState();
}

class _LjuskaState extends State<Ljuska> with WidgetsBindingObserver {
  InAppWebViewController? web;
  PullToRefreshController? osvjezi;
  bool ucitava = true;
  bool greska = false;
  String? pushPotpis;
  String? cekaUrl; // adresa iz obavijesti prije nego je WebView spreman
  DateTime? uPozadiniOd;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    osvjezi = PullToRefreshController(
      settings: PullToRefreshSettings(color: narancasta),
      onRefresh: () async => web?.reload(),
    );
    _pushSlusaj();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.paused) uPozadiniOd = DateTime.now();
    if (state == AppLifecycleState.resumed) {
      // nakon duže pauze popis je možda promijenio netko od ukućana: osvježi stranicu
      final od = uPozadiniOd;
      uPozadiniOd = null;
      if (od != null && DateTime.now().difference(od) > const Duration(minutes: 10)) {
        web?.reload();
      } else {
        _provjeriKorisnika();
      }
    }
  }

  // ---------- navigacija ----------

  void otvori(String adresa) {
    final u = Uri.tryParse(adresa.startsWith('/') ? '$origin$adresa' : adresa);
    final cilj = jeInterna(u) ? u.toString() : '$origin/';
    if (web == null) {
      cekaUrl = cilj;
      return;
    }
    web!.loadUrl(urlRequest: URLRequest(url: WebUri(cilj)));
  }

  Future<NavigationActionPolicy> _presretni(InAppWebViewController c, NavigationAction a) async {
    final u = a.request.url;
    if (u == null) return NavigationActionPolicy.CANCEL;
    if (u.scheme == 'about' || u.scheme == 'data' || u.scheme == 'blob') return NavigationActionPolicy.ALLOW;
    if (!a.isForMainFrame) {
      // ugrađeni sadržaj (npr. YouTube video u receptu) smije se učitati unutar stranice
      return (jeInterna(u) || u.scheme == 'https') ? NavigationActionPolicy.ALLOW : NavigationActionPolicy.CANCEL;
    }

    if (jeInterna(u)) {
      switch (u.path) {
        case '/__aplikacija/ispis':
          await c.printCurrentPage();
          return NavigationActionPolicy.CANCEL;
        case '/prijava/google':
          // Google ne dopušta prijavu u WebViewu: web pripremi sesiju, a prijava ide kroz sustavni preglednik
          otvori('$origin/prijava/google/mobilno');
          return NavigationActionPolicy.CANCEL;
        case '/prijava/google/mobilno/pokreni':
          _googlePrijava(u.toString());
          return NavigationActionPolicy.CANCEL;
        case '/prijava/apple':
          _applePrijava();
          return NavigationActionPolicy.CANCEL;
      }
      return NavigationActionPolicy.ALLOW;
    }

    await _vanjska(u);
    return NavigationActionPolicy.CANCEL;
  }

  /// Vanjske poveznice: preglednik, mail, telefon, SMS, Viber, WhatsApp. Ništa drugo.
  Future<void> _vanjska(Uri u) async {
    if (!['https', 'http', 'mailto', 'tel', 'sms', 'viber', 'whatsapp'].contains(u.scheme)) return;
    final ok = await launchUrl(u, mode: LaunchMode.externalApplication).catchError((_) => false);
    if (!ok) {
      _poruka(u.scheme == 'viber'
          ? 'Viber nije instaliran na ovom mobitelu.'
          : u.scheme == 'whatsapp'
              ? 'WhatsApp nije instaliran na ovom mobitelu.'
              : 'Nema aplikacije za otvaranje poveznice.');
    }
  }

  void _poruka(String tekst) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tekst)));
  }

  // ---------- prijava ----------

  Future<void> _googlePrijava(String pokreni) async {
    try {
      final rezultat = await FlutterWebAuth2.authenticate(url: pokreni, callbackUrlScheme: 'kulinar');
      final u = Uri.parse(rezultat);
      final code = u.queryParameters['code'] ?? '';
      final state = u.queryParameters['state'] ?? '';
      final hex = RegExp(r'^[a-f0-9]{64}$');
      if (!hex.hasMatch(code) || !hex.hasMatch(state)) {
        if (u.queryParameters['error'] != 'cancelled') _poruka('Google prijava nije dovršena. Pokušaj ponovno.');
        return;
      }
      // vrijednosti u fragmentu, ne u adresi zahtjeva (ne ulaze u zapise servera)
      otvori('$origin/prijava/google/mobilno/povratak#code=$code&state=$state');
    } on PlatformException catch (e) {
      if (e.code != 'CANCELED') _poruka('Google prijava nije uspjela. Pokušaj ponovno.');
    }
  }

  Future<void> _applePrijava() async {
    final c = web;
    if (c == null) return;
    final sirovi = List.generate(32, (_) => Random.secure().nextInt(256)).map((b) => b.toRadixString(16).padLeft(2, '0')).join();
    try {
      final k = await SignInWithApple.getAppleIDCredential(
        scopes: [AppleIDAuthorizationScopes.email, AppleIDAuthorizationScopes.fullName],
        nonce: sha256.convert(utf8.encode(sirovi)).toString(),
      );
      final ime = [k.givenName, k.familyName].whereType<String>().join(' ').trim();
      final r = await c.callAsyncJavaScript(functionBody: '''
        const meta = document.querySelector('meta[name=csrf-token]');
        if (!meta || location.origin !== 'https://kulinar.app') return { ok: false };
        const r = await fetch('/prijava/apple/aplikacija', { method: 'POST', credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': meta.content },
          body: JSON.stringify({ identity_token: token, authorization_code: kod, ime: ime, nonce: nonce }) });
        try { return await r.json(); } catch (e) { return { ok: false }; }
      ''', arguments: {'token': k.identityToken, 'kod': k.authorizationCode, 'ime': ime, 'nonce': sirovi});
      final v = r?.value;
      if (v is Map && v['ok'] == true && v['url'] is String) {
        otvori(v['url'] as String);
      } else {
        _poruka((v is Map && v['poruka'] is String) ? v['poruka'] as String : 'Apple prijava nije uspjela. Pokušaj ponovno.');
        await c.reload();
      }
    } on SignInWithAppleAuthorizationException catch (e) {
      if (e.code != AuthorizationErrorCode.canceled) _poruka('Apple prijava nije uspjela. Pokušaj ponovno.');
    } catch (_) {
      _poruka('Apple prijava nije uspjela. Pokušaj ponovno.');
    }
  }

  // ---------- korisnik i push ----------

  Future<void> _provjeriKorisnika() async {
    final c = web;
    if (c == null) return;
    final r = await c.evaluateJavascript(source: '''(() => { const m = document.querySelector('meta[name=kulinar-native-push]');
      return m ? [m.dataset.user || '', m.dataset.enabled || '0'] : null })()''');
    if (r == null) return; // stranica bez oznake (npr. prijelazna stranica): ne mijenjaj stanje
    final korisnik = (r is List && r.isNotEmpty) ? '${r[0]}' : '';
    final pushDa = r is List && r.length > 1 && '${r[1]}' == '1';
    if (!RegExp(r'^\d+$').hasMatch(korisnik)) {
      pushPotpis = null;
      return;
    }
    if (pushDa) await _registrirajPush(korisnik);
  }

  Future<void> _registrirajPush(String korisnik) async {
    if (!firebaseSpreman) return;
    try {
      final fm = FirebaseMessaging.instance;
      final dozvola = await fm.requestPermission(alert: true, badge: true, sound: true);
      if (dozvola.authorizationStatus != AuthorizationStatus.authorized &&
          dozvola.authorizationStatus != AuthorizationStatus.provisional) {
        return;
      }
      String? apns = await fm.getAPNSToken();
      for (var i = 0; apns == null && i < 5; i++) {
        await Future<void>.delayed(const Duration(seconds: 1));
        apns = await fm.getAPNSToken();
      }
      if (apns == null) return;
      final token = await fm.getToken();
      if (token == null) return;
      final potpis = '$korisnik:$token';
      if (potpis == pushPotpis) return;
      final r = await web?.callAsyncJavaScript(functionBody: '''
        const meta = document.querySelector('meta[name=csrf-token]');
        if (!meta || location.origin !== 'https://kulinar.app') return false;
        const r = await fetch('/push/mobile/device', { method: 'POST', credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': meta.content },
          body: JSON.stringify({ token: token }) });
        return r.ok;
      ''', arguments: {'token': token});
      if (r?.value == true) pushPotpis = potpis;
    } catch (_) {
      // pokušat će ponovno na sljedećoj stranici
    }
  }

  void _pushSlusaj() {
    if (!firebaseSpreman) return;
    final fm = FirebaseMessaging.instance;
    fm.setForegroundNotificationPresentationOptions(alert: true, badge: true, sound: true);
    fm.getInitialMessage().then((m) {
      final url = m?.data['url'];
      if (url is String) otvori(url);
    });
    FirebaseMessaging.onMessageOpenedApp.listen((m) {
      final url = m.data['url'];
      if (url is String) otvori(url);
    });
    fm.onTokenRefresh.listen((_) {
      pushPotpis = null;
      _provjeriKorisnika();
    });
  }

  // ---------- izgled ----------

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: tamna,
      body: SafeArea(
        // web u načinu aplikacije ne dodaje razmak za donji rub, pa ga daje ljuska
        bottom: true,
        child: Stack(
          children: [
            InAppWebView(
              initialUrlRequest: URLRequest(url: WebUri('$origin/')),
              pullToRefreshController: osvjezi,
              initialSettings: InAppWebViewSettings(
                applicationNameForUserAgent: 'KulinarNative/$verzija iOS',
                javaScriptEnabled: true,
                useShouldOverrideUrlLoading: true,
                allowsBackForwardNavigationGestures: true,
                allowsInlineMediaPlayback: true,
                javaScriptCanOpenWindowsAutomatically: false,
                supportMultipleWindows: true,
                isFraudulentWebsiteWarningEnabled: true,
                sharedCookiesEnabled: true,
                underPageBackgroundColor: tamna,
                transparentBackground: true,
              ),
              onWebViewCreated: (c) {
                web = c;
                if (cekaUrl != null) {
                  final u = cekaUrl!;
                  cekaUrl = null;
                  otvori(u);
                }
              },
              shouldOverrideUrlLoading: _presretni,
              onCreateWindow: (c, akcija) async {
                // target="_blank": unutarnje u istom prikazu, vanjske izvan aplikacije
                final u = akcija.request.url;
                if (u != null) {
                  if (jeInterna(u)) {
                    otvori(u.toString());
                  } else {
                    await _vanjska(u);
                  }
                }
                return false;
              },
              onLoadStart: (c, u) => setState(() {
                ucitava = true;
                greska = false;
              }),
              onLoadStop: (c, u) async {
                osvjezi?.endRefreshing();
                setState(() => ucitava = false);
                await _provjeriKorisnika();
              },
              onReceivedError: (c, zahtjev, e) {
                if (zahtjev.isForMainFrame != false && e.type != WebResourceErrorType.CANCELLED) {
                  osvjezi?.endRefreshing();
                  setState(() {
                    greska = true;
                    ucitava = false;
                  });
                }
              },
              onReceivedHttpError: (c, zahtjev, odgovor) {
                if (zahtjev.isForMainFrame != false && (odgovor.statusCode ?? 0) >= 500) {
                  setState(() => greska = true);
                }
              },
            ),
            if (ucitava) const LinearProgressIndicator(minHeight: 3, color: narancasta, backgroundColor: Colors.transparent),
            if (greska) _greska(),
          ],
        ),
      ),
    );
  }

  Widget _greska() {
    return Positioned.fill(
      child: Container(
        color: tamna,
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.wifi_off, size: 56, color: narancasta),
            const SizedBox(height: 16),
            const Text('Kulinar trenutno nije dostupan.',
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white)),
            const SizedBox(height: 8),
            const Text('Provjeri internetsku vezu i pokušaj ponovno.',
                textAlign: TextAlign.center, style: TextStyle(color: Colors.white70)),
            const SizedBox(height: 24),
            FilledButton(
              onPressed: () {
                setState(() => greska = false);
                web?.reload();
              },
              child: const Text('Pokušaj ponovno'),
            ),
          ],
        ),
      ),
    );
  }
}
