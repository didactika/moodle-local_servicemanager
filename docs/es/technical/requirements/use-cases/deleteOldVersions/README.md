---
id: UC-019
name: deleteOldVersions
title: Eliminar las versiones antiguas
actor: System
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-019 Eliminar las versiones antiguas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteOldVersions/README.md) | [Diseño](../../../design/use-cases/deleteOldVersions/README.md) | [Implementación](../../../implementation/use-cases/deleteOldVersions/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldVersions/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Versiones |
| Objetivo | Mantener el historial de cada esquema en el tamaño que eligió el sitio. |
| Tipo | Secundario, esencial |
| Nivel | Subfunción |
| Requisito | RF-012 |
| Entidades del dominio | SchemaVersion, SiteSettings |

## Contexto

Una tarea programada se ejecuta cada día a las 02:00 y conserva las diez versiones más recientes de cada esquema, salvo que los ajustes indiquen otra cosa.

Cómo se hace: [Ajustes](page:reference/settings).

## Precondiciones

- El cron de Moodle se ejecuta.

## Postcondiciones

- Éxito: ningún esquema tiene más versiones de las que permite el ajuste (RN-017).
- Fallo: no se elimina nada y el registro de la tarea indica por qué.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea a su hora. | Lee el ajuste y cuenta las versiones de cada esquema, la más reciente primero. |
| 2 |  | Elimina las que superan el límite y lo escribe en el registro de la tarea. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La conservación está desactivada, o su número es cero o menos. | No elimina nada y lo indica en el registro de la tarea. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-017 | Las comprobaciones se conservan 30 días y cada esquema conserva sus 10 versiones más recientes, salvo que los ajustes indiquen otra cosa o desactiven la limpieza. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
