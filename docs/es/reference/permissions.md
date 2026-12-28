---
title: Permisos
summary: Las dos capacidades del plugin y lo que abre cada una.
order: 40
---

| Capacidad | Quién la tiene por defecto | Qué permite |
|---|---|---|
| `local/servicemanager:view` | Gestores | El panel, la página de un esquema, sus comprobaciones de estado, el historial de versiones, una versión anterior, la comparación de dos, exportar y la documentación dentro de Moodle. |
| `local/servicemanager:manage` | Solo los administradores del sitio | Crear, editar, importar, habilitar, deshabilitar y eliminar esquemas, revertir y crear tokens. |

Las dos se comprueban para todo el sitio. Todo lo que permite `local/servicemanager:view` lo permite también `local/servicemanager:manage`.

Dé `local/servicemanager:manage` a otro rol solo a propósito. Quien la tiene crea usuarios, roles con cualquier capacidad y tokens, y puede buscar las cuentas del sitio desde el formulario. Moodle la marca con los riesgos de configuración y de datos personales.

El menú **Administración del sitio > Servidor > Gestor de servicios web** ofrece **Panel de control** con cualquiera de las dos e **Importar esquemas** con `local/servicemanager:manage`. Su **Configuración** necesita la configuración del sitio (`moodle/site:config`), igual que habilitar o deshabilitar los servicios web o un protocolo desde el panel.
