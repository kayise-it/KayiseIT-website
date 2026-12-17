# Kayise IT commission (customer_crm)

CRM owns **deal attribution** and **payable commission events**. Kit Accounting remains the source of invoice cash; it (or staff) reports payments here.

## Policy (default config)

Gross profit is client payments received, excluding VAT, minus direct delivery costs, refunds, discounts, chargebacks and project-specific expenses. Commission is paid only on gross profit collected, and only after the payment has cleared.

The bands are marginal. Each rate applies only to the gross profit inside that band, and the bands fill once per deal as cash arrives:

| Gross profit collected on the deal | Rate on that portion |
|---|---|
| First R20,000 | 15% |
| R20,001–R45,000 | 10% |
| R45,001–R250,000 | 12% |
| Above R250,000 | The rate written on the quotation |

The rate above R250,000 is one of:

| How the deal was won | `strategic_rate` |
|---|---|
| Employee originated, negotiated and closed it | `0.05` |
| Employee led it, with company support | `0.04` |
| Company or director brought it, or it is strategic | `0.03` |

A deal above R250,000 of gross profit is rejected until that rate is sent. Related invoices, phases and a renewal of the same contract are one deal, so the bands do not restart.

A split pays 60% of the commission to `closer_user_id` (the person who led) and 40% to `originator_user_id` (the person who assisted). A solo close pays the full commission to the closer.

Recurring deals pay the bands on the first 12 months. From month 13, send `recurring_month` above 12 and `baseline_monthly_gp` (the first year's average month). Only the increase above that baseline is commissioned, continuing in the same bands.

Worked totals once the gross profit is fully collected:

- R45,000 → R5,500
- R100,000 → R12,100
- R250,000 → R30,100
- R6,000,000 at 5% → R317,600; at 4% → R260,100; at 3% → R202,600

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
  "strategic_rate": 0.04,
  "kit_invoice_id": "6655aabbccddeeff00112233",
  "title": "Acme infra project"
}
```

GP = R300,000. The written rate is 4% because the closer led and the originator assisted. Full commission is R32,100 (R30,100 on the first R250,000, then 4% of R50,000). The closer receives 60% (R19,260) and the originator 40% (R12,840). After 50% cash the payable total is R18,100, split the same way.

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
CUSTOMER_CRM_QUARTERLY_GP_TARGET=0
```

## Tables

- `crm_commission_deals`
- `crm_commission_events`

## Not in scope (yet)

- Automatic Kit payment webhooks (call M2M `POST /commission/payments` from Kit when ready)
- Quarterly profit-pool allocation UI (config stub only)
- Staff FY leaderboard lives in **Kit Accounting** Sales CRM (not this package)
