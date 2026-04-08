# OssnGDPR — GDPR Compliance Plugin for OSSN

> A fully-featured, standalone GDPR compliance component for [Open Source Social Network (OSSN)](https://www.opensource-socialnetwork.org/). Drop it into any OSSN 9.x installation to become compliant with the European General Data Protection Regulation without complicating the user experience.

> 📺 **See it in action:** [demo.md](../demo.md)

---

## Table of Contents

1. [Background & Purpose](#1-background--purpose)
2. [Features at a Glance](#2-features-at-a-glance)
3. [System Requirements](#3-system-requirements)
4. [Installation](#4-installation)
5. [Post-Installation Configuration](#5-post-installation-configuration)
6. [User-Facing Features](#6-user-facing-features)
7. [Admin Panel Reference](#7-admin-panel-reference)
8. [Integrating 3rd-Party Scripts (Script Blocking)](#8-integrating-3rd-party-scripts-script-blocking)
9. [Database Schema](#9-database-schema)
10. [File Structure](#10-file-structure)
11. [How Consent is Stored](#11-how-consent-is-stored)
12. [GDPR Legal Requirements — Mapping to This Plugin](#12-gdpr-legal-requirements--mapping-to-this-plugin)
13. [Data Security Considerations](#13-data-security-considerations)
14. [Adding a New Language](#14-adding-a-new-language)
15. [Uninstalling](#15-uninstalling)
16. [Troubleshooting](#16-troubleshooting)
17. [GDPR Compliance Checklist](#17-gdpr-compliance-checklist)
18. [License & Terms](#18-license--terms)

---

## 1. Background & Purpose

The General Data Protection Regulation (GDPR) — in force since May 2018 — requires any website serving users in the European Union to:

- Obtain **freely given, specific, informed, and unambiguous consent** before setting non-essential cookies.
- Provide users with the ability to **access, export, correct, and delete** their personal data.
- Maintain a **legally defensible consent record** (who consented, to what, when, and from which IP).
- Publish a **Privacy Policy** and **Cookie Policy** that explain data use in plain language.
- Allow users to **withdraw consent** at any time, as easily as they gave it.

This plugin implements all of the above as a single self-contained OSSN component that can be installed without modifying any core files.

---

## 2. Features at a Glance

| Feature | Description |
|---|---|
| 🍪 **Cookie consent banner** | Fixed bottom-of-page banner with Accept All / Reject Non-Essential / Customise options |
| ⚙️ **Preference modal** | In-banner modal with per-category toggle switches (Necessary, Analytics, Marketing) |
| 📋 **Consent logging** | Every consent event stored in the database: user ID (if logged in), IP address, choice, selected categories, timestamp, user agent |
| 📄 **Privacy Policy page** | Publicly accessible at `/privacy-policy` — content editable from admin panel |
| 📄 **Cookie Policy page** | Publicly accessible at `/cookie-policy` — content editable from admin panel |
| 📦 **Data export** | Logged-in users can download all their personal data as a JSON file |
| 🗑️ **Right to be Forgotten** | Logged-in users can permanently delete their account and all personal data (password-confirmed) |
| 🔄 **Consent withdrawal** | Users can update their cookie choices at any time via their account menu |
| 🛡️ **Script blocking** | JavaScript API (`OssnGDPR.loadScript`, `OssnGDPR.hasConsent`) prevents analytics/marketing scripts from loading before consent |
| 🎨 **Admin configuration** | Configure banner text, colours, cookie category labels, and full policy page HTML from the admin panel — no code changes needed |
| 🌐 **i18n ready** | All UI strings live in `languages/en.php`; additional language files can be dropped in without touching any other files |
| ♿ **Accessible** | Banner and modal use ARIA roles, keyboard navigation, and focus management |
| 📱 **Responsive** | Layout adapts for mobile screens |

---

## 3. System Requirements

| Requirement | Version |
|---|---|
| OSSN | 9.x |
| PHP | 8.0+ |
| MySQL / MariaDB | 8.0 / 10.4+ |
| Web server | Apache 2.4+ or Nginx 1.14+ |

> **Note:** The plugin uses only OSSN core API functions. It does not rely on any external PHP libraries.

---

## 4. Installation

### Step 1 — Upload the component

Copy the entire `OssnGDPR` folder into your OSSN installation's `components/` directory:

```
your-ossn-root/
├── components/
│   └── OssnGDPR/        ← place the folder here
├── index.php
└── ...
```

> The folder **must** be named exactly `OssnGDPR` (case-sensitive on Linux servers).

---

### Step 2 — Run the database migration

The plugin requires two database tables.

**Option A — via command line (recommended):**

```bash
mysql -u YOUR_DB_USER -p YOUR_DB_NAME < components/OssnGDPR/sql/install.sql
```

**Option B — via phpMyAdmin:**

1. Open phpMyAdmin and select your OSSN database.
2. Click the **SQL** tab.
3. Open `components/OssnGDPR/sql/install.sql`, copy its contents, paste into the SQL tab, and click **Go**.

> The script uses `CREATE TABLE IF NOT EXISTS` and `INSERT IGNORE` — it is safe to run multiple times.

**Option C — via the bundled Docker/Podman stack (development):**

If you are running the included `docker/podman-compose.yml` stack, the database is accessible at `localhost:3307`. Run the migration with:

```bash
podman exec ossn-mysql mysql -u ossn_user -possn_pass ossn_db \
  < components/OssnGDPR/sql/install.sql
```

Or open phpMyAdmin at **http://localhost:8083** and follow Option B above.

---

### Step 3 — Activate the component

1. Log in to your OSSN site as an administrator.
2. Navigate to **Administration → Components** (`/administrator/components`).
3. Find **OssnGDPR** in the list and click **Activate**.

Once activated, the cookie consent banner will appear automatically at the bottom of every page for any visitor who has not yet made a consent choice.

---

### Step 4 — Verify the installation

After activation, confirm these URLs resolve correctly:

| URL | Expected result |
|---|---|
| `/privacy-policy` | Privacy Policy page |
| `/cookie-policy` | Cookie Policy page |
| `/gdpr/user/data` | User privacy hub (requires login) |
| `/gdpr/admin` | Admin settings panel (requires admin login) |

If any URL returns a 404, confirm the component folder is named exactly `OssnGDPR` and that OSSN's URL rewriting (`.htaccess`) is working correctly.

---

### Step 5 — Configure the plugin

Go to **Administration → Configure → GDPR Settings** (`/gdpr/admin`) and:

1. Set your **banner heading and body text**.
2. Adjust **banner colours** to match your site branding.
3. Enable/disable **cookie categories** (Analytics, Marketing) as appropriate.
4. Paste your **Privacy Policy** and **Cookie Policy** content into the respective fields.

See [Section 5](#5-post-installation-configuration) for full details on each setting.

---

## 5. Post-Installation Configuration

Navigate to **Administration → Configure → GDPR Settings** (URL: `/gdpr/admin`).

### Banner Text

| Field | Description |
|---|---|
| **Banner Heading** | The bold title shown at the top of the consent banner. Default: *"We use cookies"* |
| **Banner Body Text** | The explanatory paragraph beneath the heading. Should mention why you use cookies and link to your policies. |

### Banner Colours

All three colour fields accept standard hex colour values (e.g. `#1a1a2e`). Use the colour picker or type a value directly.

| Field | Default | Effect |
|---|---|---|
| **Background Colour** | `#1a1a2e` (dark navy) | The banner background |
| **Text Colour** | `#ffffff` (white) | All banner text |
| **Accept Button Colour** | `#e94560` (red-pink) | The "Accept All" and "Save Preferences" buttons |

### Cookie Categories

Enable or disable the **Analytics** and **Marketing** cookie categories. If a category is disabled it will not appear in the preference modal. For each enabled category, set a **Label** and a **Description** (shown to users in the modal).

> **Necessary Cookies** are always shown and cannot be disabled — they are required for the site to function and do not need consent under GDPR.

### Policy Page Content

Both **Privacy Policy** and **Cookie Policy** fields support HTML. Paste your policy text directly into the textarea fields. Basic HTML tags (`<h3>`, `<p>`, `<ul>`, `<li>`, `<strong>`, `<a>`) are supported. If left blank, default placeholder content is shown so the pages are never empty.

---

## 6. User-Facing Features

### 6.1 Cookie Consent Banner

The banner appears at the bottom of every page for users who have not yet made a choice. It provides three actions:

- **Accept All** — consents to all cookie categories. All configured scripts may load.
- **Reject Non-Essential** — only strictly necessary cookies are permitted. Analytics and marketing scripts are blocked.
- **Customise** — opens the Preference Modal (see below).

Once a choice is made, the banner is hidden and the decision is recorded in:
- `localStorage` (key: `ossn_gdpr_consent_data`) — for instant client-side script-gating on subsequent pages.
- Cookie `ossn_gdpr_consent` (1-year lifetime) — so PHP suppresses the banner before the page renders.
- The `ossn_gdpr_consent_logs` database table — the legally defensible audit record.

---

### 6.2 Cookie Preference Modal

Clicking **Customise** opens a modal overlay. Each enabled cookie category is listed with a toggle switch:

- **Necessary** — always on, not toggleable.
- **Analytics** — off by default; user can enable.
- **Marketing** — off by default; user can enable.

Clicking **Save Preferences** records a `custom` consent event and reloads the page with chosen scripts loaded/blocked accordingly.

---

### 6.3 Privacy & Data Settings (logged-in users)

Accessible from **Privacy & Data** in the account menu, or at `/gdpr/user/data`.

| Tool | URL | Description |
|---|---|---|
| Cookie Preferences | `/gdpr/user/preferences` | Update consent choices at any time |
| Export My Data | `/gdpr/user/export` | Download all personal data as JSON |
| Delete My Account | `/gdpr/user/delete` | Permanently remove account and all data |

---

### 6.4 Data Export (Article 20 — Right to Data Portability)

Users can download a JSON file containing:

- Profile information (name, username, email, registration date)
- Posts and wall activity
- Consent history (choices made, timestamps)

The file is delivered as a download attachment named `my-data-USERNAME-YYYY-MM-DD.json`.

---

### 6.5 Account & Data Deletion (Article 17 — Right to Erasure)

The deletion page at `/gdpr/user/delete` requires:

1. The user's **current password** (to confirm identity).
2. An explicit **confirmation checkbox** (delete button disabled until ticked).

On confirmation, the plugin:

1. **Anonymises consent logs** — `user_id` → `NULL`, `ip_address` → `0.0.0.0`, `user_agent` cleared. Log entries are kept for aggregate audit purposes but all identifying information is removed.
2. **Calls OSSN's built-in deletion API** (`ossn_delete_user`) which cascades to remove posts, comments, messages, media, and friend relationships.
3. **Destroys the current session** and redirects to the homepage.

> ⚠️ This action is **permanent and irreversible**.

---

### 6.6 Consent Withdrawal (Article 7(3))

Logged-in users can change their cookie preferences at any time by visiting `/gdpr/user/preferences`. Each update creates a new row in the consent log — the full history is preserved.

---

## 7. Admin Panel Reference

URL: `/gdpr/admin` (admin login required)

| Section | Description |
|---|---|
| **Cookie Banner** | Edit banner heading and body text |
| **Banner Colours** | Set background, text, and button colours |
| **Cookie Categories** | Enable/disable and label Analytics and Marketing categories |
| **Policy Pages** | Edit Privacy Policy and Cookie Policy HTML content |

All settings are saved to the `ossn_gdpr_settings` database table. Changes take effect immediately on the next page load. Each policy textarea includes a **(preview)** link that opens the live policy page in a new tab.

---

## 8. Integrating 3rd-Party Scripts (Script Blocking)

The plugin exposes a JavaScript API via the global `window.OssnGDPR` object.

### `OssnGDPR.loadScript(category, url, callback)`

Appends a `<script>` tag to `<head>` only if the user has consented to the given category.

```javascript
// Google Analytics — load only with analytics consent
OssnGDPR.loadScript(
    'analytics',
    'https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXX',
    function () {
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXX');
    }
);

// Facebook Pixel — load only with marketing consent
OssnGDPR.loadScript(
    'marketing',
    'https://connect.facebook.net/en_US/fbevents.js',
    function () {
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    }
);
```

### `OssnGDPR.hasConsent(category)`

Returns `true` if the user has consented to the given category.

```javascript
if (OssnGDPR.hasConsent('analytics')) {
    // safe to call analytics functions
}
```

### `OssnGDPR.getConsentData()`

Returns the full consent object from `localStorage`, or `null` if no choice has been made yet.

```javascript
var consent = OssnGDPR.getConsentData();
// { choice: "custom", categories: ["necessary", "analytics"], timestamp: "..." }
```

### Available categories

| Key | Description |
|---|---|
| `'necessary'` | Always permitted — essential site functions |
| `'analytics'` | Site usage analytics |
| `'marketing'` | Advertising and remarketing |

---

## 9. Database Schema

### `ossn_gdpr_consent_logs`

| Column | Type | Description |
|---|---|---|
| `id` | INT UNSIGNED PK | Auto-increment primary key |
| `user_id` | INT UNSIGNED (nullable) | OSSN user GUID; `NULL` for guests |
| `ip_address` | VARCHAR(45) | Client IP; set to `0.0.0.0` after deletion |
| `choice` | ENUM | `accepted`, `rejected`, or `custom` |
| `categories` | TEXT (nullable) | JSON array of chosen categories (only for `custom`) |
| `created_at` | DATETIME | Timestamp of the consent event |
| `user_agent` | VARCHAR(512) (nullable) | Browser user agent string |

### `ossn_gdpr_settings`

| Column | Type | Description |
|---|---|---|
| `id` | INT UNSIGNED PK | Auto-increment primary key |
| `setting_key` | VARCHAR(100) UNIQUE | Setting name (e.g. `banner_title`) |
| `setting_val` | TEXT | Setting value |
| `updated_at` | DATETIME | Last modification timestamp (auto-updated) |

---

## 10. File Structure

```
OssnGDPR/
│
├── ossn_manifest.xml              Plugin metadata (name, version, description)
├── ossn_com.xml                   OSSN component descriptor
├── ossn_com.php                   Component entry point
├── OssnGDPR.php                   Main bootstrap: hooks, pages, actions, assets
│
├── classes/
│   ├── OssnGDPRConsent.php        Database class (consent logging, settings, export, deletion)
│   └── OssnGDPRLicense.php        Commercial licence notice
│
├── actions/
│   └── gdpr/
│       ├── save_consent.php       Record consent (guests & users)
│       ├── update_consent.php     Update consent (logged-in users only)
│       ├── export_data.php        Stream JSON export to browser
│       ├── delete_data.php        Verify password, delete account & data
│       └── admin_settings.php     Save admin configuration
│
├── views/default/OssnGDPR/
│   ├── cookie_banner.php          Fixed bottom banner + preferences modal
│   ├── admin_settings.php         Admin configuration form
│   ├── privacy_policy.php         Privacy Policy page content
│   ├── cookie_policy.php          Cookie Policy page content
│   ├── user_data_tools.php        User privacy hub
│   ├── data_export.php            Export confirmation + download button
│   ├── data_deletion.php          Deletion confirmation form
│   └── cookie_preferences.php    Consent update form for logged-in users
│
├── plugins/default/OssnGDPR/     Mirror of views/ (OSSN plugin view registry)
│
├── assets/
│   ├── css/gdpr.css               All component styles
│   └── js/gdpr.js                 Banner logic, localStorage/cookie handling, script-blocking API
│
├── languages/
│   └── en.php                     English UI strings (add de.php, fr.php, etc. for other locales)
│
└── sql/
    ├── install.sql                CREATE TABLE + default settings
    └── uninstall.sql              DROP TABLE (run before removing the component)
```

---

## 11. How Consent is Stored

Consent is persisted in **three places simultaneously**:

```
User clicks "Accept All"
        │
        ├─► localStorage  (ossn_gdpr_consent_data)
        │       Instant client-side lookup — prevents banner flash on
        │       subsequent pages, drives OssnGDPR.hasConsent()
        │
        ├─► Cookie: ossn_gdpr_consent  (1-year, SameSite=Lax)
        │       Read by PHP before page render — suppresses the banner
        │       server-side to prevent flash
        │
        └─► Database: ossn_gdpr_consent_logs
                Legally defensible audit trail — stores user ID,
                IP address, exact choice, timestamp, and user agent.
                Present this if your GDPR compliance is ever challenged.
```

---

## 12. GDPR Legal Requirements — Mapping to This Plugin

| GDPR Requirement | Article | Implemented by |
|---|---|---|
| Inform users about cookies before setting non-essential ones | Art. 6, Recital 32 | Cookie consent banner shown before any non-essential scripts load |
| Obtain freely-given, specific consent | Art. 7 | Three-option banner (accept / reject / customise per-category) |
| Prove consent was given | Art. 7(1) | `ossn_gdpr_consent_logs` table (user ID, IP, choice, timestamp) |
| Allow consent withdrawal at any time | Art. 7(3) | `/gdpr/user/preferences` always accessible from account menu |
| Privacy Policy | Art. 13 | `/privacy-policy` — admin-editable |
| Cookie Policy | Art. 13 | `/cookie-policy` — admin-editable |
| Right of access / data portability | Art. 15, 20 | `/gdpr/user/export` — JSON download |
| Right to erasure | Art. 17 | `/gdpr/user/delete` — password-confirmed account deletion |
| Data minimisation | Art. 5(1)(c) | `OssnGDPR.loadScript()` blocks scripts before consent |
| Technical security measures | Art. 32 | Password verification, CSRF tokens on all forms, input sanitisation |

> **Legal disclaimer:** This plugin provides technical tools to assist with GDPR compliance. It does not constitute legal advice. You remain responsible for ensuring your use of personal data is lawful. Consult a qualified legal advisor for your organisation's full GDPR obligations.

---

## 13. Data Security Considerations

- **CSRF protection** — all forms use OSSN's built-in token system (`ossn_form_token()` / `ossn_add_tokens_to_url()`).
- **Input sanitisation** — user-supplied strings are passed through `htmlspecialchars()`, `strip_tags()`, or `addslashes()` before storage or display.
- **HTML escaping** — all output uses `htmlspecialchars()` with `ENT_QUOTES`, preventing XSS.
- **Colour validation** — hex colour fields validated with `/^#[0-9a-fA-F]{3,6}$/` before saving.
- **Password-confirmed deletion** — the erasure action verifies the user's current password, preventing CSRF-based account takeover.
- **IP address handling** — proxy headers (`CF-Connecting-IP`, `X-Forwarded-For`, `X-Real-IP`) are respected but each value is validated with `filter_var(FILTER_VALIDATE_IP)`.
- **Consent log anonymisation** — on account deletion, consent rows are anonymised (IP → `0.0.0.0`, user_id → `NULL`) rather than deleted, preserving the aggregate audit trail without retaining PII.
- **NULL handling** — guest `user_id` values are inserted via raw PDO prepared statements to correctly bind `NULL` (OSSN's generic `insert()` helper converts PHP `null` to an empty string).

---

## 14. Adding a New Language

All UI text is defined in `languages/en.php`. To add a translation:

1. Copy `languages/en.php` to `languages/XX.php` where `XX` is the [ISO 639-1](https://en.wikipedia.org/wiki/List_of_ISO_639-1_codes) language code (e.g. `de.php` for German).
2. Translate the **values** in the array — do **not** change the keys.
3. OSSN will automatically load the correct file based on the site's active language setting.

```php
// languages/de.php
$language = [
    'gdpr:banner:accept_all'  => 'Alle akzeptieren',
    'gdpr:banner:reject'      => 'Nicht wesentliche ablehnen',
    'gdpr:banner:customise'   => 'Anpassen',
    // ... all other keys
];
```

---

## 15. Uninstalling

> ⚠️ Running `uninstall.sql` **permanently deletes all consent logs and settings**. Only proceed if you no longer need this data.

1. **Deactivate** the component in **Administration → Components**.
2. *(Optional)* **Drop the database tables:**

```bash
mysql -u YOUR_DB_USER -p YOUR_DB_NAME < components/OssnGDPR/sql/uninstall.sql
```

3. **Remove the folder** `components/OssnGDPR/` from your OSSN installation.

---

## 16. Troubleshooting

### Banner does not appear

- Check the component is **activated** in Administration → Components.
- Ensure the database tables exist — run `install.sql` if needed.
- Clear the `ossn_gdpr_consent` cookie in your browser and reload.
- Confirm OSSN's footer hook (`ossn/page/footer/contents`) fires in your active theme.

### Policy pages return 404

- Verify the folder is named exactly `OssnGDPR` (all characters, correct case).
- Check OSSN's URL rewriting is working (visit any other OSSN page to verify).

### Consent is not being saved to the database

- Run `SHOW TABLES LIKE 'ossn_gdpr%';` in MySQL to confirm the tables exist.
- Check the PHP/Apache error log for SQL errors.
- Ensure the database user has `INSERT` and `SELECT` permissions on the OSSN database.

### The "Delete Account" button stays disabled

- The delete button is intentionally disabled until the confirmation checkbox is ticked.
- Ensure JavaScript is enabled in the browser.

### Admin settings are not saving

- Confirm you are logged in as an **admin** (not a regular user).
- Check for CSRF token errors — clear browser cookies, log in again, and retry.

---

## 17. GDPR Compliance Checklist

- [ ] **Component activated** in Administration → Components
- [ ] **Database tables created** (`ossn_gdpr_consent_logs`, `ossn_gdpr_settings`)
- [ ] **Banner appears** to new visitors on all pages
- [ ] **Accept All** records `accepted` in consent logs
- [ ] **Reject** records `rejected` in consent logs
- [ ] **Customise** opens the preference modal correctly
- [ ] `/privacy-policy` loads and displays policy content
- [ ] `/cookie-policy` loads and displays cookie information
- [ ] `/gdpr/user/data` loads for logged-in users
- [ ] **Data export** generates and downloads a JSON file
- [ ] **Account deletion** removes the account after password confirmation
- [ ] **Cookie preferences page** allows updating consent at any time
- [ ] **Admin settings page** saves banner text, colours, and policy content
- [ ] **3rd-party scripts** wrapped in `OssnGDPR.loadScript()` (if applicable)
- [ ] **Privacy Policy content** reviewed and customised for your organisation
- [ ] **Cookie Policy content** reviewed and lists all cookies you actually set

---

## 18. License & Terms

**OssnGDPR is commercial software. It is not free and not open-source.**

Copyright © 2024 OSSN Developer. All rights reserved.

### Licence Grant

A single purchase grants the buyer ("Licensee") a **non-exclusive, non-transferable** right to install and use this plugin on **one (1) OSSN installation** owned or operated by the Licensee.

### Restrictions

The Licensee may **not**:

- Redistribute, resell, sublicense, or share this plugin or any derivative work with any third party.
- Remove or alter this copyright notice or these licence terms.
- Use this plugin on more sites than the licence covers without purchasing additional licences.

### Modifications

The Licensee may modify the source code for their own use on the licensed installation only. Modified versions may not be distributed.

### No Warranty

This plugin is provided **"as is"**, without warranty of any kind, express or implied. The developer is not liable for any damages arising from its use.

### Support & Updates

Support and updates are provided at the developer's discretion and subject to a valid support agreement.

---

*To purchase a licence, report a bug, or request support, contact the developer.*
