"""
Script to update docs/SRS/SRS.md with hierarchical Parent + Child Use Case Description tables
following the approved CS266 DSMS (Iman) standard.
Total tables in Section 3.2: 22 standard + 4 parent + 13 child = 39 tables.
"""

import re

UC010_TEXT = """### 3.2.10 UC010: Maintain Room Inventory {#3210-uc010-maintain-room-inventory}

| Use Case ID: | UC010 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Maintain Room Inventory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manage room inventory within an owned rental property. This use case covers creating rooms, viewing room inventory, assigning tenants, and concluding tenancies, which are described in UC010.1, UC010.2, UC010.3, and UC010.4. | |
| **Preconditions:** | The actor is authenticated as Landlord and owns the selected property. | |
| **Postconditions:** | Room records are created, displayed, assigned, or concluded in the database; real-time property capacity and vacancy numbers are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - during listing setup and whenever room occupancy changes. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Rental rates and gender policies are defined at property level and inherited by rooms.<br>• Deleting an occupied room is strictly prevented; tenancies must be concluded first.<br>• Financial history and rent ledgers are permanently preserved when tenancies conclude. | |

---

#### 3.2.10.1 UC010.1: Create Room {#32101-uc0101-create-room}

| Use Case ID: | UC010.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to add a new room unit with room name and capacity to property room inventory. | |
| **Preconditions:** | 1. The Landlord is authenticated and logged in.<br>2. The target property exists and is owned by the authenticated Landlord. | |
| **Postconditions:** | The new room record is created in `property_rooms` with active status, and property total capacity and vacancy are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Low - during initial property listing setup or room re-configuration. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab of an owned property.<br>2. Landlord selects Add Custom Room.<br>3. Landlord enters Room Name and Capacity (minimum 1), then selects Save. | 1.1 System displays room inventory management view.<br>2.1 System displays room creation form modal.<br>3.1 System validates that room name is provided and capacity is an integer >= 1.<br>3.2 System saves room record in `property_rooms` associated with the property ID.<br>3.3 System recalculates total property capacity and vacancy.<br>3.4 System displays confirmation: 'Room created successfully.' |
| **Alternative Courses:** | A1: Auto-Generate Rooms: Landlord selects 'Auto-Generate Rooms' specifying number of rooms; system automatically generates numbered room slots (e.g. Room 1, Room 2) based on property room count. | |
| **Exceptions:** | 3.1 Room name is empty or capacity is less than 1. System displays validation message: 'Please provide a valid room name and positive capacity.'<br>3.2 Property total room count exceeds declared property capacity. System displays error message. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | In accordance with controller reality (`RoomManagementController::storeRoom`), input fields are room name and capacity. Room rent and gender rules inherit from property settings. | |

---

#### 3.2.10.2 UC010.2: View Rooms {#32102-uc0102-view-rooms}

| Use Case ID: | UC010.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rooms | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to view room inventory, active tenant rosters, and room vacancy counters for an owned property. | |
| **Preconditions:** | 1. The Landlord is authenticated and logged in.<br>2. The property exists and is owned by the Landlord. | |
| **Postconditions:** | Room inventory details, occupant names, active lease terms, and vacancy counters are displayed (View-only; no database records altered). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | High - regular property monitoring. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Room Inventory tab of an owned property.<br>2. Landlord inspects room cards and tenant allocations. | 1.1 System queries `property_rooms` and active `room_tenants` for the property.<br>1.2 System displays list of rooms showing Room Name, Capacity, Active Occupants count, and Available Vacancy.<br>2.1 System displays occupant details (name, matric number, tenancy period) for each occupied room slot. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 1.1 No rooms configured yet for property. System displays message: 'No rooms configured yet. Click Add Room or Auto-Generate Rooms to set up inventory.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Pure inspection scenario. Vacancy is dynamically derived from capacity minus active occupied shares. | |

---

#### 3.2.10.3 UC010.3: Assign Tenant {#32103-uc0103-assign-tenant}

| Use Case ID: | UC010.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Assign Tenant | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manually allocate a student tenant to an available room slot adhering to room capacity constraints. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected room has available vacancy (active occupants < capacity). | |
| **Postconditions:** | A new `room_tenants` record is created with active status; available room vacancy is decremented; property vacancy counter is refreshed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for manual student allocations or walk-in off-platform arrangements. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab.<br>2. Landlord clicks Assign Tenant on a target room with available vacancy.<br>3. Landlord enters student tenant details (Student Name, Student ID / Email) and confirms assignment. | 1.1 System displays configured rooms and vacancy counters.<br>2.1 System displays manual tenant assignment modal.<br>3.1 System verifies room has available capacity.<br>3.2 System creates active occupancy row in `room_tenants`.<br>3.3 System decrements available room vacancy by 1.<br>3.4 System displays confirmation: 'Tenant assigned to room successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Room has zero vacancy. System displays error: 'Cannot assign tenant: room is at full capacity.'<br>3.2 Required student details are missing. System prompts: 'Please provide valid student identification.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Manual tenant assignment represents direct offline allocation. It is explicitly distinguished from formal lease-activated tenancies created through formal application deposit verification (UC016). | |

---

#### 3.2.10.4 UC010.4: Conclude Tenancy {#32104-uc0104-conclude-tenancy}

| Use Case ID: | UC010.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Conclude Tenancy | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to conclude an active room occupancy upon lease completion or departure, freeing room vacancy while permanently preserving rent ledger records and financial audit trails. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected tenant has an active tenancy record (`status = 'active'`) in `room_tenants`. | |
| **Postconditions:** | Tenancy record in `room_tenants` transitions to `concluded` status and records `concluded_at` timestamp; all associated rent records and payment slips are preserved; room vacancy is incremented. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - at the end of semester or upon contract completion. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Room Inventory tab.<br>2. Landlord selects Conclude Tenancy for an active occupant.<br>3. Landlord confirms tenancy conclusion in the confirmation dialog. | 1.1 System displays room inventory and active occupant list.<br>2.1 System displays confirmation modal reminding landlord that financial history will be preserved.<br>3.1 System updates `room_tenants.status` to 'concluded' and records current timestamp in `concluded_at`.<br>3.2 System retains all corresponding `monthly_rent_records` and payment receipts intact for financial audit trail.<br>3.3 System increments room available vacancy by 1.<br>3.4 System displays confirmation: 'Tenancy concluded successfully. Room vacancy updated.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Tenancy record not found or already concluded. System displays warning: 'Tenancy record is no longer active.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Destructive cascade deletion is strictly prohibited. Preserves complete financial evidence in compliance with institutional audit guidelines. | |"""


