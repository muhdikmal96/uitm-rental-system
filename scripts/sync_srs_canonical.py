"""
Canonical synchronization script for Pilihan 2 (Domain Lifecycle Ordering) & Iman DSMS Standard:
1. Update docs/SRS/SRS.md cover metadata and revisions table.
2. Parse Section 1 (1.1 - 1.6) & all 40 Use Case specifications from docs/SRS/SRS.md.
3. Rebuild Cover Page matching Iman's official UiTM SRS cover layout (centered UiTM crest, right-aligned metadata).
4. Synchronize Section 1 (1.1 - 1.6, 1.6.1, 1.6.2) & Table 1 Definitions into DOCX.
5. Embed freshly exported Use Case Diagram PNG (docs/diagrams/uitm_use_case.png) into Section 3.1.
6. Synchronize all 40 Use Case specifications into docs/SRS/SRS_Pyxis_Final_V2_Updated.docx:
   - Compact spacer gap (~4pt) between UC header and body tables.
   - Split Normal Course of Events into individual step rows matching Iman's SRS, with keep_with_next on column header.
   - Strip w:tblHeader from all UC Key-Value tables (keep tblHeader only on true multi-row data tables 0..3).
   - Apply w:cantSplit across 100% of table rows in all 86 tables.
7. Build real Word TOC field structure with Section 1.1-1.6 + all 40 specifications (13 nested children).
8. Enforce UiTM thesis typography: Times New Roman 12pt across Normal style and document defaults.
"""

import io
import os
import re
from copy import deepcopy
from PIL import Image
import docx
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Pt
from docx.table import Table

CANONICAL_40_ORDER = [
    'UC001', 'UC002', 'UC003', 'UC004', 'UC005', 'UC006', 'UC007', 'UC008', 'UC009', 'UC010', 'UC011',
    'UC012', 'UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
    'UC013', 'UC014', 'UC015', 'UC016', 'UC017', 'UC018', 'UC019',
    'UC020', 'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
    'UC021', 'UC022', 'UC023', 'UC024',
    'UC025', 'UC025.1', 'UC025.2',
    'UC026', 'UC026.1', 'UC026.2', 'UC026.3',
    'UC027'
]
CANONICAL_39_ORDER = CANONICAL_40_ORDER

CHILDREN_MAP = {
    'UC012': ['UC012.1', 'UC012.2', 'UC012.3', 'UC012.4'],
    'UC020': ['UC020.1', 'UC020.2', 'UC020.3', 'UC020.4'],
    'UC025': ['UC025.1', 'UC025.2'],
    'UC026': ['UC026.1', 'UC026.2', 'UC026.3'],
}

DEFAULT_MD = 'docs/SRS/SRS.md'
DEFAULT_BASE = 'docs/SRS/SRS_Pyxis_Final V2.docx'
DEFAULT_OUT = 'docs/SRS/SRS_Pyxis_Final_V2_Updated.docx'
COVER_LOGO_PATH = 'docs/diagrams/uitm_logo_cover.jpg'
UC_DIAGRAM_PNG_PATH = 'docs/diagrams/uitm_use_case.png'


# --- STEP 1: UPDATE docs/SRS/SRS.md COVER & REVISIONS ---

