---
id: VIS
status: draft
origin: code
sourceOfTruth: code
---

# Visión

## Problema

Un sitio Moodle da servicios web a los sistemas que lo rodean. A mano, cada uno supone un usuario, un rol, una lista de capacidades, un servicio externo, sus funciones y un token, y nada dice después si siguen coincidiendo con lo que se quería, quién los cambió ni si aún funcionan.

## Usuarios

- Los administradores del sitio, que describen el servicio de cada consumidor y responden de él.
- Los gestores, que consultan el estado de los servicios.
- Los desarrolladores, que mantienen los esquemas con scripts.

## Objetivos

- Un servicio queda listo a partir de una descripción, solo con los permisos que necesita.
- Un cambio de la descripción cambia el servicio, y cualquier versión anterior puede volver.
- Quien responde de un servicio sabe que se ha roto antes de que lo diga su consumidor.
- Un esquema pasa de un sitio a otro con un fichero.

Aún no se sabe cómo se mide el éxito: Q-001.

## Fuera del alcance

- Escribir funciones de servicio web: un esquema usa las de Moodle y las de los plugins instalados.
- Contar o limitar las llamadas de un consumidor.
- Los servicios externos que no creó un esquema.
- Llevar tokens entre sitios.
