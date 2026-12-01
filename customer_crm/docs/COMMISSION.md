# Kayise IT commission (customer_crm)

CRM owns **deal attribution** and **payable commission events**. Kit Accounting remains the source of invoice cash; it (or staff) reports payments here.

## Policy (default config)

| Component | Rate |
|-----------|------|
| Solo new client (bring + close) | **5% of collected GP** |
| Split — originator | **2% of collected GP** |
| Split — closer | **3% of collected GP** |
| Existing-client upsell | **3% of collected GP** |
| Recurring (months 1–12) | **5% of that month’s collected GP** |
| Strategic | **2–4% of collected GP** (pre-approved `strategic_rate`) |

**Gross profit** = `revenue_ex_vat − delivery_cost` (never % of revenue).

**Cash rule:** commission becomes payable only when a payment is applied, pro-rata:

`payable = rate × GP × (payment_amount ÷ amount_invoiced)`

**Accelerator (closer, marginal):** monthly collected GP bands R0–100k → 5%, R100–250k → 7%, above → 10% (incremental, not cliff).

## Staff API

Base: `/api/v1/customer-crm` (Sanctum)

| Method | Path | Notes |
|--------|------|--------|
| GET | `/commission/plan` | Public rate card + rules |
| GET | `/commission/me` | Own payable / paid / month totals |
| GET | `/commission/deals` | List (non-admins: own deals only) |
| POST | `/commission/deals` | Create deal (`clients.update`) |
| GET | `/commission/deals/{id}` | Deal + events |
| POST | `/commission/deals/{id}/payments` | Apply cash → events |
| POST | `/commission/deals/{id}/cancel` | Cancel + claw back payables |
| GET | `/commission/events` | Own events; `?all=1` for managers |

### Create deal example

```json
{
  "customer_id": 42,
  "deal_type": "new_client",
  "attribution_mode": "split",
  "originator_user_id": 3,
  "closer_user_id": 7,
  "revenue_ex_vat": 1000000,
  "delivery_cost": 700000,
  "amount_invoiced": 1000000,
  "kit_invoice_id": "6655aabbccddeeff00112233",
  "title": "Acme infra project"
}
```

GP = R300,000. Full solo commission at 5% = R15,000. After 50% cash → R7,500 payable.

### Apply payment

```json
{
  "payment_amount": 500000,
  "payment_reference": "yoco_pi_abc"
}
```

Idempotent on `(deal_id, payment_reference, beneficiary, role)`.

## Partner M2M

Base: `/api/v1/integrations/customer-crm` (M2M JWT / static token)

| Method | Path |
|--------|------|
| GET | `/commission/plan` |
| POST | `/commission/payments` · `{ "kit_invoice_id", "payment_amount", "payment_reference?" }` |

## Env (optional)

```bash
CUSTOMER_CRM_STRATEGIC_THRESHOLD=500000
CUSTOMER_CRM_QUARTERLY_GP_TARGET=0
```

## Tables

- `crm_commission_deals`
- `crm_commission_events`

## Not in scope (yet)

- Automatic Kit payment webhooks (call M2M `POST /commission/payments` from Kit when ready)
- Quarterly profit-pool allocation UI (config stub only)
- Staff FY leaderboard lives in **Kit Accounting** Sales CRM (not this package)
