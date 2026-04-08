# OssnGDPR Demo & Screenshots

> **Note:** Add your demo screenshots and usage examples here to showcase the plugin's features.

## Cookie Consent Banner

*Screenshot: The cookie banner as it appears at the bottom of the page*

The banner appears automatically for first-time visitors with three options:
- **Accept All** — consent to all cookie categories
- **Reject Non-Essential** — only necessary cookies allowed
- **Customise** — opens the preference modal

## Preference Modal

*Screenshot: The customization modal with category toggles*

Users can fine-tune their consent:
- ✅ Necessary (always on)
- ☐ Analytics
- ☐ Marketing

## Admin Configuration Panel

*Screenshot: The admin settings page at /gdpr/admin*

Admins can configure:
- Banner heading and body text
- Color scheme (background, text, buttons)
- Cookie category labels and descriptions
- Full HTML Privacy Policy and Cookie Policy content

## User Privacy Hub

*Screenshot: The user privacy hub at /gdpr/user/data*

Logged-in users have access to:
- **Cookie Preferences** — update consent choices
- **Export My Data** — download personal data as JSON
- **Delete My Account** — permanent account and data deletion

## Data Export

*Screenshot: JSON export download with sample data structure*

Example export format:
```json
{
  "profile": {
    "guid": 1,
    "username": "john_doe",
    "email": "john@example.com",
    "fullname": "John Doe"
  },
  "consent_logs": [...],
  "wall_posts": [...]
}
```

## Script Blocking API

Example integration with Google Analytics:

```javascript
OssnGDPR.loadScript(
    'analytics',
    'https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXX',
    function () {
        gtag('config', 'G-XXXXXXXX');
    }
);
```

Scripts only load after user consent.

---

*Add your own screenshots and demo content to complete this file.*
