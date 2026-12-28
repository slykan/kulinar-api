package com.kulinar.app;

import android.app.Activity;
import android.app.DatePickerDialog;
import android.app.TimePickerDialog;
import android.appwidget.AppWidgetManager;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.os.Bundle;
import android.text.InputType;
import android.view.Gravity;
import android.view.View;
import android.view.WindowManager;
import android.view.inputmethod.EditorInfo;
import android.widget.Button;
import android.widget.EditText;
import android.widget.LinearLayout;
import android.widget.TextView;
import java.util.Calendar;
import java.util.Locale;

/**
 * Brzo dodavanje na popis iz widgeta („+”), bez otvaranja aplikacije: tekst, po želji 🕒 Zakaži (datum i sat).
 * Prozor ostaje otvoren da se može dodati više stavki zaredom; „Gotovo” ga zatvara.
 */
public final class PopisWidgetDodaj extends Activity {
    private static final String[] DANI = {"ned", "pon", "uto", "sri", "čet", "pet", "sub"};
    private static final int NARANCASTA = 0xFFE85D04;

    private int widget;
    private EditText polje;
    private TextView rokOznaka, poruka;
    private Button zakazi, dodaj;
    private String datum, sat;   // Y-m-d, H:i
    private boolean salje;

    @Override protected void onCreate(Bundle state) {
        super.onCreate(state);
        widget = getIntent().getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, AppWidgetManager.INVALID_APPWIDGET_ID);

        int pad = dp(20);
        LinearLayout k = new LinearLayout(this);
        k.setOrientation(LinearLayout.VERTICAL);
        k.setPadding(pad, pad, pad, dp(10));

        String naziv = widget != AppWidgetManager.INVALID_APPWIDGET_ID
            ? PopisWidget.prefs(this).getString("naziv_" + widget, "Popis za kupnju") : "Popis za kupnju";
        k.addView(tekst("Dodaj na popis", 20, true, Color.WHITE));
        k.addView(tekst(naziv, 14, false, 0x99FFFFFF));
        k.addView(razmak(14));

        polje = new EditText(this);
        polje.setHint("Što treba? npr. mlijeko, frizer…");
        polje.setHintTextColor(0x66FFFFFF);
        polje.setTextColor(Color.WHITE);
        polje.setTextSize(17);
        polje.setSingleLine(true);
        polje.setInputType(InputType.TYPE_CLASS_TEXT | InputType.TYPE_TEXT_FLAG_CAP_SENTENCES);
        polje.setImeOptions(EditorInfo.IME_ACTION_DONE);
        polje.setBackgroundTintList(android.content.res.ColorStateList.valueOf(NARANCASTA));
        polje.setOnEditorActionListener((v, akcija, e) -> { dodaj(); return true; });
        k.addView(polje);
        k.addView(razmak(10));

        LinearLayout rokRed = new LinearLayout(this);
        rokRed.setGravity(Gravity.CENTER_VERTICAL);
        zakazi = new Button(this, null, android.R.attr.borderlessButtonStyle);
        zakazi.setText("🕒 Zakaži");
        zakazi.setAllCaps(false);
        zakazi.setTextSize(15);
        zakazi.setTextColor(NARANCASTA);
        GradientDrawable okvir = new GradientDrawable();
        okvir.setCornerRadius(dp(18));
        okvir.setStroke(dp(1), 0x66E85D04);
        zakazi.setBackground(okvir);
        zakazi.setPadding(dp(14), 0, dp(14), 0);
        zakazi.setMinHeight(dp(38));
        zakazi.setMinimumHeight(dp(38));
        zakazi.setOnClickListener(v -> odaberiDatum());
        rokRed.addView(zakazi, new LinearLayout.LayoutParams(LinearLayout.LayoutParams.WRAP_CONTENT, dp(38)));
        rokOznaka = tekst("", 15, false, Color.WHITE);
        rokOznaka.setPadding(dp(12), 0, 0, 0);
        rokOznaka.setVisibility(View.GONE);
        rokOznaka.setOnClickListener(v -> { datum = null; sat = null; osvjeziRok(); });
        rokRed.addView(rokOznaka);
        k.addView(rokRed);

        poruka = tekst("", 14, false, 0xFF5FD38D);
        poruka.setPadding(0, dp(10), 0, 0);
        poruka.setVisibility(View.GONE);
        k.addView(poruka);
        k.addView(razmak(8));

