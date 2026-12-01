# Known limitations

Honest scope for demos, graders, and future maintainers. **This project does not claim HIPAA compliance.**

---

## Compliance and privacy

- No formal HIPAA / security assessment, BAA, or “HIPAA-compliant” claim is implied by the code.
- Logs and mock SMS metadata use last-4 digits and context keys — not full phone numbers or message bodies. Operators must still avoid pasting PHI into templates or tickets.
- Fictional data only in tests and seeds.

---

## SMS: mock vs live

| Mode | Behavior |
|------|----------|
| **Mock (default)** | `SMS_ENABLED=false` and/or `SMS_MODE=mock`. No Twilio network send. `NotificationStatus=Sent` means the mock path succeeded. |
| **Live** | Requires credentials, env guard (`APP_ENV=production` or `SMS_LIVE_BREAK_GLASS`), and stakeholder approvals. `Sent` = Twilio accepted the API request — **not** carrier delivery. |

- Delivery status webhooks are acknowledged only; there is no Notification / delivery ledger table.
- Field-based dedupe can still double-send under rare concurrent races (accepted residual risk until post-mock hardening).
- Default cron uses the `follow_up` template; `two_day` / `one_day` templates are stored but not selected by the current cron.
- Inbound YES/NO confirmation replies are not fully productized as appointment state machines beyond consent STOP/START/HELP.

---

## Product / data model

- Schedule `Open`/`Closed` ≠ booked; occupancy comes from non-cancelled `Appointment` rows. Booked slots cannot be “blocked” in Availability until cancelled.
- Patients may not double-book a slot; admins may intentional double-book from the waitlist on unconfirmed visits.
- Phone numbers are not unique (families may share); SMS consent is phone-level across Patient rows.
- Message templates and some clinic display strings remain file-backed under `storage/` (not in MariaDB).

---

## Operations

- Document root must be `public/`. Mis-pointing at the repo root can expose `src/`, `storage/`, or `.env` (mitigated partly by `.htaccess` denies).
- Local demo Admin seed only when `APP_ENV=local` and `ADMIN_SEED_ENABLED=true`. Production must use `create_first_super_admin` / SQL instead.
- Agents must not start/stop XAMPP MariaDB; backups are an operator responsibility (`docs/DEPLOY.md`).

---

## Live SMS pilot

Blocked until consent copy, Twilio BAA / HIPAA-eligible project / A2P 10DLC, and body-content policy are approved. See the gate in [`TESTING.md`](TESTING.md). Until then keep mock/off.
