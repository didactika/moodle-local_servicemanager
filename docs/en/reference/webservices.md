---
title: Web services of the plugin
summary: Each function of the external service, with its parameters and answer.
order: 30
---

The external service **Web Service - Web Service Manager** (`ws_servicemanager`) has five functions. [How to set up an account and call them](page:guides/developers/manage-schemas-through-web-services).

| Function | Parameters | Answer | Capability |
|---|---|---|---|
| `local_servicemanager_get_schemas` | none | A list with `id`, `schemaid`, `name`, `version`, `enabled`, `timecreated` and `timemodified`. | `local/servicemanager:view` or `local/servicemanager:manage` |
| `local_servicemanager_get_schema` | `id` | The same fields, with `description` and `yaml_content`. | `local/servicemanager:view` or `local/servicemanager:manage` |
| `local_servicemanager_create_schema` | `yamlcontent`, `generatetoken` (off by default) | `id`, `status`, `message` and `token`. | `local/servicemanager:manage` |
| `local_servicemanager_update_schema` | `id`, `yamlcontent` | `status` and `message`. | `local/servicemanager:manage` |
| `local_servicemanager_delete_schema` | `id` | `status` and `message`. | `local/servicemanager:manage` |

`id` is the number of the schema in the site, the one `get_schemas` returns. `schemaid` is the `meta.id` of the YAML.

## Used by the interface

The pages of the plugin call these functions themselves. They are not part of the external service, so a token of it cannot call them.

| Function | What it does | Capability |
|---|---|---|
| `local_servicemanager_get_version` | The YAML of one past version of a schema. | `local/servicemanager:view` or `local/servicemanager:manage` |
| `local_servicemanager_set_enabled` | Enables or disables a schema. | `local/servicemanager:manage` |
| `local_servicemanager_rollback_schema` | Brings a schema back to a version. | `local/servicemanager:manage` |
| `local_servicemanager_regenerate_token` | Makes the token of a schema, or a new one. Answers `id`, `token`, `validuntil` (0 when it does not expire) and `expires` (the date as the page says it, empty when it does not). | `local/servicemanager:manage` |
| `local_servicemanager_get_suggestions` | The suggestions of the fields of the guided form. | `local/servicemanager:manage` |
| `local_servicemanager_set_web_services` | Turns the web services of the site, or a protocol, on or off. | `moodle/site:config` |
