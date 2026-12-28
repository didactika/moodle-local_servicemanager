---
id: UC-008
name: changeSchemaStatus
title: Activar o desactivar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Activar o desactivar un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeSchemaStatus/README.md) | [Análisis](../../../analysis/use-cases/changeSchemaStatus/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeSchemaStatus/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/changeSchemaStatus/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `set_enabled::execute` | servicio web | `classes/external/set_enabled.php:53` |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:30` |
| `manager::set_enabled` | método | `classes/schema/manager.php:191` |
| `provisioner::set_enabled` | método | `classes/schema/provisioner.php:230` |
| `setSchemaEnabled` | módulo de servicio | `js/esm/src/services/api.ts:42` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_servicemanager_set_enabled` | `id`, `enabled` | `id`, `enabled` | `schema_not_found`; falta la capacidad |
| `pages/bulk_action.php` | `action`, `ids`, `sesskey` | el panel, con cuántos cambiaron | `no_schemas_selected` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas` | actualización |
| `external_services`, `user` | actualización |
