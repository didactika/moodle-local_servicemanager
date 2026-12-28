---
title: Troubleshooting
summary: What to check, error by error.
order: 90
---

## The menu of the plugin does not appear

**Site administration > Server > Web Service Manager** is shown to people who have `local/servicemanager:view` or `local/servicemanager:manage`: **Dashboard** with either of the two and **Import Schemas** with `local/servicemanager:manage`. **Settings** is shown only to people who can change the configuration of the site.

## The fields that suggest as you type fail with "invalidrecord"

The error mentions `local_servicemanager_get_suggestions` in `external_functions`. The plugin was updated without the upgrade, so Moodle does not know its new web service functions. Open **Site administration > Notifications**, or run `php admin/cli/upgrade.php`.

## "Web services: Disabled" or "No protocols enabled"

Turn them on from the dashboard, as in the [quick start](page:getting-started/quick-start), or in **Site administration > Server > Web services > Overview**.

## The schema was created, with warnings

A warning is not an error. The usual ones are a function that this Moodle does not have (a plugin that is not installed), a capability that it does not know and an address of `additional_users` that belongs to no account. The schema works with what exists.

## "A schema with ID ... already exists" or "with the name ... already exists"

The ID and the name of a schema are unique.

## The imported schema has no token

Importing makes no token. Open each schema and [make one](page:guides/administrators/replace-a-token).

## The version is not the one I wrote

When you change the definition and the version is empty, already used or lower than one the schema has had, the plugin saves the next one and says so. See [where a version number comes from](page:guides/versions-and-comparison#where-a-version-number-comes-from).

## The token does not work

A new token stops the old one. Check as well that the web services and the protocol are on, and that the schema is enabled: a disabled schema suspends its user.

## A function returns "access control exception"

The role has the capabilities that the functions declare. Press **N capabilities** on the function to see them, and add what is missing in **Extra capabilities**. For functions that assign, override, switch or see roles, the role also needs the [`role` section](page:reference/yaml#role-optional).
