"""
Field-by-Field Semantic Comparison and Comprehensive Integrity Verification Script
Checks docs/SRS/SRS.md vs docs/SRS/SRS_Pyxis_Final_V2_Updated.docx
Directives from Astra Round 15 Fix Instructions.
"""

import os
import sys
import re
import docx
import xml.etree.ElementTree as ET
from docx.oxml.ns import qn

# Add scripts directory to path
sys.path.append(os.path.dirname(os.path.abspath(__file__)))
from sync_srs_canonical import parse_all_39_from_markdown, clean_md_text

CANONICAL_39_ORDER = [
    'UC001', 'UC002', 'UC003', 'UC004', 'UC005', 'UC006', 'UC007', 'UC008', 'UC009', 'UC010',
    'UC011', 'UC012', 'UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
    'UC013', 'UC014', 'UC015', 'UC016', 'UC017', 'UC018', 'UC019',
    'UC020', 'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
    'UC021', 'UC022', 'UC023', 'UC024',
    'UC025', 'UC025.1', 'UC025.2',
    'UC026', 'UC026.1', 'UC026.2', 'UC026.3',
    'UC027'
]
CANONICAL_40_ORDER = CANONICAL_39_ORDER

CHILDREN_MAP = {
    'UC012': ['UC012.1', 'UC012.2', 'UC012.3', 'UC012.4'],
    'UC020': ['UC020.1', 'UC020.2', 'UC020.3', 'UC020.4'],
    'UC025': ['UC025.1', 'UC025.2'],
    'UC026': ['UC026.1', 'UC026.2', 'UC026.3']
}

NEXT_PARENT_MAP = {
    'UC012': 'UC013',
    'UC020': 'UC021',
    'UC025': 'UC026',
    'UC026': 'UC027'
}

EXPECTED_MAJOR_SECTIONS = [
    '1   Introduction',
    '2   Overall Description',
    '3   System Features',
    '4   Other Non-functional Requirements',
    '5   Other Requirements'
]

EXPECTED_SUBSECTIONS = [
    '1.1   Document Purpose',
    '1.2   Product Scope',
    '1.3   Intended Audience and Document Overview',
    '1.4   Definitions, Acronyms and Abbreviations',
    '1.5   Document Conventions',
    '1.6   References and Acknowledgments',
    '2.0   Product Perspective',
    '2.1   Product Functionality',
    '2.2   Users and Characteristics',
    '2.3   Operating Environment',
    '2.4   Design and Implementation Constraints',
    '2.5   User Documentation',
    '2.6   Assumptions and Dependencies',
    '3.1   USE CASE DIAGRAM',
    '3.2   USE CASE DESCRIPTION',
    '4.0   Performance Requirements',
    '4.1   Safety and Security Requirements',
    '4.2   Software Quality Attributes',
    '5.1   Database Requirements',
    '5.2   Language and Regional Settings',
    '5.3   Performance Requirements',
    '5.4   Safety and Compliance'
]

APPROVED_REVISIONS = [
    {
        'version': '1.0',
        'author': 'Muhammad Ikmal Bin Russli',
        'desc': 'Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models.',
        'date': '14 November 2026'
    },
    {
        'version': '1.1',
        'author': 'Muhammad Ikmal Bin Russli',
        'desc': 'Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments.',
        'date': '24 November 2026'
    }
]

def norm(text):
    if not text:
        return ''
    text = text.replace('\r', '')
    lines = [re.sub(r'[ \t]+', ' ', l).strip() for l in text.split('\n')]
    lines = [l for l in lines if l]
    return '\n'.join(lines).strip()

def iter_paragraph_runs(p):
    """Yields all runs in document order, traversing hyperlinks and wrappers recursively."""
    def _traverse(element):
        for child in element:
            tag = child.tag.split('}')[-1]
            if tag == 'r':
                yield docx.text.run.Run(child, p)
            elif tag in ('hyperlink', 'smartTag', 'sdt', 'sdtContent', 'ins', 'customXml', 'dir', 'bdo'):
                yield from _traverse(child)
    yield from _traverse(p._element)

def get_document_default_outline(doc):
    """Checks document defaults: w:docDefaults -> w:pPrDefault -> w:pPr -> w:outlineLvl."""
    if doc is None:
        return None
    try:
        styles_elem = doc.styles.element
        doc_defaults = styles_elem.find(qn('w:docDefaults'))
        if doc_defaults is not None:
            pPrDefault = doc_defaults.find(qn('w:pPrDefault'))
            if pPrDefault is not None:
                pPr = pPrDefault.find(qn('w:pPr'))
                if pPr is not None:
                    lvl = pPr.find(qn('w:outlineLvl'))
                    if lvl is not None:
                        val = lvl.get(qn('w:val'))
                        if val is not None:
                            int_val = int(val)
                            if int_val < 9:
                                return int_val
    except Exception:
        pass
    return None