UC012_TEXT = """### 3.2.12 UC012: Manage Landlord Accounts {#3212-uc012-manage-landlord-accounts}

| Use Case ID: | UC012 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Landlord Accounts | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to oversee and govern registered landlord accounts. This use case covers auditing the landlord directory, suspending non-compliant landlords, and reinstating suspended landlord accounts, which are described in UC012.1, UC012.2, and UC012.3. | |
| **Preconditions:** | The actor is authenticated as URHP Admin and logged into the administrative portal. | |
| **Postconditions:** | Landlord accounts are displayed, suspended, or reinstated; audit trails are recorded in `landlord_audit_logs`; property visibility is synchronized. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for institutional monitoring and enforcement of landlord compliance. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Account suspension requires a mandatory audit justification reason.<br>• Suspending a landlord immediately hides all their properties from public student search.<br>• Reinstating an account restores verified listings to public discoverability. | |

---

#### 3.2.12.1 UC012.1: Audit Landlord Directory {#32121-uc0121-audit-landlord-directory}

| Use Case ID: | UC012.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Audit Landlord Directory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to view, filter, and inspect the registered landlord directory, account statuses, and verification badges. | |
| **Preconditions:** | 1. URHP Admin is authenticated and logged in.<br>2. At least one landlord account exists in the system. | |
| **Postconditions:** | Registered landlord directory, contact details, verification statuses, and property portfolios are displayed (View-only; no database records altered). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent - regular administrative moderation and registry oversight. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Admin navigates to Landlord Directory section in Admin Portal.<br>2. Admin filters by account status (Active, Suspended, All) or verification status.<br>3. Admin selects a specific landlord to inspect details. | 1.1 System retrieves registered landlords from `users` where `role = 'landlord'`.<br>1.2 System displays landlord table with Name, Email, Phone, Status badge, and Owned Property count.<br>2.1 System displays matching filtered landlord records.<br>3.1 System displays detailed landlord profile modal with identity verification history and listed properties. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 No landlords match the filter criteria. System displays: 'No landlord records found matching criteria.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | View-only inspection scenario. Conforms to audit requirement that browsing directory does not mutate account status. | |

---

#### 3.2.12.2 UC012.2: Suspend Landlord {#32122-uc0122-suspend-landlord}

| Use Case ID: | UC012.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Suspend Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to suspend a non-compliant landlord account, providing a mandatory audit reason, revoking login privileges, and hiding owned listings. | |
| **Preconditions:** | 1. URHP Admin is authenticated.<br>2. Target landlord account has active status (`status = 'active'`). | |
| **Postconditions:** | Landlord `users.status` is updated to `suspended`; `suspension_reason` and `suspended_at` are persisted; audit log is created in `landlord_audit_logs`; landlord listings are hidden from public directory. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Low - disciplinary enforcement upon student complaints or safety violations. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Admin locates active landlord in Landlord Directory and selects Suspend.<br>2. Admin enters mandatory suspension justification reason in modal.<br>3. Admin selects Confirm Suspension. | 1.1 System displays account suspension confirmation modal.<br>2.1 System enables submission control upon text entry.<br>3.1 System validates suspension reason is non-empty.<br>3.2 System updates landlord `users.status` to 'suspended' and sets `suspension_reason` and `suspended_at`.<br>3.3 System logs audit entry in `landlord_audit_logs` capturing admin ID, landlord ID, action ('suspend'), and reason.<br>3.4 System withdraws landlord's properties from active student search directory.<br>3.5 System displays confirmation: 'Landlord account suspended successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Suspension reason is blank. System displays validation message: 'Suspension reason is required.'<br>3.2 Landlord is already suspended. System displays notice: 'Landlord account is already suspended.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Ensures immediate platform safety by preventing non-compliant landlords from taking new tenancies while preserving existing lease records. | |

---

#### 3.2.12.3 UC012.3: Reinstate Landlord {#32123-uc0123-reinstate-landlord}

| Use Case ID: | UC012.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Reinstate Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to reinstate a previously suspended landlord account following resolution of compliance issues. | |
| **Preconditions:** | 1. URHP Admin is authenticated.<br>2. Target landlord account currently has suspended status (`status = 'suspended'`). | |
| **Postconditions:** | Landlord `users.status` is restored to `active`; `suspension_reason` and `suspended_at` are cleared; audit entry is recorded in `landlord_audit_logs`; eligible verified property listings are restored to public search. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - upon verified dispute resolution or compliance rectification. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Admin locates suspended landlord in Landlord Directory and selects Reinstate.<br>2. Admin reviews reinstatement terms and selects Confirm Reinstatement. | 1.1 System displays reinstatement confirmation modal.<br>2.1 System updates landlord `users.status` to 'active', and clears `suspension_reason` and `suspended_at`.<br>2.2 System logs audit record in `landlord_audit_logs` with action 'reinstate'.<br>2.3 System restores discoverability of landlord's verified listings in the student directory.<br>2.4 System displays confirmation: 'Landlord account reinstated successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 Landlord is not suspended. System displays notice: 'Landlord account is already active.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Audit trail in `landlord_audit_logs` is immutable; historic suspension events remain preserved for institutional records. | |"""


