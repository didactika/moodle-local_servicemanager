---
title: Comprobaciones de estado
summary: Qué se comprueba, cada cuánto, dónde están los resultados y a quién se avisa.
order: 40
---

Una vez al día, a las 07:00 salvo que cambie la tarea programada, el plugin comprueba cada esquema habilitado. Necesita que se ejecute el cron de Moodle.

| Estado | Cuándo |
|---|---|
| **Correcto** | Todo está ahí y funciona. |
| **Advertencia** | Falta una función opcional, el usuario de servicio está suspendido, el servicio externo está deshabilitado o el token caduca en 14 días o menos. |
| **Crítico** | Falta una función requerida, el token ha caducado, o se ha eliminado el usuario de servicio, el servicio o el token. |

Que un esquema no tenga token no es un problema. Un esquema deshabilitado no se comprueba y conserva su último estado. La tarea también sigue a un servicio habilitado o deshabilitado desde la administración de Moodle: el esquema adopta el mismo estado.

## Leer los resultados

La página del esquema muestra la última comprobación. **Ver todas las comprobaciones de estado** abre el registro.

![El registro de comprobaciones de estado de un esquema](asset:es/health-checks.png)

1. Muestre **Todos**, o solo las comprobaciones en **Correcto**, **Advertencia** o **Crítico**.
2. Cada comprobación, con su hora, estado y mensaje. El mensaje está en el idioma en que se ejecutó la tarea.

## A quién se avisa

Después de una ejecución, la comprobación puede enviar un correo con el asunto `<nombre corto del sitio>: Informe de estado de los esquemas de servicios web` a las direcciones de **Correos de notificación** y, salvo que lo desactive, a los administradores del sitio. Con el nivel **Todos (incluido el estado correcto)** lo envía después de cada ejecución. Con **Advertencia** lo envía cuando algún esquema tiene un problema. Con **Crítico** lo envía solo cuando al menos un esquema está en **Crítico**, y el informe recoge todos los problemas encontrados. Consulte los [ajustes](page:reference/settings).

Los registros de más de 30 días se eliminan, salvo que lo cambie en los ajustes.
