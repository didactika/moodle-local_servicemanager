---
id: UC-016
name: openHealthChecks
title: Abrir las comprobaciones de un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Abrir las comprobaciones de un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openHealthChecks/README.md) | [Análisis](../../../analysis/use-cases/openHealthChecks/README.md) | [Diseño](../../../design/use-cases/openHealthChecks/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openHealthChecks/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openHealthChecks/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/health.php` | página | `pages/health.php:35` | sí |
| `health_page` | clase | `classes/output/health_page.php:66` | sí |
| `health_page::counts` | método | `classes/output/health_page.php:184` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La página de un esquema resume las comprobaciones y lleva a todas | flujo principal | `tests/behat/health.feature:12` | pasa |
| Las comprobaciones se muestran página a página | flujo principal | `tests/health_page_test.php:75` | pasa |
| Las comprobaciones se reducen a un estado | flujo principal | `tests/health_page_test.php:98` | pasa |
| Los hallazgos de una comprobación van por separado | flujo principal | `tests/health_page_test.php:131` | pasa |
| Un esquema nunca comprobado lo indica | A1 | `tests/behat/health.feature:41` | pasa |
| Lo que no se puede pedir vuelve a un valor válido | A3 | `tests/health_page_test.php:116` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
