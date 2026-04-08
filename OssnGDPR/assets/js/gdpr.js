/**
 * OssnGDPR – Frontend JavaScript
 *
 * Responsibilities:
 *  1. Show/hide the cookie consent banner based on a cookie + localStorage flag
 *  2. Open / close the preferences modal
 *  3. Block analytics/marketing <script> tags until consent is given
 *  4. Set a short-lived cookie so the banner doesn't flash on every page load
 */
(function (window, document) {
    'use strict';

    /* ── Constants ──────────────────────────────────────────────────────── */
    var CONSENT_COOKIE   = 'ossn_gdpr_consent';
    var CONSENT_KEY      = 'ossn_gdpr_consent_data';
    var COOKIE_LIFETIME  = 365; // days

    /* ── Helpers ────────────────────────────────────────────────────────── */

    function setCookie(name, value, days) {
        var expires = '';
        if (days) {
            var d = new Date();
            d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
            expires = '; expires=' + d.toUTCString();
        }
        document.cookie = name + '=' + encodeURIComponent(value)
            + expires
            + '; path=/; SameSite=Lax';
    }

    function getCookie(name) {
        var nameEQ = name + '=';
        var ca     = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i].trim();
            if (c.indexOf(nameEQ) === 0) {
                return decodeURIComponent(c.substring(nameEQ.length));
            }
        }
        return null;
    }

    function getConsentData() {
        try {
            var raw = localStorage.getItem(CONSENT_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

    function setConsentData(choice, categories) {
        var data = {
            choice:     choice,
            categories: categories || [],
            timestamp:  new Date().toISOString()
        };
        try {
            localStorage.setItem(CONSENT_KEY, JSON.stringify(data));
        } catch (e) { /* localStorage unavailable */ }

        // Set a cookie so the PHP layer can suppress the banner on first render
        setCookie(CONSENT_COOKIE, choice, COOKIE_LIFETIME);
        return data;
    }

    /* ── Script-blocking helper ─────────────────────────────────────────── */
    /**
     * Call this to conditionally load a 3rd-party script.
     *
     *   OssnGDPR.loadScript('analytics', 'https://example.com/analytics.js');
     *   OssnGDPR.loadScript('marketing', 'https://ads.example.com/pixel.js');
     *
     * The script is appended to <head> only if the user consented to that
     * category.  For 'necessary' category scripts are always loaded.
     */
    function loadScript(category, src, callback) {
        var consent = getConsentData();
        if (!consent) return; // banner not yet dismissed

        var allowed = false;
        if (consent.choice === 'accepted') {
            allowed = true;
        } else if (consent.choice === 'custom') {
            allowed = (consent.categories.indexOf(category) !== -1)
                   || (category === 'necessary');
        }
        // 'rejected' → only 'necessary' allowed
        if (consent.choice === 'rejected' && category === 'necessary') {
            allowed = true;
        }

        if (!allowed) return;

        var s    = document.createElement('script');
        s.src    = src;
        s.async  = true;
        if (typeof callback === 'function') {
            s.onload = callback;
        }
        document.head.appendChild(s);
    }

    /* ── Banner visibility ──────────────────────────────────────────────── */

    function hideBanner() {
        var banner = document.getElementById('ossn-gdpr-banner');
        if (banner) {
            banner.style.transition = 'opacity .3s, transform .3s';
            banner.style.opacity    = '0';
            banner.style.transform  = 'translateY(100%)';
            setTimeout(function () { banner.style.display = 'none'; }, 310);
        }
    }

    function showBanner() {
        var banner = document.getElementById('ossn-gdpr-banner');
        if (banner) {
            banner.style.display = '';
        }
    }

    function openPreferences() {
        var modal = document.getElementById('ossn-gdpr-modal');
        if (modal) {
            modal.removeAttribute('hidden');
            // Restore previously selected categories from localStorage
            var consent = getConsentData();
            if (consent && consent.choice === 'custom') {
                ['analytics', 'marketing'].forEach(function (cat) {
                    var el = document.getElementById('gdpr-cat-' + cat);
                    if (el) {
                        el.checked = (consent.categories.indexOf(cat) !== -1);
                    }
                });
            }
            modal.querySelector('.ossn-gdpr-modal-box').focus();
        }
    }

    function closePreferences() {
        var modal = document.getElementById('ossn-gdpr-modal');
        if (modal) {
            modal.setAttribute('hidden', '');
        }
    }

    /* ── Keyboard accessibility ─────────────────────────────────────────── */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePreferences();
        }
    });

    /* ── Init ───────────────────────────────────────────────────────────── */
    function init() {
        var existingConsent = getConsentData();

        if (existingConsent) {
            // User already made a choice – hide the banner immediately
            var banner = document.getElementById('ossn-gdpr-banner');
            if (banner) {
                banner.style.display = 'none';
            }
            // Ensure the PHP-readable cookie is also set (might have been cleared)
            if (!getCookie(CONSENT_COOKIE)) {
                setCookie(CONSENT_COOKIE, existingConsent.choice, COOKIE_LIFETIME);
            }
        }

        // Intercept the preference modal form submission to also update localStorage
        var prefForm = document.getElementById('ossn-gdpr-pref-form');
        if (prefForm) {
            prefForm.addEventListener('submit', function () {
                var cats = [];
                prefForm.querySelectorAll('input[name="categories[]"]:checked')
                    .forEach(function (el) { cats.push(el.value); });
                setConsentData('custom', cats);
                hideBanner();
                closePreferences();
            });
        }

        // Banner form submissions
        document.querySelectorAll('.ossn-gdpr-banner form').forEach(function (form) {
            form.addEventListener('submit', function () {
                var choiceInput = form.querySelector('input[name="choice"]');
                if (choiceInput) {
                    var cats = choiceInput.value === 'accepted' ? ['necessary', 'analytics', 'marketing'] : ['necessary'];
                    setConsentData(choiceInput.value, cats);
                    hideBanner();
                }
            });
        });
    }

    /* ── Public API ─────────────────────────────────────────────────────── */
    window.OssnGDPR = {
        openPreferences:  openPreferences,
        closePreferences: closePreferences,
        loadScript:       loadScript,
        getConsentData:   getConsentData,
        /**
         * Utility for theme/component authors to check a category.
         * Usage: if (OssnGDPR.hasConsent('analytics')) { ... }
         */
        hasConsent: function (category) {
            var d = getConsentData();
            if (!d) return false;
            if (d.choice === 'accepted') return true;
            if (d.choice === 'rejected') return category === 'necessary';
            return d.categories.indexOf(category) !== -1;
        }
    };

    /* ── Bootstrap ──────────────────────────────────────────────────────── */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

}(window, document));