UC019_TEXT = """### 3.2.19 UC019: Manage Rent Ledger {#3219-uc019-manage-rent-ledger}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Rent Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manage monthly rent collection and financial ledger reconciliation across active tenancies. This use case covers viewing the rent ledger, verifying student rent receipts, recording external payments, and reverting payment verification statuses, which are described in UC019.1, UC019.2, UC019.3, and UC019.4. | |
| **Preconditions:** | The actor is authenticated as Landlord and possesses active tenancies across owned properties. | |
| **Postconditions:** | Rent ledger cycles in `monthly_rent_records` are displayed, verified as paid, rejected, recorded from external payments, or reverted; tenant payment balances are refreshed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - regular monthly rent reconciliation and audit. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Billing cycles (6 or 12 periods) are pre-generated upon initial tenancy deposit verification.<br>• Continuous rent is mandatory throughout the tenancy term including semester breaks.<br>• Reverting a payment status corrects accounting discrepancies without altering external bank accounts. | |

---

#### 3.2.19.1 UC019.1: View Rent Ledger {#32191-uc0191-view-rent-ledger}

| Use Case ID: | UC019.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rent Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to view pre-scheduled monthly billing cycles, due dates, payment status badges, and outstanding balances for an active tenancy. | |
| **Preconditions:** | 1. Landlord is authenticated and logged in.<br>2. Selected room tenancy has active lease records with pre-generated billing cycles. | |
| **Postconditions:** | Monthly billing cycles, status badges (`Paid`, `Pending Verification`, `Pending`, `Overdue`), and uploaded slip links are displayed (View-only; no database records altered). | |
| **Priority:** | High | |
| **Frequency of Use:** | High - regular payment tracking. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger section of an owned property.<br>2. Landlord selects an active student tenancy.<br>3. Landlord inspects the 6- or 12-month billing schedule. | 1.1 System queries active tenancies for landlord's properties.<br>2.1 System retrieves all pre-generated `monthly_rent_records` for the tenancy.<br>3.1 System displays monthly schedule showing Billing Month, Due Date, Amount Due, Status Badge, and Receipt link if submitted. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 Tenancy has no pre-generated cycles. System displays warning: 'Billing cycles not initialized for this tenancy.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Pure viewing scenario. Schedule includes all agreed months regardless of academic holidays. | |

---

#### 3.2.19.2 UC019.2: Verify Rent Receipt {#32192-uc0192-verify-rent-receipt}

| Use Case ID: | UC019.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Rent Receipt | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to audit a student-submitted monthly rent transfer slip against an existing billing cycle and mark it as Paid or Reject it with feedback. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle has status `Pending Verification` with an uploaded student payment slip (`receipt_path`). | |
| **Postconditions:** | The billing cycle in `monthly_rent_records` is updated to `Paid` (with verification timestamp) or reset to `Pending` with rejection reason; in-app notification is sent to student. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - monthly payment verification workflow. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger and selects a cycle with status Pending Verification.<br>2. Landlord audits uploaded slip image, payment date, and transfer amount.<br>3. Landlord selects Verify Payment and confirms. | 1.1 System displays uploaded receipt image and payment audit modal.<br>2.1 System enables verification action buttons.<br>3.1 System updates `monthly_rent_records.status` to 'Paid' and records `verified_at` timestamp.<br>3.2 System recalculates outstanding ledger balance.<br>3.3 System dispatches in-app notification to student.<br>3.4 System displays confirmation: 'Monthly rent verified successfully.' |
| **Alternative Courses:** | A1: Reject Payment Receipt: Landlord selects 'Reject Slip', enters rejection reason (e.g. 'Payment amount does not match monthly rent'), and confirms; system resets status to 'Pending' with stored feedback and alerts student to resubmit via UC018. | |
| **Exceptions:** | 3.1 Cycle is not in pending verification status. System displays error message.<br>3.2 Target record does not belong to landlord's property. System returns HTTP 403 Forbidden. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Direct execution via `RentLedgerController::markAsPaid` / `rejectSlip`. | |

---

#### 3.2.19.3 UC019.3: Record Rent Payment {#32193-uc0193-record-rent-payment}

| Use Case ID: | UC019.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Record Rent Payment | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manually record an offline cash payment or external direct bank transfer without requiring a student-uploaded slip. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle belongs to active tenancy and is currently `Pending` or `Overdue`. | |
| **Postconditions:** | Cycle in `monthly_rent_records` is updated to `Paid` with payment method notation (`Cash / Direct Bank Transfer`); outstanding balance is refreshed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for students paying via cash or direct physical handover. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger for an active tenancy.<br>2. Landlord clicks Record Manual Payment on a pending billing cycle.<br>3. Landlord enters payment notes and confirms recording. | 1.1 System displays billing schedule.<br>2.1 System displays manual payment modal.<br>3.1 System validates target cycle is unpaid.<br>3.2 System updates `monthly_rent_records.status` to 'Paid' and sets `paid_at` timestamp.<br>3.3 System decrements outstanding arrears balance.<br>3.4 System displays confirmation: 'Manual payment recorded successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Cycle is already marked as Paid. System displays: 'Selected billing cycle is already recorded as paid.'<br>3.2 Selected cycle is outside active tenancy dates. System rejects action. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `RentLedgerController::manualMarkAsPaid`. Bound strictly to existing pre-generated cycle rows. | |

---

#### 3.2.19.4 UC019.4: Revert Payment Status {#32194-uc0194-revert-payment-status}

| Use Case ID: | UC019.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Revert Payment Status | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to reset an erroneously verified billing cycle back to Pending Verification or Unpaid status for re-audit. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target cycle currently has `Paid` status. | |
| **Postconditions:** | Cycle status in `monthly_rent_records` is reset to `Pending Verification` (if slip exists) or `Pending`; outstanding ledger balance is adjusted. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - exception handling for bookkeeping or verification errors. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger.<br>2. Landlord selects a verified Paid cycle and clicks Revert Status.<br>3. Landlord enters error reason and confirms status reversal. | 1.1 System displays billing schedule.<br>2.1 System displays revert verification modal.<br>3.1 System validates landlord ownership.<br>3.2 System updates cycle status to 'Pending Verification' (or 'Pending') and clears `verified_at`.<br>3.3 System updates ledger balance.<br>3.4 System displays confirmation: 'Payment status reverted for re-audit.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Cycle is already unpaid. System displays error message.<br>3.2 Reason is missing. System prompts for confirmation note. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Ledger reconciliation adjustment only; does not perform or trigger external bank refund transactions. | |"""


