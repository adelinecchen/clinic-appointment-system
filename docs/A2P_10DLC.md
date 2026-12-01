# A2P 10DLC / Twilio registration notes

Working notes for US A2P 10DLC brand + campaign registration.  
**Do not invent answers.** Fields below are either locked from clinic answers, taken from this app’s real SMS behavior, or marked **open / blocked**.

This is **not** a HIPAA compliance claim. Live SMS stays off until clinic/legal and Twilio production setup are approved (`SMS_ENABLED=false` / `SMS_MODE=mock` by default).

---

## What the app already does (engineering)

| Area | Status | Where |
|------|--------|--------|
| Twilio send helper (curl, no Composer SDK) | Done | `src/sms.php` |
| Mock default; live gated | Done | `SMS_ENABLED`, `SMS_MODE`, env guard (`APP_ENV=production` or `SMS_LIVE_BREAK_GLASS`) |
| Consent on `Patient` (phone-level) | Done | `src/sms_consent.php`; ADR-010 |
| Appointment-field dedupe | Done | `src/sms_notifications.php`; ADR-011 |
| Workflows: booking / reminder / cancel / reschedule | Done | `src/sms_notifications.php` |
| Reminder cron (~`SMS_REMINDER_DAYS_AHEAD`, default **2**) | Done | `scripts/send_appointment_reminders.php` (ET + flock) |
| STOP / START / HELP webhook + signature rules | Done | `public/api/sms_webhook.php`; ADR-012 |
| Trial smoke script | Done | `scripts/sms_trial_send.php` |
| Stages A–D engineering | Done | See `docs/ROADMAP.md` |

**Semantics:** `NotificationStatus=Sent` means the provider accepted the request (or mock OK) — **not** carrier delivery.

---

## Interview locks (clinic answers)

| # | Topic | Locked answer |
|---|--------|----------------|
| 1 | What texts are for | Appointment **booked / reminder / cancel / reschedule only** (no marketing called out) |
| 2–3 | Use case | **Account notification** (not Mixed) |
| 4–5 | Brand / legal / patient-facing name | **Global Health and Education, Inc.** — both legal entity and patient-facing |
| 6 | Who receives texts | (1) Patients who **opt in online** and book a visit; (2) patients who book **in clinic with a volunteer** and fill out the **in-person consent form** |
| 7 | Who appears as sender | **Just the clinic** (not a software vendor on their behalf) |
| 8 | Message flow / frequency | From **this app** (clinic asked us to use the codebase): see below |
| 9 | Brand website | Marketing site today: `https://globalhealthandedu.com`. Booking app **not deployed yet** |
| 10–12 | Privacy + Terms URLs | **Not on marketing site** (no data collected there; no edit access). Plan: host on **this clinic booking site** after deploy |
| 13 | Paper form SMS specificity | **Open** — not answered yet |

### Message flow (from app)

Only when the phone is opted in and not STOP’d:

1. **Booking** — soon after an opted-in visit is booked  
2. **Reminder** — cron ~**2 days** before the visit (`SMS_REMINDER_DAYS_AHEAD`); staff may also send from the desk  
3. **Cancel** — when the visit is cancelled  
4. **Reschedule** — when the visit is moved  

No other message types in `sms_notification_types()`.

---

## Sample message bodies (from templates)

Clinic display name fills `{clinic}`. Footer on all:  
`Msg & data rates may apply. Reply STOP to opt out; HELP for more info.`

Defaults in `src/preview_data.php` → `preview_message_defaults()` (overridable via `storage/messages.json`):

| Type | Template key used on send | Body pattern |
|------|---------------------------|--------------|
| Booking | `booking` | `{clinic}: Hi {name}, your visit is booked for {date} at {time}. We may text reminders about this visit. …` |
| Reminder | `follow_up` | `{clinic}: Hi {name}, we still need you to confirm your visit on {date} at {time}. Reply YES or NO. …` |
| Cancel | `cancel` | `{clinic}: Hi {name}, your visit on {date} at {time} was cancelled. Book again anytime if you need a new time. …` |
| Reschedule | `reschedule` | `{clinic}: Hi {name}, your visit was moved to {date} at {time}. Reply YES to confirm the new time. …` |

