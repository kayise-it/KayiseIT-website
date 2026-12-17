# KAYISE IT MCP

How other Kayise projects call the KAYISE IT website through the Model Context Protocol.

Share this file with KAYISE OS, agents, and any app that needs the live catalog, staff report, or client report. The website is the source of the numbers. Callers repeat what the tool returns. They do not recompute compliance or commission.

## One URL for every tool

All tools use a single POST endpoint. The tool name is a field in the JSON body. It is not part of the path.

| Place | URL | Token |
|---|---|---|
| Live site | `https://www.kayiseit.com/mcp` | Minted on the live site |
| Same app on `kayiseit.com` | `https://kayiseit.com/mcp` | Same live token |
| Your machine | `http://127.0.0.1:<port>/mcp` | Minted on that machine’s database |

`https://www.kayiseit.com/mcp/catalog_case_studies` is not a route. `catalog_case_studies` is the tool name inside `tools/call`.

Local HTTP is accepted only when `APP_ENV` is `local` or `testing`, and the host is `localhost`, `127.0.0.1`, or `::1`. A live token does not work on a local database. A local token does not work on the live site. For a MAMP vhost or tunnel that is not loopback, set `MCP_EXTRA_HOSTS` in that copy’s `.env` (ignored in production).

The live host refuses plain HTTP. A missing or unknown token returns **401**. A disallowed host returns **403**. `GET /mcp` returns **405**. Send `POST`.

Each successful `initialize` tells you which copy answered:

- `environment` is `production` on the live site and `local` on your machine
- `app_url` is the host you actually called, including the scheme and port

## Connect a project

1. On the website, sign in as an admin and open **Dashboard → Settings → KAYISE OS API**.
2. Create an OS token and copy it once. New tokens are read-only: `catalog:read`, `staff:read`, `crm:read`. They belong to the machine user `os-bot@kayiseit.com`, not to a person.
3. In the other project, set the MCP server URL to `https://www.kayiseit.com/mcp` and send the token on every request:

```http
Authorization: Bearer TOKEN
Content-Type: application/json
Accept: application/json, text/event-stream
```

A typical client entry:

```json
{
  "mcpServers": {
    "kayise-it": {
      "url": "https://www.kayiseit.com/mcp",
      "headers": {
        "Authorization": "Bearer TOKEN"
      }
    }
  }
}
```

The server speaks MCP over Streamable HTTP, protocol `2025-03-26` (also accepts `2024-11-05`). There is no separate SSE stream. One POST returns one JSON-RPC response. Limit is 60 requests a minute per token.

Do not send the Kit or CRM partner M2M secret to this URL. This route accepts a website Sanctum token only.

## Call sequence

**1. Open the session**

```json
{
  "jsonrpc": "2.0",
  "id": 1,
  "method": "initialize",
  "params": {
    "protocolVersion": "2025-03-26",
    "capabilities": {},
    "clientInfo": { "name": "kayise-os", "version": "1.0.0" }
  }
}
```

The result includes `protocolVersion`, `serverInfo` (`name` is `kayise-it`), `environment`, `app_url`, and short `instructions`.

**2. List the tools this token may call**

```json
{ "jsonrpc": "2.0", "id": 2, "method": "tools/list" }
```

`tools/list` hides tools the token cannot run. The OS machine token sees the six read tools only.

**3. Call a tool**

```json
{
  "jsonrpc": "2.0",
  "id": 3,
  "method": "tools/call",
  "params": {
    "name": "catalog_case_studies",
    "arguments": {}
  }
}
```

The useful payload is JSON inside `result.content[0].text`, and the same object again as `result.structuredContent`. Read `definition` in that object before quoting a figure. `as_of` is when this copy calculated it.

`ping` returns an empty object. `resources/list` and `prompts/list` return empty lists. A message with no `id` is a notification and gets HTTP 202 with an empty body.

## Who may do what

| Caller | Token | Can do |
|---|---|---|
| KAYISE OS service | Machine user `os-bot@kayiseit.com` | Catalog, staff report, staff performance, client report |
| A signed-in staff member | That person’s Sanctum token | The reads their role allows, plus writes below |
| Dashboard admin | That person’s token | Staff create, staff update, staff email |
| Staff with client create or update | That person’s token | Client create, update, or archive |

The machine user cannot create, edit, archive, or email, even if an older token was issued with every ability. Writes run as the person, so the audit row stores their user id.

