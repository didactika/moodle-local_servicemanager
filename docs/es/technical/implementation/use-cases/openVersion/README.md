---
id: UC-014
name: openVersion
title: Abrir una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Abrir una versión anterior — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersion/README.md) | [Análisis](../../../analysis/use-cases/openVersion/README.md) | [Diseño](../../../design/use-cases/openVersion/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openVersion/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openVersion/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/view_history.php` | página | `pages/view_history.php:42` | sí |
| `schema_page::for_history` | método | `classes/output/schema_page.php:83` | sí |
| `history_manager::get_version` | método | `classes/schema/history_manager.php:115` | sí |
| `yaml_parser::parse_stored` | método | `classes/schema/yaml_parser.php:55` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El YAML guardado con una sangría antigua se sigue leyendo | flujo principal | `tests/yaml_parser_test.php:124` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
