---
title: Deshabilitar o eliminar un esquema
summary: Detenga un servicio durante un tiempo, o quítelo con todo lo que creó.
order: 50
---

![Las acciones de la página de un esquema](asset:es/disable-schema.png)

1. **Deshabilitar** suspende el usuario de servicio y el servicio externo. Las llamadas con el token fallan hasta que pulse **Habilitar**. No se elimina nada.
2. **Eliminar** quita el esquema y lo que creó.

Las comprobaciones de estado no revisan un esquema deshabilitado. Deshabilitar el servicio externo en la administración de Moodle también deshabilita el esquema, al momento o en la siguiente comprobación.

## Eliminar

![La ventana que pregunta antes de eliminar un esquema](asset:es/delete-schema.png)

1. Pulse **Continuar**.

Se eliminan el esquema, su historial, sus registros de comprobación, el token, el servicio externo, el rol y el usuario de servicio. No se puede deshacer: [exporte antes el esquema](page:guides/administrators/import-and-export) si puede necesitarlo. Si lo crea de nuevo, el token será otro.

Para hacer cualquiera de las dos cosas con varios esquemas, márquelos en el [panel](page:guides/dashboard).
