# Latest Use Case Catalog (Aligned with Current System)

**System:** Rental Accommodation and Housemate Matching System for UiTM Jasin  
**Date:** 2026-12-10  
**Status:** Agreed Baseline (40 Use Cases)  
**Source of Truth:** Current Laravel implementation (`routes/web.php`, `routes/auth.php`, `routes/console.php`, and `app/Http/Controllers/*`)

---

## 1. Modeling Conventions & Scoping Rationale

This catalog replaces the legacy 27-use-case list in `docs/SRS/SRS.md` to reflect all implemented features in the current codebase while adhering to strict UML Use Case modeling rules:

1. **Strict Actor Set:** Only three human actors (**Student**, **Landlord**, **Admin**) and one **System** actor (for automated email/notification triggers) are modeled. Public/Guest browsing is folded under **Student** discovery, and authentication boilerplate (`Sign In`, `Sign Out`, `Reset Password`, `Dashboard`) is excluded to keep the diagram focused on core domain behavior.
2. **Concise Naming (2-Word Target, 3-Word Max):** Use case names target **2 words** (`Verb + Noun`) wherever unambiguous (e.g., `Edit Profile`, `Submit e-KYC`, `View Report`, `Export Report`) and use **3 words** only when necessary for clarity (`Send Verification Code`, `Update Lifestyle Preferences`, `Update Landlord Status`).
3. **Separated CRUD (No "Manage" Umbrellas):** Create, Read/View, Update, Archive, and Delete operations are separated into distinct use cases (e.g., `Create Listing`, `View Listings`, `Update Listing`, `Archive Listing`, `Delete Listing`; `Add Room`, `Update Room`, `Delete Room`) rather than hiding multiple transactions behind a generic `Manage ...` label.
4. **Single-Screen / Single-Goal Flow Consolidation:** Actions that occur within the exact same screen, modal, or binary decision flow (such as *Approve/Reject* on a single review screen, *Excel/CSV* format options on `Export Report`, or *View/Send* inside `Send Message`) are consolidated into one cohesive use case so the catalog remains practical and non-redundant.
5. **Automated Email/Notification `<<include>>` Rule:** Every use case that triggers an automated email or system notification includes (`<<include>>`) **Send Verification Code** or **Send Notification** (handled by the **System** actor). Scheduled daily rent reminders (`rent:send-reminders`) are consolidated under **Send Notification** rather than modeled as a standalone human-less use case.

---

## 2. Complete Use Case Catalog (40 Use Cases)

