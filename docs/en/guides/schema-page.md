---
title: The schema page
summary: Everything a schema is and has made, and its state, in one page.
order: 20
---

Press the name of a schema, or **View**, in the [dashboard](page:guides/dashboard).

![The page of a schema, with its parts numbered](asset:en/schema-page.png)

1. **Schema Information**: description, version, maintainer, dates and whether it is enabled.
2. The actions: edit, version history, export, disable or enable, and delete. Without `local/servicemanager:manage` only the version history and **Export** are offered.
3. **Functions**: what the service can call, with **Read** or **Write** and **Critical** for the required ones. A function that this Moodle does not have is marked.
4. **Provisioned Resources**: the service user, the role and the external service, each with a link to its page in Moodle.
5. The health check: the last result and **View all health checks**.
6. **Access and requirements**: the token, with the date it expires when it has one, the file access, the required plugins and the extra capabilities.
7. **Role**: where the role can be assigned, what it is kept from or forbidden and which roles it may assign, override, switch to and see. It appears when the schema says something about the role.

In **File Access**, a grey label means that the service **cannot** do what it names, and a green one that it can. Point at it to read it.

A long list of labels shows the first ones and a `+N` button that opens all of them.

When the nightly validation has checked the schema, a **Validation** section says when and lists its **Errors** and **Warnings**, or **No errors or warnings**. Saving a definition that passes validation clears it.

## The capabilities of a function

Press **N capabilities** next to a function to see the capabilities that whoever calls it must have.

![The window with the capabilities of a function](asset:en/schema-capabilities.png)

Close the window with its cross, its button or **Esc**.