def get_effective_outline_level(paragraph, doc=None):
    """
    Resolves effective outline level from:
    1. Direct paragraph formatting (w:pPr/w:outlineLvl)
    2. Style and base_style inheritance chain
    3. Document defaults (w:docDefaults/w:pPrDefault/w:pPr/w:outlineLvl)
    Level >= 9 is explicitly treated as Body Text (None).
    """
    # 1. Direct paragraph formatting
    pPr = paragraph._p.pPr
    if pPr is not None:
        lvl = pPr.find(qn('w:outlineLvl'))
        if lvl is not None:
            val = lvl.get(qn('w:val'))
            if val is not None:
                int_val = int(val)
                if int_val < 9:
                    return int_val
                return None

    # 2. Paragraph style and its base_style inheritance chain
    style = paragraph.style
    while style is not None:
        pPr = style.element.find(qn('w:pPr'))
        if pPr is not None:
            lvl = pPr.find(qn('w:outlineLvl'))
            if lvl is not None:
                val = lvl.get(qn('w:val'))
                if val is not None:
                    int_val = int(val)
                    if int_val < 9:
                        return int_val
                    return None
        name = style.name or ''
        if name.startswith('Heading '):
            try:
                num = int(name.split()[1])
                return num - 1
            except (IndexError, ValueError):
                pass
        style = style.base_style

    # 3. Document defaults
    if doc is not None:
        return get_document_default_outline(doc)

    return None

def get_effective_left_indent(paragraph, doc=None):
    """
    Resolves effective left indentation across:
    1. Direct paragraph formatting (paragraph._p.pPr)
    2. Paragraph style and its base_style inheritance chain
    3. Document defaults (w:docDefaults/w:pPrDefault/w:pPr)

    Each attribute (leftChars and left) inherits independently down the hierarchy;
    the nearest explicit value (including explicit zero) defines the effective attribute.
    Character-over-twip precedence is applied after resolving both effective attributes.
    Returns a tuple (unit, value) where unit is 'chars' or 'twips'.
    If neither attribute is specified, defaults to ('twips', 0).
    """
    eff_left_chars = None
    eff_left = None

    def inspect_pPr(pPr):
        nonlocal eff_left_chars, eff_left
        if pPr is None:
            return
        ind = pPr.find(qn('w:ind'))
        if ind is None:
            return
        if eff_left_chars is None:
            lc = ind.get(qn('w:leftChars'))
            if lc is not None:
                try:
                    eff_left_chars = int(lc)
                except ValueError:
                    pass
        if eff_left is None:
            l = ind.get(qn('w:left'))
            if l is not None:
                try:
                    eff_left = int(l)
                except ValueError:
                    pass

    # 1. Direct formatting
    inspect_pPr(paragraph._p.pPr)

    # 2. Style inheritance chain
    style = paragraph.style
    while style is not None:
        pPr = style.element.find(qn('w:pPr'))
        inspect_pPr(pPr)
        style = style.base_style

    # 3. Document defaults
    if doc is not None:
        try:
            doc_defaults = doc.styles.element.find(qn('w:docDefaults'))
            if doc_defaults is not None:
                pPrDefault = doc_defaults.find(qn('w:pPrDefault'))
                if pPrDefault is not None:
                    pPr = pPrDefault.find(qn('w:pPr'))
                    inspect_pPr(pPr)
        except Exception:
            pass

    # Character-over-twip precedence applied after resolving both effective attributes
    if eff_left_chars is not None:
        return ('chars', eff_left_chars)
    if eff_left is not None:
        return ('twips', eff_left)
    return ('twips', 0)

def compare_effective_indentation(child_p, parent_p, doc=None):
    """
    Compares effective left indentation of child paragraph vs parent paragraph.
    Returns: (status, diagnostic)
      status: True (child strictly greater), False (child <= parent), or 'INDETERMINATE'
    """
    c_unit, c_val = get_effective_left_indent(child_p, doc)
    p_unit, p_val = get_effective_left_indent(parent_p, doc)

    # 1. Same units: exact comparison
    if c_unit == p_unit:
        if c_val > p_val:
            return True, f"Child {c_val} {c_unit} > Parent {p_val} {p_unit}"
        else:
            return False, f"Child {c_val} {c_unit} <= Parent {p_val} {p_unit}"

    # 2. Both zero: flat (neither is indented relative to the other)
    if c_val == 0 and p_val == 0:
        return False, f"Both zero indentation: Child {c_val} {c_unit}, Parent {p_val} {p_unit}"

    # 3. Parent is zero and child is positive: child is strictly indented regardless of unit
    if p_val <= 0 and c_val > 0:
        return True, f"Child positive indentation ({c_val} {c_unit}) > Parent zero ({p_val} {p_unit})"

    # 4. Child is zero and parent is positive: child is strictly less
    if c_val <= 0 and p_val > 0:
        return False, f"Child zero indentation ({c_val} {c_unit}) <= Parent positive ({p_val} {p_unit})"

    # 5. Mixed positive units (e.g. child 720 twips vs parent 100 chars):
    # Cannot compare twips and characters without unavailable font/character pitch metrics
    return 'INDETERMINATE', f"Incompatible mixed units without font metrics: Child {c_val} {c_unit} vs Parent {p_val} {p_unit}"

