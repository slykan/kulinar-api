package com.kulinar.app;

import android.appwidget.AppWidgetManager;
import android.content.Context;
import android.content.Intent;
import android.widget.RemoteViews;
import android.widget.RemoteViewsService;
import java.util.ArrayList;
import java.util.List;
import org.json.JSONArray;
import org.json.JSONObject;

/** Stavke za widget: učitava ih s weba (na pozadinskoj niti koju daje Android). */
public final class PopisWidgetService extends RemoteViewsService {
    /** Boje roka u widgetu (popis, kalendar, prozor dana). */
    static final int CRVENA = 0xFFE5484D, ZUTA = 0xFFF5C518, ZELENA = 0xFF2FB36B;

    @Override public RemoteViewsFactory onGetViewFactory(Intent intent) {
        return new Tvornica(getApplicationContext(), intent.getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, 0));
    }

    static final class Tvornica implements RemoteViewsFactory {
        /** true kad je zadnji onDataSetChanged dobio odgovor servera (za izravno osvježavanje iz pusha). */
        boolean ucitano;
        private final Context c;
        private final int widget;
        private final List<long[]> idovi = new ArrayList<>();
        private final List<String> tekstovi = new ArrayList<>();
        /** Termin stavke (npr. „Sutra 15:15”) i stanje: kasni | danas | kasnije; prazno kad nema termina. */
        private final List<String> rokovi = new ArrayList<>();
        private final List<String> stanja = new ArrayList<>();

        Tvornica(Context c, int widget) { this.c = c; this.widget = widget; }

        @Override public void onCreate() {}
        @Override public void onDestroy() {}

        @Override public void onDataSetChanged() {
            JSONObject d = PopisApi.podaci(PopisWidget.popis(c, widget));
            ucitano = d != null;
            if (d == null) return;   // nema mreže: ostavi zadnje stavke
            idovi.clear(); tekstovi.clear(); rokovi.clear(); stanja.clear();
            if (!d.optBoolean("prijavljen")) {
                PopisWidget.prefs(c).edit().putString("naziv_" + widget, "Prijavi se u Kulinar").apply();
            } else {
                JSONObject p = d.optJSONObject("popis");
                if (p != null) {
                    PopisWidget.prefs(c).edit()
                        .putLong("popis_" + widget, p.optLong("id"))
                        .putString("naziv_" + widget, p.optString("naziv", "Popis za kupnju"))
                        .putString("url_" + widget, p.optString("url"))
                        .apply();
                }
                JSONArray s = d.optJSONArray("stavke");
                for (int i = 0; s != null && i < s.length(); i++) {
                    JSONObject o = s.optJSONObject(i);
                    if (o == null) continue;
                    idovi.add(new long[]{o.optLong("id")});
                    tekstovi.add(o.optString("tekst"));
                    rokovi.add(o.optString("rok", ""));
                    stanja.add(o.optString("rok_stanje", ""));
                }
            }
            // naslov i boje u zaglavlju
            AppWidgetManager m = AppWidgetManager.getInstance(c);
            RemoteViews v = new RemoteViews(c.getPackageName(), R.layout.widget_popis);
            v.setTextViewText(R.id.w_naslov, PopisWidget.prefs(c).getString("naziv_" + widget, "Popis za kupnju") + "  ▾");
            m.partiallyUpdateAppWidget(widget, v);
        }

        @Override public int getCount() { return tekstovi.size(); }

        @Override public RemoteViews getViewAt(int i) {
            RemoteViews r = new RemoteViews(c.getPackageName(), R.layout.widget_stavka);
            if (i >= tekstovi.size()) return r;
            r.setTextViewText(R.id.s_tekst, tekstovi.get(i));
            int tekst = PopisWidget.bojaTeksta(c, widget);
            r.setTextColor(R.id.s_tekst, tekst);
            String rok = i < rokovi.size() ? rokovi.get(i) : "";
            if (rok.isEmpty()) {
                r.setViewVisibility(R.id.s_rok, android.view.View.GONE);
                r.setViewVisibility(R.id.s_crta, android.view.View.INVISIBLE);
            } else {
                String st = stanja.get(i);
                // crveno = isteklo, žuto = danas (blizu), zeleno = kasnije; ista boja za crtu lijevo i termin
                int boja = "kasni".equals(st) ? CRVENA : "danas".equals(st) ? ZUTA : ZELENA;
                r.setTextViewText(R.id.s_rok, "\uD83D\uDCC5 " + rok);
                r.setTextColor(R.id.s_rok, boja);
                r.setViewVisibility(R.id.s_rok, android.view.View.VISIBLE);
                r.setInt(R.id.s_crta, "setColorFilter", boja);
                r.setViewVisibility(R.id.s_crta, android.view.View.VISIBLE);
            }
            Intent popuna = new Intent().putExtra(PopisWidget.EXTRA_STAVKA, idovi.get(i)[0]);
            r.setOnClickFillInIntent(R.id.s_red, popuna);
            return r;
        }

        @Override public RemoteViews getLoadingView() { return null; }
        @Override public int getViewTypeCount() { return 1; }
        @Override public long getItemId(int i) { return i < idovi.size() ? idovi.get(i)[0] : i; }
        @Override public boolean hasStableIds() { return true; }
    }
}
