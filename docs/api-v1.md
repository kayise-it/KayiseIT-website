# Kayise IT API v1

Base URL: `https://www.kayiseit.com/api/v1`

All list endpoints return a Laravel pagination envelope: `{ "data": [...], "links": {...}, "meta": {...} }`.  
Detail endpoints return `{ "data": { ... } }`. Field names are `snake_case`. Dates are ISO-8601 where timestamps are returned; program recruitment dates are `Y-m-d`.

Public routes are rate-limited (`api-public`, 60 requests/minute per IP). CORS currently allows all origins for `api/*`; tighten `config/cors.php` when client origins are known.

## Status codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 401 | Missing/invalid Sanctum bearer token |
| 403 | Authenticated but lacking permission |
| 404 | Resource not found or not public |
| 429 | Rate limit exceeded |

## Public endpoints

### `GET /health`

```json
{ "status": "ok", "service": "kayiseit-api", "version": "v1" }
```

### `GET /services`

Paginated service catalog. Query: `per_page` (1–50, default 15).

### `GET /services/{slug}`

Single service by public slug (hyphen or underscore form). Includes `subservices` when present.

### `GET /blogs`

Paginated posts (newest first). Query: `per_page`.

### `GET /blogs/{id}`

Full post including `content`, `meta_title`, `meta_description`.

### `GET /programs`

Active internship/TVET/short programs only. Query:

- `per_page`
- `status` — `enquiry` | `running` | `recruiting` (optional)

Does **not** expose application form schemas, applicants, or private documents.

### `GET /programs/{id}`

Active program detail (requirements and accreditation on show).

### `GET /case-studies`

Published case studies, featured/order sort. Query: `per_page`.

### `GET /case-studies/{slug}`

Published detail including gallery, problem/solution/results, quote.

## Private endpoints

All require header: `Authorization: Bearer {sanctum_token}`.

### Create a token for KAYISE OS (recommended)

1. Sign in to the website admin as a user with **site-settings.manage** (admin).
2. Open **Dashboard → Settings → KAYISE OS API**.
3. Click **Create OS token**, copy the secret once.
4. Paste into KAYISE OS → Settings → Sanctum bearer token → Save API.

Tokens belong to the machine user `os-bot@kayiseit.com` (not your personal login). Revoke anytime from the same Settings page.

Manual alternative (tinker):

```php
app(\App\Services\KayiseOsApiClientService::class)
    ->createToken('manual')
    ->plainTextToken;
```

### `GET /user`

Safe profile subset only (`id`, `name`, `surname`, `email`, `phone`, `email_verified_at`). Never returns ID numbers, document paths, or passwords.

### `GET /staff` · `GET /staff/{id}`

Requires dashboard access (staff or admin). Safe organogram-style fields only — **no** ID numbers, personal email, DOB, address, or document paths. Query: `per_page`.

### `GET /clients` · `GET /clients/{id}`

Requires `clients.*` access (`canAccessClients` / `clients.read`). Query: `per_page`, `status=lead|client`.

> **Frozen compatibility layer.** Prefer **`/api/v1/customer-crm`** (staff) or **`/api/v1/integrations/customer-crm`** (M2M). Do not add pipeline/notes/tasks features on `/clients` — extend `customer_crm` instead. `/clients` remains a thin CRUD on the same table for KAYISE OS and older callers.

### `POST /clients` · `PUT /clients/{id}` · `DELETE /clients/{id}`

Requires `clients.create` / `clients.update` / `clients.delete`. Body fields (snake_case):

- `first_name` (required on create)
- `last_name`
- `email` (required on create)
- `phone`, `company`, `address`, `province`
- `status` — `lead` | `client` (default `client` on create)

### Customer CRM (source of truth)

Base: `/api/v1/customer-crm` · Sanctum + `clients.*` permissions.

| Method | Path |
|--------|------|
| GET | `/` · filters `status`, `pipeline_status`, `priority`, `q`, `per_page` |
| POST | `/` |
| GET | `/{id}` |
| PUT/PATCH | `/{id}` |
| DELETE | `/{id}` · soft delete |
| GET | `/metrics/summary` |
| PATCH | `/{id}/stage` |
| POST | `/{id}/convert` · optional `share_to_kit` |
| POST | `/{id}/share-to-kit` |
| POST | `/{id}/notes` · POST `/{id}/tasks` |

Partner M2M (Kit/Vine): `/api/v1/integrations/customer-crm/customers` with `CUSTOMER_CRM_M2M_TOKEN` or JWT (`typ=m2m`, `aud=customer-crm`).

See `customer_crm/docs/REST_API.md`.

### `POST /clients/{id}/share-to-kit`

Requires `clients.update`. Server-side only: Laravel calls Kit Accounting’s partner customer API with the M2M token (`KIT_ACCOUNTING_M2M_TOKEN`). The browser never sees that token.

Upserts the client under Kayise’s Kit company (matched by `external_ref` `kayise-client-{id}` or email). Stores `kit_customer_id` / `kit_shared_at` on success.

```json
{
  "data": {
    "ok": true,
    "created": true,
    "client_id": 42,
    "kit_customer_id": "66f0…",
    "kit_shared_at": "2026-09-05T13:00:00+00:00",
    "customer": { "id": "66f0…", "companyName": "Acme", "email": "a@acme.co.za" }
  }
}
```

Configure in `.env`:

```bash
KIT_ACCOUNTING_BASE_URL=http://127.0.0.1:3000
KIT_ACCOUNTING_M2M_TOKEN=<minted-m2m-jwt-with-company_id>
KIT_ACCOUNTING_COMPANY_ID=<same-mongo-company-id>
```

### `GET /announcements` · `GET /announcements/{id}`

Requires dashboard access. Query: `per_page`, `active=1` (currently active and unexpired only).

### `GET /invoices` · `GET /invoices/{id}`

Requires dashboard access. Detail includes line `items`. Query: `per_page`.

### `GET /quotations` · `GET /quotations/{id}`

Requires dashboard access. Detail includes line `items`. Query: `per_page`.

## Example

```bash
curl -sS https://www.kayiseit.com/api/v1/programs?status=running
curl -sS -H "Authorization: Bearer TOKEN" -H "Accept: application/json" \
  https://www.kayiseit.com/api/v1/staff
curl -sS -H "Authorization: Bearer TOKEN" -H "Accept: application/json" \
  https://www.kayiseit.com/api/v1/clients?status=lead
```
