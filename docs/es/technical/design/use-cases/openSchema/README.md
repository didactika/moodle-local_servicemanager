---
id: UC-007
name: openSchema
title: Abrir un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Abrir un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchema/README.md) | [Análisis](../../../analysis/use-cases/openSchema/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openSchema/README.md) | [Pruebas](../../../implementation/use-cases/openSchema/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openSchema/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/view.php` | página | `pages/view.php:43` |
| `schema_page::for_schema` | método | `classes/output/schema_page.php:67` |
| `health_page::summary` | método | `classes/output/health_page.php:147` |
| `validation_store::describe` | método | `classes/schema/validation_store.php:104` |
| `token_manager::describe_expiry` | método | `classes/automation/token_manager.php:113` |
| `manager::is_enabled` | método | `classes/schema/manager.php:245` |
| `get_schema::execute` | servicio web | `classes/external/get_schema.php:53` |
| `FunctionsPanel` | componente React | `js/esm/src/components/schema/FunctionsPanel.tsx:28` |
| `ValidationPanel` | componente React | `js/esm/src/components/schema/ValidationPanel.tsx:21` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/view.php` | `id`, `newtoken` | la página del esquema | `schema_not_found`; falta la capacidad |
| `local_servicemanager_get_schema` | `id` | `id`, `schemaid`, `name`, `version`, `description`, `yaml_content`, `enabled`, `timecreated`, `timemodified` | `invalidrecord`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_logs`, `local_servicemanager_results` | lectura |
| `user`, `role`, `external_services`, `external_functions` | lectura |
