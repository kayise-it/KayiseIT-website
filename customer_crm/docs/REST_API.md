# Customer CRM REST API

Source of truth for leads + customers (individuals and B2B companies). Kit Accounting keeps AR stubs only.

Party model: [PARTY_MODEL.md](./PARTY_MODEL.md)

## Auth

| Surface | Auth |
|---------|------|
| `/api/v1/customer-crm/*` | Sanctum bearer + `clients.*` staff permissions |
| `/api/v1/integrations/customer-crm/*` | M2M Bearer (JWT `typ=m2m` `aud=customer-crm`, or `CUSTOMER_CRM_M2M_TOKEN`) |

Never put M2M tokens in browsers.

## Staff — individuals

Base: `/api/v1/customer-crm`

| Method | Path | Permission |
|--------|------|------------|
| GET | `/` | `canAccessClients` · filters: `status`, `pipeline_status`, `priority`, `q`, `owner_user_id`, `lead_source`, `unassigned`, `include_archived`, `per_page` |
| POST | `/` | `clients.create` |
| GET | `/{id}` | `clients.read` · includes notes, tasks, activities, companies |
| PUT/PATCH | `/{id}` | `clients.update` |
| DELETE | `/{id}` | `clients.delete` · soft delete |

Response always includes `party_type: "individual"` and `billing_party_id: "individual:{id}"`.

### Lifecycle

| Method | Path |
|--------|------|
| GET | `/metrics/summary` |
| GET | `/follow-ups/overdue` |
| GET | `/follow-ups/today` |
| PATCH | `/{id}/stage` · body `{ "pipeline_status": "contacted", "stage": "Contacted" }` |
| PATCH | `/{id}/assign` · body `{ "owner_user_id": 12 }` |
| POST | `/{id}/archive` |
| POST | `/{id}/restore` |
| POST | `/{id}/convert` · body `{ "share_to_kit": true }` |
| POST | `/{id}/share-to-kit` |
| POST | `/{id}/notes` · `{ "content": "..." }` |
| POST | `/{id}/tasks` · `{ "title", "due_at", "status?" }` |

### Create individual (example)

```json
{
  "first_name": "Ada",
  "last_name": "Lovelace",
  "email": "ada@acme.co.za",
  "phone": "0820000000",
  "company": "Acme (Pty) Ltd",
  "status": "lead",
  "pipeline_status": "new",
  "priority": "medium",
  "lead_source": "website"
}
```

If `company` / `company_name` is set, CRM also upserts a `crm_companies` row and links this person as a representative (`clients.company` stays as a denormalized label).

## Staff — companies

Base: `/api/v1/customer-crm/companies`

| Method | Path | Permission |
|--------|------|------------|
| GET | `/companies` | `canAccessClients` · filters: `status`, `q`, `owner_user_id`, `include_archived` |
| POST | `/companies` | `clients.create` · **requires** a representative |
| GET | `/companies/{id}` | `clients.read` |
| PUT/PATCH | `/companies/{id}` | `clients.update` |
| DELETE | `/companies/{id}` | `clients.delete` |
| POST | `/companies/{id}/archive` | `clients.update` |
| POST | `/companies/{id}/restore` | `clients.update` |
| POST | `/companies/{id}/representatives` | `clients.update` · `{ "customer_id", "role?", "title?", "is_primary?" }` |
| PATCH | `/companies/{id}/representatives/{customerId}` | `clients.update` |
| DELETE | `/companies/{id}/representatives/{customerId}` | `clients.update` · refuses if last rep |

Response includes `party_type: "company"`, `billing_party_id: "company:{id}"`, `primary_representative`, and `representatives`.

### Create company (example)

```json
{
  "name": "Acme (Pty) Ltd",
  "registration_number": "2020/123456/07",
  "vat_number": "4123456789",
  "representative_customer_id": 42
}
```

Or inline new person:

```json
{
  "name": "Acme (Pty) Ltd",
  "representative": {
    "first_name": "Ada",
    "last_name": "Lovelace",
    "email": "ada@acme.co.za",
    "phone": "0820000000",
    "role": "owner"
  }
}
```

### Commission (Kayise IT)

See [COMMISSION.md](./COMMISSION.md). Rates are % of **gross profit**, payable only on **cash collected**.

| Method | Path |
|--------|------|
| GET | `/commission/plan` |
| GET | `/commission/me` |
| GET/POST | `/commission/deals` |
| GET | `/commission/deals/{id}` |
| POST | `/commission/deals/{id}/payments` |
| POST | `/commission/deals/{id}/cancel` |
| GET | `/commission/events` |

## Partner M2M

Base: `/api/v1/integrations/customer-crm`

### Individuals

| Method | Path |
|--------|------|
| GET | `/customers` |
| POST | `/customers` · upsert by `kit_lead_id` then email; optional `party_type` / `customer_type` |
| GET | `/customers/{id}` |
| PUT | `/customers/{id}` |
| DELETE | `/customers/{id}` |

`POST /customers` with `party_type: "company"` (or `customer_type: "company"`) creates a company + primary representative (Kit create-customer shape) and returns a **Company** resource.

### Companies

| Method | Path |
|--------|------|
| GET | `/companies` |
| POST | `/companies` |
| GET | `/companies/{id}` |
| PUT | `/companies/{id}` |
| DELETE | `/companies/{id}` |
| POST | `/companies/{id}/representatives` |
| DELETE | `/companies/{id}/representatives/{customerId}` |

### Commission

| Method | Path |
|--------|------|
| GET | `/commission/plan` |
| POST | `/commission/payments` · `{ "kit_invoice_id", "payment_amount", "payment_reference?" }` |

## Billing party ids

Use these when issuing invoices/quotations (Kit should store them, not invent party type from a flat name):

| Party | `billing_party_id` |
|-------|--------------------|
| Individual | `individual:{id}` |
| Company | `company:{id}` |

## Legacy

`/api/v1/clients*` remains as a compatibility layer over the same `clients` table (individuals only).
