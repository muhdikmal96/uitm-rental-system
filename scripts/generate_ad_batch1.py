"""Generate AD002 and AD004-AD010 Business Activity Diagrams (.drawio) following AD001 pilot template.
Preserves AD001 and AD003 untouched.
"""

import os
import xml.etree.ElementTree as ET

S_TITLE = "text;html=1;align=center;verticalAlign=middle;resizable=0;points=[];autosize=1;strokeColor=none;fillColor=none;fontSize=16;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
S_FRAME = "swimlane;childLayout=stackLayout;resizeParent=1;resizeParentMax=0;horizontal=1;startSize=32;horizontalStack=1;html=1;fontSize=13;fontStyle=1;fontFamily=Arial;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.5;fontColor=#000000;"
S_LANE = "swimlane;html=1;startSize=30;horizontal=1;fontSize=12;fontStyle=1;fontFamily=Arial;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1;fontColor=#000000;"
S_START = "ellipse;html=1;shape=startState;fillColor=#000000;strokeColor=#000000;"
S_END = "ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;"
S_ACT = "rounded=1;whiteSpace=wrap;html=1;arcSize=18;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.2;fontSize=11;fontFamily=Arial;fontColor=#000000;"
S_DEC = "rhombus;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.2;fontSize=10;fontFamily=Arial;fontColor=#000000;"
S_WP = "shape=waypoint;sketch=0;size=6;pointerEvents=1;points=[];fillColor=none;resizable=0;rotatable=0;perimeter=centerPerimeter;strokeWidth=2;strokeColor=#000000;"
S_EDGE = "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;endArrow=classic;endFill=1;fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
S_LINE = "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;endArrow=none;endFill=0;"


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


def new_diagram(diag_id, diag_name, title_text, frame_title, actor_label, page_h, frame_h):
    mxfile = ET.Element("mxfile", {
        "host": "app.diagrams.net",
        "modified": "2026-11-25T14:45:00.000Z",
        "agent": "Antigravity",
        "version": "24.7.17",
        "type": "device",
    })
    diagram = ET.SubElement(mxfile, "diagram", {"id": diag_id, "name": diag_name})
    model = ET.SubElement(diagram, "mxGraphModel", {
        "dx": "1160", "dy": str(page_h + 70), "grid": "1", "gridSize": "10",
        "guides": "1", "tooltips": "1", "connect": "1", "arrows": "1",
        "fold": "1", "page": "1", "pageScale": "1",
        "pageWidth": "1020", "pageHeight": str(page_h),
        "math": "0", "shadow": "0", "background": "#FFFFFF",
    })
    root = ET.SubElement(model, "root")
    ET.SubElement(root, "mxCell", {"id": "0"})
    ET.SubElement(root, "mxCell", {"id": "1", "parent": "0"})

    add_cell(root, "title", title_text, S_TITLE, vertex=True, x=340, y=14, w=340, h=30)
    add_cell(root, "frame", frame_title, S_FRAME, vertex=True, x=40, y=52, w=940, h=frame_h)
    add_cell(root, "lane_actor", actor_label, S_LANE, parent="frame", vertex=True, x=0, y=32, w=370, h=frame_h - 32)
    add_cell(root, "lane_sys", "System", S_LANE, parent="frame", vertex=True, x=370, y=32, w=570, h=frame_h - 32)
    return mxfile, root


def write_drawio(mxfile, filename, out_dir="docs/diagrams/AD"):
    os.makedirs(out_dir, exist_ok=True)
    out_path = os.path.join(out_dir, filename)
    ET.indent(mxfile, space="  ")
    ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)
    return out_path


def validate_diagram(mxfile, filename):
    root = mxfile.find(".//root")
    boxes = {"lane_actor": [], "lane_sys": []}
    abs_boxes = {}
    diamonds = set()
    cells = {}
    lane_offsets = {"lane_actor": (0, 32), "lane_sys": (370, 32)}
    for c in root.findall("mxCell"):
        cid = c.attrib["id"]
        cells[cid] = c
        parent = c.attrib.get("parent", "")
        if c.attrib.get("vertex") == "1" and parent in boxes:
            g = c.find("mxGeometry")
            x, y, w, h = int(g.attrib["x"]), int(g.attrib["y"]), int(g.attrib["width"]), int(g.attrib["height"])
            boxes[parent].append((cid, x, y, w, h))
            ox, oy = lane_offsets[parent]
            abs_boxes[cid] = (x + ox, y + oy, w, h)
            if "rhombus" in c.attrib.get("style", ""):
                diamonds.add(cid)

    for lane, items in boxes.items():
        for i in range(len(items)):
            id1, x1, y1, w1, h1 = items[i]
            for j in range(i + 1, len(items)):
                id2, x2, y2, w2, h2 = items[j]
                if x1 < x2 + w2 and x1 + w1 > x2 and y1 < y2 + h2 and y1 + h1 > y2:
                    raise ValueError(f"{filename} overlap in {lane}: {id1} and {id2}")

    for c in root.findall("mxCell"):
        if c.attrib.get("edge") == "1":
            src = c.attrib.get("source")
            tgt = c.attrib.get("target")
            if src not in cells or tgt not in cells:
                raise ValueError(f"{filename} broken edge {c.attrib['id']}: {src} -> {tgt}")
            if src in diamonds:
                val = c.attrib.get("value", "")
                if val not in ("Yes", "No"):
                    raise ValueError(f"{filename} diamond edge {c.attrib['id']} from {src} has value '{val}' (must be Yes/No)")
            # Check explicit waypoints do not fall inside any unrelated vertex box
            pts = c.findall(".//mxPoint")
            for p in pts:
                px, py = int(p.attrib["x"]), int(p.attrib["y"])
                for bid, (bx, by, bw, bh) in abs_boxes.items():
                    if bid in (src, tgt):
                        continue
                    if bx < px < bx + bw and by < py < by + bh:
                        raise ValueError(f"{filename} edge {c.attrib['id']} waypoint ({px},{py}) inside box {bid}")


