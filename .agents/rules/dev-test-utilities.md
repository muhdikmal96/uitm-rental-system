# Internal Development & Testing Utilities (AI-Only Reference)

> **STRICT EXCLUSION RULE:** None of the utilities listed in this file are official system features. Do **NOT** mention, describe, or diagram them in the FYP thesis, SRS (`docs/SRS/`), SDD (`docs/SDD/`), Draw.io diagrams, user manuals, or any stakeholder-facing documentation.

These utilities are intentionally retained in the codebase at the project owner's request for convenient local testing. Do **NOT** remove or alter them unless explicitly instructed by the project owner.

## 1. Student Test Accounts Quick-Fill (`/login`)
- **Location:** `resources/views/auth/login.blade.php` (subtle collapsible `Student Test Accounts` button below the login card).
- **Purpose:** Quick-fills seeded student test accounts (`Password123!`) during local testing.
- **Rule:** Keep intact unless the owner asks to remove it.

## 2. Hidden e-KYC Reset Shortcut (`Ctrl + Shift + Alt + R`)
- **Locations:**
  - `resources/views/profile/edit.blade.php` (within the landlord e-KYC section)
  - `resources/views/landlord/ekyc.blade.php`
- **Backend Route:** `POST /landlord/verification/reset-test` (`route('landlord.ekyc.reset_test')` -> `IdentityVerificationController@resetForTesting`)
- **Environment Guard:** Rendered **only** when `app()->environment('local')`.
- **Purpose:** Lets the project owner reset their landlord e-KYC verification record in the database via keyboard shortcut (`Ctrl + Shift + Alt + R` + confirmation prompt) without manually editing the database, while maintaining **zero visible UI footprint** for stakeholders.
- **Rule:** Keep completely invisible in the UI (never add a visible button, box, or link for it) and keep the hidden shortcut working in `local` environment.
