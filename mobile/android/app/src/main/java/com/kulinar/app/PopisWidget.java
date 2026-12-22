package com.kulinar.app;

import android.app.PendingIntent;
import android.appwidget.AppWidgetManager;
import android.appwidget.AppWidgetProvider;
import android.content.ComponentName;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.net.Uri;
import android.os.Bundle;
import android.widget.RemoteViews;

/** Widget „Popis za kupnju”: odabrani popis, kvačica na stavci označi kupljeno, + dodaje u malom prozoru (bez otvaranja aplikacije). */
public final class PopisWidget extends AppWidgetProvider {
    static final String PREFS = "popis_widget";
    static final String KUPI = "com.kulinar.app.widget.KUPI";
    static final String OSVJEZI = "com.kulinar.app.widget.OSVJEZI";
    static final String EXTRA_STAVKA = "stavka";

    /** Pozadine: naziv, boja (ARGB), tamni tekst. */
    static final String[] POZADINE_NAZIVI = {"Tamna", "Tamna poluprozirna", "Prozirna", "Bijela", "Bijela poluprozirna", "Narančasta"};
    static final int[] POZADINE_BOJE = {0xFF1E1E1E, 0x991E1E1E, 0x00000000, 0xFFFFFFFF, 0xB3FFFFFF, 0xFFE85D04};
    static final boolean[] POZADINE_TAMNI_TEKST = {false, false, false, true, true, false};

    static SharedPreferences prefs(Context c) { return c.getSharedPreferences(PREFS, Context.MODE_PRIVATE); }
    static int pozadina(Context c, int id) { return Math.max(0, Math.min(POZADINE_BOJE.length - 1, prefs(c).getInt("pozadina_" + id, 0))); }
    static long popis(Context c, int id) { return prefs(c).getLong("popis_" + id, 0); }
    static int bojaTeksta(Context c, int id) { return POZADINE_TAMNI_TEKST[pozadina(c, id)] ? 0xFF1D1A17 : 0xFFFFFFFF; }

    @Override public void onUpdate(Context c, AppWidgetManager m, int[] ids) {
        for (int id : ids) nacrtaj(c, m, id);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_lista);
    }

    @Override public void onDeleted(Context c, int[] ids) {
        SharedPreferences.Editor e = prefs(c).edit();
        for (int id : ids) e.remove("pozadina_" + id).remove("popis_" + id).remove("naziv_" + id).remove("url_" + id);
        e.apply();
    }

    @Override public void onAppWidgetOptionsChanged(Context c, AppWidgetManager m, int id, Bundle o) { nacrtaj(c, m, id); }

    @Override public void onReceive(Context c, Intent intent) {
        super.onReceive(c, intent);
        String a = intent.getAction();
        if (KUPI.equals(a)) {
            long stavka = intent.getLongExtra(EXTRA_STAVKA, 0);
            if (stavka <= 0) return;
            PendingResult r = goAsync();
            new Thread(() -> {
                try { PopisApi.kupljeno(stavka); osvjezi(c); } finally { r.finish(); }
            }).start();
        } else if (OSVJEZI.equals(a)) {
            osvjezi(c);
        }
    }

    /** Ponovno učitaj sve widgete (poziva aplikacija nakon promjene, push i gumb ↻). */
    static void osvjezi(Context c) {
        AppWidgetManager m = AppWidgetManager.getInstance(c);
        int[] ids = m.getAppWidgetIds(new ComponentName(c, PopisWidget.class));
        if (ids.length == 0) return;
        for (int id : ids) nacrtaj(c, m, id);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_lista);
    }

    static void nacrtaj(Context c, AppWidgetManager m, int id) {
        RemoteViews v = new RemoteViews(c.getPackageName(), R.layout.widget_popis);
        int p = pozadina(c, id), boja = POZADINE_BOJE[p], tekst = bojaTeksta(c, id);
        v.setInt(R.id.w_pozadina, "setColorFilter", boja | 0xFF000000);
        v.setInt(R.id.w_pozadina, "setImageAlpha", (boja >>> 24) & 0xFF);
        v.setTextColor(R.id.w_naslov, tekst);
        v.setTextColor(R.id.w_prazno, (tekst & 0x00FFFFFF) | 0xB3000000);
        for (int ik : new int[]{R.id.w_osvjezi, R.id.w_dodaj, R.id.w_postavke}) v.setInt(ik, "setColorFilter", tekst);
        String naziv = prefs(c).getString("naziv_" + id, "Popis za kupnju");
        v.setTextViewText(R.id.w_naslov, naziv + "  ▾");

        // lista stavki (RemoteViewsService); jedinstveni URI po widgetu da Android ne miješa adaptere
        Intent servis = new Intent(c, PopisWidgetService.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id);
        servis.setData(Uri.parse("kulinar://widget/" + id));
        v.setRemoteAdapter(R.id.w_lista, servis);
        v.setEmptyView(R.id.w_lista, R.id.w_prazno);

        // dodir na stavku → broadcast KUPI (popunjava se id stavke)
        Intent kupi = new Intent(c, PopisWidget.class).setAction(KUPI);
        v.setPendingIntentTemplate(R.id.w_lista, PendingIntent.getBroadcast(c, id, kupi, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_MUTABLE));

        Intent osv = new Intent(c, PopisWidget.class).setAction(OSVJEZI);
        v.setOnClickPendingIntent(R.id.w_osvjezi, PendingIntent.getBroadcast(c, 0, osv, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE));

        String url = prefs(c).getString("url_" + id, NavigationPolicy.ORIGIN + "/moj-kulinar?tab=popis");
        // + → mali prozor za brzo dodavanje (bez otvaranja aplikacije)
        Intent dodaj = new Intent(c, PopisWidgetDodaj.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        dodaj.setData(Uri.parse("kulinar://widget-dodaj/" + id));
        v.setOnClickPendingIntent(R.id.w_dodaj, PendingIntent.getActivity(c, id * 10 + 1, dodaj, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE));
        v.setOnClickPendingIntent(R.id.w_prazno, otvori(c, id * 10 + 2, url));

        Intent postavke = new Intent(c, PopisWidgetPostavke.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        postavke.setData(Uri.parse("kulinar://widget-postavke/" + id));
        PendingIntent pp = PendingIntent.getActivity(c, id * 10 + 3, postavke, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);
        v.setOnClickPendingIntent(R.id.w_postavke, pp);
        v.setOnClickPendingIntent(R.id.w_naslov, pp);
        m.updateAppWidget(id, v);
    }

    static PendingIntent otvori(Context c, int kod, String url) {
        if (!NavigationPolicy.isInternal(url)) url = NavigationPolicy.ORIGIN + "/moj-kulinar?tab=popis";
        Intent i = new Intent(c, MainActivity.class).putExtra("push_url", url)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TOP | Intent.FLAG_ACTIVITY_SINGLE_TOP);
        return PendingIntent.getActivity(c, kod, i, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);
    }
}
