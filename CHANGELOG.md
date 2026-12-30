# Changelog

All notable changes to the Web Service Manager plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.3.0-m400] - 2026-12-29

### Added

- Moodle's log records when a schema is created, updated, enabled, disabled, restored to an earlier version or deleted, and when a token is created or replaced. Each entry names who did it and the schema id and version, never a token nor an address.
- A setting, **Token lifetime**, gives tokens an optional expiry in days. It is 0, no expiry, by default, and applies to the tokens created or replaced from then on. The page of a schema shows when its token expires, and the health check warns 14 days before.
- The last result of the nightly validation of each schema is kept: the dashboard marks and filters the schemas that failed it, and the page of a schema lists what was found. A failure that is new, or different, is mailed to the recipients of the health reports.

### Changed

- The health check of an expired token is critical instead of a warning.
- `local_servicemanager_regenerate_token` also returns `validuntil` and `expires`.

### Fixed

- Deleting personal data takes the addresses of the person out of `additional_users` in every schema and every version, and takes the person off the users of those web services. Before, the addresses were kept.
- An address in `additional_users` written in another case than the account has authorises that person, and no longer warns that the user was not found.
- Deleting the data of everyone no longer unlinks a schema from its web service account, after which restoring a version failed.
- Deleting the data of the web service account of a schema no longer unlinks it, after which the schema could not be updated or restored.

### Security

- Tokens are made with `random_bytes`.

## [1.2.6-m400] - 2026-12-28

### Fixed

- The usual periods of the date filter, such as **Today**, are counted from the current day in the time zone of the person in Moodle, not in the one of the browser. The rows are matched by their day in that time zone too, so those near midnight are no longer left out or let in by mistake.

## [1.2.5-m400] - 2026-12-28

### Fixed

- The text of a warning reads on its yellow tint: its contrast reaches the 4.5:1 that WCAG 2 AA asks for.

## [1.2.4-m400] - 2026-12-28

### Changed

- The **Web Service Manager** menu of the administration is there for people who have `local/servicemanager:view` or `local/servicemanager:manage` without the capability to configure the site: the dashboard with either, the import with `local/servicemanager:manage`. The settings still need the configuration of the site.
- The version history opens with `local/servicemanager:view` too, from the dashboard and the page of a schema. Rolling back still needs `local/servicemanager:manage`.

### Removed

- The page `pages/upload.php`, which nothing linked to. A file is imported with **Import Schemas**, and its token is made on the page of the schema.

### Fixed

- A person who has `local/servicemanager:manage` and not `local/servicemanager:view` can do everything that viewing allows: the health checks, the version history and the past versions of a schema, comparing them, the documentation, the export and the functions that read schemas.
- A service user or a service that an update creates again for a disabled schema stays disabled: the user is suspended until the schema is enabled, and the new service no longer enables the schema again.
- A token that no longer exists when a schema is updated, such as the one of a deleted service user, is forgotten: the page of the schema offers to make one, and the health check no longer reports it as deleted. No token is made on its own.

## [1.2.3-m400] - 2026-12-28

### Changed

- The task that deletes old health checks runs once a day, at a random minute after 2:00, instead of every minute.
- A person who has `local/servicemanager:manage` and not `local/servicemanager:view` can open the dashboard and the page of a schema, where creating or editing a schema ends.

### Fixed

- A service user that an update creates again, because it had been deleted, gets its role and the authorisation on the service.
- An import with **Rename** also rewrites the `id` line when it has a comment.
- A version is not kept in the history when applying it fails, and neither is the backup of a rollback that is refused.
- The errors of an uploaded file are shown as text.
- The addresses listed in `additional_users` are declared and exported as personal data. They are not deleted, as that would rewrite the schema and its history.
- The comparison refuses versions that do not belong to the schema.
- A schema that cannot be read no longer stops the health check task, and its check says that it failed.
- The bulk actions do not count schemas that do not exist, and the health check task does not count disabled schemas as checked.

## [1.2.2-m400] - 2026-12-28

### Changed

