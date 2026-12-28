---
title: Privacy
summary: What the plugin stores about people and what leaves the site.
order: 50
---

## What is stored

| Data | Where it comes from |
|---|---|
| Who made each version of a schema, when and why | The version history. |
| The service account of each schema | The account the plugin creates, which belongs to no person. |
| Email addresses listed in `additional_users` | Written in the YAML of the schema and of its versions. |

The plugin declares all three to the privacy tools of Moodle. The addresses are exported for the person who has them, but not deleted, as that would rewrite the schema and its history. The health logs hold the result of the checks.

## What leaves the site

- The health report, sent to the addresses of **Notification emails** and to the site administrators.
- The files you export, which hold the addresses of `additional_users`.
- Whatever a consumer reads with its token, within the functions and capabilities of its schema.

The plugin calls no outside service.

## Removing data

Deleting a schema removes its history, its health logs, its token, its service, its role and its account. Uninstalling the plugin does it for every schema.
