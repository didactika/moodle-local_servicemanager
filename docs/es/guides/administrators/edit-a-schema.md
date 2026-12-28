---
title: Editar un esquema
summary: Cambie un esquema con el mismo formulario, y cómo sigue la versión.
order: 20
---

Pulse **Editar** en un esquema, en el panel o en su página. Se abre el formulario con el que se crea un esquema, relleno, con las mismas dos pestañas.

![El formulario que edita un esquema](asset:es/edit-form.png)

1. **ID del esquema** se muestra pero no se puede cambiar. Para usar otro ID, cree un esquema nuevo.
2. Añada o quite funciones y cambie lo demás, y pulse **Guardar cambios**.

No hay opción de token: el token se [gestiona en la página del esquema](page:guides/administrators/replace-a-token).

## Qué hace al guardar

El rol, el servicio y sus funciones se ajustan a lo que escribió, incluido lo que el rol podía asignar, anular, adoptar y ver. La excepción es un usuario adicional que haya quitado: [retire la autorización en Moodle](page:guides/troubleshooting).

Si cambia las funciones, las capacidades, los plugins, el acceso a archivos o el rol y deja la versión como está, el plugin guarda la siguiente y dice cuál. Consulte las [versiones](page:guides/versions-and-comparison#de-dónde-sale-un-número-de-versión).

Un enlace a `edit.php?id=...` abre este formulario.