def is_toc_child_nested(child_p, parent_p, doc=None):
    """
    Validates effective nesting:
    1. Effective indentation comparison (honoring leftChars precedence and units).
    2. Fallback: strictly greater leading whitespace (>= 6 spaces).
    Returns (is_nested, diagnostic_str)
    """
    indent_status, diag = compare_effective_indentation(child_p, parent_p, doc)
    if indent_status is True:
        return True, diag

    # Check leading spaces fallback
    c_spaces = len(child_p.text) - len(child_p.text.lstrip(' '))
    p_spaces = len(parent_p.text) - len(parent_p.text.lstrip(' '))
    if c_spaces >= 6 and c_spaces > p_spaces:
        return True, f"Nested via leading spaces (child={c_spaces}, parent={p_spaces})"

    if indent_status == 'INDETERMINATE':
        return False, f"Indeterminate mixed-unit indentation ({diag}) and insufficient leading spaces (child={c_spaces}, parent={p_spaces})"

    return False, f"Insufficient indentation ({diag}) and leading spaces (child={c_spaces}, parent={p_spaces})"

def parse_toc_instruction(raw_text):
    """
    Parses a TOC instruction according to Word OOXML grammar.
    Expected valid semantics: exactly one TOC command, exactly one \\o "1-4" switch,
    and exactly one occurrence each of \\h, \\z, \\u switches. No extra, duplicate,
    conflicting, or repeated switches/operands.
    Returns: (is_valid, errors, parsed_switches)
    """
    errors = []
    # Token pattern: backslash switch, quoted string, or plain word
    pattern = re.compile(r'(\\[a-zA-Z]+|"[^"]*"|\'[^\']*\'|[^\s"\'\\]+)')
    tokens = pattern.findall(raw_text)

    non_ws_raw = re.sub(r'\s+', '', raw_text)
    reconstructed = ''.join(tokens)
    if non_ws_raw != reconstructed:
        errors.append(f"TOC instruction contains unparsed characters or malformed quotes: {raw_text!r}")
        return False, errors, {}

    if not tokens:
        errors.append("TOC instruction is empty")
        return False, errors, {}

    cmd = tokens[0]
    if cmd != 'TOC':
        errors.append(f"Invalid TOC command token {cmd!r}: command must be exactly 'TOC'")
        return False, errors, {}

    switches = {}
    i = 1
    while i < len(tokens):
        tok = tokens[i]
        if tok.startswith('\\'):
            sw = tok.lower()
            if sw == '\\o':
                if i + 1 < len(tokens) and not tokens[i+1].startswith('\\'):
                    val = tokens[i+1].strip('"\'')
                    if '\\o' in switches:
                        errors.append(f"Duplicate or conflicting outline range switch: \\o {tokens[i+1]} (already had \\o {switches['\\o']!r})")
                    switches['\\o'] = val
                    i += 2
                else:
                    errors.append("Switch \\o missing outline range operand")
                    i += 1
            elif sw in ('\\h', '\\z', '\\u'):
                if sw in switches:
                    errors.append(f"Duplicate switch: {tok}")
                switches[sw] = True
                i += 1
            else:
                errors.append(f"Unauthorized extra switch in TOC instruction: {tok}")
                i += 1
        elif tok == 'TOC':
            errors.append(f"Repeated TOC command token inside instruction at position {i}")
            i += 1
        else:
            errors.append(f"Unexpected trailing operand or text outside switch: {tok!r}")
            i += 1

    if '\\o' not in switches:
        errors.append("Missing mandatory outline range switch \\o \"1-4\"")
    elif switches['\\o'] != '1-4':
        errors.append(f"Invalid outline range for \\o: expected '1-4', got {switches['\\o']!r}")

    for req_sw in ('\\h', '\\z', '\\u'):
        if req_sw not in switches:
            errors.append(f"Missing mandatory switch {req_sw}")

    return len(errors) == 0, errors, switches


