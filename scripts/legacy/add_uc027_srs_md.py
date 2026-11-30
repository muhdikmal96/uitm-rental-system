import re

with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
    text = f.read()

if '| Use Case ID: | UC027 |' in text or '3.2.27 UC027 Report Landlord' in text:
    print('UC027 already present in docs/SRS/SRS.md; no changes needed.')
    raise SystemExit(0)

# 1. Update TOC
toc_old = '- [3.2.26 UC026 Submit Deposit Receipt](#3226-uc026-submit-deposit-receipt)\n- [4 Other Non-functional Requirements]'
toc_new = '- [3.2.26 UC026 Submit Deposit Receipt](#3226-uc026-submit-deposit-receipt)\n- [3.2.27 UC027 Report Landlord](#3227-uc027-report-landlord)\n- [4 Other Non-functional Requirements]'
assert toc_old in text, 'TOC target not found'
text = text.replace(toc_old, toc_new)

# 2. Table 3 Summary Row
t3_old = '| **26** | **UC026** | Submit Deposit Receipt | Student | Uploads security deposit bank transfer payment slip to progress approved tenancy agreement to landlord audit. |\n\n## 3.2 USE CASE DESCRIPTION'
t3_new = '| **26** | **UC026** | Submit Deposit Receipt | Student | Uploads security deposit bank transfer payment slip to progress approved tenancy agreement to landlord audit. |\n| **27** | **UC027** | Report Landlord | Student | Submits a confidential report about suspected Landlord misconduct with category, incident description, optional property reference, and supporting evidence. |\n\n## 3.2 USE CASE DESCRIPTION'
assert t3_old in text, 'Table 3 target not found'
text = text.replace(t3_old, t3_new)

# 3. UC012.1 update
u121_old = '3.1 System displays detailed landlord profile modal with identity verification history and listed properties.'
u121_new = '3.1 System displays detailed landlord profile modal with identity verification history, listed properties, and open student report indicators from UC027.'
assert u121_old in text, 'UC012.1 target not found'
text = text.replace(u121_old, u121_new)

# 4. UC012.2 update
u122_old = "3.3 System logs audit entry in audit logs capturing admin ID, landlord ID, action ('suspended'), and reason."
u122_new = "3.3 System logs audit entry in audit logs capturing admin ID, landlord ID, optional originating report ID from UC027, action ('suspended'), and reason."
assert u122_old in text, 'UC012.2 target not found'
text = text.replace(u122_old, u122_new)

# 5. Section 3.2.27 UC027 specification block
uc27_block = '''### 3.2.27 UC027 Report Landlord {#3227-uc027-report-landlord}

| Use Case ID: | UC027 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Report Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 24 November 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables an authenticated student to submit a confidential report regarding landlord misconduct, fraud, safety concerns, harassment, payment disputes, or unauthorized listing practices with optional property linkage and supporting evidence. | |
| **Preconditions:** | Student is authenticated; target landlord exists in the system; student provides valid category and incident description. | |
| **Postconditions:** | Incident report is recorded with Submitted status and unique reference; evidence is securely stored; report is queued for URHP Admin review; no automated account status changes occur. | |
| **Priority:** | High | |
| **Frequency of Use:** | Occasional - when student encounters suspected non-compliance, fraud, safety concerns, or serious misconduct. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Student selects Report Landlord from a landlord profile or property listing.<br>2. Student selects an incident category.<br>3. Student enters the incident description.<br>4. Student attaches supporting evidence, if available, and selects Submit Report. | 1.1 Verifies student authentication.<br>1.2 Displays report form with target landlord preselected.<br>1.3 If opened from property listing, preselects related property.<br>2.1 Displays incident categories including Fraud or Misrepresentation, Safety Concern, Harassment, Payment or Deposit Dispute, Unauthorized Listing, and Other.<br>3.1 Validates description presence and length constraints.<br>3.2 Displays evidence upload controls and submission declaration.<br>4.1 Validates file format, size, and attachment count.<br>4.2 Creates report record with unique UUID reference and Submitted status.<br>4.3 Securely stores evidence attachments in private repository.<br>4.4 Dispatches administrative notification to URHP Admin review queue (UC024).<br>4.5 Displays submission confirmation and reference code to student. |
| **Alternative Courses:** | A1: Report From Property Listing: Student initiates report directly from a listing page; system automatically associates both the landlord and property to the complaint.<br>A2: No Supporting Evidence: Student submits report without file attachments; system accepts report based on category and valid description.<br>A3: Similar Report Warning: If existing open reports exist for the same landlord, system notifies student of pending investigations while permitting submission. | |
| **Exceptions:** | E1: Unauthenticated Access: System redirects student to login portal.<br>E2: Invalid Target Landlord: If selected target is invalid or not a landlord, system halts submission with an error.<br>E3: Self-Report Attempt: If student attempts to report their own account, system rejects action.<br>E4: Missing Required Fields: If category or description is empty, system flags validation errors.<br>E5: Invalid Evidence File: If attachment exceeds 5MB or has unsupported format (only PDF, PNG, JPG allowed), system displays file validation error.<br>E6: Storage Failure: If attachment cannot be saved, system displays retry prompt without creating incomplete record. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Report intake acts as an evidence collection and administrative governance mechanism; it does not trigger automatic landlord suspension. URHP Admin audits reports via UC012.1 and may initiate suspension via UC012.2. Landlords cannot view student reporter identities or confidential evidence files. | |

---

'''

target_split = '# 4 Other Non-functional Requirements'
idx = text.find(target_split)
assert idx != -1, 'Section 4 marker not found'
text = text[:idx] + uc27_block + text[idx:]

with open('docs/SRS/SRS.md', 'w', encoding='utf-8') as f:
    f.write(text)

print('Successfully added UC027 to docs/SRS/SRS.md!')
