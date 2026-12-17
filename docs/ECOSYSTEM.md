# KAYISE IT ecosystem (Website view)

Canonical doctrine: [KAYISE OS `docs/architecture/ECOSYSTEM.md`](../../KAYISE%20OS/docs/architecture/ECOSYSTEM.md) (sibling repo).

## This app owns

- Customers, CRM pipeline, notes, tasks, commission attribution payables (cash reported from Kit).

## This app does not own

- Invoice numbering, VAT, totals, payment state → **Kit Accounting** via M2M partner API.
- Staff sales attribution / FY leaderboard → **Kit Accounting** Sales CRM.
- Learners, programmes, Academy catalog → **LMIS** via REST (dashboard CRUD redirects to LMIS).

**DB follows ownership:** when a domain moves off this app, migrate rows into Kit/LMIS, then **drop** the Website SoT tables. Do not keep those tables as a permanent shadow. Opaque ids (`kit_invoice_refs`, `lmis_sync_outbox`) / redirect UI only.

Dropped / relocated:
- Learners / MICT → LMIS (Website tables dropped)
- Academy courses → LMIS (Website `academy_courses` dropped; Training & Skills reads partner API)
- Programmes → LMIS (`internship_programs` dropped; `people.lmis_programme_id` opaque id; reads via `LmisProgrammeCatalog`)
- Invoices → Kit (`invoices` replaced by `kit_invoice_refs`)
- Staff sales → Kit (`staff_sales` dropped; Kit `StaffSale` Mongo)

Career-mapping (`occupations` / `specializations` / `career_steps` / `modules`) remains Website SoT.

## Partner surfaces

| Direction | Path | Auth |
|-----------|------|------|
| Inbound CRM | `/api/v1/integrations/customer-crm/*` | M2M (`CUSTOMER_CRM_M2M_*`) |
| Outbound invoices | Kit `/api/v1/integrations/partner/*` | `KIT_ACCOUNTING_M2M_TOKEN` |
| Outbound learners | LMIS `GET/POST /api/v1/integrations/partner/learners` | `LMIS_M2M_TOKEN` (env; never browser). Accept→create contract: [LMIS_PARTNER_LEARNERS.md](LMIS_PARTNER_LEARNERS.md) |
| Outbound academy | LMIS `/api/v1/integrations/partner/academy-courses` | `LMIS_M2M_TOKEN` |
| Outbound programmes | LMIS `/api/v1/integrations/partner/programmes` | `LMIS_M2M_TOKEN` |
| Staff CRM | `/api/v1/customer-crm/*` | Sanctum |

Dashboard **Interns & Learners** (`/dashboard/interns-learners`) is staff-session gated; Laravel proxies list/get to LMIS M2M. Do not store learner SoT in `interns_learners`.

Dashboard **Programs** and **Academy** admin CRUD redirect to LMIS (`LMIS_WEB_URL`). Public Training & Skills prefers LMIS academy courses when the partner API is configured.

Prefer `/api/v1/integrations/customer-crm` and `/api/v1/customer-crm` over growing legacy `/api/v1/clients`.
