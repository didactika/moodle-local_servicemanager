---
id: UC-009
name: deleteSchema
title: Eliminar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSchema/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteSchema/README.md) | [Implementación](../../../implementation/use-cases/deleteSchema/README.md) | [Pruebas](../../../implementation/use-cases/deleteSchema/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteSchema/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteSchemaView | frontera | La confirmación y la barra del panel. |
| DeleteSchemaApi | frontera | Las funciones de servicio web a las que llama un script. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| TokenController | control | Crea, sustituye y elimina el token de un servicio. |
| Token | entidad | El secreto que el consumidor envía con cada llamada. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| ServiceRole | entidad | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| HealthLog | entidad | El resultado de una comprobación de un esquema. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista vuelve sin pedir nada. |
| A2 | `SchemaController` elimina cada uno y cuenta los que fallaron. |
| A3 | `deleteSchema` responde que no está. |

## Colaboración

![Colaboración](./collaboration.svg)