| ID | Use Case Name | Primary Actor(s) | `<<include>>` | Codebase Mapping | Rationale & Scope Justification |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **UC001** | Register Account | Student, Landlord | `Send Verification Code` | `RegisteredUserController`, `GoogleAuthController`, `StudentOnboardingController` | Covers account creation via email/password or Google OAuth, including first-time profile/gender onboarding and landlord email OTP verification. |
| **UC002** | Send Verification Code | System | — | `RegisteredUserController::verifyOtp`, `resendOtp`, `EmailVerificationNotificationController` | Automated System use case included by `Register Account` to dispatch 6-digit OTPs or email verification links. |
| **UC003** | Send Notification | System | — | `app/Notifications/*`, `SendRentDueReminders` | Centralized System use case included by all workflows that trigger email/in-app notifications (including scheduled daily rent due reminders). |
| **UC004** | View Profile | Student, Landlord, Admin | — | `ProfileController::edit` | Separated from `Edit Profile` per strict CRUD separation; allows any authenticated user to inspect their account details. |
| **UC005** | Edit Profile | Student, Landlord, Admin | — | `ProfileController::update`, `updateAvatar`, `PasswordController::update`, `NotificationController::updatePreferences` | Consolidates updating personal info, profile avatar, password, and notification preferences within the profile settings flow. |
| **UC006** | View Notifications | Student, Landlord, Admin | — | `NotificationController::feed`, `markAsRead`, `markAllRead` | Allows users to view their in-app notification feed and mark individual or all notifications as read in the same interaction. |
| **UC007** | Submit e-KYC | Landlord | `Send Notification` | `IdentityVerificationController::show`, `verify`, `requestManualReview` | Captures landlord identity verification (automated MyKad + selfie biometric check, plus fallback manual review submission). Concise 2-word name. |
| **UC008** | Review e-KYC | Admin | `Send Notification` | `IdentityVerificationController::adminEvidence`, `adminApproveManual`, `adminRejectManual` | Single Admin moderation flow to inspect submitted IC/selfie evidence and approve or reject manual e-KYC requests. |
| **UC009** | Browse Listings | Student | — | `PropertyController::directory`, `viewVerificationDocument` | Allows students to search, filter, and inspect verified rental listings (including viewing property verification documents). |
| **UC010** | Create Listing | Landlord | `Send Notification` | `PropertyController::create`, `store` | Separated Create operation for submitting a new rental property listing for URHP verification. |
| **UC011** | View Listings | Landlord | — | `PropertyController::index` | Separated Read operation for landlords to view their own properties and room occupancy status. |
| **UC012** | Update Listing | Landlord | — | `PropertyController::edit`, `update`, `resubmit` | Separated Update operation; includes editing property details and resubmitting a rejected listing in the same form flow. |
| **UC013** | Archive Listing | Landlord | — | `PropertyController::archive`, `restore` | Soft-lifecycle toggle allowing landlords to archive an active listing or restore an archived one without permanent deletion. |
| **UC014** | Delete Listing | Landlord | — | `PropertyController::destroy` | Separated Delete operation for permanently removing a property listing. |
| **UC015** | Add Room | Landlord | — | `RoomManagementController::storeRoom`, `autoGenerateRooms` | Separated Create operation for adding individual rooms or auto-generating rooms for a property. |
| **UC016** | Update Room | Landlord | — | `RoomManagementController::updateRoom`, `updateRoomCapacities` | Separated Update operation for modifying room details or batch-updating room capacities. |
| **UC017** | Delete Room | Landlord | — | `RoomManagementController::destroyRoom` | Separated Delete operation for removing a room from a property. |
| **UC018** | Assign Tenant | Landlord | — | `RoomManagementController::assignTenant` | Explicitly models assigning a student/tenant into a room slot (separated from `Remove Tenant` instead of using "Manage"). |
| **UC019** | Remove Tenant | Landlord | — | `RoomManagementController::removeTenant` | Explicitly models removing/unassigning a tenant from a room slot. |
| **UC020** | Update Lifestyle Preferences | Student | — | `LifestyleProfileController::storeOrUpdate` | Allows students to set or update their lifestyle questionnaire and matching priority weights (3 words used for clarity). |
| **UC021** | View Housemates | Student | — | `LifestyleProfileController::index` | Displays ranked compatible housemate matches based on the student's lifestyle preferences. |
| **UC022** | Apply Rental | Student | `Send Notification` | `RentalApplicationController::store` | Allows a student to submit a rental application for a verified property/room. |
| **UC023** | Withdraw Application | Student | `Send Notification` | `RentalApplicationController::withdraw` | Allows a student to withdraw an active/pending rental application. |
| **UC024** | Review Application | Landlord | `Send Notification` | `PropertyController::applications`, `RentalApplicationController::approve`, `reject` | Single Landlord review flow to inspect incoming applications and approve or reject them. |
| **UC025** | Offer Contract | Landlord | `Send Notification` | `RentalApplicationController::offerContract`, `viewContract` | Landlord issues a tenancy agreement offer to an applicant after application review. |
| **UC026** | Sign Agreement | Student | `Send Notification` | `RentalApplicationController::signAgreement`, `viewContract` | Student reviews and digitally signs the offered tenancy contract. |
| **UC027** | Submit Deposit | Student | `Send Notification` | `RentalApplicationController::submitDeposit`, `viewDepositReceipt` | Student uploads security deposit payment proof after signing the agreement. |
| **UC028** | Verify Deposit | Landlord | `Send Notification` | `RentalApplicationController::verifyDeposit`, `rejectDeposit`, `viewDepositReceipt` | Single Landlord verification flow to approve or reject the student's security deposit proof and issue a receipt. |
| **UC029** | View Accommodation | Student | — | `StudentAccommodationController::index`, `RentLedgerController::viewReceipt` | Displays the student's active room, housemates, contract/deposit documents, and monthly rent schedule. |
| **UC030** | Submit Rent | Student | `Send Notification` | `RentLedgerController::submitSlip` | Student uploads monthly rent payment slip for landlord verification. |
| **UC031** | Verify Rent | Landlord | `Send Notification` | `RentLedgerController::markAsPaid`, `rejectSlip`, `manualMarkAsPaid`, `markAsUnpaid`, `viewReceipt` | Single Landlord ledger flow to verify/reject student rent slips, record manual offline payments, or revert payment status. |
| **UC032** | Send Message | Student, Landlord, Admin | `Send Notification` | `ChatController::index`, `startOrOpen`, `sendMessage` | Consolidates viewing the chat inbox, initiating a conversation, and sending messages into one cohesive messaging use case. |
| **UC033** | Report Landlord | Student | `Send Notification` | `LandlordReportController::create`, `store` | Allows students to submit a complaint/report against a landlord with supporting evidence ("Incident" omitted for 2-word brevity). |
| **UC034** | View Complaints | Student | — | `LandlordReportController::index`, `show`, `downloadEvidence` | Allows students to track their submitted landlord complaints and download attached evidence (distinct from Admin's `View Report`). |
| **UC035** | Review Complaint | Admin | — | `LandlordReportController::adminIndex`, `adminShow`, `updateStatus`, `downloadEvidence` | Single Admin moderation flow to inspect all submitted landlord complaints, review evidence, and update resolution status. |
| **UC036** | Verify Listing | Admin | `Send Notification` | `PropertyController::adminIndex`, `adminAllProperties`, `approve`, `reject` | Single Admin governance flow to inspect pending/all property listings and approve or reject them. |
| **UC037** | View Landlords | Admin | — | `PropertyController::adminLandlords` | Separated Read operation for Admin to view the directory and status of registered landlords. |
| **UC038** | Update Landlord Status | Admin | — | `PropertyController::adminSuspendLandlord`, `adminReinstateLandlord` | Consolidates suspending and reactivating a landlord account into a single state-transition use case without using the vague word "Manage" (3 words for clarity). |
| **UC039** | View Report | Admin | — | `PropertyController::adminGovernanceReport` | Displays the printable A4 URHP summary report for administrative oversight. |
| **UC040** | Export Report | Admin | — | `PropertyController::adminExportExcel`, `adminExportCsv` | Consolidates exporting the URHP report into Excel (`.xlsx`) or CSV (`.csv`) format options under one goal. |

---

## 3. `<<include>>` Relationship Summary (System Actor)

- **Send Verification Code (`UC002`)** is included by:
  - `UC001` Register Account
- **Send Notification (`UC003`)** is included by:
  - `UC007` Submit e-KYC
  - `UC008` Review e-KYC
  - `UC010` Create Listing
  - `UC022` Apply Rental
  - `UC023` Withdraw Application
  - `UC024` Review Application
  - `UC025` Offer Contract
  - `UC026` Sign Agreement
  - `UC027` Submit Deposit
  - `UC028` Verify Deposit
  - `UC030` Submit Rent
  - `UC031` Verify Rent
  - `UC032` Send Message
  - `UC033` Report Landlord
  - `UC036` Verify Listing

---

## 4. Excluded & Consolidated Items (Audit Trail)

### 4.1 Excluded Boilerplate & Technical Endpoints
- **Authentication Boilerplate:** `Sign In`, `Sign Out`, `Forgot/Reset Password`, `Confirm Password`, and `View Role-Based Dashboard` are excluded per standard domain-focused UML diagramming scope.
- **AJAX Polling & Dev/Test Helpers:** `liveCheck`, `chat/poll`, `chat/sidebar-feed`, and `landlord/verification/reset-test` are internal technical or testing endpoints rather than user-facing use cases.
- **Standalone Scheduled Job (`Send Rent Reminders`):** `rent:send-reminders` / `/cron/rent-reminders` is folded into **Send Notification (`UC003`)** so the **System** actor only represents automated notification/verification triggers rather than standalone human-less use cases.

### 4.2 Sub-Views Folded Into Parent Use Cases
The following `GET`/view routes are intentionally folded into their parent use case flows because they represent inline documents, receipts, or sub-screens rather than independent user goals:
- **View e-KYC Status / Evidence** $\rightarrow$ folded into `UC007` Submit e-KYC & `UC008` Review e-KYC
- **View Property Verification Document** $\rightarrow$ folded into `UC009` Browse Listings, `UC011` View Listings, & `UC036` Verify Listing
- **View Tenancy Contract** $\rightarrow$ folded into `UC025` Offer Contract, `UC026` Sign Agreement, & `UC029` View Accommodation
- **View Deposit Receipt** $\rightarrow$ folded into `UC027` Submit Deposit, `UC028` Verify Deposit, & `UC029` View Accommodation
- **View Monthly Rent Receipt** $\rightarrow$ folded into `UC029` View Accommodation, `UC030` Submit Rent, & `UC031` Verify Rent
- **View Chat Messages / Inbox** $\rightarrow$ folded into `UC032` Send Message
- **View Notification Preferences** $\rightarrow$ folded into `UC005` Edit Profile
- **View Pending / All Properties (Admin)** $\rightarrow$ folded into `UC036` Verify Listing
- **View Lifestyle Profile** $\rightarrow$ folded into `UC020` Update Lifestyle Preferences & `UC021` View Housemates
