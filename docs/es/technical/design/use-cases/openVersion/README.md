---
id: UC-014
name: openVersion
title: Abrir una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Abrir una versión anterior — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersion/README.md) | [Análisis](../../../analysis/use-cases/openVersion/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openVersion/README.md) | [Pruebas](../../../implementation/use-cases/openVersion/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openVersion/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/view_history.php` | página | `pages/view_history.php:42` |
| `schema_page::for_history` | método | `classes/output/schema_page.php:77` |
| `history_manager::get_version` | método | `classes/schema/history_manager.php:115` |
| `yaml_parser::parse_stored` | método | `classes/schema/yaml_parser.php:55` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/view_history.php` | `historyid` | la página de la versión | `historynotfound`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_history`, `external_functions` | lectura |
