---
id: UC-011
name: exportSchemas
title: Exportar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Exportar esquemas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportSchemas/README.md) | [Análisis](../../../analysis/use-cases/exportSchemas/README.md) | [Diseño](../../../design/use-cases/exportSchemas/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/exportSchemas/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/exportSchemas/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/export.php` | página | `pages/export.php:57` | sí |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:87` | sí |
| `manager::get_all_schemas` | método | `classes/schema/manager.php:156` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1, A2, A3 |  | sin ejecutar |
