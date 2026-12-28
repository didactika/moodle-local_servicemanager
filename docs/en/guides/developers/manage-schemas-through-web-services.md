---
title: Manage schemas through web services
summary: Create and update schemas from a script or a pipeline.
order: 10
---

The plugin has its own external service, **Web Service - Web Service Manager** (`ws_servicemanager`), limited to authorised users.

## Prepare the account

1. Turn the web services and the REST protocol on.
2. Choose an account that has `local/servicemanager:manage`, the capability to use REST (`webservice/rest:use`) and nothing it does not need.
3. In **Site administration > Server > Web services > External services**, open the authorised users of the service and add it.
4. In **Site administration > Server > Web services > Manage tokens**, create a token for that account and that service.

## Create a schema

Keep the token out of the script, in a secret of your pipeline.

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken="$MOODLE_TOKEN" \
  -d wsfunction=local_servicemanager_create_schema \
  -d moodlewsrestformat=json \
  --data-urlencode yamlcontent@schema.yaml
```

The answer has the `id` of the schema. With `generatetoken=1` it has the token of the new service too: treat that answer as a secret and keep it out of the logs.

## Update it

`local_servicemanager_update_schema` takes the `id` and the whole YAML.

```bash
curl "https://your.moodle/webservice/rest/server.php" \
  -d wstoken="$MOODLE_TOKEN" \
  -d wsfunction=local_servicemanager_update_schema \
  -d moodlewsrestformat=json \
  -d id=12 \
  --data-urlencode yamlcontent@schema.yaml
```

To find the `id` of a schema, call `local_servicemanager_get_schemas`. Every function is listed in [web services](page:reference/webservices).
