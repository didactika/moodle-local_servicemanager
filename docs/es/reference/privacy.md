---
title: Privacidad
summary: Qué guarda el plugin sobre las personas y qué sale del sitio.
order: 50
---

## Qué se guarda

| Dato | De dónde sale |
|---|---|
| Quién hizo cada versión de un esquema, cuándo y por qué | El historial de versiones. |
| La cuenta de servicio de cada esquema | La cuenta que crea el plugin, que no es de ninguna persona. |
| Las direcciones de correo de `additional_users` | Escritas en el YAML del esquema y de sus versiones. |

El plugin declara los tres a las herramientas de privacidad de Moodle. Las direcciones se exportan para la persona que las tiene y se eliminan con sus datos: se quitan de `additional_users` en el esquema y en todas sus versiones, sin cambiar el resto del YAML, y la persona deja de estar entre los usuarios del servicio web del esquema. Una definición que no se puede leer no se reescribe, y un mensaje de desarrollador lo indica. Los resultados de la validación nocturna, que pueden nombrar una dirección, pierden los mensajes que la nombran. Los registros de comprobación guardan el resultado de las comprobaciones y ninguna dirección.

El registro de Moodle anota cuándo se crea, actualiza, activa, desactiva, restaura o elimina un esquema, y cuándo se crea o sustituye un token: quién lo hizo y el ID y la versión del esquema, nunca un token ni una dirección.

## Qué sale del sitio

- El informe de estado, enviado a las direcciones de **Correos de notificación** y a los administradores del sitio.
- Los archivos que exporta, que contienen las direcciones de `additional_users`.
- Lo que un consumidor lea con su token, dentro de las funciones y capacidades de su esquema.

El plugin no llama a ningún servicio exterior.

## Eliminar datos

Al eliminar un esquema se quitan su historial, sus registros de comprobación, su token, su servicio, su rol y su cuenta. Desinstalar el plugin lo hace con todos los esquemas.
