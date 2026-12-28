---
title: Gestionar esquemas mediante servicios web
summary: Cree y actualice esquemas desde un script o una canalización.
order: 10
---

El plugin tiene su propio servicio externo, **Web Service - Web Service Manager** (`ws_servicemanager`), limitado a usuarios autorizados.

## Preparar la cuenta

1. Habilite los servicios web y el protocolo REST.
2. Elija una cuenta que tenga `local/servicemanager:manage`, la capacidad de usar REST (`webservice/rest:use`) y nada que no necesite.
3. En **Administración del sitio > Servidor > Servicios web > Servicios externos**, abra los usuarios autorizados del servicio y añádala.
4. En **Administración del sitio > Servidor > Servicios web > Gestionar tokens**, cree un token para esa cuenta y ese servicio.

## Crear un esquema

Mantenga el token fuera del script, en un secreto de su canalización.

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken="$MOODLE_TOKEN" \
  -d wsfunction=local_servicemanager_create_schema \
  -d moodlewsrestformat=json \
  --data-urlencode yamlcontent@schema.yaml
```

La respuesta trae el `id` del esquema. Con `generatetoken=1` trae además el token del servicio nuevo: trate esa respuesta como un secreto y no la deje en los registros.

## Actualizarlo

`local_servicemanager_update_schema` recibe el `id` y el YAML completo.

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken="$MOODLE_TOKEN" \
  -d wsfunction=local_servicemanager_update_schema \
  -d moodlewsrestformat=json \
  -d id=12 \
  --data-urlencode yamlcontent@schema.yaml
```

Para encontrar el `id` de un esquema, llame a `local_servicemanager_get_schemas`. Todas las funciones están en [servicios web](page:reference/webservices).
