---
id: UC-019
name: deleteOldVersions
title: Eliminar las versiones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar las versiones antiguas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldVersions/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteOldVersions/README.md) | [Implementación](../../../implementation/use-cases/deleteOldVersions/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldVersions/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteOldVersions/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | El planificador de Moodle, que inicia la tarea. |
| DeleteOldVersionsController | control | Elimina las versiones que superan el límite de cada esquema. |
| SiteSettings | entidad | Los ajustes del plugin: a quién se avisa, si se comprueban los esquemas, y cuánto se conservan las comprobaciones y las versiones. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DeleteOldVersionsController` se detiene tras leer los ajustes. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

Las versiones se cuentan por fecha, así que la versión actual de un esquema revertido puede estar entre las eliminadas; el esquema conserva su propio YAML.
