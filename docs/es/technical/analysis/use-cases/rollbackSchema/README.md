---
id: UC-003
name: rollbackSchema
title: Revertir a una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Revertir a una versión anterior — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rollbackSchema/README.md) | **Análisis** | [Diseño](../../../design/use-cases/rollbackSchema/README.md) | [Implementación](../../../implementation/use-cases/rollbackSchema/README.md) | [Pruebas](../../../implementation/use-cases/rollbackSchema/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/rollbackSchema/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| RollbackSchemaView | frontera | El historial y su confirmación. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |
| ServiceRole | entidad | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista cierra la ventana; no se pidió nada. |
| A2 | `SchemaVersionController` la rechaza tras `find`. |
| A3 | `SchemaController` la rechaza en `restoreSchema`; `SchemaVersionController` no conserva ninguna copia. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

Tras revertir, la versión actual es una fila antigua del historial, así que la siguiente copia y la conservación de versiones la cuentan por su fecha.