UC024_TEXT = """### 3.2.24 UC024: Manage Notifications {#3224-uc024-manage-notifications}

| Use Case ID: | UC024 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows authenticated system users to manage personal alerts and notification delivery. This use case covers viewing and reading in-app notification alerts, and configuring notification delivery preferences, which are described in UC024.1 and UC024.2. | |
| **Preconditions:** | The actor is authenticated and logged into the system. | |
| **Postconditions:** | In-app notification alerts are displayed or marked as read; notification delivery preferences are updated in the database. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent - regular user interaction with platform alerts. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Mandatory in-app notifications are generated for all qualifying business events.<br>• Email notifications are optional secondary copies governed by user delivery preferences.<br>• Marking alerts as read does not alter notification delivery preferences. | |

---

#### 3.2.24.1 UC024.1: View Notifications {#32241-uc0241-view-notifications}

| Use Case ID: | UC024.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the user to inspect in-app notification alerts, view message summaries, and mark individual alerts or all alerts as read. | |
| **Preconditions:** | 1. User is authenticated and logged in. | |
| **Postconditions:** | Selected notification or all unread notifications are marked as read (`read_at` timestamp recorded); navigation unread counter badge is decremented or reset (No preference mutation). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | High - daily platform monitoring. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. User clicks notification bell icon in navigation header.<br>2. User inspects list of notification alerts.<br>3. User clicks on a specific notification alert. | 1.1 System retrieves notifications from `notifications` table for the authenticated user.<br>1.2 System displays dropdown showing unread count and latest alerts.<br>2.1 System displays alert titles, summaries, and relative timestamps.<br>3.1 System updates notification record in database setting `read_at = now()`.<br>3.2 System decrements unread counter badge in navigation bar.<br>3.3 System redirects user to relevant contextual view (such as Tenancy Agreement or Rent Ledger). |
| **Alternative Courses:** | A1: Mark All as Read: User clicks 'Mark All as Read'; system updates all unread notifications for the user to read status and resets badge counter to 0.<br><br>A2: Empty Notification List: User opens bell with zero notifications; system displays: 'No notifications available.' | |
| **Exceptions:** | 3.1 Notification record not found. System displays notice: 'Notification is no longer available.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `notification-bell.blade.php` and `NotificationController::markAsRead` / `markAllRead`. | |

---

#### 3.2.24.2 UC024.2: Configure Notifications {#32242-uc0242-configure-notifications}

| Use Case ID: | UC024.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Configure Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the user to configure notification delivery preferences, enabling or disabling optional email notifications for specific event types while retaining mandatory in-app alerts. | |
| **Preconditions:** | 1. User is authenticated and logged in.<br>2. User has an active profile. | |
| **Postconditions:** | Notification preference flags (`wantsEmailFor()`) are saved in the database. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - initial setup or occasional preference modification. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. User navigates to Notification Preferences in Profile Settings.<br>2. User toggles optional email checkboxes for specific business events (e.g. applications, chat messages, ledger verification).<br>3. User selects Save Preferences. | 1.1 System displays current notification delivery preference toggles.<br>2.1 System reflects selected toggle states in UI.<br>3.1 System validates and saves preference flags in user settings in database.<br>3.2 System displays confirmation: 'Notification preferences saved successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Network failure or session expiry. System displays: 'Failed to save preferences. Please sign in again.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `NotificationController::preferences` and `updatePreferences`. In-app notifications remain mandatory regardless of email preferences. | |"""

