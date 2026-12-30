---
id: UC-013
name: openVersions
title: Abrir el historial de versiones
actor: Reader, Maintainer
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Abrir el historial de versiones

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openVersions/README.md) | [Diseño](../../../design/use-cases/openVersions/README.md) | [Implementación](../../../implementation/use-cases/openVersions/README.md) | [Pruebas](../../../implementation/use-cases/openVersions/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Responsable |
| Paquete | Versiones |
| Objetivo | Saber qué versiones ha tenido un esquema, quién hizo cada una y por qué. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | SchemaVersion, Schema |

## Contexto

**Historial de versiones** enumera hasta 500 versiones, la más reciente primero, con la actual señalada. Desde aquí se abre una versión, se compara o se revierte a ella.

Cómo se hace: [Versiones y comparación](page:guides/versions-and-comparison).

## Precondiciones

- La persona tiene `local/servicemanager:view` o `local/servicemanager:manage`; revertir necesita `local/servicemanager:manage`.

## Postcondiciones

- Éxito: se muestran las versiones que coinciden, con su autor, su fecha y su motivo.
- Fallo: se abre el panel e indica que no se encontró el esquema.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Historial de versiones**. | Enumera las versiones y señala la actual. |
| 2 | Escribe en la búsqueda o elige un periodo. | Deja las versiones que coinciden por número, autor, motivo o fecha. |
| 3 | Abre el YAML de una versión. | Lo carga y lo muestra bajo su fila. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El usuario que hizo una versión ya no existe. | La enumera como hecha por un usuario desconocido. | Paso 2 |
| A2 | 2 | Ninguna versión coincide. | Lo indica y ofrece quitar la búsqueda y los filtros. | Paso 1 |
| A3 | 3 | No se puede cargar el YAML. | Lo indica y permite intentarlo de nuevo. | Paso 3 |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Versión | `SchemaVersion.version` |
| Fecha | `SchemaVersion.timecreated` |
