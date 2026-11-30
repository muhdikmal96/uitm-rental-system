import docx
from docx.shared import Inches, Pt, RGBColor
from docx.oxml import parse_xml, OxmlElement
from docx.oxml.ns import nsdecls, qn
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
import os

def set_cell_shading(cell, color_hex):
    shading_elm = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{color_hex}"/>')
    cell._tc.get_or_add_tcPr().append(shading_elm)

def set_cell_margins(cell, top=100, bottom=100, left=150, right=150):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
    tcPr.append(tcMar)

def enhance_srs_docx():
    doc_path = 'docs/SRS.docx'
    doc = docx.Document(doc_path)
    
    # 1. Page Setup: Standard A4, 1-inch margins
    for section in doc.sections:
        section.page_width = Inches(8.27)  # A4
        section.page_height = Inches(11.69)
        section.top_margin = Inches(1.0)
        section.bottom_margin = Inches(1.0)
        section.left_margin = Inches(1.0)
        section.right_margin = Inches(1.0)

    # 2. Set Normal Font to Arial 10.5pt
    style_normal = doc.styles['Normal']
    font = style_normal.font
    font.name = 'Arial'
    font.size = Pt(10.5)
    font.color.rgb = RGBColor(0x1E, 0x29, 0x3B) # Slate 800

    # 3. Locate Section 3.1 and Insert Diagram Image
    img_path = 'docs/diagrams/uitm_use_case.png'
    if os.path.exists(img_path):
        target_idx = None
        for i, p in enumerate(doc.paragraphs):
            # Look for Section 3.1 in main body
            if '3.1 USE CASE DIAGRAM' in p.text.upper() and i > 50:
                target_idx = i
                break
        
        if target_idx is not None:
            # Insert picture after paragraph
            p_img = doc.paragraphs[target_idx].insert_paragraph_before()
            p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
            run = p_img.add_run()
            run.add_picture(img_path, width=Inches(6.0))
            
            p_cap = doc.paragraphs[target_idx].insert_paragraph_before()
            p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
            r_cap = p_cap.add_run('Figure 3.1: Master Use Case Diagram for UiTM Rental Accommodation and Housemate Matching System')
            r_cap.font.size = Pt(9.5)
            r_cap.font.italic = True
            r_cap.font.color.rgb = RGBColor(0x47, 0x55, 0x69)
            print("Inserted Figure 3.1 image successfully!")

    # 4. Enhance all Tables: Borders, Shading, Cell Padding
    for t_idx, table in enumerate(doc.tables):
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        
        # Border XML
        tblPr = table._tbl.tblPr
        borders = parse_xml(
            f'<w:tblBorders {nsdecls("w")}>'
            f'<w:top w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            f'<w:bottom w:val="single" w:sz="6" w:space="0" w:color="CBD5E1"/>'
            f'<w:insideH w:val="single" w:sz="4" w:space="0" w:color="E2E8F0"/>'
            f'<w:insideV w:val="none"/>'
            f'<w:left w:val="none"/>'
            f'<w:right w:val="none"/>'
            f'</w:tblBorders>'
        )
        tblPr.append(borders)
        
        # Format rows
        for r_idx, row in enumerate(table.rows):
            is_header = (r_idx == 0)
            for cell in row.cells:
                cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
                set_cell_margins(cell, top=80, bottom=80, left=120, right=120)
                
                if is_header:
                    set_cell_shading(cell, "F1F5F9")
                    for p in cell.paragraphs:
                        for run in p.runs:
                            run.font.bold = True
                            run.font.size = Pt(9.5)
                            run.font.color.rgb = RGBColor(0x0F, 0x17, 0x2A)
                else:
                    for p in cell.paragraphs:
                        for run in p.runs:
                            run.font.size = Pt(9)
                            run.font.color.rgb = RGBColor(0x1E, 0x29, 0x3B)

    out_path = 'docs/SRS.docx'
    doc.save(out_path)
    print(f"Enhanced {out_path} successfully! Size: {os.path.getsize(out_path):,} bytes")

if __name__ == '__main__':
    enhance_srs_docx()
