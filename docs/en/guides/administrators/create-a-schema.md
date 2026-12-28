---
title: Create a schema
summary: The guided form with suggestions as you type, and the YAML editor.
order: 10
---

**New schema**, in the dashboard, has two tabs: a **Guided form**, which asks for each thing in turn, and a **YAML editor**, where you write or paste the file. Both end in the same YAML and go through the same checks.

## The guided form

![The first sections of the guided form](asset:en/create-basics.png)

1. **Schema ID**: letters, numbers and dots, 50 characters at most. It cannot be changed later.
2. **Name**, unique.
3. **Required functions**: the schema is not created if this Moodle does not have one. **Optional functions** only warn. Choose at least one function.
4. **Generate token automatically** makes a token and shows it once.
5. **Create schema**.

**Version** can stay empty, and **Maintainer** and **Description** are free text. **Access and requirements** holds the extra capabilities, the additional users, the required plugins and whether the service may download or upload files. The fields that search show matches while you type; a capability or a plugin that is not in the list can be written by hand.

## The role

Open **Role** when the service has to assign or see roles, or when it must never have some capability.

![The role section of the guided form](asset:en/create-role.png)

1. **Assignable in**: where the role can be assigned besides the whole site.
2. **May assign**: the roles the service may give to other people.
3. **Prohibited**: capabilities the role can never have.

## The YAML editor

![The YAML editor](asset:en/create-yaml.png)

1. Write or paste the schema in **YAML Content**. The [YAML reference](page:reference/yaml) describes every field.
2. Tick **Generate token automatically** if you want a token.
3. Press **Create schema**. Errors are shown before anything is created.

In the guided form, **Review as YAML** takes what you filled in to this editor.

## What happens then

The plugin creates the service user, the role, the external service and, if you asked for it, the token, and opens the [page of the schema](page:guides/schema-page).
