---
title: Crear un esquema
summary: El formulario guiado con sugerencias mientras escribe, y el editor YAML.
order: 10
---

**Nuevo esquema**, en el panel, tiene dos pestañas: un **Formulario guiado**, que pide cada cosa por turno, y un **Editor YAML**, donde escribe o pega el archivo. Los dos acaban en el mismo YAML y pasan las mismas comprobaciones.

## El formulario guiado

![Las primeras secciones del formulario guiado](asset:es/create-basics.png)

1. **ID del esquema**: letras, números y puntos, 50 caracteres como máximo. No se puede cambiar después.
2. **Nombre**, único.
3. **Funciones requeridas**: el esquema no se crea si este Moodle no tiene una. Las **Funciones opcionales** solo avisan. Elija al menos una función.
4. **Generar token automáticamente** crea un token y lo muestra una sola vez.
5. **Crear esquema**.

**Versión** puede quedar vacía, y **Responsable** y **Descripción** son texto libre. **Acceso y requisitos** reúne las capacidades adicionales, los usuarios adicionales, los plugins requeridos y si el servicio puede descargar o subir archivos. Los campos con búsqueda muestran coincidencias mientras escribe; una capacidad o un plugin que no esté en la lista se puede escribir a mano.

## El rol

Abra **Rol** cuando el servicio tenga que asignar o ver roles, o cuando nunca deba tener alguna capacidad.

![La sección de rol del formulario guiado](asset:es/create-role.png)

1. **Asignable en**: dónde se puede asignar el rol además de en todo el sitio.
2. **Puede asignar**: los roles que el servicio puede dar a otras personas.
3. **Prohibido**: las capacidades que el rol nunca puede tener.

## El editor YAML

![El editor YAML](asset:es/create-yaml.png)

1. Escriba o pegue el esquema en **Contenido YAML**. La [referencia YAML](page:reference/yaml) describe cada campo.
2. Marque **Generar token automáticamente** si quiere un token.
3. Pulse **Crear esquema**. Los errores se muestran antes de crear nada.

En el formulario guiado, **Revisar como YAML** lleva a este editor lo que ha rellenado.

## Qué ocurre después

El plugin crea el usuario de servicio, el rol, el servicio externo y, si lo pidió, el token, y abre la [página del esquema](page:guides/schema-page).
