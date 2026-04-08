# OssnGDPR — GDPR Compliance Plugin for OSSN

> **Commercial Plugin**: This is not free software. See [LICENSE](LICENSE) for terms.

A fully-featured, standalone GDPR compliance component for [Open Source Social Network (OSSN)](https://www.opensource-socialnetwork.org/). Drop it into any OSSN 9.x installation to become compliant with the European General Data Protection Regulation.

📺 **[View Demo & Screenshots](demo.md)**

---

## ✨ Key Features

- 🍪 **Cookie consent banner** with Accept All / Reject / Customise options
- 📋 **Consent logging** with audit trail (user ID, IP, timestamp, choice)
- 📄 **Privacy & Cookie Policy pages** (admin-editable)
- 📦 **Data export** (GDPR Article 20 — Right to Data Portability)
- 🗑️ **Account deletion** (GDPR Article 17 — Right to Erasure)
- 🛡️ **Script blocking API** for analytics/marketing consent-gating
- 🎨 **Fully customizable** admin panel (colors, text, categories)
- 🌐 **i18n ready** — drop in language files without code changes
- ♿ **Accessible** (ARIA roles, keyboard navigation)
- 📱 **Responsive** mobile layout

---

## 📋 Quick Start

```bash
# 1. Upload OssnGDPR/ to your OSSN installation
cp -r OssnGDPR /path/to/ossn/components/

# 2. Run the database migration
mysql -u USER -p DATABASE < OssnGDPR/sql/install.sql

# 3. Activate in OSSN admin panel
#    Administration → Components → OssnGDPR → Activate

# 4. Configure
#    Administration → Configure → GDPR Settings
```

---

## 📖 Full Documentation

- **[Complete Installation & Configuration Guide](OssnGDPR/README.md)**
- **[Demo & Screenshots](demo.md)**

---

## 🔧 System Requirements

| Requirement | Version |
|-------------|---------|
| OSSN        | 9.x     |
| PHP         | 8.0+    |
| MySQL       | 8.0+    |

---

## 🐳 Development Stack (Optional)

A Docker/Podman development environment is included:

```bash
cd docker
podman-compose up -d
```

- **OSSN**: http://localhost:8082 (admin/GdprAdmin123!)
- **phpMyAdmin**: http://localhost:8083
- **MySQL**: localhost:3307

See `docker/podman-compose.yml` for details.

---

## 📄 License

**Commercial License — Not Free Software**

Copyright © 2024 OSSN Developer. All rights reserved.

This plugin is licensed for use on a **single OSSN installation per purchase**. Redistribution, resale, or sublicensing is prohibited. See [LICENSE](LICENSE) for full terms.

To purchase a license or request support, contact the developer.

---

## 🤝 Support

For bug reports, feature requests, or license inquiries, please open an issue or contact the developer directly.
