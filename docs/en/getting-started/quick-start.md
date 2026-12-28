---
title: Quick start
summary: Turn the web services on and create a service with its own user, role and token.
order: 20
---

You need to be a site administrator. The menus of the plugin are under **Site administration > Server > Web Service Manager**.

## Turn the web services on

Open **Dashboard**. The second line of the summary says whether the web services of the site answer. If they do not:

![The web services line of the dashboard, with the services off](asset:en/web-services-off.png)

1. Press **Enable web services**.
2. Press **REST**, the protocol most consumers use.

Both settings belong to the whole site, not only to this plugin.

## Create the schema

Press **New schema**. In the **Guided form**:

![The guided form with a schema filled in](asset:en/create-basics.png)

1. Write the **Schema ID**, a short name that does not change, with letters, numbers and dots.
2. Write the **Name**.
3. In **Required functions**, type part of a function name and choose from the suggestions.
4. Leave **Generate token automatically** ticked.
5. Press **Create schema**.

The page of the schema opens with the token in a green box. **Copy it now: it is shown once.** If you lose it, [make a new one](page:guides/administrators/replace-a-token).

## What was created

On the page of the schema, **Provisioned Resources** lists the service user, the role and the external service, with a link to each.

![The service user, the role and the external service of a schema](asset:en/resources.png)

The role has the capabilities that the functions you chose need. Call the service with the token, replacing `YOUR_TOKEN` and using one of the functions of the schema:

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken=YOUR_TOKEN -d wsfunction=core_course_get_courses -d moodlewsrestformat=json
```
