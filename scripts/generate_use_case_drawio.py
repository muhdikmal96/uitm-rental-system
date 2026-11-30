import xml.etree.ElementTree as ET
import os

def generate_use_case_drawio():
    xml_header = '<?xml version="1.0" encoding="UTF-8"?>\n'
    
    # Authoritative 27-Case Register divided cleanly:
    # Left Column (17 Use Cases): Landlord & Admin Management + Shared Services
    # Right Column (10 Use Cases): UC025 included + 9 Student-Specific Tenancy, Matching & Reporting
    # Total = 27 use cases.

    left_column = [
        ('uc01', 'Register Account'),
        ('uc05', 'Create Listing'),
        ('uc07', 'Update Listing'),
        ('uc09', 'Resubmit Listing'),
        ('uc10', 'Maintain Room Inventory'),
        ('uc14', 'Review Application'),
        ('uc16', 'Verify Deposit'),
        ('uc19', 'Manage Rent Ledger'),
        ('uc04', 'Verify Landlord'),
        ('uc08', 'Archive Listing'),
        ('uc11', 'Verify Listing'),
        ('uc12', 'Manage Landlord Accounts'),
        ('uc06', 'View Listings'),
        ('uc02', 'View Profile'),
        ('uc03', 'Update Profile'),
        ('uc23', 'Send Message'),
        ('uc24', 'Manage Notifications'),
    ]

    right_column = [
        ('uc25', 'Send Verification Code'),  # <<include>> from uc01
        ('uc13', 'Apply Rental'),
        ('uc15', 'Accept Agreement'),
        ('uc26', 'Submit Deposit Receipt'),
        ('uc17', 'View Accommodation'),
        ('uc18', 'Submit Rent Receipt'),
        ('uc20', 'Set Lifestyle Preferences'),
        ('uc21', 'Update Matching Priorities'),
        ('uc22', 'View Compatible Housemates'),
        ('uc27', 'Report Landlord'),
    ]

    # Target sets matching docs/SRS/SRS.md Section 3.1
    landlord_targets = [
        'uc01', 'uc05', 'uc07', 'uc09', 'uc10', 'uc14', 'uc16', 'uc19',
        'uc04', 'uc08', 'uc06', 'uc02', 'uc03', 'uc23', 'uc24'
    ]
    
    admin_targets = [
        'uc04', 'uc08', 'uc11', 'uc12', 'uc06', 'uc02', 'uc03', 'uc23', 'uc24'
    ]
    
    student_targets_right = [
        'uc13', 'uc15', 'uc26', 'uc17', 'uc18', 'uc20', 'uc21', 'uc22', 'uc27'
    ]

    mxfile = ET.Element('mxfile', host="Electron", agent="Antigravity", version="21.0.0", type="device")
    diagram = ET.SubElement(mxfile, 'diagram', id="uitm-use-case-2col", name="UiTM Rental System Use Case")
    graph_model = ET.SubElement(diagram, 'mxGraphModel', 
                                dx="1200", dy="900", grid="1", gridSize="10", 
                                guides="1", tooltips="1", connect="1", arrows="1", 
                                fold="1", page="1", pageScale="1", pageWidth="1169", 
                                pageHeight="1150", math="0", shadow="0")
    root = ET.SubElement(graph_model, 'root')

    ET.SubElement(root, 'mxCell', id="0")
    ET.SubElement(root, 'mxCell', id="1", parent="0")

    # Boundary dimensions
    b_x, b_y, b_w, b_h = 170, 30, 720, 1020
    boundary = ET.SubElement(root, 'mxCell', 
                             id="boundary", 
                             value="Rental Accommodation and Housemate Matching System for UiTM Jasin", 
                             style="shape=swimlane;whiteSpace=wrap;html=1;startSize=28;fillColor=#f8fafc;strokeColor=#334155;fontStyle=1;fontSize=12;fontColor=#0f172a;swimlaneFillColor=#f8fafc;",
                             vertex="1", 
                             parent="1")
    ET.SubElement(boundary, 'mxGeometry', x=str(b_x), y=str(b_y), width=str(b_w), height=str(b_h), **{'as': 'geometry'})

    # Actors
    act_ll = ET.SubElement(root, 'mxCell', id="actor_landlord", value="Landlord",
                           style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#eff6ff;strokeColor=#1e40af;fontStyle=1;fontSize=12;fontColor=#1e40af;",
                           vertex="1", parent="1")
    ET.SubElement(act_ll, 'mxGeometry', x="40", y="250", width="45", height="85", **{'as': 'geometry'})

    act_admin = ET.SubElement(root, 'mxCell', id="actor_admin", value="URHP Admin",
                             style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#fef2f2;strokeColor=#991b1b;fontStyle=1;fontSize=12;fontColor=#991b1b;",
                             vertex="1", parent="1")
    ET.SubElement(act_admin, 'mxGeometry', x="40", y="680", width="45", height="85", **{'as': 'geometry'})

    act_st = ET.SubElement(root, 'mxCell', id="actor_student", value="Student",
                          style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#f0fdf4;strokeColor=#166534;fontStyle=1;fontSize=12;fontColor=#166534;",
                          vertex="1", parent="1")
    ET.SubElement(act_st, 'mxGeometry', x="950", y="280", width="45", height="85", **{'as': 'geometry'})

    # Styles
    normal_style = "ellipse;whiteSpace=wrap;html=1;fillColor=#ffffff;strokeColor=#334155;strokeWidth=1.2;fontSize=10.5;fontColor=#0f172a;fontFamily=Helvetica;"
    included_style = "ellipse;whiteSpace=wrap;html=1;fillColor=#f1f5f9;strokeColor=#475569;strokeWidth=1.2;dashed=1;fontSize=10;fontColor=#334155;fontStyle=2;fontFamily=Helvetica;"

    # Placement coordinates
    y_start = 55
    y_step = 55
    oval_w = 220
    oval_h = 38
    left_x = 30
    right_x = 470

    # Left Column (17 UCs)
    for idx, (ucid, title) in enumerate(left_column):
        y_pos = y_start + (idx * y_step)
        c = ET.SubElement(root, 'mxCell', id=ucid, value=title, style=normal_style, vertex="1", parent="boundary")
        ET.SubElement(c, 'mxGeometry', x=str(left_x), y=str(y_pos), width=str(oval_w), height=str(oval_h), **{'as': 'geometry'})

    # Right Column (10 UCs)
    for idx, (ucid, title) in enumerate(right_column):
        y_pos = y_start + (idx * y_step)
        style = included_style if ucid == 'uc25' else normal_style
        c = ET.SubElement(root, 'mxCell', id=ucid, value=title, style=style, vertex="1", parent="boundary")
        ET.SubElement(c, 'mxGeometry', x=str(right_x), y=str(y_pos), width=str(oval_w), height=str(oval_h), **{'as': 'geometry'})

    # Include edge: uc01 -> uc25
    edge_inc = ET.SubElement(root, 'mxCell', id="edge_inc_01_25", value="&lt;&lt;include&gt;&gt;",
                            style="edgeStyle=none;html=1;dashed=1;endArrow=open;endFill=0;strokeColor=#475569;strokeWidth=1.5;fontSize=10;fontColor=#1e293b;fontStyle=2;exitX=1;exitY=0.5;exitDx=0;exitDy=0;entryX=0;entryY=0.5;entryDx=0;entryDy=0;labelBackgroundColor=#f8fafc;verticalAlign=bottom;",
                            edge="1", parent="boundary", source="uc01", target="uc25")
    ET.SubElement(edge_inc, 'mxGeometry', relative="1", **{'as': 'geometry'})

    edge_counter = 100

    # 1. Landlord Edges -> Left Column (Direct connections to left edge, zero crossing)
    for target in landlord_targets:
        edge_counter += 1
        eid = f"edge_{edge_counter}"
        e = ET.SubElement(root, 'mxCell', id=eid,
                          style="endArrow=none;html=1;rounded=0;strokeColor=#3b82f6;strokeWidth=1.1;entryX=0;entryY=0.5;entryDx=0;entryDy=0;",
                          edge="1", parent="1", source="actor_landlord", target=target)
        ET.SubElement(e, 'mxGeometry', relative="1", **{'as': 'geometry'})

    # 2. Admin Edges -> Left Column (Direct connections to left edge, zero crossing)
    for target in admin_targets:
        edge_counter += 1
        eid = f"edge_{edge_counter}"
        e = ET.SubElement(root, 'mxCell', id=eid,
                          style="endArrow=none;html=1;rounded=0;strokeColor=#ef4444;strokeWidth=1.1;entryX=0;entryY=0.5;entryDx=0;entryDy=0;",
                          edge="1", parent="1", source="actor_admin", target=target)
        ET.SubElement(e, 'mxGeometry', relative="1", **{'as': 'geometry'})

    # 3. Student Edges -> Right Column (Direct connections to right edge, zero crossing)
    for target in student_targets_right:
        edge_counter += 1
        eid = f"edge_{edge_counter}"
        e = ET.SubElement(root, 'mxCell', id=eid,
                          style="endArrow=none;html=1;rounded=0;strokeColor=#10b981;strokeWidth=1.1;entryX=1;entryY=0.5;entryDx=0;entryDy=0;",
                          edge="1", parent="1", source="actor_student", target=target)
        ET.SubElement(e, 'mxGeometry', relative="1", **{'as': 'geometry'})

    # 4. Student Edge -> uc01 (Over top margin waypoint to avoid touching any oval)
    edge_counter += 1
    eid_uc01 = f"edge_{edge_counter}"
    e_uc01 = ET.SubElement(root, 'mxCell', id=eid_uc01,
                           style="endArrow=none;html=1;rounded=0;strokeColor=#10b981;strokeWidth=1.1;entryX=0.5;entryY=0;entryDx=0;entryDy=0;",
                           edge="1", parent="1", source="actor_student", target="uc01")
    geo_uc01 = ET.SubElement(e_uc01, 'mxGeometry', relative="1", **{'as': 'geometry'})
    arr_uc01 = ET.SubElement(geo_uc01, 'Array', **{'as': 'points'})
    ET.SubElement(arr_uc01, 'mxPoint', x="930", y="50")
    ET.SubElement(arr_uc01, 'mxPoint', x="310", y="50")

    # 5. Student Edges -> Left Column bottom (uc06, uc02, uc03, uc23, uc24)
    # Waypoint down the right margin to y=650 (below uc27 at y=550), then across empty whitespace to right edge of left column ovals
    for target in ['uc06', 'uc02', 'uc03', 'uc23', 'uc24']:
        edge_counter += 1
        eid = f"edge_{edge_counter}"
        e = ET.SubElement(root, 'mxCell', id=eid,
                          style="endArrow=none;html=1;rounded=0;strokeColor=#10b981;strokeWidth=1.1;entryX=1;entryY=0.5;entryDx=0;entryDy=0;",
                          edge="1", parent="1", source="actor_student", target=target)
        geo = ET.SubElement(e, 'mxGeometry', relative="1", **{'as': 'geometry'})
        arr = ET.SubElement(geo, 'Array', **{'as': 'points'})
        ET.SubElement(arr, 'mxPoint', x="930", y="650")

    # Serialize
    xml_str = ET.tostring(mxfile, encoding='utf-8').decode('utf-8')
    full_content = xml_header + xml_str
    
    out_path = 'docs/diagrams/uitm_use_case.drawio'
    with open(out_path, 'w', encoding='utf-8') as f:
        f.write(full_content)
    
    print(f"Generated Zero-Collision 17/10 Draw.io XML -> {out_path}")
    print(f"Total use cases: {len(left_column) + len(right_column)}, Total edges: {edge_counter - 100 + 1}")

if __name__ == '__main__':
    generate_use_case_drawio()
