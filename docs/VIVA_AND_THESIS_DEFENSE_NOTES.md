# Viva & Thesis Defense Notes — Architectural Decisions, Rationales & Future Work

> **Purpose:** Reference notes for Thesis Chapter 2 (Literature Review / Comparative Analysis), Chapter 5 (Limitations & Future Work), and FYP Viva Q&A Defense for the *Rental Accommodation and Housemate Matching System for UiTM Jasin*.

---

## 1. Why the System Omits Public Tenant Star Reviews (Governance over Crowdsourced Ratings)

### Industry Precedent (Long-Term Rental Portals)
Unlike short-term hospitality platforms (e.g., Airbnb, Agoda, Booking.com), leading long-term residential and student rental platforms in Malaysia and internationally intentionally **do not** implement public tenant star-rating or open comment sections on individual properties:
- **Malaysia:** PropertyGuru, iProperty, iBilik, SPEEDHOME, and Mudah.my.
- **International:** Zillow (US), Rightmove (UK), and Zoopla (UK).

### Three Core Design Rationales
1. **Low Sample Size & High-Variance Bias (Long-Term Tenancy Cycles):**
   - Short-term hospitality platforms accumulate dozens or hundreds of stays per year, allowing aggregate ratings to stabilize.
   - Student rental contracts typically span 3 to 12 months with only 1–4 tenants per unit annually. A single emotionally charged 1-star review (e.g., arising from a legitimate deposit deduction due to property damage) disproportionately distorts a listing's reputation for an entire academic year.
2. **Defamation Risk & Institutional Liability:**
   - Because rental listings are tied to real physical addresses and verified landlord identities, unverified "he-said / she-said" public accusations expose both the platform and the university administration (URHP UiTM) to legal and defamation disputes.
3. **Institutional Governance Model (URHP UiTM):**
   - Instead of relying on crowdsourced star ratings, the system enforces a stronger **two-layer institutional trust model** suited for university off-campus housing:
     - **Preventive Controls:** Biometric Landlord e-KYC (OpenCV YuNet + SFace) and mandatory Admin URHP verification of property ownership documents before any listing goes live.
     - **Corrective Controls:** Confidential **Landlord Incident Reporting (`UC027`)** with private supporting evidence attachments, formally investigated by URHP administrators who hold direct authority to **suspend non-compliant landlords**.

---

## 2. Recommended Chapter 5 — Limitations & Future Work Summary

| Area | Current Implementation (Scope) | Planned Future Enhancement |
| :--- | :--- | :--- |
| **Payment Processing** | Offline bank transfer with private receipt upload and landlord verification (*Internal Reference Ledger*). | Integration with Malaysian FPX / ToyyibPay / Stripe payment gateway with automated reconciliation and escrow. |
| **Biometric e-KYC Liveness** | Client-side active liveness challenge via Google MediaPipe FaceLandmarker (center → blink → turn left → turn right → recenter) + server-side passive sharpness check (Laplacian variance) + OpenCV YuNet/SFace facial comparison + manual URHP fallback. | Server-side video-frame liveness attestation and JPN MyKad API integration (requires government agency partnership). |
| **Real-Time Messaging** | Lightweight authenticated HTTP polling (`GET /chat/{id}/poll`) suitable for campus-scale concurrency. | Full-duplex WebSocket broadcasting via Laravel Reverb or Pusher for instant sub-second delivery at scale. |
| **Tenancy Lifecycle** | End-to-end onboarding (application → contract → deposit → active tenancy → monthly rent ledger). | Automated tenancy renewal workflow, move-out inspection checklist, and deposit refund ledger. |
| **Data Protection (PDPA 2010)** | Private authenticated file streaming (`no-store`, `nosniff`), HTTPS enforcement, RBAC, and manual KYC evidence auto-purge. | Formal institutional Data Protection Officer (DPO) audit integration and automated retention scheduling. |

---

## 3. Master Multi-Perspective Audit & Resolution Alignment Matrix

This matrix documents every weakness identified during the comprehensive multi-perspective audit (FYP Examiner, End-User, Software Engineer, and Production Operations) together with its final resolution status and architectural justification.

### 3.1 FYP Examiner / Academic Perspective
| # | Identified Gap / Weakness | Status | Resolution / Justification |
| :---: | :--- | :---: | :--- |
| 1 | SRS / SDD alignment with live system | **In Progress (Week 12)** | Codebase stabilized and verified (`117/117` tests passing); documentation alignment scheduled for Draft Thesis Chapter 1–5 submission. |
| 2 | Binary & asymmetric housemate matching | **Resolved** | Upgraded `LifestyleProfile::calculateMatchWith()` to ordinal partial-credit similarity (`1.0` / `0.5` / `0.0`) with symmetric mutual averaging (`A->B` and `B->A`), plus distinct amber `Partial` UI badges and clean slot availability pills in `housemates.blade.php`. |
| 3 | Biometric e-KYC liveness & Docker OCR | **Resolved** | Client-side active liveness (Google MediaPipe FaceLandmarker: center, blink, left, right, recenter) is active in `ekyc.blade.php`; added `rapidocr-onnxruntime` to `Dockerfile` with cross-platform site-packages and graceful `ImportError` fallback in `verify_face.py`. |
| 4 | Offline payment verification (no payment gateway) | **Future Work (Ch. 5)** | Designed as an Internal Reference Ledger where landlords verify bank receipts before approval; FPX/ToyyibPay integration requires SSM/merchant registration. |
| 5 | Absence of public tenant star reviews | **Intentional Design** | Follows Malaysian long-term rental industry precedent (PropertyGuru, iProperty, iBilik, SPEEDHOME) to avoid small-sample bias and defamation liability; governed instead by e-KYC, URHP verification, and Confidential Incident Reports (`UC027`). |

