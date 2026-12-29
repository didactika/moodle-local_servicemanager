---
title: Health checks
summary: What is checked, how often, where the results are and who is told.
order: 40
---

Once a day, at 07:00 unless you change the scheduled task, the plugin checks every enabled schema. It needs the cron of Moodle to run.

| Status | When |
|---|---|
| **Healthy** | Everything is there and works. |
| **Warning** | An optional function is missing, the service user is suspended, the external service is disabled or the token expires within 14 days. |
| **Critical** | A required function is missing, the token has expired, or the service user, the service or the token has been deleted. |

A schema without a token is not a problem. A disabled schema is not checked and keeps its last status. The task also follows a service that was enabled or disabled from the administration of Moodle: the schema takes the same state.

## Read the results

The page of a schema shows the last check. **View all health checks** opens the log.

![The log of the health checks of a schema](asset:en/health-checks.png)

1. Show **All**, or only the **Healthy**, **Warning** or **Critical** checks.
2. Each check, with its time, status and message. The message is in the language in which the task ran.

## Who is told

After a run, the check can send an email with the subject `<site short name>: Web service schema health report` to the addresses in **Notification emails** and, unless you turn it off, to the site administrators. With the level **All (including healthy)** it sends one after every run. With **Warning** it sends one when any schema has a problem. With **Critical** it sends one only when at least one schema is **Critical**, and the report has every problem found. See [settings](page:reference/settings).

Logs older than 30 days are deleted, unless you change it in the settings.
