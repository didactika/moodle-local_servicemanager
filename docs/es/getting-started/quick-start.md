---
title: Inicio rápido
summary: Habilite los servicios web y cree un servicio con su propio usuario, rol y token.
order: 20
---

Necesita ser administrador del sitio. Los menús del plugin están en **Administración del sitio > Servidor > Gestor de servicios web**.

## Habilitar los servicios web

Abra el **Panel de control**. La segunda línea del resumen dice si los servicios web del sitio responden. Si no lo hacen:

![La línea de servicios web del panel, con los servicios deshabilitados](asset:es/web-services-off.png)

1. Pulse **Habilitar los servicios web**.
2. Pulse **REST**, el protocolo que usa la mayoría de los consumidores.

Los dos ajustes son de todo el sitio, no solo de este plugin.

## Crear el esquema

Pulse **Nuevo esquema**. En el **Formulario guiado**:

![El formulario guiado con un esquema relleno](asset:es/create-basics.png)

1. Escriba el **ID del esquema**, un nombre corto que no cambia, con letras, números y puntos.
2. Escriba el **Nombre**.
3. En **Funciones requeridas**, escriba parte del nombre de una función y elija entre las sugerencias.
4. Deje marcado **Generar token automáticamente**.
5. Pulse **Crear esquema**.

La página del esquema se abre con el token en un recuadro verde. **Cópielo ahora: se muestra una sola vez.** Si lo pierde, [cree uno nuevo](page:guides/administrators/replace-a-token).

## Qué se ha creado

En la página del esquema, **Recursos creados** enumera el usuario de servicio, el rol y el servicio externo, con un enlace a cada uno.

![El usuario de servicio, el rol y el servicio externo de un esquema](asset:es/resources.png)

El rol tiene las capacidades que necesitan las funciones que eligió. Llame al servicio con el token, sustituyendo `YOUR_TOKEN` y usando una de las funciones del esquema:

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken=YOUR_TOKEN -d wsfunction=core_course_get_courses -d moodlewsrestformat=json
```
