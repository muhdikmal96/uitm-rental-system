import docx
from docx.shared import Pt, RGBColor
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls
import copy
import re

def update_cell_text(cell, text, bold=False, italic=False, font_size=11, color=(0x1E, 0x29, 0x3B)):
    cell.text = text
    p = cell.paragraphs[0]
    p.paragraph_format.line_spacing = 1.15
    p.paragraph_format.space_after = Pt(2)
    p.paragraph_format.space_before = Pt(2)
    for r in p.runs:
        r.font.name = 'Arial'
        r.font.size = Pt(font_size)
        r.font.bold = bold
        r.font.italic = italic
        r.font.color.rgb = RGBColor(*color)

def update_srs_v2():
    doc_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    print(f"Loading {doc_path}...")
    doc = docx.Document(doc_path)
    
    # -------------------------------------------------------------
    # 1. Cover Page Version & Date
    # -------------------------------------------------------------
    p3 = doc.paragraphs[3]
    if "Document Version: 4.0" in p3.text:
        p3.text = p3.text.replace("Document Version: 4.0", "Document Version: 5.0")
        p3.text = p3.text.replace("Date: 14 November 2026", "Date: 23 November 2026")
        print("[1/7] Cover page updated to Version 5.0 (23 November 2026)")
    else:
        print("[1/7] Cover page already has updated version or text format differs.")

    # -------------------------------------------------------------
    # 2. Revisions Table (Table 0)
    # -------------------------------------------------------------
    t0 = doc.tables[0]
    has_v5 = any("5.0" in r.cells[0].text for r in t0.rows)
    if not has_v5:
        r5 = t0.add_row()
        update_cell_text(r5.cells[0], "5.0", bold=True)
        update_cell_text(r5.cells[1], "Muhammad Ikmal Bin Russli")
        update_cell_text(r5.cells[2], "ISE screening and faculty alignment: consolidated use case register to 26 canonical use cases (UC001-UC026), extracted UC025 Send Verification Code (<<include>> by UC001), separated UC026 Submit Deposit Receipt from UC016 Verify Deposit, refactored UC008 to Archive Listing with safe restore, refactored UC012 to Manage Landlord Accounts (admin suspension/reinstatement), updated UC013 for fixed 6/12-month tenancy duration and continuous holiday rent policy, aligned UC015 to Accept Tenancy Agreement, and updated Master Use Case Diagram to zero-collision 2-column layout.")
        update_cell_text(r5.cells[3], "23/11/2026")
        print("[2/7] Version 5.0 row added to Table 0 (Revisions)")
    else:
        print("[2/7] Table 0 already contains Version 5.0")

    # -------------------------------------------------------------
    # 3. Tabular Summary (Table 3)
    # -------------------------------------------------------------
    t3 = doc.tables[3]
    # Row 8: UC008
    update_cell_text(t3.rows[8].cells[2], "Archive Listing")
    update_cell_text(t3.rows[8].cells[3], "Landlord, URHP Admin")
    update_cell_text(t3.rows[8].cells[4], "Withdraws property listing from active public directory without deleting records; supports reversible restoration.")

    # Row 12: UC012
    update_cell_text(t3.rows[12].cells[2], "Manage Landlord Accounts")
    update_cell_text(t3.rows[12].cells[3], "URHP Admin")
    update_cell_text(t3.rows[12].cells[4], "Provides administrative governance: inspects landlord directory, suspends non-compliant landlord accounts with mandatory audit reasons, and reinstates access under administrative authority.")

    # Row 13: UC013
    update_cell_text(t3.rows[13].cells[2], "Submit Tenancy Application")
    update_cell_text(t3.rows[13].cells[3], "Student")
    update_cell_text(t3.rows[13].cells[4], "Enables a student to apply for room tenancy selecting a fixed 6-month or 12-month lease duration with server-derived check-out date and continuous holiday rent acknowledgement.")

    # Row 15: UC015
    update_cell_text(t3.rows[15].cells[2], "Accept Tenancy Agreement")
    update_cell_text(t3.rows[15].cells[3], "Student")
    update_cell_text(t3.rows[15].cells[4], "Enables an approved student applicant to review tenancy terms, rules, and continuous rent policy, and formally record digital acceptance of agreement terms.")

    # Row 16: UC016
    update_cell_text(t3.rows[16].cells[2], "Verify Deposit")
    update_cell_text(t3.rows[16].cells[3], "Landlord")
    update_cell_text(t3.rows[16].cells[4], "Enables landlord to audit and verify student's submitted security deposit payment slip, transitioning tenancy to Active and initializing pre-generated lease billing cycles.")

    # Rows 25 & 26 (UC025 and UC026)
    has_uc25 = any("UC025" in r.cells[1].text for r in t3.rows)
    if not has_uc25:
        r25 = t3.add_row()
        update_cell_text(r25.cells[0], "25")
        update_cell_text(r25.cells[1], "UC025", bold=True)
        update_cell_text(r25.cells[2], "Send Verification Code")
        update_cell_text(r25.cells[3], "Landlord (via UC001 <<include>>)")
        update_cell_text(r25.cells[4], "Generates and dispatches a secure 6-digit One-Time Password (OTP) verification email for landlord account registration.")

        r26 = t3.add_row()
        update_cell_text(r26.cells[0], "26")
        update_cell_text(r26.cells[1], "UC026", bold=True)
        update_cell_text(r26.cells[2], "Submit Deposit Receipt")
        update_cell_text(r26.cells[3], "Student")
        update_cell_text(r26.cells[4], "Enables an approved student applicant who has accepted digital agreement terms to upload proof of security deposit bank transfer to await landlord verification.")
        print("[3/7] Table 3 (Tabular Summary) updated with UC008, UC012, UC013, UC015, UC016, and appended UC025, UC026")
    else:
        print("[3/7] Table 3 already contains UC025/UC026")

    # -------------------------------------------------------------
    # 4. Master Use Case Diagram in Paragraph 138
    # -------------------------------------------------------------
    with open('docs/diagrams/uitm_use_case.png', 'rb') as f:
        img_bytes = f.read()

    part = doc.part.related_parts['rId10']
    part._blob = img_bytes

    p138 = doc.paragraphs[138]
    xml_str = p138._p.xml
    # Replace cx="4422363" cy="7132319" with cx="5486400" cy="5302292"
    if 'cx="4422363"' in xml_str:
        xml_str = xml_str.replace('cx="4422363" cy="7132319"', 'cx="5486400" cy="5302292"')
        new_p = parse_xml(xml_str)
        p138._p.getparent().replace(p138._p, new_p)
        print("[4/7] Paragraph 138 Master Diagram replaced with zero-collision 2-column image (extent: 6.0 x 5.8 in)")
    else:
        print("[4/7] Master diagram blob replaced (extent already adjusted or different format)")

    # -------------------------------------------------------------
    # 5. Update Headings across Document
    # -------------------------------------------------------------
    heading_updates = {
        '3.2.8   UC008 Delete Rental Listing': '3.2.8   UC008 Archive Listing',
        '3.2.12   UC012 Audit Landlord Directory': '3.2.12   UC012 Manage Landlord Accounts',
        '3.2.13   UC013 Submit Room Tenancy Application': '3.2.13   UC013 Submit Tenancy Application',
        '3.2.15   UC015 Sign Digital Tenancy Agreement': '3.2.15   UC015 Accept Tenancy Agreement',
        '3.2.16   UC016 Manage Tenancy Deposit': '3.2.16   UC016 Verify Deposit',
        'UCD008   Delete Rental Listing': 'UCD008   Archive Listing',
        'UCD012   Audit Landlord Directory': 'UCD012   Manage Landlord Accounts',
        'UCD013   Submit Room Tenancy Application': 'UCD013   Submit Tenancy Application',
        'UCD015   Sign Digital Tenancy Agreement': 'UCD015   Accept Tenancy Agreement',
        'UCD016   Manage Tenancy Deposit': 'UCD016   Verify Deposit',
        'SSD008   Delete Rental Listing': 'SSD008   Archive Listing',
        'SSD012   Audit Landlord Directory': 'SSD012   Manage Landlord Accounts',
        'SSD013   Submit Room Tenancy Application': 'SSD013   Submit Tenancy Application',
        'SSD015   Sign Digital Tenancy Agreement': 'SSD015   Accept Tenancy Agreement',
        'SSD016   Manage Tenancy Deposit': 'SSD016   Verify Deposit',
    }

    count_h = 0
    for p in doc.paragraphs:
        txt = p.text.strip()
        if txt in heading_updates:
            target_txt = heading_updates[txt]
            p.text = target_txt
            # restore formatting
            if len(p.runs) > 0:
                p.runs[0].font.name = 'Arial'
                p.runs[0].font.bold = True
            count_h += 1
    print(f"[5/7] Synchronized {count_h} headings across document")

    # -------------------------------------------------------------
    # 6. Update Section 3.2 Detailed UC Tables
    # -------------------------------------------------------------
    # UC001 (Table 4 & 5)
    t4 = doc.tables[4]
    update_cell_text(t4.rows[3].cells[3], "23 November 2026")
    t5 = doc.tables[5]
    for r in t5.rows:
        if "Includes:" in r.cells[0].text:
            update_cell_text(r.cells[1], "UC025 Send Verification Code (compulsory One-Time Password dispatch for landlord email registration).")

    # UC008 (Table 18 & 19)
    t18 = doc.tables[18]
    update_cell_text(t18.rows[1].cells[1], "Archive Listing", bold=True)
    update_cell_text(t18.rows[3].cells[3], "23 November 2026")

    t19 = doc.tables[19]
    update_cell_text(t19.rows[0].cells[1], "Landlord, URHP Admin")
    update_cell_text(t19.rows[1].cells[1], "Allows a landlord or URHP Admin to archive an existing rental listing from the active directory without destructive deletion, withdrawing advertising while preserving historical records, or to safely restore an archived listing.")
    update_cell_text(t19.rows[2].cells[1], "The actor is authenticated with appropriate ownership or administrative moderation privileges.")
    update_cell_text(t19.rows[3].cells[1], "The property listing is archived (archived_at is timestamped) or restored (archived_at is cleared) in the database and its discoverability status is updated accordingly.")
    update_cell_text(t19.rows[4].cells[1], "Medium")
    update_cell_text(t19.rows[5].cells[1], "Occasional  -  when withdrawing or restoring property advertising.")
    update_cell_text(t19.rows[7].cells[1], "1. Navigates to the Landlord Properties dashboard.\n2. Selects 'Archive Listing' on the target property.\n3. Confirms archival in the confirmation prompt.")
    update_cell_text(t19.rows[7].cells[2], "1.1 Displays list of manageable property listings.\n2.1 Displays confirmation prompt informing that advertising will be withdrawn while historical tenancy and ledger records are preserved.\n3.1 Verifies that no active student tenancy contracts exist for the property.\n3.2 Updates archived_at timestamp in the database (Property::archive()).\n3.3 Filters property out from public student directory discovery scopes (scopeDiscoverable).\n3.4 Displays confirmation message: 'Listing archived successfully.'")
    update_cell_text(t19.rows[8].cells[1], "A1: Restore Archived Listing:\n1. Landlord locates listing under archived filter and clicks 'Restore Listing'.\n2. System verifies landlord identity and approval status remain valid.\n3. System resets archived_at to null (Property::restore()).\n4. System restores property visibility in the public directory.\n5. System displays confirmation: 'Listing restored successfully.'\n\nA2: Admin Moderation Archival: URHP Admin archives a non-compliant listing; system updates archived_at and dispatches explanatory notification to the landlord.")
    update_cell_text(t19.rows[9].cells[1], "E1: Active Tenancy Exists: If the property has active student tenants or signed contracts, the system blocks archival: 'Cannot archive property with active tenancy contracts.'")
    update_cell_text(t19.rows[10].cells[1], "Not Applicable")
    update_cell_text(t19.rows[11].cells[1], "Reversible archival replaces destructive deletion, preserving institutional audit compliance and relational integrity across room tenants and rent ledger records.")

    # UC012 (Table 26 & 27)
    t26 = doc.tables[26]
    update_cell_text(t26.rows[1].cells[1], "Manage Landlord Accounts", bold=True)
    update_cell_text(t26.rows[3].cells[3], "23 November 2026")

    t27 = doc.tables[27]
    update_cell_text(t27.rows[0].cells[1], "URHP Admin")
    update_cell_text(t27.rows[1].cells[1], "Provides comprehensive administrative oversight and governance of registered landlords: inspecting the landlord directory, suspending non-compliant landlord accounts with mandatory audit reasons, and reinstating suspended accounts under URHP Admin authority.")
    update_cell_text(t27.rows[2].cells[1], "URHP Admin is authenticated and logged into the system.")
    update_cell_text(t27.rows[3].cells[1], "Landlord account status (users.status) is updated; an entry is logged in landlord_audit_logs; property discoverability is synchronized.")
    update_cell_text(t27.rows[4].cells[1], "Medium")
    update_cell_text(t27.rows[5].cells[1], "Occasional  -  for institutional monitoring and enforcement of landlord compliance.")
    update_cell_text(t27.rows[7].cells[1], "1. Navigates to the Landlord Directory section in the Admin Portal.\n2. Applies search or filters by account status (Active, Suspended, All) or verification status.\n3. Selects a specific landlord record to view complete history and portfolio.")
    update_cell_text(t27.rows[7].cells[2], "1.1 Queries the database for registered landlords, account status (users.status), property counts, and verification records.\n2.1 Displays landlord table with Name, Email, Contact, Account Status badge, and Total Listings.\n3.1 Displays landlord profile summary, uploaded identity documents, and list of owned properties.")
    update_cell_text(t27.rows[8].cells[1], "A1: Suspend Landlord Account:\n1. Admin clicks 'Suspend Account' on a landlord record.\n2. Admin enters mandatory suspension reason in modal.\n3. Admin confirms suspension.\n4. System updates landlord account status to suspended, records suspension_reason and suspended_at timestamp.\n5. System creates an entry in landlord_audit_logs capturing admin ID, landlord ID, action ('suspend'), reason, and IP address.\n6. System revokes active login access via middleware and hides all landlord's properties from the public student directory.\n7. System displays confirmation: 'Landlord account has been suspended.'\n\nA2: Reinstate Landlord Account:\n1. Admin clicks 'Reinstate Account' on a suspended landlord.\n2. Admin confirms reinstatement.\n3. System updates landlord status to active, clears suspension_reason and suspended_at.\n4. System records reinstatement entry in landlord_audit_logs.\n5. System restores discoverability of eligible verified property listings in the directory.\n6. System displays confirmation: 'Landlord account reinstated successfully.'")
    update_cell_text(t27.rows[9].cells[1], "E1: Missing Suspension Reason: If admin attempts to suspend without providing an audit reason, system halts: 'Suspension reason is required.'\nE2: Unauthorized Access: If non-admin user attempts access, system returns HTTP 403 Forbidden.")
    update_cell_text(t27.rows[10].cells[1], "Not Applicable")
    update_cell_text(t27.rows[11].cells[1], "Centralized registry assists UiTM administration in liaising with local residential communities, enforcing safety standards, and disciplining non-compliant landlords.")

    # UC013 (Table 28 & 29)
    t28 = doc.tables[28]
    update_cell_text(t28.rows[1].cells[1], "Submit Tenancy Application", bold=True)
    update_cell_text(t28.rows[3].cells[3], "23 November 2026")

    t29 = doc.tables[29]
    update_cell_text(t29.rows[0].cells[1], "Student")
    update_cell_text(t29.rows[1].cells[1], "Enables a student to apply for tenancy in a specific room within a verified accommodation listing by selecting a fixed Tenancy Duration (6 months or 12 months) with a server-derived check-out date, acknowledging the continuous holiday rent payment policy, and submitting application notes.")
    update_cell_text(t29.rows[2].cells[1], "Student is authenticated, has completed gender profile, and property is verified with available vacancies matching student gender.")
    update_cell_text(t29.rows[3].cells[1], "A tenancy application record with Pending status and derived lease dates is created in the database; notification is dispatched to the landlord.")
    update_cell_text(t29.rows[4].cells[1], "High")
    update_cell_text(t29.rows[5].cells[1], "Frequent  -  whenever a student applies for accommodation.")
    update_cell_text(t29.rows[7].cells[1], "1. Navigates to the Property Details page.\n2. Selects an available room matching student gender.\n3. Selects Tenancy Duration (6 months or 12 months) and Intended Move-in Date.\n4. Reviews the explicit continuous rent obligation notice (rent remains strictly payable during semester breaks and academic holidays).\n5. Enters optional message to landlord and submits application.")
    update_cell_text(t29.rows[7].cells[2], "1.1 Displays property details, room list, and available vacancy indicators.\n2.1 Displays room application modal with monthly rent rate and estimated deposit amount.\n3.1 Captures term_months selection and move-in start date; derives lease check-out date server-side.\n4.1 Displays continuous semester-break rent obligation policy notice.\n5.1 Validates term_months (in:6,12), move-in date, and room availability.\n5.2 Verifies student has no conflicting active tenancy.\n5.3 Saves tenancy application record with Pending status and derived lease dates in the database.\n5.4 Dispatches in-app notification to landlord (with email dispatched conditionally if landlord preference permits).\n5.5 Displays confirmation: 'Application submitted successfully. Awaiting landlord review.'")
    update_cell_text(t29.rows[8].cells[1], "Not Applicable")
    update_cell_text(t29.rows[9].cells[1], "E1: Room Fully Occupied: If selected room has reached maximum capacity, the system displays: 'Selected room is fully occupied.'\nE2: Gender Policy Violation: If a student attempts to apply for a property restricted to the opposite gender, the system blocks application: 'Application restricted: Property gender policy does not match your profile.'\nE3: Duplicate Application: If student already has a pending application for the same room, the system notifies: 'You already have a pending application for this room.'\nE4: Invalid Term Duration: If submitted duration is not 6 or 12 months, the system displays: 'Tenancy duration must be either 6 or 12 months.'")
    update_cell_text(t29.rows[10].cells[1], "Not Applicable")
    update_cell_text(t29.rows[11].cells[1], "Fixed 6-month or 12-month terms prevent arbitrary short-term datepicker entries, aligning with student tenancy conventions where rent remains payable throughout academic semester breaks.")

    # UC015 (Table 32 & 33)
    t32 = doc.tables[32]
    update_cell_text(t32.rows[1].cells[1], "Accept Tenancy Agreement", bold=True)
    update_cell_text(t32.rows[3].cells[3], "23 November 2026")

    t33 = doc.tables[33]
    update_cell_text(t33.rows[0].cells[1], "Student")
    update_cell_text(t33.rows[1].cells[1], "Enables an approved student applicant to review standard tenancy clauses (house rules, rental rates, deposit conditions, continuous holiday rent policy, and agreed 6/12-month term) and digitally accept the agreement terms to progress towards deposit submission.")
    update_cell_text(t33.rows[2].cells[1], "Student application has been approved by the landlord and contract is in Pending Acceptance status.")
    update_cell_text(t33.rows[3].cells[1], "Agreement record is updated with student digital acceptance timestamp in the database; status transitions to Awaiting Deposit; landlord is notified.")
    update_cell_text(t33.rows[4].cells[1], "High")
    update_cell_text(t33.rows[5].cells[1], "Frequent  -  finalizing approved accommodation bookings.")
    update_cell_text(t33.rows[7].cells[1], "1. Navigates to the Tenancy Agreement notification or My Accommodation section.\n2. Reviews tenancy clauses, inventory checklist, student conduct rules, and continuous rent obligation.\n3. Checks agreement acknowledgment box and clicks 'Accept Tenancy Agreement'.")
    update_cell_text(t33.rows[7].cells[2], "1.1 Retrieves agreement draft displaying property details, rent amount, deposit sum, and term duration.\n2.1 Renders digital agreement document with terms acceptance panel.\n3.1 Validates acceptance input and acknowledgment.\n3.2 Records digital acceptance timestamp and student identifier in the database.\n3.3 Updates agreement status to Accepted / Awaiting Deposit.\n3.4 Dispatches notification to landlord.\n3.5 Displays confirmation: 'Agreement accepted successfully. Please proceed to submit your deposit payment receipt.'")
    update_cell_text(t33.rows[8].cells[1], "Not Applicable")
    update_cell_text(t33.rows[9].cells[1], "E1: Incomplete Acknowledgment: If agreement acknowledgment is omitted, the system alerts: 'Please check the agreement acknowledgment.'\nE2: Agreement Expired: If acceptance deadline has passed, the system displays: 'This tenancy agreement offer has expired.'")
    update_cell_text(t33.rows[10].cells[1], "Not Applicable")
    update_cell_text(t33.rows[11].cells[1], "Reflects digital institutional terms acceptance without uncertified electronic signature or statutory legal enforceability claims, conforming to System Limitations line 124.")

    # UC016 (Table 34 & 35)
    t34 = doc.tables[34]
    update_cell_text(t34.rows[1].cells[1], "Verify Deposit", bold=True)
    update_cell_text(t34.rows[3].cells[3], "23 November 2026")

    t35 = doc.tables[35]
    update_cell_text(t35.rows[0].cells[1], "Landlord")
    update_cell_text(t35.rows[1].cells[1], "Enables a landlord to audit and verify a student's uploaded security deposit payment slip, transitioning tenancy status to Active, enrolling the student in room tenant inventory, and pre-generating the agreed 6 or 12 monthly rent billing cycle records in the rent ledger.")
    update_cell_text(t35.rows[2].cells[1], "Student has submitted deposit payment receipt via UC026 Submit Deposit Receipt; status is Pending Verification.")
    update_cell_text(t35.rows[3].cells[1], "Deposit payment record is verified in the database; tenancy status transitions to Active; room vacancy counter is decremented; student is enrolled in room_tenants; 6 or 12 monthly billing cycles are pre-generated in monthly_rent_records.")
    update_cell_text(t35.rows[4].cells[1], "High")
    update_cell_text(t35.rows[5].cells[1], "Frequent  -  completing tenancy onboarding.")
    update_cell_text(t35.rows[7].cells[1], "1. Landlord navigates to Tenancy Applications / Deposits tab on Landlord Dashboard.\n2. Inspects submitted deposit payment slip and transfer details.\n3. Clicks 'Verify Deposit'.")
    update_cell_text(t35.rows[7].cells[2], "1.1 Displays pending deposit verifications with applicant details, room info, and uploaded slip.\n2.1 Displays uploaded slip image/document for audit.\n3.1 Updates deposit record status to Verified in the database.\n3.2 Creates an active room tenancy record (room_tenants) with start_date, end_date, and term_months.\n3.3 Decrements available room vacancy count.\n3.4 Automatically generates exactly 6 or 12 pre-scheduled monthly_rent_records billing cycles for the entire lease duration with Pending payment status.\n3.5 Dispatches confirmation notification to student.\n3.6 Displays confirmation: 'Deposit verified successfully. Tenancy is now active and lease billing cycles have been initialized.'")
    update_cell_text(t35.rows[8].cells[1], "A1: Deposit Receipt Rejection: Landlord rejects receipt with explanatory feedback; system transitions status to Rejected and notifies student to resubmit via UC026.")
    update_cell_text(t35.rows[9].cells[1], "E1: Active Agreement Not Found: If agreement status is not Awaiting Deposit, system prevents verification.\nE2: Invalid File Record: If deposit slip is corrupted or unreadable, system alerts landlord to reject with feedback.")
    update_cell_text(t35.rows[10].cells[1], "Not Applicable")
    update_cell_text(t35.rows[11].cells[1], "Final deposit verification activates tenancy and pre-generates 6 or 12 ledger cycles, establishing boundary-enforced billing for UC018 and UC019.")

    print("[6/7] Section 3.2 detailed UC tables updated (UC001, UC008, UC012, UC013, UC015, UC016)")

    # -------------------------------------------------------------
    # 7. Append UC025 and UC026 before Section 4 (P215)
    # -------------------------------------------------------------
    has_uc25_heading = any("3.2.25" in p.text for p in doc.paragraphs)
    if not has_uc25_heading:
        # Find Paragraph 215 (the actual Section 4 heading in body)
        target_p = None
        for i, p in enumerate(doc.paragraphs):
            if i > 100 and p.text.strip() == '4   Other Non-functional Requirements':
                target_p = p
                break
        
        if target_p is None:
            raise Exception("Could not find body Section 4 paragraph (index > 100)!")

        t50 = doc.tables[50]
        t51 = doc.tables[51]

        # Helper to insert a full UC section
        def insert_uc_block(heading_text, header_data, flow_data):
            # 1. Heading paragraph
            p_head = target_p.insert_paragraph_before(heading_text)
            p_head.style = doc.styles['Normal']
            p_head.paragraph_format.space_before = Pt(14)
            p_head.paragraph_format.space_after = Pt(6)
            for r in p_head.runs:
                r.font.name = 'Arial'
                r.font.size = Pt(12)
                r.font.bold = True
                r.font.color.rgb = RGBColor(0x0F, 0x17, 0x2A)

            # 2. Cloned Header Table
            tbl_h = copy.deepcopy(t50._tbl)
            target_p._p.addprevious(tbl_h)
            new_t_h = None
            for t in doc.tables:
                if t._tbl == tbl_h:
                    new_t_h = t
                    break
            
            for r_idx, r_data in enumerate(header_data):
                for c_idx, val in enumerate(r_data):
                    is_bold = (c_idx == 0 or c_idx == 2)
                    update_cell_text(new_t_h.rows[r_idx].cells[c_idx], val, bold=is_bold)

            # 3. Spacing paragraph
            p_sp1 = target_p.insert_paragraph_before()
            p_sp1.paragraph_format.space_before = Pt(6)
            p_sp1.paragraph_format.space_after = Pt(6)

            # 4. Cloned Flow Table
            tbl_f = copy.deepcopy(t51._tbl)
            target_p._p.addprevious(tbl_f)
            new_t_f = None
            for t in doc.tables:
                if t._tbl == tbl_f:
                    new_t_f = t
                    break

            for r_idx, (label, *vals) in enumerate(flow_data):
                update_cell_text(new_t_f.rows[r_idx].cells[0], label, bold=True)
                if len(vals) == 1:
                    update_cell_text(new_t_f.rows[r_idx].cells[1], vals[0])
                elif len(vals) == 2:
                    update_cell_text(new_t_f.rows[r_idx].cells[1], vals[0], bold=(r_idx == 6))
                    update_cell_text(new_t_f.rows[r_idx].cells[2], vals[1], bold=(r_idx == 6))

            # 5. Spacing paragraph after UC
            p_sp2 = target_p.insert_paragraph_before()
            p_sp2.paragraph_format.space_before = Pt(6)
            p_sp2.paragraph_format.space_after = Pt(10)

        # UC025 Data
        uc25_header = [
            ['Use Case ID:', 'UC025', 'UC025', 'UC025'],
            ['Use Case Name:', 'Send Verification Code', 'Send Verification Code', 'Send Verification Code'],
            ['Created By:', 'Muhammad Ikmal Bin Russli', 'Last Updated By:', 'Muhammad Ikmal Bin Russli'],
            ['Date Created:', '23 November 2026', 'Date Last Updated:', '23 November 2026']
        ]
        uc25_flow = [
            ('Actor:', 'System (Supporting Use Case invoked by UC001 Register Account)'),
            ('Description:', 'Generates and dispatches a secure 6-digit One-Time Password (OTP) verification code via email to validate landlord email ownership during account registration.'),
            ('Preconditions:', 'UC001 Register Account invokes this supporting use case upon successful validation of landlord registration form inputs.'),
            ('Postconditions:', 'A secure 6-digit OTP code is stored with expiration timestamp in the database and dispatched to the landlord\'s registered email address.'),
            ('Priority:', 'High'),
            ('Frequency of Use:', 'Frequent  -  upon every landlord email registration attempt or OTP resend request.'),
            ('Normal Course of Events:', 'Actor Action', 'System Response'),
            ('Normal Course of Events:', 
             '1. (Invoked by UC001 Register Account during landlord registration step 4.3).',
             '1.1 Generates a cryptographically secure 6-digit numeric OTP code.\n1.2 Stores OTP code record with a 10-minute expiration timestamp in email_verification_codes.\n1.3 Renders the official UiTM landlord verification email template containing the OTP code and security guidelines.\n1.4 Dispatches email message to the recipient address via mail transport service (LandlordVerificationOtpNotification).\n1.5 Returns execution control to UC001.'),
            ('Alternative Courses:', 'A1: Resend OTP Code: Landlord requests a new code after expiration; system invalidates prior OTP and invokes UC025 to generate and dispatch a fresh code.'),
            ('Exceptions:', 'E1: Mail Transport Failure: If the mail server encounters a connection timeout or delivery rejection, the system logs the error and notifies UC001 to prompt the user to retry.'),
            ('Includes:', 'Not Applicable'),
            ('Notes and Issues:', 'Compulsory supporting use case included by UC001 (<<include>>) for landlord email validation. Does not apply to student Google SSO registration.')
        ]

        # UC026 Data
        uc26_header = [
            ['Use Case ID:', 'UC026', 'UC026', 'UC026'],
            ['Use Case Name:', 'Submit Deposit Receipt', 'Submit Deposit Receipt', 'Submit Deposit Receipt'],
            ['Created By:', 'Muhammad Ikmal Bin Russli', 'Last Updated By:', 'Muhammad Ikmal Bin Russli'],
            ['Date Created:', '23 November 2026', 'Date Last Updated:', '23 November 2026']
        ]
        uc26_flow = [
            ('Actor:', 'Student'),
            ('Description:', 'Enables an approved student applicant who has accepted digital tenancy agreement terms to upload proof of security deposit bank transfer to await landlord verification.'),
            ('Preconditions:', 'Student application is approved (UC014) and digital agreement terms have been accepted (UC015); agreement status is Awaiting Deposit.'),
            ('Postconditions:', 'Deposit receipt document is saved in secure storage; deposit payment record is created with Pending Verification status; landlord is notified.'),
            ('Priority:', 'High'),
            ('Frequency of Use:', 'Frequent  -  concluding the student\'s pre-tenancy onboarding steps.'),
            ('Normal Course of Events:', 'Actor Action', 'System Response'),
            ('Normal Course of Events:',
             '1. Navigates to the Deposit Submission section from the notification link or My Accommodation dashboard.\n2. Reviews landlord bank transfer details, required security deposit amount, and deposit policy.\n3. Enters external bank transaction reference number and payment date.\n4. Uploads proof-of-transfer receipt file (PDF, JPEG, PNG, up to 5MB).\n5. Submits the deposit payment receipt.',
             '1.1 Retrieves approved tenancy application, room rental terms, and landlord bank account info.\n2.1 Displays deposit submission interface with receipt upload zone.\n3.1 Captures reference number and transaction timestamp.\n4.1 Validates receipt file format and size.\n4.2 Stores uploaded receipt in secure payment repository.\n5.1 Updates agreement deposit status to Pending Verification in the database.\n5.2 Dispatches audit notification to landlord prompting deposit verification (UC016).\n5.3 Displays confirmation: \'Deposit receipt submitted successfully. Awaiting landlord verification.\''),
            ('Alternative Courses:', 'Not Applicable'),
            ('Exceptions:', 'E1: Missing Receipt File: If student attempts submission without attaching a receipt, the system prompts: \'Payment receipt file is required.\'\nE2: Invalid File Type or Size: If file exceeds 5MB or has unsupported format, system displays a validation error.'),
            ('Includes:', 'Not Applicable'),
            ('Notes and Issues:', 'Establishes a distinct student-initiated goal separating receipt submission from landlord audit (UC016 Verify Deposit). Submission does not activate tenancy until landlord confirms receipt.')
        ]

        print("Appending UC025 block...")
        insert_uc_block("3.2.25   UC025 Send Verification Code", uc25_header, uc25_flow)
        print("Appending UC026 block...")
        insert_uc_block("3.2.26   UC026 Submit Deposit Receipt", uc26_header, uc26_flow)
        print("[7/7] Appended UC025 and UC026 directly before Section 4")
    else:
        print("[7/7] UC025 and UC026 already present in document")

    # Save to file
    doc.save(doc_path)
    print(f"\nALL 7 STEPS COMPLETE! Successfully saved {doc_path}")

if __name__ == '__main__':
    update_srs_v2()
