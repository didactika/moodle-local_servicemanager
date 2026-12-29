---
title: Ajustes y tareas programadas
summary: Cada ajuste, su valor por defecto y lo que se ejecuta de forma programada.
order: 20
---

**Administración del sitio > Servidor > Gestor de servicios web > Ajustes**, para los administradores del sitio.

![Los ajustes del plugin](asset:es/settings.png)

| Ajuste | Nombre | Por defecto | Qué hace |
|---|---|---|---|
| **Correos de notificación** | `notification_emails` | vacío | Direcciones separadas por comas que reciben el informe de estado, tengan o no cuenta en el sitio. |
| **Notificar también a los administradores del sitio** | `notify_admins` | activado | Envía el informe también a los administradores. |
| **Nivel de notificación** | `notification_level` | Advertencia | **Todos (incluido el estado correcto)** envía un informe tras cada ejecución. **Advertencia** lo envía cuando un esquema no está correcto. **Crítico** lo envía solo cuando al menos un esquema está en estado crítico, con todos los problemas encontrados. |
| **Habilitar comprobación de estado** | `healthcheck_enabled` | activado | Desactivado, no se comprueba ningún esquema ni se envía informe. |
| **Duración de los tokens** | `token_lifetime` | 0 | Días que dura un token; con 0 no caduca. Se aplica a los tokens que se creen o sustituyan a partir de entonces; los existentes conservan la caducidad que tienen. |
| **Habilitar limpieza de registros** | `cleanup_enabled` | activado | Elimina los registros antiguos de comprobación. |
| **Retención de registros (días)** | `cleanup_retention_days` | 30 | Cuánto se conserva un registro de comprobación. |
| **Habilitar retención de versiones** | `version_retention_enabled` | activado | Elimina las versiones más antiguas de cada esquema. |
| **Máximo de versiones por esquema** | `version_retention_max` | 10 | Cuántas versiones de cada esquema se conservan. |

## Tareas programadas

En **Administración del sitio > Servidor > Tareas programadas**. Las horas por defecto son:

| Tarea | Cuándo | Qué hace |
|---|---|---|
| Comprobación de estado de los esquemas de servicio (`\local_servicemanager\task\health_check`) | Cada día a las 07:00 | [Comprueba cada esquema habilitado](page:guides/health-checks) y envía el informe. |
| Validación programada de esquemas (`\local_servicemanager\task\scheduled_validation_task`) | Cada día a las 03:00 | Guarda el último resultado de cada esquema, que muestran el [panel](page:guides/dashboard) y la [página del esquema](page:guides/schema-page), y lo escribe en el registro de la tarea. Un fallo nuevo o distinto se envía a las direcciones de **Correos de notificación** y, salvo que se desactive, a los administradores del sitio, con cualquier nivel de notificación. |
| Limpiar versiones antiguas de esquemas (`\local_servicemanager\task\version_cleanup_task`) | Cada día a las 02:00 | Aplica la retención de versiones. |
| Limpieza de registros de esquemas de servicio (`\local_servicemanager\task\cleanup_logs`) | Una vez al día, en un minuto al azar a partir de las 02:00 | Aplica la retención de los registros de comprobación. |