A staff member who is not a dashboard admin can read their own staff card and their own performance. The compliant list, all-staff performance, and other people’s compliance flags are for the machine token and dashboard admins.

## Read tools

Page arguments, where a tool has them: `page` (from 1) and `per_page` (1–50, default 15).

### `catalog_services`

Public service catalog. Pass `slug` for one service.

### `catalog_programs`

Active programmes from LMIS. `status` may be `enquiry`, `running`, or `recruiting`. The list is empty when the LMIS partner API is not configured. This database does not keep a second copy of programmes.

### `catalog_case_studies`

Published case studies. Pass `slug` for one study, including problem, solution, and results.

### `staff_report`

| `scope` | Meaning |
|---|---|
| `all` | Approved staff (`approved_at` is set). Default. |
| `one` | One person. `id` is the employee id. |
| `compliant` | Approved staff whose three document flags are all true. Machine token or dashboard admin. |

`include_pending: true` adds people still waiting for superadmin approval. Machine token or dashboard admin only.

**Document-compliant** means `id_verified`, `address_verified`, and `bank_verified` are all true. The staff dashboard “Verified” tile counts ID only. This report uses all three. A contract block, when present, has `status`, `contract_type`, `pay_basis`, dates, and `in_force` (accepted, approved by the company, and accepted by the employee).

The card never includes the ID number, date of birth, home address, personal email, salary, or document files.

### `staff_performance`

| `scope` | Meaning |
|---|---|
| `one` | One person. Pass `user_id` (the login id, not the employee id). The machine token must pass `user_id`. A staff token that omits it reports on itself. |
| `all` | Every approved staff member with a login. Machine token or dashboard admin. |

Joined through `employees.user_id`:

- leads and clients they own, sum of `expected_value`, overdue follow-ups
- tasks assigned to them: `open`, `overdue`, `done`
- deals where they are originator or closer: count, `revenue_ex_vat`, `gross_profit`, `amount_collected`
- `commission_payable` from commission events whose status is payable

Currency is `ZAR`. Amounts are ex VAT. `expected_value`, deal totals, and `commission_payable` are different figures. Do not add them together. Invoice payment state stays in Kit Accounting.

### `client_report`

People on the clients table. A company is a linked record, not the person.

Pass `id` for one person, including address, enquiry text, the latest notes, and open tasks.

Filters for the list: `status` (`lead` or `client`), `pipeline_status` (`new`, `contacted`, `qualified`, `won`, `lost`, `archived`), `owner_user_id`, `q` (name, surname, email, or company).

The summary counts records, leads, clients, overdue follow-ups, how many are shared to Kit, and `expected_value` by stage. `expected_value` is ZAR ex VAT. Archived and deleted people stay out of the list. Asking for an `id` still returns an archived person.

## Commission override for KAYISE OS

KAYISE IT owns commission. KAYISE OS must not keep a second rate calculator. Call `commission_export` and replace the OS commission screen with that payload.

The payload always includes:

| Field | Meaning |
|---|---|
| `override` | `true`. This response replaces `kayise-os.commission`. |
| `replaces` | `kayise-os.commission` |
| `source` | `kayise-it` |
| `plan` | The rate card: gross-profit bands, tail rates, 60/40 split, recurring rule |
| `summaries` | Payable, paid, and earned this month per person. Amounts are ZAR strings, ex VAT. |
| `deals` | Deal rows. Page with `page` and `per_page` (max 50) until `meta.deals.total` is loaded. |
| `events` | Payable, paid, or clawed-back commission lines for those deals. |

```bash
curl -sS -X POST https://www.kayiseit.com/mcp \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"commission_export","arguments":{}}}'
```

Pass `user_id` to export one person’s deals, events, and summary. The OS machine token can export everyone. A staff token exports only that person’s rows.

What OS should do with the payload:

1. Discard the local commission formula, bands, and stored commission totals.
2. Show `plan.rules` and `plan.gp_bands` as the policy text.
3. Show `summaries` on the commission home.
4. Show `deals` and `events` as the ledger. Match rows by `id`.
5. After a write below, replace the one deal in OS with the returned `deal`. Do not recompute the events.

`staff_performance.commission_payable` is only a headline. The commission screen uses `commission_export`.

Writes need a staff token with `clients.update`, then `confirmed: true`. The machine token cannot write.

