"""Generate AD011 and AD012 (5 pages) Business Activity Diagrams (.drawio).
Reuses core helpers and styles from scripts/generate_ad_batch1.py.
"""

import os
import sys
import xml.etree.ElementTree as ET

# Allow importing from scripts/ or repo root
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from scripts.generate_ad_batch1 import (
    S_ACT,
    S_DEC,
    S_EDGE,
    S_END,
    S_FRAME,
    S_LANE,
    S_LINE,
    S_START,
    S_TITLE,
    S_WP,
    add_cell,
    new_diagram,
)


def new_page_into(mxfile, diag_id, diag_name, title_text, frame_title, actor_label, page_h, frame_h):
    """Append a new <diagram> page into an existing <mxfile> using the standard AD layout."""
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
    return root


def write_drawio(mxfile, filename, out_dir="docs/diagrams/AD"):
    os.makedirs(out_dir, exist_ok=True)
    out_path = os.path.join(out_dir, filename)
    ET.indent(mxfile, space="  ")
    ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)
    return out_path


def validate_all_pages(mxfile, filename):
    """Validate every <diagram> page in mxfile: unique IDs, no box overlaps, valid endpoints, Yes/No on diamonds, and waypoint clearance."""
    lane_offsets = {"lane_actor": (0, 32), "lane_sys": (370, 32)}
    diagrams = mxfile.findall("diagram")
    if not diagrams:
        raise ValueError(f"{filename} has no <diagram> pages")

    for diag in diagrams:
        dname = diag.attrib.get("name", diag.attrib.get("id", "unknown"))
        root = diag.find(".//root")
        if root is None:
            raise ValueError(f"{filename} [{dname}] missing <root>")

        boxes = {"lane_actor": [], "lane_sys": []}
        abs_boxes = {}
        diamonds = set()
        cells = {}
        seen_ids = set()

        for c in root.findall("mxCell"):
            cid = c.attrib["id"]
            if cid in seen_ids:
                raise ValueError(f"{filename} [{dname}] duplicate cell id: {cid}")
            seen_ids.add(cid)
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
                        raise ValueError(f"{filename} [{dname}] overlap in {lane}: {id1} and {id2}")

        for c in root.findall("mxCell"):
            if c.attrib.get("edge") == "1":
                src = c.attrib.get("source")
                tgt = c.attrib.get("target")
                if src not in cells or tgt not in cells:
                    raise ValueError(f"{filename} [{dname}] broken edge {c.attrib['id']}: {src} -> {tgt}")
                if src in diamonds:
                    val = c.attrib.get("value", "")
                    if val not in ("Yes", "No"):
                        raise ValueError(f"{filename} [{dname}] diamond edge {c.attrib['id']} from {src} has value '{val}' (must be Yes/No)")
                pts = c.findall(".//mxPoint")
                for p in pts:
                    px, py = int(p.attrib["x"]), int(p.attrib["y"])
                    for bid, (bx, by, bw, bh) in abs_boxes.items():
                        if bid in (src, tgt):
                            continue
                        if bx < px < bx + bw and by < py < by + bh:
                            raise ValueError(f"{filename} [{dname}] edge {c.attrib['id']} waypoint ({px},{py}) inside box {bid}")