- The notification level **Critical** sends the health report only when at least one schema is critical, with every issue found; before, it sent the same reports as **Warning**.
- An import with **Rename** also renames the schema when its name is taken, adding `(imported)`, `(imported 2)` and so on.
- The file access of a schema is labelled **File downloads** and **File uploads**, whatever its state.
- The help of the YAML editor and of the file to upload names the Documentation page of the dashboard instead of linking to it.

### Fixed

- A person whose address is removed from `additional_users` loses the authorisation on the service, also when the change comes from an import or a rollback. People authorised by hand in Moodle keep it.
- The reason of a version in the history names the schema instead of the version number.
- The versions made by a user who no longer exists are listed and compared, as made by an unknown user.

## [1.2.1-m400] - 2026-11-25

### Changed

- The forms of the plugin (new schema, guided form, import and upload) are drawn as the Didactika design system draws its controls: the fields, the selects, the checkboxes and radios, the autocomplete with its tags and menu, and the file picker.

## [1.2.0-m400] - 2026-11-23

### Changed

- The web services of the site and each protocol are turned on or off from the dashboard without reloading the page: the change is sent to a web service, written as the administration writes it (so it is kept in the log of the configuration), and the summary shows the new state with a message.
- The pages follow the design system with the classes of Bootstrap and Moodle, overridden inside the plugin, and no components of their own, so a theme restyles them by restyling Bootstrap. The tabs are plain text with a line under the open one, with no frame or halo when pressed; a clicked button shows no halo, and the ring of focus shows only from the keyboard. The tabs of the form of a schema look the same.
- The pages have no "Back" links: the breadcrumb of Moodle leads back to the dashboard, the schema and its history.
- The statuses of the health checks are one row of pills that scrolls sideways on a narrow screen.
- When the filters of a list are grouped in one menu, the button that clears the search and every filter is the last item of that menu.
- The state of the web services is shown on the dashboard only: the page of a schema no longer repeats it. The button that turns the web services off is red, as an action that stops every service.
- A search field empties with a small button of its own, which shows the pointer and a soft tint under it, instead of the cross the browser draws.
- The icons that the scripts of the pages add to a button come through the templates of Moodle instead of being written into the page as text.

### Fixed

- The button that clears a search field no longer moves when the pointer is over it: it is centred with auto margins and keeps its place whatever the theme does to a button on hover.
- The menus of the dashboard (Documentation and the actions of each row) are closed until they are opened; the menu of a row floats next to its button and the table never cuts it.
- On a narrow screen the search field gives up its width and the filters never cover it, the name of a schema stays in view while the table scrolls sideways, the bars of a selection take the width of the screen, and the tables of the documentation and the functions of a schema scroll or break inside their box instead of the page.
- A search that finds nothing shows the empty state, at the height of the list and its pager; on Moodle 4.x it showed under the rows even with no filter.
- The bar that goes through the changes of a comparison floats again at the bottom of the window.
- The breadcrumb of the import page names each step once, the icon of the details on the comparison of two versions is shown (it was missing, and Moodle 4.x answered with an error), and the name of a capability is not split by a space.
- The badges of the file access of a schema sit in their column and on their line, as the other rows of the section.

## [1.1.1-m400] - 2026-10-16

### Changed

- The state of a schema is the one its web service has in Moodle. The dashboard, the page of a schema and the functions `local_servicemanager_get_schema` and `local_servicemanager_get_schemas` show it, and a service enabled or disabled in the administration of Moodle enables or disables its schema and its user, as the plugin does. The daily health check takes a state that was changed without an event.
- `local/servicemanager:manage` is for site administrators only: the manager archetype no longer has it, the upgrade takes it from the manager roles, and it carries `RISK_PERSONAL` besides `RISK_CONFIG`, since the guided form looks up the users of the site.
- PHP 7.4 is required, declared in `environment.xml`.
- The users of a list of addresses are read with `get_records_list()`, and the paginated history, its count and the check of a list of capabilities, which nothing called, are gone.
- The health checks of a schema have a page of their own, narrowed to one status and read a page at a time: each row has a stripe of the colour of its status, when it was made and how long ago, the status with its icon, and each finding apart with what it is about in bold. The page of the schema sums them up: the latest check, the count of each status and a link to all of them.

### Fixed

