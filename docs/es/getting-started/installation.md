---
title: Instalación
summary: Requisitos, cómo instalar el plugin, cómo actualizarlo y cómo quitarlo.
order: 10
---

## Requisitos

Esta página es para Moodle 4.0 a 5.2, que usan las versiones acabadas en `-m400` y necesitan PHP 7.4 o posterior. Para Moodle 5.3 consulte la [compatibilidad](page:reference/compatibility).

## Instalar

Descargue el ZIP de una versión `-m400`, vaya a **Administración del sitio > Extensiones > Instalar complementos**, suba el archivo y siga las indicaciones.

Para instalar desde Git, coloque la rama `MOODLE_400_STABLE` en `local/servicemanager` (en `public/local/servicemanager` desde Moodle 5.1, que sirve su código desde la carpeta `public`) y ejecute:

```bash
php admin/cli/upgrade.php
```

## Quién puede usarlo

Crear y cambiar esquemas necesita `local/servicemanager:manage`, que de serie solo tienen los administradores del sitio. Consultarlos necesita `local/servicemanager:view`, que tienen los gestores; quien tiene `local/servicemanager:manage` también puede consultar todo lo que abre `local/servicemanager:view`. Consulte los [permisos](page:reference/permissions).

El siguiente paso es el [inicio rápido](page:getting-started/quick-start).

## Actualizar

Después de actualizar el código, abra **Administración del sitio > Notificaciones** (o ejecute `php admin/cli/upgrade.php`). Moodle registra las funciones de servicio web del plugin cuando cambia su versión, así que si omite la actualización fallan los campos que sugieren mientras escribe.

## Desinstalar

Al desinstalar el plugin se eliminan antes todos los esquemas y, con cada uno, su usuario de servicio, su rol, su servicio y su token. Los consumidores que llaman a Moodle con esos tokens dejan de funcionar. [Exporte antes los esquemas](page:guides/administrators/import-and-export) si puede necesitarlos.
