---
title: Importar y exportar
summary: Mueva esquemas entre sitios con archivos y ZIP.
order: 30
---

## Exportar

| Dónde | Qué obtiene |
|---|---|
| **Exportar**, en la página de un esquema o en el menú de su fila | Ese esquema, en un archivo YAML. |
| **Exportar todo**, arriba en el panel | Todos los esquemas, en un ZIP. |
| **Exportar**, en la barra de los esquemas elegidos | Esos esquemas, en un ZIP. |

Los archivos contienen el YAML guardado. No contienen tokens, pero sí las direcciones que figuran en `additional_users`.

## Importar

Pulse **Importar esquemas** en el panel.

![El formulario de importación](asset:es/import-form.png)

1. Elija un archivo `.yaml`, `.yml` o `.txt` con un esquema, o un `.zip` con varios.
2. Indique qué hacer cuando ya existe el ID de un esquema.
3. Pulse **Importar**.

| Opción | Qué ocurre |
|---|---|
| **Omitir (conservar el existente)** | El esquema del sitio se queda como está. |
| **Sobrescribir (reemplazar el existente)** | El esquema del sitio se actualiza con el archivo, según las [reglas de versiones](page:guides/versions-and-comparison#de-dónde-sale-un-número-de-versión). |
| **Renombrar (añadir el sufijo .imported)** | El archivo pasa a ser un esquema nuevo con `.imported` añadido a su ID. Si su `meta.name` ya está en uso, se añade `(imported)` al nombre, o `(imported 2)` y así sucesivamente. |

Después una página dice, esquema por esquema, qué se importó, se omitió o falló, y por qué. Un esquema que falla no detiene a los demás.

![El resultado de una importación](asset:es/import-result.png)

Importar no crea tokens. [Cree uno](page:guides/administrators/replace-a-token) en la página de cada esquema nuevo.
