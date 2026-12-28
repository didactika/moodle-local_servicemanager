---
id: UC-015
name: compareVersions
title: Comparar dos versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos versiones — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareVersions/README.md) | **Análisis** | [Diseño](../../../design/use-cases/compareVersions/README.md) | [Implementación](../../../implementation/use-cases/compareVersions/README.md) | [Pruebas](../../../implementation/use-cases/compareVersions/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/compareVersions/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CompareVersionsView | frontera | La comparación y su navegador. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista no pide la comparación. |
| A2 | `compareVersions` responde sin diferencias. |
| A3 | `find` no devuelve ninguna; la vista muestra el error. |

## Colaboración

![Colaboración](./collaboration.svg)
