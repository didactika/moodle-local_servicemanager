---
id: UC-001
name: createSchema
title: Crear un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Crear un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSchema/README.md) | [Análisis](../../../analysis/use-cases/createSchema/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createSchema/README.md) | [Pruebas](../../../implementation/use-cases/createSchema/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createSchema/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/create.php` | página | `pages/create.php:38` |
| `guided_schema_form::validation` | formulario | `classes/form/guided_schema_form.php:377` |
| `create_schema_form::validation` | formulario | `classes/form/create_schema_form.php:67` |
| `create_schema::execute` | servicio web | `classes/external/create_schema.php:58` |
| `get_suggestions::execute` | servicio web | `classes/external/get_suggestions.php:54` |
| `manager::store_new_schema` | método | `classes/schema/manager.php:278` |
| `validator::validate` | método | `classes/schema/validator.php:53` |
| `provisioner::provision` | método | `classes/schema/provisioner.php:81` |
| `history_manager::save_version` | método | `classes/schema/history_manager.php:40` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/create.php` | `mode`, `reviewbutton`, `generatetoken`, los campos del formulario | la página del esquema, con `newtoken=1` | errores junto al campo, o `error_invalid_yaml` |
| `local_servicemanager_create_schema` | `yamlcontent`, `generatetoken` | `id`, `status`, `message`, `token` | `error_invalid_yaml`; falta la capacidad |
| `local_servicemanager_get_suggestions` | `kind`, `query` | hasta 20 pares de `value` y `label` | `invalid_parameter_exception` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history` | creación |
| `user`, `role`, `role_capabilities`, `role_assignments`, `external_services`, `external_services_functions`, `external_services_users`, `external_tokens` | creación |
| caché de sesión `newtoken` | creación |
