---
id: UC-009
name: deleteSchema
title: Eliminar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSchema/README.md) | [Análisis](../../../analysis/use-cases/deleteSchema/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteSchema/README.md) | [Pruebas](../../../implementation/use-cases/deleteSchema/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteSchema/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/delete.php` | página | `pages/delete.php:56` |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:74` |
| `delete_schema::execute` | servicio web | `classes/external/delete_schema.php:56` |
| `manager::delete_schema` | método | `classes/schema/manager.php:112` |
| `provisioner::deprovision` | método | `classes/schema/provisioner.php:204` |
| `xmldb_local_servicemanager_uninstall` | función | `db/uninstall.php:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/delete.php` | `id`, `confirm`, `sesskey` | el panel, con un mensaje | `schema_not_found` |
| `pages/bulk_action.php` | `action`, `ids`, `sesskey` | el panel, con cuántos se eliminaron y cuántos fallaron | `no_schemas_selected` |
| `local_servicemanager_delete_schema` | `id` | `status`, `message` | `schema_not_found`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history`, `local_servicemanager_logs`, `local_servicemanager_results` | eliminación |
| `external_tokens`, `external_services`, `external_services_functions`, `external_services_users`, `role` | eliminación |
| `user` | marca de eliminado, con la función de Moodle |
| Registro del sitio | creación (`schema_deleted`) |
