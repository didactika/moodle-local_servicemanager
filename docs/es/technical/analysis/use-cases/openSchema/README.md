---
id: UC-007
name: openSchema
title: Abrir un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Abrir un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchema/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openSchema/README.md) | [Implementación](../../../implementation/use-cases/openSchema/README.md) | [Pruebas](../../../implementation/use-cases/openSchema/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openSchema/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenSchemaView | frontera | La página de un esquema. |
| OpenSchemaApi | frontera | Las funciones de servicio web a las que llama un script. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| WebServiceFunctionController | control | Busca y sugiere las funciones de Moodle, y cuenta las que faltan. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| HealthLogController | control | Lee las comprobaciones de un esquema. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| WebServiceFunction | entidad | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| ServiceRole | entidad | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| HealthLog | entidad | El resultado de una comprobación de un esquema. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findSchema` no devuelve ninguno; la vista va al panel. |
| A2 | `WebServiceFunctionController` indica qué funciones existen. |

## Colaboración

![Colaboración](./collaboration.svg)
