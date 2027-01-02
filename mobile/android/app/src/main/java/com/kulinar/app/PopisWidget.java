package com.kulinar.app;

import android.app.PendingIntent;
import android.appwidget.AppWidgetManager;
import android.appwidget.AppWidgetProvider;
import android.content.ComponentName;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.net.Uri;
import android.os.Build;
import android.os.Bundle;
import android.widget.RemoteViews;

/**
 * Widget „Popis za kupnju”: odabrani popis, kvačica na stavci označi kupljeno, + dodaje u malom prozoru (bez otvaranja aplikacije).
 * U postavkama se bira prikaz: popis ili kalendar (mjesec s točkicama i satom; dodir na dan otvara PopisWidgetDan).
 */
public final class PopisWidget extends AppWidgetProvider {
    static final String PREFS = "popis_widget";
    static final String KUPI = "com.kulinar.app.widget.KUPI";
    static final String OSVJEZI = "com.kulinar.app.widget.OSVJEZI";
    static final String EXTRA_STAVKA = "stavka";
    static final String MJESEC = "com.kulinar.app.widget.MJESEC";
    static final String EXTRA_POMAK = "pomak";
    static final String EXTRA_WIDGET = "widget";

    /** Pozadine: naziv, boja (ARGB), tamni tekst. */
    static final String[] POZADINE_NAZIVI = {"Tamna", "Tamna poluprozirna", "Prozirna", "Bijela", "Bijela poluprozirna", "Narančasta"};
    static final int[] POZADINE_BOJE = {0xFF1E1E1E, 0x991E1E1E, 0x00000000, 0xFFFFFFFF, 0xB3FFFFFF, 0xFFE85D04};
    static final boolean[] POZADINE_TAMNI_TEKST = {false, false, false, true, true, false};

    static SharedPreferences prefs(Context c) { return c.getSharedPreferences(PREFS, Context.MODE_PRIVATE); }
    static int pozadina(Context c, int id) { return Math.max(0, Math.min(POZADINE_BOJE.length - 1, prefs(c).getInt("pozadina_" + id, 0))); }
    static long popis(Context c, int id) { return prefs(c).getLong("popis_" + id, 0); }
    /** true = kalendar umjesto popisa. */
    static boolean kalendar(Context c, int id) { return prefs(c).getBoolean("kalendar_" + id, false); }
    static int bojaTeksta(Context c, int id) { return POZADINE_TAMNI_TEKST[pozadina(c, id)] ? 0xFF1D1A17 : 0xFFFFFFFF; }

