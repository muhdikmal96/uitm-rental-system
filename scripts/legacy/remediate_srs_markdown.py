import re

def remediate_markdown(filepath='docs/SRS/SRS.md'):
    with open(filepath, 'r', encoding='utf-8') as f:
        text = f.read()

    # 1. Update Use Case Names
    name_updates = [
        # (old_heading_pattern, new_heading, old_table_name, new_table_name)
        (r'### 3\.2\.4 UC004 Verify Landlord Identity', '### 3.2.4 UC004 Verify Landlord', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Verify Landlord Identity\s*\|', '| **Use Case Name:** | Verify Landlord |'),
        (r'#### 3\.2\.10\.4 UC010\.4: Conclude Tenancy', '#### 3.2.10.4 UC010.4: Remove Tenant', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Conclude Tenancy\s*\|', '| **Use Case Name:** | Remove Tenant |'),
        (r'#### 3\.2\.12\.1 UC012\.1: Audit Landlord Directory', '#### 3.2.12.1 UC012.1: View Landlord Directory', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Audit Landlord Directory\s*\|', '| **Use Case Name:** | View Landlord Directory |'),
        (r'#### 3\.2\.12\.3 UC012\.3: Reinstate Landlord', '#### 3.2.12.3 UC012.3: Activate Landlord', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Reinstate Landlord\s*\|', '| **Use Case Name:** | Activate Landlord |'),
        (r'### 3\.2\.13 UC013 Submit Tenancy Application', '### 3.2.13 UC013 Apply Rental', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Submit Tenancy Application\s*\|', '| **Use Case Name:** | Apply Rental |'),
        (r'### 3\.2\.14 UC014 Review Tenancy Application', '### 3.2.14 UC014 Review Application', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Review Tenancy Application\s*\|', '| **Use Case Name:** | Review Application |'),
        (r'### 3\.2\.15 UC015 Accept Tenancy Agreement', '### 3.2.15 UC015 Accept Agreement', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Accept Tenancy Agreement\s*\|', '| **Use Case Name:** | Accept Agreement |'),
        (r'### 3\.2\.17 UC017 View Accommodation Details', '### 3.2.17 UC017 View Accommodation', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*View Accommodation Details\s*\|', '| **Use Case Name:** | View Accommodation |'),
        (r'#### 3\.2\.24\.2 UC024\.2: Configure Notifications', '#### 3.2.24.2 UC024.2: Manage Preferences', r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*Configure Notifications\s*\|', '| **Use Case Name:** | Manage Preferences |'),
    ]

    for old_head, new_head, old_name, new_name in name_updates:
        text = re.sub(old_head, new_head, text)
        text = re.sub(old_name, new_name, text)

    # Update Table of Contents entries in Markdown
    toc_replacements = [
        ('- [3.2.4 UC004 Verify Landlord Identity](#324-uc004-verify-landlord-identity)', '- [3.2.4 UC004 Verify Landlord](#324-uc004-verify-landlord)'),
        ('- [3.2.10.4 UC010.4: Conclude Tenancy](#32104-uc0104-conclude-tenancy)', '- [3.2.10.4 UC010.4: Remove Tenant](#32104-uc0104-remove-tenant)'),
        ('- [3.2.12.1 UC012.1: Audit Landlord Directory](#32121-uc0121-audit-landlord-directory)', '- [3.2.12.1 UC012.1: View Landlord Directory](#32121-uc0121-view-landlord-directory)'),
        ('- [3.2.12.3 UC012.3: Reinstate Landlord](#32123-uc0123-reinstate-landlord)', '- [3.2.12.3 UC012.3: Activate Landlord](#32123-uc0123-activate-landlord)'),
        ('- [3.2.13 UC013 Submit Tenancy Application](#3213-uc013-submit-tenancy-application)', '- [3.2.13 UC013 Apply Rental](#3213-uc013-apply-rental)'),
        ('- [3.2.14 UC014 Review Tenancy Application](#3214-uc014-review-tenancy-application)', '- [3.2.14 UC014 Review Application](#3214-uc014-review-application)'),
        ('- [3.2.15 UC015 Accept Tenancy Agreement](#3215-uc015-accept-tenancy-agreement)', '- [3.2.15 UC015 Accept Agreement](#3215-uc015-accept-agreement)'),
        ('- [3.2.17 UC017 View Accommodation Details](#3217-uc017-view-accommodation-details)', '- [3.2.17 UC017 View Accommodation](#3217-uc017-view-accommodation)'),
        ('- [3.2.24.2 UC024.2: Configure Notifications](#32242-uc0242-configure-notifications)', '- [3.2.24.2 UC024.2: Manage Preferences](#32242-uc0242-manage-preferences)'),
    ]
    for old_toc, new_toc in toc_replacements:
        text = text.replace(old_toc, new_toc)

    # Update Table 3 rows in Markdown
    t3_replacements = [
        (r'(\|\s*\*\*4\*\*\s*\|\s*\*\*UC004\*\*\s*\|\s*)Verify Landlord Identity(\s*\|)', r'\1Verify Landlord\2'),
        (r'(\|\s*\*\*13\*\*\s*\|\s*\*\*UC013\*\*\s*\|\s*)Submit Tenancy Application(\s*\|)', r'\1Apply Rental\2'),
        (r'(\|\s*\*\*14\*\*\s*\|\s*\*\*UC014\*\*\s*\|\s*)Review Tenancy Application(\s*\|)', r'\1Review Application\2'),
        (r'(\|\s*\*\*15\*\*\s*\|\s*\*\*UC015\*\*\s*\|\s*)Accept Tenancy Agreement(\s*\|)', r'\1Accept Agreement\2'),
        (r'(\|\s*\*\*17\*\*\s*\|\s*\*\*UC017\*\*\s*\|\s*)View Accommodation Details(\s*\|)', r'\1View Accommodation\2'),
    ]
    for pat, repl in t3_replacements:
        text = re.sub(pat, repl, text)

    # 2. Fix duplicated words from earlier regexes
    text = re.sub(r'\btimestamp\s+timestamp\b', 'timestamp', text)
    text = re.sub(r'\bcleared\s+to\s+cleared\b', 'cleared', text)
    text = re.sub(r'\broom tenancy records record\b', 'room tenancy record', text)

    # 3. Cleanse "database" in Section 3.2
    # Split out Section 3.2
    parts = re.split(r'(###\s*3\.2\s+USE CASE DESCRIPTION|#\s*3\.2\s+USE CASE DESCRIPTION)', text, maxsplit=1)
    if len(parts) == 3:
        prefix, header, body_and_rest = parts
        body_parts = re.split(r'(\n#\s*4\s+Other Non-functional Requirements|\n---\s*\n\s*#\s*4)', body_and_rest, maxsplit=1)
        if len(body_parts) == 3:
            s32_body, s4_header, rest = body_parts
        else:
            s32_body = body_and_rest
            s4_header = ''
            rest = ''
    else:
        prefix = ''
        header = ''
        s32_body = text
        s4_header = ''
        rest = ''

    # Cleanse database occurrences in s32_body
    s32_cleaned = s32_body

    db_subs = [
        (r'in the system database\.', 'in the system.'),
        (r'in the system database', 'in the system'),
        (r'in the database', 'in the system'),
        (r'from the database', 'from the system'),
        (r'to the database', 'to the system'),
        (r'into the database', 'into the system'),
        (r'within the database', 'within the system'),
        (r'database record is created', 'system record is created'),
        (r'database record is updated', 'system record is updated'),
        (r'database record exists', 'system record exists'),
        (r'database records', 'system records'),
        (r'database table', 'system repository'),
        (r'database referential integrity', 'system data integrity'),
        (r'in database storage', 'in system storage'),
        (r'queries the database', 'queries system records'),
        (r'stored with expiration timestamp in the database', 'stored with expiration timestamp in the system'),
        (r'is updated in database', 'is updated in the system'),
        (r'saved in database', 'saved in the system'),
    ]

    for pat, repl in db_subs:
        s32_cleaned = re.sub(pat, repl, s32_cleaned, flags=re.IGNORECASE)

    # Clean any leftover standalone "database" in s32_cleaned
    s32_cleaned = re.sub(r'\bdatabase\b', 'system', s32_cleaned, flags=re.IGNORECASE)

    # 4. Enforce "URHP Admin" instead of standalone "Admin" in s32_cleaned
    s32_cleaned = re.sub(r'(?<!URHP\s)\bAdmin\b', 'URHP Admin', s32_cleaned)
    s32_cleaned = re.sub(r'\bURHP URHP Admin\b', 'URHP Admin', s32_cleaned)

    # Reassemble
    if header:
        text = prefix + header + s32_cleaned + s4_header + rest
    else:
        text = s32_cleaned

    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(text)

    print("docs/SRS/SRS.md remediation complete!")

if __name__ == '__main__':
    remediate_markdown()
