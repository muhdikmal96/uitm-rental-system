# Code Analysis — uitm-rental-system

**Source:** Independent read-only review of the Laravel codebase (controllers, models, routes, migrations, views, tests).  
**Date:** 27 October 2026  
**Scope:** What is actually implemented vs SRS; architecture; security; matching algorithm; gaps.  
**Note:** No code was changed during this review.

---

## 1. What the system is

FYP CS266 (Muhammad Ikmal Bin Russli): **Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin**.

Laravel MVC portal that replaces informal Telegram/WhatsApp rental groups with a university-governed flow:

| Actor | Role in code |
|---|---|
| Student (NR) | Browse verified listings, apply for rooms, lifestyle matching, in-app chat |
| Landlord | Submit listings + utility-bill proof, manage rooms/tenants, review applications |
| Admin (`role === 'admin'`) | URHP/UPNR verification queue, all properties, landlord directory |

Out of scope (correctly): payments, e-contracts, physical inspection.

---

## 2. What is already strong

This is not empty CRUD. Core FYP domain is visible in code:

| Module | Where |
|---|---|
| Rental directory + filters + gender scoping | `PropertyController::directory`, `Property::scopeForStudentGender` |
| URHP/UPNR listing verification | `approve` / `reject` + chat notice + `PropertyVerificationNotification` |
| Rooms, tenants, rental applications | `RoomManagementController`, `RentalApplicationController`, `PropertyRoom` / `RoomTenant` |
| 8-dimension matching + weights 1–3 | `LifestyleProfileController` (normalized weighted scoring) |
| Chat + notifications + Google OAuth | `ChatController`, notification classes, `GoogleAuthController` |
| Role-based nav UI | `resources/views/layouts/navigation.blade.php` |

Main business flow exists: landlord submit → admin verify → student browse/apply → landlord approve → `RoomTenant` created.

Matching formula is FYP-appropriate: `w_i = p_i / sum(p)`, similarity 0/1, score 0–100.

---

## 3. SRS vs implementation gaps

> **Historical Context Note (27 October 2026 Audit):** The section below documents the initial baseline review when the draft SRS contained 19 use cases. In the current system, all 24 authoritative use cases (`UC001`–`UC024`) are fully specified in `docs/SRS.md`, property update (`UC007`) and delete (`UC008`) actions are fully implemented in `PropertyController`, rejected listing resubmission is mapped to `UC009`, and domain test suites (`PropertyLifecycleTest`, `Strict3NFRegressionTest`, `GenderLockingTest`, `HousemateMatchingTest`, `RentLedgerTest`) are fully active.

*(Archived October 2026 baseline notes retained for audit history):*
- Initial draft mapped update to UC006 and delete to UC007 (superseded by authoritative `UC007 Update Rental Listing` and `UC008 Delete Rental Listing`).
- Initial draft lacked full property edit/destroy actions (now fully implemented and verified).
- Landlord can only **resubmit verification document** on rejected listings (`PropertyController::resubmit`), not edit the listing fully (now expanded to full listing edit under UC007).

Other mismatches:

- `amenities` is on the Property model but `store()` does not persist amenities
- `properties.room_count` can diverge from actual `property_rooms` rows after manual room add
- Tests are still **default Breeze** (`AuthenticationTest`, `ProfileTest`, etc.). **No domain tests** for matching, gender lock, applications, or admin verification — the parts that should be the FYP contribution

---

## 4. Security (highest priority)

No role middleware. No Policies. Authorization is ad hoc in some controllers only.

### Routes with NO `auth` middleware (`routes/web.php`)

- `GET/POST /landlord/properties` — landlord dashboard + create listing
- All chat routes
- Housemates GET/POST
- `GET /upnr/all-properties` and `GET /upnr/landlords`

**Data leak:** `PropertyController::index` always loads `User::where('role', 'student')->get()` for the assign-tenant dropdown. If a guest hits `/landlord/properties`, that student registry is loaded (and may be exposed in the Blade view).

### IDOR — `RoomManagementController`

All actions sit behind generic `auth` only. **No** `property.user_id === Auth::id()` check:

- `autoGenerateRooms` — any logged-in user can generate rooms for any property
- `storeRoom` — same
- `assignTenant` — assign arbitrary `user_id` to any room
- `removeTenant` — delete any tenancy

Application approve/reject **does** check `landlord_id === Auth::id()`. Chat participant checks exist when the user is authenticated.

### Google OAuth overwrites `role` on every login

`GoogleAuthController::callback` `updateOrCreate` always sets `'role' => $role` from email rules:

- `@student.uitm.edu.my` → student
- admin email / existing admin → admin
- else → landlord

An existing landlord who later logs in with a student Google account becomes `student`. Existing role should be preserved for returning users.

### Other auth notes

- `RegisteredUserController` accepts client `role` (`student|landlord`) — no admin escalation, but landlord signup is open to any personal email
- `/admin/dashboard` only requires `auth`, not admin role (DashboardController then redirects by role)
- Any authenticated user can POST rental applications (no `role === 'student'` check)
- `User` fillable includes `role`

