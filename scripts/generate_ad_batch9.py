"""Generate AD024 Business Activity Diagram (.drawio) for BAD-BATCH-09.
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


def build_ad024():
    """UC024 Send Message (Student / Landlord / URHP Admin)."""
    mx, r = new_diagram(
        "ad024-send-message",
        "AD024 Send Message",
        "AD024: Send Message",
        "Send Message",
        "Student / Landlord / URHP Admin",
        1318,
        1230,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_open",
        "Authenticate & Open Messages Tab,\nor Click 'Message Landlord' /\n'Contact Housemate'",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=88, w=260, h=60,
    )
    add_cell(
        r, "a_compose",
        "View Conversation Thread, Enter\nMessage Text & Select 'Send Message'",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=422, w=260, h=54,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_history",
        "Retrieve Existing Conversation History\nBetween Participants",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=92, w=250, h=52,
    )
    add_cell(
        r, "d_inquiry",
        "Contextual Listing\nInquiry?",
        S_DEC, parent="lane_sys", vertex=True, x=70, y=168, w=180, h=78,
    )
    add_cell(
        r, "s_attach_card",
        "Attach Property Summary Card\nto First Message",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=179, w=220, h=56,
    )
    add_cell(r, "wp_display", "", S_WP, parent="lane_sys", vertex=True, x=150, y=280, w=20, h=20)
    add_cell(
        r, "s_display",
        "Display Message Bubbles with Timestamps,\nSender Identity & Any Attached\nProperty Inquiry Card",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=324, w=270, h=56,
    )
    add_cell(
        r, "s_validate",
        "Capture Message Text & Validate\nNot Empty and <= 2000 Characters",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=422, w=250, h=54,
    )
    add_cell(
        r, "d_msg_valid",
        "Message Non-Empty &\n<= 2000 Characters?",
        S_DEC, parent="lane_sys", vertex=True, x=65, y=502, w=190, h=80,
    )
    add_cell(
        r, "s_err_msg",
        "Prevent Dispatch & Display Inline\nValidation Alert",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=514, w=220, h=56,
    )
    add_cell(
        r, "s_check_recip",
        "Verify Recipient Account Status",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=612, w=250, h=46,
    )
    add_cell(
        r, "d_recip_active",
        "Recipient Account\nActive?",
        S_DEC, parent="lane_sys", vertex=True, x=70, y=684, w=180, h=78,
    )
    add_cell(
        r, "s_err_inactive",
        "Display: 'Cannot send message:\nRecipient account is inactive.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=691, w=220, h=64,
    )
    add_cell(
        r, "s_save",
        "Save Message Record in System\n(with Any Attached Property Card)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=792, w=250, h=52,
    )
    add_cell(
        r, "s_timestamp",
        "Update Conversation\nLast-Message Timestamp",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=868, w=250, h=48,
    )
    add_cell(
        r, "s_notify",
        "Dispatch Real-Time In-App\nNotification to Recipient",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=940, w=250, h=48,
    )
    add_cell(
        r, "s_append",
        "Append Message to Chat Thread &\nDisplay Delivery Confirmation",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=1012, w=250, h=52,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=1092, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=1132, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_open")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_open", target="s_history")
    add_cell(r, "e3", "", S_EDGE, parent="frame", edge=True, source="s_history", target="d_inquiry")

    # A1: Contextual Listing Inquiry -> attach property summary card to first message
    add_cell(r, "e4", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_inquiry", target="s_attach_card")
    add_cell(r, "e5", "", S_LINE + "exitX=0.5;exitY=1;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_attach_card", target="wp_display", points=[(785, 322)])
    add_cell(r, "e6", "No", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_inquiry", target="wp_display")

    # Display thread, compose & send, validate text
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="wp_display", target="s_display")
    add_cell(r, "e8", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_display", target="a_compose", points=[(530, 433), (185, 433)])
    add_cell(r, "e9", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_compose", target="s_validate")
    add_cell(r, "e10", "", S_EDGE, parent="frame", edge=True, source="s_validate", target="d_msg_valid")

    # E4.1: Blank or >2000-character message rejected before dispatch
    add_cell(r, "e11", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_msg_valid", target="s_err_msg")
    add_cell(r, "e12", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_msg", target="wp_end", points=[(920, 574), (920, 1134)])

    # Check active recipient status
    add_cell(r, "e13", "Yes", S_EDGE, parent="frame", edge=True, source="d_msg_valid", target="s_check_recip")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_check_recip", target="d_recip_active")

    # E4.2: Inactive / blocked recipient terminates before message persistence
    add_cell(r, "e15", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_recip_active", target="s_err_inactive")
    add_cell(r, "e16", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_inactive", target="wp_end", points=[(920, 755), (920, 1134)])

    # Normal: Save message, update timestamp, notify recipient, append & confirm
    add_cell(r, "e17", "Yes", S_EDGE, parent="frame", edge=True, source="d_recip_active", target="s_save")
    add_cell(r, "e18", "", S_EDGE, parent="frame", edge=True, source="s_save", target="s_timestamp")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="s_timestamp", target="s_notify")
    add_cell(r, "e20", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_append")
    add_cell(r, "e21", "", S_LINE, parent="frame", edge=True, source="s_append", target="wp_end")
    add_cell(r, "e22", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD024_Send_Message.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad024()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
