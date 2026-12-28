---
id: UC-001
name: createSchema
title: Crear un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Crear un esquema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSchema/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createSchema/README.md) | [Implementación](../../../implementation/use-cases/createSchema/README.md) | [Pruebas](../../../implementation/use-cases/createSchema/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createSchema/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateSchemaView | frontera | El formulario con sus dos pestañas. |
| CreateSchemaApi | frontera | Las funciones de servicio web a las que llama un script. |
| SchemaController | control | Lee, crea y cambia los esquemas, tras comprobar lo que dicen. |
| WebServiceFunctionController | control | Busca y sugiere las funciones de Moodle, y cuenta las que faltan. |
| ExternalServiceController | control | Crea, ajusta, suspende y elimina el usuario, el rol y el servicio de un esquema. |
| TokenController | control | Crea, sustituye y elimina el token de un servicio. |
| SchemaVersionController | control | Guarda, lee, compara y restaura las versiones de un esquema. |
| WebServiceFunction | entidad | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. |
| ServiceUser | entidad | El usuario de Moodle con el que llama el consumidor. |
| ServiceRole | entidad | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. |
| ExternalService | entidad | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. |
| Token | entidad | El secreto que el consumidor envía con cada llamada. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| SchemaVersion | entidad | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista pide el YAML de lo rellenado y lo muestra; no se guarda nada. |
| A2 | `SchemaController` lo rechaza en `validateSchema`; la vista conserva lo escrito. |
| A3 | `ExternalServiceController` responde con `discardResources`. |
| A4 | `SchemaController` reúne las advertencias de las comprobaciones y de los usuarios adicionales. |
| A5 | La vista vuelve sin pedir nada. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

Las sugerencias son solo una ayuda: se puede escribir un nombre que nadie sugirió, y las comprobaciones deciden.
