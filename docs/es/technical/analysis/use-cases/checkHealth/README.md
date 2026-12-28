---
id: UC-004
name: checkHealth
title: Comprobar el estado de los esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Comprobar el estado de los esquemas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/checkHealth/README.md) | **Análisis** | [Diseño](../../../design/use-cases/checkHealth/README.md) | [Implementación](../../../implementation/use-cases/checkHealth/README.md) | [Pruebas](../../../implementation/use-cases/checkHealth/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/checkHealth/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | El planificador de Moodle, que inicia la tarea. |
| SiteMail | frontera | El correo del sitio. |
| CheckHealthController | control | Comprueba todos los esquemas, guarda el resultado y envía el informe. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| WebServiceFunctionController | control | Busca y sugiere las funciones de Moodle, y cuenta las que faltan. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| SiteSettings | entidad | Los ajustes del plugin: a quién se avisa, si se comprueban los esquemas, y cuánto se conservan las comprobaciones y las versiones. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| WebServiceFunction | entidad | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| Token | entidad | El secreto que el consumidor envía con cada llamada. |
| HealthLog | entidad | El resultado de una comprobación de un esquema. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `CheckHealthController` se detiene tras el primer paso. |
| A2 | `inspectSchema` responde con el estado crítico y el motivo. |
| A3 | `CheckHealthController` no llama a `SiteMail`. |
| A4 | `CheckHealthController` pasa al esquema siguiente. |

## Colaboración

![Colaboración](./collaboration.svg)
