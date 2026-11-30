"""
Script to apply Astra Round 10 Fixes:
1. Correct semantic mismatches in UC010.1, UC010.3, UC010.4, UC012.1, UC019.2, UC019.3, UC019.4 in docs/SRS/SRS.md and DOCX.
2. Fix Markdown TOC indentation (4 spaces for 3.2.x, 6 spaces for 3.2.x.y).
3. Synchronize DOCX cover page to Document Version: 1.1, Date: 24 November 2026.
4. Synchronize Table 0 Revision History in DOCX.
5. Update Summary Table 3 in DOCX.
6. Generate docs/SRS/SRS_Pyxis_Final_V2_Updated.docx and attempt overwrite of docs/SRS/SRS_Pyxis_Final V2.docx if unlocked.
"""

import re
import docx
from copy import deepcopy
from docx.table import Table
from docx.shared import Pt

# 1. Corrected Markdown Content for docs/SRS/SRS.md

UC010_MD = """### 3.2.10 UC010: Maintain Room Inventory {#3210-uc010-maintain-room-inventory}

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
| **Description:** | Allows the Landlord to add a new room unit with room name and capacity (1 to 6 persons) to property room inventory. | |
| **Preconditions:** | 1. The Landlord is authenticated and logged in.<br>2. The target property exists and is owned by the authenticated Landlord. | |
| **Postconditions:** | The new room record is created in `property_rooms` with active status, and property total capacity and vacancy are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Low - during initial property listing setup or room re-configuration. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab of an owned property.<br>2. Landlord selects Add Custom Room.<br>3. Landlord enters Room Name and Capacity (integer between 1 and 6), then selects Save. | 1.1 System displays room inventory management view.<br>2.1 System displays room creation form modal.<br>3.1 System validates that room name is provided (max 100 characters) and capacity is between 1 and 6.<br>3.2 System saves room record in `property_rooms` with `is_private = false` associated with the property ID.<br>3.3 System recalculates total property capacity and vacancy.<br>3.4 System displays confirmation: 'New room added successfully.' |
| **Alternative Courses:** | A1: Auto-Generate Rooms: When property has zero configured rooms, landlord selects 'Auto-Generate Rooms'; system automatically creates rooms from 1 to property `room_count` with standard 2-person capacity (Master Bedroom, Bedroom 2, Bedroom 3, etc.). | |
| **Exceptions:** | 3.1 Room name is empty or capacity is outside 1 to 6. System displays validation message: 'Capacity must be an integer between 1 and 6.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | In accordance with controller implementation (`RoomManagementController::storeRoom`), inputs are room name and capacity (1-6). Rental rates and gender restrictions inherit from parent property. | |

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
| **Description:** | Allows the Landlord to manually allocate a registered student tenant to an available room slot, supporting shared or private room occupancy. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected room has available vacancy (active occupants < capacity). | |
| **Postconditions:** | An active `room_tenants` record is created; room vacancy decrements by 1 (shared) or by full capacity (private); property vacancy counters refresh. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for manual student allocations or walk-in arrangements. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab.<br>2. Landlord clicks Assign Tenant on a target room with available vacancy.<br>3. Landlord selects a registered student from the user selector dropdown (`user_id`), optionally checks 'Private Room' (`is_private`), and confirms assignment. | 1.1 System displays configured rooms and vacancy counters.<br>2.1 System displays tenant assignment modal with registered student dropdown list.<br>3.1 System verifies student is not already an active occupant in any room within this property.<br>3.2 If shared room: verifies active occupants < capacity, creates `room_tenants` with `share_count = 1`, and decrements available vacancy by 1.<br>3.3 If private room: verifies active occupants == 0, creates `room_tenants` with `share_count = capacity`, sets room `is_private = true`, and decrements available vacancy by full room capacity.<br>3.4 System displays confirmation: 'Student successfully assigned to [Room Name].' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Student is already assigned to a room in this property. System displays error: 'This student is already assigned to a room in this house.'<br>3.2 Room has reached maximum capacity. System displays error: 'This room has already reached its maximum capacity.'<br>3.3 Private room selected but room is already occupied. System displays error: 'Cannot set as private room because another student is currently occupying it.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Manual tenant assignment creates direct active occupancy without requiring an approved tenancy application. It is distinguished from formal lease-activated tenancies created through application deposit verification (UC016). | |

---

#### 3.2.10.4 UC010.4: Conclude Tenancy {#32104-uc0104-conclude-tenancy}

| Use Case ID: | UC010.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Conclude Tenancy | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to conclude an active room occupancy upon lease completion or departure, releasing room vacancy while permanently preserving rent ledger records and financial audit trails. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected tenant has an active tenancy record (`status = 'active'`) in `room_tenants`. | |
| **Postconditions:** | Tenancy record in `room_tenants` transitions to `concluded` status and records `concluded_at` timestamp; all associated rent records and payment slips are preserved; occupied shares are released, incrementing available room vacancy. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - at the end of semester or upon contract completion. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Room Inventory tab.<br>2. Landlord selects Conclude Tenancy for an active occupant.<br>3. Landlord confirms tenancy conclusion in the confirmation dialog. | 1.1 System displays room inventory and active occupant list.<br>2.1 System displays confirmation modal reminding landlord that financial history will be preserved.<br>3.1 System updates `room_tenants.status` to 'concluded' and records current timestamp in `concluded_at`.<br>3.2 System retains all corresponding `monthly_rent_records` and payment receipts intact for financial audit trail.<br>3.3 System releases occupant's consumed shares (1 share if shared, full room capacity if private), incrementing room available vacancy accordingly.<br>3.4 If room has zero active occupants remaining, system resets room `is_private = false`.<br>3.5 System displays confirmation: 'Student tenancy concluded successfully. Rent ledger records and receipts preserved.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Tenancy record not found or already concluded. System displays warning: 'Tenancy record is no longer active.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Destructive cascade deletion is strictly prohibited. Preserves complete financial evidence in compliance with institutional audit guidelines. | |"""


