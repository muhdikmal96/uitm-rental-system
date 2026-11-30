"""Generate AD019-AD020 Business Activity Diagrams (.drawio) for BAD-BATCH-05.
Reuses core helpers and styles from scripts/generate_ad_batch1.py and
multi-page helpers/validators from scripts/generate_ad_batch2.py.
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


def build_ad019():
    """UC019 Submit Rent Receipt (Student)."""
    mx, r = new_diagram(
        "ad019-submit-rent-receipt",
        "AD019 Submit Rent Receipt",
        "AD019: Submit Rent Receipt",
        "Submit Rent Receipt",
        "Student",
        1012,
        924,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to Rent Payment\nSection on Student Portal",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=48,
    )
    add_cell(
        r, "a_select",
        "Select Scheduled Billing Month &\nEnter Payment Reference Number",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=166, w=250, h=48,
    )
    add_cell(
        r, "a_upload",
        "Upload Bank Transfer Receipt\n(PDF/JPEG/PNG <= 5 MB) & Submit",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=364, w=250, h=52,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_cycles",
        "Display Pre-Scheduled Billing Cycles,\nMonthly Rent Due & Submission Form",
        S_ACT, parent="lane_sys", vertex=True, x=40, y=88, w=240, h=52,
    )
    add_cell(
        r, "s_capture",
        "Capture Payment Details &\nSelect Target Cycle Record",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=48,
    )
    add_cell(
        r, "d_not_paid",
        "Cycle Not Already\nMarked as Paid?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=244, w=150, h=76,
    )
    add_cell(
        r, "s_err_paid",
        "Alert: 'Payment for this month\nis already verified.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=257, w=225, h=50,
    )
    add_cell(
        r, "d_valid",
        "Valid Receipt Attached\n(PDF/JPEG/PNG <= 5 MB)?",
        S_DEC, parent="lane_sys", vertex=True, x=70, y=349, w=180, h=82,
    )
    add_cell(
        r, "s_err_receipt",
        "Alert: 'Payment receipt file\nis required.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=365, w=225, h=50,
    )
    add_cell(
        r, "s_store",
        "Store Uploaded Receipt in\nSecure Payment Storage",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=462, w=230, h=46,
    )
    add_cell(
        r, "s_upd_status",
        "Update Cycle Record with Slip &\nPending Verification Status",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=534, w=230, h=48,
    )
    add_cell(
        r, "s_notify",
        "Dispatch Rent Receipt Audit\nNotification to Landlord",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=608, w=230, h=46,
    )
    add_cell(
        r, "s_confirm",
        "Display: 'Monthly rent slip submitted\nsuccessfully. Awaiting landlord\nverification.'",
        S_ACT, parent="lane_sys", vertex=True, x=45, y=680, w=230, h=54,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=792, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=826, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_cycles")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_cycles", target="a_select", points=[(530, 184), (185, 184)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_capture")
    add_cell(r, "e5", "", S_EDGE, parent="frame", edge=True, source="s_capture", target="d_not_paid")

    # E2.1: Already paid
    add_cell(r, "e6", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_not_paid", target="s_err_paid")
    add_cell(r, "e7", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_paid", target="wp_end", points=[(920, 314), (920, 834)])

    # Step 3: Upload and validate receipt
    add_cell(r, "e8", "Yes", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_not_paid", target="a_upload", points=[(530, 366), (185, 366)])
    add_cell(r, "e9", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_upload", target="d_valid")

    # E3.1: Missing or invalid receipt
    add_cell(r, "e10", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_valid", target="s_err_receipt")
    add_cell(r, "e11", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_receipt", target="wp_end", points=[(920, 422), (920, 834)])

    # Normal: Store, update Pending Verification, notify Landlord, confirm
    add_cell(r, "e12", "Yes", S_EDGE, parent="frame", edge=True, source="d_valid", target="s_store")
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="s_store", target="s_upd_status")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_upd_status", target="s_notify")
    add_cell(r, "e15", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD019_Submit_Rent_Receipt.drawio"


def build_ad020():
    """UC020 Manage Rent Ledger (4-page Draw.io file: UC020.1..UC020.4)."""
    # Page 1: UC020.1 View Rent Ledger
    mx, r1 = new_diagram(
        "uc020-1-view-rent-ledger", "AD020.1: View Rent Ledger",
        "AD020.1: View Rent Ledger", "View Rent Ledger (UC020.1)",
        "Landlord", 732, 644,
    )
    add_cell(r1, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(r1, "a_nav", "Navigate to Rent Ledger Section\nof an Owned Property", S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=48)
    add_cell(r1, "a_select", "Select an Active\nStudent Tenancy", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=46)
    add_cell(r1, "a_inspect", "Inspect Monthly Billing Schedule,\nStatus Badges & Balances (Read-Only)", S_ACT, parent="lane_actor", vertex=True, x=60, y=432, w=250, h=48)

    add_cell(r1, "s_tenancies", "Retrieve Active Tenancies for\nLandlord's Owned Properties", S_ACT, parent="lane_sys", vertex=True, x=45, y=90, w=230, h=48)
    add_cell(r1, "s_fetch", "Retrieve Pre-Generated Monthly\nRental Schedules for Tenancy", S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=48)
    add_cell(r1, "d_cycles", "Pre-Generated Billing\nCycles Exist?", S_DEC, parent="lane_sys", vertex=True, x=72, y=242, w=176, h=80)
    add_cell(r1, "s_err_missing", "Display Warning: 'Billing cycles\nnot initialized for this tenancy.'", S_ACT, parent="lane_sys", vertex=True, x=305, y=257, w=225, h=50)
    add_cell(r1, "s_display", "Display 6/12-Month Schedule (Billing Month,\nDue Date, Amount Due, Status Badge, Slip Link)", S_ACT, parent="lane_sys", vertex=True, x=35, y=350, w=250, h=54)

    add_cell(r1, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=512, w=20, h=20)
    add_cell(r1, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=546, w=32, h=32)

    add_cell(r1, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r1, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_tenancies")
    add_cell(r1, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_tenancies", target="a_select", points=[(530, 184), (185, 184)])
    add_cell(r1, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_fetch")
    add_cell(r1, "e5", "", S_EDGE, parent="frame", edge=True, source="s_fetch", target="d_cycles")
    add_cell(r1, "e6", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_cycles", target="s_err_missing")
    add_cell(r1, "e7", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_missing", target="wp_end", points=[(920, 314), (920, 554)])
    add_cell(r1, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_cycles", target="s_display")
    add_cell(r1, "e9", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_display", target="a_inspect", points=[(530, 450), (185, 450)])
    add_cell(r1, "e10", "", S_LINE + "exitX=0.5;exitY=1;", parent="frame", edge=True, source="a_inspect", target="wp_end", points=[(185, 554)])
    add_cell(r1, "e11", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 3: UC020.2 Verify Rent Receipt
    r2 = new_page_into(
        mx, "uc020-2-verify-rent-receipt", "AD020.2: Verify Rent Receipt",
        "AD020.2: Verify Rent Receipt", "Verify Rent Receipt (UC020.2)",
        "Landlord", 1286, 1198,
    )
    add_cell(r2, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(r2, "a_nav", "Open Rent Ledger & Select\nPending Cycle with Uploaded Slip", S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=48)
    add_cell(r2, "a_audit", "Audit Uploaded Slip Image,\nPayment Date & Transfer Amount", S_ACT, parent="lane_actor", vertex=True, x=60, y=254, w=250, h=48)
    add_cell(r2, "d_verify", "Verify Payment\nReceipt?", S_DEC, parent="lane_actor", vertex=True, x=110, y=332, w=150, h=74)
    add_cell(r2, "a_reject", "Select 'Reject Slip', Enter Reason\n(<=500 chars) & Confirm", S_ACT, parent="lane_actor", vertex=True, x=70, y=436, w=230, h=48)
    add_cell(r2, "a_verify", "Select 'Verify Payment',\nOptional Notes & Confirm", S_ACT, parent="lane_actor", vertex=True, x=70, y=740, w=230, h=48)

    add_cell(r2, "d_owner", "Cycle Owned by\nLandlord's Property?", S_DEC, parent="lane_sys", vertex=True, x=85, y=76, w=150, h=76)
    add_cell(r2, "s_err_403", "Deny Action:\nHTTP 403 Forbidden", S_ACT, parent="lane_sys", vertex=True, x=305, y=89, w=225, h=50)
    add_cell(r2, "s_modal", "Display Uploaded Receipt Slip Image\n& Payment Audit Modal", S_ACT, parent="lane_sys", vertex=True, x=45, y=182, w=230, h=48)
    add_cell(r2, "s_enable", "Enable Verification Action\nControls (Verify / Reject Slip)", S_ACT, parent="lane_sys", vertex=True, x=45, y=254, w=230, h=48)

    add_cell(r2, "d_reason", "Rejection Reason\nNon-Empty (<=500)?", S_DEC, parent="lane_sys", vertex=True, x=80, y=422, w=160, h=76)
    add_cell(r2, "s_err_reason", "Display Validation: 'The rejection\nreason field is required.'", S_ACT, parent="lane_sys", vertex=True, x=305, y=435, w=225, h=50)
    add_cell(r2, "s_upd_unpaid", "Update Cycle to 'unpaid', Clear\nTimestamp & Save Reason in Notes", S_ACT, parent="lane_sys", vertex=True, x=45, y=528, w=230, h=48)
    add_cell(r2, "s_notify_rej", "Notify Student of Rejection with\nReason to Resubmit Rent Receipt", S_ACT, parent="lane_sys", vertex=True, x=45, y=600, w=230, h=48)
    add_cell(r2, "s_confirm_rej", "Display: 'Payment slip rejected\nand student has been notified.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=672, w=230, h=48)

    add_cell(r2, "s_upd_paid", "Update Cycle Status to 'paid' &\nRecord Verification Timestamp", S_ACT, parent="lane_sys", vertex=True, x=45, y=740, w=230, h=48)
    add_cell(r2, "s_notes", "Save Optional Landlord Notes\n(If Provided)", S_ACT, parent="lane_sys", vertex=True, x=45, y=812, w=230, h=46)
    add_cell(r2, "s_notify_paid", "Dispatch Payment Verification\nNotification to Student", S_ACT, parent="lane_sys", vertex=True, x=45, y=882, w=230, h=48)
    add_cell(r2, "s_confirm_paid", "Display: 'Rent payment for [month] has\nbeen verified and marked as PAID.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=954, w=230, h=54)

    add_cell(r2, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=1066, w=20, h=20)
    add_cell(r2, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=1100, w=32, h=32)

    add_cell(r2, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r2, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="d_owner")
    add_cell(r2, "e3", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_owner", target="s_err_403")
    add_cell(r2, "e4", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_403", target="wp_end", points=[(920, 146), (920, 1108)])
    add_cell(r2, "e5", "Yes", S_EDGE, parent="frame", edge=True, source="d_owner", target="s_modal")
    add_cell(r2, "e6", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_audit", points=[(530, 274), (185, 274)])
    add_cell(r2, "e7", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_audit", target="s_enable")
    add_cell(r2, "e8", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_enable", target="d_verify", points=[(530, 349), (185, 349)])

    # A1: Reject Slip
    add_cell(r2, "e9", "No", S_EDGE, parent="frame", edge=True, source="d_verify", target="a_reject")
    add_cell(r2, "e10", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_reject", target="d_reason")
    add_cell(r2, "e11", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_reason", target="s_err_reason")
    add_cell(r2, "e12", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_reason", target="wp_end", points=[(920, 492), (920, 1108)])
    add_cell(r2, "e13", "Yes", S_EDGE, parent="frame", edge=True, source="d_reason", target="s_upd_unpaid")
    add_cell(r2, "e14", "", S_EDGE, parent="frame", edge=True, source="s_upd_unpaid", target="s_notify_rej")
    add_cell(r2, "e15", "", S_EDGE, parent="frame", edge=True, source="s_notify_rej", target="s_confirm_rej")
    add_cell(r2, "e16", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_confirm_rej", target="wp_end", points=[(920, 728), (920, 1108)])

    # Normal: Verify Payment
    add_cell(r2, "e17", "Yes", S_EDGE + "exitX=0;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_verify", target="a_verify", points=[(42, 401), (42, 796)])
    add_cell(r2, "e18", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_verify", target="s_upd_paid")
    add_cell(r2, "e19", "", S_EDGE, parent="frame", edge=True, source="s_upd_paid", target="s_notes")
    add_cell(r2, "e20", "", S_EDGE, parent="frame", edge=True, source="s_notes", target="s_notify_paid")
    add_cell(r2, "e21", "", S_EDGE, parent="frame", edge=True, source="s_notify_paid", target="s_confirm_paid")
    add_cell(r2, "e22", "", S_LINE, parent="frame", edge=True, source="s_confirm_paid", target="wp_end")
    add_cell(r2, "e23", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 4: UC020.3 Record Rent Payment
    r3 = new_page_into(
        mx, "uc020-3-record-rent-payment", "AD020.3: Record Rent Payment",
        "AD020.3: Record Rent Payment", "Record Rent Payment (UC020.3)",
        "Landlord", 948, 860,
    )
    add_cell(r3, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(r3, "a_nav", "Open Rent Ledger for\nan Active Tenancy", S_ACT, parent="lane_actor", vertex=True, x=70, y=90, w=230, h=48)
    add_cell(r3, "a_click", "Click 'Record Manual Payment'\non an Unpaid/Pending Cycle", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=48)
    add_cell(r3, "a_confirm", "Enter Payment Notes &\nConfirm Recording", S_ACT, parent="lane_actor", vertex=True, x=70, y=242, w=230, h=48)

    add_cell(r3, "s_schedule", "Display Monthly\nBilling Schedule", S_ACT, parent="lane_sys", vertex=True, x=45, y=90, w=230, h=48)
    add_cell(r3, "s_modal", "Display Manual\nPayment Modal", S_ACT, parent="lane_sys", vertex=True, x=45, y=166, w=230, h=48)
    add_cell(r3, "d_exists", "Pre-Generated Cycle Row\nExists for Month?", S_DEC, parent="lane_sys", vertex=True, x=72, y=228, w=176, h=76)
    add_cell(r3, "s_err_missing", "Display Missing Active Billing\nCycle Error for Specified Month", S_ACT, parent="lane_sys", vertex=True, x=305, y=241, w=225, h=50)
    add_cell(r3, "d_not_paid", "Target Cycle Not\nAlready Paid?", S_DEC, parent="lane_sys", vertex=True, x=85, y=332, w=150, h=76)
    add_cell(r3, "s_err_paid", "Display Notice: 'Rent for [month] has\nalready been recorded as paid.'", S_ACT, parent="lane_sys", vertex=True, x=305, y=345, w=225, h=50)
    add_cell(r3, "s_upd_paid", "Update Cycle to 'paid', Method: Direct\nBank Transfer / Cash, Timestamp & Notes", S_ACT, parent="lane_sys", vertex=True, x=45, y=436, w=230, h=52)
    add_cell(r3, "s_balance", "Refresh Tenant Outstanding\nLedger Balance", S_ACT, parent="lane_sys", vertex=True, x=45, y=512, w=230, h=46)
    add_cell(r3, "s_notify", "Dispatch Payment Verification\nNotification to Student", S_ACT, parent="lane_sys", vertex=True, x=45, y=582, w=230, h=48)
    add_cell(r3, "s_confirm", "Display: 'Tenant marked as PAID\nfor [month] successfully.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=654, w=230, h=48)

    add_cell(r3, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=728, w=20, h=20)
    add_cell(r3, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=762, w=32, h=32)

    add_cell(r3, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r3, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_schedule")
    add_cell(r3, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_schedule", target="a_click", points=[(530, 184), (185, 184)])
    add_cell(r3, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_click", target="s_modal")
    add_cell(r3, "e5", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_modal", target="a_confirm", points=[(530, 260), (185, 260)])
    add_cell(r3, "e6", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_confirm", target="d_exists")
    add_cell(r3, "e7", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_exists", target="s_err_missing")
    add_cell(r3, "e8", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_missing", target="wp_end", points=[(920, 298), (920, 770)])
    add_cell(r3, "e9", "Yes", S_EDGE, parent="frame", edge=True, source="d_exists", target="d_not_paid")
    add_cell(r3, "e10", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_not_paid", target="s_err_paid")
    add_cell(r3, "e11", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_paid", target="wp_end", points=[(920, 402), (920, 770)])
    add_cell(r3, "e12", "Yes", S_EDGE, parent="frame", edge=True, source="d_not_paid", target="s_upd_paid")
    add_cell(r3, "e13", "", S_EDGE, parent="frame", edge=True, source="s_upd_paid", target="s_balance")
    add_cell(r3, "e14", "", S_EDGE, parent="frame", edge=True, source="s_balance", target="s_notify")
    add_cell(r3, "e15", "", S_EDGE, parent="frame", edge=True, source="s_notify", target="s_confirm")
    add_cell(r3, "e16", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r3, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    # Page 5: UC020.4 Revert Payment Status
    r4 = new_page_into(
        mx, "uc020-4-revert-payment-status", "AD020.4: Revert Payment Status",
        "AD020.4: Revert Payment Status", "Revert Payment Status (UC020.4)",
        "Landlord", 694, 606,
    )
    add_cell(r4, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(r4, "a_nav", "Navigate to Rent Ledger", S_ACT, parent="lane_actor", vertex=True, x=70, y=90, w=230, h=44)
    add_cell(r4, "a_revert", "Select a Verified Paid Cycle\n& Click 'Revert Status'", S_ACT, parent="lane_actor", vertex=True, x=70, y=166, w=230, h=48)

    add_cell(r4, "s_schedule", "Display Billing Schedule\n(Verified Paid Cycles)", S_ACT, parent="lane_sys", vertex=True, x=45, y=88, w=230, h=48)
    add_cell(r4, "d_owner", "Cycle Owned by\nLandlord's Property?", S_DEC, parent="lane_sys", vertex=True, x=85, y=152, w=150, h=76)
    add_cell(r4, "s_err_403", "Deny Action:\nHTTP 403 Forbidden", S_ACT, parent="lane_sys", vertex=True, x=305, y=165, w=225, h=50)
    add_cell(r4, "s_reset", "Mark the Cycle as Unpaid and\nClear the Verification Time", S_ACT, parent="lane_sys", vertex=True, x=45, y=256, w=230, h=48)
    add_cell(r4, "s_recalc", "Recalculate Outstanding\nLedger Balance", S_ACT, parent="lane_sys", vertex=True, x=45, y=328, w=230, h=46)
    add_cell(r4, "s_confirm", "Display: 'Rent status for [month] has\nbeen reset to UNPAID.'", S_ACT, parent="lane_sys", vertex=True, x=45, y=398, w=230, h=48)

    add_cell(r4, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=474, w=20, h=20)
    add_cell(r4, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=508, w=32, h=32)

    add_cell(r4, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r4, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_schedule")
    add_cell(r4, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_schedule", target="a_revert", points=[(530, 184), (185, 184)])
    add_cell(r4, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_revert", target="d_owner")
    add_cell(r4, "e5", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_owner", target="s_err_403")
    add_cell(r4, "e6", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_403", target="wp_end", points=[(920, 222), (920, 516)])
    add_cell(r4, "e7", "Yes", S_EDGE, parent="frame", edge=True, source="d_owner", target="s_reset")
    add_cell(r4, "e8", "", S_EDGE, parent="frame", edge=True, source="s_reset", target="s_recalc")
    add_cell(r4, "e9", "", S_EDGE, parent="frame", edge=True, source="s_recalc", target="s_confirm")
    add_cell(r4, "e10", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r4, "e11", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD020_Manage_Rent_Ledger.drawio"


def main(out_dir="docs/diagrams/AD"):
    builders = [
        build_ad019,
        build_ad020,
    ]
    for fn in builders:
        mx, fname = fn()
        validate_all_pages(mx, fname)
        out_path = write_drawio(mx, fname, out_dir=out_dir)
        print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
