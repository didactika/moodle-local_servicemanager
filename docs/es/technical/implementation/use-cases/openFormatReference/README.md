---
id: UC-021
name: openFormatReference
title: Consultar la referencia del YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Consultar la referencia del YAML — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openFormatReference/README.md) | [Análisis](../../../analysis/use-cases/openFormatReference/README.md) | [Diseño](../../../design/use-cases/openFormatReference/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openFormatReference/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openFormatReference/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/documentation.php` | página | `pages/documentation.php:30` | sí |
| `documentation_page` | clase | `classes/output/documentation_page.php:140` | sí |
| `pages/download_example.php` | página | `pages/download_example.php:30` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La referencia se abre desde el menú de documentación | flujo principal | `tests/behat/dashboard.feature:72` | pasa |
| El esquema de ejemplo es válido | flujo principal | `tests/yaml_parser_test.php:145` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
