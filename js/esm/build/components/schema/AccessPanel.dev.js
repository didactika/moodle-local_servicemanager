var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the consumer of a schema gets and what it needs: the token, the files it may move, the plugins it requires and the extra capabilities.
 *
 * @module     local_servicemanager/components/schema/AccessPanel
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import ChipList from "../common/ChipList";
import CopyButton from "../common/CopyButton";
import Icon from "../common/Icon";
import IconButton from "../common/IconButton";
import Panel from "../common/Panel";
const AccessPanel = /* @__PURE__ */ __name(({ props, freshToken, busy, onMakeToken, text }) => {
  const { requirements, extraCapabilities, schema, expiry, isHistory, canManage } = props;
  let tokenState = "none";
  if (schema.hasToken) {
    tokenState = expiry.expired ? "expired" : "active";
  }
  const tokenTone = { none: "secondary", expired: "danger", active: "success" }[tokenState];
  const file = /* @__PURE__ */ __name((on, icon, label, title) => /* @__PURE__ */ jsxDEV("span", { className: `badge rounded-pill text-bg-${on ? "success" : "secondary"}`, title, children: [
    /* @__PURE__ */ jsxDEV(Icon, { name: icon, gap: true }, void 0, false, {
      fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
      lineNumber: 36,
      columnNumber: 9
    }),
    label
  ] }, void 0, true, {
    fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
    lineNumber: 35,
    columnNumber: 79
  }), "file");
  return /* @__PURE__ */ jsxDEV(Panel, { title: text("guided_access"), icon: "shield-halved", region: "access", children: /* @__PURE__ */ jsxDEV("dl", { className: "row mx-0 mb-0", children: [
    !isHistory && /* @__PURE__ */ jsxDEV(Fragment, { children: [
      /* @__PURE__ */ jsxDEV("dt", { className: "col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom", children: text("tile_token") }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 42,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("dd", { className: "col-sm-8 px-0 py-2 mb-0 border-bottom", children: [
        /* @__PURE__ */ jsxDEV("span", { className: `badge rounded-pill text-bg-${tokenTone}`, children: text(`token_${tokenState}`) }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 44,
          columnNumber: 21
        }),
        canManage && /* @__PURE__ */ jsxDEV("span", { className: "ms-2", children: /* @__PURE__ */ jsxDEV(
          IconButton,
          {
            icon: schema.hasToken ? "rotate" : "key",
            label: text(schema.hasToken ? "action_regenerate_token" : "action_generate_token"),
            onClick: onMakeToken,
            disabled: busy
          },
          void 0,
          false,
          {
            fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
            lineNumber: 46,
            columnNumber: 25
          }
        ) }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 45,
          columnNumber: 35
        }),
        expiry.text && /* @__PURE__ */ jsxDEV(
          "div",
          {
            className: `small ${expiry.expired ? "text-danger" : "text-body-secondary"}`,
            "data-region": "token-expiry",
            children: expiry.text
          },
          void 0,
          false,
          {
            fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
            lineNumber: 53,
            columnNumber: 37
          }
        ),
        freshToken && /* @__PURE__ */ jsxDEV("div", { className: "alert alert-success mb-0 d-grid gap-2", "data-region": "fresh-token", children: [
          /* @__PURE__ */ jsxDEV("code", { className: "font-monospace text-break", children: freshToken }, void 0, false, {
            fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
            lineNumber: 60,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV(CopyButton, { value: freshToken, text, compact: true }, void 0, false, {
            fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
            lineNumber: 61,
            columnNumber: 25
          }),
          /* @__PURE__ */ jsxDEV("div", { className: "small text-body-secondary", children: text("token_shown_once") }, void 0, false, {
            fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
            lineNumber: 62,
            columnNumber: 25
          })
        ] }, void 0, true, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 59,
          columnNumber: 36
        })
      ] }, void 0, true, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 43,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("dt", { className: "col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom", children: text("req_file_access") }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 65,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("dd", { className: "col-sm-8 px-0 py-2 mb-0 border-bottom d-flex flex-wrap align-items-center gap-1", children: [
        file(requirements.downloadFiles, "download", text("req_download_files"), text(requirements.downloadFiles ? "req_download_files_enabled" : "req_download_files_disabled")),
        file(requirements.uploadFiles, "upload", text("req_upload_files"), text(requirements.uploadFiles ? "req_upload_files_enabled" : "req_upload_files_disabled"))
      ] }, void 0, true, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 66,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
      lineNumber: 41,
      columnNumber: 28
    }),
    requirements.plugins.length > 0 && /* @__PURE__ */ jsxDEV(Fragment, { children: [
      /* @__PURE__ */ jsxDEV("dt", { className: "col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom", children: text("req_plugins") }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 72,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("dd", { className: "col-sm-8 px-0 py-2 mb-0 border-bottom", children: requirements.plugins.map((plugin) => /* @__PURE__ */ jsxDEV("div", { children: [
        /* @__PURE__ */ jsxDEV("span", { className: plugin.installed ? "text-success" : "text-warning", children: /* @__PURE__ */ jsxDEV(Icon, { name: plugin.installed ? "circle-check" : "triangle-exclamation", gap: true }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 76,
          columnNumber: 29
        }) }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 75,
          columnNumber: 25
        }),
        /* @__PURE__ */ jsxDEV("span", { className: "font-monospace small", children: plugin.name }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 78,
          columnNumber: 25
        }),
        !plugin.installed && /* @__PURE__ */ jsxDEV("small", { className: "text-body-secondary ms-1", children: text("function_missing") }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 79,
          columnNumber: 47
        })
      ] }, plugin.name, true, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 74,
        columnNumber: 59
      })) }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 73,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
      lineNumber: 71,
      columnNumber: 49
    }),
    extraCapabilities.length > 0 && /* @__PURE__ */ jsxDEV(Fragment, { children: [
      /* @__PURE__ */ jsxDEV("dt", { className: "col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom", children: text("extra_capabilities") }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 84,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV("dd", { className: "col-sm-8 px-0 py-2 mb-0 border-bottom", children: /* @__PURE__ */ jsxDEV(
        ChipList,
        {
          title: text("extra_capabilities"),
          names: extraCapabilities,
          text,
          chip: (capability) => {
            const [plugin, name] = capability.split(":");
            return /* @__PURE__ */ jsxDEV("code", { className: "badge border rounded-pill text-bg-secondary font-monospace fw-normal", title: capability, children: [
              /* @__PURE__ */ jsxDEV("span", { className: "text-muted", children: plugin }, void 0, false, {
                fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
                lineNumber: 93,
                columnNumber: 33
              }),
              name !== void 0 && /* @__PURE__ */ jsxDEV("span", { children: [
                ":",
                name
              ] }, void 0, true, {
                fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
                lineNumber: 93,
                columnNumber: 100
              })
            ] }, capability, true, {
              fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
              lineNumber: 92,
              columnNumber: 36
            });
          }
        },
        void 0,
        false,
        {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
          lineNumber: 86,
          columnNumber: 21
        }
      ) }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
        lineNumber: 85,
        columnNumber: 17
      })
    ] }, void 0, true, {
      fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
      lineNumber: 83,
      columnNumber: 46
    })
  ] }, void 0, true, {
    fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
    lineNumber: 40,
    columnNumber: 9
  }) }, void 0, false, {
    fileName: "public/local/servicemanager/js/esm/src/components/schema/AccessPanel.tsx",
    lineNumber: 39,
    columnNumber: 12
  });
}, "AccessPanel");
var AccessPanel_default = AccessPanel;
export {
  AccessPanel_default as default
};
//# sourceMappingURL=AccessPanel.dev.js.map
