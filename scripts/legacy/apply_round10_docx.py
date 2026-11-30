"""
Round 10 DOCX Generator with exact ID matching and semantic alignment.
"""

import docx
from copy import deepcopy
from docx.table import Table
from docx.shared import Pt
import shutil

DATA = {
    'UC010': {
        'parent': {
            'id': 'UC010',
            'name': 'Maintain Room Inventory',
            'heading': '3.2.10   UC010: Maintain Room Inventory',
            'actor': 'Landlord',
            'created_by': 'Muhammad Ikmal Bin Russli',
            'updated_by': 'Muhammad Ikmal Bin Russli',
            'date_created': '15 August 2026',
            'date_updated': '24 November 2026',
            'desc': 'Allows the Landlord to manage room inventory within an owned rental property. This use case covers creating rooms, viewing room inventory, assigning tenants, and concluding tenancies, which are described in UC010.1, UC010.2, UC010.3, and UC010.4.',
            'pre': 'The actor is authenticated as Landlord and owns the selected property.',
            'post': 'Room records are created, displayed, assigned, or concluded in the database; real-time property capacity and vacancy numbers are updated.',
            'priority': 'High',
            'freq': 'Frequent  -  during listing setup and whenever room occupancy changes.',
            'normal_actor': 'Not applicable',
            'normal_sys': 'Not applicable',
            'alt': 'Not applicable',
            'exc': 'Not applicable',
            'inc': 'Not applicable',
            'notes': '• Rental rates and gender policies are defined at property level and inherited by rooms.\n• Deleting an occupied room is strictly prevented; tenancies must be concluded first.\n• Financial history and rent ledgers are permanently preserved when tenancies conclude.'
        },
        'children': [
            {
                'id': 'UC010.1',
                'name': 'Create Room',
                'heading': '3.2.10.1   UC010.1: Create Room',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '15 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to add a new room unit with room name and capacity (1 to 6 persons) to property room inventory.',
                'pre': '1. The Landlord is authenticated and logged in.\n2. The target property exists and is owned by the authenticated Landlord.',
                'post': 'The new room record is created in property_rooms with active status, and property total capacity and vacancy are updated.',
                'priority': 'High',
                'freq': 'Low  -  during initial property listing setup or room re-configuration.',
                'normal_actor': "1. Landlord selects Room Inventory tab of an owned property.\n2. Landlord selects Add Custom Room.\n3. Landlord enters Room Name and Capacity (integer between 1 and 6), then selects Save.",
                'normal_sys': "1.1 System displays room inventory management view.\n2.1 System displays room creation form modal.\n3.1 System validates that room name is provided (max 100 characters) and capacity is between 1 and 6.\n3.2 System saves room record in property_rooms with is_private = false associated with the property ID.\n3.3 System recalculates total property capacity and vacancy.\n3.4 System displays confirmation: 'New room added successfully.'",
                'alt': "A1: Auto-Generate Rooms: When property has zero configured rooms, landlord selects 'Auto-Generate Rooms'; system automatically creates rooms from 1 to property room_count with standard 2-person capacity (Master Bedroom, Bedroom 2, Bedroom 3, etc.).",
                'exc': "3.1 Room name is empty or capacity is outside 1 to 6. System displays validation message: 'Capacity must be an integer between 1 and 6.'",
                'inc': 'Not Applicable',
                'notes': 'In accordance with controller implementation (RoomManagementController::storeRoom), inputs are room name and capacity (1-6). Rental rates and gender restrictions inherit from parent property.'
            },
            {
                'id': 'UC010.2',
                'name': 'View Rooms',
                'heading': '3.2.10.2   UC010.2: View Rooms',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '15 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to view room inventory, active tenant rosters, and room vacancy counters for an owned property.',
                'pre': '1. The Landlord is authenticated and logged in.\n2. The property exists and is owned by the Landlord.',
                'post': 'Room inventory details, occupant names, active lease terms, and vacancy counters are displayed (View-only; no database records altered).',
                'priority': 'Medium',
                'freq': 'High  -  regular property monitoring.',
                'normal_actor': "1. Landlord navigates to Room Inventory tab of an owned property.\n2. Landlord inspects room cards and tenant allocations.",
                'normal_sys': "1.1 System queries property_rooms and active room_tenants for the property.\n1.2 System displays list of rooms showing Room Name, Capacity, Active Occupants count, and Available Vacancy.\n2.1 System displays occupant details (name, matric number, tenancy period) for each occupied room slot.",
                'alt': 'Not Applicable',
                'exc': "1.1 No rooms configured yet for property. System displays message: 'No rooms configured yet. Click Add Room or Auto-Generate Rooms to set up inventory.'",
                'inc': 'Not Applicable',
                'notes': 'Pure inspection scenario. Vacancy is dynamically derived from capacity minus active occupied shares.'
            },
            {
                'id': 'UC010.3',
                'name': 'Assign Tenant',
                'heading': '3.2.10.3   UC010.3: Assign Tenant',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '15 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to manually allocate a registered student tenant to an available room slot, supporting shared or private room occupancy.',
                'pre': '1. The Landlord is authenticated and owns the property.\n2. Selected room has available vacancy (active occupants < capacity).',
                'post': 'An active room_tenants record is created; room vacancy decrements by 1 (shared) or by full capacity (private); property vacancy counters refresh.',
                'priority': 'Medium',
                'freq': 'Occasional  -  for manual student allocations or walk-in arrangements.',
                'normal_actor': "1. Landlord selects Room Inventory tab.\n2. Landlord clicks Assign Tenant on a target room with available vacancy.\n3. Landlord selects a registered student from the user selector dropdown (user_id), optionally checks 'Private Room' (is_private), and confirms assignment.",
                'normal_sys': "1.1 System displays configured rooms and vacancy counters.\n2.1 System displays tenant assignment modal with registered student dropdown list.\n3.1 System verifies student is not already an active occupant in any room within this property.\n3.2 If shared room: verifies active occupants < capacity, creates room_tenants with share_count = 1, and decrements available vacancy by 1.\n3.3 If private room: verifies active occupants == 0, creates room_tenants with share_count = capacity, sets room is_private = true, and decrements available vacancy by full room capacity.\n3.4 System displays confirmation: 'Student successfully assigned to [Room Name].'",
                'alt': 'Not Applicable',
                'exc': "3.1 Student is already assigned to a room in this property. System displays error: 'This student is already assigned to a room in this house.'\n3.2 Room has reached maximum capacity. System displays error: 'This room has already reached its maximum capacity.'\n3.3 Private room selected but room is already occupied. System displays error: 'Cannot set as private room because another student is currently occupying it.'",
                'inc': 'Not Applicable',
                'notes': 'Manual tenant assignment creates direct active occupancy without requiring an approved tenancy application. It is distinguished from formal lease-activated tenancies created through application deposit verification (UC016).'
            },
            {
                'id': 'UC010.4',
                'name': 'Conclude Tenancy',
                'heading': '3.2.10.4   UC010.4: Conclude Tenancy',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '15 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to conclude an active room occupancy upon lease completion or departure, releasing room vacancy while permanently preserving rent ledger records and financial audit trails.',
                'pre': '1. The Landlord is authenticated and owns the property.\n2. Selected tenant has an active tenancy record (status = active) in room_tenants.',
                'post': 'Tenancy record in room_tenants transitions to concluded status and records concluded_at timestamp; all associated rent records and payment slips are preserved; occupied shares are released, incrementing available room vacancy.',
                'priority': 'Medium',
                'freq': 'Occasional  -  at the end of semester or upon contract completion.',
                'normal_actor': "1. Landlord navigates to Room Inventory tab.\n2. Landlord selects Conclude Tenancy for an active occupant.\n3. Landlord confirms tenancy conclusion in the confirmation dialog.",
                'normal_sys': "1.1 System displays room inventory and active occupant list.\n2.1 System displays confirmation modal reminding landlord that financial history will be preserved.\n3.1 System updates room_tenants.status to 'concluded' and records current timestamp in concluded_at.\n3.2 System retains all corresponding monthly_rent_records and payment receipts intact for financial audit trail.\n3.3 System releases occupant's consumed shares (1 share if shared, full room capacity if private), incrementing room available vacancy accordingly.\n3.4 If room has zero active occupants remaining, system resets room is_private = false.\n3.5 System displays confirmation: 'Student tenancy concluded successfully. Rent ledger records and receipts preserved.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Tenancy record not found or already concluded. System displays warning: 'Tenancy record is no longer active.'",
                'inc': 'Not Applicable',
                'notes': 'Destructive cascade deletion is strictly prohibited. Preserves complete financial evidence in compliance with institutional audit guidelines.'
            }
        ]
    },
    'UC012': {
        'parent': {
            'id': 'UC012',
            'name': 'Manage Landlord Accounts',
            'heading': '3.2.12   UC012: Manage Landlord Accounts',
            'actor': 'URHP Admin',
            'created_by': 'Muhammad Ikmal Bin Russli',
            'updated_by': 'Muhammad Ikmal Bin Russli',
            'date_created': '25 August 2026',
            'date_updated': '24 November 2026',
            'desc': 'Allows the URHP Admin to oversee and govern registered landlord accounts. This use case covers auditing the landlord directory, suspending non-compliant landlords, and reinstating suspended landlord accounts, which are described in UC012.1, UC012.2, and UC012.3.',
            'pre': 'The actor is authenticated as URHP Admin and logged into the administrative portal.',
            'post': 'Landlord accounts are displayed, suspended, or reinstated; audit trails are recorded in landlord_audit_logs; property visibility is synchronized.',
            'priority': 'Medium',
            'freq': 'Occasional  -  for institutional monitoring and enforcement of landlord compliance.',
            'normal_actor': 'Not applicable',
            'normal_sys': 'Not applicable',
            'alt': 'Not applicable',
            'exc': 'Not applicable',
            'inc': 'Not applicable',
            'notes': '• Account suspension requires a mandatory audit justification reason.\n• Suspending a landlord immediately hides all their properties from public student search.\n• Reinstating an account restores verified listings to public discoverability.'
        },
        'children': [
            {
                'id': 'UC012.1',
                'name': 'Audit Landlord Directory',
                'heading': '3.2.12.1   UC012.1: Audit Landlord Directory',
                'actor': 'URHP Admin',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the URHP Admin to view, search, and inspect the registered landlord directory, account statuses, and verification badges.',
                'pre': '1. URHP Admin is authenticated and logged in.\n2. At least one landlord account exists in the system.',
                'post': 'Registered landlord directory, contact details, verification statuses, and property portfolios are displayed (View-only; no database records altered).',
                'priority': 'Medium',
                'freq': 'Frequent  -  regular administrative moderation and registry oversight.',
                'normal_actor': "1. Admin navigates to Landlord Directory section in Admin Portal.\n2. Admin enters a search keyword (matching name, email, or phone number) or browses the paginated registry.\n3. Admin selects a specific landlord to inspect details.",
                'normal_sys': "1.1 System retrieves registered landlords from users where role = 'landlord'.\n1.2 System displays landlord table with Name, Email, Phone, Status badge (active or suspended), and Owned Property count.\n2.1 System queries database filtering by search keyword across name, email, or phone number, and displays matching results.\n3.1 System displays detailed landlord profile modal with identity verification history and listed properties.",
                'alt': 'Not Applicable',
                'exc': "2.1 No landlords match the search keyword. System displays: 'No landlord records found matching search.'",
                'inc': 'Not Applicable',
                'notes': 'View-only inspection scenario. Text search is performed via PropertyController::adminLandlords. Conforms to audit requirement that browsing directory does not mutate account status.'
            },
            {
                'id': 'UC012.2',
                'name': 'Suspend Landlord',
                'heading': '3.2.12.2   UC012.2: Suspend Landlord',
                'actor': 'URHP Admin',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the URHP Admin to suspend a non-compliant landlord account, providing a mandatory audit reason, revoking login privileges, and hiding owned listings.',
                'pre': '1. URHP Admin is authenticated.\n2. Target landlord account has active status (status = active).',
                'post': 'Landlord users.status is updated to suspended; suspension_reason and suspended_at are persisted; audit log is created in landlord_audit_logs; landlord listings are hidden from public directory.',
                'priority': 'Medium',
                'freq': 'Low  -  disciplinary enforcement upon student complaints or safety violations.',
                'normal_actor': "1. Admin locates active landlord in Landlord Directory and selects Suspend.\n2. Admin enters mandatory suspension justification reason in modal.\n3. Admin selects Confirm Suspension.",
                'normal_sys': "1.1 System displays account suspension confirmation modal.\n2.1 System enables submission control upon text entry.\n3.1 System validates suspension reason is non-empty (max 1000 characters).\n3.2 System executes database transaction updating landlord users.status to 'suspended' and setting suspension_reason and suspended_at.\n3.3 System logs audit entry in landlord_audit_logs capturing admin ID, landlord ID, action ('suspended'), and reason.\n3.4 System withdraws landlord's properties from active student search directory.\n3.5 System displays confirmation: 'Landlord has been suspended successfully. Their listings are now hidden from public search.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Suspension reason is blank. System displays validation message: 'The reason field is required.'\n3.2 Admin attempts to suspend own account. System rejects action: 'You cannot suspend your own administrative account.'",
                'inc': 'Not Applicable',
                'notes': 'Handled via PropertyController::adminSuspendLandlord. Ensures immediate platform safety by preventing non-compliant landlords from taking new tenancies while preserving existing lease records.'
            },
            {
                'id': 'UC012.3',
                'name': 'Reinstate Landlord',
                'heading': '3.2.12.3   UC012.3: Reinstate Landlord',
                'actor': 'URHP Admin',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 August 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the URHP Admin to reinstate a previously suspended landlord account following resolution of compliance issues.',
                'pre': '1. URHP Admin is authenticated.\n2. Target landlord account currently has suspended status (status = suspended).',
                'post': 'Landlord users.status is restored to active; suspension_reason and suspended_at are cleared; audit entry is recorded in landlord_audit_logs; eligible verified property listings are restored to public search.',
                'priority': 'Low',
                'freq': 'Low  -  upon verified dispute resolution or compliance rectification.',
                'normal_actor': "1. Admin locates suspended landlord in Landlord Directory and selects Reinstate.\n2. Admin enters mandatory reinstatement justification reason and selects Confirm Reinstatement.",
                'normal_sys': "1.1 System displays reinstatement confirmation modal.\n2.1 System validates reinstatement reason (max 1000 characters).\n2.2 System executes transaction updating landlord users.status to 'active', and clearing suspension_reason and suspended_at.\n2.3 System logs audit record in landlord_audit_logs with action 'reinstated' and provided reason.\n2.4 System restores discoverability of landlord's verified listings in the student directory.\n2.5 System displays confirmation: 'Landlord account reinstated successfully.'",
                'alt': 'Not Applicable',
                'exc': "2.1 Reinstatement reason is blank. System displays validation message: 'The reason field is required.'",
                'inc': 'Not Applicable',
                'notes': 'Handled via PropertyController::adminReinstateLandlord. Audit trail in landlord_audit_logs is immutable; historic suspension events remain preserved for institutional records.'
            }
        ]
    },
    'UC019': {
        'parent': {
            'id': 'UC019',
            'name': 'Manage Rent Ledger',
            'heading': '3.2.19   UC019: Manage Rent Ledger',
            'actor': 'Landlord',
            'created_by': 'Muhammad Ikmal Bin Russli',
            'updated_by': 'Muhammad Ikmal Bin Russli',
            'date_created': '25 September 2026',
            'date_updated': '24 November 2026',
            'desc': 'Allows the Landlord to manage monthly rent collection and financial ledger reconciliation across active tenancies. This use case covers viewing the rent ledger, verifying student rent receipts, recording external payments, and reverting payment verification statuses, which are described in UC019.1, UC019.2, UC019.3, and UC019.4.',
            'pre': 'The actor is authenticated as Landlord and possesses active tenancies across owned properties.',
            'post': 'Rent ledger cycles in monthly_rent_records are displayed, verified as paid, rejected, recorded from external payments, or reverted to unpaid; tenant payment balances are refreshed.',
            'priority': 'High',
            'freq': 'Frequent  -  regular monthly rent reconciliation and audit.',
            'normal_actor': 'Not applicable',
            'normal_sys': 'Not applicable',
            'alt': 'Not applicable',
            'exc': 'Not applicable',
            'inc': 'Not applicable',
            'notes': '• Billing cycles (6 or 12 periods) are pre-generated upon initial tenancy deposit verification.\n• Continuous rent is mandatory throughout the tenancy term including semester breaks.\n• Reverting a payment status resets cycle to unpaid for accounting correction without altering external bank accounts.'
        },
        'children': [
            {
                'id': 'UC019.1',
                'name': 'View Rent Ledger',
                'heading': '3.2.19.1   UC019.1: View Rent Ledger',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 September 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to view pre-scheduled monthly billing cycles, due dates, payment status badges, and outstanding balances for an active tenancy.',
                'pre': '1. Landlord is authenticated and logged in.\n2. Selected room tenancy has active lease records with pre-generated billing cycles.',
                'post': 'Monthly billing cycles, status badges (paid, pending, unpaid), and uploaded receipt slip links are displayed (View-only; no database records altered).',
                'priority': 'High',
                'freq': 'High  -  regular payment tracking.',
                'normal_actor': "1. Landlord navigates to Rent Ledger section of an owned property.\n2. Landlord selects an active student tenancy.\n3. Landlord inspects the 6- or 12-month billing schedule.",
                'normal_sys': "1.1 System queries active tenancies for landlord's properties.\n2.1 System retrieves all pre-generated monthly_rent_records for the tenancy.\n3.1 System displays monthly schedule showing Billing Month, Due Date, Amount Due, Status Badge, and Receipt Slip link if submitted.",
                'alt': 'Not Applicable',
                'exc': "2.1 Tenancy has no pre-generated cycles. System displays warning: 'Billing cycles not initialized for this tenancy.'",
                'inc': 'Not Applicable',
                'notes': 'Pure viewing scenario. Schedule includes all agreed months regardless of academic holidays.'
            },
            {
                'id': 'UC019.2',
                'name': 'Verify Rent Receipt',
                'heading': '3.2.19.2   UC019.2: Verify Rent Receipt',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 September 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to audit a student-submitted monthly rent payment slip against an existing billing cycle and mark it as Paid or Reject it with feedback.',
                'pre': '1. Landlord is authenticated.\n2. Target billing cycle has status pending with an uploaded student payment slip (receipt_slip).',
                'post': 'The billing cycle in monthly_rent_records is updated to paid (with verified_at timestamp) or reset to unpaid with rejection reason stored in landlord_notes; in-app notification is sent to student.',
                'priority': 'High',
                'freq': 'Frequent  -  monthly payment verification workflow.',
                'normal_actor': "1. Landlord opens Rent Ledger and selects a cycle with status pending.\n2. Landlord audits uploaded slip image, payment date, and transfer amount.\n3. Landlord selects Verify Payment and confirms.",
                'normal_sys': "1.1 System displays uploaded receipt slip image and payment audit modal.\n2.1 System enables verification action buttons.\n3.1 System updates monthly_rent_records.status to 'paid' and records verified_at timestamp.\n3.2 System saves optional landlord notes if provided.\n3.3 System dispatches in-app notification (payment_verified) to student.\n3.4 System displays confirmation: 'Rent payment for [month] has been verified and marked as PAID.'",
                'alt': "A1: Reject Payment Slip: Landlord selects 'Reject Slip', enters mandatory rejection reason (max 500 characters), and confirms; system updates cycle status to 'unpaid', clears verified_at, saves rejection reason in landlord_notes, dispatches notification (payment_rejected) with the reason to student, and displays notice: 'Payment slip rejected and student has been notified.' Student may rectify and resubmit via UC018.",
                'exc': "3.1 Cycle is not owned by landlord's property. System returns HTTP 403 Forbidden.\nA1.1 Rejection reason is missing. System displays validation message: 'The rejection reason field is required.'",
                'inc': 'Not Applicable',
                'notes': 'Handled via RentLedgerController::markAsPaid and RentLedgerController::rejectSlip. Note that rejected receipts transition status to unpaid with feedback stored in landlord_notes.'
            },
            {
                'id': 'UC019.3',
                'name': 'Record Rent Payment',
                'heading': '3.2.19.3   UC019.3: Record Rent Payment',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 September 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to manually record an offline cash payment or external direct bank transfer without requiring a student-uploaded slip.',
                'pre': '1. Landlord is authenticated.\n2. Target billing cycle belongs to active tenancy and is currently unpaid or pending.',
                'post': 'Cycle in monthly_rent_records is updated to paid with verified_at timestamp and payment method notation (Direct Bank Transfer / Cash); outstanding balance is refreshed.',
                'priority': 'Medium',
                'freq': 'Occasional  -  for students paying via cash or direct physical handover.',
                'normal_actor': "1. Landlord opens Rent Ledger for an active tenancy.\n2. Landlord clicks Record Manual Payment on an unpaid billing cycle.\n3. Landlord enters payment notes and confirms recording.",
                'normal_sys': "1.1 System displays billing schedule.\n2.1 System displays manual payment modal.\n3.1 System verifies pre-generated cycle row exists for the specified month.\n3.2 System updates monthly_rent_records.status to 'paid', sets payment_method = 'Direct Bank Transfer / Cash', records verified_at = now(), and saves landlord notes.\n3.3 System dispatches in-app notification (payment_verified) to student.\n3.4 System displays confirmation: 'Tenant marked as PAID for [month] successfully.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Cycle is already marked as paid. System displays notice: 'Rent for [month] has already been recorded as paid.'\n3.2 No active billing cycle found for the specified month. System displays error message.",
                'inc': 'Not Applicable',
                'notes': 'Handled via RentLedgerController::manualMarkAsPaid. Bound strictly to existing pre-generated cycle rows; writes verified_at timestamp.'
            },
            {
                'id': 'UC019.4',
                'name': 'Revert Payment Status',
                'heading': '3.2.19.4   UC019.4: Revert Payment Status',
                'actor': 'Landlord',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '25 September 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the Landlord to reset an erroneously verified billing cycle back to unpaid status for accounting correction.',
                'pre': '1. Landlord is authenticated.\n2. Target cycle currently has paid status.',
                'post': 'Cycle status in monthly_rent_records is reset to unpaid; verified_at timestamp is cleared to null; ledger balance is adjusted.',
                'priority': 'Low',
                'freq': 'Low  -  exception handling for bookkeeping or verification errors.',
                'normal_actor': "1. Landlord navigates to Rent Ledger.\n2. Landlord selects a verified Paid cycle and clicks Revert Status.",
                'normal_sys': "1.1 System displays billing schedule.\n2.1 System verifies property ownership.\n2.2 System updates cycle status to 'unpaid' and clears verified_at to null.\n2.3 System recalculates ledger balance.\n2.4 System displays confirmation: 'Rent status for [month] has been reset to UNPAID.'",
                'alt': 'Not Applicable',
                'exc': "2.1 Cycle is not owned by landlord's property. System returns HTTP 403 Forbidden.",
                'inc': 'Not Applicable',
                'notes': 'Handled via RentLedgerController::markAsUnpaid. The action does not require or validate an error reason in the form; it performs a direct status reset to unpaid for bookkeeping correction without altering external bank accounts.'
            }
        ]
    },
    'UC024': {
        'parent': {
            'id': 'UC024',
            'name': 'Manage Notifications',
            'heading': '3.2.24   UC024: Manage Notifications',
            'actor': 'Student, Landlord, URHP Admin',
            'created_by': 'Muhammad Ikmal Bin Russli',
            'updated_by': 'Muhammad Ikmal Bin Russli',
            'date_created': '08 October 2026',
            'date_updated': '24 November 2026',
            'desc': 'Allows authenticated system users to manage personal alerts and notification delivery. This use case covers viewing and reading in-app notification alerts, and configuring notification delivery preferences, which are described in UC024.1 and UC024.2.',
            'pre': 'The actor is authenticated and logged into the system.',
            'post': 'In-app notification alerts are displayed or marked as read; notification delivery preferences are updated in the database.',
            'priority': 'Medium',
            'freq': 'Frequent  -  regular user interaction with platform alerts.',
            'normal_actor': 'Not applicable',
            'normal_sys': 'Not applicable',
            'alt': 'Not applicable',
            'exc': 'Not applicable',
            'inc': 'Not applicable',
            'notes': '• Mandatory in-app notifications are generated for all qualifying business events.\n• Email notifications are optional secondary copies governed by user delivery preferences.\n• Marking alerts as read does not alter notification delivery preferences.'
        },
        'children': [
            {
                'id': 'UC024.1',
                'name': 'View Notifications',
                'heading': '3.2.24.1   UC024.1: View Notifications',
                'actor': 'Student, Landlord, URHP Admin',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '08 October 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the user to inspect in-app notification alerts, view message summaries, and mark individual alerts or all alerts as read.',
                'pre': '1. User is authenticated and logged in.',
                'post': 'Selected notification or all unread notifications are marked as read (read_at timestamp recorded); navigation unread counter badge is decremented or reset (No preference mutation).',
                'priority': 'Medium',
                'freq': 'High  -  daily platform monitoring.',
                'normal_actor': "1. User clicks notification bell icon in navigation header.\n2. User inspects list of notification alerts.\n3. User clicks on a specific notification alert.",
                'normal_sys': "1.1 System retrieves notifications from notifications table for the authenticated user.\n1.2 System displays dropdown showing unread count and latest alerts.\n2.1 System displays alert titles, summaries, and relative timestamps.\n3.1 System updates notification record in database setting read_at = now().\n3.2 System decrements unread counter badge in navigation bar.\n3.3 System redirects user to relevant contextual view (such as Tenancy Agreement or Rent Ledger).",
                'alt': "A1: Mark All as Read: User clicks 'Mark All as Read'; system updates all unread notifications for the user to read status and resets badge counter to 0.\nA2: Empty Notification List: User opens bell with zero notifications; system displays: 'No notifications available.'",
                'exc': "3.1 Notification record not found. System displays notice: 'Notification is no longer available.'",
                'inc': 'Not Applicable',
                'notes': 'Handled via notification-bell.blade.php and NotificationController::markAsRead / markAllRead.'
            },
            {
                'id': 'UC024.2',
                'name': 'Configure Notifications',
                'heading': '3.2.24.2   UC024.2: Configure Notifications',
                'actor': 'Student, Landlord, URHP Admin',
                'created_by': 'Muhammad Ikmal Bin Russli',
                'updated_by': 'Muhammad Ikmal Bin Russli',
                'date_created': '08 October 2026',
                'date_updated': '24 November 2026',
                'desc': 'Allows the user to configure notification delivery preferences, enabling or disabling optional email notifications for specific event types while retaining mandatory in-app alerts.',
                'pre': '1. User is authenticated and logged in.\n2. User has an active profile.',
                'post': 'Notification preference flags (wantsEmailFor()) are saved in the database.',
                'priority': 'Low',
                'freq': 'Low  -  initial setup or occasional preference modification.',
                'normal_actor': "1. User navigates to Notification Preferences in Profile Settings.\n2. User toggles optional email checkboxes for specific business events (e.g. applications, chat messages, ledger verification).\n3. User selects Save Preferences.",
                'normal_sys': "1.1 System displays current notification delivery preference toggles.\n2.1 System reflects selected toggle states in UI.\n3.1 System validates and saves preference flags in user settings in database.\n3.2 System displays confirmation: 'Notification preferences saved successfully.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Network failure or session expiry. System displays: 'Failed to save preferences. Please sign in again.'",
                'inc': 'Not Applicable',
                'notes': 'Handled via NotificationController::preferences and updatePreferences. In-app notifications remain mandatory regardless of email preferences.'
            }
        ]
    }
}

