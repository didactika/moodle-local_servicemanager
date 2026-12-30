---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 8.3 o posterior, TypeScript, SCSS |
| Framework | Moodle 5.3, React (`version.php:31`) |
| Persistencia | Base de datos de Moodle, tablas en `db/install.xml` |
| Pruebas | PHPUnit, Behat |
| Construcción y ejecución | Estilos: `node tools/build-styles.mjs`; scripts: la construcción de JavaScript de Moodle |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

| Ajuste | Valor inicial | Qué hace | Ubicación |
| --- | --- | --- | --- |
| `notification_emails` | Vacío | Las direcciones que reciben el informe. | `settings.php:68` |
| `notify_admins` | Activado | Envía también el informe a los administradores del sitio. | `settings.php:77` |
| `notification_level` | **Advertencia** | Cuándo se envía el informe (RN-015). | `settings.php:85` |
| `healthcheck_enabled` | Activado | Comprueba los esquemas cada día. | `settings.php:105` |
| `cleanup_enabled` | Activado | Elimina las comprobaciones antiguas. | `settings.php:136` |
| `cleanup_retention_days` | 30 | Los días que se conserva una comprobación. | `settings.php:144` |
| `version_retention_enabled` | Activado | Elimina las versiones antiguas. | `settings.php:160` |
| `version_retention_max` | 10 | Las versiones que conserva cada esquema. | `settings.php:168` |
| `token_lifetime` | 0 | Los días que dura un token nuevo; con 0 no caduca (RN-022). | `settings.php:120` |

Se explican en [Ajustes](page:reference/settings).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
