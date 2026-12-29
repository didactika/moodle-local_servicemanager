---
title: El panel
summary: El estado de los servicios web, la salud de los esquemas, la búsqueda, los filtros y las acciones de la lista.
order: 10
---

El panel enumera los esquemas y le dice si los servicios web del sitio responden. Se llega desde **Administración del sitio > Servidor > Gestor de servicios web > Panel de control**. Necesita `local/servicemanager:view` o `local/servicemanager:manage`; los botones que cambian algo solo aparecen con `local/servicemanager:manage`.

![El panel, con sus partes numeradas](asset:es/dashboard.png)

1. **Documentación**, **Exportar todo**, **Importar esquemas** y **Nuevo esquema**.
2. Cuántos esquemas hay, y cuántos están en Correcto, Advertencia o Crítico.
3. Los servicios web del sitio y sus protocolos.
4. La búsqueda y los filtros.
5. Los esquemas, con las acciones de cada uno.

## Los servicios web del sitio

La línea dice **Operativo**, **Deshabilitado** o **No hay protocolos habilitados**, con un botón por protocolo, marcado cuando está habilitado. Moodle 4.0 ofrece REST, SOAP y XMLRPC; desde Moodle 4.1 no hay XMLRPC. Quien puede cambiar la configuración del sitio puede, desde aquí:

- habilitar los servicios web, o desactivarlos tras una confirmación: dejan de responder todos los servicios web del sitio;
- habilitar o deshabilitar cada protocolo;
- pulsar **Gestionar** para abrir los ajustes de Moodle.

Cada cambio se guarda como lo guarda la administración de Moodle y aparece en el registro de cambios de configuración.

## Búsqueda y filtros

**Buscar por nombre...** reduce la lista mientras escribe, buscando en el nombre, el ID del esquema y la versión; **Esc** lo borra. **Estado** y **Última modificación** la reducen más:

![El menú Estado, con el número de esquemas de cada estado](asset:es/dashboard-filters.png)

1. Abra **Estado** y marque uno o varios. El número junto a cada uno cuenta los esquemas dentro de la búsqueda y la fecha.

**Validación** reduce la lista a los esquemas cuya última validación nocturna encontró errores (**Con errores**) o solo advertencias (**Con advertencias**); esos esquemas llevan además la etiqueta **Validación con errores** o **Validación con advertencias** junto a su estado.

**Última modificación** admite hoy, los últimos siete días, el mes actual, los últimos treinta días o dos fechas. Lo que pide queda en la dirección, así que un enlace compartido muestra la misma lista. El botón de recargar del final de la fila quita la búsqueda y todos los filtros. En una pantalla estrecha los menús se agrupan en **Filtros**.

## La lista

Cada fila tiene los botones **Ver**, **Editar** (un engranaje en Moodle 4.0, un lápiz desde 4.5), **Historial de versiones** y un menú con **Exportar**, **Deshabilitar** o **Habilitar** y **Eliminar**. Sin `local/servicemanager:manage`, una fila tiene **Ver**, **Historial de versiones** y **Exportar**. Bajo la lista, **Filas por página** y las flechas cambian de página.

## Varios esquemas a la vez

![Dos esquemas marcados y la barra de acciones](asset:es/dashboard-selection.png)

1. Marque los esquemas, o la casilla de la cabecera para todos.
2. Use la barra inferior: **Habilitar**, **Deshabilitar**, **Exportar** o **Eliminar**, que pide confirmación. El aspa quita la selección.
