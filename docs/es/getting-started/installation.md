---
title: Instalación
summary: Requisitos, cómo instalar el plugin en Moodle 5.3, cómo actualizarlo y cómo quitarlo.
order: 10
---

## Requisitos

Esta página es para Moodle 5.3, que usa las versiones acabadas en `-m503` y necesita PHP 8.3 o posterior. Para Moodle 4.0 a 5.2 consulte la [compatibilidad](page:reference/compatibility).

## Instalar

Descargue el ZIP de una versión `-m503`, vaya a **Administración del sitio > Extensiones > Instalar complementos**, suba el archivo y siga las indicaciones.

Para instalar desde Git, coloque la rama `main` en `public/local/servicemanager` y ejecute:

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