- Saving the guided form of a schema without changing anything no longer makes a new version: what a schema does is compared whatever way it is written, and when nothing changed the stored YAML, comments included, is kept.
- A schema indented by four spaces and without a version is created; the version is written with the indentation of the meta section.
- A `role` section no longer needs PHP 8.1 to be validated.
- The YAML that the guided form writes for review, and a form that comes back with errors or is refused, warn before the page is left, as a form with changes does: what they hold is not saved. Reviewing a schema that is edited without changing it does not warn.
- The setting "Enable health check" turns the health checks off: they ran whatever it said. With it off the task checks, logs and mails nothing, and still takes the state of each web service.
- The daily health report is titled with the short name of the site and an English subject; it had a Spanish one and the word "Campus" in front.
- What a health check found is said with the strings of the plugin, so it can be translated: it was English written in the code, on the pages of the plugin and in the mailed report. An address in the notification setting without an active account is mailed with every name field, under its own address, instead of an English stand-in that raised a debugging message.
- A schema that does not exist is told with the string of the plugin when it is updated, its token is made again or its versions are compared; Moodle showed the identifier of a string instead.
- The functions that create, update and delete a schema answer with the strings of the plugin, and deleting a schema that does not exist says so instead of that it was deleted.
- The whole site is named among the places where the role can be assigned; it showed "system" untranslated.
- The search of the suggestions and the schema id and version of the guided form are read as text, not as raw input.
- The button that turns the web services on opens the search of the administration for the setting (`admin/search.php?query=enablewebservices`).
- The health checks are kept as long as the settings of the log cleanup say; the health check also deleted the ones older than thirty days, whatever they said.
- The bar that goes through the changes of a comparison floats at the bottom of the page and its arrows work: it was drawn outside the page, so its styles and its script did not reach it. Going up before choosing a change goes to the last one.

### Removed

- The message provider "Service schema health alerts", which showed in the notification preferences and was never sent, with the function that would have sent an alert.
- `CHANGES.md`, which had stopped at 1.0.3; `CHANGELOG.md` is the history of the plugin.

## [1.1.0-m400] - 2026-10-11

The release is named after the delivery and the line (`-m` and the lowest Moodle version), and the version of the line is the date it was created and a counter,.

First release of the Moodle 4.0 to 5.2 line, on `MOODLE_400_STABLE`. The Moodle 5.3 line is on `main` (1.1.0-m503).

### Added

- Moodle 4.0 to 5.2 support. The plugin worked from 4.5 before; the code that differs between releases (the `core_external` classes, the cache API, the event of a created role) is handled in one place.
- Guided form to create or edit a schema, next to the YAML editor, with suggestions as you type (at least ten) for functions, plugins, users and capabilities. Editing a schema opens the same form already filled in.
- `role` section in the schema: where the role can be assigned, capabilities that are prevented or prohibited, and the roles it may assign, override, switch to and see. The role-allow matrices that `moodle/role:assign`, `review`, `override` and `switch` need are filled from it.
- Health summary on the dashboard (healthy, warning, critical) and the state of each web service protocol.
- Floating bar for bulk actions, a Documentation menu (reference of the format, this plugin's wiki and Moodle's documentation) and history one click away from each schema.
- Comparator with side by side and unified views, a summary of the changes and the YAML of each version loaded on demand.
- Moodle web service functions `local_servicemanager_get_version` and `local_servicemanager_get_suggestions`.
- The version of a schema is optional. A schema without one starts at 1.0.0; when the version that comes with a change was used already, or is lower than the ones the schema has had, the plugin saves the next one (the last number plus one) and says so, so a change is never refused for not raising the version.
- The page of a schema shows the state of the web services and the protocols, with the buttons to turn them on, as the dashboard does.

### Changed

