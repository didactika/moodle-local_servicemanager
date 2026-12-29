---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisiones e ideas descartadas

## Decisiones

| ID | Fecha | Decisión | Motivo |
| --- | --- | --- | --- |
| DEC-001 | 2026-06-25 | Cada esquema crea su propio usuario, rol, servicio y token. | Un consumidor solo tiene los permisos que necesita, y se desactiva sin tocar los demás. |
| DEC-002 | 2026-07-14 | Un token nuevo espera en una caché de sesión de cinco minutos hasta que la página lo muestra. | No se queda en la sesión ni en la dirección. |
| DEC-003 | 2026-07-14 | Los servicios externos del plugin no llevan su nombre como componente. | Moodle elimina, al actualizar, los servicios de un plugin que no están en su `db/services.php`. |
| DEC-004 | 2026-10-05 | Un YAML que se escribe se lee de forma estricta; uno ya guardado, de forma tolerante. | Una lista mal sangrada se rechaza en vez de perderse, y los esquemas antiguos se siguen abriendo. |
| DEC-005 | 2026-10-11 | La versión sube sola. | Un cambio no se rechaza nunca por su número. |
| DEC-006 | 2026-10-11 | Moodle 4.0 a 5.2 y Moodle 5.3 tienen cada uno su línea. | Moodle 5.3 dibuja las páginas con React; los anteriores, con plantillas. |
| DEC-007 | 2026-10-16 | Un esquema está activado o desactivado como lo está su servicio en Moodle. | Un servicio desactivado en la administración se seguía mostrando como activado. |
| DEC-008 | 2026-10-16 | Cambiar esquemas es solo para los administradores del sitio de forma predeterminada. | Un esquema crea un rol con cualquier capacidad, y el formulario busca a las personas del sitio. |
| DEC-009 | 2026-11-23 | Los servicios web se activan y se desactivan como lo hace la administración de Moodle. | El cambio queda en el registro de la configuración. |
| DEC-010 | 2026-12-28 | Quien se quita de los usuarios adicionales pierde la autorización; quien se autorizó a mano la conserva. | El esquema manda sobre lo que dio, no sobre lo que una persona decidió en Moodle. |
| DEC-011 | 2026-12-29 | El resultado de la validación nocturna tiene su propia tabla, una fila por esquema. | El registro de comprobaciones es el historial del estado, que se pagina, se cuenta y se borra a los 30 días. |
| DEC-012 | 2026-12-29 | Los tokens caducan solo cuando el sitio fija una duración, y los ya creados conservan la suya. | Un consumidor que hoy funciona no deja de hacerlo al actualizar. |

## Descartadas

| Idea | Por qué se descartó |
| --- | --- |
| Un proveedor de mensajes para las alertas de un esquema. | Aparecía en las preferencias de notificación y nunca se enviaba. |
| Rechazar un cambio cuya versión no es superior. | La versión sube ahora sola (DEC-005). |
| Mostrar el estado de los servicios web en la página de cada esquema. | Es del sitio, no del esquema: está solo en el panel. |
