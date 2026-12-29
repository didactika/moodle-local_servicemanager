---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 8.3 or later, TypeScript, SCSS |
| Framework | Moodle 5.3, React (`version.php:31`) |
| Persistence | Moodle database, tables in `db/install.xml` |
| Testing | PHPUnit, Behat |
| Build and run | Styles: `node tools/build-styles.mjs`; scripts: the JavaScript build of Moodle |
| Continuous integration | `.github/workflows/ci.yml` |

## Settings of the site

| Setting | Default | What it does | Location |
| --- | --- | --- | --- |
| `notification_emails` | Empty | The addresses that receive the report. | `settings.php:68` |
| `notify_admins` | On | Also sends the report to the site administrators. | `settings.php:77` |
| `notification_level` | **Warning** | When the report is sent (RN-015). | `settings.php:85` |
| `healthcheck_enabled` | On | Checks the schemas every day. | `settings.php:105` |
| `cleanup_enabled` | On | Deletes the old checks. | `settings.php:136` |
| `cleanup_retention_days` | 30 | The days that a check is kept. | `settings.php:144` |
| `version_retention_enabled` | On | Deletes the old versions. | `settings.php:160` |
| `version_retention_max` | 10 | The versions that each schema keeps. | `settings.php:168` |
| `token_lifetime` | 0 | The days a new token lasts; 0, it does not expire (RN-022). | `settings.php:120` |

They are explained in [Settings](page:reference/settings).

## Environment variables

None: the plugin reads only the configuration of Moodle.