def set_cell_text(cell, text):
    cell.text = text
    for p in cell.paragraphs:
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(2)
        p.paragraph_format.line_spacing = 1.0

def populate_header_table(tbl, uc_data):
    set_cell_text(tbl.rows[0].cells[1], uc_data['id'])
    set_cell_text(tbl.rows[1].cells[1], uc_data['name'])
    set_cell_text(tbl.rows[2].cells[1], uc_data['created_by'])
    set_cell_text(tbl.rows[2].cells[3], uc_data['updated_by'])
    set_cell_text(tbl.rows[3].cells[1], uc_data['date_created'])
    set_cell_text(tbl.rows[3].cells[3], uc_data['date_updated'])

def populate_body_table(tbl, uc_data, is_parent=False):
    set_cell_text(tbl.rows[0].cells[1], uc_data['actor'])
    set_cell_text(tbl.rows[1].cells[1], uc_data['desc'])
    set_cell_text(tbl.rows[2].cells[1], uc_data['pre'])
    set_cell_text(tbl.rows[3].cells[1], uc_data['post'])
    set_cell_text(tbl.rows[4].cells[1], uc_data['priority'])
    set_cell_text(tbl.rows[5].cells[1], uc_data['freq'])

    if is_parent:
        set_cell_text(tbl.rows[6].cells[1], 'Not applicable')
        if len(tbl.rows[6].cells) > 2:
            set_cell_text(tbl.rows[6].cells[2], 'Not applicable')
        set_cell_text(tbl.rows[7].cells[1], 'Not applicable')
        if len(tbl.rows[7].cells) > 2:
            set_cell_text(tbl.rows[7].cells[2], 'Not applicable')
    else:
        set_cell_text(tbl.rows[6].cells[1], 'Actor Action')
        set_cell_text(tbl.rows[6].cells[2], 'System Response')
        set_cell_text(tbl.rows[7].cells[1], uc_data['normal_actor'])
        set_cell_text(tbl.rows[7].cells[2], uc_data['normal_sys'])

    set_cell_text(tbl.rows[8].cells[1], uc_data['alt'])
    set_cell_text(tbl.rows[9].cells[1], uc_data['exc'])
    set_cell_text(tbl.rows[10].cells[1], uc_data['inc'])
    set_cell_text(tbl.rows[11].cells[1], uc_data['notes'])

