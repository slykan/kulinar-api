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

    /**
     * Nova stavka na popis (popisId 0 = aktivni). datum Y-m-d i sat H:i smiju biti null.
     * @return HTTP status, 0 ako nema mreže (401 = nije prijavljen, 422 = prepun popis / neispravno)
     */
    static int dodaj(long popisId, String tekst, String datum, String sat) {
        StringBuilder t = new StringBuilder("tekst=").append(enc(tekst));
        if (popisId > 0) t.append("&popis=").append(popisId);
        if (datum != null) t.append("&rok_datum=").append(enc(datum));
        if (datum != null && sat != null) t.append("&rok_vrijeme=").append(enc(sat));
        int[] status = {0};
        zahtjev("POST", "/popis/widget/dodaj", t.toString(), status);
        return status[0];
    }

    private static String enc(String s) {
        try { return java.net.URLEncoder.encode(s, "UTF-8"); } catch (Exception e) { return ""; }
    }

    private static String zahtjev(String metoda, String put, String tijelo) { return zahtjev(metoda, put, tijelo, null); }

    private static String zahtjev(String metoda, String put, String tijelo, int[] statusOut) {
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
            if (statusOut != null) statusOut[0] = status;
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
