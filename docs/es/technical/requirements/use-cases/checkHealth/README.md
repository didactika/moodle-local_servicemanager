---
id: UC-004
name: checkHealth
title: Comprobar el estado de los esquemas
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: api
---

# UC-004 Comprobar el estado de los esquemas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/checkHealth/README.md) | [Diseño](../../../design/use-cases/checkHealth/README.md) | [Implementación](../../../implementation/use-cases/checkHealth/README.md) | [Pruebas](../../../implementation/use-cases/checkHealth/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Estado |
| Objetivo | Encontrar lo que dejó de funcionar en un servicio antes que su consumidor, y avisar a quien responde de él. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Schema, HealthLog, WebServiceFunction, ServiceUser, ExternalService, Token, SiteSettings |

## Contexto

Alguien puede eliminar un usuario, desactivar un servicio o desinstalar un plugin que necesita una función. Una tarea programada mira cada esquema activado todos los días a las 07:00 y envía un informe por correo.

Cómo se hace: [Comprobaciones de estado](page:guides/health-checks).

## Precondiciones

- El cron de Moodle se ejecuta.

## Postcondiciones

- Éxito: cada esquema activado tiene un estado y una comprobación nueva en su registro, y el informe se envió cuando lo pide el nivel de notificación (RN-015).
- Fallo: un esquema cuyo YAML no se puede leer es crítico, con el motivo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea a su hora. | Da a cada esquema el estado que tiene su servicio en Moodle (RN-014). |
| 2 |  | Comprueba las funciones, el usuario, el servicio y el token de cada esquema activado. |
| 3 |  | Conserva el peor estado (RN-008) en el esquema, y la comprobación con lo que encontró en el registro. |
| 4 |  | Envía el informe a las direcciones de los ajustes y a los administradores. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | La comprobación de estado está desactivada en los ajustes. | No comprueba ni envía nada. | Fin |
| A2 | 2 | No se puede leer el YAML guardado. | Deja el esquema como crítico con el motivo. | Paso 3 |
| A3 | 4 | El nivel de notificación no pide el informe, o no hay quien lo reciba. | No envía nada. | Fin |
| A4 | 2 | El esquema está desactivado. | Lo deja fuera (RN-009); conserva su último estado. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-008 | Un esquema toma el peor estado de sus funciones, su usuario, su servicio y su token: correcto, advertencia o crítico. |
| RN-009 | Desactivar un esquema desactiva su servicio y suspende su usuario; no se elimina nada, y el esquema no se comprueba mientras está desactivado. |
| RN-014 | Un esquema está activado o desactivado como lo está su servicio en Moodle. |
| RN-015 | Con el nivel **Crítico** el informe solo se envía cuando un esquema es crítico, con todo lo encontrado; con **Advertencia**, cuando hay algo que decir; con **Todos**, siempre. |
| RN-022 | Un token caduca solo cuando el sitio fija una duración, que se aplica a los que se crean desde entonces. La comprobación avisa en sus últimos 14 días y es crítica una vez caducado. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
