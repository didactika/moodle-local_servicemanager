---
id: UC-006
name: openSchemas
title: Abrir el panel de esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Abrir el panel de esquemas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchemas/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openSchemas/README.md) | [Implementación](../../../implementation/use-cases/openSchemas/README.md) | [Pruebas](../../../implementation/use-cases/openSchemas/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openSchemas/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenSchemasView | frontera | El panel: recuentos, servicios web y lista. |
| OpenSchemasApi | frontera | Las funciones de servicio web a las que llama un script. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| WebServiceStateController | control | Lee y cambia el estado de los servicios web del sitio. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| WebServiceState | entidad | Si los servicios web del sitio están activados y qué protocolos responden. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `listSchemas` no devuelve ninguno; la vista ofrece crear o importar. |
| A2 | La vista reduce lo que ya tiene; no pide nada. |
| A3 | `SchemaController` responde con los primeros 1.000 y el total. |

## Colaboración

![Colaboración](./collaboration.svg)
