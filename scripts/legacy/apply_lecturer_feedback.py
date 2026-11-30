import docx
from docx.shared import Pt, RGBColor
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

def apply_feedback():
    doc_path = 'docs/SRS/SRS_Pyxis_Final V2.docx'
    print(f"Loading {doc_path}...")
    doc = docx.Document(doc_path)

    # 1. Cover Page Version to 1.0
    p3 = doc.paragraphs[3]
    p3.text = p3.text.replace("Document Version: 5.0", "Document Version: 1.0")
    p3.text = p3.text.replace("Document Version: 4.0", "Document Version: 1.0")
    print("[1/5] Cover page version updated to 1.0")

    # 2. Table 0 (Revisions) - Set single clean Version 1.0 row as mandated by lecturer
    t0 = doc.tables[0]
    while len(t0.rows) > 2:
        tr = t0.rows[-1]._tr
        tr.getparent().remove(tr)
    
    row1 = t0.rows[1]
    update_cell_text(row1.cells[0], "1.0", bold=True)
    update_cell_text(row1.cells[1], "Muhammad Ikmal Bin Russli")
    update_cell_text(row1.cells[2], "Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models.")
    update_cell_text(row1.cells[3], "23/11/2026")
    print("[2/5] Table 0 (Revisions) updated to single canonical Version 1.0")

    # 3. Master Diagram P138 image blob replacement
    with open('docs/diagrams/uitm_use_case.png', 'rb') as f:
        img_bytes = f.read()

    part = doc.part.related_parts['rId10']
    part._blob = img_bytes
    print(f"[3/5] Master diagram image blob replaced with solid oval Send Verification Code ({len(img_bytes)} bytes)")

    # 4. Remove Appendix B from Body
    removed_app_b = False
    for p in doc.paragraphs:
        if 'Appendix B - GROUP LOG' in p.text and p._p.getparent() is not None:
            p._p.getparent().remove(p._p)
            removed_app_b = True
    print(f"[4/5] Removed Appendix B from Body: {removed_app_b}")

    # 5. Remove Appendix B from TOC
    removed_toc_b = False
    for p in doc.paragraphs:
        if 'Appendix B - GROUP LOG' in p.text and p._p.getparent() is not None:
            p._p.getparent().remove(p._p)
            removed_toc_b = True
    print(f"[5/5] Removed Appendix B from TOC: {removed_toc_b}")

    # Try saving to primary path, if locked save to staging file
    try:
        doc.save(doc_path)
        print(f"SUCCESS: Saved directly to {doc_path}!")
    except PermissionError:
        staging_path = 'docs/SRS/SRS_Pyxis_Final_V2_Updated.docx'
        doc.save(staging_path)
        print(f"LOCKED: File is currently open in Word. Saved to {staging_path} successfully!")

if __name__ == '__main__':
    apply_feedback()
