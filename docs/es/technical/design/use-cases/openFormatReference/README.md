---
id: UC-021
name: openFormatReference
title: Consultar la referencia del YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Consultar la referencia del YAML — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openFormatReference/README.md) | [Análisis](../../../analysis/use-cases/openFormatReference/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openFormatReference/README.md) | [Pruebas](../../../implementation/use-cases/openFormatReference/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openFormatReference/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/documentation.php` | página | `pages/documentation.php:30` |
| `documentation_page` | clase | `classes/output/documentation_page.php:140` |
| `pages/download_example.php` | página | `pages/download_example.php:30` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/documentation.php` | ninguna | la referencia | falta la capacidad |
| `pages/download_example.php` | ninguna | un fichero YAML | falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| ninguna: los textos son cadenas del plugin | lectura |
