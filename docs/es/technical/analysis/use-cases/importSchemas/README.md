---
id: UC-010
name: importSchemas
title: Importar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Importar esquemas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importSchemas/README.md) | **Análisis** | [Diseño](../../../design/use-cases/importSchemas/README.md) | [Implementación](../../../implementation/use-cases/importSchemas/README.md) | [Pruebas](../../../implementation/use-cases/importSchemas/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/importSchemas/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ImportSchemasView | frontera | El formulario de la importación y su resultado. |
| ExchangeFileController | control | Lee los ficheros que llegan y escribe los que salen. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| ExchangeFile | entidad | El fichero YAML, o el ZIP con varios, que lleva esquemas entre sitios. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista pide el fichero. |
| A2 | `ExchangeFileController` lo cuenta como omitido. |
| A3 | `ExchangeFileController` llama a `editSchema`. |
| A4 | `ExchangeFileController` escribe el ID y el nombre libres en el YAML antes de `createSchema`. |
| A5 | `ExchangeFileController` conserva el motivo y sigue. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

La creación y la actualización de un esquema siguen como en [UC-001](../createSchema/README.md) y [UC-002](../editSchema/README.md).
