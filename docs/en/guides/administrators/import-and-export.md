---
title: Import and export
summary: Move schemas between sites with files and archives.
order: 30
---

## Export

| Where | What you get |
|---|---|
| **Export**, on the page of a schema or in the menu of its row | That schema, as a YAML file. |
| **Export All**, at the top of the dashboard | Every schema, in a ZIP. |
| **Export**, in the bar of the chosen schemas | Those schemas, in a ZIP. |

The files hold the YAML that is stored. They do not hold tokens, but they hold the addresses listed in `additional_users`.

## Import

Press **Import Schemas** in the dashboard.

![The import form](asset:en/import-form.png)

1. Choose a `.yaml`, `.yml` or `.txt` file with one schema, or a `.zip` with several.
2. Say what to do when the ID of a schema already exists.
3. Press **Import**.

| Choice | What happens |
|---|---|
| **Skip (keep existing)** | The schema of the site is left as it is. |
| **Overwrite (replace existing)** | The schema of the site is updated with the file, following the [rules of versions](page:guides/versions-and-comparison#where-a-version-number-comes-from). |
| **Rename (add .imported suffix)** | The file becomes a new schema with `.imported` added to its ID. If its `meta.name` is already used, `(imported)` is added to the name, or `(imported 2)` and so on. |

Then a page says, schema by schema, what was imported, left alone or failed, and why. A schema that fails does not stop the others.

![The result of an import](asset:en/import-result.png)

Importing makes no token. [Make one](page:guides/administrators/replace-a-token) on the page of each new schema.
