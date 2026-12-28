# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site, account and viewport) is in `_defaults.json`; `data/` holds the file that the import recipe uploads.

## Site

A local Moodle 4.0 to 5.2 with the plugin installed from a checkout of the repository, the English and Spanish language packs and the theme Boost. Recipes point at `http://localhost:8400`, a Moodle 4.0; another one can be given when they run. The import recipes upload a file, so the **Upload a file** repository has to be on, as it is by default.

## Example data

All names are invented. Create the data from the Moodle root, as the web server user:

```bash
DOCS_PASSWORD='<password>' php local/servicemanager/tests/docs/seed.php
```

From Moodle 5.1 the path is `public/local/servicemanager`. It can run again: what exists is left as it is. `--remove` deletes only what it created. It never prints a token.

| Account | Name | Roles |
| --- | --- | --- |
| `svadmin` | Marina Solbes | `svsiteadmin` (`moodle/site:config`, `local/servicemanager:view` and `local/servicemanager:manage`) |
| `svauditor` | Bruno Cifuentes | None; an additional user of one schema |

Schemas `sv.library`, `sv.admissions` (with three versions), `sv.progress` (with a warning) and `sv.portal` (disabled), each with its service user, role and external service, and health checks for the enabled ones.

## Running the recipes

`DOCS_PASSWORD` is the password of the example accounts.

The web services of the site and the REST protocol change what the dashboard shows:

- `web-services-off` needs the web services off.
- Every other capture of the dashboard needs the web services and REST on.

Set them before running those captures and put them back afterwards. The recipes do not press any button that saves, so the example data stays as it was.
