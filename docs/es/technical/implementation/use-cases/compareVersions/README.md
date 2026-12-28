---
id: UC-015
name: compareVersions
title: Comparar dos versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos versiones — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareVersions/README.md) | [Análisis](../../../analysis/use-cases/compareVersions/README.md) | [Diseño](../../../design/use-cases/compareVersions/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/compareVersions/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/compareVersions/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/compare.php` | página | `pages/compare.php:38` | sí |
| `compare_page` | clase | `classes/output/compare_page.php:75` | sí |
| `version_summary::changes` | método | `classes/schema/version_summary.php:40` | sí |
| `line_diff::rows` | método | `classes/schema/line_diff.php:42` | sí |
| `Compare` | componente React | `js/esm/src/Compare.tsx:25` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Dos versiones se comparan en términos del esquema | flujo principal | `tests/behat/compare.feature:20` | pasa |
| La vista muestra solo los cambios o todas las líneas | flujo principal | `tests/behat/compare.feature:31` | pasa |
| Las flechas recorren los cambios | flujo principal | `tests/behat/compare.feature:42` | pasa |
| Los cambios se nombran | flujo principal | `tests/version_summary_test.php:47` | pasa |
| Los cambios del rol se nombran | flujo principal | `tests/version_summary_test.php:75` | pasa |
| Una línea añadida no desplaza las demás | flujo principal | `tests/line_diff_test.php:33` | pasa |
| La comparación necesita dos versiones | A1 | `tests/behat/compare.feature:56` | pasa |
| Dos versiones iguales no tienen cambios | A2 | `tests/version_summary_test.php:95` | pasa |
| Dos textos iguales no tienen diferencias | A2 | `tests/line_diff_test.php:59` | pasa |
| Sin prueba automática | A3 |  | sin ejecutar |
