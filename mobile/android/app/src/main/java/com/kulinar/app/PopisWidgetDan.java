package com.kulinar.app;

import android.app.Activity;
import android.appwidget.AppWidgetManager;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.Typeface;
import android.os.Bundle;
import android.view.Gravity;
import android.view.View;
import android.widget.LinearLayout;
import android.widget.ScrollView;
import android.widget.TextView;
import java.util.Calendar;
import org.json.JSONArray;
import org.json.JSONObject;

/**
 * Mali prozor iz kalendara u widgetu: što je upisano za taj dan (sat i tekst). ✓ označi obavezu riješenom,
 * „+ Dodaj na ovaj dan” otvara brzo dodavanje s tim datumom.
 */
public final class PopisWidgetDan extends Activity {
    static final String EXTRA_DATUM = "datum";
    private static final String[] DANI = {"nedjelja", "ponedjeljak", "utorak", "srijeda", "četvrtak", "petak", "subota"};
    private static final int NARANCASTA = 0xFFE85D04;
    private static final int ZELENI_GUMB = 0xFF5FD38D;

    private int widget;
    private String datum;
    private LinearLayout lista;
    private TextView poruka;

    @Override protected void onCreate(Bundle state) {
        super.onCreate(state);
        widget = getIntent().getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, AppWidgetManager.INVALID_APPWIDGET_ID);
        datum = getIntent().getStringExtra(EXTRA_DATUM);
        if (datum == null || !datum.matches("\\d{4}-\\d{2}-\\d{2}")) { finish(); return; }

        int pad = dp(20);
        LinearLayout k = new LinearLayout(this);
        k.setOrientation(LinearLayout.VERTICAL);
        k.setPadding(pad, pad, pad, dp(10));

        String[] d = datum.split("-");
        Calendar c = Calendar.getInstance();
        c.set(Integer.parseInt(d[0]), Integer.parseInt(d[1]) - 1, Integer.parseInt(d[2]));
        String dan = DANI[c.get(Calendar.DAY_OF_WEEK) - 1];
        k.addView(tekst(Character.toUpperCase(dan.charAt(0)) + dan.substring(1) + ", " + d[2] + "." + d[1] + "." + d[0] + ".", 19, true, Color.WHITE));
        String naziv = widget != AppWidgetManager.INVALID_APPWIDGET_ID ? PopisWidget.prefs(this).getString("naziv_" + widget, "") : "";
        if (!naziv.isEmpty()) k.addView(tekst(naziv, 14, false, 0x99FFFFFF));
        k.addView(razmak(10));

        poruka = tekst("Učitavam…", 15, false, 0xB3FFFFFF);
        k.addView(poruka);
        lista = new LinearLayout(this);
        lista.setOrientation(LinearLayout.VERTICAL);
        k.addView(lista);
        k.addView(razmak(10));

        LinearLayout gumbi = new LinearLayout(this);
        gumbi.setGravity(Gravity.END);
        gumbi.setPadding(0, 0, 0, dp(6));
        TextView zatvori = gumb("Zatvori", 0xDDFFFFFF, 0x1FFFFFFF, 0x66FFFFFF);
        zatvori.setOnClickListener(v -> finish());
        TextView dodaj = gumb("+ Dodaj na ovaj dan", Color.WHITE, NARANCASTA, NARANCASTA);
        ((LinearLayout.LayoutParams) dodaj.getLayoutParams()).setMarginStart(dp(10));
        dodaj.setOnClickListener(v -> {
            Intent i = new Intent(this, PopisWidgetDodaj.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, widget)
                .putExtra(EXTRA_DATUM, datum).addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            startActivity(i);
            finish();
        });
        gumbi.addView(zatvori);
        gumbi.addView(dodaj);
        k.addView(gumbi);