NEW_TOC_ADDITIONS = """- [3.2.10 UC010 Maintain Room Inventory](#3210-uc010-maintain-room-inventory)
  - [3.2.10.1 UC010.1 Create Room](#32101-uc0101-create-room)
  - [3.2.10.2 UC010.2 View Rooms](#32102-uc0102-view-rooms)
  - [3.2.10.3 UC010.3 Assign Tenant](#32103-uc0103-assign-tenant)
  - [3.2.10.4 UC010.4 Conclude Tenancy](#32104-uc0104-conclude-tenancy)
- [3.2.11 UC011 Verify Listing](#3211-uc011-verify-listing)
- [3.2.12 UC012 Manage Landlord Accounts](#3212-uc012-manage-landlord-accounts)
  - [3.2.12.1 UC012.1 Audit Landlord Directory](#32121-uc0121-audit-landlord-directory)
  - [3.2.12.2 UC012.2 Suspend Landlord](#32122-uc0122-suspend-landlord)
  - [3.2.12.3 UC012.3 Reinstate Landlord](#32123-uc0123-reinstate-landlord)
- [3.2.13 UC013 Submit Tenancy Application](#3213-uc013-submit-tenancy-application)
- [3.2.14 UC014 Review Tenancy Application](#3214-uc014-review-tenancy-application)
- [3.2.15 UC015 Accept Tenancy Agreement](#3215-uc015-accept-tenancy-agreement)
- [3.2.16 UC016 Verify Deposit](#3216-uc016-verify-deposit)
- [3.2.17 UC017 View Accommodation Details](#3217-uc017-view-accommodation-details)
- [3.2.18 UC018 Submit Rent Receipt](#3218-uc018-submit-rent-receipt)
- [3.2.19 UC019 Manage Rent Ledger](#3219-uc019-manage-rent-ledger)
  - [3.2.19.1 UC019.1 View Rent Ledger](#32191-uc0191-view-rent-ledger)
  - [3.2.19.2 UC019.2 Verify Rent Receipt](#32192-uc0192-verify-rent-receipt)
  - [3.2.19.3 UC019.3 Record Rent Payment](#32193-uc0193-record-rent-payment)
  - [3.2.19.4 UC019.4 Revert Payment Status](#32194-uc0194-revert-payment-status)
- [3.2.20 UC020 Set Lifestyle Preferences](#3220-uc020-set-lifestyle-preferences)
- [3.2.21 UC021 Update Matching Priorities](#3221-uc021-update-matching-priorities)
- [3.2.22 UC022 View Compatible Housemates](#3222-uc022-view-compatible-housemates)
- [3.2.23 UC023 Send Message](#3223-uc023-send-message)
- [3.2.24 UC024 Manage Notifications](#3224-uc024-manage-notifications)
  - [3.2.24.1 UC024.1 View Notifications](#32241-uc0241-view-notifications)
  - [3.2.24.2 UC024.2 Configure Notifications](#32242-uc0242-configure-notifications)"""

