---
title: Versiones y comparación
summary: El historial, la comparación de dos versiones y la vuelta atrás.
order: 30
---

El plugin guarda una versión cada vez que cambia la definición de un esquema. **Historial de versiones**, desde el panel o la página del esquema, las enumera. Necesita `local/servicemanager:view` o `local/servicemanager:manage`; revertir necesita `local/servicemanager:manage`.

![El historial de un esquema, con sus partes numeradas](asset:es/history.png)

1. Buscar por versión.
2. **Fecha** limita el historial a un periodo.
3. Marque una versión para compararla.
4. Las acciones de una versión: ver su YAML, ver el esquema como era y **Revertir**.

## Comparar dos versiones

![Dos versiones marcadas y la barra que las compara](asset:es/history-choose.png)

1. Marque dos versiones.
2. Pulse **Comparar versiones** en la barra inferior.

![La comparación de dos versiones](asset:es/compare.png)

1. **Qué cambió** dice los cambios en términos del esquema: verde para lo añadido, rojo para lo quitado y amarillo para lo modificado. Pulse su título para plegarlo.
2. **Lado a lado** o **Unificada**, y **Solo los cambios**, que pliega las líneas que no cambiaron.
3. Las líneas de las dos versiones, con un fondo bajo lo que cambió.
4. Las flechas de la barra van de un cambio al siguiente.

## Revertir

Pulse **Revertir**, la flecha circular, en una versión anterior.

![La ventana que pregunta antes de revertir](asset:es/rollback.png)

1. Pulse **Revertir** para confirmar.

El rol, el servicio y las funciones se ajustan a esa versión. Si el estado que deja no es la versión más reciente del historial, se guarda antes con el motivo **Copia de seguridad antes de revertir**. Es la única forma de que un esquema vuelva a un número de versión inferior.

## De dónde sale un número de versión

| Qué hizo | La versión que se guarda |
|---|---|
| Creó un esquema y dejó la versión vacía | 1.0.0 |
| Cambió la definición y dejó la versión vacía | La más alta que ha tenido el esquema, con 1 sumado a su último número (1.0.3 pasa a 1.0.4). |
| Cambió la definición y escribió una versión ya usada, o una inferior | La misma. La página le dice cuál usó. |
| Escribió una versión más alta que todas | La que escribió. |
| Cambió solo el nombre, el responsable o la descripción | La versión se mantiene y no se añade ninguna fila al historial. |

El plugin conserva las últimas 10 versiones de cada esquema, salvo que lo cambie en los [ajustes](page:reference/settings).
