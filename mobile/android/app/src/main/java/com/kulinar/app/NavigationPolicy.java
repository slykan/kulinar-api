package com.kulinar.app;

import java.net.URI;

/** Navigacija ostaje unutar https://kulinar.app; sve ostalo otvara se izvan aplikacije (samo sigurne sheme). */
public final class NavigationPolicy {
    public static final String ORIGIN = "https://kulinar.app";
    public static final String HOME = ORIGIN + "/";

    public static boolean isInternal(String value) {
        try {
            URI uri = URI.create(value);
            return "https".equalsIgnoreCase(uri.getScheme())
                && "kulinar.app".equalsIgnoreCase(uri.getHost())
                && (uri.getPort() == -1 || uri.getPort() == 443)
                && uri.getRawUserInfo() == null;
        } catch (RuntimeException e) { return false; }
    }

    /** Web u aplikaciji umjesto window.print() otvara ovu adresu; aplikacija je presretne i pokrene Androidov ispis. */
    public static boolean isPrintRequest(String value) {
        if (!isInternal(value)) return false;
        return "/__aplikacija/ispis".equals(URI.create(value).getPath());
    }

    /** Vanjske poveznice: preglednik, mail, telefon, SMS, Viber, WhatsApp, karta. Nikad intent://, javascript:, file:, content: ni data:. */
    public static boolean isAllowedExternal(String value) {
        if (value == null) return false;
        try {
            String scheme = URI.create(value).getScheme();
            if (scheme == null) return false;
            switch (scheme.toLowerCase(java.util.Locale.ROOT)) {
                case "https": case "mailto": case "tel": case "sms": case "viber": case "whatsapp": case "geo":
                    return true;
                default:
                    return false;
            }
        } catch (RuntimeException e) { return false; }
    }

    private NavigationPolicy() {}
}
