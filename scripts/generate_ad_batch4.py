"""Generate AD014-AD018 Business Activity Diagrams (.drawio) for BAD-BATCH-04.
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


def build_ad014():
    """UC014 Review Application (Landlord)."""
    mx, r = new_diagram(
        "ad014-review-application",
        "AD014 Review Application",
        "AD014: Review Application",
        "Review Application",
        "Landlord",
        1132,
        1044,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Open Applications for\nOwned Properties",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=90, w=230, h=48,
    )
    add_cell(
        r, "a_select",
        "Select Pending Application\nto Inspect Details",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=46,
    )
    add_cell(
        r, "d_decision",
        "Approve\nApplication?",
        S_DEC, parent="lane_actor", vertex=True, x=110, y=240, w=150, h=74,
    )
    add_cell(
        r, "a_reject",
        "Select 'Reject Application' &\nEnter Optional Reason",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=344, w=230, h=48,
    )
    add_cell(
        r, "a_approve",
        "Click 'Approve Application'",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=432, w=230, h=42,
    )
    add_cell(
        r, "a_confirm_terms",
        "Confirm Agreement Terms,\nMonthly Rent & Deposit",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=584, w=230, h=48,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_list",
        "Display Pending Applications for\nOwned Properties (Student, Room, Term, Date)",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=52,
    )
    add_cell(
        r, "s_details",
        "Display Applicant Profile, Move-In\nDate, Term & Contact Info",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=48,
    )
    add_cell(
        r, "s_upd_rej",
        "Update Application Status\nto Rejected",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=300, w=230, h=46,
    )
    add_cell(
        r, "s_notify_rej",
        "Dispatch Rejection Notification\nto Student",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=300, w=225, h=46,
    )
    add_cell(
        r, "d_cap",
        "Room Below\nMax Capacity?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=415, w=150, h=76,
    )
    add_cell(
        r, "s_err_cap",
        "Alert: 'Room has reached\nmaximum capacity.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=428, w=225, h=50,
    )
    add_cell(
        r, "s_prompt_terms",
        "Prompt Landlord to Confirm\nTerms, Rent & Deposit",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=516, w=230, h=46,
    )
    add_cell(
        r, "s_upd_app",
        "Update Application Status\nto Approved",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=598, w=230, h=44,
    )
    add_cell(
        r, "s_init_agr",
        "Initialize Digital Tenancy Agreement\nDraft (Pending Acceptance)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=666, w=230, h=48,
    )
    add_cell(
        r, "s_notify_app",
        "Send Approval Notification &\nAcceptance Prompt to Student",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=738, w=230, h=48,
    )
    add_cell(
        r, "s_confirm",
        "Display: 'Application approved.\nTenancy agreement forwarded\nto student.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=810, w=230, h=54,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=896, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=938, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_list")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_list", target="a_select", points=[(530, 184), (185, 184)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_details")
    add_cell(r, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_details", target="d_decision", points=[(530, 256), (185, 256)])

    # A1: Reject Application
    add_cell(r, "e6", "No", S_EDGE, parent="frame", edge=True, source="d_decision", target="a_reject")
    add_cell(r, "e7", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reject", target="s_upd_rej", points=[(335, 400), (335, 355)])
    add_cell(r, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="s_upd_rej", target="s_notify_rej")
    add_cell(r, "e9", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_notify_rej", target="wp_end", points=[(920, 355), (920, 938)])

    # Normal: Approve Application
    add_cell(r, "e10", "Yes", S_EDGE + "exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_decision", target="a_approve", points=[(42, 309), (42, 485)])
    add_cell(r, "e11", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_approve", target="d_cap")
    add_cell(r, "e12", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_cap", target="s_err_cap")
    add_cell(r, "e13", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_cap", target="wp_end", points=[(920, 485), (920, 938)])
    add_cell(r, "e14", "Yes", S_EDGE, parent="frame", edge=True, source="d_cap", target="s_prompt_terms")
    add_cell(r, "e15", "", S_EDGE + "exitX=0;exitY=0.5;entryX=1;entryY=0.25;", parent="frame", edge=True, source="s_prompt_terms", target="a_confirm_terms", points=[(360, 571), (360, 628)])
    add_cell(r, "e16", "", S_EDGE + "exitX=1;exitY=0.75;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_confirm_terms", target="s_upd_app")
    add_cell(r, "e17", "", S_EDGE, parent="frame", edge=True, source="s_upd_app", target="s_init_agr")
    add_cell(r, "e18", "", S_EDGE, parent="frame", edge=True, source="s_init_agr", target="s_notify_app")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="s_notify_app", target="s_confirm")
    add_cell(r, "e20", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e21", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD014_Review_Application.drawio"


def build_ad015():
    """UC015 Accept Agreement (Student)."""
    mx, r = new_diagram(
        "ad015-accept-agreement",
        "AD015 Accept Agreement",
        "AD015: Accept Agreement",
        "Accept Agreement",
        "Student",
        980,
        892,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to Agreement Notification\nor My Accommodation (Pending Acceptance)",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=48,
    )
    add_cell(
        r, "a_review",
        "Review Clauses, Inventory, Conduct Rules\n& Continuous Holiday Rent Obligation",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=268, w=250, h=50,
    )
    add_cell(
        r, "a_accept",
        "Check Agreement Acknowledgment Box\n& Click 'Accept Tenancy Agreement'",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=344, w=250, h=48,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "d_expired",
        "Agreement Within\nValidity Period?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=76, w=150, h=76,
    )
    add_cell(
        r, "s_err_exp",
        "Display: 'This tenancy agreement\noffer has expired.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=89, w=225, h=50,
    )
    add_cell(
        r, "s_retrieve",
        "Retrieve Draft & Render Digital Agreement\n(Property, Rent, Deposit, Term)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=184, w=240, h=50,
    )
    add_cell(
        r, "d_ack",
        "Agreement\nAcknowledged?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=330, w=150, h=76,
    )
    add_cell(
        r, "s_err_ack",
        "Alert: 'Please check the\nagreement acknowledgment.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=343, w=225, h=50,
    )
    add_cell(
        r, "s_record",
        "Record Digital Acceptance Timestamp\n& Student Identifier",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=438, w=230, h=48,
    )
    add_cell(
        r, "s_status",
        "Update Agreement Status to\nAccepted / Awaiting Deposit",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=512, w=230, h=46,
    )
    add_cell(
        r, "s_notify",
        "Dispatch Acceptance Notification\nto Landlord",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=584, w=230, h=46,
    )
    add_cell(
        r, "s_confirm",
        "Display: 'Agreement accepted\nsuccessfully. Please proceed to submit\nyour deposit payment receipt.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=656, w=230, h=58,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=746, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=788, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_expired")
    add_cell(r, "e3", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_expired", target="s_err_exp")
    add_cell(r, "e4", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_exp", target="wp_end", points=[(920, 146), (920, 788)])
    add_cell(r, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_expired", target="s_retrieve")
    add_cell(r, "e6", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_retrieve", target="a_review", points=[(535, 282), (185, 282)])
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="a_review", target="a_accept")
    add_cell(r, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_accept", target="d_ack")
    add_cell(r, "e9", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_ack", target="s_err_ack")
    add_cell(r, "e10", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_ack", target="wp_end", points=[(920, 400), (920, 788)])
    add_cell(r, "e11", "Yes", S_EDGE, parent="frame", edge=True, source="d_ack", target="s_record")
    add_cell(r, "e12", "", S_EDGE, parent="frame", edge=True, source="s_record", target="s_status")
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="s_status", target="s_notify")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r, "e15", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e16", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD015_Accept_Agreement.drawio"


def build_ad016():
    """UC016 Submit Deposit Receipt (Student)."""
    mx, r = new_diagram(
        "ad016-submit-deposit-receipt",
        "AD016 Submit Deposit Receipt",
        "AD016: Submit Deposit Receipt",
        "Submit Deposit Receipt",
        "Student",
        1126,
        1038,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to Deposit Submission via\nNotification Link or My Accommodation",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=90, w=260, h=48,
    )
    add_cell(
        r, "a_review",
        "Review Bank Transfer Details,\nDeposit Amount & Deposit Policy",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=166, w=250, h=48,
    )
    add_cell(
        r, "a_enter",
        "Enter Reference No. & Payment Date,\nUpload Receipt (PDF/JPEG/PNG\n<= 5 MB) & Submit",
        S_ACT, parent="lane_actor", vertex=True, x=55, y=240, w=260, h=56,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_info",
        "Retrieve Approved Application, Accepted Terms\n& Bank Info (Awaiting Deposit); Show Upload Zone",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=255, h=52,
    )
    add_cell(
        r, "s_capture",
        "Capture Reference Number &\nTransaction Timestamp",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=244, w=230, h=48,
    )
    add_cell(
        r, "d_file",
        "Receipt File\nAttached?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=322, w=150, h=76,
    )
    add_cell(
        r, "s_err_missing",
        "Prompt: 'Payment receipt file\nis required.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=335, w=225, h=50,
    )
    add_cell(
        r, "d_valid",
        "Valid Format (PDF/JPEG/\nPNG) & Size <= 5 MB?",
        S_DEC, parent="lane_sys", vertex=True, x=70, y=428, w=180, h=82,
    )
    add_cell(
        r, "s_err_invalid",
        "Display Validation Error for\nUnsupported File Type or Size > 5 MB",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=444, w=225, h=50,
    )
    add_cell(
        r, "s_store",
        "Store Uploaded Receipt in\nSecure Payment Storage",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=540, w=230, h=46,
    )
    add_cell(
        r, "s_create_rec",
        "Create Deposit Payment Record\n(Status: Pending Verification)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=612, w=230, h=46,
    )
    add_cell(
        r, "s_status",
        "Update Agreement Deposit Status\nto Pending Verification",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=684, w=230, h=46,
    )
    add_cell(
        r, "s_notify",
        "Dispatch Audit Notification to\nLandlord for Deposit Verification",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=756, w=230, h=46,
    )
    add_cell(
        r, "s_confirm",
        "Display: 'Deposit receipt submitted\nsuccessfully. Awaiting landlord\nverification.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=828, w=230, h=54,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=908, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=940, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_info")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_info", target="a_review", points=[(532, 184), (185, 184)])
    add_cell(r, "e4", "", S_EDGE, parent="frame", edge=True, source="a_review", target="a_enter")
    add_cell(r, "e5", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_enter", target="s_capture")
    add_cell(r, "e6", "", S_EDGE, parent="frame", edge=True, source="s_capture", target="d_file")

    add_cell(r, "e7", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_file", target="s_err_missing")
    add_cell(r, "e8", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_missing", target="wp_end", points=[(920, 392), (920, 950)])
    add_cell(r, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_file", target="d_valid")

    add_cell(r, "e10", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_valid", target="s_err_invalid")
    add_cell(r, "e11", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_invalid", target="wp_end", points=[(920, 501), (920, 950)])
    add_cell(r, "e12", "Yes", S_EDGE, parent="frame", edge=True, source="d_valid", target="s_store")

    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="s_store", target="s_create_rec")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_create_rec", target="s_status")
    add_cell(r, "e15", "", S_EDGE, parent="frame", edge=True, source="s_status", target="s_notify")
    add_cell(r, "e16", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r, "e17", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e18", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD016_Submit_Deposit_Receipt.drawio"


def build_ad017():
    """UC017 Verify Deposit (Landlord)."""
    mx, r = new_diagram(
        "ad017-verify-deposit",
        "AD017 Verify Deposit",
        "AD017: Verify Deposit",
        "Verify Deposit",
        "Landlord",
        1340,
        1252,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to Tenancy Applications /\nDeposits Tab (Landlord Dashboard)",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=48,
    )
    add_cell(
        r, "a_inspect",
        "Inspect Submitted Deposit Slip &\nTransfer Details",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=268, w=250, h=48,
    )
    add_cell(
        r, "d_verify",
        "Verify\nDeposit?",
        S_DEC, parent="lane_actor", vertex=True, x=110, y=428, w=150, h=74,
    )
    add_cell(r, "wp_rej", "", S_WP, parent="lane_actor", vertex=True, x=175, y=532, w=20, h=20)
    add_cell(
        r, "a_reject",
        "Reject Receipt with\nExplanatory Feedback",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=574, w=230, h=48,
    )
    add_cell(
        r, "a_verify",
        "Click 'Verify Deposit'",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=676, w=230, h=42,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "d_eligible",
        "Agreement Status is\nAwaiting Deposit?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=76, w=150, h=76,
    )
    add_cell(
        r, "s_err_inelig",
        "Prevent Verification When Agreement\nIs Not Awaiting Deposit",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=89, w=225, h=50,
    )
    add_cell(
        r, "s_list",
        "Display Pending Deposit Receipts\n(Applicant, Room & Uploaded Slip)",
        S_ACT, parent="lane_sys", vertex=True, x=40, y=184, w=240, h=48,
    )
    add_cell(
        r, "d_readable",
        "Uploaded Slip\nValid & Readable?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=254, w=150, h=76,
    )
    add_cell(
        r, "s_err_unreadable",
        "Alert Landlord of Corrupted or\nUnreadable Slip to Reject\nwith Feedback",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=265, w=225, h=54,
    )
    add_cell(
        r, "s_slip",
        "Display Uploaded Deposit Slip\nImage/Document for Audit",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=362, w=230, h=48,
    )
    add_cell(
        r, "s_upd_rej",
        "Transition Deposit Status\nto Rejected",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=506, w=230, h=48,
    )
    add_cell(
        r, "s_notify_rej",
        "Notify Student to Resubmit\nDeposit Payment Receipt",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=506, w=225, h=48,
    )
    add_cell(
        r, "s_upd_ver",
        "Update Deposit Record Status\nto Verified",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=674, w=230, h=46,
    )
    add_cell(
        r, "s_activate",
        "Create Active Room Tenancy Record\n(Active Status, Start/End Date, Term)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=746, w=230, h=48,
    )
    add_cell(
        r, "s_vacancy",
        "Decrement Available Room\nVacancy Count",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=820, w=230, h=46,
    )
    add_cell(
        r, "s_billing",
        "Generate 6 or 12 Pre-Scheduled\nMonthly Rent Billing Cycles (Pending)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=892, w=230, h=48,
    )
    add_cell(
        r, "s_notify_ok",
        "Dispatch Confirmation Notification\nto Student",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=966, w=230, h=46,
    )
    add_cell(
        r, "s_confirm",
        "Display: 'Deposit verified successfully.\nTenancy is now active and lease billing\ncycles have been initialized.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=1038, w=230, h=58,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=1124, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=1158, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_eligible")
    add_cell(r, "e3", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_eligible", target="s_err_inelig")
    add_cell(r, "e4", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_inelig", target="wp_end", points=[(920, 146), (920, 1166)])
    add_cell(r, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_eligible", target="s_list")
    add_cell(r, "e6", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_list", target="a_inspect", points=[(530, 280), (185, 280)])
    add_cell(r, "e7", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_inspect", target="d_readable")

    # E2.1: Unreadable slip alerts landlord to reject with feedback
    add_cell(r, "e8", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_readable", target="s_err_unreadable")
    add_cell(r, "e9", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="s_err_unreadable", target="wp_rej", points=[(787, 464), (330, 464), (330, 574)])

    add_cell(r, "e10", "Yes", S_EDGE, parent="frame", edge=True, source="d_readable", target="s_slip")
    add_cell(r, "e11", "", S_EDGE + "exitX=0;exitY=0.5;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_slip", target="d_verify", points=[(185, 418)])

    # A1: Reject Deposit Receipt
    add_cell(r, "e12", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_verify", target="wp_rej")
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_rej", target="a_reject")
    add_cell(r, "e14", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reject", target="s_upd_rej", points=[(355, 630), (355, 561)])
    add_cell(r, "e15", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="s_upd_rej", target="s_notify_rej")
    add_cell(r, "e16", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_notify_rej", target="wp_end", points=[(920, 562), (920, 1166)])

    # Normal: Verify Deposit
    add_cell(r, "e17", "Yes", S_EDGE + "exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_verify", target="a_verify", points=[(42, 497), (42, 729)])
    add_cell(r, "e18", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_verify", target="s_upd_ver")
    add_cell(r, "e19", "", S_EDGE, parent="frame", edge=True, source="s_upd_ver", target="s_activate")
    add_cell(r, "e20", "", S_EDGE, parent="frame", edge=True, source="s_activate", target="s_vacancy")
    add_cell(r, "e21", "", S_EDGE, parent="frame", edge=True, source="s_vacancy", target="s_billing")
    add_cell(r, "e22", "", S_EDGE, parent="frame", edge=True, source="s_billing", target="s_notify_ok")
    add_cell(r, "e23", "", S_EDGE, parent="frame", edge=True, source="s_notify_ok", target="s_confirm")
    add_cell(r, "e24", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e25", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD017_Verify_Deposit.drawio"


def build_ad018():
    """UC018 View Accommodation (Student)."""
    mx, r = new_diagram(
        "ad018-view-accommodation",
        "AD018 View Accommodation",
        "AD018: View Accommodation",
        "View Accommodation",
        "Student",
        750,
        662,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to 'My Accommodation'\non Student Portal",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=90, w=230, h=48,
    )
    add_cell(
        r, "a_review",
        "Review Accommodation Details\n(Read-Only)",
        S_ACT, parent="lane_actor", vertex=True, x=70, y=462, w=230, h=48,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "d_active",
        "Student Has Active\nTenancy Record?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=76, w=150, h=76,
    )
    add_cell(
        r, "s_empty",
        "Display Empty State: 'You do not have\nan active rental accommodation.\nBrowse the directory to find a home.'",
        S_ACT, parent="lane_sys", vertex=True, x=295, y=85, w=235, h=58,
    )
    add_cell(
        r, "s_retrieve",
        "Retrieve Active Tenancy Record",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=184, w=230, h=42,
    )
    add_cell(
        r, "s_prop",
        "Display Property Title, Address &\nLandlord Contact (Name, Phone, Email)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=250, w=230, h=48,
    )
    add_cell(
        r, "s_room",
        "Display Assigned Room Number,\nRoom Type & Monthly Rental Amount",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=322, w=230, h=48,
    )
    add_cell(
        r, "s_cotenants",
        "Display Active Co-Tenants in Unit\n(Names & Contact Details)",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=394, w=230, h=48,
    )
    add_cell(
        r, "s_links",
        "Display Quick Links for Monthly\nRent Payment Submission",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=464, w=230, h=46,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=532, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=566, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_active")
    add_cell(r, "e3", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_active", target="s_empty")
    add_cell(r, "e4", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_empty", target="wp_end", points=[(920, 146), (920, 574)])
    add_cell(r, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_active", target="s_retrieve")
    add_cell(r, "e6", "", S_EDGE, parent="frame", edge=True, source="s_retrieve", target="s_prop")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_prop", target="s_room")
    add_cell(r, "e8", "", S_EDGE, parent="frame", edge=True, source="s_room", target="s_cotenants")
    add_cell(r, "e9", "", S_EDGE, parent="frame", edge=True, source="s_cotenants", target="s_links")
    add_cell(r, "e10", "", S_EDGE + "exitX=0;exitY=0.5;entryX=1;entryY=0.5;", parent="frame", edge=True, source="s_links", target="a_review")
    add_cell(r, "e11", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="a_review", target="wp_end", points=[(185, 574)])
    add_cell(r, "e12", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD018_View_Accommodation.drawio"


def main(out_dir="docs/diagrams/AD"):
    builders = [
        build_ad014,
        build_ad015,
        build_ad016,
        build_ad017,
        build_ad018,
    ]
    for fn in builders:
        mx, fname = fn()
        validate_all_pages(mx, fname)
        out_path = write_drawio(mx, fname, out_dir=out_dir)
        print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
