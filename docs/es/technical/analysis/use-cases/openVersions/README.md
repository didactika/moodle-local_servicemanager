---
id: UC-013
name: openVersions
title: Abrir el historial de versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Abrir el historial de versiones — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersions/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openVersions/README.md) | [Implementación](../../../implementation/use-cases/openVersions/README.md) | [Pruebas](../../../implementation/use-cases/openVersions/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openVersions/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenVersionsView | frontera | La lista de versiones. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SchemaVersionController` responde con la versión y sin autor. |
| A2 | La vista reduce lo que ya tiene. |
| A3 | `readYaml` no responde; la vista conserva la lista. |

## Colaboración

![Colaboración](./collaboration.svg)
