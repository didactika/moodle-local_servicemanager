---
title: La página del esquema
summary: Todo lo que es un esquema, lo que ha creado y su estado, en una página.
order: 20
---

Pulse el nombre de un esquema, o **Ver**, en el [panel](page:guides/dashboard).

![La página de un esquema, con sus partes numeradas](asset:es/schema-page.png)

1. **Información del esquema**: descripción, versión, responsable, fechas y si está habilitado.
2. Las acciones: editar, historial de versiones, exportar, deshabilitar o habilitar y eliminar. Sin `local/servicemanager:manage` solo se ofrecen el historial de versiones y **Exportar**.
3. **Funciones**: lo que puede llamar el servicio, con **Lectura** o **Escritura** y **Crítica** para las requeridas. Una función que este Moodle no tiene queda señalada.
4. **Recursos creados**: el usuario de servicio, el rol y el servicio externo, cada uno con un enlace a su página en Moodle.
5. La comprobación de estado: el último resultado y **Ver todas las comprobaciones de estado**.
6. **Acceso y requisitos**: el token, con la fecha en que caduca si la tiene, el acceso a archivos, los plugins requeridos y las capacidades adicionales.
7. **Rol**: dónde se puede asignar, qué se le impide o prohíbe y qué roles puede asignar, anular, adoptar y ver. Aparece cuando el esquema dice algo del rol.

En **Acceso a archivos**, una etiqueta gris significa que el servicio **no** puede hacer lo que nombra, y una verde que sí. Pase el puntero por encima para leerlo.

Una lista larga de etiquetas muestra las primeras y un botón `+N` que las abre todas.

Cuando la validación nocturna ha revisado el esquema, una sección **Validación** dice cuándo y enumera sus **Errores** y **Advertencias**, o **Sin errores ni advertencias**. Al guardar una definición que supera la validación, la sección desaparece.

## Las capacidades de una función

Pulse el botón con el número de capacidades de una función para ver las que debe tener quien la llame.

![La ventana con las capacidades de una función](asset:es/schema-capabilities.png)

Cierre la ventana con su aspa, su botón o **Esc**.