def update_srs_markdown(md_file=DEFAULT_MD):
    with open(md_file, 'r', encoding='utf-8') as f:
        content = f.read()

    # Update cover version and date cleanly
    content = re.sub(r'\*\*(?:Document )?Version:\*\*\s*[^\n]+', '**Version:** 1.1  ', content)
    content = re.sub(r'\*\*Date:\*\*\s*[^\n]+', '**Date:** 24 November 2026', content)

    # Ensure clean 2-row Revisions Table matching DOCX Table 0
    clean_revisions = (
        "# Revisions {#revisions}\n\n"
        "| Version | Primary Author(s) | Description of Version | Date Completed |\n"
        "| :---: | :--- | :--- | :---: |\n"
        "| **1.0** | Muhammad Ikmal Bin Russli | Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models. | 14 November 2026 |\n"
        "| **1.1** | Muhammad Ikmal Bin Russli | Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments. | 24 November 2026 |"
    )

    content = re.sub(
        r'# Revisions \{#revisions\}.*?(?=\n---\s*\n\s*# 1 Introduction)',
        clean_revisions,
        content,
        flags=re.DOTALL
    )

    with open(md_file, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Step 1 Complete: {md_file} cover and revisions synchronized to Version 1.1 (24 November 2026).")


# --- STEP 2: PARSE SECTION 1 & ALL 40 SPECIFICATIONS FROM docs/SRS/SRS.md ---

def clean_md_text(t):
    if not t:
        return ''
    t = t.strip()
    t = re.sub(r'<br\s*/?>', '\n', t)
    t = re.sub(r'\*\*(.*?)\*\*', r'\1', t)
    lines = [re.sub(r'[ \t]+', ' ', line).strip() for line in t.split('\n')]
    return '\n'.join(lines).strip()

def strip_inline_md(t):
    t = re.sub(r'\*\*(.*?)\*\*', r'\1', t)
    t = re.sub(r'\*(.*?)\*', r'\1', t)
    t = re.sub(r'`(.*?)`', r'\1', t)
    return t.strip()

def parse_section1_from_markdown(md_file=DEFAULT_MD):
    with open(md_file, 'r', encoding='utf-8') as f:
        text = f.read()

    m = re.search(r'# 1 Introduction \{#1-introduction\}\n(.*?)(?=\n---\s*\n\s*# 2 Overall Description)', text, re.DOTALL)
    if not m:
        raise ValueError("Could not parse Section 1 from Markdown")

    sec1_body = m.group(1)
    # Split into 1.1..1.6 subsections
    parts = re.split(r'(?=^## 1\.\d+\s+)', sec1_body, flags=re.MULTILINE)
    sections = []
    defs_rows = []
    for part in parts:
        part = part.strip()
        if not part.startswith('## 1.'):
            continue
        lines = part.splitlines()
        raw_head = lines[0]
        m_h = re.match(r'^## (1\.\d+)\s+(.+?)\s*\{#[^}]+\}', raw_head)
        if not m_h:
            continue
        sec_num = m_h.group(1)
        sec_title = m_h.group(2)
        docx_heading = f"{sec_num}   {sec_title}"

        items = []
        table_lines = [l for l in lines[1:] if l.strip().startswith('|')]
        if table_lines:
            for tl in table_lines:
                if re.match(r'^\|\s*:?---', tl):
                    continue
                cols = [strip_inline_md(c.strip()) for c in tl.strip('|').split('|')]
                if len(cols) >= 2:
                    defs_rows.append((cols[0], cols[1]))
        else:
            # Collect paragraphs and ### 1.6.x subheadings
            buf = []
            for l in lines[1:]:
                ls = l.strip()
                if not ls:
                    if buf:
                        items.append(('p', strip_inline_md(' '.join(buf))))
                        buf = []
                elif ls.startswith('### '):
                    if buf:
                        items.append(('p', strip_inline_md(' '.join(buf))))
                        buf = []
                    sub_txt = ls[4:].strip()
                    m_sub = re.match(r'^(1\.\d+\.\d+)\s+(.+)$', sub_txt)
                    if m_sub:
                        items.append(('sub', f"{m_sub.group(1)}   {m_sub.group(2)}"))
                    else:
                        items.append(('sub', sub_txt))
                else:
                    buf.append(ls)
            if buf:
                items.append(('p', strip_inline_md(' '.join(buf))))

        sections.append({
            'num': sec_num,
            'heading': docx_heading,
            'items': items,
            'is_table': bool(table_lines),
        })

    return sections, defs_rows

def parse_all_39_from_markdown(md_file=DEFAULT_MD):
    with open(md_file, 'r', encoding='utf-8') as f:
        text = f.read()

    sections = re.split(r'(?=(?:###|####)\s*3\.2\.\d+)', text)
    uc_sections = [s for s in sections if re.match(r'(?:###|####)\s*3\.2\.\d+', s.strip())]

    specs = {}
    for s in uc_sections:
        if '# 4 Other Non-functional Requirements' in s:
            s = s.split('# 4 Other Non-functional Requirements')[0]

        m_id = re.search(r'\|\s*Use Case ID:\s*\|\s*([^\s\|]+)', s)
        if not m_id:
            continue
        ucid = m_id.group(1).strip()

        m_head = re.match(r'(?:###|####)\s*(\d+(?:\.\d+)+\s+[^\{\n]+)', s.strip())
        heading_text = m_head.group(1).strip() if m_head else ''

        m_name = re.search(r'\|\s*\*\*Use Case Name:\*\*\s*\|\s*([^\|]+)', s)
        m_created_by = re.search(r'\|\s*\*\*Created By:\*\*\s*\|\s*([^\|]+)', s)
        m_updated_by = re.search(r'\|\s*\*\*Last Updated By:\*\*\s*\|\s*([^\|]+)', s)
        m_date_created = re.search(r'\|\s*\*\*Date Created:\*\*\s*\|\s*([^\|]+)', s)
        m_date_updated = re.search(r'\|\s*\*\*Date Last Updated:\*\*\s*\|\s*([^\|]+)', s)

        m_actor = re.search(r'\|\s*Actor:\s*\|\s*([^\|]+)', s)
        m_desc = re.search(r'\|\s*\*\*Description:\*\*\s*\|\s*([^\|]+)', s)
        m_pre = re.search(r'\|\s*\*\*Preconditions:\*\*\s*\|\s*([^\|]+)', s)
        m_post = re.search(r'\|\s*\*\*Postconditions:\*\*\s*\|\s*([^\|]+)', s)
        m_prio = re.search(r'\|\s*\*\*Priority:\*\*\s*\|\s*([^\|]+)', s)
        m_freq = re.search(r'\|\s*\*\*Frequency of Use:\*\*\s*\|\s*([^\|]+)', s)

        is_parent = ucid in CHILDREN_MAP

        if is_parent:
            normal_actor = 'Not applicable'
            normal_sys = 'Not applicable'
        else:
            m_norm = re.search(
                r'\|\s*\*\*Normal Course of Events:\*\*\s*\|\s*\*\*Actor Action\*\*\s*\|\s*\*\*System Response\*\*\s*\|\s*\n\|\s*\|\s*([^\|]+)\|\s*([^\|]+)\|',
                s
            )
            if m_norm:
                normal_actor = clean_md_text(m_norm.group(1))
                normal_sys = clean_md_text(m_norm.group(2))
            else:
                normal_actor = 'Not applicable'
                normal_sys = 'Not applicable'

        m_alt = re.search(r'\|\s*\*\*Alternative Courses:\*\*\s*\|\s*([^\|]+)', s)
        m_exc = re.search(r'\|\s*\*\*Exceptions:\*\*\s*\|\s*([^\|]+)', s)
        m_inc = re.search(r'\|\s*\*\*Includes(?:/Extends)?:\*\*\s*\|\s*([^\|]+)', s)
        m_notes = re.search(r'\|\s*\*\*Notes and Issues:\*\*\s*\|\s*([^\|]+)', s)

        specs[ucid] = {
            'id': ucid,
            'name': clean_md_text(m_name.group(1)) if m_name else '',
            'heading': heading_text,
            'created_by': clean_md_text(m_created_by.group(1)) if m_created_by else 'Muhammad Ikmal Bin Russli',
            'updated_by': clean_md_text(m_updated_by.group(1)) if m_updated_by else 'Muhammad Ikmal Bin Russli',
            'date_created': clean_md_text(m_date_created.group(1)) if m_date_created else '',
            'date_updated': clean_md_text(m_date_updated.group(1)) if m_date_updated else '24 November 2026',
            'actor': clean_md_text(m_actor.group(1)) if m_actor else '',
            'desc': clean_md_text(m_desc.group(1)) if m_desc else '',
            'pre': clean_md_text(m_pre.group(1)) if m_pre else '',
            'post': clean_md_text(m_post.group(1)) if m_post else '',
            'priority': clean_md_text(m_prio.group(1)) if m_prio else '',
            'freq': clean_md_text(m_freq.group(1)) if m_freq else '',
            'is_parent': is_parent,
            'normal_actor': normal_actor,
            'normal_sys': normal_sys,
            'alt': clean_md_text(m_alt.group(1)) if m_alt else 'Not Applicable',
            'exc': clean_md_text(m_exc.group(1)) if m_exc else 'Not Applicable',
            'inc': clean_md_text(m_inc.group(1)) if m_inc else 'Not Applicable',
            'notes': clean_md_text(m_notes.group(1)) if m_notes else 'Not Applicable',
        }

    print(f"Step 2 Complete: Parsed exactly {len(specs)} use case specifications from Markdown.")
    return specs


# --- STEP 3: HELPER FUNCTIONS & STYLING ---

def set_cell_text(cell, text, font_size_pt=10.5, bold=None, keep_with_next=False):
    cell.text = text
    for p in cell.paragraphs:
        p.paragraph_format.space_before = Pt(1.5)
        p.paragraph_format.space_after = Pt(1.5)
        p.paragraph_format.line_spacing = 1.05
        p.paragraph_format.keep_with_next = keep_with_next
        for r in p.runs:
            r.font.name = 'Times New Roman'
            r.font.size = Pt(font_size_pt)
            if bold is not None:
                r.bold = bold

def set_compact_cell_margins(cell, top=45, bottom=45, left=90, right=90):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = tcPr.find(qn('w:tcMar'))
    if tcMar is None:
        tcMar = OxmlElement('w:tcMar')
        tcPr.append(tcMar)
    for side, val in [('top', top), ('bottom', bottom), ('left', left), ('right', right)]:
        el = tcMar.find(qn(f'w:{side}'))
        if el is None:
            el = OxmlElement(f'w:{side}')
            tcMar.append(el)
        el.set(qn('w:w'), str(val))
        el.set(qn('w:type'), 'dxa')

def format_spacer_paragraph(p, half_points=20):
    """Set a clean ~10pt spacer paragraph between UC header and body tables."""
    p.text = ''
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(0)
    p.paragraph_format.line_spacing = 1.0
    pPr = p._p.get_or_add_pPr()
    rPr = pPr.find(qn('w:rPr'))
    if rPr is None:
        rPr = OxmlElement('w:rPr')
        pPr.append(rPr)
    for tag_name in ['w:sz', 'w:szCs']:
        el = rPr.find(qn(tag_name))
        if el is None:
            el = OxmlElement(tag_name)
            rPr.append(el)
        el.set(qn('w:val'), str(half_points))

def split_steps_into_groups(normal_actor, normal_sys):
    """Group Actor steps (1., 2., ...) with matching System Response steps (1.1, 1.2, ...)."""
    actor_lines = [l.strip() for l in normal_actor.split('\n') if l.strip()]
    sys_lines = [l.strip() for l in normal_sys.split('\n') if l.strip()]

    actor_groups = []
    for line in actor_lines:
        m = re.match(r'^(\d+)\.\s*', line)
        if m:
            actor_groups.append((m.group(1), [line]))
        elif actor_groups:
            actor_groups[-1][1].append(line)
        else:
            actor_groups.append(('1', [line]))

    if not actor_groups:
        return [('\n'.join(actor_lines), '\n'.join(sys_lines))]

    sys_map = {num: [] for num, _ in actor_groups}
    current_num = actor_groups[0][0]
    for sline in sys_lines:
        ms = re.match(r'^(\d+)\.\d+', sline)
        if ms and ms.group(1) in sys_map:
            current_num = ms.group(1)
        sys_map[current_num].append(sline)

    result = []
    for num, a_list in actor_groups:
        result.append(('\n'.join(a_list), '\n'.join(sys_map[num])))
    return result

def set_paragraph_outline(paragraph, level):
    pPr = paragraph._p.get_or_add_pPr()
    for child in pPr.findall(qn('w:outlineLvl')):
        pPr.remove(child)
    elem = OxmlElement('w:outlineLvl')
    elem.set(qn('w:val'), str(level))
    pPr.append(elem)

def strip_paragraph_outline(paragraph):
    pPr = paragraph._p.pPr
    if pPr is not None:
        for child in pPr.findall(qn('w:outlineLvl')):
            pPr.remove(child)

def strip_page_break_before(paragraph):
    pPr = paragraph._p.pPr
    if pPr is not None:
        pbb = pPr.find(qn('w:pageBreakBefore'))
        if pbb is not None:
            pPr.remove(pbb)

def enable_update_fields(doc):
    settings = doc.settings._element
    update_fields = settings.find(qn('w:updateFields'))
    if update_fields is None:
        update_fields = OxmlElement('w:updateFields')
        update_fields.set(qn('w:val'), 'true')
        settings.append(update_fields)

def apply_doc_defaults_typography(doc):
    """Enforce Times New Roman 12pt on Normal style and document defaults."""
    normal = doc.styles['Normal']
    normal.font.name = 'Times New Roman'
    normal.font.size = Pt(12)

    styles_elem = doc.styles._element
    doc_defaults = styles_elem.find(qn('w:docDefaults'))
    if doc_defaults is None:
        doc_defaults = OxmlElement('w:docDefaults')
        styles_elem.insert(0, doc_defaults)

    rPrDefault = doc_defaults.find(qn('w:rPrDefault'))
    if rPrDefault is None:
        rPrDefault = OxmlElement('w:rPrDefault')
        doc_defaults.append(rPrDefault)

    rPr = rPrDefault.find(qn('w:rPr'))
    if rPr is None:
        rPr = OxmlElement('w:rPr')
        rPrDefault.append(rPr)

    rFonts = rPr.find(qn('w:rFonts'))
    if rFonts is None:
        rFonts = OxmlElement('w:rFonts')
        rPr.append(rFonts)
    rFonts.set(qn('w:ascii'), 'Times New Roman')
    rFonts.set(qn('w:hAnsi'), 'Times New Roman')
    rFonts.set(qn('w:cs'), 'Times New Roman')
    for attr in ['asciiTheme', 'hAnsiTheme', 'cstheme', 'eastAsiaTheme']:
        key = qn(f'w:{attr}')
        if key in rFonts.attrib:
            del rFonts.attrib[key]

    sz = rPr.find(qn('w:sz'))
    if sz is None:
        sz = OxmlElement('w:sz')
        rPr.append(sz)
    sz.set(qn('w:val'), '24')

    szCs = rPr.find(qn('w:szCs'))
    if szCs is None:
        szCs = OxmlElement('w:szCs')
        rPr.append(szCs)
    szCs.set(qn('w:val'), '24')

def replace_embedded_image(doc, paragraph, img_path, width_emu, height_emu, convert_to_png=False):
    xml = paragraph._element
    blips = xml.findall('.//{http://schemas.openxmlformats.org/drawingml/2006/main}blip')
    if not blips or not os.path.exists(img_path):
        return
    rid = blips[0].get(qn('r:embed'))
    if not rid or rid not in doc.part.rels:
        return
    part = doc.part.rels[rid].target_part
    if convert_to_png:
        buf = io.BytesIO()
        Image.open(img_path).convert('RGBA').save(buf, format='PNG')
        part._blob = buf.getvalue()
    else:
        with open(img_path, 'rb') as f:
            part._blob = f.read()

    for tag in [
        './/{http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing}extent',
        './/{http://schemas.openxmlformats.org/drawingml/2006/main}ext'
    ]:
        for el in xml.findall(tag):
            el.set('cx', str(width_emu))
            el.set('cy', str(height_emu))

def clear_row_vmerge(row):
    for tc in row._tr.findall(qn('w:tc')):
        tcPr = tc.find(qn('w:tcPr'))
        if tcPr is not None:
            for vm in tcPr.findall(qn('w:vMerge')):
                tcPr.remove(vm)

def clear_row_tbl_header(row):
    trPr = row._tr.find(qn('w:trPr'))
    if trPr is not None:
        for hdr in trPr.findall(qn('w:tblHeader')):
            trPr.remove(hdr)

def normalize_uc_table_layout(tbl, col_widths):
    """Enforce fixed width (9640 dxa), zero indent, aligned col_widths, and solid black borders."""
    total_w = sum(col_widths)
    tblPr = tbl._tbl.tblPr
    if tblPr is None:
        tblPr = OxmlElement('w:tblPr')
        tbl._tbl.insert(0, tblPr)

    tblW = tblPr.find(qn('w:tblW'))
    if tblW is None:
        tblW = OxmlElement('w:tblW')
        tblPr.append(tblW)
    tblW.set(qn('w:w'), str(total_w))
    tblW.set(qn('w:type'), 'dxa')

    tblInd = tblPr.find(qn('w:tblInd'))
    if tblInd is None:
        tblInd = OxmlElement('w:tblInd')
        tblPr.append(tblInd)
    tblInd.set(qn('w:w'), '0')
    tblInd.set(qn('w:type'), 'dxa')

    tblLayout = tblPr.find(qn('w:tblLayout'))
    if tblLayout is None:
        tblLayout = OxmlElement('w:tblLayout')
        tblPr.append(tblLayout)
    tblLayout.set(qn('w:type'), 'fixed')

    tblBorders = tblPr.find(qn('w:tblBorders'))
    if tblBorders is None:
        tblBorders = OxmlElement('w:tblBorders')
        tblPr.append(tblBorders)
    for side in ['top', 'left', 'bottom', 'right', 'insideH', 'insideV']:
        b = tblBorders.find(qn(f'w:{side}'))
        if b is None:
            b = OxmlElement(f'w:{side}')
            tblBorders.append(b)
        b.set(qn('w:val'), 'single')
        b.set(qn('w:sz'), '4')
        b.set(qn('w:space'), '0')
        b.set(qn('w:color'), '000000')

    tblGrid = tbl._tbl.find(qn('w:tblGrid'))
    if tblGrid is not None:
        for gc in list(tblGrid.findall(qn('w:gridCol'))):
            tblGrid.remove(gc)
    else:
        tblGrid = OxmlElement('w:tblGrid')
        tblPr.addnext(tblGrid)
    for w in col_widths:
        gc = OxmlElement('w:gridCol')
        gc.set(qn('w:w'), str(w))
        tblGrid.append(gc)

    for tr in tbl._tbl.findall(qn('w:tr')):
        col_idx = 0
        for tc in tr.findall(qn('w:tc')):
            tcPr = tc.find(qn('w:tcPr'))
            if tcPr is None:
                tcPr = OxmlElement('w:tcPr')
                tc.insert(0, tcPr)
            gs_el = tcPr.find(qn('w:gridSpan'))
            span = int(gs_el.get(qn('w:val'))) if gs_el is not None else 1
            w = sum(col_widths[col_idx:col_idx + span])
            col_idx += span
            tcW = tcPr.find(qn('w:tcW'))
            if tcW is None:
                tcW = OxmlElement('w:tcW')
                tcPr.insert(0, tcW)
            tcW.set(qn('w:w'), str(w))
            tcW.set(qn('w:type'), 'dxa')

            tcBorders = tcPr.find(qn('w:tcBorders'))
            if tcBorders is None:
                tcBorders = OxmlElement('w:tcBorders')
                tcPr.append(tcBorders)
            for side in ['top', 'left', 'bottom', 'right']:
                b = tcBorders.find(qn(f'w:{side}'))
                if b is None:
                    b = OxmlElement(f'w:{side}')
                    tcBorders.append(b)
                b.set(qn('w:val'), 'single')
                b.set(qn('w:sz'), '4')
                b.set(qn('w:space'), '0')
                b.set(qn('w:color'), '000000')


def populate_header_table(tbl, spec):
    # Strip tblHeader so 'Use Case ID:' never repeats unexpectedly
    for r in tbl.rows:
        clear_row_tbl_header(r)
        for c in r.cells:
            set_compact_cell_margins(c)

    set_cell_text(tbl.rows[0].cells[1], spec['id'], font_size_pt=10.5)
    set_cell_text(tbl.rows[1].cells[1], spec['name'], font_size_pt=10.5)
    set_cell_text(tbl.rows[2].cells[1], spec['created_by'], font_size_pt=10.5)
    set_cell_text(tbl.rows[2].cells[3], spec['updated_by'], font_size_pt=10.5)
    set_cell_text(tbl.rows[3].cells[1], spec['date_created'], font_size_pt=10.5)
    set_cell_text(tbl.rows[3].cells[3], spec['date_updated'], font_size_pt=10.5)
    # Normalize labels in col 0 / col 2 cleanly
    for r in tbl.rows:
        for idx, c in enumerate(r.cells):
            if idx in (0, 2):
                for p in c.paragraphs:
                    p.paragraph_format.space_before = Pt(1.5)
                    p.paragraph_format.space_after = Pt(1.5)
                    p.paragraph_format.line_spacing = 1.05
                    for run in p.runs:
                        run.font.name = 'Times New Roman'
                        run.font.size = Pt(10.5)

    normalize_uc_table_layout(tbl, [2450, 2570, 2350, 2270])

def populate_body_table(tbl, spec):
    # Remove any extra cloned step rows if template already had >12 rows
    while len(tbl.rows) > 12:
        tr = tbl.rows[8]._tr
        tr.getparent().remove(tr)

    # Strip tblHeader across ALL rows so 'Actor:' NEVER repeats across page breaks!
    for r in tbl.rows:
        clear_row_tbl_header(r)
        for c in r.cells:
            set_compact_cell_margins(c)
        # Format left label column cleanly
        set_cell_text(r.cells[0], r.cells[0].text.strip(), font_size_pt=10.5, bold=True)

    set_cell_text(tbl.rows[0].cells[1], spec['actor'], font_size_pt=10.5)
    set_cell_text(tbl.rows[1].cells[1], spec['desc'], font_size_pt=10.5)
    set_cell_text(tbl.rows[2].cells[1], spec['pre'], font_size_pt=10.5)
    set_cell_text(tbl.rows[3].cells[1], spec['post'], font_size_pt=10.5)
    set_cell_text(tbl.rows[4].cells[1], spec['priority'], font_size_pt=10.5)
    set_cell_text(tbl.rows[5].cells[1], spec['freq'], font_size_pt=10.5)

    # Remove vMerge between Row 6 and Row 7 so 'Normal Course of Events:' NEVER tears across a page break!
    clear_row_vmerge(tbl.rows[6])
    clear_row_vmerge(tbl.rows[7])

    if spec['is_parent']:
        set_cell_text(tbl.rows[6].cells[0], 'Normal Course of Events:', font_size_pt=10.5, bold=True)
        set_cell_text(tbl.rows[6].cells[1], 'Not applicable', font_size_pt=10.5)
        if len(tbl.rows[6].cells) > 2:
            set_cell_text(tbl.rows[6].cells[2], 'Not applicable', font_size_pt=10.5)
        set_cell_text(tbl.rows[7].cells[0], '', font_size_pt=10.5)
        set_cell_text(tbl.rows[7].cells[1], 'Not applicable', font_size_pt=10.5)
        if len(tbl.rows[7].cells) > 2:
            set_cell_text(tbl.rows[7].cells[2], 'Not applicable', font_size_pt=10.5)
    else:
        step_groups = split_steps_into_groups(spec['normal_actor'], spec['normal_sys'])
        # Header Row 6 pinned with Step 1 via keep_with_next=True
        set_cell_text(tbl.rows[6].cells[0], 'Normal Course of Events:', font_size_pt=10.5, bold=True, keep_with_next=True)
        set_cell_text(tbl.rows[6].cells[1], 'Actor Action', font_size_pt=10.5, bold=True, keep_with_next=True)
        if len(tbl.rows[6].cells) > 2:
            set_cell_text(tbl.rows[6].cells[2], 'System Response', font_size_pt=10.5, bold=True, keep_with_next=True)

        # Populate first step group in Row 7
        first_actor, first_sys = step_groups[0]
        set_cell_text(tbl.rows[7].cells[0], '', font_size_pt=10.5)
        set_cell_text(tbl.rows[7].cells[1], first_actor, font_size_pt=10.5)
        set_cell_text(tbl.rows[7].cells[2], first_sys, font_size_pt=10.5)

        # Clone additional step rows cleanly after Row 7 (matching Iman's DSMS per-step table layout!)
        anchor_tr = tbl.rows[7]._tr
        for act_txt, sys_txt in step_groups[1:]:
            new_tr = deepcopy(tbl.rows[7]._tr)
            anchor_tr.addnext(new_tr)
            anchor_tr = new_tr
            new_row = next(r for r in tbl.rows if r._tr is new_tr)
            set_cell_text(new_row.cells[0], '', font_size_pt=10.5)
            set_cell_text(new_row.cells[1], act_txt, font_size_pt=10.5)
            set_cell_text(new_row.cells[2], sys_txt, font_size_pt=10.5)
            for c in new_row.cells:
                set_compact_cell_margins(c)

    # Bottom rows are last 4 rows: Alt, Exc, Inc, Notes
    n_rows = len(tbl.rows)
    set_cell_text(tbl.rows[n_rows - 4].cells[1], spec['alt'], font_size_pt=10.5)
    set_cell_text(tbl.rows[n_rows - 3].cells[1], spec['exc'], font_size_pt=10.5)
    set_cell_text(tbl.rows[n_rows - 2].cells[1], spec['inc'], font_size_pt=10.5)
    set_cell_text(tbl.rows[n_rows - 1].cells[1], spec['notes'], font_size_pt=10.5)
    normalize_uc_table_layout(tbl, [2450, 3595, 3595])


# --- STEP 4: REBUILD DOCX ---

def rebuild_docx(specs, base_file=DEFAULT_BASE, out_file=DEFAULT_OUT, md_file=DEFAULT_MD):
    if not os.path.exists(base_file):
        raise FileNotFoundError(f"Base template not found: {base_file}")

    doc = docx.Document(base_file)

    initial_table_count = len(doc.tables)
    if initial_table_count != 58:
        raise ValueError(f"Input template corrupted: expected 58 tables in {base_file}, found {initial_table_count}")

    apply_doc_defaults_typography(doc)
    enable_update_fields(doc)

    # 1. Rebuild Cover Page matching Iman's SRS format (centered UiTM crest + right-aligned Arial Bold labels)
    def set_cover_para(p, text, font_size=12, bold=True, align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=0, space_after=6):
        p.text = ''
        p.alignment = align
        p.paragraph_format.space_before = Pt(space_before)
        p.paragraph_format.space_after = Pt(space_after)
        p.paragraph_format.line_spacing = 1.15
        if text:
            run = p.add_run(text)
            run.font.name = 'Arial'
            run.font.size = Pt(font_size)
            run.bold = bold
            run.font.color.rgb = docx.shared.RGBColor(0, 0, 0)

    # P0: Official UiTM logo centered
    p0 = doc.paragraphs[0]
    p0.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p0.paragraph_format.space_before = Pt(18)
    p0.paragraph_format.space_after = Pt(28)
    replace_embedded_image(doc, p0, COVER_LOGO_PATH, 2377440, 1303188, convert_to_png=True)

    # P1..P12 cover metadata matching Iman
    set_cover_para(doc.paragraphs[1], 'Software Requirements Specification', font_size=18, bold=True, space_before=18, space_after=10)
    set_cover_para(doc.paragraphs[2], 'For', font_size=12, bold=True, space_after=8)
    set_cover_para(doc.paragraphs[3], 'Rental Accommodation and Housemate Matching System for UiTM Jasin', font_size=14, bold=True, space_after=40)
    set_cover_para(doc.paragraphs[4], 'Student Name :', font_size=12, bold=True, space_after=4)
    set_cover_para(doc.paragraphs[5], 'Muhammad Ikmal Bin Russli', font_size=12, bold=True, space_after=18)
    set_cover_para(doc.paragraphs[6], 'Number Matrix :', font_size=12, bold=True, space_after=4)
    set_cover_para(doc.paragraphs[7], '2025121149', font_size=12, bold=True, space_after=18)
    set_cover_para(doc.paragraphs[8], 'Supervisor Name:', font_size=12, bold=True, space_after=4)
    set_cover_para(doc.paragraphs[9], 'En. Mohd Shukor Bin Abd Rahman', font_size=12, bold=True, space_after=28)
    set_cover_para(doc.paragraphs[10], 'Version:', font_size=12, bold=True, space_after=4)
    set_cover_para(doc.paragraphs[11], '1.1', font_size=12, bold=True, space_after=4)
    set_cover_para(doc.paragraphs[12], '', font_size=12, bold=False, space_after=0)

    p_revisions_heading = doc.paragraphs[13]
    p_revisions_heading.paragraph_format.page_break_before = True

    # 2. Update Table 0 Revision History
    t0 = doc.tables[0]
    if len(t0.rows) > 1:
        t0.rows[1].cells[0].text = '1.0'
        t0.rows[1].cells[1].text = 'Muhammad Ikmal Bin Russli'
        t0.rows[1].cells[2].text = 'Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models.'
        t0.rows[1].cells[3].text = '14 November 2026'

    has_1_1 = any(r.cells[0].text.strip() == '1.1' for r in t0.rows)
    if not has_1_1:
        r_new = t0.add_row()
        r_new.cells[0].text = '1.1'
        r_new.cells[1].text = 'Muhammad Ikmal Bin Russli'
        r_new.cells[2].text = 'Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments.'
        r_new.cells[3].text = '24 November 2026'

    for row in t0.rows:
        for c in row.cells:
            for p in c.paragraphs:
                for r in p.runs:
                    r.font.name = 'Times New Roman'

    # 2b. Replace Section 1 Body (1.1 - 1.6 + Table 1 Definitions) matching Iman's SRS!
    sec1_data, defs_rows = parse_section1_from_markdown(md_file)
    t1 = doc.tables[1]
    while len(t1.rows) > len(defs_rows):
        tr = t1.rows[-1]._tr
        tr.getparent().remove(tr)
    while len(t1.rows) < len(defs_rows):
        t1.add_row()
    for r_idx, (term_txt, desc_txt) in enumerate(defs_rows):
        is_hdr = (r_idx == 0)
        set_cell_text(t1.rows[r_idx].cells[0], term_txt, font_size_pt=11, bold=is_hdr)
        set_cell_text(t1.rows[r_idx].cells[1], desc_txt, font_size_pt=11, bold=is_hdr)

    # Locate body Intro & Sec 2 headings in element tree (after TOC)
    body_elems = list(doc.element.body)
    s1_el = None
    s2_el = None
    for idx, el in enumerate(body_elems):
        if el.tag.endswith('p') and idx > 40:
            txt = docx.text.paragraph.Paragraph(el, doc).text.strip()
            if txt == '1   Introduction' and s1_el is None:
                s1_el = el
            elif txt == '2   Overall Description' and s1_el is not None:
                s2_el = el
                break

    if s1_el is not None and s2_el is not None:
        t1_el = t1._element
        # Remove all elements between s1_el and s2_el EXCEPT t1_el (kept detached to re-insert under 1.4)
        curr = s1_el.getnext()
        while curr is not None and curr != s2_el:
            nxt = curr.getnext()
            curr.getparent().remove(curr)
            curr = nxt

        anchor_s1 = s1_el
        for sec in sec1_data:
            p_head = doc.add_paragraph()
            p_head.paragraph_format.space_before = Pt(12)
            p_head.paragraph_format.space_after = Pt(4)
            run_h = p_head.add_run(sec['heading'])
            run_h.bold = True
            run_h.font.name = 'Times New Roman'
            run_h.font.size = Pt(13)
            set_paragraph_outline(p_head, level=1)
            anchor_s1.addnext(p_head._element)
            anchor_s1 = p_head._element

            if sec['is_table']:
                anchor_s1.addnext(t1_el)
                anchor_s1 = t1_el
            else:
                for kind, content_txt in sec['items']:
                    p_item = doc.add_paragraph()
                    if kind == 'sub':
                        p_item.paragraph_format.space_before = Pt(8)
                        p_item.paragraph_format.space_after = Pt(3)
                        run_sub = p_item.add_run(content_txt)
                        run_sub.bold = True
                        run_sub.font.name = 'Times New Roman'
                        run_sub.font.size = Pt(12)
                    else:
                        p_item.paragraph_format.space_before = Pt(0)
                        p_item.paragraph_format.space_after = Pt(6)
                        p_item.paragraph_format.line_spacing = 1.15
                        p_item.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
                        run_b = p_item.add_run(content_txt)
                        run_b.font.name = 'Times New Roman'
                        run_b.font.size = Pt(12)
                    anchor_s1.addnext(p_item._element)
                    anchor_s1 = p_item._element

    # 2c. Replace old Section 3.1 Use Case Diagram image inside DOCX with fresh uitm_use_case.png!
    for p in doc.paragraphs:
        if 'rId9' in p._element.xml and os.path.exists(UC_DIAGRAM_PNG_PATH):
            replace_embedded_image(doc, p, UC_DIAGRAM_PNG_PATH, 5669280, 5703999, convert_to_png=False)
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER

    # 3. Update Summary Table 3 with all 27 parent specifications matching Pilihan 2
    t3 = doc.tables[3]
    parent_ids = [ucid for ucid in CANONICAL_40_ORDER if '.' not in ucid]

    for idx, ucid in enumerate(parent_ids[:26]):
        row_idx = idx + 1
        r = t3.rows[row_idx]
        r.cells[0].text = str(row_idx)
        r.cells[1].text = ucid
        r.cells[2].text = specs[ucid]['name']
        r.cells[3].text = specs[ucid]['actor']
        r.cells[4].text = specs[ucid]['desc']
        for c in r.cells:
            set_compact_cell_margins(c)
            for p in c.paragraphs:
                for run in p.runs:
                    run.font.name = 'Times New Roman'

    has_27 = len(t3.rows) > 27
    if not has_27 and len(parent_ids) >= 27:
        ucid27 = parent_ids[26]
        r27 = t3.add_row()
        r27.cells[0].text = '27'
        r27.cells[1].text = ucid27
        r27.cells[2].text = specs[ucid27]['name']
        r27.cells[3].text = specs[ucid27]['actor']
        r27.cells[4].text = specs[ucid27]['desc']
        for c in r27.cells:
            set_compact_cell_margins(c)
            for p in c.paragraphs:
                p.paragraph_format.space_before = Pt(2)
                p.paragraph_format.space_after = Pt(2)
                p.paragraph_format.line_spacing = 1.0
                for run in p.runs:
                    run.font.name = 'Times New Roman'
                    run.font.size = Pt(10)
    elif has_27:
        ucid27 = parent_ids[26]
        r27 = t3.rows[27]
        r27.cells[0].text = '27'
        r27.cells[1].text = ucid27
        r27.cells[2].text = specs[ucid27]['name']
        r27.cells[3].text = specs[ucid27]['actor']
        r27.cells[4].text = specs[ucid27]['desc']
        for c in r27.cells:
            set_compact_cell_margins(c)
            for p in c.paragraphs:
                for run in p.runs:
                    run.font.name = 'Times New Roman'

    # 4. Map the 26 base use case specification table pairs by sequential occurrence
    base_uc_pairs = []
    for i, t in enumerate(doc.tables):
        if len(t.rows) > 0 and len(t.rows[0].cells) > 1:
            val = t.rows[0].cells[1].text.strip()
            if re.match(r'^UC0\d{2}$', val):
                base_uc_pairs.append((i, i+1))

    print(f"Mapped {len(base_uc_pairs)} base use case specifications in base DOCX.")
    assert len(base_uc_pairs) == 26, f"Expected 26 base use case pairs in template, found {len(base_uc_pairs)}"

    # 5. Populate all 26 base parent use cases in Pilihan 2 order
    parent_map = {}
    for idx, ucid in enumerate(parent_ids[:26]):
        h_idx, b_idx = base_uc_pairs[idx]
        parent_map[ucid] = (h_idx, b_idx)
        header_tbl = doc.tables[h_idx]
        body_tbl = doc.tables[b_idx]
        populate_header_table(header_tbl, specs[ucid])
        populate_body_table(body_tbl, specs[ucid])

        # Tighten the blank paragraph directly between header_tbl and body_tbl!
        mid_el = header_tbl._element.getnext()
        if mid_el is not None and mid_el.tag.endswith('p'):
            format_spacer_paragraph(docx.text.paragraph.Paragraph(mid_el, doc))

        parent_tbl_elem = header_tbl._element
        p_prev = parent_tbl_elem.getprevious()
        while p_prev is not None and not p_prev.tag.endswith('p'):
            p_prev = p_prev.getprevious()
        if p_prev is not None:
            p_obj = docx.text.paragraph.Paragraph(p_prev, doc)
            p_obj.text = specs[ucid]['heading']
            p_obj.paragraph_format.page_break_before = True
            p_obj.paragraph_format.space_before = Pt(0)
            p_obj.paragraph_format.space_after = Pt(6)
            if p_obj.runs:
                p_obj.runs[0].bold = True
                p_obj.runs[0].font.name = 'Times New Roman'
                p_obj.runs[0].font.size = Pt(12)
            set_paragraph_outline(p_obj, level=2)

    # 5b. Insert UC027 specification right after the 26th parent (UC026)
    if 'UC027' in specs and 'UC026' in parent_map:
        h_idx_26, b_idx_26 = parent_map['UC026']
        body_tbl_26 = doc.tables[b_idx_26]
        header_tbl_26 = doc.tables[h_idx_26]
        current_anchor = body_tbl_26._element

        blank_p = doc.add_paragraph()
        format_spacer_paragraph(blank_p)
        current_anchor.addnext(blank_p._element)
        current_anchor = blank_p._element

        p_uc27 = doc.add_paragraph()
        p_uc27.paragraph_format.page_break_before = True
        p_uc27.paragraph_format.space_before = Pt(0)
        p_uc27.paragraph_format.space_after = Pt(6)
        run = p_uc27.add_run(specs['UC027']['heading'])
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        set_paragraph_outline(p_uc27, level=2)
        current_anchor.addnext(p_uc27._element)
        current_anchor = p_uc27._element

        h_elem_27 = deepcopy(header_tbl_26._element)
        h_tbl_27 = Table(h_elem_27, doc)
        populate_header_table(h_tbl_27, specs['UC027'])
        current_anchor.addnext(h_elem_27)
        current_anchor = h_elem_27

        mid_blank = doc.add_paragraph()
        format_spacer_paragraph(mid_blank)
        current_anchor.addnext(mid_blank._element)
        current_anchor = mid_blank._element

        b_elem_27 = deepcopy(body_tbl_26._element)
        b_tbl_27 = Table(b_elem_27, doc)
        populate_body_table(b_tbl_27, specs['UC027'])
        current_anchor.addnext(b_elem_27)
        current_anchor = b_elem_27

        print("Inserted UC027 specification tables right after UC026.")

    # 6. Insert all 13 child specifications in reverse order (UC026, UC025, UC020, UC012)
    for parent_id in ['UC026', 'UC025', 'UC020', 'UC012']:
        h_idx, b_idx = parent_map[parent_id]
        header_tbl = doc.tables[h_idx]
        body_tbl = doc.tables[b_idx]
        children_ids = CHILDREN_MAP[parent_id]

        current_anchor = body_tbl._element
        for child_id in children_ids:
            child_spec = specs[child_id]

            blank_p = doc.add_paragraph()
            format_spacer_paragraph(blank_p)
            current_anchor.addnext(blank_p._element)
            current_anchor = blank_p._element

            child_p = doc.add_paragraph()
            child_p.paragraph_format.page_break_before = True
            child_p.paragraph_format.space_before = Pt(0)
            child_p.paragraph_format.space_after = Pt(6)
            run = child_p.add_run(child_spec['heading'])
            run.bold = True
            run.font.name = 'Times New Roman'
            run.font.size = Pt(12)
            set_paragraph_outline(child_p, level=3)
            child_p_elem = child_p._element
            current_anchor.addnext(child_p_elem)
            current_anchor = child_p_elem

            child_h_elem = deepcopy(header_tbl._element)
            child_h_tbl = Table(child_h_elem, doc)
            populate_header_table(child_h_tbl, child_spec)
            current_anchor.addnext(child_h_elem)
            current_anchor = child_h_elem

            mid_blank_p = doc.add_paragraph()
            format_spacer_paragraph(mid_blank_p)
            current_anchor.addnext(mid_blank_p._element)
            current_anchor = mid_blank_p._element

            child_b_elem = deepcopy(body_tbl._element)
            child_b_tbl = Table(child_b_elem, doc)
            populate_body_table(child_b_tbl, child_spec)
            current_anchor.addnext(child_b_elem)
            current_anchor = child_b_elem

        print(f"Inserted {len(children_ids)} child specifications for {parent_id}.")

    # 7. Locate Introduction paragraph to separate Front Matter from Body
    intro_p = None
    intro_idx = None
    for i, p in enumerate(doc.paragraphs):
        if p.text.strip() == '1   Introduction':
            intro_p = p
            intro_idx = i
            break

    if intro_p is None:
        raise ValueError("Could not find body heading '1   Introduction' in document.")

    # 8. Rebuild Table of Contents in Front Matter (aligned to Section 1.1 - 1.6 + Pilihan 2)
    contents_p = None
    for i, p in enumerate(doc.paragraphs[:intro_idx]):
        if p.text.strip() == 'Contents':
            contents_p = p
            break

    if contents_p is not None:
        strip_page_break_before(contents_p)

        p_curr = contents_p._element.getnext()
        while p_curr is not None and p_curr != intro_p._element:
            p_next = p_curr.getnext()
            p_curr.getparent().remove(p_curr)
            p_curr = p_next

        p_toc_start = doc.add_paragraph()
        p_toc_start.paragraph_format.space_before = Pt(0)
        p_toc_start.paragraph_format.space_after = Pt(2)
        r1 = p_toc_start.add_run()
        fld1 = OxmlElement('w:fldChar')
        fld1.set(qn('w:fldCharType'), 'begin')
        r1._r.append(fld1)

        r2 = p_toc_start.add_run()
        instr = OxmlElement('w:instrText')
        instr.set(qn('xml:space'), 'preserve')
        instr.text = ' TOC \\o ' + chr(34) + '1-4' + chr(34) + ' \\h \\z \\u '
        r2._r.append(instr)

        r3 = p_toc_start.add_run()
        fld2 = OxmlElement('w:fldChar')
        fld2.set(qn('w:fldCharType'), 'separate')
        r3._r.append(fld2)

        contents_p._element.addnext(p_toc_start._element)
        anchor = p_toc_start._element

        toc_entries = [
            ('Revisions', 0, True),
            ('1   Introduction', 0, True),
            ('     1.1   Document Purpose', 1, False),
            ('     1.2   Product Scope', 1, False),
            ('     1.3   Intended Audience and Document Overview', 1, False),
            ('     1.4   Definitions, Acronyms and Abbreviations', 1, False),
            ('     1.5   Document Conventions', 1, False),
            ('     1.6   References and Acknowledgments', 1, False),
            ('2   Overall Description', 0, True),
            ('     2.0   Product Perspective', 1, False),
            ('     2.1   Product Functionality', 1, False),
            ('     2.2   Users and Characteristics', 1, False),
            ('     2.3   Operating Environment', 1, False),
            ('     2.4   Design and Implementation Constraints', 1, False),
            ('     2.5   User Documentation', 1, False),
            ('     2.6   Assumptions and Dependencies', 1, False),
            ('3   System Features', 0, True),
            ('     3.1   USE CASE DIAGRAM', 1, False),
            ('     3.1.3   Tabular Use Case Summary', 1, False),
            ('     3.2   USE CASE DESCRIPTION', 1, True),
        ]

        for ucid in CANONICAL_40_ORDER:
            spec = specs[ucid]
            is_child = '.' in ucid
            indent = '          ' if is_child else '     '
            entry_text = f"{indent}{spec['heading']}"
            toc_entries.append((entry_text, 3 if is_child else 2, False))

        toc_entries.extend([
            ('4   Other Non-functional Requirements', 0, True),
            ('     4.0   Performance Requirements', 1, False),
            ('     4.1   Safety and Security Requirements', 1, False),
            ('     4.2   Software Quality Attributes', 1, False),
            ('5   Other Requirements', 0, True),
            ('     5.1   Database Requirements', 1, False),
            ('     5.2   Language and Regional Settings', 1, False),
            ('     5.3   Performance Requirements', 1, False),
            ('     5.4   Safety and Compliance', 1, False),
            ('Appendix A - REQUIREMENT MODELS', 0, True),
            ('     1.   BUSINESS ACTIVITY DIAGRAM', 1, False),
            ('     2.   SYSTEM SEQUENCE DIAGRAM', 1, False),
        ])

        for text, lvl, is_bold in toc_entries:
            entry_p = doc.add_paragraph()
            entry_p.paragraph_format.space_before = Pt(1)
            entry_p.paragraph_format.space_after = Pt(1)
            entry_p.paragraph_format.line_spacing = 1.0
            run = entry_p.add_run(text)
            run.bold = is_bold
            run.font.name = 'Times New Roman'
            run.font.size = Pt(9.5) if lvl == 3 else Pt(10)
            strip_paragraph_outline(entry_p)
            strip_page_break_before(entry_p)
            anchor.addnext(entry_p._element)
            anchor = entry_p._element

        p_toc_end = doc.add_paragraph()
        p_toc_end.paragraph_format.space_before = Pt(0)
        p_toc_end.paragraph_format.space_after = Pt(6)
        r_end = p_toc_end.add_run()
        fld_end = OxmlElement('w:fldChar')
        fld_end.set(qn('w:fldCharType'), 'end')
        r_end._r.append(fld_end)
        strip_paragraph_outline(p_toc_end)
        strip_page_break_before(p_toc_end)
        anchor.addnext(p_toc_end._element)
        anchor = p_toc_end._element

        blank_sep = doc.add_paragraph()
        strip_paragraph_outline(blank_sep)
        strip_page_break_before(blank_sep)
        anchor.addnext(blank_sep._element)

    # 9. Clean Front-Matter Outline and Page Breaks
    body_intro_idx = next(
        i for i in range(len(doc.paragraphs) - 2)
        if doc.paragraphs[i].text.strip() == '1   Introduction'
        and doc.paragraphs[i + 1].text.startswith('1.1')
    )

    for i, p in enumerate(doc.paragraphs[:body_intro_idx]):
        strip_paragraph_outline(p)
        if p != p_revisions_heading:
            strip_page_break_before(p)

    # 10. Clean page breaks strictly for Body Headings
    doc.paragraphs[body_intro_idx].paragraph_format.page_break_before = True

    for p in doc.paragraphs[body_intro_idx:]:
        txt = p.text.strip()
        if txt == '3   System Features':
            p.paragraph_format.page_break_before = True
        elif '3.1.3   Tabular Use Case Summary' in txt:
            p.paragraph_format.page_break_before = True
        elif txt == '3.2   USE CASE DESCRIPTION':
            p.paragraph_format.page_break_before = True

    # 11. Apply outline levels strictly to Body Headings
    for p in doc.paragraphs[body_intro_idx:]:
        txt = p.text.strip()
        if re.match(r'^[1-5]\s+[A-Z]', txt):
            set_paragraph_outline(p, level=0)
        elif re.match(r'^\d+\.\d+\s+[A-Z]', txt) and not re.match(r'^3\.2\.\d+', txt):
            set_paragraph_outline(p, level=1)
        elif re.match(r'^3\.2\.\d+\s+UC\d{3}', txt):
            set_paragraph_outline(p, level=2)
        elif re.match(r'^3\.2\.\d+\.\d+\s+UC\d{3}\.\d', txt):
            set_paragraph_outline(p, level=3)
        else:
            strip_paragraph_outline(p)

    # 12. Enforce 100% w:cantSplit across ALL rows in ALL 86 tables,
    #     and keep w:tblHeader ONLY on data tables 0..3 (never on UC tables!)
    total_rows = 0
    protected_rows = 0
    for t_idx, t in enumerate(doc.tables):
        is_data_table = (t_idx <= 3)
        for idx, r in enumerate(t.rows):
            total_rows += 1
            trPr = r._tr.get_or_add_trPr()
            if trPr.find(qn('w:cantSplit')) is None:
                trPr.append(OxmlElement('w:cantSplit'))
            if is_data_table and idx == 0:
                if trPr.find(qn('w:tblHeader')) is None:
                    trPr.append(OxmlElement('w:tblHeader'))
            else:
                clear_row_tbl_header(r)
            protected_rows += 1

    print(f"Step 3 Protection: Enforced w:cantSplit across all {protected_rows}/{total_rows} rows in all {len(doc.tables)} tables.")

    # 13. Save output document (NEVER overwrite base_file template)
    doc.save(out_file)

    final_doc = docx.Document(out_file)
    final_tables = len(final_doc.tables)
    print(f"Step 3 Complete: Saved {out_file} with exactly {final_tables} tables (base template preserved at {initial_table_count} tables).")
    assert final_tables == 86, f"Output table count mismatch: expected 86, got {final_tables}"


if __name__ == '__main__':
    update_srs_markdown()
    specs = parse_all_39_from_markdown()
    rebuild_docx(specs)
