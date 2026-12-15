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

---

## 4. Database Normalization (3NF) & Domain Class Diagram (DCD) Defense Notes

> **Diagram Reference:** [`docs/diagrams/domain_class_diagram_latest.drawio`](diagrams/domain_class_diagram_latest.drawio) (Page 1: Compact 3-Column Hub Layout; Page 2: Zero-Crossing Planar Layout).  
> **Database Engine:** PostgreSQL (`uitm_rental_db`), comprising **13 core domain tables** and **20 domain relationships** (excluding Laravel infrastructure tables such as `cache`, `jobs`, `sessions`, and `password_reset_tokens`).

### 4.1 1NF, 2NF, and 3NF Assessment Summary
- **First Normal Form (1NF):** Practically satisfied across all 13 tables. Selected multi-valued attributes (`Property.amenities`, `Property.allowed_tenancy_durations`, `User.notification_preferences`, and `Notification.data`) are stored as structured JSON columns—standard practice in modern PostgreSQL/Laravel applications to avoid excessive lookup-table joins for read-heavy filtering.
- **Second Normal Form (2NF):** **100% satisfied.** Every domain table uses a single-column surrogate primary key (`id`), making partial dependencies on composite primary keys impossible.
- **Third Normal Form (3NF):** **Practically satisfied** for FYP and production scope. Core entities are cleanly separated (`User`, `Property`, `PropertyRoom`, `RentalApplication`, `RoomTenant`, `MonthlyRentRecord`, `LifestyleProfile`, `Conversation`, `Message`, `Notification`, `LandlordReport`, `LandlordReportEvidence`, `LandlordAuditLog`), with specific, intentional denormalizations justified below.

### 4.2 Justified Denormalizations (Viva Q&A Talking Points)
| Table / Columns | Observation | Justification for Examiner / Lecturer |
| :--- | :--- | :--- |
| **`RentalApplication.deposit_amount` & `house_rules`** | Also stored on `Property`. | **Intentional Historical Snapshot:** Copied at application/contract-signing time so future edits to a listing's deposit or rules by the landlord never retroactively alter an already-agreed tenancy contract. |
| **`LifestyleProfile.gender`** | Also stored on `User`. | **Query Performance:** Stored directly on the matching profile to avoid extra joins during housemate compatibility scoring and gender-segregated filtering. |
| **`LandlordReport.landlord_id` & `property_id`** | `Property` already references `User` (`user_id`). | **Mandatory Direct Reference:** `property_id` is optional (`0..1`) because a student may report landlord misconduct unrelated to a specific property; `landlord_id` must therefore be stored directly. |
| **`User.mykad_name`, `mykad_number`, `suspension_reason`** | Dependent on verification/status fields. | **Pragmatic Scope Control:** Consolidated in `users` rather than splitting into separate `identity_verifications` or `user_suspensions` tables to keep the 13-table schema concise and maintainable. |

### 4.3 Key Conceptual Distinction: `PropertyRoom` vs `RoomTenant`
- **`PropertyRoom` (`property_rooms`):** Represents the **physical room** inside a property (`room_name`, `capacity`, `is_private`). It persists even as tenants move in and out.
- **`RoomTenant` (`room_tenants`):** Represents the **occupancy / tenancy contract record** linking a student (`User`) to a `PropertyRoom` for a specific duration (`term_months`, `start_date`, `end_date`, `status`), which in turn generates monthly billing entries in `MonthlyRentRecord`.

### 4.4 Primary Key Naming Convention (`id` vs `<entity>_id`)
- **Why every table uses `id` instead of `<entity>_id` (e.g., `property_id`, `user_id`):** The system is built on **Laravel** and **PostgreSQL**, where the framework's standard Active Record (Eloquent) convention designates `id` as the surrogate primary key for every table (`$table->id()`), while foreign keys adopt the `<entity>_id` naming pattern (e.g., `user_id`, `property_id`, `room_tenant_id`).
- **Academic vs. Implementation Alignment:** While introductory database coursework often prefixes primary keys (e.g., `Property.property_id`) in conceptual ERDs for visual clarity, using `id` in the Domain Class Diagram (`domain_class_diagram_latest.drawio`) ensures **100% fidelity to the actual PostgreSQL schema and Eloquent models**, avoids redundant naming (`Property.property_id`), and remains standard across modern web frameworks (Laravel, Django, Rails, Spring).
- **Viva Response:** *"The system is implemented using Laravel and PostgreSQL; therefore, every table follows Laravel's standard convention of using `id` as its surrogate primary key, while foreign keys use `<entity>_id` (such as `user_id` and `property_id`) to clearly distinguish primary keys from references."*

---

## 5. Base Rent Split Formula & Utility Bills Scope (TNB & SAMB Exclusion)

- **Rent Split Formula:** Each tenant's monthly rent share in `MonthlyRentRecord` is derived deterministically from the property's whole-unit base rent divided by its total bed capacity (`SUM(property_rooms.capacity)`):
  - **Shared Slot:** `Rate Per Share = Property.monthly_rent / Total Property Capacity` (e.g., `RM 950.00 / 6 slots = RM 158.33/month`).
  - **Private Room Buyout:** `Room Rent = Rate Per Share × Room.capacity`.
- **Why Utility Bills (Electricity / TNB & Water / SAMB) Are Excluded from `MonthlyRentRecord`:**
  1. **Real-World Off-Campus Practice:** In Malaysian student house rentals around UiTM Jasin, base house rent is fixed by the landlord, whereas monthly electricity (TNB) and water (SAMB) bills vary by actual consumption and are split equally among active housemates outside the fixed rent ledger.
  2. **Scope & Ledger Predictability:** Pre-generating fixed 6- or 12-month `MonthlyRentRecord` cycles at onboarding (`RentalApplicationController`) keeps the payment ledger deterministic and avoids adding variable meter-reading/utility-bill splitting workflows beyond the approved SRS/SDD use-case scope (`UC001`–`UC027`).
  3. **UI Transparency:** The student portal (`my-accommodation.blade.php`, `directory.blade.php`, and `housemates.blade.php`) explicitly labels all displayed rents as **base rent only (excluding water and electricity bills)**, while variable utility bill splitting is noted as a **Chapter 5 Future Work** enhancement.
- **Viva Response:** *"Monthly rent in the ledger represents fixed base rent divided equally by total property capacity, following real-world UiTM off-campus rental practice where variable TNB electricity and SAMB water bills are shared separately among housemates each month. This is explicitly disclosed in the UI and scoped as future work to keep the core tenancy ledger deterministic."*