Optional unused templates also exist (`two_day`, `one_day`) — **not** wired as the cron reminder path today.

---

## Opt-in / opt-out (as implemented)

### Online (WEB_FORM)

- Optional checkbox on the booking form (`public/index.php`).  
- Copy (`src/patient_copy.php`):  
  **“Text me about this visit (optional). Message and data rates may apply. Reply STOP to opt out; HELP for more info.”**  
- Source recorded: `booking_form`.  
- Phone alone is **not** consent.

### In clinic (PAPER_FORM)

- Clinic intent: volunteers book with patients who fill out an in-person consent form.  
- **Open for A2P:** whether that paper form **explicitly** discloses appointment SMS (rates / STOP). Earlier Doc 4 review suggested a general contact form may **not** be enough for SMS-specific PAPER_FORM proof. Do not claim PAPER_FORM until copy is confirmed.

### Keywords (webhook)

| Keyword | Reply (app) |
|---------|-------------|
| STOP (and common synonyms) | `You are opted out of clinic texts. Reply START to opt in again.` |
| START / UNSTOP | `You are opted in to clinic appointment texts. Reply STOP to opt out; HELP for more info.` |
| HELP / INFO | `{short clinic} help: call {clinic phone}. Reply STOP to opt out.` |

---

## Privacy Policy + Terms (registration blocker → in progress)

A2P expects **public** Privacy Policy and Terms URLs that describe the messaging program.

| Item | Status |
|------|--------|
| `https://globalhealthandedu.com` Privacy/Terms | Not available; no edit access |
| Pages on **this** booking app | Added as `public/privacy.php` and `public/terms.php` |
| Public HTTPS URLs for Twilio | **Blocked until deploy** — then use `{PUBLIC_BASE}/privacy.php` and `{PUBLIC_BASE}/terms.php` |

Clinic/legal should review page wording before campaign submit. Pages describe appointment SMS only; they do **not** claim HIPAA compliance.

---

## Still needed before submit

- [ ] Deploy booking site (or otherwise publish Privacy + Terms on HTTPS)  
- [ ] Paste real Privacy + Terms URLs into Twilio  
- [ ] Confirm paper consent SMS language (or drop PAPER_FORM from the campaign until fixed)  
- [ ] Finish remaining interview fields (campaign description paste, embedded-link / age affirmations, self-check) from locked facts only  
- [ ] Brand registration details already in Twilio Console (EIN, address, etc.) — clinic-owned; not stored here  
- [ ] BAA / HIPAA-eligible project / production From number — separate stakeholder gate (see `docs/TESTING.md`)  
- [ ] Keep live SMS off until approvals  

---

## Draft campaign description (from locks + app only)

> Global Health and Education, Inc. texts patients who opt in about their clinic appointments only: booking confirmation, visit reminders (about two days before), and cancel or reschedule notices when those events happen. Messages come from the clinic. Patients opt in via an optional checkbox on the online booking form, or in person when booking with clinic staff. Message frequency varies with appointment activity; message and data rates may apply. Reply STOP to opt out; HELP for help.

**Do not submit** until Privacy/Terms URLs are live and paper opt-in (if claimed) is verified.

---

## Related docs

- [`ROADMAP.md`](ROADMAP.md) — Stage A stakeholder / Twilio items  
- [`DEPLOY.md`](DEPLOY.md) — production env, webhook URL, cron  
- [`TESTING.md`](TESTING.md) — live SMS pilot gate  
- [`LIMITATIONS.md`](LIMITATIONS.md) — mock vs live; no HIPAA claim  
- [`DECISIONS.md`](DECISIONS.md) — ADR-010–013 SMS durability  
