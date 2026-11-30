import docx
from docx.shared import Pt, RGBColor
import copy

def update_cell_text(cell, text, bold=False, italic=False, font_size=9.5, color=(0x1E, 0x29, 0x3B)):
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

def append_uc25_uc26():
    doc_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    doc = docx.Document(doc_path)
    
    t50 = doc.tables[50]
    t51 = doc.tables[51]
    
    # Check if UC025 is already in document
    has_uc25 = any("3.2.25" in p.text for p in doc.paragraphs)
    if has_uc25:
        print("UC025 already present in document!")
        return

    # Find Paragraph 214 (empty before Section 4)
    target_p = None
    for i, p in enumerate(doc.paragraphs):
        if '4   Other Non-functional Requirements' in p.text:
            target_p = p
            break
            
    if target_p is None:
        print("Could not find Section 4 paragraph!")
        return

    # Data for UC025
    uc25_header_data = [
        ['Use Case ID:', 'UC025', 'UC025', 'UC025'],
        ['Use Case Name:', 'Send Verification Code', 'Send Verification Code', 'Send Verification Code'],
        ['Created By:', 'Muhammad Ikmal Bin Russli', 'Last Updated By:', 'Muhammad Ikmal Bin Russli'],
        ['Date Created:', '23 November 2026', 'Date Last Updated:', '23 November 2026']
    ]
    
    uc25_flow_actor = (
        "1. Navigates to landlord registration form.\n"
        "2. Fills in account registration credentials.\n"
        "3. Submits form initiating account creation."
    )
    uc25_flow_system = (
        "1.1 Validates format and database uniqueness of registration email.\n"
        "1.2 Generates cryptographically secure 6-digit One-Time Password (OTP) verification code.\n"
        "1.3 Stores hashed OTP code in database with a 10-minute expiration timestamp.\n"
        "1.4 Dispatches verification notification containing the 6-digit OTP code to the landlord's email address.\n"
        "1.5 Renders OTP entry screen to await verification submission."
    )
    
    uc25_flow_data = [
        ('Actor:', 'System (Supporting Use Case invoked by UC001 Register Account)'),
        ('Description:', 'Generates and dispatches a secure 6-digit One-Time Password (OTP) verification code via email to validate landlord email ownership during account registration.'),
        ('Preconditions:', 'UC001 Register Account invokes this supporting use case upon successful validation of landlord registration form inputs.'),
        ('Postconditions:', 'A secure 6-digit OTP code is stored with expiration timestamp in the database and dispatched to the landlord\'s registered email address.'),
        ('Priority:', 'High'),
        ('Frequency of Use:', 'Frequent  -  upon every landlord email registration attempt or OTP resend request.'),
        ('Normal Course of Events:', 'Actor', 'System'),
        ('Normal Course of Events:', uc25_flow_actor, uc25_flow_system),
        ('Alternative Courses:', 'A1: OTP Resend Request:\n1. Landlord requests new OTP code prior to expiration.\n2. System invalidates prior code and dispatches fresh 6-digit code with renewed timestamp.\n\nA2: Email Delivery Failure:\n1. Mail server error prevents OTP delivery.\n2. System logs delivery failure and notifies user to retry after 60 seconds.'),
        ('Exceptions:', 'E1: Expired Verification Code: System rejects submission if verification attempt exceeds 10-minute validity window.\nE2: Invalid OTP Code: System rejects incorrect verification entries and increments failed attempt counter.'),
        ('Includes:', 'Not Applicable'),
        ('Notes and Issues:', 'UC025 is modeled as an <<include>> relationship from UC001 Register Account. Mandatory OTP verification prevents fraudulent landlord directory listings.')
    ]

    # Data for UC026
    uc26_header_data = [
        ['Use Case ID:', 'UC026', 'UC026', 'UC026'],
        ['Use Case Name:', 'Submit Deposit Receipt', 'Submit Deposit Receipt', 'Submit Deposit Receipt'],
        ['Created By:', 'Muhammad Ikmal Bin Russli', 'Last Updated By:', 'Muhammad Ikmal Bin Russli'],
        ['Date Created:', '23 November 2026', 'Date Last Updated:', '23 November 2026']
    ]
    
    uc26_flow_actor = (
        "1. Navigates to Accommodation Application status page.\n"
        "2. Reviews approved agreement terms and deposit instructions.\n"
        "3. Executes electronic bank transfer for security deposit.\n"
        "4. Uploads proof of deposit payment receipt (PDF/PNG/JPEG) and submits."
    )
    uc26_flow_system = (
        "1.1 Displays application status in Awaiting Deposit state with payment details.\n"
        "2.1 Displays banking coordinates and exact deposit amount.\n"
        "4.1 Validates uploaded file format and size constraints.\n"
        "4.2 Saves deposit receipt document in secure application storage.\n"
        "4.3 Creates deposit payment record with Pending Verification status in the database.\n"
        "4.4 Dispatches deposit submission alert notification to the landlord."
    )
    
    uc26_flow_data = [
        ('Actor:', 'Student'),
        ('Description:', 'Enables an approved student applicant who has accepted digital tenancy agreement terms to upload proof of security deposit bank transfer to await landlord verification.'),
        ('Preconditions:', 'Student application is approved (UC014) and digital agreement terms have been accepted (UC015); agreement status is Awaiting Deposit.'),
        ('Postconditions:', 'Deposit receipt document is saved in secure storage; deposit payment record is created with Pending Verification status; landlord is notified.'),
        ('Priority:', 'High'),
        ('Frequency of Use:', 'Frequent  -  concluding the student\'s pre-tenancy onboarding steps.'),
        ('Normal Course of Events:', 'Actor', 'System'),
        ('Normal Course of Events:', uc26_flow_actor, uc26_flow_system),
        ('Alternative Courses:', 'A1: Invalid Receipt Uploaded:\n1. Student uploads corrupted or unsupported file type.\n2. System rejects upload with actionable validation message.\n3. Student uploads valid PDF/image document.'),
        ('Exceptions:', 'E1: Agreement Not in Deposit Phase: System rejects deposit submission if tenancy agreement has not been formally approved and accepted.\nE2: Duplicate Deposit Submission: System rejects submission if deposit record is already verified or active.'),
        ('Includes:', 'Not Applicable'),
        ('Notes and Issues:', 'UC026 isolates the student deposit submission interaction, ensuring clean separation of actor responsibilities before landlord verification in UC016.')
    ]

    # Helper to build and insert UC section
    def insert_uc(heading_text, header_data, flow_data):
        # Heading paragraph
        p_head = target_p.insert_paragraph_before(heading_text)
        p_head.style = doc.styles['Normal']
        for r in p_head.runs:
            r.font.name = 'Arial'
            r.font.size = Pt(11)
            r.font.bold = True
            r.font.color.rgb = RGBColor(0x0F, 0x17, 0x2A)
        p_head.paragraph_format.space_before = Pt(14)
        p_head.paragraph_format.space_after = Pt(4)
        
        # Clone Header Table
        tbl_h = copy.deepcopy(t50._tbl)
        target_p._p.addprevious(tbl_h)
        new_t_h = doc.tables[-1] # will reference the added table
        # Find the newly attached table by finding the matching xml
        for t in doc.tables:
            if t._tbl == tbl_h:
                new_t_h = t
                break
        
        for r_idx, r_data in enumerate(header_data):
            for c_idx, val in enumerate(r_data):
                is_bold = (c_idx == 0 or c_idx == 2)
                update_cell_text(new_t_h.rows[r_idx].cells[c_idx], val, bold=is_bold)
        
        # Space between tables
        p_space = target_p.insert_paragraph_before()
        p_space.paragraph_format.space_before = Pt(2)
        p_space.paragraph_format.space_after = Pt(2)

        # Clone Flow Table
        tbl_f = copy.deepcopy(t51._tbl)
        target_p._p.addprevious(tbl_f)
        new_t_f = doc.tables[-1]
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

        # Space after UC section
        p_end = target_p.insert_paragraph_before()
        p_end.paragraph_format.space_before = Pt(4)
        p_end.paragraph_format.space_after = Pt(8)

    print("Inserting UC025...")
    insert_uc("3.2.25   UC025 Send Verification Code", uc25_header_data, uc25_flow_data)
    
    print("Inserting UC026...")
    insert_uc("3.2.26   UC026 Submit Deposit Receipt", uc26_header_data, uc26_flow_data)

    doc.save(doc_path)
    print(f"Successfully appended UC025 and UC026 to {doc_path}!")

if __name__ == '__main__':
    append_uc25_uc26()
