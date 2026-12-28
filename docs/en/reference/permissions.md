---
title: Permissions
summary: The two capabilities of the plugin and what each one opens.
order: 40
---

| Capability | Given by default to | What it allows |
|---|---|---|
| `local/servicemanager:view` | Managers | The dashboard, the page of a schema, its health checks, the version history, a past version, the comparison of two, exporting and the documentation inside Moodle. |
| `local/servicemanager:manage` | Site administrators only | Create, edit, import, enable, disable and delete schemas, roll back and make tokens. |

Both are checked for the whole site. Everything that `local/servicemanager:view` allows is also allowed with `local/servicemanager:manage`.

Give `local/servicemanager:manage` to another role only on purpose. Whoever has it creates users, roles with any capability and tokens, and can search the accounts of the site from the form. Moodle marks it with the configuration and personal data risks.

The menu **Site administration > Server > Web Service Manager** offers **Dashboard** with either of the two and **Import Schemas** with `local/servicemanager:manage`. Its **Settings** need the configuration of the site (`moodle/site:config`), and so does turning the web services or a protocol on or off from the dashboard.
