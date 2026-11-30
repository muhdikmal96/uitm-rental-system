"""Generate AD026 Business Activity Diagram (.drawio, 4 pages) for BAD-BATCH-11.
Reuses core helpers and styles from scripts/generate_ad_batch1.py and
multipage helpers/validators/writer from scripts/generate_ad_batch2.py.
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
from scripts.generate_ad_batch2 import new_page_into, validate_all_pages, write_drawio


def build_ad026():
    """UC026 Manage Landlord Accounts (3-page Draw.io file: UC026.1..UC026.3)."""
    # Page 1: UC026.1 View Landlord Directory
    mx, r1 = new_diagram(
        "uc026-1-view-landlord-directory",
        "AD026.1: View Landlord Directory",
        "AD026.1: View Landlord Directory",
        "View Landlord Directory (UC026.1)",
        "URHP Admin",
        820,
        732,
    )
    add_cell(r1, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r1, "a_nav",
        "Navigate to Landlord Directory\nSection in URHP Admin Portal",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=88, w=250, h=48,
    )
    add_cell(
        r1, "a_search",
        "Enter Search Keyword (Name,\nEmail or Phone) or Browse\nPaginated Registry",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=254, w=260, h=56,
    )
    add_cell(
        r1, "a_select",
        "Select Specific Landlord\nto Inspect Details",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=514, w=250, h=48,
    )

    add_cell(
        r1, "s_retrieve",
        "Retrieve Registered Landlords",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=48,
    )
    add_cell(
        r1, "s_list",
        "Display Paginated Landlord Directory\n(Name, Email, Phone, Active/Suspended\nStatus Badge & Owned Property Count)",
        S_ACT, parent="lane_sys", vertex=True, x=20, y=162, w=280, h=62,
    )
    add_cell(
        r1, "s_filter",
        "Filter Landlord Records by Keyword\nAcross Name, Email & Phone",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=258, w=250, h=48,
    )
    add_cell(
        r1, "d_match",
        "Matching Landlords\nFound?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=334, w=170, h=76,
    )
    add_cell(
        r1, "s_err_empty",
        "Display Notice: 'No landlord\nrecords found matching search.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=342, w=220, h=60,
    )
    add_cell(
        r1, "s_results",
        "Display Matching Paginated\nLandlord Directory Results",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=438, w=250, h=48,
    )
    add_cell(
        r1, "s_modal",
        "Display Detailed Landlord Modal\n(Identity Verification History, Listed\nProperties & Open Misconduct Reports)",
        S_ACT, parent="lane_sys", vertex=True, x=20, y=508, w=280, h=60,
    )
    add_cell(r1, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=598, w=20, h=20)
    add_cell(r1, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=634, w=32, h=32)

    add_cell(r1, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r1, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_retrieve")
    add_cell(r1, "e3", "", S_EDGE, parent="frame", edge=True, source="s_retrieve", target="s_list")
    add_cell(r1, "e4", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_list", target="a_search", points=[(530, 271), (185, 271)])
    add_cell(r1, "e5", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_search", target="s_filter")
    add_cell(r1, "e6", "", S_EDGE, parent="frame", edge=True, source="s_filter", target="d_match")
    add_cell(r1, "e7", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_match", target="s_err_empty")
    add_cell(r1, "e8", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_empty", target="wp_end", points=[(920, 404), (920, 640)])
    add_cell(r1, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_match", target="s_results")
    add_cell(r1, "e10", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_results", target="a_select", points=[(530, 530), (185, 530)])
    add_cell(r1, "e11", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_modal")
    add_cell(r1, "e12", "", S_LINE, parent="frame", edge=True, source="s_modal", target="wp_end")
    add_cell(r1, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 3: UC026.2 Suspend Landlord
    r2 = new_page_into(
        mx,
        "uc026-2-suspend-landlord",
        "AD026.2: Suspend Landlord",
        "AD026.2: Suspend Landlord",
        "Suspend Landlord (UC026.2)",
        "URHP Admin",
        1076,
        988,
    )
    add_cell(r2, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r2, "a_locate",
        "Select an Active Landlord\nand Choose Suspend",
        S_ACT, parent="lane_actor", vertex=True, x=50, y=88, w=270, h=50,
    )
    add_cell(
        r2, "a_reason",
        "Enter Mandatory Suspension Reason\n& Select 'Confirm Suspension'",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=168, w=260, h=50,
    )

    add_cell(
        r2, "s_modal",
        "Display Account Suspension\nConfirmation Modal",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=50,
    )
    add_cell(
        r2, "s_validate",
        "Enable Submission Control upon Text Entry\n& Validate Reason & Target Account",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=168, w=270, h=50,
    )
    add_cell(
        r2, "d_reason",
        "Reason Non-Empty\n(<= 1,000 Chars)?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=246, w=170, h=78,
    )
    add_cell(
        r2, "s_err_reason",
        "Display Validation Error:\n'The reason field is required.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=255, w=220, h=60,
    )
    add_cell(
        r2, "d_not_self",
        "Target Not Admin's\nOwn Account?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=352, w=170, h=78,
    )
    add_cell(
        r2, "s_err_self",
        "Reject Action: 'You cannot suspend\nyour own administrative account.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=361, w=220, h=60,
    )
    add_cell(
        r2, "s_revoke",
        "Revoke Landlord Login Privileges",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=458, w=250, h=46,
    )
    add_cell(
        r2, "s_suspend",
        "Update Landlord Status to 'suspended',\nRecord Reason & Timestamp",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=530, w=270, h=52,
    )
    add_cell(
        r2, "s_audit",
        "Create Audit Log (Admin ID, Landlord ID,\nOptional Misconduct Report ID,\n'suspended', Reason)",
        S_ACT, parent="lane_sys", vertex=True, x=15, y=605, w=290, h=60,
    )
    add_cell(
        r2, "s_hide",
        "Hide Landlord's Properties\nfrom Public Student Search",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=688, w=250, h=48,
    )
    add_cell(
        r2, "s_confirm",
        "Display Confirmation: 'Landlord has been\nsuspended successfully. Their listings are\nnow hidden from public search.'",
        S_ACT, parent="lane_sys", vertex=True, x=20, y=762, w=280, h=62,
    )
    add_cell(r2, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=854, w=20, h=20)
    add_cell(r2, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=890, w=32, h=32)

    add_cell(r2, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_locate")
    add_cell(r2, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_locate", target="s_modal")
    add_cell(r2, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_reason", points=[(530, 185), (185, 185)])
    add_cell(r2, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reason", target="s_validate")
    add_cell(r2, "e5", "", S_EDGE, parent="frame", edge=True, source="s_validate", target="d_reason")
    add_cell(r2, "e6", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_reason", target="s_err_reason")
    add_cell(r2, "e7", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_reason", target="wp_end", points=[(920, 317), (920, 896)])
    add_cell(r2, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_reason", target="d_not_self")
    add_cell(r2, "e9", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_not_self", target="s_err_self")
    add_cell(r2, "e10", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_self", target="wp_end", points=[(920, 423), (920, 896)])
    add_cell(r2, "e11", "Yes", S_EDGE, parent="frame", edge=True, source="d_not_self", target="s_revoke")
    add_cell(r2, "e12", "", S_EDGE, parent="frame", edge=True, source="s_revoke", target="s_suspend")
    add_cell(r2, "e13", "", S_EDGE, parent="frame", edge=True, source="s_suspend", target="s_audit")
    add_cell(r2, "e14", "", S_EDGE, parent="frame", edge=True, source="s_audit", target="s_hide")
    add_cell(r2, "e15", "", S_EDGE, parent="frame", edge=True, source="s_hide", target="s_confirm")
    add_cell(r2, "e16", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r2, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 4: UC026.3 Activate Landlord
    r3 = new_page_into(
        mx,
        "uc026-3-activate-landlord",
        "AD026.3: Activate Landlord",
        "AD026.3: Activate Landlord",
        "Activate Landlord (UC026.3)",
        "URHP Admin",
        890,
        802,
    )
    add_cell(r3, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r3, "a_locate",
        "Select a Suspended Landlord\nand Choose Reinstate",
        S_ACT, parent="lane_actor", vertex=True, x=45, y=88, w=280, h=50,
    )
    add_cell(
        r3, "a_reason",
        "Enter Reinstatement Reason &\nSelect 'Confirm Reinstatement'",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=168, w=260, h=50,
    )

    add_cell(
        r3, "s_modal",
        "Display Reinstatement\nConfirmation Modal",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=50,
    )
    add_cell(
        r3, "s_validate",
        "Validate Reinstatement Reason\n(Non-Empty, Max 1,000 Chars)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=168, w=250, h=50,
    )
    add_cell(
        r3, "d_reason",
        "Reason Non-Empty\n(<= 1,000 Chars)?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=246, w=170, h=78,
    )
    add_cell(
        r3, "s_err_reason",
        "Display Validation Error:\n'The reason field is required.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=255, w=220, h=60,
    )
    add_cell(
        r3, "s_activate",
        "Update Landlord Status to 'active' &\nClear Suspension Reason & Timestamp",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=352, w=270, h=52,
    )
    add_cell(
        r3, "s_audit",
        "Log Audit Record in Audit Logs\n(Action = 'reinstated' & Reason)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=430, w=250, h=50,
    )
    add_cell(
        r3, "s_restore",
        "Restore Eligible Verified Listings\nto Public Student Search",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=506, w=250, h=50,
    )
    add_cell(
        r3, "s_confirm",
        "Display Confirmation:\n'Landlord account reinstated\nsuccessfully.'",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=582, w=250, h=56,
    )
    add_cell(r3, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=668, w=20, h=20)
    add_cell(r3, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=704, w=32, h=32)

    add_cell(r3, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_locate")
    add_cell(r3, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_locate", target="s_modal")
    add_cell(r3, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_reason", points=[(530, 185), (185, 185)])
    add_cell(r3, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reason", target="s_validate")
    add_cell(r3, "e5", "", S_EDGE, parent="frame", edge=True, source="s_validate", target="d_reason")
    add_cell(r3, "e6", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_reason", target="s_err_reason")
    add_cell(r3, "e7", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_reason", target="wp_end", points=[(920, 317), (920, 710)])
    add_cell(r3, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_reason", target="s_activate")
    add_cell(r3, "e9", "", S_EDGE, parent="frame", edge=True, source="s_activate", target="s_audit")
    add_cell(r3, "e10", "", S_EDGE, parent="frame", edge=True, source="s_audit", target="s_restore")
    add_cell(r3, "e11", "", S_EDGE, parent="frame", edge=True, source="s_restore", target="s_confirm")
    add_cell(r3, "e12", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r3, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD026_Manage_Landlord_Accounts.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad026()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
