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

El plugin declara los tres a las herramientas de privacidad de Moodle. Las direcciones se exportan para la persona que las tiene, pero no se eliminan, porque habría que reescribir el esquema y su historial. Los registros de comprobación guardan el resultado de las comprobaciones.

## Qué sale del sitio

- El informe de estado, enviado a las direcciones de **Correos de notificación** y a los administradores del sitio.
- Los archivos que exporta, que contienen las direcciones de `additional_users`.
- Lo que un consumidor lea con su token, dentro de las funciones y capacidades de su esquema.

El plugin no llama a ningún servicio exterior.

## Eliminar datos

Al eliminar un esquema se quitan su historial, sus registros de comprobación, su token, su servicio, su rol y su cuenta. Desinstalar el plugin lo hace con todos los esquemas.
