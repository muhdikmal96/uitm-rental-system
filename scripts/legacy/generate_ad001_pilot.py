"""Generate AD001: Register Account Business Activity Diagram (.drawio) — clean Yes/No guards and non-overlapping lines."""

import os
import xml.etree.ElementTree as ET


def add_cell(root, cell_id, value="", style="", parent="1", vertex=False, edge=False,
             source=None, target=None, x=0, y=0, w=0, h=0, points=None):
    attrs = {"id": cell_id, "parent": parent}
    if value:
        attrs["value"] = value
    if style:
        attrs["style"] = style
    if vertex:
        attrs["vertex"] = "1"
    if edge:
        attrs["edge"] = "1"
        if source:
            attrs["source"] = source
        if target:
            attrs["target"] = target

    cell = ET.SubElement(root, "mxCell", attrs)
    if vertex:
        ET.SubElement(cell, "mxGeometry", {
            "x": str(x), "y": str(y), "width": str(w), "height": str(h), "as": "geometry"
        })
    elif edge:
        geom = ET.SubElement(cell, "mxGeometry", {"relative": "1", "as": "geometry"})
        if points:
            arr = ET.SubElement(geom, "Array", {"as": "points"})
            for px, py in points:
                ET.SubElement(arr, "mxPoint", {"x": str(px), "y": str(py)})
    return cell