UC012_MD = """### 3.2.12 UC012: Manage Landlord Accounts {#3212-uc012-manage-landlord-accounts}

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
| **Description:** | Allows the URHP Admin to view, search, and inspect the registered landlord directory, account statuses, and verification badges. | |
| **Preconditions:** | 1. URHP Admin is authenticated and logged in.<br>2. At least one landlord account exists in the system. | |
| **Postconditions:** | Registered landlord directory, contact details, verification statuses, and property portfolios are displayed (View-only; no database records altered). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent - regular administrative moderation and registry oversight. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Admin navigates to Landlord Directory section in Admin Portal.<br>2. Admin enters a search keyword (matching name, email, or phone number) or browses the paginated registry.<br>3. Admin selects a specific landlord to inspect details. | 1.1 System retrieves registered landlords from `users` where `role = 'landlord'`.<br>1.2 System displays landlord table with Name, Email, Phone, Status badge (`active` or `suspended`), and Owned Property count.<br>2.1 System queries database filtering by search keyword across name, email, or phone number, and displays matching results.<br>3.1 System displays detailed landlord profile modal with identity verification history and listed properties. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 No landlords match the search keyword. System displays: 'No landlord records found matching search.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | View-only inspection scenario. Text search is performed via `PropertyController::adminLandlords`. Conforms to audit requirement that browsing directory does not mutate account status. | |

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
| | 1. Admin locates active landlord in Landlord Directory and selects Suspend.<br>2. Admin enters mandatory suspension justification reason in modal.<br>3. Admin selects Confirm Suspension. | 1.1 System displays account suspension confirmation modal.<br>2.1 System enables submission control upon text entry.<br>3.1 System validates suspension reason is non-empty (max 1000 characters).<br>3.2 System executes database transaction updating landlord `users.status` to 'suspended' and setting `suspension_reason` and `suspended_at`.<br>3.3 System logs audit entry in `landlord_audit_logs` capturing admin ID, landlord ID, action ('suspended'), and reason.<br>3.4 System withdraws landlord's properties from active student search directory.<br>3.5 System displays confirmation: 'Landlord has been suspended successfully. Their listings are now hidden from public search.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Suspension reason is blank. System displays validation message: 'The reason field is required.'<br>3.2 Admin attempts to suspend own account. System rejects action: 'You cannot suspend your own administrative account.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `PropertyController::adminSuspendLandlord`. Ensures immediate platform safety by preventing non-compliant landlords from taking new tenancies while preserving existing lease records. | |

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
| | 1. Admin locates suspended landlord in Landlord Directory and selects Reinstate.<br>2. Admin enters mandatory reinstatement justification reason and selects Confirm Reinstatement. | 1.1 System displays reinstatement confirmation modal.<br>2.1 System validates reinstatement reason (max 1000 characters).<br>2.2 System executes transaction updating landlord `users.status` to 'active', and clearing `suspension_reason` and `suspended_at`.<br>2.3 System logs audit record in `landlord_audit_logs` with action 'reinstated' and provided reason.<br>2.4 System restores discoverability of landlord's verified listings in the student directory.<br>2.5 System displays confirmation: 'Landlord account reinstated successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 Reinstatement reason is blank. System displays validation message: 'The reason field is required.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `PropertyController::adminReinstateLandlord`. Audit trail in `landlord_audit_logs` is immutable; historic suspension events remain preserved for institutional records. | |"""