def build_ad002():
    mx, r = new_diagram(
        "ad002-send-verification-code", "AD002 Send Verification Code",
        "AD002: Send Verification Code", "Send Verification Code",
        "UC001 / Landlord", 838, 748
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_invoke", "Request a Verification Code\nDuring Registration or Resend", S_ACT, parent="lane_actor", vertex=True, x=70, y=104, w=230, h=48)

    add_cell(r, "d_resend", "Resend\nRequest?", S_DEC, parent="lane_sys", vertex=True, x=95, y=94, w=130, h=68)
    add_cell(r, "s_inval", "Invalidate Prior\nVerification Code", S_ACT, parent="lane_sys", vertex=True, x=315, y=105, w=160, h=46)
    add_cell(r, "s_gen", "Generate 6-Digit OTP &\nStore with 10-Minute Expiry", S_ACT, parent="lane_sys", vertex=True, x=45, y=200, w=230, h=48)
    add_cell(r, "s_render", "Render Official UiTM Landlord\nVerification Email Template", S_ACT, parent="lane_sys", vertex=True, x=45, y=276, w=230, h=48)
    add_cell(r, "s_disp", "Dispatch Verification Email\nvia Mail Transport Service", S_ACT, parent="lane_sys", vertex=True, x=45, y=352, w=230, h=48)
    add_cell(r, "d_sent", "Mail Delivery\nSuccessful?", S_DEC, parent="lane_sys", vertex=True, x=95, y=430, w=130, h=68)
    add_cell(r, "s_err", "Log Delivery Failure and\nPrompt a Registration Retry", S_ACT, parent="lane_sys", vertex=True, x=308, y=441, w=175, h=46)
    add_cell(r, "s_ret", "Resume Account Registration", S_ACT, parent="lane_sys", vertex=True, x=45, y=532, w=230, h=48)

    add_cell(r, "wp_err", "", S_WP, parent="lane_sys", vertex=True, x=510, y=454, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=610, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=650, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_invoke")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_invoke", target="d_resend")
    add_cell(r, "e3", "Yes", S_EDGE, parent="frame", edge=True, source="d_resend", target="s_inval")
    add_cell(r, "e4", "", S_EDGE + "exitX=0.5;exitY=1;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_inval", target="s_gen", points=[(765, 256)])
    add_cell(r, "e5", "No", S_EDGE, parent="frame", edge=True, source="d_resend", target="s_gen")
    add_cell(r, "e6", "", S_EDGE, parent="frame", edge=True, source="s_gen", target="s_render")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_render", target="s_disp")
    add_cell(r, "e8", "", S_EDGE, parent="frame", edge=True, source="s_disp", target="d_sent")
    add_cell(r, "e9", "No", S_EDGE, parent="frame", edge=True, source="d_sent", target="s_err")
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_sent", target="s_ret")
    add_cell(r, "e11", "", S_LINE, parent="frame", edge=True, source="s_err", target="wp_err")
    add_cell(r, "e12", "", S_LINE, parent="frame", edge=True, source="wp_err", target="wp_end", points=[(890, 652)])
    add_cell(r, "e13", "", S_LINE, parent="frame", edge=True, source="s_ret", target="wp_end")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD002_Send_Verification_Code.drawio"


def build_ad004():
    mx, r = new_diagram(
        "ad004-update-profile", "AD004 Update Profile",
        "AD004: Update Profile", "Update Profile",
        "Student / Landlord / URHP Admin", 960, 870
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Edit Profile Section", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=44)
    add_cell(r, "a_edit", "Modify Name, Phone, Email (Landlord),\nUpload Avatar & Click 'Save Changes'", S_ACT, parent="lane_actor", vertex=True, x=70, y=194, w=230, h=48)

    add_cell(r, "s_form", "Display Pre-Filled Editable\nProfile Form", S_ACT, parent="lane_sys", vertex=True, x=45, y=100, w=230, h=48)
    add_cell(r, "d_avatar", "Avatar Format &\nSize <= 5 MB Valid?", S_DEC, parent="lane_sys", vertex=True, x=85, y=182, w=150, h=72)
    add_cell(r, "s_av_err", "Display Invalid Avatar\nFormat or Size Error", S_ACT, parent="lane_sys", vertex=True, x=315, y=195, w=160, h=46)
    add_cell(r, "s_av_save", "Store Uploaded Avatar Image\nin System Storage", S_ACT, parent="lane_sys", vertex=True, x=45, y=282, w=230, h=46)
    add_cell(r, "d_syntax", "Name & Phone\nSyntax Valid?", S_DEC, parent="lane_sys", vertex=True, x=95, y=358, w=130, h=68)
    add_cell(r, "s_syn_err", "Display Inline\nValidation Alert", S_ACT, parent="lane_sys", vertex=True, x=315, y=369, w=160, h=46)
    add_cell(r, "d_email", "Landlord Email\nModified?", S_DEC, parent="lane_sys", vertex=True, x=95, y=456, w=130, h=68)
    add_cell(r, "s_reverify", "Persist Changed Email, Reset\nVerification & Prompt OTP", S_ACT, parent="lane_sys", vertex=True, x=305, y=466, w=175, h=48)
    add_cell(r, "s_save", "Preserve Student Email, Save Profile\n& Display Success Notification", S_ACT, parent="lane_sys", vertex=True, x=45, y=560, w=230, h=48)

    add_cell(r, "wp_av", "", S_WP, parent="lane_sys", vertex=True, x=510, y=208, w=20, h=20)
    add_cell(r, "wp_syn", "", S_WP, parent="lane_sys", vertex=True, x=510, y=382, w=20, h=20)
    add_cell(r, "wp_em", "", S_WP, parent="lane_sys", vertex=True, x=510, y=480, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=680, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=724, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_form")
    # Reroute e3 cleanly through the gap below a_nav (y=178) and above a_edit (y=226)
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_form", target="a_edit", points=[(530, 202), (185, 202)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_edit", target="d_avatar")
    add_cell(r, "e5", "No", S_EDGE, parent="frame", edge=True, source="d_avatar", target="s_av_err")
    add_cell(r, "e6", "Yes", S_EDGE, parent="frame", edge=True, source="d_avatar", target="s_av_save")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_av_save", target="d_syntax")
    add_cell(r, "e8", "No", S_EDGE, parent="frame", edge=True, source="d_syntax", target="s_syn_err")
    add_cell(r, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_syntax", target="d_email")
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_email", target="s_reverify")
    add_cell(r, "e11", "No", S_EDGE, parent="frame", edge=True, source="d_email", target="s_save")

    add_cell(r, "e12", "", S_LINE, parent="frame", edge=True, source="s_av_err", target="wp_av")
    add_cell(r, "e13", "", S_LINE, parent="frame", edge=True, source="wp_av", target="wp_syn")
    add_cell(r, "e14", "", S_LINE, parent="frame", edge=True, source="s_syn_err", target="wp_syn")
    add_cell(r, "e15", "", S_LINE, parent="frame", edge=True, source="wp_syn", target="wp_em")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="s_reverify", target="wp_em")
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="wp_em", target="wp_end", points=[(890, 722)])
    add_cell(r, "e18", "", S_LINE, parent="frame", edge=True, source="s_save", target="wp_end")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD004_Update_Profile.drawio"


def build_ad005():
    mx, r = new_diagram(
        "ad005-verify-landlord", "AD005 Verify Landlord",
        "AD005: Verify Landlord", "Verify Landlord",
        "Landlord / URHP Admin", 1120, 1030
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Identity Verification\non Landlord Dashboard", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_sub", "Upload MyKad Image, Capture\nLive Selfie & Submit Verification", S_ACT, parent="lane_actor", vertex=True, x=70, y=278, w=230, h=48)
    add_cell(r, "a_man", "Select 'Request Manual Review'", S_ACT, parent="lane_actor", vertex=True, x=70, y=754, w=230, h=44)

    add_cell(r, "d_cam", "Camera Access\nGranted?", S_DEC, parent="lane_sys", vertex=True, x=95, y=92, w=130, h=68)
    add_cell(r, "s_cam_err", "Prompt User to Enable\nBrowser Camera Access", S_ACT, parent="lane_sys", vertex=True, x=315, y=103, w=160, h=46)
    add_cell(r, "s_view", "Display Biometric Verification\nInterface & Webcam Viewfinder", S_ACT, parent="lane_sys", vertex=True, x=45, y=192, w=230, h=48)
    add_cell(r, "d_doc", "MyKad Format &\nSize <= 5 MB Valid?", S_DEC, parent="lane_sys", vertex=True, x=85, y=266, w=150, h=72)
    add_cell(r, "s_doc_err", "Display Invalid Document\nFormat or Size Alert", S_ACT, parent="lane_sys", vertex=True, x=315, y=279, w=160, h=46)
    add_cell(r, "d_face", "Clear Face Detected\nin MyKad & Selfie?", S_DEC, parent="lane_sys", vertex=True, x=95, y=366, w=130, h=68)
    add_cell(r, "s_face_err", "Display Face Detection\nFailed Alert", S_ACT, parent="lane_sys", vertex=True, x=315, y=377, w=160, h=46)
    add_cell(r, "d_match", "Similarity Score\nMeets Threshold?", S_DEC, parent="lane_sys", vertex=True, x=95, y=464, w=130, h=68)
    add_cell(r, "s_ok", "Verify Landlord, Remove Temp\nSelfie & Grant Verified Badge", S_ACT, parent="lane_sys", vertex=True, x=300, y=474, w=185, h=48)
    add_cell(r, "s_mis", "Display Facial Mismatch Alert:\nEnsure Lighting & Retake Selfie", S_ACT, parent="lane_sys", vertex=True, x=45, y=566, w=230, h=48)
    add_cell(r, "d_manual", "Request Manual\nAdmin Review?", S_DEC, parent="lane_sys", vertex=True, x=95, y=644, w=130, h=68)
    add_cell(r, "s_retake", "Prompt Landlord to\nRetake Selfie & Resubmit", S_ACT, parent="lane_sys", vertex=True, x=315, y=655, w=160, h=46)
    add_cell(r, "s_queue", "Queue Verification Request\nfor URHP Admin Inspection", S_ACT, parent="lane_sys", vertex=True, x=45, y=752, w=230, h=48)

    add_cell(r, "wp_cam", "", S_WP, parent="lane_sys", vertex=True, x=510, y=116, w=20, h=20)
    add_cell(r, "wp_doc", "", S_WP, parent="lane_sys", vertex=True, x=510, y=292, w=20, h=20)
    add_cell(r, "wp_face", "", S_WP, parent="lane_sys", vertex=True, x=510, y=390, w=20, h=20)
    add_cell(r, "wp_ok", "", S_WP, parent="lane_sys", vertex=True, x=510, y=488, w=20, h=20)
    add_cell(r, "wp_ret", "", S_WP, parent="lane_sys", vertex=True, x=510, y=668, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=846, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=890, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_cam")
    add_cell(r, "e3", "No", S_EDGE, parent="frame", edge=True, source="d_cam", target="s_cam_err")
    add_cell(r, "e4", "Yes", S_EDGE, parent="frame", edge=True, source="d_cam", target="s_view")
    add_cell(r, "e5", "", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_view", target="a_sub", points=[(185, 248)])
    add_cell(r, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_sub", target="d_doc")
    add_cell(r, "e7", "No", S_EDGE, parent="frame", edge=True, source="d_doc", target="s_doc_err")
    add_cell(r, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_doc", target="d_face")
    add_cell(r, "e9", "No", S_EDGE, parent="frame", edge=True, source="d_face", target="s_face_err")
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_face", target="d_match")
    add_cell(r, "e11", "Yes", S_EDGE, parent="frame", edge=True, source="d_match", target="s_ok")
    add_cell(r, "e12", "No", S_EDGE, parent="frame", edge=True, source="d_match", target="s_mis")
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="s_mis", target="d_manual")
    add_cell(r, "e14", "No", S_EDGE, parent="frame", edge=True, source="d_manual", target="s_retake")
    add_cell(r, "e15", "Yes", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_manual", target="a_man", points=[(185, 710)])
    add_cell(r, "e16", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_man", target="s_queue")

    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="s_cam_err", target="wp_cam")
    add_cell(r, "e18", "", S_LINE, parent="frame", edge=True, source="wp_cam", target="wp_doc")
    add_cell(r, "e19", "", S_LINE, parent="frame", edge=True, source="s_doc_err", target="wp_doc")
    add_cell(r, "e20", "", S_LINE, parent="frame", edge=True, source="wp_doc", target="wp_face")
    add_cell(r, "e21", "", S_LINE, parent="frame", edge=True, source="s_face_err", target="wp_face")
    add_cell(r, "e22", "", S_LINE, parent="frame", edge=True, source="wp_face", target="wp_ok")
    add_cell(r, "e23", "", S_LINE, parent="frame", edge=True, source="s_ok", target="wp_ok")
    add_cell(r, "e24", "", S_LINE, parent="frame", edge=True, source="wp_ok", target="wp_ret")
    add_cell(r, "e25", "", S_LINE, parent="frame", edge=True, source="s_retake", target="wp_ret")
    add_cell(r, "e26", "", S_LINE, parent="frame", edge=True, source="wp_ret", target="wp_end", points=[(890, 888)])
    add_cell(r, "e27", "", S_LINE, parent="frame", edge=True, source="s_queue", target="wp_end")
    add_cell(r, "e28", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD005_Verify_Landlord.drawio"


def build_ad006():
    mx, r = new_diagram(
        "ad006-create-listing", "AD006 Create Listing",
        "AD006: Create Listing", "Create Listing",
        "Landlord", 860, 770
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_add", "Click 'Add New Property'\non Landlord Dashboard", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_fill", "Enter Details, Amenities, Ownership\nProof, Photos & Optional Video, Submit", S_ACT, parent="lane_actor", vertex=True, x=70, y=194, w=230, h=48)

    add_cell(r, "s_form", "Display Multi-Part Property\nCreation Form", S_ACT, parent="lane_sys", vertex=True, x=45, y=102, w=230, h=48)
    add_cell(r, "d_doc", "Ownership Proof\nPDF/JPEG/PNG\n<= 5 MB?", S_DEC, parent="lane_sys", vertex=True, x=80, y=182, w=160, h=74)
    add_cell(r, "s_doc_err", "Halt Submission: Valid\nOwnership Doc Required", S_ACT, parent="lane_sys", vertex=True, x=315, y=196, w=160, h=46)
    add_cell(r, "d_photo", "At Least 1\nProperty Photo?", S_DEC, parent="lane_sys", vertex=True, x=95, y=286, w=130, h=68)
    add_cell(r, "s_ph_err", "Prompt: At Least One\nProperty Photo Required", S_ACT, parent="lane_sys", vertex=True, x=315, y=297, w=160, h=46)
    add_cell(r, "d_lim", "<= 10 Photos & Optional\nVideo <= 25 MB?", S_DEC, parent="lane_sys", vertex=True, x=85, y=386, w=150, h=70)
    add_cell(r, "s_lim_err", "Display File Count or\nVideo Size Limit Error", S_ACT, parent="lane_sys", vertex=True, x=315, y=398, w=160, h=46)
    add_cell(r, "s_save", "Store Media, Create Pending Verification\nListing & Open Room Inventory", S_ACT, parent="lane_sys", vertex=True, x=45, y=492, w=230, h=52)

    add_cell(r, "wp_doc", "", S_WP, parent="lane_sys", vertex=True, x=510, y=209, w=20, h=20)
    add_cell(r, "wp_ph", "", S_WP, parent="lane_sys", vertex=True, x=510, y=310, w=20, h=20)
    add_cell(r, "wp_lim", "", S_WP, parent="lane_sys", vertex=True, x=510, y=411, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=596, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=640, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_add")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_add", target="s_form")
    # Reroute e3 cleanly through the gap below a_add (y=182) and above a_fill (y=226)
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_form", target="a_fill", points=[(530, 204), (185, 204)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_fill", target="d_doc")
    add_cell(r, "e5", "No", S_EDGE, parent="frame", edge=True, source="d_doc", target="s_doc_err")
    add_cell(r, "e6", "Yes", S_EDGE, parent="frame", edge=True, source="d_doc", target="d_photo")
    add_cell(r, "e7", "No", S_EDGE, parent="frame", edge=True, source="d_photo", target="s_ph_err")
    add_cell(r, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_photo", target="d_lim")
    add_cell(r, "e9", "No", S_EDGE, parent="frame", edge=True, source="d_lim", target="s_lim_err")
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_lim", target="s_save")

    add_cell(r, "e11", "", S_LINE, parent="frame", edge=True, source="s_doc_err", target="wp_doc")
    add_cell(r, "e12", "", S_LINE, parent="frame", edge=True, source="wp_doc", target="wp_ph")
    add_cell(r, "e13", "", S_LINE, parent="frame", edge=True, source="s_ph_err", target="wp_ph")
    add_cell(r, "e14", "", S_LINE, parent="frame", edge=True, source="wp_ph", target="wp_lim")
    add_cell(r, "e15", "", S_LINE, parent="frame", edge=True, source="s_lim_err", target="wp_lim")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="wp_lim", target="wp_end", points=[(890, 638)])
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="s_save", target="wp_end")
    add_cell(r, "e18", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD006_Create_Listing.drawio"


def build_ad007():
    mx, r = new_diagram(
        "ad007-view-listings", "AD007 View Listings",
        "AD007: View Listings", "View Listings",
        "Student / Landlord / URHP Admin", 1040, 950
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Accommodation Directory\n& Apply Search Filters or Sorting", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_sel", "Select a Listing Card to View\nDetailed Specifications", S_ACT, parent="lane_actor", vertex=True, x=70, y=682, w=230, h=48)

    add_cell(r, "d_stu", "Is the User\na Student?", S_DEC, parent="lane_sys", vertex=True, x=95, y=92, w=130, h=68)
    add_cell(r, "s_stu", "Filter Active Verified Listings\nby Student Gender Scope", S_ACT, parent="lane_sys", vertex=True, x=300, y=102, w=185, h=48)
    add_cell(r, "d_ll", "Is the User\na Landlord?", S_DEC, parent="lane_sys", vertex=True, x=95, y=190, w=130, h=68)
    add_cell(r, "s_ll", "Retrieve Owned Portfolio\nGrouped by Status", S_ACT, parent="lane_sys", vertex=True, x=300, y=200, w=185, h=48)
    add_cell(r, "s_adm", "Retrieve Master Directory\nwith Moderation Controls", S_ACT, parent="lane_sys", vertex=True, x=45, y=292, w=230, h=48)
    add_cell(r, "s_vac", "Calculate Real-Time Room Vacancy\nAcross Active Tenancies", S_ACT, parent="lane_sys", vertex=True, x=45, y=382, w=230, h=48)
    add_cell(r, "d_match", "Matching Listings\nFound?", S_DEC, parent="lane_sys", vertex=True, x=95, y=462, w=130, h=68)
    add_cell(r, "s_empty", "Display Empty State:\nNo Matching Listings Found", S_ACT, parent="lane_sys", vertex=True, x=315, y=473, w=160, h=46)
    add_cell(r, "s_cards", "Display Paginated Property Cards\nwith Rent, Distance & Vacancies", S_ACT, parent="lane_sys", vertex=True, x=45, y=566, w=230, h=48)
    add_cell(r, "s_det", "Display Comprehensive\nProperty Details Page", S_ACT, parent="lane_sys", vertex=True, x=45, y=682, w=230, h=48)

    add_cell(r, "wp_vac", "", S_WP, parent="lane_sys", vertex=True, x=150, y=354, w=20, h=20)
    add_cell(r, "wp_emp", "", S_WP, parent="lane_sys", vertex=True, x=510, y=486, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=780, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=824, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_stu")
    add_cell(r, "e3", "Yes", S_EDGE, parent="frame", edge=True, source="d_stu", target="s_stu")
    add_cell(r, "e4", "No", S_EDGE, parent="frame", edge=True, source="d_stu", target="d_ll")
    add_cell(r, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_ll", target="s_ll")
    add_cell(r, "e6", "No", S_EDGE, parent="frame", edge=True, source="d_ll", target="s_adm")
    # Merge role branches into wp_vac -> s_vac
    add_cell(r, "e7", "", S_LINE, parent="frame", edge=True, source="s_adm", target="wp_vac")
    add_cell(r, "e8", "", S_LINE, parent="frame", edge=True, source="s_stu", target="wp_vac", points=[(870, 158), (870, 396)])
    add_cell(r, "e9", "", S_LINE, parent="frame", edge=True, source="s_ll", target="wp_vac", points=[(870, 256), (870, 396)])
    add_cell(r, "e10", "", S_EDGE, parent="frame", edge=True, source="wp_vac", target="s_vac")
    add_cell(r, "e11", "", S_EDGE, parent="frame", edge=True, source="s_vac", target="d_match")
    add_cell(r, "e12", "No", S_EDGE, parent="frame", edge=True, source="d_match", target="s_empty")
    add_cell(r, "e13", "Yes", S_EDGE, parent="frame", edge=True, source="d_match", target="s_cards")
    add_cell(r, "e14", "", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_cards", target="a_sel", points=[(185, 622)])
    add_cell(r, "e15", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_sel", target="s_det")

    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="s_empty", target="wp_emp")
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="wp_emp", target="wp_end", points=[(890, 822)])
    add_cell(r, "e18", "", S_LINE, parent="frame", edge=True, source="s_det", target="wp_end")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD007_View_Listings.drawio"


def build_ad008():
    mx, r = new_diagram(
        "ad008-update-listing", "AD008 Update Listing",
        "AD008: Update Listing", "Update Listing",
        "Landlord", 860, 770
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Landlord Properties\n& Select 'Edit Listing'", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_edit", "Modify Price, Description, Amenities\nor Photos & Click 'Save Changes'", S_ACT, parent="lane_actor", vertex=True, x=70, y=282, w=230, h=48)

    add_cell(r, "d_own", "Landlord Owns\nTarget Listing?", S_DEC, parent="lane_sys", vertex=True, x=95, y=92, w=130, h=68)
    add_cell(r, "s_unauth", "Deny Access with\nAuthorization Error", S_ACT, parent="lane_sys", vertex=True, x=315, y=103, w=160, h=46)
    add_cell(r, "s_form", "Display Pre-Filled\nProperty Edit Form", S_ACT, parent="lane_sys", vertex=True, x=45, y=194, w=230, h=46)
    add_cell(r, "d_valid", "Updated Inputs &\nMedia Valid?", S_DEC, parent="lane_sys", vertex=True, x=95, y=272, w=130, h=68)
    add_cell(r, "s_val_err", "Highlight Inline\nValidation Errors", S_ACT, parent="lane_sys", vertex=True, x=315, y=283, w=160, h=46)
    add_cell(r, "d_price", "Price-Only\nUpdate?", S_DEC, parent="lane_sys", vertex=True, x=95, y=370, w=130, h=68)
    add_cell(r, "s_keep", "Save Price Update &\nPreserve Active Verification", S_ACT, parent="lane_sys", vertex=True, x=300, y=380, w=185, h=48)
    add_cell(r, "s_save", "Save Updated Listing Data &\nDisplay Confirmation Message", S_ACT, parent="lane_sys", vertex=True, x=45, y=474, w=230, h=48)

    add_cell(r, "wp_un", "", S_WP, parent="lane_sys", vertex=True, x=510, y=116, w=20, h=20)
    add_cell(r, "wp_val", "", S_WP, parent="lane_sys", vertex=True, x=510, y=296, w=20, h=20)
    add_cell(r, "wp_keep", "", S_WP, parent="lane_sys", vertex=True, x=510, y=394, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=576, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=620, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_own")
    add_cell(r, "e3", "No", S_EDGE, parent="frame", edge=True, source="d_own", target="s_unauth")
    add_cell(r, "e4", "Yes", S_EDGE, parent="frame", edge=True, source="d_own", target="s_form")
    add_cell(r, "e5", "", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_form", target="a_edit", points=[(185, 249)])
    add_cell(r, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_edit", target="d_valid")
    add_cell(r, "e7", "No", S_EDGE, parent="frame", edge=True, source="d_valid", target="s_val_err")
    add_cell(r, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_valid", target="d_price")
    add_cell(r, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_price", target="s_keep")
    add_cell(r, "e10", "No", S_EDGE, parent="frame", edge=True, source="d_price", target="s_save")

    add_cell(r, "e11", "", S_LINE, parent="frame", edge=True, source="s_unauth", target="wp_un")
    add_cell(r, "e12", "", S_LINE, parent="frame", edge=True, source="wp_un", target="wp_val")
    add_cell(r, "e13", "", S_LINE, parent="frame", edge=True, source="s_val_err", target="wp_val")
    add_cell(r, "e14", "", S_LINE, parent="frame", edge=True, source="wp_val", target="wp_keep")
    add_cell(r, "e15", "", S_LINE, parent="frame", edge=True, source="s_keep", target="wp_keep")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="wp_keep", target="wp_end", points=[(890, 618)])
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="s_save", target="wp_end")
    add_cell(r, "e18", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD008_Update_Listing.drawio"


def build_ad009():
    mx, r = new_diagram(
        "ad009-archive-listing", "AD009 Archive Listing",
        "AD009: Archive Listing", "Archive Listing",
        "Landlord / URHP Admin", 1040, 950
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Properties Dashboard &\nSelect Archive or Restore Listing", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_conf", "Confirm Archival Action", S_ACT, parent="lane_actor", vertex=True, x=70, y=380, w=230, h=44)

    add_cell(r, "d_rest", "Restore Archived\nListing?", S_DEC, parent="lane_sys", vertex=True, x=95, y=92, w=130, h=68)
    add_cell(r, "d_id_ok", "Identity & Approval\nStatus Valid?", S_DEC, parent="lane_sys", vertex=True, x=260, y=92, w=125, h=68)
    add_cell(r, "s_rest_err", "Deny Restoration:\nInvalid Identity or\nApproval Status", S_ACT, parent="lane_sys", vertex=True, x=408, y=99, w=130, h=54)
    add_cell(r, "s_rest_ok", "Clear Archival Timestamp, Restore\nVisibility & Confirm Restoration", S_ACT, parent="lane_sys", vertex=True, x=235, y=192, w=185, h=48)
    add_cell(r, "s_prompt", "Ask the User to Confirm Archiving\nand Explain History Retention", S_ACT, parent="lane_sys", vertex=True, x=45, y=286, w=230, h=48)
    add_cell(r, "d_ten", "No Active\nTenancy Contracts?", S_DEC, parent="lane_sys", vertex=True, x=95, y=368, w=130, h=68)
    add_cell(r, "s_ten_err", "Block Archival: Active\nTenancy Contracts Exist", S_ACT, parent="lane_sys", vertex=True, x=315, y=379, w=160, h=46)
    add_cell(r, "s_arch", "Set Archival Timestamp & Hide\nListing from Public Directory", S_ACT, parent="lane_sys", vertex=True, x=45, y=472, w=230, h=48)
    add_cell(r, "d_adm", "URHP Admin\nModeration?", S_DEC, parent="lane_sys", vertex=True, x=95, y=552, w=130, h=68)
    add_cell(r, "s_adm_not", "Dispatch Explanatory\nNotification to Landlord", S_ACT, parent="lane_sys", vertex=True, x=305, y=563, w=175, h=46)
    add_cell(r, "s_conf_ok", "Display Archival\nConfirmation Message", S_ACT, parent="lane_sys", vertex=True, x=45, y=658, w=230, h=46)

    add_cell(r, "wp_rest_err", "", S_WP, parent="lane_sys", vertex=True, x=544, y=116, w=20, h=20)
    add_cell(r, "wp_rest_ok", "", S_WP, parent="lane_sys", vertex=True, x=544, y=206, w=20, h=20)
    add_cell(r, "wp_ten", "", S_WP, parent="lane_sys", vertex=True, x=544, y=392, w=20, h=20)
    add_cell(r, "wp_adm", "", S_WP, parent="lane_sys", vertex=True, x=544, y=576, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=756, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=800, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_rest")
    add_cell(r, "e3", "Yes", S_EDGE, parent="frame", edge=True, source="d_rest", target="d_id_ok")
    add_cell(r, "e4", "Yes", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_id_ok", target="s_rest_ok")
    add_cell(r, "e5", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_id_ok", target="s_rest_err")
    add_cell(r, "e6", "No", S_EDGE, parent="frame", edge=True, source="d_rest", target="s_prompt")
    add_cell(r, "e7", "", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_prompt", target="a_conf", points=[(185, 342)])
    add_cell(r, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_conf", target="d_ten")
    add_cell(r, "e9", "No", S_EDGE, parent="frame", edge=True, source="d_ten", target="s_ten_err")
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_ten", target="s_arch")
    add_cell(r, "e11", "", S_EDGE, parent="frame", edge=True, source="s_arch", target="d_adm")
    add_cell(r, "e12", "Yes", S_EDGE, parent="frame", edge=True, source="d_adm", target="s_adm_not")
    add_cell(r, "e13", "No", S_EDGE, parent="frame", edge=True, source="d_adm", target="s_conf_ok")

    add_cell(r, "e13b", "", S_LINE, parent="frame", edge=True, source="s_rest_err", target="wp_rest_err")
    add_cell(r, "e14", "", S_LINE, parent="frame", edge=True, source="wp_rest_err", target="wp_rest_ok")
    add_cell(r, "e15", "", S_LINE, parent="frame", edge=True, source="s_rest_ok", target="wp_rest_ok")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="wp_rest_ok", target="wp_ten")
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="s_ten_err", target="wp_ten")
    add_cell(r, "e18", "", S_LINE, parent="frame", edge=True, source="wp_ten", target="wp_adm")
    add_cell(r, "e19", "", S_LINE, parent="frame", edge=True, source="s_adm_not", target="wp_adm")
    add_cell(r, "e20", "", S_LINE, parent="frame", edge=True, source="wp_adm", target="wp_end", points=[(924, 798)])
    add_cell(r, "e21", "", S_LINE, parent="frame", edge=True, source="s_conf_ok", target="wp_end")
    add_cell(r, "e22", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD009_Archive_Listing.drawio"


def build_ad010():
    mx, r = new_diagram(
        "ad010-resubmit-listing", "AD010 Resubmit Listing",
        "AD010: Resubmit Listing", "Resubmit Listing",
        "Landlord", 857, 769
    )
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=46, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Rejected Listings &\nSelect 'Rectify and Resubmit'", S_ACT, parent="lane_actor", vertex=True, x=70, y=102, w=230, h=48)
    add_cell(r, "a_up", "Upload Corrected Proof\nof Ownership", S_ACT, parent="lane_actor", vertex=True, x=70, y=194, w=230, h=48)
    add_cell(r, "a_notes", "Describe the Changes and\nSubmit for Review", S_ACT, parent="lane_actor", vertex=True, x=70, y=360, w=230, h=48)

    add_cell(r, "s_form", "Display Listing Edit Form\nHighlighting Rejection Feedback", S_ACT, parent="lane_sys", vertex=True, x=45, y=102, w=230, h=48)
    add_cell(r, "d_doc", "Document Present,\nValid Format & <= 5 MB?", S_DEC, parent="lane_sys", vertex=True, x=95, y=184, w=130, h=68)
    add_cell(r, "s_doc_err", "Display Document\nUpload Error", S_ACT, parent="lane_sys", vertex=True, x=275, y=195, w=160, h=46)
    add_cell(r, "s_replace", "Replace Previous\nVerification Document", S_ACT, parent="lane_sys", vertex=True, x=45, y=288, w=230, h=48)
    add_cell(r, "s_status", "Set Listing Status to\nPending Verification", S_ACT, parent="lane_sys", vertex=True, x=45, y=361, w=230, h=46)
    add_cell(r, "s_record", "Record Resubmission\nTimestamp & Notes", S_ACT, parent="lane_sys", vertex=True, x=45, y=429, w=230, h=46)
    add_cell(r, "s_notify", "Notify URHP Admin", S_ACT, parent="lane_sys", vertex=True, x=45, y=497, w=230, h=44)
    add_cell(r, "s_confirm", "Display Resubmission\nConfirmation", S_ACT, parent="lane_sys", vertex=True, x=45, y=563, w=230, h=46)

    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=633, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=675, w=32, h=32)

    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_form")
    # Reroute e3 cleanly through the gap below a_nav (y=182) and above a_up (y=226)
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_form", target="a_up", points=[(530, 204), (185, 204)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_up", target="d_doc")
    add_cell(r, "e5", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_doc", target="s_doc_err")
    add_cell(r, "e6", "Yes", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_doc", target="s_replace")

    add_cell(r, "e7", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_replace", target="a_notes", points=[(530, 380), (185, 380)])
    add_cell(r, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_notes", target="s_status")
    add_cell(r, "e9", "", S_EDGE, parent="frame", edge=True, source="s_status", target="s_record")
    add_cell(r, "e10", "", S_EDGE, parent="frame", edge=True, source="s_record", target="s_notify")
    add_cell(r, "e11", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r, "e12", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e13", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_doc_err", target="wp_end", points=[(725, 675)])
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")
    return mx, "AD010_Resubmit_Listing.drawio"


def main(out_dir="docs/diagrams/AD"):
    builders = [
        build_ad002, build_ad004, build_ad005,
        build_ad006, build_ad007, build_ad008, build_ad009, build_ad010,
    ]
    for fn in builders:
        mx, fname = fn()
        validate_diagram(mx, fname)
        out = write_drawio(mx, fname, out_dir=out_dir)
        print(f"OK: {out}")


if __name__ == "__main__":
    main()
