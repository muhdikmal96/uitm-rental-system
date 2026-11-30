"""
Script to update docs/SRS/SRS_Pyxis_Final V2.docx with hierarchical Parent + Child Use Case Description tables
following the approved CS266 DSMS (Iman) standard.
Total tables in Section 3.2: 22 standard + 4 parent + 13 child = 39 use case specifications (78 tables total including headers).
"""

import docx
from copy import deepcopy
from docx.table import Table
from docx.shared import Pt

# Data definitions for the 4 Umbrella Use Cases and their Children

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
                'desc': 'Allows the Landlord to add a new room unit with room name and capacity to property room inventory.',
                'pre': '1. The Landlord is authenticated and logged in.\n2. The target property exists and is owned by the authenticated Landlord.',
                'post': 'The new room record is created in property_rooms with active status, and property total capacity and vacancy are updated.',
                'priority': 'High',
                'freq': 'Low  -  during initial property listing setup or room re-configuration.',
                'normal_actor': "1. Landlord selects Room Inventory tab of an owned property.\n2. Landlord selects Add Custom Room.\n3. Landlord enters Room Name and Capacity (minimum 1), then selects Save.",
                'normal_sys': "1.1 System displays room inventory management view.\n2.1 System displays room creation form modal.\n3.1 System validates that room name is provided and capacity is an integer >= 1.\n3.2 System saves room record in property_rooms associated with the property ID.\n3.3 System recalculates total property capacity and vacancy.\n3.4 System displays confirmation: 'Room created successfully.'",
                'alt': "A1: Auto-Generate Rooms: Landlord selects 'Auto-Generate Rooms' specifying number of rooms; system automatically generates numbered room slots based on property room count.",
                'exc': "3.1 Room name is empty or capacity is less than 1. System displays validation message: 'Please provide a valid room name and positive capacity.'\n3.2 Property total room count exceeds declared property capacity. System displays error message.",
                'inc': 'Not Applicable',
                'notes': 'In accordance with controller reality (RoomManagementController::storeRoom), input fields are room name and capacity. Room rent and gender rules inherit from property settings.'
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
                'desc': 'Allows the Landlord to manually allocate a student tenant to an available room slot adhering to room capacity constraints.',
                'pre': '1. The Landlord is authenticated and owns the property.\n2. Selected room has available vacancy (active occupants < capacity).',
                'post': 'A new room_tenants record is created with active status; available room vacancy is decremented; property vacancy counter is refreshed.',
                'priority': 'Medium',
                'freq': 'Occasional  -  for manual student allocations or walk-in arrangements.',
                'normal_actor': "1. Landlord selects Room Inventory tab.\n2. Landlord clicks Assign Tenant on a target room with available vacancy.\n3. Landlord enters student tenant details (Student Name, Student ID / Email) and confirms assignment.",
                'normal_sys': "1.1 System displays configured rooms and vacancy counters.\n2.1 System displays manual tenant assignment modal.\n3.1 System verifies room has available capacity.\n3.2 System creates active occupancy row in room_tenants.\n3.3 System decrements available room vacancy by 1.\n3.4 System displays confirmation: 'Tenant assigned to room successfully.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Room has zero vacancy. System displays error: 'Cannot assign tenant: room is at full capacity.'\n3.2 Required student details are missing. System prompts: 'Please provide valid student identification.'",
                'inc': 'Not Applicable',
                'notes': 'Manual tenant assignment represents direct offline allocation. It is explicitly distinguished from formal lease-activated tenancies created through formal application deposit verification (UC016).'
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
                'desc': 'Allows the Landlord to conclude an active room occupancy upon lease completion or departure, freeing room vacancy while permanently preserving rent ledger records and financial audit trails.',
                'pre': '1. The Landlord is authenticated and owns the property.\n2. Selected tenant has an active tenancy record (status = active) in room_tenants.',
                'post': 'Tenancy record in room_tenants transitions to concluded status and records concluded_at timestamp; all associated rent records and payment slips are preserved; room vacancy is incremented.',
                'priority': 'Medium',
                'freq': 'Occasional  -  at the end of semester or upon contract completion.',
                'normal_actor': "1. Landlord navigates to Room Inventory tab.\n2. Landlord selects Conclude Tenancy for an active occupant.\n3. Landlord confirms tenancy conclusion in the confirmation dialog.",
                'normal_sys': "1.1 System displays room inventory and active occupant list.\n2.1 System displays confirmation modal reminding landlord that financial history will be preserved.\n3.1 System updates room_tenants.status to 'concluded' and records current timestamp in concluded_at.\n3.2 System retains all corresponding monthly_rent_records and payment receipts intact for financial audit trail.\n3.3 System increments room available vacancy by 1.\n3.4 System displays confirmation: 'Tenancy concluded successfully. Room vacancy updated.'",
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
                'desc': 'Allows the URHP Admin to view, filter, and inspect the registered landlord directory, account statuses, and verification badges.',
                'pre': '1. URHP Admin is authenticated and logged in.\n2. At least one landlord account exists in the system.',
                'post': 'Registered landlord directory, contact details, verification statuses, and property portfolios are displayed (View-only; no database records altered).',
                'priority': 'Medium',
                'freq': 'Frequent  -  regular administrative moderation and registry oversight.',
                'normal_actor': "1. Admin navigates to Landlord Directory section in Admin Portal.\n2. Admin filters by account status (Active, Suspended, All) or verification status.\n3. Admin selects a specific landlord to inspect details.",
                'normal_sys': "1.1 System retrieves registered landlords from users where role = 'landlord'.\n1.2 System displays landlord table with Name, Email, Phone, Status badge, and Owned Property count.\n2.1 System displays matching filtered landlord records.\n3.1 System displays detailed landlord profile modal with identity verification history and listed properties.",
                'alt': 'Not Applicable',
                'exc': "2.1 No landlords match the filter criteria. System displays: 'No landlord records found matching criteria.'",
                'inc': 'Not Applicable',
                'notes': 'View-only inspection scenario. Conforms to audit requirement that browsing directory does not mutate account status.'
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
                'normal_sys': "1.1 System displays account suspension confirmation modal.\n2.1 System enables submission control upon text entry.\n3.1 System validates suspension reason is non-empty.\n3.2 System updates landlord users.status to 'suspended' and sets suspension_reason and suspended_at.\n3.3 System logs audit entry in landlord_audit_logs capturing admin ID, landlord ID, action ('suspend'), and reason.\n3.4 System withdraws landlord's properties from active student search directory.\n3.5 System displays confirmation: 'Landlord account suspended successfully.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Suspension reason is blank. System displays validation message: 'Suspension reason is required.'\n3.2 Landlord is already suspended. System displays notice: 'Landlord account is already suspended.'",
                'inc': 'Not Applicable',
                'notes': 'Ensures immediate platform safety by preventing non-compliant landlords from taking new tenancies while preserving existing lease records.'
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
                'normal_actor': "1. Admin locates suspended landlord in Landlord Directory and selects Reinstate.\n2. Admin reviews reinstatement terms and selects Confirm Reinstatement.",
                'normal_sys': "1.1 System displays reinstatement confirmation modal.\n2.1 System updates landlord users.status to 'active', and clears suspension_reason and suspended_at.\n2.2 System logs audit record in landlord_audit_logs with action 'reinstate'.\n2.3 System restores discoverability of landlord's verified listings in the student directory.\n2.4 System displays confirmation: 'Landlord account reinstated successfully.'",
                'alt': 'Not Applicable',
                'exc': "2.1 Landlord is not suspended. System displays notice: 'Landlord account is already active.'",
                'inc': 'Not Applicable',
                'notes': 'Audit trail in landlord_audit_logs is immutable; historic suspension events remain preserved for institutional records.'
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
            'post': 'Rent ledger cycles in monthly_rent_records are displayed, verified as paid, rejected, recorded from external payments, or reverted; tenant payment balances are refreshed.',
            'priority': 'High',
            'freq': 'Frequent  -  regular monthly rent reconciliation and audit.',
            'normal_actor': 'Not applicable',
            'normal_sys': 'Not applicable',
            'alt': 'Not applicable',
            'exc': 'Not applicable',
            'inc': 'Not applicable',
            'notes': '• Billing cycles (6 or 12 periods) are pre-generated upon initial tenancy deposit verification.\n• Continuous rent is mandatory throughout the tenancy term including semester breaks.\n• Reverting a payment status corrects accounting discrepancies without altering external bank accounts.'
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
                'post': 'Monthly billing cycles, status badges (Paid, Pending Verification, Pending, Overdue), and uploaded slip links are displayed (View-only; no database records altered).',
                'priority': 'High',
                'freq': 'High  -  regular payment tracking.',
                'normal_actor': "1. Landlord navigates to Rent Ledger section of an owned property.\n2. Landlord selects an active student tenancy.\n3. Landlord inspects the 6- or 12-month billing schedule.",
                'normal_sys': "1.1 System queries active tenancies for landlord's properties.\n2.1 System retrieves all pre-generated monthly_rent_records for the tenancy.\n3.1 System displays monthly schedule showing Billing Month, Due Date, Amount Due, Status Badge, and Receipt link if submitted.",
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
                'desc': 'Allows the Landlord to audit a student-submitted monthly rent transfer slip against an existing billing cycle and mark it as Paid or Reject it with feedback.',
                'pre': '1. Landlord is authenticated.\n2. Target billing cycle has status Pending Verification with an uploaded student payment slip (receipt_path).',
                'post': 'The billing cycle in monthly_rent_records is updated to Paid (with verification timestamp) or reset to Pending with rejection reason; in-app notification is sent to student.',
                'priority': 'High',
                'freq': 'Frequent  -  monthly payment verification workflow.',
                'normal_actor': "1. Landlord opens Rent Ledger and selects a cycle with status Pending Verification.\n2. Landlord audits uploaded slip image, payment date, and transfer amount.\n3. Landlord selects Verify Payment and confirms.",
                'normal_sys': "1.1 System displays uploaded receipt image and payment audit modal.\n2.1 System enables verification action buttons.\n3.1 System updates monthly_rent_records.status to 'Paid' and records verified_at timestamp.\n3.2 System recalculates outstanding ledger balance.\n3.3 System dispatches in-app notification to student.\n3.4 System displays confirmation: 'Monthly rent verified successfully.'",
                'alt': "A1: Reject Payment Receipt: Landlord selects 'Reject Slip', enters rejection reason, and confirms; system resets status to 'Pending' with feedback and alerts student to resubmit via UC018.",
                'exc': "3.1 Cycle is not in pending verification status. System displays error message.\n3.2 Target record does not belong to landlord's property. System returns HTTP 403 Forbidden.",
                'inc': 'Not Applicable',
                'notes': 'Direct execution via RentLedgerController::markAsPaid / rejectSlip.'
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
                'pre': '1. Landlord is authenticated.\n2. Target billing cycle belongs to active tenancy and is currently Pending or Overdue.',
                'post': 'Cycle in monthly_rent_records is updated to Paid with payment method notation (Cash / Direct Bank Transfer); outstanding balance is refreshed.',
                'priority': 'Medium',
                'freq': 'Occasional  -  for students paying via cash or direct physical handover.',
                'normal_actor': "1. Landlord opens Rent Ledger for an active tenancy.\n2. Landlord clicks Record Manual Payment on a pending billing cycle.\n3. Landlord enters payment notes and confirms recording.",
                'normal_sys': "1.1 System displays billing schedule.\n2.1 System displays manual payment modal.\n3.1 System validates target cycle is unpaid.\n3.2 System updates monthly_rent_records.status to 'Paid' and sets paid_at timestamp.\n3.3 System decrements outstanding arrears balance.\n3.4 System displays confirmation: 'Manual payment recorded successfully.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Cycle is already marked as Paid. System displays: 'Selected billing cycle is already recorded as paid.'\n3.2 Selected cycle is outside active tenancy dates. System rejects action.",
                'inc': 'Not Applicable',
                'notes': 'Handled via RentLedgerController::manualMarkAsPaid. Bound strictly to existing pre-generated cycle rows.'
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
                'desc': 'Allows the Landlord to reset an erroneously verified billing cycle back to Pending Verification or Unpaid status for re-audit.',
                'pre': '1. Landlord is authenticated.\n2. Target cycle currently has Paid status.',
                'post': 'Cycle status in monthly_rent_records is reset to Pending Verification (if slip exists) or Pending; outstanding ledger balance is adjusted.',
                'priority': 'Low',
                'freq': 'Low  -  exception handling for bookkeeping or verification errors.',
                'normal_actor': "1. Landlord navigates to Rent Ledger.\n2. Landlord selects a verified Paid cycle and clicks Revert Status.\n3. Landlord enters error reason and confirms status reversal.",
                'normal_sys': "1.1 System displays billing schedule.\n2.1 System displays revert verification modal.\n3.1 System validates landlord ownership.\n3.2 System updates cycle status to 'Pending Verification' (or 'Pending') and clears verified_at.\n3.3 System updates ledger balance.\n3.4 System displays confirmation: 'Payment status reverted for re-audit.'",
                'alt': 'Not Applicable',
                'exc': "3.1 Cycle is already unpaid. System displays error message.\n3.2 Reason is missing. System prompts for confirmation note.",
                'inc': 'Not Applicable',
                'notes': 'Ledger reconciliation adjustment only; does not perform or trigger external bank refund transactions.'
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
    # Ensure standard formatting
    for p in cell.paragraphs:
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(2)
        p.paragraph_format.line_spacing = 1.0