`AuthController` is mostly unused except `detectGenderFromName()`. Live OAuth is `GoogleAuthController`. Duplicate Google URLs: `auth/google` and `auth/google/redirect`.

---

## 5. Domain / algorithm bugs

### Gender value split

- `users.gender`: `Male` / `Female` (Title Case; Google + `detectGenderFromName`)
- `lifestyle_profiles.gender`: `male` / `female` (validation `in:male,female`)

Matching uses **strict equality** on profile gender. Directory gender scope uses `strtolower`. Students can be invisible to matchers or inconsistently filtered.

### PostgreSQL-only SQL in core filter

`Property::scopeForStudentGender` uses `~*` regex. Default `config/database.php` / phpunit is **SQLite**. Gender filtering can fail on local/test.

### Matching assigns a random house as fallback

In `LifestyleProfileController::index`:

```php
$prop = $c->user?->roomTenant?->room?->property
    ?? $c->property
    ?? $verifiedProperties->firstWhere('title', $c->target_unit)
    ?? $verifiedProperties->first(fn($p) => str_contains(strtolower($p->title), strtolower($c->target_unit)))
    ?? $verifiedProperties->first();  // WRONG: first listing in directory
```

If resolution fails, the candidate is shown against an unrelated property. This misrepresents matching in the UI.

### Transport similarity is OR, not equality

```php
$transportMatch = ($myProfile->transport_mode === 'own_transport' || $c->transport_mode === 'own_transport');
```

Anyone with a car matches everyone. Inconsistent with the other 7 binary criteria. May be intentional (carpool) but should be documented or changed to equality.

### Application approve vs assign

- Manual assign in `RoomManagementController` checks capacity / private-room conflicts
- `RentalApplicationController::approve` does **not** check room capacity
- Chat body is built in `store()` but **never sent** (dead code)
- Approve does not reject other pending apps for the same room; not idempotent

### Other data integrity

- `room_tenants.property_id` denormalized next to `property_room_id` with no DB check they match
- `rental_applications.landlord_id` denormalized vs `properties.user_id`
- No unique on `lifestyle_profiles.user_id` (app uses `updateOrCreate`)
- No unique on conversation pairs
- Vacancy SQL counts tenant **rows**, not `share_count` — private bookings may not reduce vacancy the same way
- One-student-one-house rule is application-only (`RoomTenant` unique is `(property_id, user_id)`, not global `user_id`)
- `Room` is a thin subclass of `PropertyRoom` (`$table = 'property_rooms'`) — fine, but mixed naming `room_id` vs `property_room_id`

---

## 6. Architecture / code quality

- Fat controllers (`PropertyController`, `LifestyleProfileController`). Matching should be a dedicated service class (easier to unit-test and to write up in the SDD).
- No custom middleware aliases in `bootstrap/app.php`
- Incomplete casts: `PropertyRoom.is_private`, `Message.is_read`, `RoomTenant.joined_at`
- UI (Blade + Alpine, UiTM branding) looks demo-ready; backend authorization is not at the same level
- Only `UserFactory`; other models lack factories

---

## 7. Rough FYP scoring (academic, not production)

| Aspect | Assessment |
|---|---|
| Scope & idea | Strong fit for CS266 |
| Feature completeness vs SRS | ~75% (listing update/delete missing) |
| Matching algorithm | Present, but fallback + transport + gender bugs |
| Security / authorization | Weak — risk for demo and viva |
| Data model | Coherent FKs; some denormalization |
| Tests | Almost none for domain logic |

---

## 8. Recommended fix order (before submission / viva)

1. Wrap landlord, chat, housemates, and admin GET routes in `auth`. Add role middleware or Policies (`admin`, `landlord`, `student`).
2. Ownership checks on every `RoomManagementController` action.
3. Stop overwriting `role` on Google login for existing users.
4. Unify gender to `male`/`female` everywhere; avoid `~*` if DB is not Postgres (or document Postgres as required).
5. Remove `$verifiedProperties->first()` fallback in matching.
6. Either implement listing update/delete **or** align the SRS so unimplemented UCs are not promised.
7. Add tests: matching score, gender lock, apply/approve, admin 403.

---

## 9. Key files

- `routes/web.php`, `routes/auth.php`, `bootstrap/app.php`
- `app/Http/Controllers/PropertyController.php`
- `app/Http/Controllers/LifestyleProfileController.php`
- `app/Http/Controllers/RoomManagementController.php`
- `app/Http/Controllers/RentalApplicationController.php`
- `app/Http/Controllers/ChatController.php`
- `app/Http/Controllers/Auth/GoogleAuthController.php`
- `app/Models/Property.php`, `User.php`, `LifestyleProfile.php`, `Room.php` (alias of `PropertyRoom`)
- `docs/SRS.md` (v3.0)
