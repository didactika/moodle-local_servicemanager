---
id: UC-020
name: validateSchemas
title: Validar los esquemas guardados
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validar los esquemas guardados — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/validateSchemas/README.md) | **Análisis** | [Diseño](../../../design/use-cases/validateSchemas/README.md) | [Implementación](../../../implementation/use-cases/validateSchemas/README.md) | [Pruebas](../../../implementation/use-cases/validateSchemas/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/validateSchemas/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | El planificador de Moodle, que inicia la tarea. |
| ValidateSchemasController | control | Pasa todos los esquemas guardados por las comprobaciones de uno nuevo. |
| WebServiceFunctionController | control | Busca y sugiere las funciones de Moodle, y cuenta las que faltan. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| WebServiceFunction | entidad | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ValidateSchemasController` cuenta el esquema. |
| A2 | `ValidateSchemasController` escribe las advertencias. |
| A3 | `ValidateSchemasController` no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
