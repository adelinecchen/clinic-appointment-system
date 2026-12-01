# Capstone testing (Stage D)

Fictional data only. Do not enable live SMS unless stakeholders explicitly approve a pilot.  
Local PHP binary example: `/Applications/XAMPP/xamppfiles/bin/php`

Also see [`DEPLOY.md`](DEPLOY.md), [`ROADMAP.md`](ROADMAP.md), and [`LIMITATIONS.md`](LIMITATIONS.md).

---

## 1. Scripted suite (CLI)

From the repository root, with MariaDB up and `.env` pointing at `clinic_db`:

```bash
PHP=/Applications/XAMPP/xamppfiles/bin/php
for t in storage/m3_booking_test.php \
         storage/m4_status_test.php \
         storage/m5_admin_availability_test.php \
         storage/m6_patient_workflow_test.php \
         storage/m7_admin_phase2_test.php \
         storage/m8_admin_auth_test.php \
         storage/m9_sms_test.php \
         storage/m10_sms_webhook_test.php \
         storage/m11_sms_ops_test.php \
         storage/m12_deploy_prep_test.php
do
  echo "===== $t ====="
  $PHP "$t" || exit 1
done
```

| Suite | Covers |
|-------|--------|
| M3 | Patient booking occupancy |
| M4 | Cancel / reschedule status |
| M5 | Admin availability open/close |
| M6 | Patient end-to-end workflow |
| M7 | Admin phase 2 (desk, waitlist, double-book, auth smoke) |
| M8 | Admin roles / CSRF / Staff CRUD |
| M9 | SMS mock workflows + field dedupe |
| M10 | Webhook signature hardening |
| M11 | Env guard, cron lock, storage deny, log redaction |
| M12 | Deploy prep helpers / production env example |

**Keep `SMS_ENABLED=false` / `SMS_MODE=mock` for this suite.** Tests use fictional `555…` phones and clean up their rows.

### Latest automated run (local)

Recorded while completing Stage D (XAMPP PHP, mock SMS):

- M3–M6, M8–M12: all passed  
- M7: updated expectations (booked slot close refused; auth no longer depends on demo seed), then passed  

Re-run the loop above on any new host before a demo.

---

## 2. Manual walkthrough (mock SMS)

Use only fictional names/phones. Prefer a browser against `public/` (XAMPP or `php -S localhost:8000 -t public`).

### Patient

1. **Book without SMS opt-in** — confirmation says no text was sent; visit appears under Check status.
2. **Book with SMS opt-in** — confirmation mentions a text / YES–NO (mock: no real carrier message).
3. **Check status** — look up by phone; cancel one visit; reschedule another.
4. **Occupied slot** — try booking a taken time; expect rejection.

### Admin

1. **Login** — email/`Admin` password (create first super_admin via `scripts/create_first_super_admin.php` if needed). Demo seed only if `APP_ENV=local` and `ADMIN_SEED_ENABLED=true`.
2. **Availability** — open a day; block an empty slot; confirm booked slots cannot be blocked.
3. **Appointments desk** — send reminder text on an opted-in unconfirmed visit; notice says provider accept ≠ delivery; badge **Reminder accepted**.
4. **Patients** — cancel / move; notices mention cancel/reschedule text attempts when opted in.
5. **Waitlist** — add someone; fill a cancelled slot; intentional double-book on an unconfirmed visit (admin only).
6. **Messages** — open templates; confirm `follow_up` is desk + cron; save is local `storage/messages.json`.
7. **Staff** (super_admin) — create a regular admin; confirm non-super cannot open Staff.

### Auth / CSRF

1. Bad password rejected.  
2. Logout clears access to desk POSTs.  
3. Forged/missing CSRF on a POST is rejected.

### SMS mock checks

1. After opted-in booking/reminder, `NotificationStatus` reflects attempt (`Sent` in mock).  
2. Opt out (or test STOP path via consent helpers / M9) blocks further sends.  
3. No full phone numbers or message bodies in `storage/sms_mock_log.json` (last4 + metadata only).

---

## 3. Live SMS pilot gate (do not skip)

Only after **explicit** clinic/legal approval:

1. Twilio BAA + HIPAA-eligible project + A2P 10DLC + production From number (as required for the clinic’s use).  
2. Approved consent copy and STOP/START policy.  
3. Approved SMS body content (minimize clinical detail).  
4. `SMS_WEBHOOK_URL` = exact public HTTPS webhook; Console matches.  
5. Production `.env`: `APP_ENV=production`, then enable live only when ready; keep break-glass off on shared hosts.  
6. Pilot with **staff/test phones only**, still no real PHI in logs.  
7. Flip back to mock if anything looks wrong.

Until then: leave `SMS_ENABLED=false`, `SMS_MODE=mock`.

---

## 4. Health check

```bash
$PHP -r 'require "src/db.php"; echo db_health(), PHP_EOL;'
curl -i http://localhost:8000/api/health.php
```

Expect `connected` / `"database":"connected"`.