def build_ad011():
    """UC011 Verify Listing (URHP Admin)."""
    mx, r = new_diagram(
        "ad011-verify-listing", "AD011 Verify Listing",
        "AD011: Verify Listing", "Verify Listing",
        "URHP Admin", 1132, 1044
    )
    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=42, w=32, h=32)
    add_cell(r, "a_nav", "Navigate to Property\nVerification Queue", S_ACT, parent="lane_actor", vertex=True, x=70, y=96, w=230, h=46)
    add_cell(r, "a_select", "Select Pending Listing\nfor Review", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=46)
    add_cell(r, "a_audit", "Audit Utility Bill Name, Address\n& Account vs Landlord Records", S_ACT, parent="lane_actor", vertex=True, x=70, y=236, w=230, h=48)
    add_cell(r, "d_approve", "Approve\nListing?", S_DEC, parent="lane_actor", vertex=True, x=120, y=312, w=130, h=68)
    add_cell(r, "a_confirm_app", "Select 'Approve Listing' &\nConfirm Approval", S_ACT, parent="lane_actor", vertex=True, x=70, y=410, w=230, h=46)
    add_cell(r, "a_reason", "Select 'Reject Listing' &\nEnter Specific Rejection Reason", S_ACT, parent="lane_actor", vertex=True, x=70, y=696, w=230, h=48)

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(r, "s_queue", "Retrieve & Display Pending Listings\nOrdered by Submission Timestamp", S_ACT, parent="lane_sys", vertex=True, x=45, y=96, w=240, h=46)
    add_cell(r, "s_details", "Display Property Details, Media\n& Proof-of-Ownership Document", S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=240, h=46)
    add_cell(r, "s_controls", "Display Verification Decision\nControls (Approve / Reject)", S_ACT, parent="lane_sys", vertex=True, x=45, y=237, w=240, h=46)

    # Approve branch (Yes -> a_confirm_app -> s_verify..)
    add_cell(r, "s_verify", "Update Property Status\nto Verified", S_ACT, parent="lane_sys", vertex=True, x=45, y=410, w=240, h=46)
    add_cell(r, "s_publish", "Publish Listing to Active\nPublic Student Directory", S_ACT, parent="lane_sys", vertex=True, x=45, y=478, w=240, h=46)
    add_cell(r, "s_notify_app", "Dispatch Approval Notification\nto Landlord", S_ACT, parent="lane_sys", vertex=True, x=45, y=546, w=240, h=46)
    add_cell(r, "s_confirm_app", "Display Approval Confirmation", S_ACT, parent="lane_sys", vertex=True, x=45, y=614, w=240, h=42)

    # Reject branch (No -> a_reason -> d_reason; 30px clear below s_confirm_app)
    add_cell(r, "d_reason", "Rejection Reason\nNon-Empty?", S_DEC, parent="lane_sys", vertex=True, x=95, y=686, w=140, h=68)
    add_cell(r, "s_err_reason", "Halt Rejection & Display\n'Rejection reason is required.'", S_ACT, parent="lane_sys", vertex=True, x=300, y=697, w=220, h=46)
    add_cell(r, "s_reject", "Update Status to Rejected &\nStore Rectification Feedback", S_ACT, parent="lane_sys", vertex=True, x=45, y=778, w=240, h=46)
    add_cell(r, "s_notify_rej", "Notify Landlord with\nActionable Rectification Guidance", S_ACT, parent="lane_sys", vertex=True, x=45, y=846, w=240, h=46)

    add_cell(r, "wp_app", "", S_WP, parent="lane_sys", vertex=True, x=530, y=625, w=20, h=20)
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=155, y=914, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=149, y=948, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_queue")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_queue", target="a_select", points=[(535, 186), (185, 186)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_details")
    add_cell(r, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_details", target="a_audit", points=[(535, 256), (185, 256)])
    add_cell(r, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_audit", target="s_controls")
    add_cell(r, "e7", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_controls", target="d_approve", points=[(535, 329), (185, 329)])

    add_cell(r, "e8", "Yes", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_approve", target="a_confirm_app")
    add_cell(r, "e8b", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_confirm_app", target="s_verify")
    add_cell(r, "e9", "", S_EDGE, parent="frame", edge=True, source="s_verify", target="s_publish")
    add_cell(r, "e10", "", S_EDGE, parent="frame", edge=True, source="s_publish", target="s_notify_app")
    add_cell(r, "e11", "", S_EDGE, parent="frame", edge=True, source="s_notify_app", target="s_confirm_app")
    add_cell(r, "e12", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_confirm_app", target="wp_app")
    add_cell(r, "e13", "", S_LINE, parent="frame", edge=True, source="wp_app", target="wp_end", points=[(910, 956)])

    add_cell(r, "e14", "No", S_EDGE + "exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_approve", target="a_reason", points=[(35, 378), (35, 752)])
    add_cell(r, "e15", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reason", target="d_reason")
    add_cell(r, "e16", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_reason", target="s_err_reason")
    add_cell(r, "e17", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_err_reason", target="wp_end", points=[(780, 956)])
    add_cell(r, "e18", "Yes", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_reason", target="s_reject")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="s_reject", target="s_notify_rej")
    add_cell(r, "e20", "", S_LINE, parent="frame", edge=True, source="s_notify_rej", target="wp_end")
    add_cell(r, "e21", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD011_Verify_Listing.drawio"


def build_ad012():
    """UC012 Maintain Room Inventory (4-page Draw.io file: UC012.1..UC012.4)."""
    # Page 1: UC012.1 Create Room
    mx, r1 = new_diagram(
        "uc012-1-create-room", "AD012.1: Create Room",
        "AD012.1: Create Room", "Create Room (UC012.1)",
        "Landlord", 848, 760
    )
    add_cell(r1, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=42, w=32, h=32)
    add_cell(r1, "a_tab", "Select Room Inventory Tab\nof an Owned Property", S_ACT, parent="lane_actor", vertex=True, x=70, y=96, w=230, h=46)
    add_cell(r1, "d_auto", "Auto-Generate\nRooms (0 Rooms)?", S_DEC, parent="lane_actor", vertex=True, x=115, y=166, w=140, h=68)
    add_cell(r1, "a_add", "Select 'Add Custom Room'", S_ACT, parent="lane_actor", vertex=True, x=70, y=262, w=230, h=44)
    add_cell(r1, "a_input", "Enter Non-Empty Room Name (<=100)\n& Integer Capacity (1-6) & Save", S_ACT, parent="lane_actor", vertex=True, x=70, y=334, w=230, h=46)

    add_cell(r1, "s_view", "Display Room Inventory\nManagement View", S_ACT, parent="lane_sys", vertex=True, x=45, y=96, w=230, h=46)
    add_cell(r1, "s_autogen", "Create Rooms up to the\nProperty's Room Count, Each\nWith Capacity for Two", S_ACT, parent="lane_sys", vertex=True, x=295, y=172, w=230, h=56)
    add_cell(r1, "s_modal", "Display Room Creation\nForm Modal", S_ACT, parent="lane_sys", vertex=True, x=45, y=261, w=230, h=46)
    add_cell(r1, "d_valid", "Valid Room Name\nand Capacity?", S_DEC, parent="lane_sys", vertex=True, x=75, y=319, w=170, h=76)
    add_cell(r1, "s_save", "Save Room in Inventory\nwith Shared Room Mode", S_ACT, parent="lane_sys", vertex=True, x=295, y=334, w=230, h=46)
    add_cell(r1, "s_err", "Display 'Capacity must be an\ninteger between 1 and 6.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=422, w=230, h=46)
    add_cell(r1, "wp_recalc", "", S_WP, parent="lane_sys", vertex=True, x=400, y=435, w=20, h=20)
    add_cell(r1, "s_recalc", "Recalculate Total Property\nCapacity & Vacancy", S_ACT, parent="lane_sys", vertex=True, x=295, y=492, w=230, h=46)
    add_cell(r1, "s_confirm", "Display 'New room added\nsuccessfully.'", S_ACT, parent="lane_sys", vertex=True, x=295, y=560, w=230, h=46)

    add_cell(r1, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=400, y=628, w=20, h=20)
    add_cell(r1, "n_end", "", S_END, parent="lane_sys", vertex=True, x=394, y=664, w=32, h=32)

    add_cell(r1, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_tab")
    add_cell(r1, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_tab", target="s_view")
    add_cell(r1, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_view", target="d_auto", points=[(530, 186), (185, 186)])
    add_cell(r1, "e4", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_auto", target="s_autogen")
    add_cell(r1, "e5", "No", S_EDGE, parent="frame", edge=True, source="d_auto", target="a_add")
    add_cell(r1, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_add", target="s_modal")
    add_cell(r1, "e7", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_input", points=[(530, 345), (185, 345)])
    add_cell(r1, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_input", target="d_valid")
    add_cell(r1, "e9", "No", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_valid", target="s_err")
    add_cell(r1, "e10", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_valid", target="s_save")
    add_cell(r1, "e11", "", S_LINE, parent="frame", edge=True, source="s_save", target="wp_recalc")
    add_cell(r1, "e12", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_autogen", target="wp_recalc", points=[(925, 232), (925, 477)])
    add_cell(r1, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_recalc", target="s_recalc")
    add_cell(r1, "e14", "", S_EDGE, parent="frame", edge=True, source="s_recalc", target="s_confirm")
    add_cell(r1, "e15", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r1, "e16", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_err", target="wp_end", points=[(530, 670)])
    add_cell(r1, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 3: UC012.2 View Rooms
    r2 = new_page_into(
        mx, "uc012-2-view-rooms", "AD012.2: View Rooms",
        "AD012.2: View Rooms", "View Rooms (UC012.2)",
        "Landlord", 654, 566
    )
    add_cell(r2, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=42, w=32, h=32)
    add_cell(r2, "a_nav", "Navigate to Room Inventory\nTab of an Owned Property", S_ACT, parent="lane_actor", vertex=True, x=70, y=96, w=230, h=46)
    add_cell(r2, "a_inspect", "Inspect Room Cards &\nTenant Allocations", S_ACT, parent="lane_actor", vertex=True, x=70, y=344, w=230, h=46)

    add_cell(r2, "s_fetch", "Retrieve Room Inventory &\nActive Tenant Allocations", S_ACT, parent="lane_sys", vertex=True, x=45, y=96, w=230, h=46)
    add_cell(r2, "d_rooms", "Rooms Configured\nfor Property?", S_DEC, parent="lane_sys", vertex=True, x=95, y=166, w=130, h=68)
    add_cell(r2, "s_empty", "Display 'No rooms configured yet.\nClick Add Room or Auto-Generate\nRooms to set up inventory.'", S_ACT, parent="lane_sys", vertex=True, x=290, y=171, w=240, h=58)
    add_cell(r2, "s_list", "Display Rooms (Name, Capacity,\nOccupants, Available Vacancy)", S_ACT, parent="lane_sys", vertex=True, x=45, y=262, w=230, h=46)
    add_cell(r2, "s_occupants", "Display Occupant Details (Name,\nMatric No., Tenancy Period)", S_ACT, parent="lane_sys", vertex=True, x=45, y=344, w=230, h=46)

    add_cell(r2, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=426, w=20, h=20)
    add_cell(r2, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=468, w=32, h=32)

    add_cell(r2, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r2, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_fetch")
    add_cell(r2, "e3", "", S_EDGE, parent="frame", edge=True, source="s_fetch", target="d_rooms")
    add_cell(r2, "e4", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_rooms", target="s_empty")
    add_cell(r2, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_rooms", target="s_list")
    add_cell(r2, "e6", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_list", target="a_inspect", points=[(530, 356), (185, 356)])
    add_cell(r2, "e7", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_inspect", target="s_occupants")
    add_cell(r2, "e8", "", S_LINE, parent="frame", edge=True, source="s_occupants", target="wp_end")
    add_cell(r2, "e9", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_empty", target="wp_end", points=[(780, 468)])
    add_cell(r2, "e10", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 4: UC012.3 Assign Tenant
    r3 = new_page_into(
        mx, "uc012-3-assign-tenant", "AD012.3: Assign Tenant",
        "AD012.3: Assign Tenant", "Assign Tenant (UC012.3)",
        "Landlord", 988, 900
    )
    add_cell(r3, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=42, w=32, h=32)
    add_cell(r3, "a_tab", "Select Room Inventory Tab", S_ACT, parent="lane_actor", vertex=True, x=70, y=96, w=230, h=44)
    add_cell(r3, "a_assign", "Click 'Assign Tenant' on Target\nRoom with Available Vacancy", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=46)
    add_cell(r3, "a_confirm", "Select Registered Student, Optional\n'Private Room' & Confirm", S_ACT, parent="lane_actor", vertex=True, x=70, y=238, w=230, h=46)

    add_cell(r3, "s_rooms", "Display Configured Rooms &\nVacancy Counters", S_ACT, parent="lane_sys", vertex=True, x=45, y=96, w=230, h=44)
    add_cell(r3, "s_modal", "Display Tenant Assignment Modal\nwith Student Dropdown", S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=46)
    add_cell(r3, "d_dup", "Student Active\nin Property?", S_DEC, parent="lane_sys", vertex=True, x=85, y=227, w=150, h=68)
    add_cell(r3, "s_err_dup", "Display 'This student is already\nassigned to a room in this house.'", S_ACT, parent="lane_sys", vertex=True, x=305, y=238, w=220, h=46)

    add_cell(r3, "d_priv", "Private Room\nSelected?", S_DEC, parent="lane_sys", vertex=True, x=220, y=322, w=130, h=68)

    # Shared branch (No -> left) and Private branch (Yes -> right), side by side
    add_cell(r3, "d_cap", "Does the Room\nHave Space for\nAnother Tenant?", S_DEC, parent="lane_sys", vertex=True, x=80, y=413, w=150, h=74)
    add_cell(r3, "d_empty", "Is the Room\nEmpty?", S_DEC, parent="lane_sys", vertex=True, x=345, y=416, w=140, h=68)

    add_cell(r3, "s_save_shared", "Create Tenancy (1 Share) &\nDecrement Vacancy by 1", S_ACT, parent="lane_sys", vertex=True, x=45, y=512, w=220, h=46)
    add_cell(r3, "s_save_priv", "Create Tenancy (Full Capacity),\nSet Private & Decrement Vacancy\nby Full Room Capacity", S_ACT, parent="lane_sys", vertex=True, x=305, y=508, w=220, h=54)

    add_cell(r3, "wp_ok", "", S_WP, parent="lane_sys", vertex=True, x=275, y=584, w=20, h=20)
    add_cell(r3, "s_confirm", "Display 'Student successfully\nassigned to [Room Name].'", S_ACT, parent="lane_sys", vertex=True, x=170, y=624, w=230, h=46)

    add_cell(r3, "s_err_cap", "Display 'This room has already\nreached its maximum capacity.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=696, w=220, h=46)
    add_cell(r3, "s_err_priv", "Display 'Cannot set as private room\nbecause another student is\ncurrently occupying it.'", S_ACT, parent="lane_sys", vertex=True, x=305, y=691, w=220, h=56)

    add_cell(r3, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=275, y=768, w=20, h=20)
    add_cell(r3, "n_end", "", S_END, parent="lane_sys", vertex=True, x=269, y=804, w=32, h=32)

    add_cell(r3, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_tab")
    add_cell(r3, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_tab", target="s_rooms")
    add_cell(r3, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_rooms", target="a_assign", points=[(530, 184), (185, 184)])
    add_cell(r3, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_assign", target="s_modal")
    add_cell(r3, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_confirm", points=[(530, 256), (185, 256)])
    add_cell(r3, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_confirm", target="d_dup")

    add_cell(r3, "e7", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_dup", target="s_err_dup")
    add_cell(r3, "e8", "No", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_dup", target="d_priv", points=[(530, 340), (655, 340)])

    add_cell(r3, "e9", "No", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_priv", target="d_cap", points=[(525, 388)])
    add_cell(r3, "e10", "No", S_EDGE + "exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_cap", target="s_err_cap", points=[(390, 482), (390, 751)])
    add_cell(r3, "e11", "Yes", S_EDGE, parent="frame", edge=True, source="d_cap", target="s_save_shared")
    add_cell(r3, "e12", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_save_shared", target="wp_ok", points=[(525, 626)])

    add_cell(r3, "e13", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_priv", target="d_empty", points=[(785, 388)])
    add_cell(r3, "e14", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=1;entryY=0.5;", parent="frame", edge=True, source="d_empty", target="s_err_priv", points=[(910, 482), (910, 751)])
    add_cell(r3, "e15", "Yes", S_EDGE, parent="frame", edge=True, source="d_empty", target="s_save_priv")
    add_cell(r3, "e16", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_save_priv", target="wp_ok", points=[(785, 626)])

    add_cell(r3, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_ok", target="s_confirm")
    add_cell(r3, "e18", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")

    add_cell(r3, "e19", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_dup", target="wp_end", points=[(928, 293), (928, 810)])
    add_cell(r3, "e20", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_err_cap", target="wp_end", points=[(525, 810)])
    add_cell(r3, "e21", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_err_priv", target="wp_end", points=[(785, 810)])
    add_cell(r3, "e22", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 5: UC012.4 Remove Tenant
    r4 = new_page_into(
        mx, "uc012-4-remove-tenant", "AD012.4: Remove Tenant",
        "AD012.4: Remove Tenant", "Remove Tenant (UC012.4)",
        "Landlord", 960, 872
    )
    add_cell(r4, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=42, w=32, h=32)
    add_cell(r4, "a_nav", "Navigate to Room Inventory Tab", S_ACT, parent="lane_actor", vertex=True, x=70, y=96, w=230, h=44)
    add_cell(r4, "a_sel", "Select 'Conclude Tenancy' for\nan Active Occupant", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=46)
    add_cell(r4, "a_confirm", "Confirm Tenancy Conclusion\nin Dialog", S_ACT, parent="lane_actor", vertex=True, x=70, y=238, w=230, h=46)

    add_cell(r4, "s_list", "Display Room Inventory &\nActive Occupant List", S_ACT, parent="lane_sys", vertex=True, x=45, y=96, w=230, h=44)
    add_cell(r4, "s_modal", "Display Confirmation Modal\n(Financial History Preserved)", S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=46)
    add_cell(r4, "d_active", "Tenancy Record\nStill Active?", S_DEC, parent="lane_sys", vertex=True, x=95, y=227, w=130, h=68)
    add_cell(r4, "s_warn", "Display 'Tenancy record is\nno longer active.'", S_ACT, parent="lane_sys", vertex=True, x=295, y=238, w=220, h=46)
    add_cell(r4, "s_conclude", "Update Status to 'Concluded' &\nRecord Conclusion Timestamp", S_ACT, parent="lane_sys", vertex=True, x=45, y=322, w=230, h=46)
    add_cell(r4, "s_retain", "Retain Monthly Rent Records &\nPayment Receipts for Audit", S_ACT, parent="lane_sys", vertex=True, x=45, y=390, w=230, h=46)
    add_cell(r4, "s_release", "Release Consumed Shares &\nIncrement Available Vacancy", S_ACT, parent="lane_sys", vertex=True, x=45, y=458, w=230, h=46)
    add_cell(r4, "d_zero", "Zero Active\nOccupants?", S_DEC, parent="lane_sys", vertex=True, x=85, y=526, w=150, h=68)
    add_cell(r4, "s_reset", "Reset Room to Shared\nRoom Mode", S_ACT, parent="lane_sys", vertex=True, x=295, y=537, w=220, h=46)
    add_cell(r4, "wp_ok", "", S_WP, parent="lane_sys", vertex=True, x=150, y=616, w=20, h=20)
    add_cell(r4, "s_confirm", "Display 'Student tenancy concluded\nsuccessfully. Rent ledger records\nand receipts preserved.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=650, w=230, h=58)

    add_cell(r4, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=724, w=20, h=20)
    add_cell(r4, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=760, w=32, h=32)

    add_cell(r4, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r4, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_list")
    add_cell(r4, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_list", target="a_sel", points=[(530, 184), (185, 184)])
    add_cell(r4, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_sel", target="s_modal")
    add_cell(r4, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_confirm", points=[(530, 256), (185, 256)])
    add_cell(r4, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_confirm", target="d_active")

    add_cell(r4, "e7", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_active", target="s_warn")
    add_cell(r4, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_active", target="s_conclude")
    add_cell(r4, "e9", "", S_EDGE, parent="frame", edge=True, source="s_conclude", target="s_retain")
    add_cell(r4, "e10", "", S_EDGE, parent="frame", edge=True, source="s_retain", target="s_release")
    add_cell(r4, "e11", "", S_EDGE, parent="frame", edge=True, source="s_release", target="d_zero")
    add_cell(r4, "e12", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_zero", target="s_reset")
    add_cell(r4, "e13", "No", S_EDGE, parent="frame", edge=True, source="d_zero", target="wp_ok")
    add_cell(r4, "e14", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_reset", target="wp_ok", points=[(775, 658)])
    add_cell(r4, "e15", "", S_EDGE, parent="frame", edge=True, source="wp_ok", target="s_confirm")
    add_cell(r4, "e16", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r4, "e17", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_warn", target="wp_end", points=[(915, 293), (915, 766)])
    add_cell(r4, "e18", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD012_Maintain_Room_Inventory.drawio"


def main(out_dir="docs/diagrams/AD"):
    builders = [build_ad011, build_ad012]
    for fn in builders:
        mx, fname = fn()
        validate_all_pages(mx, fname)
        out = write_drawio(mx, fname, out_dir=out_dir)
        print(f"OK: {out}")


if __name__ == "__main__":
    main()