### 3.2 End-User Perspective (Student, Landlord, Admin URHP)
| # | Identified Gap / Weakness | Status | Resolution / Justification |
| :---: | :--- | :---: | :--- |
| 6 | In-app chat uses HTTP polling instead of WebSockets | **Future Work (Ch. 5)** | Lightweight authenticated polling (`GET /chat/{id}/poll`) is reliable for campus-scale concurrency without requiring dedicated WebSocket worker infrastructure on Render. |
| 7 | Google Maps `DIRECTIONS_ROUTE: REQUEST_DENIED` on Render | **External Config** | Added `sessionStorage` guard and Haversine straight-line fallback in Blade views; requires enabling Directions API and whitelisting `https://uitm-rental-system.onrender.com/*` in Google Cloud Console. |
| 8 | No student property bookmark / shortlist | **Deferred (Scope)** | Omitted to prevent unnecessary ERD/DCD table expansion (>10 tables) prior to thesis submission. |
| 9 | No automated tenancy renewal flow | **Future Work (Ch. 5)** | Deferred to avoid introducing an additional SRS Use Case; recorded under Chapter 5 Future Work. |
| 10 | No automated monthly rent due reminder | **Resolved** | Implemented `php artisan rent:send-reminders` (`SendRentDueReminders`), `RentDueReminderNotification` (in-app + email), daily 08:00 MYT schedule in `routes/console.php`, and secret-protected webhook `POST /cron/rent-reminders` with zero new database tables. |
| 11 | No Admin URHP formal reporting / export | **Resolved** | Implemented dedicated Official URHP Monthly Governance Report (`GET /urhp/reports`) with month selector, A4 printable PDF layout, and Excel export (`GovernanceExcelExporter`). |
| 12 | No dedicated Admin activity audit log table | **Deferred (Scope)** | Omitted to keep the 3NF ERD compact and aligned with SDD specifications. |

### 3.3 Software Engineering / Developer Perspective
| # | Identified Gap / Weakness | Status | Resolution / Justification |
| :---: | :--- | :---: | :--- |
| 13 | 8 pre-existing failing PHPUnit tests | **Resolved** | Fixed underlying validation/header mismatches; full suite now passes with **117 passed (591 assertions), 0 failures**. |
| 14 | Fat controllers & large Blade templates | **Deferred (Risk Control)** | Major structural refactoring avoided prior to thesis submission to prevent regressions in verified E2E flows. |
| 15 | Synchronous email dispatch (no background queue worker) | **Resolved** | Implemented `ShouldQueue` (`$tries = 3`, `$backoff = 10`) on non-blocking notifications (`RoomApplicationNotification`, `NewMessageReceivedNotification`, `RentDueReminderNotification`, `RentPaymentNotification`, `PropertyVerificationNotification`, `IdentityVerificationStatusNotification`, `HousemateRequestNotification`), kept OTP notifications synchronous, and added an in-container `database` queue worker loop in `docker/entrypoint.sh`. |
| 16 | Hardcoded Windows paths & tracked `.pyc` file | **Resolved** | Replaced with cross-platform Python `site` resolution in `verify_face.py`, added `__pycache__/` and `*.pyc` to `.gitignore`, and untracked `.pyc` from Git. |
| 17 | `main` branch behind `ui-teal-ocean` | **Pending Final Merge** | Merge `ui-teal-ocean` into `main` after final production verification on Render. |

### 3.4 Production Operations, Security & Compliance Perspective
| # | Identified Gap / Weakness | Status | Resolution / Justification |
| :---: | :--- | :---: | :--- |
| 18 | Security gaps (public receipts, DOM XSS, throttle, CSP) | **Resolved** | Implemented authenticated private streaming (`no-store`, `nosniff`), `escapeHtml()` DOM XSS mitigation, `throttle:6,1` on `POST /confirm-password`, and `Content-Security-Policy-Report-Only`, verified by `SecurityHardeningTest`. |
| 19 | Missing PDPA 2010 compliance notice | **Resolved** | Added a **Privacy & PDPA 2010 Notice** footer button and modal on `welcome.blade.php` covering Act 709 disclosures, security safeguards, and user rights. |
| 20 | Render free-tier cold start (30–60s) | **External Config** | Configure a free external keep-alive ping every 10–14 minutes via `cron-job.org` or UptimeRobot. |
| 21 | No automated production error monitoring (Sentry) | **Adding Now** | Integrating `sentry/sentry-laravel` (free tier) gated by `SENTRY_LARAVEL_DSN` for automated production exception alerts. |
| 22 | `[QA-TEST]` records remaining in Render DB | **Pending Pre-Demo Cleanup** | Clean up QA test listings and applications on Render before capturing final thesis screenshots and live viva demo. |