UC019_MD = """### 3.2.19 UC019: Manage Rent Ledger {#3219-uc019-manage-rent-ledger}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Rent Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manage monthly rent collection and financial ledger reconciliation across active tenancies. This use case covers viewing the rent ledger, verifying student rent receipts, recording external payments, and reverting payment verification statuses, which are described in UC019.1, UC019.2, UC019.3, and UC019.4. | |
| **Preconditions:** | The actor is authenticated as Landlord and possesses active tenancies across owned properties. | |
| **Postconditions:** | Rent ledger cycles in `monthly_rent_records` are displayed, verified as paid, rejected, recorded from external payments, or reverted to unpaid; tenant payment balances are refreshed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - regular monthly rent reconciliation and audit. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Billing cycles (6 or 12 periods) are pre-generated upon initial tenancy deposit verification.<br>• Continuous rent is mandatory throughout the tenancy term including semester breaks.<br>• Reverting a payment status resets cycle to unpaid for accounting correction without altering external bank accounts. | |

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
| **Postconditions:** | Monthly billing cycles, status badges (`paid`, `pending`, `unpaid`), and uploaded receipt slip links are displayed (View-only; no database records altered). | |
| **Priority:** | High | |
| **Frequency of Use:** | High - regular payment tracking. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger section of an owned property.<br>2. Landlord selects an active student tenancy.<br>3. Landlord inspects the 6- or 12-month billing schedule. | 1.1 System queries active tenancies for landlord's properties.<br>2.1 System retrieves all pre-generated `monthly_rent_records` for the tenancy.<br>3.1 System displays monthly schedule showing Billing Month, Due Date, Amount Due, Status Badge, and Receipt Slip link if submitted. |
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
| **Description:** | Allows the Landlord to audit a student-submitted monthly rent payment slip against an existing billing cycle and mark it as Paid or Reject it with feedback. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle has status `pending` with an uploaded student payment slip (`receipt_slip`). | |
| **Postconditions:** | The billing cycle in `monthly_rent_records` is updated to `paid` (with `verified_at` timestamp) or reset to `unpaid` with rejection reason stored in `landlord_notes`; in-app notification is sent to student. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - monthly payment verification workflow. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger and selects a cycle with status pending.<br>2. Landlord audits uploaded slip image, payment date, and transfer amount.<br>3. Landlord selects Verify Payment and confirms. | 1.1 System displays uploaded receipt slip image and payment audit modal.<br>2.1 System enables verification action buttons.<br>3.1 System updates `monthly_rent_records.status` to 'paid' and records `verified_at` timestamp.<br>3.2 System saves optional landlord notes if provided.<br>3.3 System dispatches in-app notification (`payment_verified`) to student.<br>3.4 System displays confirmation: 'Rent payment for [month] has been verified and marked as PAID.' |
| **Alternative Courses:** | A1: Reject Payment Slip: Landlord selects 'Reject Slip', enters mandatory rejection reason (max 500 characters), and confirms; system updates cycle status to 'unpaid', clears `verified_at`, saves rejection reason in `landlord_notes`, dispatches notification (`payment_rejected`) with the reason to student, and displays notice: 'Payment slip rejected and student has been notified.' Student may rectify and resubmit via UC018. | |
| **Exceptions:** | 3.1 Cycle is not owned by landlord's property. System returns HTTP 403 Forbidden.<br>A1.1 Rejection reason is missing. System displays validation message: 'The rejection reason field is required.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `RentLedgerController::markAsPaid` and `RentLedgerController::rejectSlip`. Note that rejected receipts transition status to `unpaid` with feedback stored in `landlord_notes`. | |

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
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle belongs to active tenancy and is currently `unpaid` or `pending`. | |
| **Postconditions:** | Cycle in `monthly_rent_records` is updated to `paid` with `verified_at` timestamp and payment method notation (`Direct Bank Transfer / Cash`); outstanding balance is refreshed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for students paying via cash or direct physical handover. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger for an active tenancy.<br>2. Landlord clicks Record Manual Payment on an unpaid billing cycle.<br>3. Landlord enters payment notes and confirms recording. | 1.1 System displays billing schedule.<br>2.1 System displays manual payment modal.<br>3.1 System verifies pre-generated cycle row exists for the specified month.<br>3.2 System updates `monthly_rent_records.status` to 'paid', sets `payment_method = 'Direct Bank Transfer / Cash'`, records `verified_at = now()`, and saves landlord notes.<br>3.3 System dispatches in-app notification (`payment_verified`) to student.<br>3.4 System displays confirmation: 'Tenant marked as PAID for [month] successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 3.1 Cycle is already marked as paid. System displays notice: 'Rent for [month] has already been recorded as paid.'<br>3.2 No active billing cycle found for the specified month. System displays error message. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `RentLedgerController::manualMarkAsPaid`. Bound strictly to existing pre-generated cycle rows; writes `verified_at` timestamp. | |

---

#### 3.2.19.4 UC019.4: Revert Payment Status {#32194-uc0194-revert-payment-status}

| Use Case ID: | UC019.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Revert Payment Status | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to reset an erroneously verified billing cycle back to unpaid status for accounting correction. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target cycle currently has `paid` status. | |
| **Postconditions:** | Cycle status in `monthly_rent_records` is reset to `unpaid`; `verified_at` timestamp is cleared to `null`; ledger balance is adjusted. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - exception handling for bookkeeping or verification errors. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger.<br>2. Landlord selects a verified Paid cycle and clicks Revert Status. | 1.1 System displays billing schedule.<br>2.1 System verifies property ownership.<br>2.2 System updates cycle status to 'unpaid' and clears `verified_at` to null.<br>2.3 System recalculates ledger balance.<br>2.4 System displays confirmation: 'Rent status for [month] has been reset to UNPAID.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | 2.1 Cycle is not owned by landlord's property. System returns HTTP 403 Forbidden. | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Handled via `RentLedgerController::markAsUnpaid`. The action does not require or validate an error reason in the form; it performs a direct status reset to unpaid for bookkeeping correction without altering external bank accounts. | |"""