def build_round10_docx():
    # Load from base document
    # If docs/SRS/SRS_Pyxis_Final V2.docx has 58 tables, load it; otherwise load from updated
    import os
    base_file = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    doc = docx.Document(base_file)

    # 1. Update Cover Page Version and Date
    # P10 is ' \nVersion:', P11 is '1.0'
    for i, p in enumerate(doc.paragraphs[:20]):
        if p.text.strip() == '1.0':
            p.text = '1.1'
        if 'Date:' in p.text:
            p.text = 'Date: 24 November 2026'

    # Also check if there's any version paragraph
    for p in doc.paragraphs[:15]:
        if 'Document Version:' in p.text:
            p.text = 'Document Version: 1.1'
        if 'Date: 23 November 2026' in p.text:
            p.text = 'Date: 24 November 2026'

    # 2. Update Table 0 Revision History
    t0 = doc.tables[0]
    # Check if 1.1 already exists in t0
    has_1_1 = any(r.cells[0].text.strip() == '1.1' for r in t0.rows)
    if not has_1_1:
        r_new = t0.add_row()
        r_new.cells[0].text = '1.1'
        r_new.cells[1].text = 'Muhammad Ikmal Bin Russli'
        r_new.cells[2].text = 'Structured umbrella use cases (UC010, UC012, UC019, UC024) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments.'
        r_new.cells[3].text = '24 November 2026'
    else:
        for r in t0.rows:
            if r.cells[0].text.strip() == '1.1':
                r.cells[2].text = 'Structured umbrella use cases (UC010, UC012, UC019, UC024) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments.'
                r.cells[3].text = '24 November 2026'

    # If base_file has 58 tables, perform the expansion!
    if len(doc.tables) == 58:
        table_map = {}
        for i, t in enumerate(doc.tables):
            # Check row 0 cell 1 for exact parent ID
            if len(t.rows) > 0 and len(t.rows[0].cells) > 1:
                val = t.rows[0].cells[1].text.strip()
                if val in ['UC010', 'UC012', 'UC019', 'UC024']:
                    table_map[val] = (i, i+1)

        print('Exact table map found:', table_map)

        for ucid in ['UC024', 'UC019', 'UC012', 'UC010']:
            h_idx, b_idx = table_map[ucid]
            header_tbl = doc.tables[h_idx]
            body_tbl = doc.tables[b_idx]
            uc_conf = DATA[ucid]

            populate_header_table(header_tbl, uc_conf['parent'])
            populate_body_table(body_tbl, uc_conf['parent'], is_parent=True)

            parent_tbl_elem = header_tbl._element
            p_prev = parent_tbl_elem.getprevious()
            while p_prev is not None and not p_prev.tag.endswith('p'):
                p_prev = p_prev.getprevious()
            if p_prev is not None:
                p_obj = docx.text.paragraph.Paragraph(p_prev, doc)
                p_obj.text = uc_conf['parent']['heading']
                if p_obj.runs:
                    p_obj.runs[0].bold = True

            current_anchor = body_tbl._element
            for child in uc_conf['children']:
                blank_p = doc.add_paragraph()._element
                current_anchor.addnext(blank_p)
                current_anchor = blank_p

                child_p = doc.add_paragraph()
                run = child_p.add_run(child['heading'])
                run.bold = True
                child_p_elem = child_p._element
                current_anchor.addnext(child_p_elem)
                current_anchor = child_p_elem

                child_h_elem = deepcopy(header_tbl._element)
                child_h_tbl = Table(child_h_elem, doc)
                populate_header_table(child_h_tbl, child)
                current_anchor.addnext(child_h_elem)
                current_anchor = child_h_elem

                mid_blank_p = doc.add_paragraph()._element
                current_anchor.addnext(mid_blank_p)
                current_anchor = mid_blank_p

                child_b_elem = deepcopy(body_tbl._element)
                child_b_tbl = Table(child_b_elem, doc)
                populate_body_table(child_b_tbl, child, is_parent=False)
                current_anchor.addnext(child_b_elem)
                current_anchor = child_b_elem

    # Update summary Table 3
    t3 = doc.tables[3]
    for r in t3.rows:
        ucid_cell = r.cells[1].text.strip()
        if ucid_cell == 'UC010':
            r.cells[2].text = 'Maintain Room Inventory'
            r.cells[4].text = 'Manages individual room units: auto-generating slots, adding custom rooms, assigning occupants, and concluding tenancies while preserving financial records (UC010.1 to UC010.4).'
        elif ucid_cell == 'UC012':
            r.cells[2].text = 'Manage Landlord Accounts'
            r.cells[4].text = 'Provides administrative oversight: audits landlord directory, suspends non-compliant accounts with mandatory audit reasons, and reinstates access (UC012.1 to UC012.3).'
        elif ucid_cell == 'UC019':
            r.cells[2].text = 'Manage Rent Ledger'
            r.cells[4].text = 'Manages monthly rent reconciliation: views billing schedule, verifies payment receipts, records external payments, and reverts payment status (UC019.1 to UC019.4).'
        elif ucid_cell == 'UC024':
            r.cells[2].text = 'Manage Notifications'
            r.cells[4].text = 'Manages notification alerts: views and marks alerts as read, and configures email delivery preferences (UC024.1 to UC024.2).'

    out_path = 'docs/SRS/SRS_Pyxis_Final_V2_Updated.docx'
    doc.save(out_path)
    print(f'Successfully built Round 10 {out_path}!')

    target_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    try:
        shutil.copy2(out_path, target_path)
        print(f'Successfully overwritten {target_path}!')
    except PermissionError:
        print(f'NOTE: {target_path} is still locked by Word. {out_path} is saved and ready.')

if __name__ == '__main__':
    build_round10_docx()
