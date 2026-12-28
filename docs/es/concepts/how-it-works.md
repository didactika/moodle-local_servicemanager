---
title: Cómo un esquema se convierte en un servicio
summary: Qué es un esquema, qué crea el plugin a partir de él y cómo mantiene los dos al día.
order: 10
---

## Un esquema es una sala cerrada

Un esquema es un archivo YAML que dice lo que necesita un consumidor de su Moodle: las funciones que llama, las capacidades adicionales que requiere y, si lo desea, lo que puede hacer su rol. Para cada esquema el plugin crea, y mantiene al día:

| Qué | Para qué existe |
|---|---|
| Un **usuario de servicio** | La identidad con la que el consumidor llama a Moodle. |
| Un **rol** | Contiene las capacidades que necesitan las funciones, más las que usted añada. |
| Un **servicio externo** | La lista de funciones que el consumidor puede llamar. |
| Un **token** | Lo que el consumidor envía en cada llamada. Se muestra una sola vez, al crearlo. |

Cada esquema tiene su propio usuario, rol, servicio y token, así que un token filtrado o un consumidor que se comporta mal solo alcanza lo que su esquema declara.

## Lo que usted escribe y lo que deduce el plugin

Usted enumera las funciones. Nunca enumera las capacidades que necesita cada una: el plugin las lee de las declaraciones de las funciones de servicio web de Moodle y se las da al rol, junto con `webservice/rest:use` y `webservice/soap:use`. Las capacidades que las funciones no implican van en `extra_capabilities`, y la sección `role` dice dónde se puede asignar el rol y qué roles puede asignar, anular, adoptar y ver. [La referencia YAML](page:reference/yaml) describe cada campo.

## La vida de un esquema

| Paso | Qué hace el plugin |
|---|---|
| **Crear** | Crea el usuario, el rol, el servicio y, si lo pide, el token. Una función que falta bloquea la creación si es requerida, y solo avisa si es opcional. |
| **Editar** | Ajusta las funciones, las capacidades y el rol al nuevo YAML. Un cambio de la definición guarda una nueva [versión](page:guides/versions-and-comparison). |
| **Deshabilitar** | Suspende el usuario de servicio y el servicio. No se elimina nada. |
| **Habilitar** | Los devuelve. |
| **Revertir** | Vuelve el esquema a una versión anterior, después de guardar el estado que deja. |
| **Eliminar** | Quita el esquema y lo que creó: el usuario, el rol, el servicio y el token. |

Hay algo que no se retira al editar un esquema: una persona que usted incluyó en `additional_users` sigue autorizada en el servicio después de quitar su dirección. Quítela en **Administración del sitio > Servidor > Servicios web > Servicios externos > Usuarios autorizados**.

## Sigue vigilando

Una tarea programada comprueba cada esquema habilitado y lo deja como **Correcto**, **Advertencia** o **Crítico**. Consulte las [comprobaciones de estado](page:guides/health-checks).

## Los nombres de lo que se crea

El usuario, el rol y el servicio toman sus nombres del ID y del nombre del esquema, así que los dos deben ser únicos. Los patrones están en la [referencia YAML](page:reference/yaml#convenciones-de-nombres).