    @Override public void onUpdate(Context c, AppWidgetManager m, int[] ids) {
        for (int id : ids) nacrtaj(c, m, id);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_lista);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_k_mreza);
    }

    @Override public void onDeleted(Context c, int[] ids) {
        SharedPreferences.Editor e = prefs(c).edit();
        for (int id : ids) e.remove("pozadina_" + id).remove("popis_" + id).remove("naziv_" + id).remove("url_" + id)
            .remove("kalendar_" + id).remove("mjesec_" + id);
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
                try { PopisApi.kupljeno(stavka); osvjeziIzravno(c, 0); } finally { r.finish(); }
            }).start();
        } else if (OSVJEZI.equals(a)) {
            osvjezi(c);
        } else if (MJESEC.equals(a)) {
            int id = intent.getIntExtra(EXTRA_WIDGET, AppWidgetManager.INVALID_APPWIDGET_ID);
            if (id == AppWidgetManager.INVALID_APPWIDGET_ID) return;
            int pomak = intent.getIntExtra(EXTRA_POMAK, 0);
            int novi = pomak == 0 ? 0 : prefs(c).getInt("mjesec_" + id, 0) + pomak;   // 0 = natrag na ovaj mjesec
            prefs(c).edit().putInt("mjesec_" + id, Math.max(-24, Math.min(24, novi))).commit();
            AppWidgetManager m = AppWidgetManager.getInstance(c);
            nacrtaj(c, m, id);
            m.notifyAppWidgetViewDataChanged(new int[]{id}, R.id.w_k_mreza);
        }
    }

    /** Ponovno učitaj sve widgete (poziva aplikacija nakon promjene, push i gumb ↻). */
    static void osvjezi(Context c) {
        AppWidgetManager m = AppWidgetManager.getInstance(c);
        int[] ids = m.getAppWidgetIds(new ComponentName(c, PopisWidget.class));
        if (ids.length == 0) return;
        for (int id : ids) nacrtaj(c, m, id);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_lista);
        m.notifyAppWidgetViewDataChanged(ids, R.id.w_k_mreza);
    }

    /**
     * Push s promjenom popisa: aplikacija sama povuče stavke i preda widgetu gotov popis (Android 12+, RemoteCollectionItems).
     * Sustav ga pamti, pa se prikaže i kad launcher u tom trenutku ne učitava widget (ugašen ekran, druga aplikacija).
     * Zove se s pozadinske niti; popisId 0 = svi widgeti. Bez mreže ili na starijem Androidu ostaje obično osvježavanje.
     */
    static void osvjeziIzravno(Context c, long popisId) {
        if (Build.VERSION.SDK_INT < 31) { osvjezi(c); return; }
        AppWidgetManager m = AppWidgetManager.getInstance(c);
        int[] ids = m.getAppWidgetIds(new ComponentName(c, PopisWidget.class));
        boolean ostali = false;
        for (int id : ids) {
            long p = popis(c, id);
            if (popisId > 0 && p > 0 && p != popisId) continue;   // widget drugog popisa se nije promijenio
            try {
                if (kalendar(c, id)) {
                    KalendarWidgetService.Tvornica t = new KalendarWidgetService.Tvornica(c, id);
                    t.onDataSetChanged();
                    if (!t.ucitano) { ostali = true; continue; }
                    nacrtaj(c, m, id, stavke(t));
                    t.zaglavlje();
                } else {
                    PopisWidgetService.Tvornica t = new PopisWidgetService.Tvornica(c, id);
                    t.onDataSetChanged();
                    if (!t.ucitano) { ostali = true; continue; }
                    nacrtaj(c, m, id, stavke(t));
                }
            } catch (RuntimeException e) {
                ostali = true;
            }
        }
        if (ostali) osvjezi(c);
    }

    @android.annotation.TargetApi(31)
    private static RemoteViews.RemoteCollectionItems stavke(android.widget.RemoteViewsService.RemoteViewsFactory t) {
        RemoteViews.RemoteCollectionItems.Builder b = new RemoteViews.RemoteCollectionItems.Builder()
            .setHasStableIds(t.hasStableIds()).setViewTypeCount(Math.max(1, t.getViewTypeCount()));
        for (int i = 0; i < t.getCount(); i++) b.addItem(t.getItemId(i), t.getViewAt(i));
        return b.build();
    }

    static void nacrtaj(Context c, AppWidgetManager m, int id) { nacrtaj(c, m, id, null); }

    /** @param gotove stavke već učitane (osvjeziIzravno) ili null = učitava ih RemoteViewsService */
    static void nacrtaj(Context c, AppWidgetManager m, int id, RemoteViews.RemoteCollectionItems gotove) {
        boolean kal = kalendar(c, id);
        RemoteViews v = new RemoteViews(c.getPackageName(), kal ? R.layout.widget_kalendar : R.layout.widget_popis);
        int p = pozadina(c, id), boja = POZADINE_BOJE[p], tekst = bojaTeksta(c, id);
        v.setInt(R.id.w_pozadina, "setColorFilter", boja | 0xFF000000);
        v.setInt(R.id.w_pozadina, "setImageAlpha", (boja >>> 24) & 0xFF);
        v.setTextColor(R.id.w_naslov, tekst);
        if (!kal) v.setTextColor(R.id.w_prazno, (tekst & 0x00FFFFFF) | 0xB3000000);
        for (int ik : new int[]{R.id.w_osvjezi, R.id.w_dodaj, R.id.w_postavke}) v.setInt(ik, "setColorFilter", tekst);
        String naziv = prefs(c).getString("naziv_" + id, "Popis za kupnju");
        v.setTextViewText(R.id.w_naslov, naziv + "  ▾");

        if (kal) {
            kalendarDio(c, v, id, tekst, gotove);
        } else {
            // lista stavki (RemoteViewsService); jedinstveni URI po widgetu da Android ne miješa adaptere
            Intent servis = new Intent(c, PopisWidgetService.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id);
            servis.setData(Uri.parse("kulinar://widget/" + id));
            if (gotove != null && Build.VERSION.SDK_INT >= 31) v.setRemoteAdapter(R.id.w_lista, gotove);
            else v.setRemoteAdapter(R.id.w_lista, servis);
            v.setEmptyView(R.id.w_lista, R.id.w_prazno);

            // dodir na stavku → broadcast KUPI (popunjava se id stavke)
            Intent kupi = new Intent(c, PopisWidget.class).setAction(KUPI);
            v.setPendingIntentTemplate(R.id.w_lista, PendingIntent.getBroadcast(c, id, kupi, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_MUTABLE));
        }

        Intent osv = new Intent(c, PopisWidget.class).setAction(OSVJEZI);
        v.setOnClickPendingIntent(R.id.w_osvjezi, PendingIntent.getBroadcast(c, 0, osv, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE));

        String url = prefs(c).getString("url_" + id, NavigationPolicy.ORIGIN + "/moj-kulinar?tab=popis");
        // + → mali prozor za brzo dodavanje (bez otvaranja aplikacije)
        Intent dodaj = new Intent(c, PopisWidgetDodaj.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        dodaj.setData(Uri.parse("kulinar://widget-dodaj/" + id));
        v.setOnClickPendingIntent(R.id.w_dodaj, PendingIntent.getActivity(c, id * 10 + 1, dodaj, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE));
        if (!kal) v.setOnClickPendingIntent(R.id.w_prazno, otvori(c, id * 10 + 2, url));

        Intent postavke = new Intent(c, PopisWidgetPostavke.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        postavke.setData(Uri.parse("kulinar://widget-postavke/" + id));
        PendingIntent pp = PendingIntent.getActivity(c, id * 10 + 3, postavke, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);
        v.setOnClickPendingIntent(R.id.w_postavke, pp);
        v.setOnClickPendingIntent(R.id.w_naslov, pp);
        m.updateAppWidget(id, v);
    }

    /** Mjesec s ‹ ›, dani u tjednu i mreža dana (KalendarWidgetService); dodir na dan otvara PopisWidgetDan. */
    private static void kalendarDio(Context c, RemoteViews v, int id, int tekst, RemoteViews.RemoteCollectionItems gotove) {
        v.setTextViewText(R.id.w_k_mjesec, KalendarWidgetService.naslovMjeseca(KalendarWidgetService.mjesec(c, id)));
        for (int t : new int[]{R.id.w_k_nazad, R.id.w_k_mjesec, R.id.w_k_naprijed}) v.setTextColor(t, tekst);
        for (int t : new int[]{R.id.w_k_d1, R.id.w_k_d2, R.id.w_k_d3, R.id.w_k_d4, R.id.w_k_d5, R.id.w_k_d6, R.id.w_k_d7})
            v.setTextColor(t, (tekst & 0x00FFFFFF) | 0x99000000);
        v.setOnClickPendingIntent(R.id.w_k_nazad, mjesec(c, id, -1, 4));
        v.setOnClickPendingIntent(R.id.w_k_naprijed, mjesec(c, id, 1, 5));
        v.setOnClickPendingIntent(R.id.w_k_mjesec, mjesec(c, id, 0, 6));

        Intent servis = new Intent(c, KalendarWidgetService.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id);
        servis.setData(Uri.parse("kulinar://widget-kalendar/" + id));
        if (gotove != null && Build.VERSION.SDK_INT >= 31) v.setRemoteAdapter(R.id.w_k_mreza, gotove);
        else v.setRemoteAdapter(R.id.w_k_mreza, servis);

        Intent dan = new Intent(c, PopisWidgetDan.class).putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, id)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        dan.setData(Uri.parse("kulinar://widget-dan/" + id));
        v.setPendingIntentTemplate(R.id.w_k_mreza, PendingIntent.getActivity(c, id * 10 + 7, dan, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_MUTABLE));
    }

    private static PendingIntent mjesec(Context c, int id, int pomak, int kod) {
        Intent i = new Intent(c, PopisWidget.class).setAction(MJESEC).putExtra(EXTRA_WIDGET, id).putExtra(EXTRA_POMAK, pomak);
        i.setData(Uri.parse("kulinar://widget-mjesec/" + id + "/" + pomak));
        return PendingIntent.getBroadcast(c, id * 10 + kod, i, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);
    }

    static PendingIntent otvori(Context c, int kod, String url) {
        if (!NavigationPolicy.isInternal(url)) url = NavigationPolicy.ORIGIN + "/moj-kulinar?tab=popis";
        Intent i = new Intent(c, MainActivity.class).putExtra("push_url", url)
            .addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TOP | Intent.FLAG_ACTIVITY_SINGLE_TOP);
        return PendingIntent.getActivity(c, kod, i, PendingIntent.FLAG_UPDATE_CURRENT | PendingIntent.FLAG_IMMUTABLE);
    }
}