| Tool | Required | Effect on OS |
|---|---|---|
| `commission_create_deal` | `customer_id`, `revenue_ex_vat`, `delivery_cost` | Insert the returned deal. Optional `attribution_mode` (`solo` or `split`), `closer_user_id`, `originator_user_id`, `strategic_rate` (0.03–0.05), `deal_type`. |
| `commission_apply_payment` | `id`, `payment_amount` | Replace that deal and its events. Optional `payment_reference` so a retry does not double-pay. |
| `commission_cancel_deal` | `id` | Mark the deal cancelled and drop the old payable amounts. |

## Write tools

The first call returns a preview and writes nothing. Call again with the same arguments plus `"confirmed": true` to write. Optional `idempotency_key` makes a confirmed write safe to retry for 24 hours. A replay comes back with `idempotent_replay: true`.

### Clients

Require a staff token with the matching client permission. The machine token receives `Forbidden`.

| Tool | Required | Permission |
|---|---|---|
| `client_create` | `first_name`, `email` | `clients.create` |
| `client_update` | `id` | `clients.update` |
| `client_archive` | `id` | `clients.update`. Optional `reason`. |

Also accepted on create and update: `last_name`, `phone`, `company`, `address`, `province`, `title`, `industry`, `lead_source`, `status` (`lead` or `client`), `pipeline_status`, `stage`, `priority` (`low`, `medium`, `high`), `expected_value`, `owner_user_id`, `next_follow_up_at`, `tags`.

Create matches an existing person by email and updates that row. Update will not move the email onto a different person.

### Staff

Require a dashboard admin’s own token.

| Tool | Required | What it does |
|---|---|---|
| `staff_create` | `first_name`, `last_name`, `phone`, `address`, `province` | Creates the person. Work email is generated from the first name (`firstname@kayiseit.co.za`). A superadmin’s addition is approved immediately. Anyone else’s addition stays off the list until the superadmin approves it. |
| `staff_update` | `id` | Changes the profile fields you send. |
| `staff_email` | `id`, `template` | Sends one message to the work email. `template` is `activation` or `onboarding`. |

Optional on create and update: `personal_email`, `job_title_id`, `manager_id`, `ID_number` (13 digits), `date_of_birth`, and the three verification flags `id_verifi_doc`, `proof_address_verifi_doc`, `bank_confi_verifi`.

The preview says those private fields were provided. It does not echo them. The saved card still omits the ID number, date of birth, home address, and personal email. `staff_email` does not mail the superadmin account.

## Examples

List case studies:

```bash
curl -sS -X POST https://www.kayiseit.com/mcp \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"catalog_case_studies","arguments":{}}}'
```

One case study:

```json
{ "name": "catalog_case_studies", "arguments": { "slug": "example-slug" } }
```

Compliant staff:

```json
{ "name": "staff_report", "arguments": { "scope": "compliant" } }
```

Preview a lead, then save it:

```json
{ "name": "client_create", "arguments": { "first_name": "Amahle", "last_name": "Dlamini", "email": "amahle@example.co.za", "status": "lead" } }
```

```json
{ "name": "client_create", "arguments": { "first_name": "Amahle", "last_name": "Dlamini", "email": "amahle@example.co.za", "status": "lead", "confirmed": true, "idempotency_key": "lead-amahle-2026-12-14" } }
```

## Errors

| What you see | Meaning |
|---|---|
| HTTP 401 `{"message":"Unauthorized"}` | No `Authorization: Bearer` header, or the token is unknown on this database |
| HTTP 403 `MCP is not served on this host.` | Wrong host, or HTTP used against the live site, or localhost while `APP_ENV` is `production` |
| HTTP 405 | `GET` or another verb. Use `POST` |
| HTTP 429 | More than 60 calls in a minute for this token |
| JSON-RPC `-32700` | Body is not JSON |
| JSON-RPC `-32600` | Not a JSON-RPC 2.0 request |
| JSON-RPC `-32601` | Unknown method |
| JSON-RPC `-32602` | Unknown tool, missing argument, or this token may not call it (`Forbidden`) |
| JSON-RPC `-32603` | The server failed while running the tool |

## What this MCP does not do

It does not replace `GET /api/v1/...`. Catalog and reports for an agent belong here. Ordinary HTTP integrations can keep using API v1.

It does not return ID numbers, dates of birth, home addresses, personal email, bank files, CVs, salaries, or claim links. It does not book invoices. Kit Accounting remains the ledger. It does not store learners or programmes. LMIS remains the catalogue for those, and `catalog_programs` only reads that catalogue.
