---
title: Settings and scheduled tasks
summary: Each setting, its default and what runs on a schedule.
order: 20
---

**Site administration > Server > Web Service Manager > Settings**, for site administrators.

![The settings of the plugin](asset:en/settings.png)

| Setting | Name | Default | What it does |
|---|---|---|---|
| **Notification emails** | `notification_emails` | empty | Comma-separated addresses that receive the health report, with or without an account on the site. |
| **Also notify site administrators** | `notify_admins` | on | Sends the report to the site administrators too. |
| **Notification level** | `notification_level` | Warning | **All (including healthy)** sends a report after every run. **Warning** sends it when a schema is not healthy. **Critical** sends it only when at least one schema is critical, with every issue found. |
| **Enable health check** | `healthcheck_enabled` | on | Off, no schema is checked and no report is sent. |
| **Token lifetime** | `token_lifetime` | 0 | Days a token lasts; with 0 it does not expire. It applies to the tokens made or replaced from then on; the existing ones keep the expiry they have. |
| **Enable log cleanup** | `cleanup_enabled` | on | Deletes old health logs. |
| **Log retention (days)** | `cleanup_retention_days` | 30 | How long a health log is kept. |
| **Enable Version Retention** | `version_retention_enabled` | on | Deletes the oldest versions of each schema. |
| **Max Versions Per Schema** | `version_retention_max` | 10 | How many versions of each schema are kept. |

## Scheduled tasks

In **Site administration > Server > Scheduled tasks**. The default times are:

| Task | When | What it does |
|---|---|---|
| Service Schema Health Check (`\local_servicemanager\task\health_check`) | Daily at 07:00 | [Checks every enabled schema](page:guides/health-checks) and sends the report. |
| Scheduled schema validation (`\local_servicemanager\task\scheduled_validation_task`) | Daily at 03:00 | Keeps the last result of each schema, which the [dashboard](page:guides/dashboard) and the [schema page](page:guides/schema-page) show, and writes it to the log of the task. A failure that is new or different is sent to the addresses of **Notification emails** and, unless turned off, to the site administrators, at every notification level. |
| Clean up old schema versions (`\local_servicemanager\task\version_cleanup_task`) | Daily at 02:00 | Applies the retention of versions. |
| Service Schema Log Cleanup (`\local_servicemanager\task\cleanup_logs`) | Once a day, at a random minute after 02:00 | Applies the retention of health logs. |
