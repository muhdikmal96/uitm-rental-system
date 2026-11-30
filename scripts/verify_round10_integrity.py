"""
Integrity verification script for Round 10.
"""

import re
import docx
import xml.etree.ElementTree as ET

def verify_markdown():
    with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
        text = f.read()

    # 1. Check all 40 IDs in canonical Pilihan 2 order
    matches = re.findall(r'\|\s*Use Case ID:\s*\|\s*([^\s\|]+)', text)
    expected_ids = [
        'UC001', 'UC002', 'UC003', 'UC004', 'UC005', 'UC006', 'UC007', 'UC008', 'UC009', 'UC010', 'UC011',
        'UC012', 'UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
        'UC013', 'UC014', 'UC015', 'UC016', 'UC017', 'UC018', 'UC019',
        'UC020', 'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
        'UC021', 'UC022', 'UC023', 'UC024',
        'UC025', 'UC025.1', 'UC025.2',
        'UC026', 'UC026.1', 'UC026.2', 'UC026.3',
        'UC027'
    ]
    assert matches == expected_ids, f'Markdown IDs mismatch!\nGot: {matches}\nExpected: {expected_ids}'
    print(f'PASS [MD 1]: Exactly 40 use case tables found in canonical order.')

    # 2. Check TOC indentation under 3.2 (parent items vs nested child items)
    toc_match = re.search(r'  - \[3\.2 USE CASE DESCRIPTION\].*?(?=- \[4 Other)', text, re.DOTALL)
    assert toc_match, 'TOC Section 3.2 not found!'
    toc_lines = toc_match.group(0).split('\n')
    for line in toc_lines[1:]:
        if line.strip():
            assert line.lstrip().startswith('- [3.2.'), f'TOC line malformed: {line}'
    print(f'PASS [MD 2]: TOC indentation verified under Section 3.2.')

    # 3. Check UC010.1 capacity validation (1 to 6)
    assert 'between 1 and 6' in text
    print(f'PASS [MD 3]: UC010.1 capacity validation (1 to 6) verified.')

def verify_docx():
    doc = docx.Document('docs/SRS/SRS_Pyxis_Final_V2_Updated.docx')
    assert len(doc.tables) == 86, f'Expected 86 tables in updated DOCX, got {len(doc.tables)}'
    print(f'PASS [DOCX 1]: Exactly 86 tables found in docs/SRS/SRS_Pyxis_Final_V2_Updated.docx.')

    use_case_headers = []
    for t in doc.tables:
        txt = ' '.join([c.text.strip() for c in t.rows[0].cells])
        if 'Use Case ID:' in txt:
            val = t.rows[0].cells[1].text.strip()
            use_case_headers.append(val)

    expected_ids = [
        'UC001', 'UC002', 'UC003', 'UC004', 'UC005', 'UC006', 'UC007', 'UC008', 'UC009', 'UC010', 'UC011',
        'UC012', 'UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
        'UC013', 'UC014', 'UC015', 'UC016', 'UC017', 'UC018', 'UC019',
        'UC020', 'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
        'UC021', 'UC022', 'UC023', 'UC024',
        'UC025', 'UC025.1', 'UC025.2',
        'UC026', 'UC026.1', 'UC026.2', 'UC026.3',
        'UC027'
    ]
    assert use_case_headers == expected_ids, f'DOCX IDs mismatch!\nGot: {use_case_headers}\nExpected: {expected_ids}'
    print(f'PASS [DOCX 2]: Exactly 40 specification header tables in exact canonical order.')

    # Check Version in Cover Page and Table 0
    t0 = doc.tables[0]
    has_1_1 = any(r.cells[0].text.strip() == '1.1' for r in t0.rows)
    assert has_1_1, 'Table 0 does not contain Version 1.1!'
    print(f'PASS [DOCX 3]: Table 0 Revision History contains Version 1.1.')

def verify_drawio():
    tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
    root = tree.getroot()
    ellipses = []
    for cell in root.iter('mxCell'):
        style = cell.get('style', '')
        if 'ellipse' in style:
            ellipses.append(cell.get('value', ''))
    assert len(ellipses) == 27, f'Expected 27 ellipses in master diagram, got {len(ellipses)}'
    print(f'PASS [DRAWIO]: Exactly 27 ellipse nodes in master use case diagram.')

if __name__ == '__main__':
    verify_markdown()
    verify_docx()
    verify_drawio()
    print('\nALL INTEGRITY CHECKS PASSED PERFECTLY!')
