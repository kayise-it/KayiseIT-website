# Customer CRM owns leads + customers

KayiseIT-website `customer_crm` is the **source of truth** for CRM (leads, pipeline, notes, tasks), **individual + company parties** ([PARTY_MODEL.md](./PARTY_MODEL.md)), and **sales attribution / commission payables** (Kayise IT GP × cash rules).

Kit Accounting keeps:

- **No Customer Mongo collection** for Kayise — invoices/quotations store Website CRM `customer_id` (prefer `billing_party_id` / `individual:{id}` | `company:{id}`) plus denormalized `customer_snapshot`
- Invoice **payments** (cash truth) — report into CRM via M2M `POST /commission/payments`
- Optional local leads UI for other tenants — **not** for Kayise website data

For the Kayise Kit company (`CUSTOMER_CRM_COMPANY_ID`), Kit’s Customers API (`GET /get-customers/:company_id`, create/update/delete) proxies to website M2M `/api/v1/integrations/customer-crm/customers`. Demo/local Mongo customers are not listed for that company. Company parties are also available at `/companies`.

## Sync

Website / CRM → Kit documents:

Sharing a customer for invoicing means Kit receives the CRM id (and optional embedded customer on invoice create). Kit does **not** upsert a parallel customer store.

Kit UI → CRM:

Kit backoffice → `CUSTOMER_CRM_BASE_URL` + `CUSTOMER_CRM_M2M_TOKEN` → website partner CRM APIs

Kit / Vine → CRM:

`POST /api/v1/integrations/customer-crm/customers` (M2M on the website)  
Use `party_type` / `customer_type`: `individual` | `company`.

## Import existing Kit leads

```bash
php artisan crm:import-kit-leads --base-url=http://127.0.0.1:3000 --token=<kitUserJwt> --company-id=<mongoId> --dry-run
php artisan crm:import-kit-leads --base-url=http://127.0.0.1:3000 --token=<kitUserJwt> --company-id=<mongoId>
```