        ScrollView s = new ScrollView(this);
        s.addView(k);
        setContentView(s);
        getWindow().setLayout(Math.min(getResources().getDisplayMetrics().widthPixels - dp(24), dp(420)), LinearLayout.LayoutParams.WRAP_CONTENT);
        ucitaj();
    }

    private void ucitaj() {
        long popis = widget != AppWidgetManager.INVALID_APPWIDGET_ID ? PopisWidget.popis(this, widget) : 0;
        new Thread(() -> {
            JSONObject d = PopisApi.podaci(popis);
            runOnUiThread(() -> prikazi(d));
        }).start();
    }

    private void prikazi(JSONObject d) {
        if (isFinishing()) return;
        lista.removeAllViews();
        if (d == null) { poruka.setText("Nema veze s internetom."); return; }
        if (!d.optBoolean("prijavljen")) { poruka.setText("Prijavi se u aplikaciji Kulinar."); return; }
        JSONArray s = d.optJSONArray("stavke");
        int n = 0;
        for (int i = 0; s != null && i < s.length(); i++) {
            JSONObject o = s.optJSONObject(i);
            if (o == null || !datum.equals(o.optString("datum", ""))) continue;
            String sat = o.isNull("sat") ? "" : o.optString("sat", "");
            lista.addView(red(o.optLong("id"), sat, o.optString("tekst")));
            n++;
        }
        poruka.setVisibility(n == 0 ? View.VISIBLE : View.GONE);
        if (n == 0) poruka.setText("Za ovaj dan nema ništa upisano.");
    }

    private View red(long id, String sat, String t) {
        LinearLayout r = new LinearLayout(this);
        r.setGravity(Gravity.CENTER_VERTICAL);
        r.setPadding(0, dp(6), 0, dp(6));
        TextView vrijeme = tekst(sat.isEmpty() ? "cijeli dan" : sat, sat.isEmpty() ? 12 : 15, true, isteklo(sat) ? PopisWidgetService.CRVENA
            : datum.equals(KalendarWidgetService.ymd(Calendar.getInstance())) ? PopisWidgetService.ZUTA : PopisWidgetService.ZELENA);
        vrijeme.setMinWidth(dp(64));
        r.addView(vrijeme);
        TextView opis = tekst(t, 16, false, Color.WHITE);
        r.addView(opis, new LinearLayout.LayoutParams(0, LinearLayout.LayoutParams.WRAP_CONTENT, 1));
        TextView gotovo = gumb("✓ Gotovo", ZELENI_GUMB, 0x2E5FD38D, ZELENI_GUMB);
        gotovo.setContentDescription("Označi riješeno");
        ((LinearLayout.LayoutParams) gotovo.getLayoutParams()).setMarginStart(dp(10));
        gotovo.setOnClickListener(v -> {
            gotovo.setEnabled(false);
            new Thread(() -> {
                boolean ok = PopisApi.kupljeno(id);
                runOnUiThread(() -> {
                    if (isFinishing()) return;
                    if (ok) { gotovo.setText("Riješeno"); r.setAlpha(0.35f); opis.setPaintFlags(opis.getPaintFlags() | android.graphics.Paint.STRIKE_THRU_TEXT_FLAG); PopisWidget.osvjezi(this); }
                    else gotovo.setEnabled(true);
                });
            }).start();
        });
        r.addView(gotovo);
        return r;
    }

    /** Je li rok prošao: prošli dan, ili danas s prošlim satom. */
    private boolean isteklo(String sat) {
        String danas = KalendarWidgetService.ymd(Calendar.getInstance());
        int usporedba = datum.compareTo(danas);
        if (usporedba != 0) return usporedba < 0;
        if (sat.isEmpty()) return false;
        Calendar c = Calendar.getInstance();
        return sat.compareTo(String.format(java.util.Locale.ROOT, "%02d:%02d", c.get(Calendar.HOUR_OF_DAY), c.get(Calendar.MINUTE))) < 0;
    }

    private TextView tekst(String t, int sp, boolean bold, int boja) {
        TextView v = new TextView(this);
        v.setText(t);
        v.setTextSize(sp);
        v.setTextColor(boja);
        if (bold) v.setTypeface(v.getTypeface(), Typeface.BOLD);
        return v;
    }

    /** Gumb kao zaobljena pilula (tekst, podloga, obrub). */
    private TextView gumb(String t, int boja, int podloga, int obrub) {
        TextView g = tekst(t, 14, true, boja);
        g.setGravity(Gravity.CENTER);
        g.setPadding(dp(16), dp(9), dp(16), dp(9));
        g.setBackground(pilula(podloga, obrub));
        g.setClickable(true);
        g.setFocusable(true);
        g.setLayoutParams(new LinearLayout.LayoutParams(LinearLayout.LayoutParams.WRAP_CONTENT, LinearLayout.LayoutParams.WRAP_CONTENT));
        return g;
    }

    /** Zaobljeni gumb: blaga zelena podloga s obrubom, da se vidi da je gumb. */
    private android.graphics.drawable.Drawable pilula(int podloga, int obrub) {
        android.graphics.drawable.GradientDrawable g = new android.graphics.drawable.GradientDrawable();
        g.setColor(podloga);
        g.setStroke(dp(1), obrub);
        g.setCornerRadius(dp(18));
        return new android.graphics.drawable.RippleDrawable(android.content.res.ColorStateList.valueOf(0x40FFFFFF), g, null);
    }

    private View razmak(int h) { View v = new View(this); v.setLayoutParams(new LinearLayout.LayoutParams(1, dp(h))); return v; }

    private int dp(int v) { return Math.round(v * getResources().getDisplayMetrics().density); }
}
