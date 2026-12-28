---
id: UC-002
name: editSchema
title: Cambiar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Cambiar un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editSchema/README.md) | [Análisis](../../../analysis/use-cases/editSchema/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/editSchema/README.md) | [Pruebas](../../../implementation/use-cases/editSchema/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/editSchema/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/create.php` | página | `pages/create.php:115` |
| `pages/edit.php` | página | `pages/edit.php:33` |
| `guided_schema_form::values_from_yaml` | formulario | `classes/form/guided_schema_form.php:287` |
| `update_schema::execute` | servicio web | `classes/external/update_schema.php:58` |
| `manager::says_the_same` | método | `classes/schema/manager.php:402` |
| `manager::apply_update` | método | `classes/schema/manager.php:310` |
| `version_resolver::resolve` | método | `classes/schema/version_resolver.php:94` |
| `provisioner::reconcile` | método | `classes/schema/provisioner.php:140` |
| `provisioner::deauthorize_removed_users` | método | `classes/schema/provisioner.php:179` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/create.php` | `id`, `mode`, los campos del formulario | la página del esquema, y la versión si se ajustó | errores junto al campo; `error_id_change_forbidden` |
| `local_servicemanager_update_schema` | `id`, `yamlcontent` | `status`, `message` | `schema_not_found`, `error_invalid_yaml`, `error_id_change_forbidden`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas` | actualización |
| `local_servicemanager_history` | creación |
| `user`, `role`, `external_services` | actualización, o creación si ya no existe |
| `role_capabilities`, `external_services_functions`, `external_services_users` | creación y eliminación |
