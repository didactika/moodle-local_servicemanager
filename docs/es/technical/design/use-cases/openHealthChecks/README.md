---
id: UC-016
name: openHealthChecks
title: Abrir las comprobaciones de un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Abrir las comprobaciones de un esquema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openHealthChecks/README.md) | [Análisis](../../../analysis/use-cases/openHealthChecks/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openHealthChecks/README.md) | [Pruebas](../../../implementation/use-cases/openHealthChecks/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openHealthChecks/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/health.php` | página | `pages/health.php:35` |
| `health_page` | clase | `classes/output/health_page.php:66` |
| `health_page::counts` | método | `classes/output/health_page.php:184` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/health.php` | `id`, `status`, `page`, `perpage` | una página de comprobaciones | `schema_not_found`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_logs`, `local_servicemanager_schemas` | lectura |
