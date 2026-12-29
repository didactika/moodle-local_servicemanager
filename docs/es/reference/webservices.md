---
title: Servicios web del plugin
summary: Cada función del servicio externo, con sus parámetros y su respuesta.
order: 30
---

El servicio externo **Web Service - Web Service Manager** (`ws_servicemanager`) tiene cinco funciones. [Cómo preparar una cuenta y llamarlas](page:guides/developers/manage-schemas-through-web-services).

| Función | Parámetros | Respuesta | Capacidad |
|---|---|---|---|
| `local_servicemanager_get_schemas` | ninguno | Una lista con `id`, `schemaid`, `name`, `version`, `enabled`, `timecreated` y `timemodified`. | `local/servicemanager:view` o `local/servicemanager:manage` |
| `local_servicemanager_get_schema` | `id` | Los mismos campos, con `description` y `yaml_content`. | `local/servicemanager:view` o `local/servicemanager:manage` |
| `local_servicemanager_create_schema` | `yamlcontent`, `generatetoken` (desactivado por defecto) | `id`, `status`, `message` y `token`. | `local/servicemanager:manage` |
| `local_servicemanager_update_schema` | `id`, `yamlcontent` | `status` y `message`. | `local/servicemanager:manage` |
| `local_servicemanager_delete_schema` | `id` | `status` y `message`. | `local/servicemanager:manage` |

`id` es el número del esquema en el sitio, el que devuelve `get_schemas`. `schemaid` es el `meta.id` del YAML.

## Las que usa la interfaz

Las propias páginas del plugin llaman a estas funciones. No forman parte del servicio externo, así que un token de ese servicio no puede llamarlas.

| Función | Qué hace | Capacidad |
|---|---|---|
| `local_servicemanager_get_version` | El YAML de una versión anterior de un esquema. | `local/servicemanager:view` o `local/servicemanager:manage` |
| `local_servicemanager_set_enabled` | Habilita o deshabilita un esquema. | `local/servicemanager:manage` |
| `local_servicemanager_rollback_schema` | Vuelve un esquema a una versión. | `local/servicemanager:manage` |
| `local_servicemanager_regenerate_token` | Crea el token de un esquema, o uno nuevo. Responde `id`, `token`, `validuntil` (0 si no caduca) y `expires` (la fecha tal como la dice la página, vacía si no caduca). | `local/servicemanager:manage` |
| `local_servicemanager_get_suggestions` | Las sugerencias de los campos del formulario guiado. | `local/servicemanager:manage` |
| `local_servicemanager_set_web_services` | Habilita o deshabilita los servicios web del sitio, o un protocolo. | `moodle/site:config` |
