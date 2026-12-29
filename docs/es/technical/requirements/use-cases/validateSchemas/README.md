---
id: UC-020
name: validateSchemas
title: Validar los esquemas guardados
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-020 Validar los esquemas guardados

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/validateSchemas/README.md) | [Diseño](../../../design/use-cases/validateSchemas/README.md) | [Implementación](../../../implementation/use-cases/validateSchemas/README.md) | [Pruebas](../../../implementation/use-cases/validateSchemas/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Estado |
| Objetivo | Encontrar qué esquemas ya no se aceptarían en este sitio y avisar a quien es responsable. |
| Tipo | Secundario, esencial |
| Nivel | Subfunción |
| Requisito | RF-013 |
| Entidades del dominio | Schema, WebServiceFunction, SiteSettings |

## Contexto

Una tarea programada se ejecuta cada día a las 03:00 y pasa todos los esquemas guardados, también los desactivados, por las comprobaciones de uno nuevo. Guarda el último resultado de cada uno, que muestran el panel y la página del esquema, y envía un aviso cuando un esquema falla por primera vez o de una forma distinta. No cambia ningún estado.

## Precondiciones

- El cron de Moodle se ejecuta.

## Postcondiciones

- Éxito: el registro de la tarea tiene una línea por esquema: válido, con advertencias o con errores, y su resultado queda guardado.
- Fallo: un esquema con errores se cuenta y la tarea sigue.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea a su hora. | Lee todos los esquemas y comprueba su YAML (RN-001, RN-002). |
| 2 |  | Escribe el resultado de cada uno y cuántos tienen errores, y lo guarda (RN-023). |
| 3 |  | Envía los fallos nuevos o distintos a quien recibe los informes del plugin (RN-023). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Un esquema tiene errores. | Los enumera y lo cuenta. | Paso 2 |
| A2 | 1 | Un esquema solo tiene advertencias. | Las enumera; no cuenta como error. | Paso 2 |
| A3 | 3 | Ningún fallo es nuevo, o no hay quien lo reciba. | No envía nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El ID y el nombre de un esquema son únicos, porque de ellos salen los nombres de su usuario, su rol y su servicio. |
| RN-002 | Una función crítica que el sitio no tiene, una función repetida y un rol que no existe son errores: el esquema no se guarda. Una función opcional, un plugin, una capacidad o un usuario adicional que no se encuentra solo avisa. |
| RN-023 | La validación nocturna guarda el último resultado de cada esquema y envía un aviso cuando sus errores son nuevos o distintos, no mientras sigan igual. Guardar o eliminar el esquema borra el resultado. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