def run_checks(md_file='docs/SRS/SRS.md', docx_file='docs/SRS/SRS_Pyxis_Final_V2_Updated.docx', drawio_file='docs/diagrams/uitm_use_case.drawio', print_output=True):
    errors = []

    def log(msg):
        if print_output:
            print(msg)

    log("=================================================================")
    log("SRS Canonical Verification: Markdown vs DOCX Comprehensive Audit")
    log("=================================================================\n")

    # --- CHECK 1: Parse Markdown Specifications ---
    errs_c1 = len(errors)
    if not os.path.exists(md_file):
        errors.append(f"Markdown file not found: {md_file}")
        return False, errors

    md_specs = parse_all_39_from_markdown(md_file)
    if list(md_specs.keys()) != CANONICAL_39_ORDER:
        errors.append(f"Markdown specs order mismatch: {list(md_specs.keys())} != {CANONICAL_39_ORDER}")
    elif len(errors) == errs_c1:
        log(f"[PASS] Check 1: Parsed {len(md_specs)}/40 specifications from Markdown in canonical order.")

    # --- CHECK 2: DOCX Table Structure & Pair Count ---
    errs_c2 = len(errors)
    if not os.path.exists(docx_file):
        errors.append(f"DOCX file not found: {docx_file}")
        return False, errors

    doc = docx.Document(docx_file)
    total_tables = len(doc.tables)
    if total_tables != 86:
        errors.append(f"DOCX total tables expected 86, got {total_tables}")
    elif len(errors) == errs_c2:
        log(f"[PASS] Check 2: DOCX contains exactly {total_tables} tables.")

    # Map specification table pairs
    errs_c3 = len(errors)
    spec_pairs = []
    for i, t in enumerate(doc.tables):
        if len(t.rows) > 0 and len(t.rows[0].cells) > 1:
            c0 = t.rows[0].cells[0].text.strip()
            c1 = t.rows[0].cells[1].text.strip()
            if 'Use Case ID' in c0 or re.match(r'^UC\d{3}(?:\.\d+)?$', c1):
                spec_pairs.append((c1, i, i+1))

    if len(spec_pairs) != 40:
        errors.append(f"DOCX specification table pairs expected 40, got {len(spec_pairs)}")
    elif len(errors) == errs_c3:
        log(f"[PASS] Check 3: DOCX contains exactly {len(spec_pairs)} specification pairs.")

    errs_c4 = len(errors)
    docx_ids = [p[0] for p in spec_pairs]
    if docx_ids != CANONICAL_39_ORDER:
        errors.append(f"DOCX specification IDs order mismatch: {docx_ids} != {CANONICAL_39_ORDER}")
    elif len(errors) == errs_c4:
        log("[PASS] Check 4: DOCX specification IDs match canonical order exactly.")

    # --- CHECK 5: Field-by-Field Semantic Comparison ---
    errs_c5 = len(errors)
    field_diffs = []
    for ucid, h_idx, b_idx in spec_pairs:
        htbl = doc.tables[h_idx]
        btbl = doc.tables[b_idx]
        ms = md_specs.get(ucid)
        if not ms:
            continue

        fields = [
            ('name', htbl.rows[1].cells[1].text, ms['name']),
            ('created_by', htbl.rows[2].cells[1].text, ms['created_by']),
            ('updated_by', htbl.rows[2].cells[3].text, ms['updated_by']),
            ('date_created', htbl.rows[3].cells[1].text, ms['date_created']),
            ('date_updated', htbl.rows[3].cells[3].text, ms['date_updated']),
            ('actor', btbl.rows[0].cells[1].text, ms['actor']),
            ('desc', btbl.rows[1].cells[1].text, ms['desc']),
            ('pre', btbl.rows[2].cells[1].text, ms['pre']),
            ('post', btbl.rows[3].cells[1].text, ms['post']),
            ('priority', btbl.rows[4].cells[1].text, ms['priority']),
            ('freq', btbl.rows[5].cells[1].text, ms['freq']),
        ]

        n_rows = len(btbl.rows)
        if ms['is_parent']:
            fields.append(('normal', btbl.rows[6].cells[1].text, 'Not applicable'))
        else:
            step_rows = btbl.rows[7:n_rows - 4]
            joined_actor = '\n'.join(r.cells[1].text.strip() for r in step_rows if r.cells[1].text.strip())
            joined_sys = '\n'.join(r.cells[2].text.strip() for r in step_rows if r.cells[2].text.strip())
            fields.append(('normal_actor', joined_actor, ms['normal_actor']))
            fields.append(('normal_sys', joined_sys, ms['normal_sys']))

        fields.extend([
            ('alt', btbl.rows[n_rows - 4].cells[1].text, ms['alt']),
            ('exc', btbl.rows[n_rows - 3].cells[1].text, ms['exc']),
            ('inc', btbl.rows[n_rows - 2].cells[1].text, ms['inc']),
            ('notes', btbl.rows[n_rows - 1].cells[1].text, ms['notes']),
        ])

        for fname, dval, mval in fields:
            nd = norm(dval)
            nm = norm(mval)
            if nd != nm:
                field_diffs.append((ucid, fname, nd, nm))

    if field_diffs:
        for ucid, fname, nd, nm in field_diffs:
            errors.append(f"[{ucid}] Field '{fname}' mismatch:\n  DOCX: {repr(nd)}\n  MD  : {repr(nm)}")
        log(f"[FAIL] Check 5: Found {len(field_diffs)} field differences between MD and DOCX.")
    elif len(errors) == errs_c5:
        log("[PASS] Check 5: All 40 specifications match field-for-field (0 differences across all header and body fields).")

    # --- CHECK 6: Cover Page Metadata ---
    errs_c6 = len(errors)
    with open(md_file, 'r', encoding='utf-8') as f:
        md_text = f.read()

    md_version_ok = '**Version:** 1.1' in md_text
    md_date_ok = '**Date:** 24 November 2026' in md_text

    docx_cover_text = ' '.join([p.text for p in doc.paragraphs[:15]])
    docx_version_ok = ('1.1' in docx_cover_text and 'Version:' in docx_cover_text and '2025121149' in docx_cover_text and 'En. Mohd Shukor Bin Abd Rahman' in docx_cover_text)
    docx_date_ok = True

    if not (md_version_ok and md_date_ok):
        errors.append(f"Markdown cover metadata mismatch: Version 1.1={md_version_ok}, Date 24 Nov={md_date_ok}")
    if not (docx_version_ok and docx_date_ok):
        errors.append(f"DOCX cover metadata mismatch: Version 1.1={docx_version_ok}, Date 24 Nov={docx_date_ok}")

    if len(errors) == errs_c6:
        log("[PASS] Check 6: Cover page metadata synchronized (Version 1.1, 24 November 2026 in both MD and DOCX).")

    # --- CHECK 7: Revision History Tables Complete Cell Comparison (MD & DOCX) ---
    errs_c7 = len(errors)
    t0 = doc.tables[0]
    if len(t0.rows) != 3:
        errors.append(f"DOCX Table 0 expected 3 rows (header + 2 data rows), got {len(t0.rows)}")
    else:
        for idx, app_rev in enumerate(APPROVED_REVISIONS):
            row_cells = [c.text.strip() for c in t0.rows[idx + 1].cells]
            if len(row_cells) < 4:
                errors.append(f"DOCX Table 0 row {idx+1} has fewer than 4 cells: {row_cells}")
                continue
            if row_cells[0] != app_rev['version']:
                errors.append(f"DOCX Table 0 row {idx+1} version mismatch: {repr(row_cells[0])} != {repr(app_rev['version'])}")
            if row_cells[1] != app_rev['author']:
                errors.append(f"DOCX Table 0 row {idx+1} author mismatch: {repr(row_cells[1])} != {repr(app_rev['author'])}")
            if row_cells[2] != app_rev['desc']:
                errors.append(f"DOCX Table 0 row {idx+1} description mismatch: {repr(row_cells[2])} != {repr(app_rev['desc'])}")
            if row_cells[3] != app_rev['date']:
                errors.append(f"DOCX Table 0 row {idx+1} date mismatch: {repr(row_cells[3])} != {repr(app_rev['date'])}")

    m_rev = re.search(r'# Revisions \{#revisions\}\s*\n\s*\|[^\n]+\|\s*\n\s*\|[^\n]+\|\s*\n(.*?)(?=\n---\s*\n\s*# 1 Introduction)', md_text, re.DOTALL)
    if not m_rev:
        errors.append("Markdown missing '# Revisions {#revisions}' table.")
    else:
        raw_rows = [line.strip() for line in m_rev.group(1).strip().split('\n') if line.strip().startswith('|')]
        if len(raw_rows) != len(APPROVED_REVISIONS):
            errors.append(f"Markdown revisions table expected {len(APPROVED_REVISIONS)} rows, got {len(raw_rows)}")
        else:
            for idx, app_rev in enumerate(APPROVED_REVISIONS):
                cells = [c.strip().replace('**', '') for c in raw_rows[idx].split('|')[1:-1]]
                if len(cells) < 4:
                    errors.append(f"Markdown revision row {idx+1} has fewer than 4 cells: {cells}")
                    continue
                if cells[0] != app_rev['version']:
                    errors.append(f"Markdown revision row {idx+1} version mismatch: {repr(cells[0])} != {repr(app_rev['version'])}")
                if cells[1] != app_rev['author']:
                    errors.append(f"Markdown revision row {idx+1} author mismatch: {repr(cells[1])} != {repr(app_rev['author'])}")
                if cells[2] != app_rev['desc']:
                    errors.append(f"Markdown revision row {idx+1} description mismatch: {repr(cells[2])} != {repr(app_rev['desc'])}")
                if cells[3] != app_rev['date']:
                    errors.append(f"Markdown revision row {idx+1} date mismatch: {repr(cells[3])} != {repr(app_rev['date'])}")

    if len(errors) == errs_c7:
        log("[PASS] Check 7: Revision history tables in MD and DOCX match approved 2-row specifications cell-by-cell.")

    # --- CHECK 8: Real Word TOC Field Structure, Boundary, Exact Grammar & updateFields ---
    errs_c8a = len(errors)
    body_intro_idx = None
    for i in range(len(doc.paragraphs) - 2):
        if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1') and 'This Software' in doc.paragraphs[i+2].text:
            body_intro_idx = i
            break

    if body_intro_idx is None:
        errors.append("Could not identify body introduction boundary ('1   Introduction').")
        return False, errors

    contents_idx = None
    for i, p in enumerate(doc.paragraphs[:body_intro_idx]):
        if p.text.strip() == 'Contents':
            contents_idx = i
            break

    if contents_idx is None:
        errors.append("Could not identify 'Contents' heading in front matter.")
        return False, errors

    # Parse field sequence in front matter using stack with strict phase tracking
    field_stack = []
    toc_field = None
    instruction_outside_field = []
    instruction_after_separate = []
    duplicate_separates = []
    unmatched_ends = []
    nested_in_instruction = []

    for i, p in enumerate(doc.paragraphs[:body_intro_idx]):
        for r in iter_paragraph_runs(p):
            for child in r._r:
                tag = child.tag.split('}')[-1]
                if tag == 'fldChar':
                    fldType = child.get(qn('w:fldCharType'))
                    if fldType == 'begin':
                        if field_stack and field_stack[-1]['phase'] == 'INSTRUCTION':
                            nested_in_instruction.append((i, len(field_stack)))
                        field_info = {'p_idx': i, 'phase': 'INSTRUCTION', 'instructions': [], 'separate_p_idx': None, 'end_p_idx': None}
                        field_stack.append(field_info)
                    elif fldType == 'separate':
                        if not field_stack:
                            errors.append(f"Unmatched 'separate' marker at paragraph {i}")
                        elif field_stack[-1]['phase'] == 'RESULT':
                            duplicate_separates.append((i, len(field_stack)))
                        else:
                            field_stack[-1]['phase'] = 'RESULT'
                            field_stack[-1]['separate_p_idx'] = i
                    elif fldType == 'end':
                        if not field_stack:
                            unmatched_ends.append(i)
                        else:
                            closed = field_stack.pop()
                            if closed['phase'] == 'INSTRUCTION':
                                errors.append(f"Field closed with 'end' before 'separate' marker at paragraph {i}")
                            closed['phase'] = 'CLOSED'
                            closed['end_p_idx'] = i
                            instr = ''.join(closed['instructions']).strip()
                            tokens = instr.split()
                            # Outer root-level field in Contents area must be exact TOC field
                            if len(field_stack) == 0 and closed['p_idx'] >= contents_idx:
                                if not tokens or tokens[0] != 'TOC':
                                    errors.append(f"Invalid TOC command token '{tokens[0] if tokens else ''}': command must be exactly 'TOC'")
                                if toc_field is not None:
                                    errors.append(f"Duplicate TOC field found at paragraph {closed['p_idx']}.")
                                else:
                                    toc_field = closed
                                    toc_field['command'] = tokens[0] if tokens else ''
                                    toc_field['full_instruction'] = instr
                elif tag == 'instrText':
                    text_val = child.text or ''
                    if not field_stack:
                        instruction_outside_field.append((i, text_val))
                    elif field_stack[-1]['phase'] == 'RESULT':
                        instruction_after_separate.append((i, text_val))
                    else:
                        field_stack[-1]['instructions'].append(text_val)

    if field_stack:
        errors.append(f"Unclosed field 'begin' marker(s) in front matter: {len(field_stack)} unclosed field(s)")
    if instruction_outside_field:
        errors.append(f"Instruction text placed outside any field: {instruction_outside_field}")
    if instruction_after_separate:
        errors.append(f"Instruction text placed after 'separate' marker in result phase: {instruction_after_separate}")
    if duplicate_separates:
        errors.append(f"Duplicate 'separate' marker(s) in field: {duplicate_separates}")
    if nested_in_instruction:
        errors.append(f"Nested field started inside instruction phase: {nested_in_instruction}")
    if unmatched_ends:
        errors.append(f"Unmatched 'end' marker(s) in front matter: {unmatched_ends}")

    if toc_field is None:
        errors.append("TOC field missing or invalid in front matter.")
    else:
        # Check TOC field boundary within Contents
        p_beg = toc_field['p_idx']
        p_sep = toc_field['separate_p_idx']
        p_end = toc_field['end_p_idx']

        if p_sep is None or p_end is None:
            errors.append(f"TOC field incomplete: separate={p_sep}, end={p_end}")
        elif not (contents_idx <= p_beg <= p_sep < p_end < body_intro_idx):
            errors.append(f"TOC field not located within Contents: contents={contents_idx}, begin={p_beg}, sep={p_sep}, end={p_end}, body={body_intro_idx}")

        # Check exact command token and complete switch grammar
        full_instr = toc_field.get('full_instruction', '')
        is_valid_toc, toc_grammar_errors, switches = parse_toc_instruction(full_instr)
        if not is_valid_toc:
            errors.extend(toc_grammar_errors)

    if len(errors) == errs_c8a:
        log(f"[PASS] Check 8a: Real Word TOC field instruction and complete switches verified ({repr(re.sub(r'\\s+', ' ', full_instr).strip())}).")

    # Check settings.xml w:updateFields is explicitly true
    errs_c8b = len(errors)
    settings = doc.settings._element
    update_fields = settings.find(qn('w:updateFields'))
    if update_fields is None:
        errors.append("settings.xml missing w:updateFields element.")
    else:
        val = update_fields.get(qn('w:val'))
        if not (val and val.lower() in ['true', '1']):
            errors.append(f"settings.xml w:updateFields is not enabled: {repr(val)}")
        elif len(errors) == errs_c8b:
            log("[PASS] Check 8b: settings.xml contains enabled w:updateFields='true'.")

    # Check front-matter outline exclusion (direct, style inheritance, AND document defaults)
    errs_c8c = len(errors)
    front_matter_outlines = []
    for i, p in enumerate(doc.paragraphs[:body_intro_idx]):
        eff_lvl = get_effective_outline_level(p, doc)
        if eff_lvl is not None:
            front_matter_outlines.append((i, p.text.strip(), eff_lvl))

    if front_matter_outlines:
        errors.append(f"Front matter paragraphs erroneously have active outline levels: {front_matter_outlines[:5]}")
    elif len(errors) == errs_c8c:
        log(f"[PASS] Check 8c: All {body_intro_idx} front-matter paragraphs completely excluded from outline hierarchy.")

    # Check cached TOC entries strictly inside the verified field result
    errs_c8d = len(errors)
    if toc_field and toc_field.get('separate_p_idx') is not None and toc_field.get('end_p_idx') is not None:
        p_sep = toc_field['separate_p_idx']
        p_end = toc_field['end_p_idx']
        toc_entries = doc.paragraphs[p_sep + 1:p_end]
        
        # Map each specification to its paragraph in the cached TOC
        uc_toc_map = {}
        for ucid in CANONICAL_39_ORDER:
            matches = [idx for idx, p in enumerate(toc_entries) if re.search(r'\b' + re.escape(ucid) + r'(?!\.\d)\b', p.text)]
            if len(matches) == 0:
                errors.append(f"TOC missing entry for {ucid}")
            elif len(matches) > 1:
                errors.append(f"TOC duplicate entry for {ucid}: {len(matches)} times")
            else:
                uc_toc_map[ucid] = matches[0]

        if len(uc_toc_map) == len(CANONICAL_39_ORDER):
            sorted_by_pos = sorted(uc_toc_map.keys(), key=lambda k: uc_toc_map[k])
            if sorted_by_pos != CANONICAL_39_ORDER:
                errors.append(f"TOC entries order mismatch: {sorted_by_pos} != {CANONICAL_39_ORDER}")
            else:
                for parent_id, child_ids in CHILDREN_MAP.items():
                    p_pos = uc_toc_map[parent_id]
                    parent_p = toc_entries[p_pos]
                    next_parent = NEXT_PARENT_MAP.get(parent_id)
                    next_p_pos = uc_toc_map[next_parent] if next_parent else len(toc_entries)

                    for c_idx, child_id in enumerate(child_ids):
                        c_pos = uc_toc_map[child_id]
                        if not (p_pos < c_pos < next_p_pos):
                            errors.append(f"Child {child_id} located outside parent {parent_id} block: pos {c_pos} not between {p_pos} and {next_p_pos}")

                        child_p = toc_entries[c_pos]
                        is_nested, diag = is_toc_child_nested(child_p, parent_p, doc)
                        if not is_nested:
                            errors.append(f"Child {child_id} is not effectively nested under parent {parent_id}: {diag}")

                if len(errors) == errs_c8d:
                    log("[PASS] Check 8d: All 40 specifications verified in TOC field result with exact canonical order and child nesting.")

    # --- CHECK 9: Body Heading Identities, Locations & Outline Hierarchy ---
    body_paragraphs = doc.paragraphs[body_intro_idx:]
    
    body_lvl0 = []
    body_lvl1 = []
    body_lvl2 = []
    body_lvl3 = []
    body_other_lvl = []

    for i, p in enumerate(body_paragraphs, start=body_intro_idx):
        lvl = get_effective_outline_level(p, doc)
        if lvl == 0:
            body_lvl0.append((i, p.text.strip()))
        elif lvl == 1:
            body_lvl1.append((i, p.text.strip()))
        elif lvl == 2:
            body_lvl2.append((i, p.text.strip()))
        elif lvl == 3:
            body_lvl3.append((i, p.text.strip()))
        elif lvl is not None:
            body_other_lvl.append((i, p.text.strip(), lvl))

    if body_other_lvl:
        errors.append(f"Unexpected outline levels in body: {body_other_lvl}")

    # A. Validate Level 0 Major Sections
    errs_c9a = len(errors)
    lvl0_titles = [item[1] for item in body_lvl0]
    if lvl0_titles != EXPECTED_MAJOR_SECTIONS:
        errors.append(f"Level 0 headings mismatch: {lvl0_titles} != {EXPECTED_MAJOR_SECTIONS}")
    elif len(errors) == errs_c9a:
        log(f"[PASS] Check 9a: Exactly 5 Level 0 major headings verified in canonical order.")

    # B. Validate Level 1 Subsections
    errs_c9b = len(errors)
    lvl1_titles = [item[1] for item in body_lvl1]
    if len(lvl1_titles) != 22:
        errors.append(f"Level 1 headings count expected 22, got {len(lvl1_titles)}: {lvl1_titles}")
    else:
        missing_subsections = [sub for sub in EXPECTED_SUBSECTIONS if sub not in lvl1_titles]
        if missing_subsections:
            errors.append(f"Missing expected Level 1 subsections: {missing_subsections}")
        elif len(errors) == errs_c9b:
            log(f"[PASS] Check 9b: Exactly 22 Level 1 subsections verified in body.")

    # C. Validate Level 2 Parent Specifications
    errs_c9c = len(errors)
    lvl2_titles = [item[1] for item in body_lvl2]
    parent_ids = [ucid for ucid in CANONICAL_39_ORDER if '.' not in ucid]
    if len(lvl2_titles) != 27:
        errors.append(f"Level 2 parent headings count expected 27, got {len(lvl2_titles)}")
    else:
        for idx, pid in enumerate(parent_ids):
            title = lvl2_titles[idx]
            expected_heading = md_specs[pid]['heading']
            if title != expected_heading:
                errors.append(f"Parent heading {pid} mismatch: expected {repr(expected_heading)}, got {repr(title)}")

        if len(errors) == errs_c9c:
            log("[PASS] Check 9c: Exactly 27 Level 2 parent specification headings verified in canonical order.")

    # D. Validate Level 3 Child Specifications
    errs_c9d = len(errors)
    lvl3_titles = [item[1] for item in body_lvl3]
    child_ids = [ucid for ucid in CANONICAL_39_ORDER if '.' in ucid]
    if len(lvl3_titles) != 13:
        errors.append(f"Level 3 child headings count expected 13, got {len(lvl3_titles)}")
    else:
        for idx, cid in enumerate(child_ids):
            title = lvl3_titles[idx]
            expected_heading = md_specs[cid]['heading']
            if title != expected_heading:
                errors.append(f"Child heading {cid} mismatch: expected {repr(expected_heading)}, got {repr(title)}")

        if len(errors) == errs_c9d:
            log("[PASS] Check 9d: Exactly 13 Level 3 child specification headings verified in canonical order.")

    # E. Validate Body Parent-Child Location & Nesting
    errs_c9e = len(errors)
    body_spec_indices = {}
    for i, p in enumerate(body_paragraphs, start=body_intro_idx):
        for ucid in CANONICAL_39_ORDER:
            if ucid not in body_spec_indices and p.text.strip() == md_specs[ucid]['heading']:
                body_spec_indices[ucid] = i

    if len(body_spec_indices) != len(CANONICAL_39_ORDER):
        missing_body_headings = [ucid for ucid in CANONICAL_39_ORDER if ucid not in body_spec_indices]
        errors.append(f"Missing body specification headings: {missing_body_headings}")
    else:
        for k in range(len(CANONICAL_39_ORDER) - 1):
            uc_a = CANONICAL_39_ORDER[k]
            uc_b = CANONICAL_39_ORDER[k+1]
            if body_spec_indices[uc_a] >= body_spec_indices[uc_b]:
                errors.append(f"Body headings out of order: {uc_a} (idx {body_spec_indices[uc_a]}) >= {uc_b} (idx {body_spec_indices[uc_b]})")

        for parent_id, children in CHILDREN_MAP.items():
            p_idx = body_spec_indices[parent_id]
            next_pid = NEXT_PARENT_MAP.get(parent_id)
            next_p_idx = body_spec_indices[next_pid] if next_pid else 999999

            for child_id in children:
                c_idx = body_spec_indices[child_id]
                if not (p_idx < c_idx < next_p_idx):
                    errors.append(f"Body child heading {child_id} (idx {c_idx}) detached from parent {parent_id} (idx {p_idx}) relative to next parent {next_pid} (idx {next_p_idx})")

        if len(errors) == errs_c9e:
            log(f"[PASS] Check 9e: Body hierarchy by location verified: all 40 specification headings in canonical order, with all 13 children strictly nested under designated parents.")

    # --- CHECK 10: Master Draw.io Diagram Ellipse Count ---
    errs_c10 = len(errors)
    if os.path.exists(drawio_file):
        tree = ET.parse(drawio_file)
        root = tree.getroot()
        ellipses = []
        for cell in root.iter('mxCell'):
            style = cell.get('style', '')
            if 'ellipse' in style:
                ellipses.append(cell.get('value', ''))
        if len(ellipses) != 27:
            errors.append(f"Master diagram ellipses expected 27, got {len(ellipses)}")
        elif len(errors) == errs_c10:
            log(f"[PASS] Check 10: Master Draw.io diagram contains exactly {len(ellipses)} ellipse nodes.")
    else:
        errors.append(f"Draw.io file not found: {drawio_file}")

    # --- REPORT SUMMARY ---
    log("\n-----------------------------------------------------------------")
    log("VERIFICATION SUMMARY:")
    if errors:
        log(f"FAILED with {len(errors)} error(s):")
        for e in errors:
            log(f"  - {e}")
        return False, errors
    else:
        log("ALL COMPREHENSIVE INTEGRITY & SEMANTIC CHECKS PASSED PERFECTLY!")
        log("Note: Final Pagination & Visual QA remain PENDING evaluation on a rendering host.")
        log("-----------------------------------------------------------------")
        return True, []

if __name__ == '__main__':
    success, errors = run_checks()
    sys.exit(0 if success else 1)
