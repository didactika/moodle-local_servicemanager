---
id: UC-005
name: changeWebServicesStatus
title: Activar o desactivar los servicios web
actor: Administrator
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Activar o desactivar los servicios web

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | [Diseño](../../../design/use-cases/changeWebServicesStatus/README.md) | [Implementación](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeWebServicesStatus/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Estado |
| Objetivo | Hacer que los servicios web del sitio, o un protocolo, respondan o dejen de responder. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008 |
| Entidades del dominio | WebServiceState |

## Contexto

Un esquema puede estar bien y no responder porque los servicios web del sitio están desactivados, o activados sin ningún protocolo. El panel lo indica, y quien puede cambiar la configuración del sitio lo cambia allí.

Cómo se hace: [El panel](page:guides/dashboard).

## Precondiciones

- El administrador tiene `moodle/site:config`; el panel necesita también `local/servicemanager:view` o `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el ajuste tiene su valor nuevo, el registro de la configuración tiene el cambio, y el panel lo indica.
- Fallo: no cambia nada y un mensaje lo indica.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Activar los servicios web**, o un protocolo. | Escribe el ajuste como lo hace la administración de Moodle (RN-010). |
| 2 |  | Muestra el estado nuevo en el panel, con un mensaje. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El administrador selecciona **Desactivar los servicios web**. | Pide confirmación, porque todos los servicios web del sitio dejan de responder. | Paso 1 |
| A2 | 1 | El cambio se rechaza, o el protocolo no existe. | Indica que no se pudo guardar. | Paso 1 |
| A3 | 1 | La persona no puede cambiar la configuración del sitio. | Muestra el estado sin botones que lo cambien. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-010 | Los servicios web del sitio y sus protocolos solo los cambia quien tiene `moodle/site:config`, y cada cambio queda en el registro de la configuración de Moodle. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