def build_ad001():
    mxfile = ET.Element("mxfile", {
        "host": "app.diagrams.net",
        "modified": "2026-11-25T11:42:00.000Z",
        "agent": "Antigravity",
        "version": "24.7.17",
        "type": "device",
    })
    diagram = ET.SubElement(mxfile, "diagram", {
        "id": "ad001-register-account",
        "name": "AD001 Register Account",
    })
    model = ET.SubElement(diagram, "mxGraphModel", {
        "dx": "1160", "dy": "1350", "grid": "1", "gridSize": "10",
        "guides": "1", "tooltips": "1", "connect": "1", "arrows": "1",
        "fold": "1", "page": "1", "pageScale": "1",
        "pageWidth": "1020", "pageHeight": "1280",
        "math": "0", "shadow": "0", "background": "#FFFFFF",
    })
    root = ET.SubElement(model, "root")
    ET.SubElement(root, "mxCell", {"id": "0"})
    ET.SubElement(root, "mxCell", {"id": "1", "parent": "0"})

    s_title = "text;html=1;align=center;verticalAlign=middle;resizable=0;points=[];autosize=1;strokeColor=none;fillColor=none;fontSize=16;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
    s_frame = "swimlane;childLayout=stackLayout;resizeParent=1;resizeParentMax=0;horizontal=1;startSize=32;horizontalStack=1;html=1;fontSize=13;fontStyle=1;fontFamily=Arial;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.5;fontColor=#000000;"
    s_lane = "swimlane;html=1;startSize=30;horizontal=1;fontSize=12;fontStyle=1;fontFamily=Arial;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1;fontColor=#000000;"
    s_start = "ellipse;html=1;shape=startState;fillColor=#000000;strokeColor=#000000;"
    s_end = "ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;"
    s_act = "rounded=1;whiteSpace=wrap;html=1;arcSize=18;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.2;fontSize=11;fontFamily=Arial;fontColor=#000000;"
    s_dec = "rhombus;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.2;fontSize=10;fontFamily=Arial;fontColor=#000000;"
    s_wp = "shape=waypoint;sketch=0;size=6;pointerEvents=1;points=[];fillColor=none;resizable=0;rotatable=0;perimeter=centerPerimeter;strokeWidth=2;strokeColor=#000000;"
    s_edge = "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;endArrow=classic;endFill=1;fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
    s_line = "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;endArrow=none;endFill=0;"

    # Title
    add_cell(root, "title", "AD001: Register Account", s_title, vertex=True, x=385, y=14, w=250, h=30)

    # Frame (x=40, y=52, w=940 -> lane_actor=370, lane_sys=570)
    add_cell(root, "frame", "Register Account", s_frame, vertex=True, x=40, y=52, w=940, h=1190)
    add_cell(root, "lane_actor", "Student / Landlord", s_lane, parent="frame", vertex=True, x=0, y=32, w=370, h=1158)
    add_cell(root, "lane_sys", "System", s_lane, parent="frame", vertex=True, x=370, y=32, w=570, h=1158)

    # --- Actor Lane (width=370, center=185) ---
    add_cell(root, "n_start", "", s_start, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(root, "a_nav", "Navigate to Registration Page", s_act, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=42)
    add_cell(root, "d_chan", "Landlord\nChannel?", s_dec, parent="lane_actor", vertex=True, x=135, y=170, w=100, h=60)

    # Landlord steps (Actor)
    add_cell(root, "a_l_form", "Enter Full Name, Email, Phone,\nPassword & Submit Form", s_act, parent="lane_actor", vertex=True, x=70, y=262, w=230, h=48)
    add_cell(root, "a_l_otp", "Enter 6-Digit OTP Code\nand Submit Verification", s_act, parent="lane_actor", vertex=True, x=70, y=432, w=230, h=46)

    # Student steps (Actor)
    add_cell(root, "a_s_sso", "Click 'Sign in with Google'\nand Authenticate with UiTM Account", s_act, parent="lane_actor", vertex=True, x=70, y=625, w=230, h=48)
    add_cell(root, "a_s_gender", "Select Confirmed Gender\n(Male / Female) and Submit", s_act, parent="lane_actor", vertex=True, x=70, y=980, w=230, h=46)

    # --- System Lane (width=570, main column x=45..275, center=160; side error boxes x=315..475; right gutter x=490..560) ---
    add_cell(root, "d_l_valid", "Input Valid &\nEmail Unique?", s_dec, parent="lane_sys", vertex=True, x=95, y=250, w=130, h=70)
    add_cell(root, "s_l_err", "Display Validation Error\nor Duplicate Email Alert", s_act, parent="lane_sys", vertex=True, x=315, y=262, w=160, h=46)
    add_cell(root, "s_l_otp", "Generate 6-Digit OTP, Invoke UC002\nto Send Email & Display OTP Form", s_act, parent="lane_sys", vertex=True, x=45, y=352, w=230, h=48)
    add_cell(root, "d_otp_ok", "OTP Valid &\nNot Expired?", s_dec, parent="lane_sys", vertex=True, x=95, y=420, w=130, h=70)
    add_cell(root, "s_otp_err", "Display Invalid/Expired\nOTP Alert", s_act, parent="lane_sys", vertex=True, x=315, y=432, w=160, h=46)
    add_cell(root, "s_l_save", "Save Verified Landlord Account &\nRedirect to Landlord Dashboard", s_act, parent="lane_sys", vertex=True, x=45, y=522, w=230, h=48)

    # Student SSO steps (System)
    add_cell(root, "d_uitm", "Ends with\n@student.uitm.edu.my?", s_dec, parent="lane_sys", vertex=True, x=78, y=612, w=164, h=74)
    add_cell(root, "s_s_err", "Reject Access:\nRequire UiTM Email", s_act, parent="lane_sys", vertex=True, x=315, y=626, w=160, h=46)
    add_cell(root, "s_s_extract", "Extract 10-Digit Student ID &\nDetect Gender via Patronymic Rules", s_act, parent="lane_sys", vertex=True, x=45, y=718, w=230, h=48)
    add_cell(root, "d_gender", "Gender\nDetected?", s_dec, parent="lane_sys", vertex=True, x=95, y=795, w=130, h=68)
    add_cell(root, "s_s_dir1", "Save Verified Student Account\n& Open Accommodation Directory", s_act, parent="lane_sys", vertex=True, x=295, y=804, w=185, h=50)
    add_cell(root, "s_s_lock", "Save Account Without Gender,\nLock Listings & Open Gender Form", s_act, parent="lane_sys", vertex=True, x=45, y=896, w=230, h=48)
    add_cell(root, "s_s_saveg", "Save Confirmed Gender &\nOpen Accommodation Directory", s_act, parent="lane_sys", vertex=True, x=45, y=980, w=230, h=48)

    # Single End Node + Waypoint Merge Junctions (in lane_sys, x=520 spine)
    add_cell(root, "wp_otp_err", "", s_wp, parent="lane_sys", vertex=True, x=510, y=445, w=20, h=20)
    add_cell(root, "wp_l_save", "", s_wp, parent="lane_sys", vertex=True, x=510, y=536, w=20, h=20)
    add_cell(root, "wp_s_err", "", s_wp, parent="lane_sys", vertex=True, x=510, y=639, w=20, h=20)
    add_cell(root, "wp_s_dir1", "", s_wp, parent="lane_sys", vertex=True, x=510, y=819, w=20, h=20)
    add_cell(root, "wp_end", "", s_wp, parent="lane_sys", vertex=True, x=150, y=1052, w=20, h=20)
    add_cell(root, "n_end", "", s_end, parent="lane_sys", vertex=True, x=144, y=1092, w=32, h=32)

    # --- Edges (parent="frame") ---
    # lane_actor offset=(0, 32), lane_sys offset=(370, 32)
    add_cell(root, "e1", "", s_edge, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(root, "e2", "", s_edge, parent="frame", edge=True, source="a_nav", target="d_chan")
    add_cell(root, "e3", "Yes", s_edge, parent="frame", edge=True, source="d_chan", target="a_l_form")
    add_cell(root, "e4", "No (Student SSO)", s_edge, parent="frame", edge=True, source="d_chan", target="a_s_sso",
             points=[(42, 232), (42, 681)])

    # Landlord flow (non-overlapping top entry for a_l_otp!)
    add_cell(root, "e5", "", s_edge, parent="frame", edge=True, source="a_l_form", target="d_l_valid")
    add_cell(root, "e6", "No", s_edge, parent="frame", edge=True, source="d_l_valid", target="s_l_err")
    add_cell(root, "e7", "Yes", s_edge, parent="frame", edge=True, source="d_l_valid", target="s_l_otp")
    add_cell(root, "e8", "", s_edge + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True,
             source="s_l_otp", target="a_l_otp", points=[(185, 408)])
    add_cell(root, "e9", "", s_edge + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True,
             source="a_l_otp", target="d_otp_ok")
    add_cell(root, "e10", "No", s_edge, parent="frame", edge=True, source="d_otp_ok", target="s_otp_err")
    add_cell(root, "e11", "Yes", s_edge, parent="frame", edge=True, source="d_otp_ok", target="s_l_save")

    # Student flow (non-overlapping top entry for a_s_gender!)
    add_cell(root, "e12", "", s_edge, parent="frame", edge=True, source="a_s_sso", target="d_uitm")
    add_cell(root, "e13", "No", s_edge, parent="frame", edge=True, source="d_uitm", target="s_s_err")
    add_cell(root, "e14", "Yes", s_edge, parent="frame", edge=True, source="d_uitm", target="s_s_extract")
    add_cell(root, "e15", "", s_edge, parent="frame", edge=True, source="s_s_extract", target="d_gender")
    add_cell(root, "e16", "Yes", s_edge, parent="frame", edge=True, source="d_gender", target="s_s_dir1")
    add_cell(root, "e17", "No", s_edge, parent="frame", edge=True, source="d_gender", target="s_s_lock")
    add_cell(root, "e18", "", s_edge + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True,
             source="s_s_lock", target="a_s_gender", points=[(185, 952)])
    add_cell(root, "e19", "", s_edge + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True,
             source="a_s_gender", target="s_s_saveg")

    # Clean Waypoint-merged spine (single line down right gutter -> wp_end -> n_end)
    add_cell(root, "e20", "", s_line, parent="frame", edge=True, source="s_l_err", target="wp_otp_err",
             points=[(890, 317)])
    add_cell(root, "e21", "", s_line, parent="frame", edge=True, source="s_otp_err", target="wp_otp_err")
    add_cell(root, "e22", "", s_line, parent="frame", edge=True, source="wp_otp_err", target="wp_l_save")
    add_cell(root, "e23", "", s_line, parent="frame", edge=True, source="s_l_save", target="wp_l_save")
    add_cell(root, "e24", "", s_line, parent="frame", edge=True, source="wp_l_save", target="wp_s_err")
    add_cell(root, "e25", "", s_line, parent="frame", edge=True, source="s_s_err", target="wp_s_err")
    add_cell(root, "e26", "", s_line, parent="frame", edge=True, source="wp_s_err", target="wp_s_dir1")
    add_cell(root, "e27", "", s_line, parent="frame", edge=True, source="s_s_dir1", target="wp_s_dir1")
    add_cell(root, "e28", "", s_line, parent="frame", edge=True, source="wp_s_dir1", target="wp_end",
             points=[(890, 1094)])
    add_cell(root, "e29", "", s_line, parent="frame", edge=True, source="s_s_saveg", target="wp_end")
    add_cell(root, "e30", "", s_edge, parent="frame", edge=True, source="wp_end", target="n_end")

    os.makedirs("docs/diagrams/AD", exist_ok=True)
    out_path = "docs/diagrams/AD/AD001_Register_Account.drawio"
    ET.indent(mxfile, space="  ")
    ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)
    print(f"Wrote {out_path}")


if __name__ == "__main__":
    build_ad001()
