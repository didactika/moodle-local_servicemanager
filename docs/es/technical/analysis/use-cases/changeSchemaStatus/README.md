---
id: UC-008
name: changeSchemaStatus
title: Activar o desactivar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Activar o desactivar un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeSchemaStatus/README.md) | **Análisis** | [Diseño](../../../design/use-cases/changeSchemaStatus/README.md) | [Implementación](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeSchemaStatus/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/changeSchemaStatus/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChangeSchemaStatusView | frontera | El botón de la página y la barra del panel. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SchemaController` cambia cada uno por turno. |
| A2 | `SchemaController` lo rechaza; la vista lo indica. |

## Colaboración

![Colaboración](./collaboration.svg)
