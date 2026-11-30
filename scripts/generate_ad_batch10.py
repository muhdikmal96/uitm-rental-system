"""Generate AD025 Business Activity Diagram (.drawio, 3 pages) for BAD-BATCH-10.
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


def build_ad025():
    """UC025 Manage Notifications (2-page Draw.io file: UC025.1 + UC025.2)."""
    # Page 1: UC025.1 View Notifications
    mx, r1 = new_diagram(
        "uc025-1-view-notifications",
        "AD025.1: View Notifications",
        "AD025.1: View Notifications",
        "View Notifications (UC025.1)",
        "Student / Landlord / URHP Admin",
        1098,
        1010,
    )
    add_cell(r1, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r1, "a_bell",
        "Click Notification Bell Icon\nin Navigation Header",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=88, w=250, h=48,
    )
    add_cell(
        r1, "a_inspect",
        "Inspect Alerts & Select Specific\nAlert or 'Mark All as Read'",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=360, w=250, h=52,
    )

    add_cell(
        r1, "s_retrieve",
        "Retrieve Active Notifications\nfor Authenticated User",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=48,
    )
    add_cell(
        r1, "d_empty",
        "Active Notifications\nAvailable?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=164, w=170, h=76,
    )
    add_cell(
        r1, "s_empty",
        "Display Empty Notice:\n'No notifications available.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=172, w=220, h=60,
    )
    add_cell(
        r1, "s_dropdown",
        "Display Dropdown with Unread Count,\nLatest Alerts, Titles, Summaries &\nRelative Timestamps",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=266, w=270, h=62,
    )
    add_cell(
        r1, "d_mark_all",
        "Mark All as\nRead?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=347, w=170, h=78,
    )
    add_cell(
        r1, "s_mark_all",
        "Mark All Unread Alerts as Read\nwith Current Timestamp & Reset\nBadge Counter to 0",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=354, w=220, h=64,
    )
    add_cell(
        r1, "s_lookup",
        "Look Up Selected Notification Alert\nin System",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=456, w=250, h=48,
    )
    add_cell(
        r1, "d_found",
        "Notification Alert\nFound?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=532, w=170, h=76,
    )
    add_cell(
        r1, "s_err_unavail",
        "Display Notice: 'Notification is\nno longer available.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=542, w=220, h=56,
    )
    add_cell(
        r1, "s_mark_read",
        "Mark Notification as Read\nwith Current Timestamp",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=640, w=250, h=48,
    )
    add_cell(
        r1, "s_decrement",
        "Decrement Unread Counter Badge\nin Navigation Bar",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=714, w=250, h=48,
    )
    add_cell(
        r1, "s_redirect",
        "Redirect User to Relevant\nContextual View (e.g., Tenancy\nAgreement / Rent Ledger)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=788, w=250, h=58,
    )
    add_cell(r1, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=876, w=20, h=20)
    add_cell(r1, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=912, w=32, h=32)

    add_cell(r1, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_bell")
    add_cell(r1, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_bell", target="s_retrieve")
    add_cell(r1, "e3", "", S_EDGE, parent="frame", edge=True, source="s_retrieve", target="d_empty")
    add_cell(r1, "e4", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_empty", target="s_empty")
    add_cell(r1, "e5", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_empty", target="wp_end", points=[(920, 234), (920, 918)])
    add_cell(r1, "e6", "Yes", S_EDGE, parent="frame", edge=True, source="d_empty", target="s_dropdown")
    add_cell(r1, "e7", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_dropdown", target="a_inspect", points=[(530, 376), (185, 376)])
    add_cell(r1, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_inspect", target="d_mark_all")
    add_cell(r1, "e9", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_mark_all", target="s_mark_all")
    add_cell(r1, "e10", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_mark_all", target="wp_end", points=[(920, 418), (920, 918)])
    add_cell(r1, "e11", "No", S_EDGE, parent="frame", edge=True, source="d_mark_all", target="s_lookup")
    add_cell(r1, "e12", "", S_EDGE, parent="frame", edge=True, source="s_lookup", target="d_found")
    add_cell(r1, "e13", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_found", target="s_err_unavail")
    add_cell(r1, "e14", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_unavail", target="wp_end", points=[(920, 602), (920, 918)])
    add_cell(r1, "e15", "Yes", S_EDGE, parent="frame", edge=True, source="d_found", target="s_mark_read")
    add_cell(r1, "e16", "", S_EDGE, parent="frame", edge=True, source="s_mark_read", target="s_decrement")
    add_cell(r1, "e17", "", S_EDGE, parent="frame", edge=True, source="s_decrement", target="s_redirect")
    add_cell(r1, "e18", "", S_LINE, parent="frame", edge=True, source="s_redirect", target="wp_end")
    add_cell(r1, "e19", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 3: UC025.2 Manage Preferences
    r2 = new_page_into(
        mx,
        "uc025-2-manage-preferences",
        "AD025.2: Manage Preferences",
        "AD025.2: Manage Preferences",
        "Manage Preferences (UC025.2)",
        "Student / Landlord / URHP Admin",
        766,
        678,
    )
    add_cell(r2, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r2, "a_nav",
        "Authenticate with Active Profile &\nOpen Notification Preferences\nin Profile Settings",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=88, w=260, h=56,
    )
    add_cell(
        r2, "a_toggle",
        "Toggle Optional Email Checkboxes\n(Applications, Chat, Ledger) &\nSelect 'Save Preferences'",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=186, w=260, h=58,
    )

    add_cell(
        r2, "s_display",
        "Display Current Email Delivery\nPreference Toggles (Mandatory\nIn-App Alerts Always Enabled)",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=88, w=270, h=58,
    )
    add_cell(
        r2, "s_reflect",
        "Reflect Selected Toggle States in UI\n& Validate Preference Flags",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=188, w=250, h=54,
    )
    add_cell(
        r2, "s_save",
        "Save Email Delivery Preference Flags\nin User Settings (In-App Retained)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=268, w=250, h=54,
    )
    add_cell(
        r2, "d_save_ok",
        "Session Valid &\nSave Succeeded?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=348, w=170, h=80,
    )
    add_cell(
        r2, "s_err_save",
        "Display Error: 'Failed to save\npreferences. Please sign in again.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=358, w=220, h=60,
    )
    add_cell(
        r2, "s_confirm",
        "Display Confirmation:\n'Notification preferences saved\nsuccessfully.'",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=456, w=250, h=56,
    )
    add_cell(r2, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=544, w=20, h=20)
    add_cell(r2, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=580, w=32, h=32)

    add_cell(r2, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r2, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_display")
    add_cell(r2, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_display", target="a_toggle", points=[(530, 198), (185, 198)])
    add_cell(r2, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_toggle", target="s_reflect")
    add_cell(r2, "e5", "", S_EDGE, parent="frame", edge=True, source="s_reflect", target="s_save")
    add_cell(r2, "e6", "", S_EDGE, parent="frame", edge=True, source="s_save", target="d_save_ok")
    add_cell(r2, "e7", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_save_ok", target="s_err_save")
    add_cell(r2, "e8", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_save", target="wp_end", points=[(920, 420), (920, 586)])
    add_cell(r2, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_save_ok", target="s_confirm")
    add_cell(r2, "e10", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r2, "e11", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD025_Manage_Notifications.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad025()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
