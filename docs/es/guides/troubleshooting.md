---
title: Solución de problemas
summary: Qué revisar, error por error.
order: 90
---

## No aparece el menú del plugin

**Administración del sitio > Servidor > Gestor de servicios web** se muestra a quien puede cambiar la configuración del sitio. Los demás con `local/servicemanager:view` abren el panel en `/local/servicemanager/pages/dashboard.php`.

## Los campos que sugieren mientras escribe fallan con «invalidrecord»

El error menciona `local_servicemanager_get_suggestions` en `external_functions`. El plugin se actualizó sin ejecutar la actualización, así que Moodle no conoce sus nuevas funciones de servicio web. Abra **Administración del sitio > Notificaciones** o ejecute `php admin/cli/upgrade.php`.

## «Servicios web: Deshabilitado» o «No hay protocolos habilitados»

Habilítelos desde el panel, como en el [inicio rápido](page:getting-started/quick-start), o en **Administración del sitio > Servidor > Servicios web > Información general**.

## El esquema se creó con advertencias

Una advertencia no es un error. Las habituales son una función que este Moodle no tiene (un plugin sin instalar), una capacidad que no conoce y una dirección de `additional_users` que no es de ninguna cuenta. El esquema funciona con lo que existe.

## «Ya existe un esquema con el ID ...» o «con el nombre ...»

El ID y el nombre de un esquema son únicos.

## La importación con «Renombrar» falla porque el nombre ya existe

**Renombrar** añade `.imported` al ID y deja el nombre como está en el archivo. Cambie `meta.name` en el archivo e impórtelo de nuevo.

## El esquema importado no tiene token

Importar no crea tokens. Abra cada esquema y [cree uno](page:guides/administrators/replace-a-token).

## La versión no es la que escribí

Cuando cambia la definición y la versión está vacía, ya se usó o es inferior a una que ha tenido el esquema, el plugin guarda la siguiente y lo dice. Consulte [de dónde sale un número de versión](page:guides/versions-and-comparison#de-dónde-sale-un-número-de-versión).

## El token no funciona

Un token nuevo anula el anterior. Compruebe también que los servicios web y el protocolo están habilitados, y que el esquema está habilitado: un esquema deshabilitado suspende a su usuario.

## Una función devuelve «access control exception»

El rol tiene las capacidades que declaran las funciones. Pulse el botón de capacidades de la función para verlas y añada la que falte en **Capacidades adicionales**. Para las funciones que asignan, anulan, adoptan o ven roles, el rol necesita además la [sección `role`](page:reference/yaml#role-opcional).

## Una persona que quité del esquema sigue pudiendo usar el servicio

Quitar una dirección de `additional_users` no retira la autorización. Quite a la persona en **Administración del sitio > Servidor > Servicios web > Servicios externos > Usuarios autorizados**.
