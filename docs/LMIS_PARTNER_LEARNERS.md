# LMIS partner learners (create)

Kayise IT accepts internship applications locally. On **Accept**, it creates the learner in LMIS via partner M2M REST and stores `people.lmis_learner_id`. Learners remain SoT on LMIS.

## Endpoint

| Item | Value |
|------|--------|
| Method / path | `POST {LMIS_BASE_URL}/api/v1/integrations/partner/learners` |
| Auth | `Authorization: Bearer {LMIS_M2M_TOKEN}` |
| Content-Type | `application/json` |
| Idempotency | `external_id` already exists → `200` + existing learner |

Related reads (already used by Kayise):

- `GET /api/v1/integrations/partner/learners`
- `GET /api/v1/integrations/partner/learners/{id}`

## Request body

```json
{
  "external_id": "kayise-person-34",
  "source": "kayiseit",
  "first_name": "Luvuyo",
  "last_name": "Mpika",
  "email": "applicant@example.com",
  "phone": "+27…",
  "id_number": "…",
  "programme_id": "<lmis_programme_id>",
  "status": "ACTIVE"
}
```

| Field | Required | Notes |
|-------|----------|--------|
| `external_id` | yes | Stable Kayise key: `kayise-person-{people.id}` |
| `source` | yes | Always `kayiseit` from this app |
| `first_name` / `last_name` | yes | From `people.name` / `people.surname` |
| `email` | yes | |
| `phone` | no | `people.cellphone` |
| `id_number` | no | |
| `programme_id` | no | Opaque LMIS programme id (`people.lmis_programme_id`) |
| `status` | no | Kayise sends `ACTIVE` on accept |

## Success response

HTTP `200` or `201`:

```json
{
  "success": true,
  "learner": {
    "id": "…",
    "student_number": "…"
  }
}
```

Kayise persists `learner.id` on `people.lmis_learner_id` and `lmis_transferred_at`.

## Errors

Prefer JSON `{ "success": false, "code": "…", "message": "…" }` with appropriate HTTP status. Kayise retries via `lmis_sync_outbox` (`entity_type = learner`) on the `lmis:sync-outbox` schedule.

## Kayise implementation

- Client: `App\Services\Lmis\LmisClient::createLearner`
- Queue/flush: `App\Services\Lmis\LmisLearnerSyncService`
- Trigger: `PeopleController::accept`
