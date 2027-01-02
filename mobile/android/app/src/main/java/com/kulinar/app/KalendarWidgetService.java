package com.kulinar.app;

import android.appwidget.AppWidgetManager;
import android.content.Context;
import android.content.Intent;
import android.view.View;
import android.widget.RemoteViews;
import android.widget.RemoteViewsService;
import java.util.ArrayList;
import java.util.Calendar;
import java.util.HashMap;
import java.util.List;
import java.util.Locale;
import java.util.Map;
import org.json.JSONArray;
import org.json.JSONObject;

/**
 * Mreža dana za widget u načinu „Kalendar”: tjedni od ponedjeljka, dani s obavezama imaju točkice (do 3)
 * i sat prve obaveze. Prošli dan s neriješenom obavezom ima crvene točkice, danas žute, dani koji dolaze zelene. Dodir na dan otvara PopisWidgetDan.
 */
public final class KalendarWidgetService extends RemoteViewsService {
    static final String[] MJESECI = {"Siječanj", "Veljača", "Ožujak", "Travanj", "Svibanj", "Lipanj",
        "Srpanj", "Kolovoz", "Rujan", "Listopad", "Studeni", "Prosinac"};

    @Override public RemoteViewsFactory onGetViewFactory(Intent intent) {
        return new Tvornica(getApplicationContext(), intent.getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, 0));
    }

    /** Prvi dan prikazanog mjeseca (pomak od trenutnog iz postavki widgeta). */
    static Calendar mjesec(Context c, int widget) {
        Calendar m = Calendar.getInstance();
        m.set(Calendar.DAY_OF_MONTH, 1);
        m.set(Calendar.HOUR_OF_DAY, 12); m.set(Calendar.MINUTE, 0); m.set(Calendar.SECOND, 0); m.set(Calendar.MILLISECOND, 0);
        m.add(Calendar.MONTH, PopisWidget.prefs(c).getInt("mjesec_" + widget, 0));
        return m;
    }

    static String naslovMjeseca(Calendar m) { return MJESECI[m.get(Calendar.MONTH)] + " " + m.get(Calendar.YEAR) + "."; }

    static String ymd(Calendar d) {
        return String.format(Locale.ROOT, "%04d-%02d-%02d", d.get(Calendar.YEAR), d.get(Calendar.MONTH) + 1, d.get(Calendar.DAY_OF_MONTH));
    }

    static final class Tvornica implements RemoteViewsFactory {
        /** true kad je zadnji onDataSetChanged dobio odgovor servera (za izravno osvježavanje iz pusha). */
        boolean ucitano;
        private final Context c;
        private final int widget;
        private final List<String> dani = new ArrayList<>();          // Y-m-d svake ćelije
        private final List<Boolean> uMjesecu = new ArrayList<>();
        /** Y-m-d → broj obaveza i sat prve (stavke su s servera već poredane po roku). */
        private final Map<String, Integer> broj = new HashMap<>();
        private final Map<String, String> prviSat = new HashMap<>();

        Tvornica(Context c, int widget) { this.c = c; this.widget = widget; }

        @Override public void onCreate() {}
        @Override public void onDestroy() {}

        @Override public void onDataSetChanged() {
            JSONObject d = PopisApi.podaci(PopisWidget.popis(c, widget));
            ucitano = d != null;
            if (d != null) {
                broj.clear(); prviSat.clear();
                if (!d.optBoolean("prijavljen")) {
                    PopisWidget.prefs(c).edit().putString("naziv_" + widget, "Prijavi se u Kulinar").apply();
                } else {
                    JSONObject p = d.optJSONObject("popis");
                    if (p != null) {
                        PopisWidget.prefs(c).edit()
                            .putLong("popis_" + widget, p.optLong("id"))
                            .putString("naziv_" + widget, p.optString("naziv", "Popis"))
                            .putString("url_" + widget, p.optString("url"))
                            .apply();
                    }
                    JSONArray s = d.optJSONArray("stavke");
                    for (int i = 0; s != null && i < s.length(); i++) {
                        JSONObject o = s.optJSONObject(i);
                        String dat = o == null ? "" : o.optString("datum", "");
                        if (dat.isEmpty()) continue;
                        broj.put(dat, broj.containsKey(dat) ? broj.get(dat) + 1 : 1);
                        String sat = o.isNull("sat") ? "" : o.optString("sat", "");
                        if (!sat.isEmpty() && !prviSat.containsKey(dat)) prviSat.put(dat, sat);
                    }
                }
            }

            // ćelije: od ponedjeljka prije 1. u mjesecu do nedjelje nakon zadnjeg dana (5 ili 6 tjedana)
            dani.clear(); uMjesecu.clear();
            Calendar m = mjesec(c, widget);
            int mj = m.get(Calendar.MONTH);
            Calendar dan = (Calendar) m.clone();
            int pomak = (dan.get(Calendar.DAY_OF_WEEK) + 5) % 7;   // pon = 0
            dan.add(Calendar.DAY_OF_MONTH, -pomak);
            Calendar kraj = (Calendar) m.clone();
            kraj.set(Calendar.DAY_OF_MONTH, m.getActualMaximum(Calendar.DAY_OF_MONTH));
            int doNedjelje = (8 - kraj.get(Calendar.DAY_OF_WEEK)) % 7;   // nedjelja = 0
            kraj.add(Calendar.DAY_OF_MONTH, doNedjelje);
            while (!dan.after(kraj)) {
                dani.add(ymd(dan));
                uMjesecu.add(dan.get(Calendar.MONTH) == mj);
                dan.add(Calendar.DAY_OF_MONTH, 1);
            }
            zaglavlje();
        }

        /** Naziv popisa i mjesec s brojem obaveza u zaglavlju widgeta. */
        void zaglavlje() {
            Calendar m = mjesec(c, widget);
            AppWidgetManager am = AppWidgetManager.getInstance(c);
            RemoteViews v = new RemoteViews(c.getPackageName(), R.layout.widget_kalendar);
            v.setTextViewText(R.id.w_naslov, PopisWidget.prefs(c).getString("naziv_" + widget, "Popis") + "  ▾");
            // u naslovu mjeseca i broj obaveza u tom mjesecu, da se odmah vidi ima li ih
            String pref = ymd(m).substring(0, 7);
            int uMj = 0;
            for (Map.Entry<String, Integer> e : broj.entrySet()) if (e.getKey().startsWith(pref)) uMj += e.getValue();
            v.setTextViewText(R.id.w_k_mjesec, naslovMjeseca(m) + (uMj > 0 ? "  · " + uMj : ""));
            am.partiallyUpdateAppWidget(widget, v);
        }

        @Override public int getCount() { return dani.size(); }

        @Override public RemoteViews getViewAt(int i) {
            RemoteViews r = new RemoteViews(c.getPackageName(), R.layout.widget_dan);
            if (i >= dani.size()) return r;
            String dat = dani.get(i);
            int tekst = PopisWidget.bojaTeksta(c, widget);
            boolean ovaj = uMjesecu.get(i);
            String danas = ymd(Calendar.getInstance());
            boolean jeDanas = dat.equals(danas);

            r.setTextViewText(R.id.d_broj, String.valueOf(Integer.parseInt(dat.substring(8))));
            if (jeDanas) {
                r.setInt(R.id.d_broj, "setBackgroundResource", R.drawable.widget_danas);
                r.setTextColor(R.id.d_broj, 0xFFFFFFFF);
            } else {
                r.setInt(R.id.d_broj, "setBackgroundResource", 0);
                r.setTextColor(R.id.d_broj, ovaj ? tekst : (tekst & 0x00FFFFFF) | 0x55000000);
            }

            Integer n = broj.get(dat);
            if (n == null || n == 0) {
                r.setTextViewText(R.id.d_oznaka, "");
                r.setInt(R.id.d_celija, "setBackgroundResource", 0);
            } else {
                String tocke = n >= 3 ? "•••" : n == 2 ? "••" : "•";
                String sat = prviSat.get(dat);
                r.setTextViewText(R.id.d_oznaka, tocke + (sat != null ? " " + sat : ""));
                int usp = dat.compareTo(danas);   // crveno isteklo, žuto danas, zeleno kasnije
                r.setTextColor(R.id.d_oznaka, usp < 0 ? PopisWidgetService.CRVENA : usp == 0 ? PopisWidgetService.ZUTA : PopisWidgetService.ZELENA);
                // cijelo polje lagano obojeno istom bojom
                r.setInt(R.id.d_celija, "setBackgroundResource", usp < 0 ? R.drawable.widget_dan_crveno : usp == 0 ? R.drawable.widget_dan_zuto : R.drawable.widget_dan_zeleno);
            }
            r.setOnClickFillInIntent(R.id.d_celija, new Intent().putExtra(PopisWidgetDan.EXTRA_DATUM, dat));
            return r;
        }

        @Override public RemoteViews getLoadingView() { return null; }
        @Override public int getViewTypeCount() { return 1; }
        @Override public long getItemId(int i) { return i < dani.size() ? Long.parseLong(dani.get(i).replace("-", "")) : i; }
        @Override public boolean hasStableIds() { return false; }
    }
}
