import docx
from docx.shared import Inches, Pt, RGBColor
from docx.oxml import parse_xml, OxmlElement
from docx.oxml.ns import nsdecls, qn
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
import re

def update_table_cell(cell, text, bold=False, italic=False, font_size=9.5, color=(0x1E, 0x29, 0x3B)):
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

def set_cell_margins(cell, top=80, bottom=80, left=120, right=120):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
    tcPr.append(tcMar)

def set_cell_shading(cell, color_hex):
    shading_elm = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{color_hex}"/>')
    cell._tc.get_or_add_tcPr().append(shading_elm)

def sync_srs_v2():
    doc_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    doc = docx.Document(doc_path)
    
    # 1. Update Cover Page Version & Date
    p3 = doc.paragraphs[3]
    p3.text = p3.text.replace("Document Version: 4.0", "Document Version: 5.0")
    p3.text = p3.text.replace("Date: 14 November 2026", "Date: 23 November 2026")
    
    # 2. Update Table 0 (Revisions)
    t0 = doc.tables[0]
    has_v5 = any("5.0" in r.cells[0].text for r in t0.rows)
    if not has_v5:
        row5 = t0.add_row()
        update_table_cell(row5.cells[0], "5.0", bold=True)
        update_table_cell(row5.cells[1], "Muhammad Ikmal Bin Russli")
        update_table_cell(row5.cells[2], "ISE screening and faculty alignment: consolidated use case register to 26 canonical use cases (UC001-UC026), extracted UC025 Send Verification Code (<<include>> by UC001), separated UC026 Submit Deposit Receipt from UC016 Verify Deposit, refactored UC008 to Archive Listing with safe restore, refactored UC012 to Manage Landlord Accounts (admin suspension/reinstatement), updated UC013 for fixed 6/12-month tenancy duration and continuous holiday rent policy, aligned UC015 to Accept Tenancy Agreement, and updated Master Use Case Diagram to zero-collision 2-column layout.")
        update_table_cell(row5.cells[3], "23/11/2026")
        print("Added Version 5.0 to Revisions Table!")

    # 3. Update Table 3 (Tabular Summary)
    t3 = doc.tables[3]
    # Update UC008 (row 8)
    update_table_cell(t3.rows[8].cells[2], "Archive Listing")
    update_table_cell(t3.rows[8].cells[3], "Landlord, URHP Admin")
    update_table_cell(t3.rows[8].cells[4], "Withdraws property listing from active public directory without deleting records; supports reversible restoration.")
    
    # Update UC012 (row 12)
    update_table_cell(t3.rows[12].cells[2], "Manage Landlord Accounts")
    update_table_cell(t3.rows[12].cells[3], "URHP Admin")
    update_table_cell(t3.rows[12].cells[4], "Inspects landlord directory, suspends non-compliant landlord accounts with mandatory audit reasons, and reinstates access under administrative audit.")

    # Update UC013 (row 13)
    update_table_cell(t3.rows[13].cells[2], "Submit Tenancy Application")
    update_table_cell(t3.rows[13].cells[4], "Submits tenancy application selecting fixed 6-month or 12-month lease duration with server-derived end date and continuous holiday rent policy acknowledgement.")

    # Update UC015 (row 15)
    update_table_cell(t3.rows[15].cells[2], "Accept Tenancy Agreement")
    update_table_cell(t3.rows[15].cells[4], "Reviews tenancy terms and conditions, house rules, and room charges, and formally records acceptance of the tenancy agreement.")

    # Update UC016 (row 16)
    update_table_cell(t3.rows[16].cells[2], "Verify Deposit")
    update_table_cell(t3.rows[16].cells[3], "Landlord")
    update_table_cell(t3.rows[16].cells[4], "Audits submitted electronic deposit payment receipt, verifies funds, and activates active room tenancy and monthly rent ledger cycles.")

    # Add UC025 and UC026 if not already in Table 3
    has_uc25 = any("UC025" in r.cells[1].text for r in t3.rows)
    if not has_uc25:
        r25 = t3.add_row()
        update_table_cell(r25.cells[0], "25")
        update_table_cell(r25.cells[1], "UC025", bold=True)
        update_table_cell(r25.cells[2], "Send Verification Code")
        update_table_cell(r25.cells[3], "Landlord (via UC001 <<include>>)")
        update_table_cell(r25.cells[4], "Generates and dispatches a secure 6-digit One-Time Password (OTP) verification email for landlord account onboarding.")
        
        r26 = t3.add_row()
        update_table_cell(r26.cells[0], "26")
        update_table_cell(r26.cells[1], "UC026", bold=True)
        update_table_cell(r26.cells[2], "Submit Deposit Receipt")
        update_table_cell(r26.cells[3], "Student")
        update_table_cell(r26.cells[4], "Uploads electronic bank transfer payment slip for room security deposit following landlord agreement approval.")
        print("Added UC025 and UC026 to Tabular Summary!")

    # 4. Update Section 3.2 Detailed Use Case Tables:
    # Read SRS.md to get latest definitions
    with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
        srs_md = f.read()

    # Update UC001 Includes in Table 5
    t5 = doc.tables[5]
    for r in t5.rows:
        if "Includes:" in r.cells[0].text:
            update_table_cell(r.cells[1], "UC025 Send Verification Code (compulsory One-Time Password dispatch for landlord email registration).")

    # Update UC008 (Tables 18 & 19)
    t18 = doc.tables[18]
    update_table_cell(t18.rows[1].cells[1], "Archive Listing", bold=True)
    update_table_cell(t18.rows[3].cells[3], "23 November 2026")
    
    t19 = doc.tables[19]
    update_table_cell(t19.rows[1].cells[1], "Allows a landlord or URHP Admin to archive an existing rental listing from the active directory without destructive deletion, withdrawing advertising while preserving historical records, or to safely restore an archived listing.")
    update_table_cell(t19.rows[3].cells[1], "The property listing is archived (archived_at is timestamped) or restored (archived_at is cleared) in the database and its discoverability status is updated accordingly.")

    # Update UC012 (Tables 26 & 27)
    t26 = doc.tables[26]
    update_table_cell(t26.rows[1].cells[1], "Manage Landlord Accounts", bold=True)
    update_table_cell(t26.rows[3].cells[3], "23 November 2026")

    t27 = doc.tables[27]
    update_table_cell(t27.rows[1].cells[1], "Provides comprehensive administrative oversight and governance of registered landlords: inspecting the landlord directory, suspending non-compliant landlord accounts with mandatory audit reasons, and reinstating suspended accounts under URHP Admin authority.")
    update_table_cell(t27.rows[3].cells[1], "Landlord account status (users.status) is updated; an entry is logged in landlord_audit_logs; property discoverability is synchronized.")

    # Update UC013 (Tables 28 & 29)
    t28 = doc.tables[28]
    update_table_cell(t28.rows[1].cells[1], "Submit Tenancy Application", bold=True)
    update_table_cell(t28.rows[3].cells[3], "23 November 2026")

    t29 = doc.tables[29]
    update_table_cell(t29.rows[1].cells[1], "Enables a student to apply for tenancy in a specific room within a verified accommodation listing by selecting a fixed Tenancy Duration (6 months or 12 months) with a server-derived check-out date, acknowledging the continuous holiday rent payment policy, and submitting application notes.")
    update_table_cell(t29.rows[3].cells[1], "A tenancy application record with Pending status and derived lease dates is created in the database; notification is dispatched to the landlord.")

    # Update UC015 (Tables 32 & 33)
    t32 = doc.tables[32]
    update_table_cell(t32.rows[1].cells[1], "Accept Tenancy Agreement", bold=True)
    update_table_cell(t32.rows[3].cells[3], "23 November 2026")

    t33 = doc.tables[33]
    update_table_cell(t33.rows[1].cells[1], "Enables an approved student applicant to review standard tenancy clauses (house rules, rental rates, deposit conditions, continuous holiday rent policy, and agreed 6/12-month term) and digitally accept the agreement terms to progress towards deposit submission.")
    update_table_cell(t33.rows[3].cells[1], "Agreement record is updated with student digital acceptance timestamp in the database; status transitions to Awaiting Deposit; landlord is notified.")

    # Update UC016 (Tables 34 & 35)
    t34 = doc.tables[34]
    update_table_cell(t34.rows[1].cells[1], "Verify Deposit", bold=True)
    update_table_cell(t34.rows[3].cells[3], "23 November 2026")

    t35 = doc.tables[35]
    update_table_cell(t35.rows[0].cells[1], "Landlord")
    update_table_cell(t35.rows[1].cells[1], "Enables a landlord to audit and verify a student's uploaded security deposit payment slip, transitioning tenancy status to Active, enrolling the student in room tenant inventory, and pre-generating the agreed 6 or 12 monthly rent billing cycle records in the rent ledger.")
    update_table_cell(t35.rows[2].cells[1], "Student has submitted deposit payment receipt via UC026 Submit Deposit Receipt; status is Pending Verification.")
    update_table_cell(t35.rows[3].cells[1], "Deposit payment record is verified in the database; tenancy status transitions to Active; room vacancy counter is decremented; student is enrolled in room_tenants; 6 or 12 monthly billing cycles are pre-generated in monthly_rent_records.")

    doc.save(doc_path)
    print(f"Saved synchronized {doc_path} successfully!")

if __name__ == '__main__':
    sync_srs_v2()
