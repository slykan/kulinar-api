package com.kulinar.app;

import android.webkit.CookieManager;
import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;
import java.util.List;
import org.json.JSONObject;

/**
 * Poziv weba za widget: prijava je ista kao u aplikaciji (kolačići WebViewa iz CookieManagera),
 * a server traži zaglavlje X-Kulinar-Widget umjesto CSRF tokena. Nove kolačiće (npr. obnovljena sesija) vraća u CookieManager.
 */
final class PopisApi {
    private PopisApi() {}

    /** @return {prijavljen, popisi[], popis{id,naziv,url}, stavke[{id,tekst}]} ili null ako nema mreže */
    static JSONObject podaci(long popisId) {
        String put = "/popis/widget/podaci" + (popisId > 0 ? "?popis=" + popisId : "");
        String odgovor = zahtjev("GET", put, null);
        try { return odgovor == null ? null : new JSONObject(odgovor); } catch (Exception e) { return null; }
    }

    static boolean kupljeno(long stavkaId) {
        return zahtjev("POST", "/popis/widget/" + stavkaId + "/kupljeno", "kupljeno=1") != null;
    }

    private static String zahtjev(String metoda, String put, String tijelo) {
        HttpURLConnection c = null;
        try {
            CookieManager cm = CookieManager.getInstance();
            c = (HttpURLConnection) new URL(NavigationPolicy.ORIGIN + put).openConnection();
            c.setRequestMethod(metoda);
            c.setConnectTimeout(10000);
            c.setReadTimeout(15000);
            c.setInstanceFollowRedirects(false);
            c.setRequestProperty("Accept", "application/json");
            c.setRequestProperty("X-Kulinar-Widget", "1");
            c.setRequestProperty("User-Agent", "KulinarNative/" + BuildConfig.VERSION_NAME + " Android widget");
            String kolacici = cm.getCookie(NavigationPolicy.ORIGIN);
            if (kolacici != null) c.setRequestProperty("Cookie", kolacici);
            if (tijelo != null) {
                c.setDoOutput(true);
                c.setRequestProperty("Content-Type", "application/x-www-form-urlencoded");
                try (OutputStream o = c.getOutputStream()) { o.write(tijelo.getBytes(StandardCharsets.UTF_8)); }
            }
            int status = c.getResponseCode();
            List<String> novi = c.getHeaderFields().get("Set-Cookie");
            if (novi != null) { for (String k : novi) cm.setCookie(NavigationPolicy.ORIGIN, k); cm.flush(); }
            if (status < 200 || status >= 300) return null;
            try (InputStream in = c.getInputStream(); ByteArrayOutputStream out = new ByteArrayOutputStream()) {
                byte[] b = new byte[8192]; int n;
                while ((n = in.read(b)) > 0) out.write(b, 0, n);
                return out.toString("UTF-8");
            }
        } catch (Exception e) {
            return null;
        } finally {
            if (c != null) c.disconnect();
        }
    }
}
