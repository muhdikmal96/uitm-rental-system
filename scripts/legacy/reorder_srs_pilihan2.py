import re
import os

RENAME_MAP = {
    # Parents
    'UC001': 'UC001',
    'UC025': 'UC002',
    'UC002': 'UC003',
    'UC003': 'UC004',
    'UC004': 'UC005',
    'UC005': 'UC006',
    'UC006': 'UC007',
    'UC007': 'UC008',
    'UC008': 'UC009',
    'UC009': 'UC010',
    'UC011': 'UC011',
    'UC010': 'UC012',
    'UC013': 'UC013',
    'UC014': 'UC014',
    'UC015': 'UC015',
    'UC026': 'UC016',
    'UC016': 'UC017',
    'UC017': 'UC018',
    'UC018': 'UC019',
    'UC019': 'UC020',
    'UC020': 'UC021',
    'UC021': 'UC022',
    'UC022': 'UC023',
    'UC023': 'UC024',
    'UC024': 'UC025',
    'UC012': 'UC026',
    'UC027': 'UC027',
    # Children
    'UC010.1': 'UC012.1',
    'UC010.2': 'UC012.2',
    'UC010.3': 'UC012.3',
    'UC010.4': 'UC012.4',
    'UC019.1': 'UC020.1',
    'UC019.2': 'UC020.2',
    'UC019.3': 'UC020.3',
    'UC019.4': 'UC020.4',
    'UC024.1': 'UC025.1',
    'UC024.2': 'UC025.2',
    'UC012.1': 'UC026.1',
    'UC012.2': 'UC026.2',
    'UC012.3': 'UC026.3',
}

NEW_CANONICAL_ORDER = [
    'UC001', 'UC002', 'UC003', 'UC004', 'UC005', 'UC006', 'UC007', 'UC008', 'UC009', 'UC010', 'UC011',
    'UC012', 'UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
    'UC013', 'UC014', 'UC015', 'UC016', 'UC017', 'UC018', 'UC019',
    'UC020', 'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
    'UC021', 'UC022', 'UC023', 'UC024',
    'UC025', 'UC025.1', 'UC025.2',
    'UC026', 'UC026.1', 'UC026.2', 'UC026.3',
    'UC027'
]

NEW_CHILDREN_MAP = {
    'UC012': ['UC012.1', 'UC012.2', 'UC012.3', 'UC012.4'],
    'UC020': ['UC020.1', 'UC020.2', 'UC020.3', 'UC020.4'],
    'UC025': ['UC025.1', 'UC025.2'],
    'UC026': ['UC026.1', 'UC026.2', 'UC026.3'],
}