- The mess detector of the pipeline reports nothing: the long methods of the form, of the YAML builder, of the parser and of the pages are split into methods that do one thing, what each section of a schema says is read by `schema_extractor`, the checks of the role by `role_section_validator`, the values of a YAML entry by `yaml_scalar`, and the listing with pagination that no page used any more is gone.
- Moodle Marketplace review: the nested element selectors and the classes of Moodle inside the styles are written with an explicit parent (`& .btn`), the email of the health report carries its styles on its elements and not in a `<style>` block, and the places that read the database inside a loop (the cleanup of old versions, the recipients of the notification, the users that a schema authorises, the capabilities of the functions and the schemas of an import) read it once.
- The dialogues that show capabilities and names are drawn by Mustache templates from JavaScript and not by HTML written in the script, and the templates no longer decide the name of an icon or of a colour: the page gives them.
- Rolling back to a version asks in a window and changes the history where it is, without leaving the page, through the new function `local_servicemanager_rollback_schema`. A row that cannot be rolled back keeps the place of its button, so the buttons of the same kind are always in the same place.
- The comparison goes through its changes from a bar at the bottom with the arrows, which change it is and where; what changed is a card that folds, with each change as a small label.
- The search box and the button of the filters are pills; the search has one cross, not two.
- The history of a schema has compact rows, icon actions and a floating bar that appears only when a version is chosen to compare; the filters button and the search box take the same colour when they are on.
- The dashboard, the schema, the history and the comparator are redrawn with the same design as the 5.3 line: search that filters as you type, filters asked for once, actions as coloured icons, errors and notifications as dismissible messages.
- The pages are drawn by Mustache templates and AMD modules; the colours come from Bootstrap, so the theme can override them.

## [1.0.3] - 2026-10-05

### Changed

- Declared Moodle 5.3 support.
- File access badges on the schema requirements card now show a tooltip stating whether file download/upload is enabled or disabled, instead of relying on colour alone.

### Fixed

- Use `\core\user::create_user()` on Moodle 5.3+ instead of the deprecated `user_create_user()` (MDL-82650), falling back on older versions.
- The fallback YAML parser (used when the PHP yaml extension is missing) now rejects inconsistently indented lines with an error naming the line, as the extension does, instead of silently dropping or moving them. A mis-indented list such as `extra_capabilities` or `additional_users` can no longer be saved with its items lost. Schemas already stored with such indentation are still read as before, so they can be viewed, health-checked and replaced with corrected YAML.
- Removed an `extra_capabilities` mis-indentation warning, which wrongly flagged an empty `extra_capabilities:` key and marked the schema as `warning`. Both parsers now reject the mis-indentation it guarded against.

## [1.0.2] - 2026-09-06

### Fixed

- Restored the standard Moodle `user_created` event when provisioning service users (#26).
- Added the missing `cachedef_newtoken` language string (#24).
- Made the naming-convention table labels in the schema documentation translatable (#25).

### Added

- Regression coverage for user creation, role creation, role assignment, and schema provisioning events (#26).

## [1.0.1] - 2026-07-14

Maintenance release: an upgrade bug fix and Moodle plugin-directory compliance.

### Added

- Privacy (GDPR) provider implementing the Moodle Privacy API.
- GitHub Actions CI (moodle-plugin-ci) and automated, cleanly-packaged releases.

### Changed

- Web service functions moved from `externallib.php` to per-function classes in `classes/external/`.
- Schema import logic extracted into a dedicated `importer` class.
- Freshly generated tokens stored via the Cache API (`MODE_SESSION`) instead of `$SESSION`.

### Fixed

- Provisioned services and tokens are no longer removed on plugin upgrade.
- Added missing language strings and replaced hard-coded user-facing text with `get_string()`.

## [1.0.0] - 2026-06-25

Initial release.

### Added

- YAML-driven provisioning: an isolated user, role, external service, capabilities, and token per schema.
- Automatic capability resolution from each function's Moodle declaration.
- Dashboard with schema listing, detail view, and in-browser YAML editor with live validation.
- Import/export of schemas as YAML or ZIP, with conflict handling.
- Bulk enable/disable, delete, and export.
- Schema versioning with history, diff, and rollback.
- Scheduled health checks with email notifications and log cleanup.
- REST API (`local_servicemanager_*`) for managing schemas programmatically.

### Security

- Tokens shown only once; service users use non-routable emails; services restricted to authorized users; least-privilege roles.

[Unreleased]: https://github.com/didactika/moodle-local_servicemanager/compare/v1.0.3...HEAD
[1.0.3]: https://github.com/didactika/moodle-local_servicemanager/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/didactika/moodle-local_servicemanager/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/didactika/moodle-local_servicemanager/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/didactika/moodle-local_servicemanager/releases/tag/v1.0.0
