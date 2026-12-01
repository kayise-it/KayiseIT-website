# Kit Accounting invoicing (website)

Kit Accounting owns invoice business logic. This Laravel app only:

1. Shows lightweight forms / checkout
2. Calls Kit **server-to-server** with an M2M token
3. Stores opaque refs in `kit_invoice_refs` (`kit_invoice_id`, `invoice_no`) for routing — **not** totals/VAT SoT

## Configure

In Kit backoffice `.env`:

```bash
HUB_M2M_JWT_SECRET=<long-random-string>
```

Mint a token pinned to the Kayise company:

```bash
cd backoffice
npm run m2m:mint -- --days 365 --sub website --company-id <mongoCompanyObjectId>
```

In Laravel `.env` (never commit; never put in `REACT_APP_*` / public JS):

```bash
KIT_ACCOUNTING_BASE_URL=http://127.0.0.1:3000
KIT_ACCOUNTING_M2M_TOKEN=<token from mint>
KIT_ACCOUNTING_COMPANY_ID=<same mongoCompanyObjectId>
```

Ensure the Kit company has a `user_id` (invoice owner), then:

```bash
php artisan migrate
```

## Security

- Browser never receives the M2M token.
- Partner routes: `/api/v1/integrations/partner/invoices*`
- Auth: M2M JWT + required `company_id` claim + optional `PARTNER_INVOICE_ALLOWED_IPS`

See Kit docs: `kit-accounting/backoffice/docs/PARTNER_INVOICING.md`.
