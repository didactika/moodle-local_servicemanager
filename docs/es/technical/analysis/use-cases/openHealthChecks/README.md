---
id: UC-016
name: openHealthChecks
title: Abrir las comprobaciones de un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Abrir las comprobaciones de un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openHealthChecks/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openHealthChecks/README.md) | [Implementación](../../../implementation/use-cases/openHealthChecks/README.md) | [Pruebas](../../../implementation/use-cases/openHealthChecks/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openHealthChecks/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenHealthChecksView | frontera | El registro de las comprobaciones de un esquema. |
| HealthLogController | control | Lee las comprobaciones de un esquema. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| HealthLog | entidad | El resultado de una comprobación de un esquema. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `listChecks` no devuelve ninguna y un total de cero. |
| A2 | `listChecks` no devuelve ninguna y los recuentos de cada estado. |
| A3 | `HealthLogController` pone en su lugar un valor válido. |

## Colaboración

![Colaboración](./collaboration.svg)
