# Customer CRM

Standalone CRM package inside KayiseIT-website. **Source of truth** for leads and customers.

| Concern | Owner |
|---------|--------|
| Leads, pipeline, notes, tasks, activities | **customer_crm** |
| Individual customers + B2B companies + representatives | **customer_crm** ([docs/PARTY_MODEL.md](docs/PARTY_MODEL.md)) |
| Sales attribution + GP×cash commission payables | **customer_crm** ([docs/COMMISSION.md](docs/COMMISSION.md)) |
| Staff sale amounts + FY leaderboard | **Kit Accounting** (Sales CRM) |
| Website clients admin UI / Sanctum clients API | Delegates to **customer_crm** |
| Kit Accounting AR stubs / invoices / payments | Kit only (stubs on share/create; payments reported into CRM) |
| Kit Customers UI (Kayise company) | Reads/writes **customer_crm** via Kit→website M2M API |

## Install

```bash
composer update kayise/customer-crm
php artisan migrate
```

## Env

```bash
CUSTOMER_CRM_M2M_JWT_SECRET=   # HS256 secret for partner JWT
CUSTOMER_CRM_M2M_TOKEN=        # optional static bearer (dev)
CUSTOMER_CRM_ALLOWED_IPS=      # optional comma-separated allowlist
CUSTOMER_CRM_STRATEGIC_THRESHOLD=500000
CUSTOMER_CRM_QUARTERLY_GP_TARGET=0
```

## Party model (summary)

- **Individuals** (`clients`, `party_type=individual`) — standalone people; billable as `individual:{id}`
- **Companies** (`crm_companies`, `party_type=company`) — B2B; require ≥1 representative; billable as `company:{id}`
- **Representatives** (`crm_company_representatives`) — link person ↔ company (`is_primary`, `role`)

## REST APIs

### Staff (Sanctum) — `/api/v1/customer-crm`

| Method | Path |
|--------|------|
| GET/POST | `/` · individuals |
| GET/PUT/PATCH/DELETE | `/{id}` |
| GET/POST | `/companies` |
| GET/PUT/PATCH/DELETE | `/companies/{id}` |
| POST/PATCH/DELETE | `/companies/{id}/representatives[/{customerId}]` |
| GET | `/metrics/summary` |
| PATCH | `/{id}/stage` |
| POST | `/{id}/convert` |
| POST | `/{id}/share-to-kit` |
| POST | `/{id}/notes` · `/{id}/tasks` |

### Partners (M2M) — `/api/v1/integrations/customer-crm`

| Method | Path |
|--------|------|
| GET/POST | `/customers` · `party_type` / `customer_type`: `individual` \| `company` |
| GET/PUT/DELETE | `/customers/{id}` |
| GET/POST | `/companies` |
| GET/PUT/DELETE | `/companies/{id}` |
| POST/DELETE | `/companies/{id}/representatives[/{customerId}]` |
| GET | `/commission/plan` |
| POST | `/commission/payments` |

### Commission (staff) — `/api/v1/customer-crm/commission/*`

Kayise IT GP × cash commission. See [docs/COMMISSION.md](docs/COMMISSION.md).

Full contract: [docs/REST_API.md](docs/REST_API.md)
