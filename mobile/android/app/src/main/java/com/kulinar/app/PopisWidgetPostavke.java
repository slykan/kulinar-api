package com.kulinar.app;

import android.app.Activity;
import android.appwidget.AppWidgetManager;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.drawable.GradientDrawable;
import android.os.Bundle;
import android.view.Gravity;
import android.view.View;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.RadioButton;
import android.widget.RadioGroup;
import android.widget.ScrollView;
import android.widget.TextView;
import org.json.JSONArray;
import org.json.JSONObject;

/** Postavke widgeta: koji popis, prikaz (popis ili kalendar) i pozadina. Otvara se pri dodavanju i iz ⚙ na widgetu. */
public final class PopisWidgetPostavke extends Activity {
    private int widget;
    private RadioGroup popisi, pozadine;
    private TextView poruka;
    /** Odabir se pamti u poljima (ne preko ID-jeva radio gumba, koji se mogu poklopiti s ID-jevima popisa). */
    private int odabranaPozadina = 0;
    private long odabraniPopis = 0;
    private boolean odabranKalendar = false;

    @Override protected void onCreate(Bundle state) {
        super.onCreate(state);
        widget = getIntent().getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, AppWidgetManager.INVALID_APPWIDGET_ID);
        setResult(RESULT_CANCELED, new Intent().putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, widget));
        if (widget == AppWidgetManager.INVALID_APPWIDGET_ID) { finish(); return; }

        int pad = dp(20);
        LinearLayout k = new LinearLayout(this);
        k.setOrientation(LinearLayout.VERTICAL);
        k.setPadding(pad, pad, pad, dp(12));

        k.addView(tekst("Kulinar widget", 20, true, Color.WHITE));
        k.addView(razmak(14));
        k.addView(tekst("Popis", 14, true, 0xFFE85D04));
        poruka = tekst("Učitavam popise…", 15, false, 0xB3FFFFFF);
        k.addView(poruka);
        popisi = new RadioGroup(this);
        k.addView(popisi);
        k.addView(razmak(16));
        k.addView(tekst("Prikaz", 14, true, 0xFFE85D04));
        RadioGroup prikaz = new RadioGroup(this);
        odabranKalendar = PopisWidget.kalendar(this, widget);
        RadioButton kaoPopis = radio("Popis (kupnja, zadaci)");
        RadioButton kaoKalendar = radio("Kalendar (obaveze s datumom i satom)");
        kaoPopis.setOnCheckedChangeListener((b, da) -> { if (da) odabranKalendar = false; });
        kaoKalendar.setOnCheckedChangeListener((b, da) -> { if (da) odabranKalendar = true; });
        prikaz.addView(kaoPopis);
        prikaz.addView(kaoKalendar);
        (odabranKalendar ? kaoKalendar : kaoPopis).setChecked(true);
        k.addView(prikaz);
        k.addView(razmak(16));
        k.addView(tekst("Pozadina", 14, true, 0xFFE85D04));
        pozadine = new RadioGroup(this);
        int trenutna = PopisWidget.pozadina(this, widget);
        odabranaPozadina = trenutna;
        for (int i = 0; i < PopisWidget.POZADINE_NAZIVI.length; i++) {
            RadioButton r = radio(PopisWidget.POZADINE_NAZIVI[i]);
            final int indeks = i;
            r.setOnCheckedChangeListener((b, da) -> { if (da) odabranaPozadina = indeks; });
            GradientDrawable uzorak = new GradientDrawable();
            uzorak.setShape(GradientDrawable.OVAL);
            uzorak.setSize(dp(18), dp(18));
            int b = PopisWidget.POZADINE_BOJE[i];
            uzorak.setColor(b == 0 ? 0x00000000 : b);
            uzorak.setStroke(dp(1), 0x80FFFFFF);
            r.setCompoundDrawablesRelativeWithIntrinsicBounds(null, null, uzorak, null);
            r.setCompoundDrawablePadding(dp(10));
            pozadine.addView(r);
            if (i == trenutna) r.setChecked(true);
        }
        k.addView(pozadine);
        k.addView(razmak(18));

        LinearLayout gumbi = new LinearLayout(this);
        gumbi.setGravity(Gravity.END);
        Button odustani = new Button(this, null, android.R.attr.borderlessButtonStyle);
        odustani.setText("Odustani");
        odustani.setTextColor(0xB3FFFFFF);
        odustani.setOnClickListener(v -> finish());
        Button spremi = new Button(this, null, android.R.attr.borderlessButtonStyle);
        spremi.setText("Spremi");
        spremi.setTextColor(0xFFE85D04);
        spremi.setOnClickListener(v -> spremi());
        gumbi.addView(odustani);
        gumbi.addView(spremi);
        k.addView(gumbi);

        ScrollView s = new ScrollView(this);
        s.addView(k);
        setContentView(s);
        getWindow().setLayout(Math.min(getResources().getDisplayMetrics().widthPixels, dp(420)), LinearLayout.LayoutParams.WRAP_CONTENT);

        long odabrani = PopisWidget.popis(this, widget);
        new Thread(() -> {
            JSONObject d = PopisApi.podaci(odabrani);
            runOnUiThread(() -> prikaziPopise(d, odabrani));
        }).start();
    }

    private void prikaziPopise(JSONObject d, long odabrani) {
        if (isFinishing()) return;
        if (d == null) { poruka.setText("Nema veze s internetom. Popis možeš odabrati kasnije (⚙ na widgetu)."); return; }
        if (!d.optBoolean("prijavljen")) {
            poruka.setText("Prijavi se u aplikaciji Kulinar pa ponovno otvori postavke widgeta (⚙).");
            poruka.setOnClickListener(v -> startActivity(new Intent(this, MainActivity.class).addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)));
            return;
        }
        poruka.setVisibility(View.GONE);
        JSONArray a = d.optJSONArray("popisi");
        long aktivni = odabrani > 0 ? odabrani : (d.optJSONObject("popis") != null ? d.optJSONObject("popis").optLong("id") : 0);
        for (int i = 0; a != null && i < a.length(); i++) {
            JSONObject p = a.optJSONObject(i);
            if (p == null) continue;
            RadioButton r = radio(p.optString("naziv") + (p.optBoolean("dijeljen") ? "  👥" : ""));
            final long popisId = p.optLong("id");
            r.setOnCheckedChangeListener((b, da) -> { if (da) odabraniPopis = popisId; });
            popisi.addView(r);
            if (popisId == aktivni) r.setChecked(true);
        }
    }

    private void spremi() {
        android.content.SharedPreferences.Editor e = PopisWidget.prefs(this).edit();
        e.putInt("pozadina_" + widget, odabranaPozadina);
        e.putBoolean("kalendar_" + widget, odabranKalendar);
        e.putInt("mjesec_" + widget, 0);
        if (odabraniPopis > 0) e.putLong("popis_" + widget, odabraniPopis);
        e.commit();
        PopisWidget.nacrtaj(this, AppWidgetManager.getInstance(this), widget);
        AppWidgetManager.getInstance(this).notifyAppWidgetViewDataChanged(new int[]{widget}, odabranKalendar ? R.id.w_k_mreza : R.id.w_lista);
        setResult(RESULT_OK, new Intent().putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, widget));
        finish();
    }

    private RadioButton radio(String t) {
        RadioButton r = new RadioButton(this);
        r.setId(View.generateViewId());
        r.setText(t);
        r.setTextSize(16);
        r.setTextColor(Color.WHITE);
        r.setButtonTintList(android.content.res.ColorStateList.valueOf(0xFFE85D04));
        r.setPadding(dp(6), dp(10), dp(6), dp(10));
        return r;
    }

    private TextView tekst(String t, int sp, boolean bold, int boja) {
        TextView v = new TextView(this);
        v.setText(t);
        v.setTextSize(sp);
        v.setTextColor(boja);
        if (bold) v.setTypeface(v.getTypeface(), android.graphics.Typeface.BOLD);
        return v;
    }

    private View razmak(int h) { View v = new View(this); v.setLayoutParams(new LinearLayout.LayoutParams(1, dp(h))); return v; }

    private int dp(int v) { return Math.round(v * getResources().getDisplayMetrics().density); }
}
