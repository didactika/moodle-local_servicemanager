---
title: Permisos
summary: Las dos capacidades del plugin y lo que abre cada una.
order: 40
---

| Capacidad | Quién la tiene por defecto | Qué permite |
|---|---|---|
| `local/servicemanager:view` | Gestores | El panel, la página de un esquema, sus comprobaciones de estado, exportar y la documentación dentro de Moodle. También una versión anterior y la comparación de dos, por su dirección. |
| `local/servicemanager:manage` | Solo los administradores del sitio | Crear, editar, importar, habilitar, deshabilitar y eliminar esquemas, ver el historial de versiones, revertir y crear tokens. |

Las dos se comprueban para todo el sitio. El panel y la página de un esquema se abren con cualquiera de las dos.

Dé `local/servicemanager:manage` a otro rol solo a propósito. Quien la tiene crea usuarios, roles con cualquier capacidad y tokens, y puede buscar las cuentas del sitio desde el formulario. Moodle la marca con los riesgos de configuración y de datos personales.

El menú **Administración del sitio > Servidor > Gestor de servicios web** se muestra solo a quien puede cambiar la configuración del sitio (`moodle/site:config`). Habilitar o deshabilitar los servicios web o un protocolo desde el panel necesita también esa capacidad.
