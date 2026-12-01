package com.kulinar.app;

import static org.junit.Assert.assertFalse;
import static org.junit.Assert.assertTrue;

import org.junit.Test;

public class NavigationPolicyTest {
    @Test public void internalOnlyExactHttpsOrigin() {
        assertTrue(NavigationPolicy.isInternal("https://kulinar.app/recepti"));
        assertTrue(NavigationPolicy.isInternal("https://kulinar.app:443/moj-kulinar"));
        assertFalse(NavigationPolicy.isInternal("http://kulinar.app/"));
        assertFalse(NavigationPolicy.isInternal("https://kulinar.app.evil.com/"));
        assertFalse(NavigationPolicy.isInternal("https://user@kulinar.app/"));
        assertFalse(NavigationPolicy.isInternal("https://kulinar.app:8443/"));
    }

    @Test public void printOnlyOnOwnOrigin() {
        assertTrue(NavigationPolicy.isPrintRequest("https://kulinar.app/__aplikacija/ispis"));
        assertFalse(NavigationPolicy.isPrintRequest("https://primjer.hr/__aplikacija/ispis"));
    }

    @Test public void externalSchemesAllowList() {
        assertTrue(NavigationPolicy.isAllowedExternal("https://play.google.com/store"));
        assertTrue(NavigationPolicy.isAllowedExternal("mailto:kontakt@kulinar.app"));
        assertFalse(NavigationPolicy.isAllowedExternal("intent://scan/#Intent;end"));
        assertFalse(NavigationPolicy.isAllowedExternal("javascript:alert(1)"));
        assertFalse(NavigationPolicy.isAllowedExternal("file:///sdcard/x"));
    }
}
