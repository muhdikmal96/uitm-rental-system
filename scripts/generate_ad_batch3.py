"""Generate AD013 Apply Rental Business Activity Diagram (.drawio).
Reuses core helpers and styles from scripts/generate_ad_batch1.py and
multi-page validation/writing helpers from scripts/generate_ad_batch2.py.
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


def build_ad013():
    """UC013 Apply Rental (Student)."""
    mx, r = new_diagram(
        "ad013-apply-rental",
        "AD013 Apply Rental",
        "AD013: Apply Rental",
        "Apply Rental",
        "Student",
        1470,
        1382,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to Verified\nProperty Details Page",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=92, w=230, h=48,
    )
    add_cell(
        r, "a_select",
        "Select Eligible Available Room\nMatching Student Gender",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=168, w=230, h=46,
    )
    add_cell(
        r, "a_term",
        "Select 6- or 12-Month Term\n& Intended Move-In Date",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=242, w=230, h=46,
    )
    add_cell(
        r, "a_review",
        "Review Rent Obligation Notice,\nEnter Optional Message & Submit",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=312, w=230, h=50,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_details",
        "Display Property Details, Room List\n& Matching Vacancy Indicators",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=92, w=230, h=48,
    )
    add_cell(
        r, "s_modal",
        "Display Room Application Modal\n(Monthly Rent & Estimated Deposit)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=168, w=230, h=46,
    )
    add_cell(
        r, "s_derive",
        "Capture Selection & Derive Lease\nCheck-Out Date Server-Side",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=242, w=230, h=46,
    )
    add_cell(
        r, "s_notice",
        "Display Continuous Semester-Break &\nAcademic Holiday Rent Obligation",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=312, w=230, h=48,
    )

    # Step 5.1 + E5.1
    add_cell(r, "d_cap", "Room Below\nMax Capacity?", S_DEC, parent="lane_sys", vertex=True, x=85, y=390, w=150, h=76)
    add_cell(
        r, "s_err_cap",
        "Display: 'Selected room\nis fully occupied.'",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=403, w=225, h=50,
    )

    # Step 5.2 + E5.2 (date validation precedes duration decision; E5.2 message is duration-only)
    add_cell(
        r, "s_val_date",
        "Validate Intended Move-In Date",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=492, w=230, h=42,
    )
    add_cell(r, "d_dur", "Duration 6 or\n12 Months?", S_DEC, parent="lane_sys", vertex=True, x=85, y=560, w=150, h=76)
    add_cell(
        r, "s_err_dur",
        "Display: 'Tenancy duration must\nbe either 6 or 12 months.'",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=573, w=225, h=50,
    )

    # Step 5.3 + E5.3
    add_cell(r, "d_gender", "Gender Matches\nProperty Policy?", S_DEC, parent="lane_sys", vertex=True, x=85, y=662, w=150, h=76)
    add_cell(
        r, "s_err_gender",
        "Block: 'Application restricted:\nProperty gender policy does\nnot match your profile.'",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=673, w=225, h=54,
    )

    # Step 5.4 + E5.4
    add_cell(
        r, "d_conflict",
        "No Conflicting Active\nTenancy or Same-Room\nPending Application?",
        S_DEC, parent="lane_sys", vertex=True, x=60, y=760, w=200, h=90,
    )
    add_cell(
        r, "s_err_dup",
        "Notify: 'You already have a\npending application for this\nroom.'",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=778, w=225, h=54,
    )

    # Steps 5.5 - 5.7
    add_cell(
        r, "s_save",
        "Save Pending Application Record\nwith Derived Lease Dates",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=874, w=230, h=48,
    )
    add_cell(
        r, "s_notify_app",
        "Dispatch In-App Notification\nto Landlord",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=948, w=230, h=46,
    )
    add_cell(
        r, "d_email",
        "Landlord Email\nPreference Permits?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=1020, w=150, h=76,
    )
    add_cell(
        r, "s_send_email",
        "Dispatch Email Notification\nto Landlord",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=1035, w=205, h=46,
    )
    add_cell(r, "wp_confirm", "", S_WP, parent="lane_sys", vertex=True, x=150, y=1124, w=20, h=20)
    add_cell(
        r, "s_confirm",
        "Display: 'Application submitted\nsuccessfully. Awaiting landlord\nreview.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=1168, w=230, h=50,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=1246, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=1284, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_details")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_details", target="a_select", points=[(530, 186), (185, 186)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_modal")
    add_cell(r, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_term", points=[(530, 260), (185, 260)])
    add_cell(r, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_term", target="s_derive")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_derive", target="s_notice")
    add_cell(r, "e8", "", S_EDGE + "exitX=0;exitY=0.5;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_notice", target="a_review")
    add_cell(r, "e9", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_review", target="d_cap", points=[(185, 460)])

    # Validation & exceptions
    add_cell(r, "e10", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_cap", target="s_err_cap")
    add_cell(r, "e11", "Yes", S_EDGE, parent="frame", edge=True, source="d_cap", target="s_val_date")
    add_cell(r, "e12", "", S_EDGE, parent="frame", edge=True, source="s_val_date", target="d_dur")

    add_cell(r, "e13", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_dur", target="s_err_dur")
    add_cell(r, "e14", "Yes", S_EDGE, parent="frame", edge=True, source="d_dur", target="d_gender")

    add_cell(r, "e15", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_gender", target="s_err_gender")
    add_cell(r, "e16", "Yes", S_EDGE, parent="frame", edge=True, source="d_gender", target="d_conflict")

    add_cell(r, "e17", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_conflict", target="s_err_dup")
    add_cell(r, "e18", "Yes", S_EDGE, parent="frame", edge=True, source="d_conflict", target="s_save")

    # Exception returns along right-hand corridor (frame x=920) to wp_end (530, 1288)
    add_cell(r, "e19", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_cap", target="wp_end", points=[(920, 460), (920, 1288)])
    add_cell(r, "e20", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_dur", target="wp_end", points=[(920, 630), (920, 1288)])
    add_cell(r, "e21", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_gender", target="wp_end", points=[(920, 732), (920, 1288)])
    add_cell(r, "e22", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_dup", target="wp_end", points=[(920, 837), (920, 1288)])

    # Save, notifications, confirmation, end
    add_cell(r, "e23", "", S_EDGE, parent="frame", edge=True, source="s_save", target="s_notify_app")
    add_cell(r, "e24", "", S_EDGE, parent="frame", edge=True, source="s_notify_app", target="d_email")
    add_cell(r, "e25", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_email", target="s_send_email")
    add_cell(r, "e26", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_email", target="wp_confirm")
    add_cell(r, "e27", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_send_email", target="wp_confirm", points=[(767, 1166)])
    add_cell(r, "e28", "", S_EDGE, parent="frame", edge=True, source="wp_confirm", target="s_confirm")
    add_cell(r, "e29", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e30", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD013_Apply_Rental.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad013()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
