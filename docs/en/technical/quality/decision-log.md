---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisions and discarded ideas

## Decisions

| ID | Date | Decision | Why |
| --- | --- | --- | --- |
| DEC-001 | 2026-06-25 | One schema creates its own user, role, service and token. | A consumer has only the permissions it needs, and is turned off without touching the others. |
| DEC-002 | 2026-07-14 | A new token waits in a session cache of five minutes until the page shows it. | It is not left in the session or in the address. |
| DEC-003 | 2026-07-14 | The external services of the plugin do not carry its name as their component. | Moodle deletes, on upgrade, the services of a plugin that are not in its `db/services.php`. |
| DEC-004 | 2026-10-05 | A YAML that is written is read strictly; one already stored, leniently. | A badly indented list is refused instead of lost, and the older schemas still open. |
| DEC-005 | 2026-10-11 | The version rises by itself. | A change is never refused for its number. |
| DEC-006 | 2026-10-11 | Moodle 4.0 to 5.2 and Moodle 5.3 have a line each. | Moodle 5.3 draws the pages with React; the older ones, with templates. |
| DEC-007 | 2026-10-16 | A schema is enabled or disabled as its service is in Moodle. | A service turned off in the administration was still shown as enabled. |
| DEC-008 | 2026-10-16 | Changing schemas is only for site administrators by default. | A schema creates a role with any capability, and the form looks up the people of the site. |
| DEC-009 | 2026-11-23 | The web services are turned on and off as the administration of Moodle does it. | The change is in the log of the configuration. |
| DEC-010 | 2026-12-28 | Whoever is removed from the additional users loses the authorisation; whoever was authorised by hand keeps it. | The schema rules over what it gave, not over what a person decided in Moodle. |
| DEC-011 | 2026-12-29 | The result of the nightly validation has a table of its own, one row for each schema. | The log of checks is the history of the health, which is paged, counted and deleted after 30 days. |
| DEC-012 | 2026-12-29 | Tokens expire only when the site sets a lifetime, and those already made keep theirs. | A consumer that works today does not stop by upgrading. |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| A message provider for the alerts of a schema. | It was in the notification preferences and was never sent. |
| Refusing a change whose version is not higher. | The version now rises by itself (DEC-005). |
| Showing the state of the web services on the page of each schema. | It is of the site, not of the schema: it is only on the dashboard. |
