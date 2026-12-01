# Customer & Company party model

People and companies are first-class, connected entities — not one flat “customer” type.

## Entities

| Entity | Table | `party_type` | Billing party id |
|--------|-------|--------------|------------------|
| Individual customer | `clients` | `individual` | `individual:{id}` |
| Company (B2B) | `crm_companies` | `company` | `company:{id}` |
| Company representative | `crm_company_representatives` | — | — |

### Individual customer (person)

A person who is not a company. They can stand alone as a customer (invoices/quotations directly). Same person entity can also represent one or more companies.

### Company (B2B)

A business you sell to. Separate from a person. **Must have at least one representative** (an individual customer) for human contact.

### Company representative

Pivot: `company_id` → `customer_id`, with `role`, `title`, `is_primary`. One primary rep per company is enforced in application logic.

## Relationship rules

- An individual can exist with no company.
- A company must be linked to ≥1 individual as representative.
- The same individual can be a retail customer and/or rep/owner of multiple companies.
- `clients.company` remains a **denormalized label** of the primary linked company name (search/BC); source of truth for B2B is `crm_companies` + pivot.

## Invoices / quotations

Issue to either:

- an **individual** (`billing_party_id = individual:{id}`), or
- a **company** (`billing_party_id = company:{id}`), with primary (or chosen) representative as contact.

Kit Accounting should store CRM `billing_party_id` (or `party_type` + `id`) plus snapshot — not re-derive party type from a flat name string.

## API surfaces

See [REST_API.md](./REST_API.md) for `/companies` and representative routes.
