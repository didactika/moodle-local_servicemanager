---
title: Disable or delete a schema
summary: Stop a service for a while, or remove it with everything it created.
order: 50
---

![The actions of the page of a schema](asset:en/disable-schema.png)

1. **Disable** suspends the service user and the external service. Calls with the token fail until you press **Enable**. Nothing is deleted.
2. **Delete** removes the schema and what it created.

A disabled schema is not checked by the health checks. Disabling the external service in the administration of Moodle disables the schema too, at once or at the next health check.

## Delete

![The window that asks before deleting a schema](asset:en/delete-schema.png)

1. Press **Continue**.

The schema, its history, its health logs, the token, the external service, the role and the service user are removed. It cannot be undone: [export the schema](page:guides/administrators/import-and-export) first if you may need it again. Creating it again makes a new token.

To do either with several schemas, tick them in the [dashboard](page:guides/dashboard).
