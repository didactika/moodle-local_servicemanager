---
id: UC-011
name: exportSchemas
title: Exportar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Exportar esquemas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportSchemas/README.md) | **Análisis** | [Diseño](../../../design/use-cases/exportSchemas/README.md) | [Implementación](../../../implementation/use-cases/exportSchemas/README.md) | [Pruebas](../../../implementation/use-cases/exportSchemas/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/exportSchemas/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ExportSchemasView | frontera | Los botones que descargan un fichero. |
| ExchangeFileController | control | Lee los ficheros que llegan y escribe los que salen. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| ExchangeFile | entidad | El fichero YAML, o el ZIP con varios, que lleva esquemas entre sitios. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExchangeFileController` pone todos los esquemas en un fichero. |
| A2 | `ExchangeFileController` pone los elegidos en un fichero. |
| A3 | `SchemaController` no devuelve ninguno; la vista lo indica. |

## Colaboración

![Colaboración](./collaboration.svg)
