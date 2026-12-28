---
title: Edit a schema
summary: Change a schema with the same form, and how the version follows.
order: 20
---

Press **Edit** on a schema, in the dashboard or on its page. It opens the form that creates a schema, filled in, with the same two tabs.

![The form that edits a schema](asset:en/edit-form.png)

1. **Schema ID** is shown but cannot be changed. To use another ID, create a new schema.
2. Add or remove functions and change anything else, and press **Save changes**.

There is no token option: the token is [managed on the page of the schema](page:guides/administrators/replace-a-token).

## What saving does

The role, the service and its functions are brought in line with what you wrote, including what the role could assign, override, switch to and see. A removed additional user is the exception: [remove the authorisation in Moodle](page:guides/troubleshooting).

If you change the functions, the capabilities, the plugins, the file access or the role and leave the version as it is, the plugin saves the next one and says which. See [versions](page:guides/versions-and-comparison#where-a-version-number-comes-from).

A link to `edit.php?id=...` opens this form.