FULL_TOC_MD = """  - [3.2 USE CASE DESCRIPTION](#32-use-case-description)
    - [3.2.1 UC001 Register Account](#321-uc001-register-account)
    - [3.2.2 UC002 View Profile](#322-uc002-view-profile)
    - [3.2.3 UC003 Update Profile](#323-uc003-update-profile)
    - [3.2.4 UC004 Verify Landlord Identity](#324-uc004-verify-landlord-identity)
    - [3.2.5 UC005 Create Listing](#325-uc005-create-listing)
    - [3.2.6 UC006 View Listings](#326-uc006-view-listings)
    - [3.2.7 UC007 Update Listing](#327-uc007-update-listing)
    - [3.2.8 UC008 Archive Listing](#328-uc008-archive-listing)
    - [3.2.9 UC009 Resubmit Listing](#329-uc009-resubmit-listing)
    - [3.2.10 UC010: Maintain Room Inventory](#3210-uc010-maintain-room-inventory)
      - [3.2.10.1 UC010.1: Create Room](#32101-uc0101-create-room)
      - [3.2.10.2 UC010.2: View Rooms](#32102-uc0102-view-rooms)
      - [3.2.10.3 UC010.3: Assign Tenant](#32103-uc0103-assign-tenant)
      - [3.2.10.4 UC010.4: Conclude Tenancy](#32104-uc0104-conclude-tenancy)
    - [3.2.11 UC011 Verify Listing](#3211-uc011-verify-listing)
    - [3.2.12 UC012: Manage Landlord Accounts](#3212-uc012-manage-landlord-accounts)
      - [3.2.12.1 UC012.1: Audit Landlord Directory](#32121-uc0121-audit-landlord-directory)
      - [3.2.12.2 UC012.2: Suspend Landlord](#32122-uc0122-suspend-landlord)
      - [3.2.12.3 UC012.3: Reinstate Landlord](#32123-uc0123-reinstate-landlord)
    - [3.2.13 UC013 Submit Tenancy Application](#3213-uc013-submit-tenancy-application)
    - [3.2.14 UC014 Review Tenancy Application](#3214-uc014-review-tenancy-application)
    - [3.2.15 UC015 Accept Tenancy Agreement](#3215-uc015-accept-tenancy-agreement)
    - [3.2.16 UC016 Verify Deposit](#3216-uc016-verify-deposit)
    - [3.2.17 UC017 View Accommodation Details](#3217-uc017-view-accommodation-details)
    - [3.2.18 UC018 Submit Rent Receipt](#3218-uc018-submit-rent-receipt)
    - [3.2.19 UC019: Manage Rent Ledger](#3219-uc019-manage-rent-ledger)
      - [3.2.19.1 UC019.1: View Rent Ledger](#32191-uc0191-view-rent-ledger)
      - [3.2.19.2 UC019.2: Verify Rent Receipt](#32192-uc0192-verify-rent-receipt)
      - [3.2.19.3 UC019.3: Record Rent Payment](#32193-uc0193-record-rent-payment)
      - [3.2.19.4 UC019.4: Revert Payment Status](#32194-uc0194-revert-payment-status)
    - [3.2.20 UC020 Set Lifestyle Preferences](#3220-uc020-set-lifestyle-preferences)
    - [3.2.21 UC021 Update Matching Priorities](#3221-uc021-update-matching-priorities)
    - [3.2.22 UC022 View Compatible Housemates](#3222-uc022-view-compatible-housemates)
    - [3.2.23 UC023 Send Message](#3223-uc023-send-message)
    - [3.2.24 UC024: Manage Notifications](#3224-uc024-manage-notifications)
      - [3.2.24.1 UC024.1: View Notifications](#32241-uc0241-view-notifications)
      - [3.2.24.2 UC024.2: Configure Notifications](#32242-uc0242-configure-notifications)
    - [3.2.25 UC025 Send Verification Code](#3225-uc025-send-verification-code)
    - [3.2.26 UC026 Submit Deposit Receipt](#3226-uc026-submit-deposit-receipt)"""


