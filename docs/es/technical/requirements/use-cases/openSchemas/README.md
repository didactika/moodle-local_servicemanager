---
id: UC-006
name: openSchemas
title: Abrir el panel de esquemas
actor: Reader, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Abrir el panel de esquemas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openSchemas/README.md) | [Diseño](../../../design/use-cases/openSchemas/README.md) | [Implementación](../../../implementation/use-cases/openSchemas/README.md) | [Pruebas](../../../implementation/use-cases/openSchemas/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Integración |
| Paquete | Esquemas |
| Objetivo | Saber qué servicios web existen y si están en buen estado, y encontrar uno. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009, RF-007 |
| Entidades del dominio | Schema, WebServiceState |

## Contexto

Un esquema que la validación nocturna encontró mal lleva una insignia, y la lista se puede filtrar por ese resultado.

El panel dice cuántos esquemas están en buen estado y cómo están los servicios web del sitio, y enumera los esquemas. Su búsqueda y sus filtros funcionan en el navegador sobre los primeros 1.000 esquemas. Una integración lee la lista con `local_servicemanager_get_schemas`.

Cómo se hace: [El panel](page:guides/dashboard).

## Precondiciones

- La persona tiene `local/servicemanager:view` o `local/servicemanager:manage`; la cuenta de la integración tiene `local/servicemanager:view`.

## Postcondiciones

- Éxito: se muestran los esquemas que coinciden, doce por página al principio.
- Fallo: sin la capacidad se rechaza la página.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre el **Panel**. | Muestra el recuento de cada estado, el estado de los servicios web y los esquemas por nombre. El estado de cada uno es el de su servicio (RN-014). |
| 2 | Escribe en la búsqueda, o elige un estado o un periodo. | Deja los esquemas que coinciden (RN-011) y conserva en la dirección lo que se pidió. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Todavía no hay esquemas. | Lo indica y, a quien puede gestionarlos, le ofrece **Nuevo esquema** e **Importar esquemas**. | Fin |
| A2 | 2 | Ningún esquema coincide. | Lo indica y ofrece quitar la búsqueda y todos los filtros. | Paso 1 |
| A3 | 1 | El sitio tiene más de 1.000 esquemas. | Enumera los primeros 1.000 por nombre y lo indica. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Una búsqueda encuentra los esquemas que tienen todas las palabras en su nombre, su ID o su versión. Los estados, la activación y el periodo del último cambio la reducen más. |
| RN-014 | Un esquema está activado o desactivado como lo está su servicio en Moodle. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Buscar nombre... | Una búsqueda en `Schema.name`, `Schema.schema_id` y `Schema.version`; se conserva en la dirección. |
| Estado | `Schema.status` |
| Última modificación | La fecha del último cambio de `Schema` |
