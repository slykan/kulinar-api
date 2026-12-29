package com.kulinar.app;

import android.app.Activity;
import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.graphics.Color;
import android.net.Uri;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.view.Gravity;
import android.view.View;
import android.webkit.CookieManager;
import android.webkit.WebResourceError;
import android.webkit.WebResourceRequest;
import android.webkit.WebResourceResponse;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

/**
 * Kulinar: WebView oko https://kulinar.app (isti Laravel web kao na računalu), po uzoru na AgroLog.
 * Google prijava ide preko vanjskog preglednika i jednokratnog koda (kulinar://auth/google).
 */
public class MainActivity extends Activity {
    private static final int BG = Color.parseColor("#181818");
    private static final int REQUEST_FILE = 45;
    private WebView web;
    private LinearLayout error;
    private ProgressBar progress;
    private String retryUrl = NavigationPolicy.HOME;
    private boolean failed;
    private boolean splashReady;
    private final Handler launchHandler = new Handler(Looper.getMainLooper());
    private final Runnable releaseSplash = () -> splashReady = true;
    private android.webkit.ValueCallback<Uri[]> fileCallback;
    private NativePush nativePush;

    @Override public void onCreate(Bundle state) {
        setTheme(R.style.AppTheme);
        super.onCreate(state);
        nativePush = new NativePush(this);
        LinearLayout root = new LinearLayout(this);
        root.setOrientation(LinearLayout.VERTICAL);
        root.setBackgroundColor(BG);
        if (android.os.Build.VERSION.SDK_INT >= 30) {
            root.setOnApplyWindowInsetsListener((view, insets) -> {
                android.graphics.Insets bars = insets.getInsets(
                    android.view.WindowInsets.Type.systemBars() | android.view.WindowInsets.Type.ime());
                view.setPadding(bars.left, bars.top, bars.right, bars.bottom);
                return insets;
            });
        } else {
            root.setOnApplyWindowInsetsListener((view, insets) -> {
                view.setPadding(insets.getSystemWindowInsetLeft(), insets.getSystemWindowInsetTop(),
                    insets.getSystemWindowInsetRight(), insets.getSystemWindowInsetBottom());
                return insets;
            });
        }
        progress = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progress.setIndeterminate(true);
        root.addView(progress, new LinearLayout.LayoutParams(-1, 5));

        error = new LinearLayout(this);
        error.setOrientation(LinearLayout.VERTICAL);
        error.setGravity(Gravity.CENTER);
        error.setPadding(32, 32, 32, 32);
        TextView message = new TextView(this);
        message.setText("Kulinar trenutno nije dostupan.\nProvjeri internetsku vezu i pokušaj ponovno.");
        message.setTextColor(Color.parseColor("#F2EFE9"));
        message.setGravity(Gravity.CENTER);
        error.addView(message);
        Button retry = new Button(this);
        retry.setText("Pokušaj ponovno");
        retry.setOnClickListener(v -> reload());
        error.addView(retry);
        error.setVisibility(View.GONE);
        root.addView(error, new LinearLayout.LayoutParams(-1, 0, 1));

        web = new WebView(this);
        web.setBackgroundColor(BG);
        root.addView(web, new LinearLayout.LayoutParams(-1, 0, 1));
        setContentView(root);
        // Splash ostaje dok se prvi ekran ne prikaže, najviše 8 sekundi.
        root.getViewTreeObserver().addOnPreDrawListener(new android.view.ViewTreeObserver.OnPreDrawListener() {
            @Override public boolean onPreDraw() {
                if (!splashReady) return false;
                root.getViewTreeObserver().removeOnPreDrawListener(this);
                return true;
            }
        });
        launchHandler.postDelayed(releaseSplash, 8000);

        WebSettings settings = web.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setDomStorageEnabled(true);
        settings.setAllowFileAccess(false);
        settings.setAllowContentAccess(false);
        settings.setMixedContentMode(WebSettings.MIXED_CONTENT_NEVER_ALLOW);
        settings.setUserAgentString(settings.getUserAgentString() + " KulinarNative/" + BuildConfig.VERSION_NAME + " Android");
        CookieManager.getInstance().setAcceptCookie(true);
        // AdSense (WebView API for Ads) treba kolačiće trećih strana i registraciju WebViewa.
        CookieManager.getInstance().setAcceptThirdPartyCookies(web, true);
        settings.setMediaPlaybackRequiresUserGesture(false);
        com.google.android.gms.ads.MobileAds.registerWebView(web);
        WebView.setWebContentsDebuggingEnabled(BuildConfig.DEBUG);

        web.setWebChromeClient(new android.webkit.WebChromeClient() {
            // slika recepta i profilna slika: sistemski odabir datoteke (galerija ili kamera)
            @Override public boolean onShowFileChooser(WebView view, android.webkit.ValueCallback<Uri[]> callback, FileChooserParams params) {
                if (!NavigationPolicy.isInternal(view.getUrl())) { callback.onReceiveValue(null); return true; }
                if (fileCallback != null) fileCallback.onReceiveValue(null);
                fileCallback = callback;
                try {
                    startActivityForResult(params.createIntent(), REQUEST_FILE);
                } catch (ActivityNotFoundException e) {
                    fileCallback = null;
                    callback.onReceiveValue(null);
                    toast("Nema aplikacije za odabir slike.");
                }
                return true;
            }
        });
        web.setWebViewClient(new WebViewClient() {
            @Override public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                Uri uri = request.getUrl();
                if (!request.isForMainFrame()) {
                    // Oglasi su u iframeovima: https se smije učitati u okviru, klik na oglas otvara preglednik.
                    String u = uri.toString();
                    if (NavigationPolicy.isInternal(u)) return false;
                    if (request.hasGesture() && NavigationPolicy.isAllowedExternal(u)) {
                        openExternal(uri, "Nema aplikacije za otvaranje poveznice.");
                        return true;
                    }
                    return !"https".equalsIgnoreCase(uri.getScheme());
                }
                if (NavigationPolicy.isPrintRequest(uri.toString())) {
                    printPage();
                    return true;
                }
                if (NavigationPolicy.isInternal(uri.toString())) {
                    String path = uri.getPath() == null ? "" : uri.getPath();
                    // Google ne dopušta prijavu u WebViewu: pripremi sesiju pa otvori preglednik
                    if ("/prijava/google".equals(path)) {
                        web.loadUrl(NavigationPolicy.ORIGIN + "/prijava/google/mobilno");
                        return true;
                    }
                    if ("/prijava/google/mobilno/pokreni".equals(path)) {
                        openExternal(uri, "Za Google prijavu potreban je preglednik.");
                        return true;
                    }
                    return false;
                }
                if (NavigationPolicy.isAllowedExternal(uri.toString())) {
                    String scheme = uri.getScheme() == null ? "" : uri.getScheme();
                    openExternal(uri, "viber".equals(scheme) ? "Viber nije instaliran na ovom mobitelu."
                        : "whatsapp".equals(scheme) ? "WhatsApp nije instaliran na ovom mobitelu."
                        : "Nema aplikacije za otvaranje poveznice.");
                }
                return true;
            }
            @Override public void onPageStarted(WebView view, String url, android.graphics.Bitmap icon) {
                failed = false;
                if (NavigationPolicy.isInternal(url)) retryUrl = url;
                progress.setVisibility(View.VISIBLE);
                error.setVisibility(View.GONE);
                web.setVisibility(View.VISIBLE);
            }
            @Override public void onPageFinished(WebView view, String url) {
                finishSplash();
                progress.setVisibility(View.GONE);
                CookieManager.getInstance().flush();
                nativePush.sync(web);
                if (failed) showError();
            }
            @Override public void onPageCommitVisible(WebView view, String url) { finishSplash(); }
            @Override public void onReceivedError(WebView view, WebResourceRequest request, WebResourceError reason) {
                if (request.isForMainFrame()) showError();
            }
            @Override public void onReceivedHttpError(WebView view, WebResourceRequest request, WebResourceResponse response) {
                if (request.isForMainFrame() && response.getStatusCode() >= 500) showError();
            }
        });
        if (android.os.Build.VERSION.SDK_INT >= 33) {
            getOnBackInvokedDispatcher().registerOnBackInvokedCallback(0, this::goBack);
        }
        if (!handleGoogleReturn(getIntent()) && !handlePush(getIntent()) && !handleLink(getIntent())) {
            if (state == null || web.restoreState(state) == null) web.loadUrl(NavigationPolicy.HOME);
        }
    }

    private void toast(String message) { Toast.makeText(this, message, Toast.LENGTH_LONG).show(); }

    private void openExternal(Uri uri, String failMessage) {
        try { startActivity(new Intent(Intent.ACTION_VIEW, uri).addCategory(Intent.CATEGORY_BROWSABLE)); }
        catch (ActivityNotFoundException e) { toast(failMessage); }
    }

    @Override protected void onNewIntent(Intent intent) {
        super.onNewIntent(intent);
        setIntent(intent);
        if (!handleGoogleReturn(intent) && !handlePush(intent)) handleLink(intent);
    }

    /** Dodir na obavijest: otvori njezinu poveznicu (samo kulinar.app). */
    private boolean handlePush(Intent intent) {
        String url = intent.getStringExtra("push_url");
        intent.removeExtra("push_url");
        if (url == null) return false;
        web.loadUrl(NavigationPolicy.isInternal(url) ? url : NavigationPolicy.HOME);
        return true;
    }

    @Override public void onRequestPermissionsResult(int requestCode, String[] permissions, int[] results) {
        super.onRequestPermissionsResult(requestCode, permissions, results);
        if (requestCode == NativePush.REQUEST_PERMISSION) nativePush.sync(web);
    }

    @Override protected void onResume() {
        super.onResume();
        if (web != null) nativePush.sync(web);
    }

    /** Poveznica https://kulinar.app/... otvorena iz druge aplikacije. */
    private boolean handleLink(Intent intent) {
        Uri uri = intent.getData();
        if (uri == null || !NavigationPolicy.isInternal(uri.toString())) return false;
        intent.setData(null);
        web.loadUrl(uri.toString());
        return true;
    }

    private boolean handleGoogleReturn(Intent intent) {
        Uri uri = intent.getData();
        if (uri == null || !"kulinar".equals(uri.getScheme()) || !"auth".equals(uri.getHost())
            || !"/google".equals(uri.getPath())) return false;
        // Iskorišteni povratak ne smije se ponoviti pri ponovnom stvaranju Activityja.
        intent.setData(null);
        String code = uri.getQueryParameter("code"), state = uri.getQueryParameter("state");
        if (code == null || state == null || !code.matches("[a-f0-9]{64}") || !state.matches("[a-f0-9]{64}")) {
            toast("Google prijava nije dovršena. Pokušaj ponovno.");
            web.loadUrl(NavigationPolicy.ORIGIN + "/prijava");
            return true;
        }
        // Server provjerava kod prema sesiji WebViewa koja je pokrenula prijavu; fragment ne ide u HTTP zahtjev ni logove.
        web.loadUrl(NavigationPolicy.ORIGIN + "/prijava/google/mobilno/povratak#code=" + code + "&state=" + state);
        return true;
    }

    @Override protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode != REQUEST_FILE || fileCallback == null) return;
        fileCallback.onReceiveValue(android.webkit.WebChromeClient.FileChooserParams.parseResult(resultCode, data));
        fileCallback = null;
    }

    /** Ispis / spremanje u PDF (recept, kalkulator, tablica kalorija). */
    private void printPage() {
        android.print.PrintManager manager = (android.print.PrintManager) getSystemService(PRINT_SERVICE);
        String naslov = web.getTitle() == null || web.getTitle().isEmpty() ? "Kulinar" : web.getTitle();
        android.print.PrintAttributes atributi = new android.print.PrintAttributes.Builder()
            .setMediaSize(android.print.PrintAttributes.MediaSize.ISO_A4).build();
        try { manager.print(naslov, web.createPrintDocumentAdapter(naslov), atributi); }
        catch (RuntimeException e) { toast("Ispis nije uspio. Pokušaj ponovno."); }
    }

    private void showError() {
        finishSplash();
        failed = true;
        progress.setVisibility(View.GONE);
        web.setVisibility(View.GONE);
        error.setVisibility(View.VISIBLE);
    }
    private void finishSplash() {
        splashReady = true;
        launchHandler.removeCallbacks(releaseSplash);
    }
    private void reload() { web.loadUrl(retryUrl); }
    private void goBack() { if (web.canGoBack()) web.goBack(); else finish(); }
    // API 26–32; API 33+ koristi OnBackInvokedCallback iznad.
    @android.annotation.SuppressLint("GestureBackNavigation")
    @Override public void onBackPressed() { goBack(); }
    @Override protected void onSaveInstanceState(Bundle state) { super.onSaveInstanceState(state); web.saveState(state); }
    // izlazak iz aplikacije: spremi kolačiće (widget ih koristi) i osvježi widget popisa
    @Override protected void onPause() { CookieManager.getInstance().flush(); PopisWidget.osvjezi(this); super.onPause(); }
    @Override protected void onDestroy() { launchHandler.removeCallbacks(releaseSplash); web.destroy(); super.onDestroy(); }
}
