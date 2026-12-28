---
id: UC-021
name: openFormatReference
title: Consultar la referencia del YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Consultar la referencia del YAML — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openFormatReference/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openFormatReference/README.md) | [Implementación](../../../implementation/use-cases/openFormatReference/README.md) | [Pruebas](../../../implementation/use-cases/openFormatReference/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openFormatReference/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenFormatReferenceView | frontera | La página de la referencia. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SchemaController` responde con el fichero de ejemplo. |

## Colaboración

![Colaboración](./collaboration.svg)
