"""Generate AD027 Business Activity Diagram (.drawio, 1 page) for BAD-BATCH-12.
Reuses core helpers and styles from scripts/generate_ad_batch1.py and
validators/writer from scripts/generate_ad_batch2.py.
"""

import os
import sys

# Allow importing from scripts/ or repo root
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from scripts.generate_ad_batch1 import (
    S_ACT,
    S_DEC,
    S_EDGE,
    S_END,
    S_LINE,
    S_START,
    S_WP,
    add_cell,
    new_diagram,
)
from scripts.generate_ad_batch2 import validate_all_pages, write_drawio


def build_ad027():
    """UC027 Report Landlord (Student, System)."""
    mx, r = new_diagram(
        "ad027-report-landlord",
        "AD027 Report Landlord",
        "AD027: Report Landlord",
        "Report Landlord (UC027)",
        "Student",
        2206,
        2118,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=34, w=32, h=32)
    add_cell(
        r, "a_open",
        "Select 'Report Landlord' from\nLandlord Profile or Property Listing",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=84, w=260, h=52,
    )
    add_cell(
        r, "a_input",
        "Select an Incident Category\nand Enter the Description",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=856, w=260, h=52,
    )
    add_cell(
        r, "a_submit",
        "Attach Optional Evidence File\n(PDF/PNG/JPG <= 5 MB) &\nSelect 'Submit Report'",
        S_ACT, parent="lane_actor", vertex=True, x=50, y=1124, w=270, h=58,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_auth",
        "Verify Student Authentication",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=86, w=230, h=48,
    )
    add_cell(
        r, "d_auth",
        "Student\nAuthenticated?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=160, w=170, h=76,
    )
    add_cell(
        r, "s_err_auth",
        "Redirect Student to\nLogin Portal",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=170, w=220, h=56,
    )
    add_cell(
        r, "s_val_target",
        "Validate Target Exists, Is Landlord\n& Not Reporter's Own Account",
        S_ACT, parent="lane_sys", vertex=True, x=30, y=262, w=260, h=52,
    )
    add_cell(
        r, "d_target",
        "Valid Target Landlord\n& Not Self?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=340, w=170, h=78,
    )
    add_cell(
        r, "s_err_target",
        "Display Invalid Target or\nSelf-Report Error",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=351, w=220, h=56,
    )
    add_cell(
        r, "d_from_listing",
        "Opened from\nProperty Listing?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=444, w=170, h=78,
    )
    add_cell(
        r, "s_preselect_prop",
        "Associate Related Property and\nTarget Landlord with Report",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=455, w=220, h=56,
    )
    add_cell(r, "wp_form", "", S_WP, parent="lane_sys", vertex=True, x=150, y=548, w=20, h=20)
    add_cell(
        r, "s_form",
        "Display Report Form, Target Landlord &\nIncident Categories: Fraud or Misrepresentation,\nSafety Concern, Harassment,\nPayment or Deposit Dispute,\nUnauthorized Listing, Other",
        S_ACT, parent="lane_sys", vertex=True, x=10, y=592, w=300, h=84,
    )
    add_cell(
        r, "d_similar",
        "Open Reports Exist\nfor Landlord?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=702, w=170, h=78,
    )
    add_cell(
        r, "s_warn_similar",
        "Notify Student of Pending\nInvestigations and\nPermit Submission",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=711, w=220, h=60,
    )
    add_cell(r, "wp_input", "", S_WP, parent="lane_sys", vertex=True, x=150, y=806, w=20, h=20)
    add_cell(
        r, "s_val_fields",
        "Validate Incident Category,\nDescription Presence & Length",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=856, w=250, h=52,
    )
    add_cell(
        r, "d_fields",
        "Category & Description\nValid?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=934, w=170, h=76,
    )
    add_cell(
        r, "s_err_fields",
        "Flag Validation Errors:\nMissing or Invalid Required\nFields",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=942, w=220, h=60,
    )
    add_cell(
        r, "s_upload_ui",
        "Display Evidence Upload Controls\n& Submission Declaration",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=1036, w=250, h=50,
    )
    add_cell(
        r, "d_evidence",
        "Supporting Evidence\nAttached?",
        S_DEC, parent="lane_sys", vertex=True, x=90, y=1114, w=170, h=78,
    )
    add_cell(
        r, "s_val_file",
        "Validate Evidence File Format\n(PDF/PNG/JPG), Size (<= 5 MB) & Count",
        S_ACT, parent="lane_sys", vertex=True, x=55, y=1218, w=240, h=52,
    )
    add_cell(
        r, "d_file_ok",
        "Evidence File\nValid?",
        S_DEC, parent="lane_sys", vertex=True, x=90, y=1296, w=170, h=78,
    )
    add_cell(
        r, "s_err_file",
        "Display File Validation Error:\nUnsupported Format or Size > 5 MB",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=1305, w=220, h=60,
    )
    add_cell(
        r, "s_store",
        "Store Evidence Attachments\nin Secure Private Storage",
        S_ACT, parent="lane_sys", vertex=True, x=55, y=1400, w=240, h=52,
    )
    add_cell(
        r, "d_store_ok",
        "Evidence Storage\nSucceeded?",
        S_DEC, parent="lane_sys", vertex=True, x=90, y=1478, w=170, h=78,
    )
    add_cell(
        r, "s_err_store",
        "Display Retry Prompt Without\nCreating Incomplete Report",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=1484, w=220, h=66,
    )
    add_cell(r, "wp_persist", "", S_WP, parent="lane_sys", vertex=True, x=165, y=1582, w=20, h=20)
    add_cell(
        r, "s_create_report",
        "Create Report With Unique UUID\nReference and Submitted Status",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=1628, w=280, h=64,
    )
    add_cell(
        r, "note_no_auto",
        "Note: Submitting a report\ndoes not automatically change\naccount or property status.",
        "shape=note;whiteSpace=wrap;html=1;backgroundOutline=1;size=14;fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.0;dashed=1;fontSize=10;fontFamily=Arial;fontColor=#000000;align=center;verticalAlign=middle;",
        parent="frame", vertex=True, x=705, y=1660, w=195, h=64,
    )
    add_cell(
        r, "s_confidential",
        "Enforce Confidential Access Controls\n(Block Landlord Access to Reporter Identity &\nEvidence; Permit URHP Admin Review)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=1718, w=280, h=64,
    )
    add_cell(
        r, "s_notify",
        "Notify the URHP Admin\nReview Queue",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=1808, w=280, h=64,
    )
    add_cell(
        r, "s_confirm",
        "Display Submission Confirmation &\nUnique Reference Code to Student",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=1898, w=260, h=56,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=165, y=1984, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=159, y=2020, w=32, h=32)

    # Edges (parent="frame"; frame offset dy=+32, lane_sys dx=+370)
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_open")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_open", target="s_auth")
    add_cell(r, "e3", "", S_EDGE, parent="frame", edge=True, source="s_auth", target="d_auth")
    add_cell(r, "e4", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_auth", target="s_err_auth")
    add_cell(r, "e5", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_auth", target="wp_end", points=[(920, 230), (920, 2026)])
    add_cell(r, "e6", "Yes", S_EDGE, parent="frame", edge=True, source="d_auth", target="s_val_target")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_val_target", target="d_target")
    add_cell(r, "e8", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_target", target="s_err_target")
    add_cell(r, "e9", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_target", target="wp_end", points=[(920, 411), (920, 2026)])
    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_target", target="d_from_listing")
    add_cell(r, "e11", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_from_listing", target="s_preselect_prop")
    add_cell(r, "e12", "", S_LINE + "exitX=0.5;exitY=1;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_preselect_prop", target="wp_form", points=[(785, 590)])
    add_cell(r, "e13", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_from_listing", target="wp_form")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="wp_form", target="s_form")
    add_cell(r, "e15", "", S_EDGE, parent="frame", edge=True, source="s_form", target="d_similar")
    add_cell(r, "e16", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_similar", target="s_warn_similar")
    add_cell(r, "e17", "", S_LINE + "exitX=0.5;exitY=1;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_warn_similar", target="wp_input", points=[(785, 848)])
    add_cell(r, "e18", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_similar", target="wp_input")
    add_cell(r, "e19", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="wp_input", target="a_input", points=[(530, 872), (185, 872)])
    add_cell(r, "e20", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_input", target="s_val_fields")
    add_cell(r, "e21", "", S_EDGE, parent="frame", edge=True, source="s_val_fields", target="d_fields")
    add_cell(r, "e22", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_fields", target="s_err_fields")
    add_cell(r, "e23", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_fields", target="wp_end", points=[(920, 1004), (920, 2026)])
    add_cell(r, "e24", "Yes", S_EDGE, parent="frame", edge=True, source="d_fields", target="s_upload_ui")
    add_cell(r, "e25", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_upload_ui", target="a_submit", points=[(530, 1132), (185, 1132)])
    add_cell(r, "e26", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_submit", target="d_evidence")
    add_cell(r, "e27", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_evidence", target="wp_persist", points=[(395, 1185), (395, 1624)])
    add_cell(r, "e28", "Yes", S_EDGE, parent="frame", edge=True, source="d_evidence", target="s_val_file")
    add_cell(r, "e29", "", S_EDGE, parent="frame", edge=True, source="s_val_file", target="d_file_ok")
    add_cell(r, "e30", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_file_ok", target="s_err_file")
    add_cell(r, "e31", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_file", target="wp_end", points=[(920, 1367), (920, 2026)])
    add_cell(r, "e32", "Yes", S_EDGE, parent="frame", edge=True, source="d_file_ok", target="s_store")
    add_cell(r, "e33", "", S_EDGE, parent="frame", edge=True, source="s_store", target="d_store_ok")
    add_cell(r, "e34", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_store_ok", target="s_err_store")
    add_cell(r, "e35", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_store", target="wp_end", points=[(920, 1549), (920, 2026)])
    add_cell(r, "e36", "Yes", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_store_ok", target="wp_persist")
    add_cell(r, "e37", "", S_EDGE, parent="frame", edge=True, source="wp_persist", target="s_create_report")
    add_cell(r, "e38", "", S_EDGE, parent="frame", edge=True, source="s_create_report", target="s_confidential")
    add_cell(r, "e39", "", S_EDGE, parent="frame", edge=True, source="s_confidential", target="s_notify")
    add_cell(r, "e40", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r, "e41", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e42", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD027_Report_Landlord.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad027()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