def populate_header_table(tbl, uc_data):
    # Row 0: Use Case ID
    set_cell_text(tbl.rows[0].cells[1], uc_data['id'])
    # Row 1: Use Case Name
    set_cell_text(tbl.rows[1].cells[1], uc_data['name'])
    # Row 2: Created By / Last Updated By
    set_cell_text(tbl.rows[2].cells[1], uc_data['created_by'])
    set_cell_text(tbl.rows[2].cells[3], uc_data['updated_by'])
    # Row 3: Date Created / Date Last Updated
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

def main():
    doc = docx.Document('docs/SRS/SRS_Pyxis_Final V2.docx')
    body = doc._body._element

    # Find the tables for UC010, UC012, UC019, UC024
    table_map = {}
    for i, t in enumerate(doc.tables):
        first_row_text = ' '.join([c.text.strip() for c in t.rows[0].cells])
        for ucid in ['UC010', 'UC012', 'UC019', 'UC024']:
            if f'Use Case ID: {ucid}' in first_row_text or f'Use Case ID:\n{ucid}' in first_row_text or f'Use Case ID: {ucid} {ucid}' in first_row_text:
                table_map[ucid] = (i, i+1) # (header_table_idx, body_table_idx)
                break

    print('Identified umbrella table indices:', table_map)

    # Process in reverse order so inserting elements does not shift preceding target indices!
    for ucid in ['UC024', 'UC019', 'UC012', 'UC010']:
        h_idx, b_idx = table_map[ucid]
        header_tbl = doc.tables[h_idx]
        body_tbl = doc.tables[b_idx]
        uc_conf = DATA[ucid]

        # 1. Update Parent tables
        populate_header_table(header_tbl, uc_conf['parent'])
        populate_body_table(body_tbl, uc_conf['parent'], is_parent=True)

        # Update parent heading paragraph preceding header_tbl
        parent_tbl_elem = header_tbl._element
        p_prev = parent_tbl_elem.getprevious()
        while p_prev is not None and not p_prev.tag.endswith('p'):
            p_prev = p_prev.getprevious()
        if p_prev is not None:
            p_obj = docx.text.paragraph.Paragraph(p_prev, doc)
            p_obj.text = uc_conf['parent']['heading']
            if p_obj.runs:
                p_obj.runs[0].bold = True

        # 2. Insert child sections immediately after body_tbl
        current_anchor = body_tbl._element

        for child in uc_conf['children']:
            # A. Blank paragraph spacer
            blank_p = doc.add_paragraph()._element
            current_anchor.addnext(blank_p)
            current_anchor = blank_p

            # B. Heading paragraph for child
            child_p = doc.add_paragraph()
            run = child_p.add_run(child['heading'])
            run.bold = True
            child_p_elem = child_p._element
            current_anchor.addnext(child_p_elem)
            current_anchor = child_p_elem

            # C. Child Header Table (cloned from header_tbl)
            child_h_elem = deepcopy(header_tbl._element)
            child_h_tbl = Table(child_h_elem, doc)
            populate_header_table(child_h_tbl, child)
            current_anchor.addnext(child_h_elem)
            current_anchor = child_h_elem

            # D. Blank paragraph between header and body table
            mid_blank_p = doc.add_paragraph()._element
            current_anchor.addnext(mid_blank_p)
            current_anchor = mid_blank_p

            # E. Child Body Table (cloned from body_tbl)
            child_b_elem = deepcopy(body_tbl._element)
            child_b_tbl = Table(child_b_elem, doc)
            populate_body_table(child_b_tbl, child, is_parent=False)
            current_anchor.addnext(child_b_elem)
            current_anchor = child_b_elem

        print(f'Successfully updated {ucid} parent and inserted {len(uc_conf["children"])} children!')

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

    # Update Revision Table 0
    t0 = doc.tables[0]
    # Add new revision row or update latest row
    new_row = t0.add_row()
    new_row.cells[0].text = '1.1'
    new_row.cells[1].text = 'Muhammad Ikmal Bin Russli'
    new_row.cells[2].text = 'Structured umbrella use cases (UC010, UC012, UC019, UC024) into hierarchical parent and child specifications per approved CS266 DSMS standard.'
    new_row.cells[3].text = '24 November 2026'

    out_path = 'docs/SRS/SRS_Pyxis_Final_V2_Updated.docx'
    doc.save(out_path)
    print(f'Successfully saved updated {out_path}!')

    target_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    import shutil
    try:
        shutil.copy2(out_path, target_path)
        print(f'Successfully copied to {target_path}!')
    except PermissionError:
        print(f'NOTE: {target_path} is currently locked by Word. Created {out_path} ready to replace once Word is closed.')

if __name__ == '__main__':
    main()
