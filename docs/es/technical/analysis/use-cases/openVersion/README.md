---
id: UC-014
name: openVersion
title: Abrir una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Abrir una versión anterior — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersion/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openVersion/README.md) | [Implementación](../../../implementation/use-cases/openVersion/README.md) | [Pruebas](../../../implementation/use-cases/openVersion/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openVersion/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenVersionView | frontera | La página de una versión anterior. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| WebServiceFunctionController | control | Busca y sugiere las funciones de Moodle, y cuenta las que faltan. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |
| WebServiceFunction | entidad | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findVersion` no devuelve ninguna; la vista muestra el error. |

## Colaboración

![Colaboración](./collaboration.svg)