def reorder_srs(md_file='docs/SRS/SRS.md'):
    with open(md_file, 'r', encoding='utf-8') as f:
        text = f.read()

    # 1. Parse all 40 raw sections from markdown
    sections = re.split(r'(?=(?:###|####)\s*3\.2\.\d+)', text)
    front_matter_and_31 = sections[0]
    uc_sections = [s for s in sections[1:] if re.match(r'(?:###|####)\s*3\.2\.\d+', s.strip())]

    # Handle Section 4+ in the last section
    tail_text = ''
    if '# 4 Other Non-functional Requirements' in uc_sections[-1]:
        parts = uc_sections[-1].split('# 4 Other Non-functional Requirements', 1)
        uc_sections[-1] = parts[0]
        tail_text = '# 4 Other Non-functional Requirements' + parts[1]

    raw_specs = {}
    for s in uc_sections:
        m_id = re.search(r'\|\s*Use Case ID:\s*\|\s*([^\s\|]+)', s)
        if m_id:
            old_id = m_id.group(1).strip()
            raw_specs[old_id] = s

    assert len(raw_specs) == 40, f"Expected 40 specifications, found {len(raw_specs)}"

    # 2. Build mapped specifications with new IDs and new section numbers
    new_specs_blocks = {}
    
    # Calculate new section number for each new_id
    sec_num_map = {}
    parent_counter = 0
    child_counters = {}
    for new_id in NEW_CANONICAL_ORDER:
        if '.' not in new_id:
            parent_counter += 1
            sec_num_map[new_id] = f"3.2.{parent_counter}"
            child_counters[new_id] = 0
        else:
            p_id = new_id.split('.')[0]
            child_counters[p_id] += 1
            sec_num_map[new_id] = f"{sec_num_map[p_id]}.{child_counters[p_id]}"

    # Reverse lookup: new_id -> old_id
    inv_map = {v: k for k, v in RENAME_MAP.items()}

    for new_id in NEW_CANONICAL_ORDER:
        old_id = inv_map[new_id]
        block = raw_specs[old_id]

        # Extract name
        m_name = re.search(r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*([^\|]+)', block)
        name = m_name.group(1).strip() if m_name else ''

        # Determine level and colon
        is_child = '.' in new_id
        is_umbrella = new_id in NEW_CHILDREN_MAP
        colon = ':' if (is_child or is_umbrella) else ''
        h_prefix = '####' if is_child else '###'

        # Slug
        slug = f"{sec_num_map[new_id].replace('.', '')}-{new_id.lower().replace('.', '')}-{re.sub(r'[^a-z0-9]+', '-', name.lower()).strip('-')}"

        new_heading_line = f"{h_prefix} {sec_num_map[new_id]} {new_id}{colon} {name} {{#{slug}}}"

        # Replace first line of block with new heading line
        block_lines = block.strip().splitlines()
        block_lines[0] = new_heading_line

        # Replace Use Case ID table cell
        new_block = '\n'.join(block_lines) + '\n\n'
        new_block = re.sub(
            r'(\|\s*Use Case ID:\s*\|\s*)([^\s\|]+)',
            r'\g<1>' + new_id,
            new_block,
            count=1
        )

        new_specs_blocks[new_id] = new_block

    # 3. Perform global cross-reference replacement on all spec blocks and front matter
    # We must do safe multi-replace using a regex so that e.g. UC012 doesn't collide with UC012.1
    # Sort old keys by length descending so children (e.g. UC010.1) match before parents (UC010)
    sorted_old_keys = sorted(RENAME_MAP.keys(), key=lambda x: -len(x))
    pattern = re.compile(r'\b(' + '|'.join(re.escape(k) for k in sorted_old_keys) + r')\b')

    def replace_ref(m):
        return RENAME_MAP[m.group(0)]

    for new_id in NEW_CANONICAL_ORDER:
        # We don't replace the Use Case ID header line or first line again, just cross-references in text
        # Specifically inside description, notes, preconditions, postconditions
        content = new_specs_blocks[new_id]
        # Replace cross-references: e.g. "UC025" in text -> "UC002", "UC007" -> "UC008"
        # Temporarily protect the self ID
        self_id_placeholder = f"__SELF_{new_id}__"
        content = content.replace(f"| {new_id} |", f"| {self_id_placeholder} |")
        content = content.replace(f" {new_id}:", f" {self_id_placeholder}:")
        content = content.replace(f" {new_id} ", f" {self_id_placeholder} ")

        content = pattern.sub(replace_ref, content)

        content = content.replace(f"| {self_id_placeholder} |", f"| {new_id} |")
        content = content.replace(f" {self_id_placeholder}:", f" {new_id}:")
        content = content.replace(f" {self_id_placeholder} ", f" {new_id} ")
        new_specs_blocks[new_id] = content

    # 4. Rebuild Section 3.1.3 Table 3
    # Table 3 row data for each of the 27 parents
    t3_data = [
        ('1', 'UC001', 'Register Account', 'Student, Landlord', 'Creates user accounts enforcing institutional domain and 10-digit student ID (`<<include>>` UC002 for landlord OTP).'),
        ('2', 'UC002', 'Send Verification Code', 'System (triggered by UC001)', 'Dispatches compulsory 6-digit One-Time Password (OTP) via email during landlord account registration (`<<include>>`).'),
        ('3', 'UC003', 'View Profile', 'Student, Landlord, URHP Admin', 'Retrieves personal profile attributes, roles, and institutional details.'),
        ('4', 'UC004', 'Update Profile', 'Student, Landlord, URHP Admin', 'Modifies user contact phone numbers, names, avatar, or passwords; no self-service account deletion.'),
        ('5', 'UC005', 'Verify Landlord', 'Landlord, URHP Admin', 'Validates landlord identity via automated face verification and IC match or manual administrative review.'),
        ('6', 'UC006', 'Create Listing', 'Landlord', 'Submits property details, photos, video walkthrough, and proof of ownership utility bill.'),
        ('7', 'UC007', 'View Listings', 'Student, Landlord, URHP Admin', 'Browses rental directories with multi-attribute filtering and institutional gender isolation.'),
        ('8', 'UC008', 'Update Listing', 'Landlord', 'Modifies rental fees, furnishing condition, photos, or listing descriptions.'),
        ('9', 'UC009', 'Archive Listing', 'Landlord, URHP Admin', 'Withdraws listing from advertising via reversible archival without destructive deletion; supports safe restore.'),
        ('10', 'UC010', 'Resubmit Listing', 'Landlord', 'Re-uploads corrected ownership documents following administrative rejection (`<<extend>>` UC008).'),
        ('11', 'UC011', 'Verify Listing', 'URHP Admin', 'Audits utility bills; approves listings to go live or rejects with actionable feedback.'),
        ('12', 'UC012', 'Maintain Room Inventory', 'Landlord', 'Cohesively inspects rooms, creates/generates room slots, assigns tenants, and removes occupants.'),
        ('13', 'UC013', 'Apply Rental', 'Student', 'Lodges tenancy booking with fixed 6-month or 12-month duration, derived end date, and continuous holiday rent notice.'),
        ('14', 'UC014', 'Review Application', 'Landlord', 'Evaluates pending applications, approves tenancy, and issues rental agreement terms.'),
        ('15', 'UC015', 'Accept Agreement', 'Student', 'Reviews standard tenancy clauses and digitally accepts terms without uncertified legal claims.'),
        ('16', 'UC016', 'Submit Deposit Receipt', 'Student', 'Uploads security deposit bank transfer payment slip to progress approved tenancy agreement to landlord audit.'),
        ('17', 'UC017', 'Verify Deposit', 'Landlord', 'Landlord audits uploaded deposit receipt, activates tenancy, and pre-generates 6 or 12 monthly rent ledger cycles.'),
        ('18', 'UC018', 'View Accommodation', 'Student', 'Displays assigned room, landlord info, active co-tenants, and dynamic rent shares.'),
        ('19', 'UC019', 'Submit Rent Receipt', 'Student', 'Uploads proof of monthly rental bank transfer against scheduled billing cycles for landlord verification.'),
        ('20', 'UC020', 'Manage Rent Ledger', 'Landlord', 'Inspects billing cycles, verifies submitted receipts, records external payments, and corrects payment states.'),
        ('21', 'UC021', 'Set Lifestyle Preferences', 'Student', 'Records baseline living habits across 8 behavioral dimensions.'),
        ('22', 'UC022', 'Update Matching Priorities', 'Student', 'Configures priority weights (1-3) across the 8 behavioral dimensions.'),
        ('23', 'UC023', 'View Compatible Housemates', 'Student', 'Ranks same-gender roommates using the normalized Weighted Scoring Model.'),
        ('24', 'UC024', 'Send Message', 'Student, Landlord, URHP Admin', 'Dispatches real-time messages with contextual inquiry cards for rooms and housemates.'),
        ('25', 'UC025', 'Manage Notifications', 'Student, Landlord, URHP Admin', 'Displays in-app notifications, marks read status, and configures event notification channel preferences.'),
        ('26', 'UC026', 'Manage Landlord Accounts', 'URHP Admin', 'Inspects landlord directory, suspends non-compliant landlord accounts with audit reasons, and reinstates accounts.'),
        ('27', 'UC027', 'Report Landlord', 'Student', 'Submits a confidential report about suspected Landlord misconduct with category, incident description, optional property reference, and supporting evidence.'),
    ]

    t3_lines = [
        "### 3.1.3 Tabular Use Case Summary",
        "",
        "| No. | Use Case ID | Use Case Name | Primary Actor(s) | Operational Description |",
        "| :---: | :---: | :--- | :--- | :--- |",
    ]
    for num, ucid, name, actor, desc in t3_data:
        t3_lines.append(f"| **{num}** | **{ucid}** | {name} | {actor} | {desc} |")
    new_t3_text = '\n'.join(t3_lines)

    # Replace Table 3 in front_matter_and_31
    t3_pattern = re.compile(r'### 3\.1\.3 Tabular Use Case Summary.*?\|\s*\*\*27\*\*\s*\|\s*\*\*UC027\*\*\s*\|[^\n]+\n', re.DOTALL)
    assert t3_pattern.search(front_matter_and_31), "Could not find Table 3 in front matter"
    front_matter_and_31 = t3_pattern.sub(new_t3_text + '\n', front_matter_and_31)

    # 5. Rebuild Table of Contents in Markdown
    toc_lines = []
    for new_id in NEW_CANONICAL_ORDER:
        is_child = '.' in new_id
        is_umbrella = new_id in NEW_CHILDREN_MAP
        colon = ':' if (is_child or is_umbrella) else ''
        indent = '  ' if is_child else ''
        
        # Name lookup from Table 3 or children
        # Get from new_specs_blocks heading
        m_head = re.match(r'(?:###|####)\s*(\d+(?:\.\d+)+\s+UC\d{3}(?:\.\d+)?:?\s+[^\n\{]+)\s*\{#([^}]+)\}', new_specs_blocks[new_id])
        full_title = m_head.group(1).strip()
        slug = m_head.group(2).strip()
        toc_lines.append(f"{indent}- [{full_title}](#{slug})")

    new_toc_use_cases = '\n'.join(toc_lines)

    # Replace TOC use cases block
    toc_pattern = re.compile(r'(- \[3\.2\.1 UC001 Register Account\].*?- \[3\.2\.\d+ UC\d{3}[^\n]+\])', re.DOTALL)
    assert toc_pattern.search(front_matter_and_31), "Could not find TOC use cases in front matter"
    front_matter_and_31 = toc_pattern.sub(new_toc_use_cases, front_matter_and_31)

    # 6. Rebuild Section 3.2 body
    s32_header = "## 3.2 USE CASE DESCRIPTION {#32-use-case-description}\n\n"
    s32_body = s32_header + ''.join(new_specs_blocks[new_id] for new_id in NEW_CANONICAL_ORDER)

    final_content = front_matter_and_31 + s32_body + tail_text

    with open(md_file, 'w', encoding='utf-8') as f:
        f.write(final_content)

    print(f"Successfully reordered {md_file} to Pilihan 2 canonical lifecycle numbering!")

if __name__ == '__main__':
    reorder_srs()
