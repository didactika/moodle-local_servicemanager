---
id: UC-011
name: exportSchemas
title: Exportar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Exportar esquemas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportSchemas/README.md) | [Análisis](../../../analysis/use-cases/exportSchemas/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/exportSchemas/README.md) | [Pruebas](../../../implementation/use-cases/exportSchemas/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/exportSchemas/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/export.php` | página | `pages/export.php:57` |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:90` |
| `manager::get_all_schemas` | método | `classes/schema/manager.php:158` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/export.php` | `id` o `all` | un fichero YAML o un ZIP | `schemanotfound_error`, `no_schemas_to_export`, `zipcreationfailed_error` |
| `pages/bulk_action.php` | `action=export`, `ids`, `sesskey` | un ZIP; un ID que no existe se deja fuera | `no_schemas_selected`, `export_error` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas` | lectura |
| carpeta temporal de Moodle | creación y eliminación |
