---
id: UC-015
name: compareVersions
title: Comparar dos versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos versiones — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareVersions/README.md) | [Análisis](../../../analysis/use-cases/compareVersions/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/compareVersions/README.md) | [Pruebas](../../../implementation/use-cases/compareVersions/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/compareVersions/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/compare.php` | página | `pages/compare.php:38` |
| `compare_page` | clase | `classes/output/compare_page.php:75` |
| `version_summary::changes` | método | `classes/schema/version_summary.php:40` |
| `line_diff::rows` | método | `classes/schema/line_diff.php:42` |
| `Compare` | componente React | `js/esm/src/Compare.tsx:25` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/compare.php` | `id`, `compare[]` o `v1`, `v2` | la comparación | `missingparam`, `schema_not_found`, `historynotfound`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_history`, `user` | lectura |