def apply_markdown_fixes():
    with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
        content = f.read()

    # 1. Update Full TOC for Section 3.2
    toc_pattern = r"  - \[3\.2 USE CASE DESCRIPTION\]\(#32-use-case-description\).*?- \[3\.2\.26 UC026 Submit Deposit Receipt\]\(#3226-uc026-submit-deposit-receipt\)"
    content = re.sub(toc_pattern, FULL_TOC_MD, content, flags=re.DOTALL)

    # 2. Update UC010 block
    p_uc010 = r"### 3\.2\.10 UC010.*?---\s*\n\s*### 3\.2\.11 UC011 Verify Listing"
    r_uc010 = UC010_MD + "\n\n---\n\n### 3.2.11 UC011 Verify Listing"
    content = re.sub(p_uc010, r_uc010, content, flags=re.DOTALL)

    # 3. Update UC012 block
    p_uc012 = r"### 3\.2\.12 UC012.*?---\s*\n\s*### 3\.2\.13 Submit Tenancy Application"
    if not re.search(p_uc012, content, flags=re.DOTALL):
        p_uc012 = r"### 3\.2\.12 UC012.*?---\s*\n\s*### 3\.2\.13 UC013 Submit Tenancy Application"
    r_uc012 = UC012_MD + "\n\n---\n\n### 3.2.13 UC013 Submit Tenancy Application"
    content = re.sub(p_uc012, r_uc012, content, flags=re.DOTALL)

    # 4. Update UC019 block
    p_uc019 = r"### 3\.2\.19 UC019.*?---\s*\n\s*### 3\.2\.20 UC020 Set Lifestyle Preferences"
    r_uc019 = UC019_MD + "\n\n---\n\n### 3.2.20 UC020 Set Lifestyle Preferences"
    content = re.sub(p_uc019, r_uc019, content, flags=re.DOTALL)

    # Also reconcile document revision history Table in SRS.md if present
    content = re.sub(r"\|\s*\*\*1\.0\*\*\s*\|\s*23 November 2026\s*\|", "| **1.1** | 24 November 2026 |", content)

    with open('docs/SRS/SRS.md', 'w', encoding='utf-8') as f:
        f.write(content)
    print("Successfully applied Round 10 fixes to docs/SRS/SRS.md!")

if __name__ == '__main__':
    apply_markdown_fixes()