        LinearLayout gumbi = new LinearLayout(this);
        gumbi.setGravity(Gravity.END);
        Button gotovo = new Button(this, null, android.R.attr.borderlessButtonStyle);
        gotovo.setText("Gotovo");
        gotovo.setTextColor(0xB3FFFFFF);
        gotovo.setOnClickListener(v -> finish());
        dodaj = new Button(this, null, android.R.attr.borderlessButtonStyle);
        dodaj.setText("Dodaj");
        dodaj.setTextColor(NARANCASTA);
        dodaj.setOnClickListener(v -> dodaj());
        gumbi.addView(gotovo);
        gumbi.addView(dodaj);
        k.addView(gumbi);

        setContentView(k);
        getWindow().setLayout(Math.min(getResources().getDisplayMetrics().widthPixels - dp(24), dp(420)), LinearLayout.LayoutParams.WRAP_CONTENT);
        getWindow().setSoftInputMode(WindowManager.LayoutParams.SOFT_INPUT_STATE_ALWAYS_VISIBLE | WindowManager.LayoutParams.SOFT_INPUT_ADJUST_RESIZE);
        polje.requestFocus();

        // iz kalendara („+ Dodaj na ovaj dan”): datum je već odabran, sat po želji preko 🕒
        datum = zadaniDatum();
        if (datum != null) osvjeziRok();
    }

    /**
     * Datum s kojim se prozor otvara: dan iz kalendara („+ Dodaj na ovaj dan”), a kod widgeta u načinu
     * Kalendar i za „+” u zaglavlju danas (✕ ga miče), da se obaveza vidi u kalendaru.
     */
    private String zadaniDatum() {
        String zadani = getIntent().getStringExtra(PopisWidgetDan.EXTRA_DATUM);
        if (zadani != null && zadani.matches("\\d{4}-\\d{2}-\\d{2}")) return zadani;
        if (widget != AppWidgetManager.INVALID_APPWIDGET_ID && PopisWidget.kalendar(this, widget)) return KalendarWidgetService.ymd(Calendar.getInstance());
        return null;
    }

    private void odaberiDatum() {
        Calendar c = Calendar.getInstance();
        if (datum != null) {
            String[] d = datum.split("-");
            c.set(Integer.parseInt(d[0]), Integer.parseInt(d[1]) - 1, Integer.parseInt(d[2]));
        }
        DatePickerDialog d = new DatePickerDialog(this, (v, g, m, dan) -> {
            datum = String.format(Locale.ROOT, "%04d-%02d-%02d", g, m + 1, dan);
            osvjeziRok();
            odaberiSat();
        }, c.get(Calendar.YEAR), c.get(Calendar.MONTH), c.get(Calendar.DAY_OF_MONTH));
        d.getDatePicker().setFirstDayOfWeek(Calendar.MONDAY);
        d.setTitle("🕒 Zakaži – dan");
        d.show();
        zbijGumbe(d);
    }

    private void odaberiSat() {
        Calendar c = Calendar.getInstance();
        int h = c.get(Calendar.HOUR_OF_DAY) + 1, m = 0;
        if (sat != null) { h = Integer.parseInt(sat.substring(0, 2)); m = Integer.parseInt(sat.substring(3)); }
        TimePickerDialog t = new TimePickerDialog(this, (v, hh, mm) -> {
            sat = String.format(Locale.ROOT, "%02d:%02d", hh, mm);
            osvjeziRok();
        }, Math.min(h, 23), m, true);
        t.setTitle("Sat (po želji)");
        t.setButton(TimePickerDialog.BUTTON_NEUTRAL, "Bez sata", (di, w) -> { sat = null; osvjeziRok(); });
        t.show();
        zbijGumbe(t);
    }

    /** Na užim ekranima tri gumba + tipkovnica ne stanu (U REDU viri): mala slova, manji razmaci. */
    private void zbijGumbe(android.app.AlertDialog d) {
        for (int k : new int[]{android.app.AlertDialog.BUTTON_NEUTRAL, android.app.AlertDialog.BUTTON_NEGATIVE, android.app.AlertDialog.BUTTON_POSITIVE}) {
            Button b = d.getButton(k);
            if (b == null) continue;
            b.setAllCaps(false);
            b.setTextSize(15);
            b.setMinWidth(0);
            b.setMinimumWidth(0);
            b.setPadding(dp(10), b.getPaddingTop(), dp(10), b.getPaddingBottom());
        }
        Button ok = d.getButton(android.app.AlertDialog.BUTTON_POSITIVE);
        if (ok != null) ok.setTypeface(ok.getTypeface(), android.graphics.Typeface.BOLD);
    }

    /** „Danas 08:30”, „Sutra”, „sri, 30.12.” (+ godina ako nije ova) i ✕ za uklanjanje. */
    private void osvjeziRok() {
        if (datum == null) { rokOznaka.setVisibility(View.GONE); zakazi.setText("🕒 Zakaži"); return; }
        String[] d = datum.split("-");
        Calendar odabran = Calendar.getInstance();
        odabran.set(Integer.parseInt(d[0]), Integer.parseInt(d[1]) - 1, Integer.parseInt(d[2]), 0, 0, 0);
        Calendar danas = Calendar.getInstance();
        danas.set(Calendar.HOUR_OF_DAY, 0); danas.set(Calendar.MINUTE, 0); danas.set(Calendar.SECOND, 0);
        long razlika = Math.round((odabran.getTimeInMillis() - danas.getTimeInMillis()) / 86400000.0);
        String t = razlika == 0 ? "Danas" : razlika == 1 ? "Sutra" : razlika == -1 ? "Jučer"
            : DANI[odabran.get(Calendar.DAY_OF_WEEK) - 1] + ", " + d[2] + "." + d[1] + "."
              + (odabran.get(Calendar.YEAR) != danas.get(Calendar.YEAR) ? d[0] + "." : "");
        rokOznaka.setText("📅 " + t + (sat != null ? " " + sat : "") + "   ✕");
        rokOznaka.setVisibility(View.VISIBLE);
        zakazi.setText("🕒");
        zakazi.setMinWidth(0);
        zakazi.setMinimumWidth(0);
    }

    private void dodaj() {
        String t = polje.getText().toString().trim();
        if (t.isEmpty() || salje) return;
        salje = true;
        dodaj.setEnabled(false);
        long popis = widget != AppWidgetManager.INVALID_APPWIDGET_ID ? PopisWidget.popis(this, widget) : 0;
        String dat = datum, s = sat;
        new Thread(() -> {
            int status = PopisApi.dodaj(popis, t, dat, s);
            runOnUiThread(() -> gotovo(status, t));
        }).start();
    }

    private void gotovo(int status, String t) {
        salje = false;
        dodaj.setEnabled(true);
        if (isFinishing()) return;
        if (status >= 200 && status < 300) {
            polje.setText("");
            datum = zadaniDatum();
            sat = null;
            osvjeziRok();
            prikazi("✓ Dodano: " + t + ". Upiši sljedeće ili Gotovo.", 0xFF5FD38D);
            PopisWidget.osvjezi(this);
        } else if (status == 401 || status == 419) {
            prikazi("Prijavi se u aplikaciji Kulinar pa pokušaj ponovno.", 0xFFFF6B6B);
            poruka.setOnClickListener(v -> startActivity(new Intent(this, MainActivity.class).addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)));
        } else if (status == 422) {
            prikazi("Nije dodano: popis je prepun ili je tekst predug.", 0xFFFF6B6B);
        } else if (status == 0) {
            prikazi("Nema veze s internetom. Pokušaj ponovno.", 0xFFFF6B6B);
        } else {
            prikazi("Nije dodano (greška " + status + "). Pokušaj ponovno.", 0xFFFF6B6B);
        }
    }

    private void prikazi(String t, int boja) {
        poruka.setText(t);
        poruka.setTextColor(boja);
        poruka.setVisibility(View.VISIBLE);
    }

    private TextView tekst(String t, int sp, boolean bold, int boja) {
        TextView v = new TextView(this);
        v.setText(t);
        v.setTextSize(sp);
        v.setTextColor(boja);
        if (bold) v.setTypeface(v.getTypeface(), Typeface.BOLD);
        return v;
    }

    private View razmak(int visina) {
        View v = new View(this);
        v.setLayoutParams(new LinearLayout.LayoutParams(1, dp(visina)));
        return v;
    }

    private int dp(int v) { return Math.round(v * getResources().getDisplayMetrics().density); }
}
