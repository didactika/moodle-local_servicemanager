---
title: Permissions
summary: The two capabilities of the plugin and what each one opens.
order: 40
---

| Capability | Given by default to | What it allows |
|---|---|---|
| `local/servicemanager:view` | Managers | The dashboard, the page of a schema, its health checks, exporting and the documentation inside Moodle. Also a past version and the comparison of two, by their address. |
| `local/servicemanager:manage` | Site administrators only | Create, edit, import, enable, disable and delete schemas, see the version history, roll back and make tokens. |

Both are checked for the whole site. The dashboard and the page of a schema open with either of the two.

Give `local/servicemanager:manage` to another role only on purpose. Whoever has it creates users, roles with any capability and tokens, and can search the accounts of the site from the form. Moodle marks it with the configuration and personal data risks.

The menu **Site administration > Server > Web Service Manager** is shown only to people who can change the configuration of the site (`moodle/site:config`). Turning the web services or a protocol on or off from the dashboard needs that capability too.
