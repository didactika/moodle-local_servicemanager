---
id: UC-002
name: editSchema
title: Cambiar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Cambiar un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editSchema/README.md) | **Análisis** | [Diseño](../../../design/use-cases/editSchema/README.md) | [Implementación](../../../implementation/use-cases/editSchema/README.md) | [Pruebas](../../../implementation/use-cases/editSchema/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/editSchema/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| EditSchemaView | frontera | El formulario, relleno con el esquema. |
| EditSchemaApi | frontera | Las funciones de servicio web a las que llama un script. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| TokenController | control | Crea, sustituye y elimina el token de un servicio. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| ServiceRole | entidad | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| Token | entidad | El secreto que el consumidor envía con cada llamada. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SchemaController` lo rechaza en `validateSchema`. |
| A2 | `SchemaController` lo compara con el guardado y no cambia nada. |
| A3 | `SchemaVersionController` responde con la versión siguiente. |
| A4 | `SchemaVersionController` responde con la misma versión y no conserva ninguna fila. |
| A5 | `ExternalServiceController` crea lo que ya no existe; `TokenController` pasa el token al servicio nuevo. |
| A6 | La vista vuelve sin pedir nada. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

La versión se conserva en el historial antes de ajustar los recursos, y nada une los dos pasos.