def update_srs():
    with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
        content = f.read()

    # 1. Update TOC
    old_toc_pattern = r"- \[3\.2\.10 UC010 Maintain Room Inventory\].*?- \[3\.2\.24 UC024 Manage Notifications\]\(#3224-uc024-manage-notifications\)"
    content = re.sub(old_toc_pattern, NEW_TOC_ADDITIONS, content, flags=re.DOTALL)

    # 2. Update UC010 section
    pattern_uc010 = r"### 3\.2\.10 UC010 Maintain Room Inventory.*?---\s*\n\s*### 3\.2\.11 UC011 Verify Listing"
    replacement_uc010 = UC010_TEXT + "\n\n---\n\n### 3.2.11 UC011 Verify Listing"
    content = re.sub(pattern_uc010, replacement_uc010, content, flags=re.DOTALL)

    # 3. Update UC012 section
    pattern_uc012 = r"### 3\.2\.12 UC012 Manage Landlord Accounts.*?---\s*\n\s*### 3\.2\.13 UC013 Submit Tenancy Application"
    replacement_uc012 = UC012_TEXT + "\n\n---\n\n### 3.2.13 UC013 Submit Tenancy Application"
    content = re.sub(pattern_uc012, replacement_uc012, content, flags=re.DOTALL)

    # 4. Update UC019 section
    pattern_uc019 = r"### 3\.2\.19 UC019 Manage Rent Ledger.*?---\s*\n\s*### 3\.2\.20 UC020 Set Lifestyle Preferences"
    replacement_uc019 = UC019_TEXT + "\n\n---\n\n### 3.2.20 UC020 Set Lifestyle Preferences"
    content = re.sub(pattern_uc019, replacement_uc019, content, flags=re.DOTALL)

    # 5. Update UC024 section
    pattern_uc024 = r"### 3\.2\.24 UC024 Manage Notifications.*?---\s*\n\s*### 3\.2\.25 UC025 Send Verification Code"
    replacement_uc024 = UC024_TEXT + "\n\n---\n\n### 3.2.25 UC025 Send Verification Code"
    content = re.sub(pattern_uc024, replacement_uc024, content, flags=re.DOTALL)

    with open('docs/SRS/SRS.md', 'w', encoding='utf-8') as f:
        f.write(content)

    print("Successfully updated docs/SRS/SRS.md with all 39 hierarchical tables!")

if __name__ == '__main__':
    update_srs()
