"""Generate SSD019-SSD023 System Sequence Diagrams (.drawio) matching Pyxis/DSMS & §4.2."""

from pathlib import Path
import re
import xml.etree.ElementTree as ET


# Shared layout & typography constants matching ratified SSD001-SSD018 baseline
STEP = 66
SELF_H = 22
SELF_ENTRY_MSG = 20   # horizontal request -> right-facing :System self-call top
SELF_STEP = 66        # self-call top -> next message start (>= 65 px)
FRAG_HDR_CLEAR = 48   # 22px umlFrame tab + 26px clearance (>= 25 px)
DIV_GUARD_GAP = 26    # >= 25 px below divider
GUARD_TO_MSG = 38     # guard y -> 1-line horizontal message y
GUARD_TO_MSG_2L = 56  # guard y -> 2-line horizontal message y
GUARD_TO_SELF = 10    # left-side guard y -> right-facing self-call top (>= 10 px)
AFTER_MSG_PAD = 15
AFTER_SELF_PAD = 14
CLOSE_GAP = 10

S_TITLE = (
    "text;html=1;align=center;verticalAlign=middle;resizable=0;points=[];"
    "autosize=1;strokeColor=none;fillColor=none;fontSize=17;fontStyle=1;"
    "fontFamily=Arial;fontColor=#000000;"
)
S_ACTOR_ICON = (
    "shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;"
    "fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.4;"
)
S_ACTOR_HDR = (
    "rounded=0;whiteSpace=wrap;html=0;align=center;verticalAlign=middle;"
    "fillColor=none;strokeColor=none;fontSize=13;fontStyle=1;"
    "fontFamily=Arial;fontColor=#000000;"
)
S_SYS = (
    "rounded=0;whiteSpace=wrap;html=0;fillColor=#FFFFFF;strokeColor=#000000;"
    "strokeWidth=1.4;fontSize=13;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
)
S_LIFE = "endArrow=none;dashed=1;html=1;strokeColor=#000000;strokeWidth=1.2;dashPattern=6 6;"
S_REQ = (
    "html=0;verticalAlign=bottom;endArrow=classic;endFill=1;strokeColor=#000000;"
    "strokeWidth=1.2;fontSize=13;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
)
S_SELF = (
    "html=0;align=left;verticalAlign=middle;labelPosition=right;verticalLabelPosition=middle;"
    "endArrow=classic;endFill=1;strokeColor=#000000;strokeWidth=1.2;"
    "fontSize=13;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
)
S_RET = (
    "html=0;verticalAlign=bottom;endArrow=open;endFill=0;dashed=1;dashPattern=6 4;"
    "strokeColor=#000000;strokeWidth=1.2;fontSize=13;fontFamily=Arial;fontColor=#000000;"
    "labelBackgroundColor=#FFFFFF;"
)
S_FRAG = (
    "shape=umlFrame;whiteSpace=wrap;html=1;pointerEvents=0;recursiveResize=0;"
    "container=0;collapsible=0;width=48;height=22;fillColor=none;strokeColor=#000000;"
    "strokeWidth=1.2;fontSize=11;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
)
S_GUARD = (
    "text;html=0;align=left;verticalAlign=middle;resizable=0;points=[];"
    "autosize=1;strokeColor=none;fillColor=#FFFFFF;fontSize=11;fontStyle=1;"
    "fontFamily=Arial;fontColor=#000000;"
)
S_DIV = "endArrow=none;dashed=1;html=1;dashPattern=6 6;strokeColor=#000000;strokeWidth=1.1;"


def wrap_self_call(text: str) -> str:
    """Wrap >= 45-char 1-line :System self-calls onto 2 lines at a natural boundary."""
    if "\n" in text or len(text) < 45:
        return text
    n = len(text)
    candidates = []

    def add_cand(l1, l2, priority):
        l1s = l1.rstrip()
        l2s = l2.lstrip()
        if not l1s or not l2s:
            return
        max_len = max(len(l1s), len(l2s))
        over = max(0, max_len - 46)
        balance = abs(len(l1s) - len(l2s))
        candidates.append((over > 0, priority if over == 0 else 0, over, max_len, balance, f"{l1s}\n{l2s}"))

    for m in re.finditer(r",\s+", text):
        add_cand(text[:m.start() + 1], text[m.end():], 0)
    paren = text.find("(")
    if paren != -1 and paren + 1 < n - 1:
        add_cand(text[:paren + 1], text[paren + 1:], 1)
    end_name = paren if paren != -1 else n
    for i in range(4, end_name - 3):
        if text[i - 1].islower() and text[i].isupper():
            add_cand(text[:i], text[i:], 2)
    for m in re.finditer(r"\s+", text):
        add_cand(text[:m.start()], text[m.end():], 3)

    if not candidates:
        return text
    candidates.sort(key=lambda x: x[:5])
    return candidates[0][5]


def add_cell(
    root,
    cell_id,
    value="",
    style="",
    parent="1",
    vertex=False,
    edge=False,
    source=None,
    target=None,
    x=0,
    y=0,
    w=0,
    h=0,
    points=None,
    x0=None,
    y0=None,
    x1=None,
    y1=None,
    offset_x=None,
    offset_y=None,
):
    """Create and append an mxCell vertex or edge to the Draw.io graph root."""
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
        ET.SubElement(
            cell,
            "mxGeometry",
            {"x": str(x), "y": str(y), "width": str(w), "height": str(h), "as": "geometry"},
        )
    elif edge:
        geom = ET.SubElement(cell, "mxGeometry", {"relative": "1", "as": "geometry"})
        if x0 is not None and y0 is not None:
            ET.SubElement(geom, "mxPoint", {"x": str(x0), "y": str(y0), "as": "sourcePoint"})
        if x1 is not None and y1 is not None:
            ET.SubElement(geom, "mxPoint", {"x": str(x1), "y": str(y1), "as": "targetPoint"})
        if points:
            arr = ET.SubElement(geom, "Array", {"as": "points"})
            for px, py in points:
                ET.SubElement(arr, "mxPoint", {"x": str(px), "y": str(py)})
        if offset_x is not None or offset_y is not None:
            ET.SubElement(
                geom,
                "mxPoint",
                {
                    "x": str(offset_x if offset_x is not None else 0),
                    "y": str(offset_y if offset_y is not None else 0),
                    "as": "offset",
                },
            )
    return cell


class SsdBuilder:
    """Helper to assemble a 2-lifeline (Actor | :System) Draw.io SSD page."""

    def __init__(self, diag_id, title, page_w, cx_act, actor_label, cx_sy):
        """Initialize participant geometry and empty diagram collections."""
        self.diag_id = diag_id
        self.title = title
        self.page_w = page_w
        self.cx_act = cx_act
        self.actor_label = actor_label
        self.cx_sy = cx_sy
        self.frames = []
        self.frame_heights = {}
        self.items = []

    def open_frag(self, fid, label, x, y, w, guard_id, guard_text, guard_w, to_self=False, extra_guard_h=0, to_2line=False):
        """Record an enclosing umlFrame and its top guard, returning next arrow y."""
        self.frames.append((fid, label, x, y, w))
        gy = y + FRAG_HDR_CLEAR
        gh = 20 + extra_guard_h
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w, gh))
        gap = GUARD_TO_SELF if to_self else (GUARD_TO_MSG_2L if to_2line else GUARD_TO_MSG)
        return gy + extra_guard_h + gap

    def add_divider(self, did, x, y, w, guard_id, guard_text, guard_w, to_self=False, extra_guard_h=0, to_2line=False):
        """Record an operand divider and its guard, returning next arrow y."""
        self.items.append(("div", did, x, y, x + w))
        gy = y + DIV_GUARD_GAP
        gh = 20 + extra_guard_h
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w, gh))
        gap = GUARD_TO_SELF if to_self else (GUARD_TO_MSG_2L if to_2line else GUARD_TO_MSG)
        return gy + extra_guard_h + gap

    def msg(self, mid, text, style, x0, x1, y):
        """Append a horizontal message between two lifelines at vertical coordinate y."""
        self.items.append(("msg", mid, text, style, x0, y, x1, y))

    def self_call(self, mid, text, y):
        """Append a right-facing :System self-call starting at vertical coordinate y."""
        self.items.append(("self", mid, wrap_self_call(text), self.cx_sy, y, self.cx_sy, y + SELF_H))

    def close_frag(self, fid, fy, end_y):
        """Store computed frame height from its opening y and closing y."""
        self.frame_heights[fid] = end_y - fy

    def to_diagram(self, y_bot):
        """Build and return the <diagram> Element for this SSD page."""
        page_h = y_bot + 24
        actor_icon_w, actor_icon_h, actor_icon_y = 34, 54, 48
        actor_hdr_w, actor_hdr_h, actor_hdr_y = 200, 26, 104
        sys_w, sys_h, sys_y = 190, 44, 62
        life_top_act = 134
        life_top_sy = 106

        diagram = ET.Element("diagram", {"id": self.diag_id, "name": self.title})
        model = ET.SubElement(
            diagram,
            "mxGraphModel",
            {
                "dx": str(self.page_w + 20),
                "dy": str(page_h + 60),
                "grid": "1",
                "gridSize": "10",
                "guides": "1",
                "tooltips": "1",
                "connect": "1",
                "arrows": "1",
                "fold": "1",
                "page": "1",
                "pageScale": "1",
                "pageWidth": str(self.page_w),
                "pageHeight": str(page_h),
                "math": "0",
                "shadow": "0",
                "background": "#FFFFFF",
            },
        )
        root = ET.SubElement(model, "root")
        ET.SubElement(root, "mxCell", {"id": "0"})
        ET.SubElement(root, "mxCell", {"id": "1", "parent": "0"})

        title_w = 460
        add_cell(
            root,
            "title",
            self.title,
            S_TITLE,
            vertex=True,
            x=(self.page_w - title_w) // 2,
            y=14,
            w=title_w,
            h=30,
        )

        add_cell(
            root,
            "h_act_icon",
            "",
            S_ACTOR_ICON,
            vertex=True,
            x=self.cx_act - actor_icon_w // 2,
            y=actor_icon_y,
            w=actor_icon_w,
            h=actor_icon_h,
        )
        add_cell(
            root,
            "h_act",
            self.actor_label,
            S_ACTOR_HDR,
            vertex=True,
            x=self.cx_act - actor_hdr_w // 2,
            y=actor_hdr_y,
            w=actor_hdr_w,
            h=actor_hdr_h,
        )
        add_cell(
            root,
            "h_sy",
            ":System",
            S_SYS,
            vertex=True,
            x=self.cx_sy - sys_w // 2,
            y=sys_y,
            w=sys_w,
            h=sys_h,
        )

        for fid, label, x, y, w in self.frames:
            add_cell(
                root,
                fid,
                label,
                S_FRAG,
                vertex=True,
                x=x,
                y=y,
                w=w,
                h=self.frame_heights[fid],
            )

        add_cell(root, "l_act", "", S_LIFE, edge=True, x0=self.cx_act, y0=life_top_act, x1=self.cx_act, y1=y_bot)
        add_cell(root, "l_sy", "", S_LIFE, edge=True, x0=self.cx_sy, y0=life_top_sy, x1=self.cx_sy, y1=y_bot)

        for item in self.items:
            kind = item[0]
            if kind == "guard":
                _, gid, text, gx, gy, gw, gh = item
                add_cell(root, gid, text, S_GUARD, vertex=True, x=gx, y=gy, w=gw, h=gh)
            elif kind == "div":
                _, did, dx0, dy, dx1 = item
                add_cell(root, did, "", S_DIV, edge=True, x0=dx0, y0=dy, x1=dx1, y1=dy)
            elif kind == "msg":
                _, mid, text, style, x0, y0, x1, y1 = item
                add_cell(root, mid, text, style, edge=True, x0=x0, y0=y0, x1=x1, y1=y1)
            elif kind == "self":
                _, mid, text, sx, sy0, _, sy1 = item
                add_cell(
                    root,
                    mid,
                    text,
                    S_SELF,
                    edge=True,
                    x0=sx,
                    y0=sy0,
                    x1=sx,
                    y1=sy1,
                    points=[(sx + 38, sy0), (sx + 38, sy1)],
                    offset_x=10,
                )
        return diagram


def wrap_mxfile(diagrams):
    """Wrap one or more <diagram> elements in a standard uncompressed <mxfile>."""
    mxfile = ET.Element(
        "mxfile",
        {
            "host": "Electron",
            "modified": "2026-11-29T00:00:00.000Z",
            "agent": "Pyxis-SSD-Generator",
            "version": "24.7.17",
            "type": "device",
        },
    )
    for diag in diagrams:
        mxfile.append(diag)
    ET.indent(mxfile, space="  ")
    return '<?xml version="1.0" encoding="UTF-8"?>\n' + ET.tostring(mxfile, encoding="unicode") + "\n"


def build_ssd019():
    """Build SSD019: Submit Rent Receipt matching SRS §3.2.19 and AD019."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD019", "SSD019: Submit Rent Receipt", page_w, cx_act, "Student", cx_sy)
    y = 176
    b.msg("m1", "openRentPaymentSection()", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayPreScheduledBillingCycles(cycles, monthlyRentDue, submissionForm)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m3", "selectBillingMonthAndEnterReference(billingMonth, referenceNumber)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "captureDetailsAndVerifyCycleNotPaid(billingMonth, referenceNumber)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_paid", "alt", 40, f1_y, 1020, "g_paid", "[payment already verified for billing cycle]", 280)
    b.msg("m5", "displayDuplicateSubmissionAlert('Payment for this month is already verified.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_paid", 40, y, 1020, "g_unpaid", "[billing cycle not marked as Paid]", 240)
    b.msg("m6", "uploadBankTransferReceipt(receiptFile)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m7", "validateReceiptFormatAndSize(receiptFile, 'PDF/JPEG/PNG', '5 MB')", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag("f_receipt", "alt", 56, f2_y, 988, "g_rec_bad", "[receipt file missing or invalid]", 220)
    b.msg("m8", "displayMissingOrInvalidReceiptAlert('Payment receipt file is required.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_receipt", 56, y, 988, "g_rec_ok", "[valid receipt attached (PDF/JPEG/PNG <= 5 MB)]", 310, to_self=True)
    b.self_call("m9", "storeReceiptInSecurePaymentStorage(receiptFile)", y)
    y += SELF_STEP
    b.msg("m10", "submitPaymentSlip(billingMonth)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m11", "updateCycleWithSlipAndPendingVerification(billingMonth, receiptId)", y)
    y += SELF_STEP
    b.self_call("m12", "dispatchAuditNotificationToLandlord(landlordId, cycleId)", y)
    y += SELF_STEP
    b.msg("m13", "displaySubmissionConfirmation('Monthly rent slip submitted successfully.\nAwaiting landlord verification.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_receipt", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_paid", f1_y, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


def build_ssd020_1():
    """Build SSD020.1: View Rent Ledger matching SRS §3.2.20.1 and AD020.1."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD020_1", "SSD020.1: View Rent Ledger", page_w, cx_act, "Landlord", cx_sy)
    y = 176
    b.msg("m1", "openRentLedgerSection(propertyId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveActiveTenanciesForOwnedProperties(landlordId)", y)
    y += SELF_STEP
    b.msg("m3", "displayActiveStudentTenancies(tenancies)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m4", "selectActiveStudentTenancy(tenancyId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m5", "retrievePreGeneratedMonthlySchedules(tenancyId)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_cycles", "alt", 40, fy, 1020, "g_missing", "[no pre-generated billing cycles exist]", 260)
    b.msg("m6", "displayMissingScheduleWarning('Billing cycles not initialized for this tenancy.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_cycles", 40, y, 1020, "g_exists", "[pre-generated billing cycles exist]", 240, to_2line=True)
    b.msg("m7", "displayMonthlyBillingSchedule(billingMonth, dueDate, amountDue,\nstatusBadge, receiptSlipLink, balances)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_cycles", fy, y)
    return wrap_mxfile_diagram_only(b.to_diagram(y + 40))


def wrap_mxfile_diagram_only(diag):
    """Return a <diagram> Element directly (helper for multi-page SSD020)."""
    return diag


def build_ssd020_2():
    """Build SSD020.2: Verify Rent Receipt matching SRS §3.2.20.2 and AD020.2."""
    cx_act, cx_sy, page_w = 165, 675, 1120
    b = SsdBuilder("SSD020_2", "SSD020.2: Verify Rent Receipt", page_w, cx_act, "Landlord", cx_sy)
    y = 176
    b.msg("m1", "selectPendingBillingCycleWithReceipt(cycleId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyCycleOwnedByLandlordProperty(landlordId, cycleId)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_owner", "alt", 40, f1_y, 1040, "g_unauth", "[cycle not owned by landlord property]", 260)
    b.msg("m3", "denyUnauthorizedAction('HTTP 403 Forbidden')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_owner", 40, y, 1040, "g_owner", "[cycle owned by landlord property]", 240, to_2line=True)
    b.msg("m4", "displayReceiptSlipImageAndAuditControls(receiptImage, paymentDate,\ntransferAmount, verifyAndRejectActions)", S_RET, cx_sy, cx_act, y)
    y += STEP

    f2_y = y
    y = b.open_frag("f_decision", "alt", 56, f2_y, 1008, "g_reject", "[landlord selects Reject Slip]", 220)
    b.msg("m5", "rejectPaymentSlip(cycleId, rejectionReason)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateRejectionReasonRequired(rejectionReason, max500Chars)", y)
    y += SELF_STEP

    f3_y = y
    y = b.open_frag("f_reason", "alt", 72, f3_y, 976, "g_reason_empty", "[rejection reason missing]", 200)
    b.msg("m7", "displayMissingReasonError('The rejection reason field is required.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_reason", 72, y, 976, "g_reason_ok", "[rejection reason provided (<= 500 chars)]", 290, to_self=True)
    b.self_call("m8", "resetCycleToUnpaidClearTimestampAndSaveNotes(cycleId, rejectionReason)", y)
    y += SELF_STEP
    b.self_call("m9", "dispatchRejectionNotificationToStudent(studentId, cycleId, rejectionReason)", y)
    y += SELF_STEP
    b.msg("m10", "displayRejectionConfirmation('Payment slip rejected and student has been notified.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP
    b.close_frag("f_reason", f3_y, y)
    y += CLOSE_GAP

    y = b.add_divider("d_decision", 56, y, 1008, "g_verify", "[landlord selects Verify Payment]", 230)
    b.msg("m11", "confirmVerifyPayment(cycleId, optionalNotes)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m12", "updateCycleToPaidAndRecordTimestamp(cycleId, optionalNotes)", y)
    y += SELF_STEP
    b.self_call("m13", "dispatchVerificationNotificationToStudent(studentId, cycleId)", y)
    y += SELF_STEP + 6
    b.msg("m14", "displayVerificationConfirmation('Rent payment for [month]\nhas been verified and marked as PAID.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_decision", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_owner", f1_y, y)
    return b.to_diagram(y + 40)


def build_ssd020_3():
    """Build SSD020.3: Record Rent Payment matching SRS §3.2.20.3 and AD020.3."""
    cx_act, cx_sy, page_w = 165, 675, 1140
    b = SsdBuilder("SSD020_3", "SSD020.3: Record Rent Payment", page_w, cx_act, "Landlord", cx_sy)
    y = 176
    b.msg("m1", "openRentLedgerForTenancy(tenancyId)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayMonthlyBillingSchedule(billingSchedule)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m3", "clickRecordManualPayment(cycleId)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m4", "displayManualPaymentModal(cycleId, month)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m5", "confirmManualPayment(cycleId, paymentNotes)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "verifyPreGeneratedCycleExistsForMonth(tenancyId, month)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_exists", "alt", 40, f1_y, 1060, "g_missing", "[no active pre-generated cycle for month]", 270)
    b.msg("m7", "displayMissingCycleError('No active billing cycle found for the specified month.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_exists", 40, y, 1060, "g_exists", "[pre-generated cycle row exists]", 230, to_self=True)
    b.self_call("m8", "checkTargetCycleNotAlreadyPaid(cycleId)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag("f_paid", "alt", 56, f2_y, 1028, "g_already_paid", "[target cycle already marked as paid]", 250)
    b.msg("m9", "displayAlreadyPaidNotice('Rent for [month] has already been recorded as paid.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_paid", 56, y, 1028, "g_not_paid", "[target cycle is unpaid or pending]", 240, to_self=True)
    b.self_call("m10", "markCyclePaidWithMethodTimestampAndNotes(cycleId,\n'Direct Bank Transfer / Cash', paymentNotes)", y)
    y += SELF_STEP
    b.self_call("m11", "refreshTenantOutstandingBalance(tenancyId)", y)
    y += SELF_STEP
    b.self_call("m12", "dispatchPaymentNotificationToStudent(studentId, cycleId)", y)
    y += SELF_STEP
    b.msg("m13", "displayManualPaymentConfirmation('Tenant marked as PAID for [month] successfully.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_paid", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_exists", f1_y, y)
    return b.to_diagram(y + 40)


def build_ssd020_4():
    """Build SSD020.4: Revert Payment Status matching SRS §3.2.20.4 and AD020.4."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD020_4", "SSD020.4: Revert Payment Status", page_w, cx_act, "Landlord", cx_sy)
    y = 176
    b.msg("m1", "openRentLedger(tenancyId)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayBillingSchedule(verifiedPaidCycles)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m3", "clickRevertStatus(cycleId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "verifyCycleOwnedByLandlordProperty(landlordId, cycleId)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_owner", "alt", 40, fy, 1020, "g_unauth", "[cycle not owned by landlord property]", 260)
    b.msg("m5", "denyUnauthorizedAction('HTTP 403 Forbidden')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_owner", 40, y, 1020, "g_owner", "[cycle owned by landlord property]", 240, to_self=True)
    b.self_call("m6", "resetCycleToUnpaidAndClearVerificationTimestamp(cycleId)", y)
    y += SELF_STEP
    b.self_call("m7", "recalculateOutstandingLedgerBalance(tenancyId)", y)
    y += SELF_STEP
    b.msg("m8", "displayRevertConfirmation('Rent status for [month] has been reset to UNPAID.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_owner", fy, y)
    return b.to_diagram(y + 40)


def build_ssd020():
    """Build SSD020: Manage Rent Ledger (4 child pages in SRS order)."""
    return wrap_mxfile([build_ssd020_1(), build_ssd020_2(), build_ssd020_3(), build_ssd020_4()])


def build_ssd021():
    """Build SSD021: Set Lifestyle Preferences matching SRS §3.2.21 and AD021."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD021", "SSD021: Set Lifestyle Preferences", page_w, cx_act, "Student", cx_sy)
    y = 176
    b.msg("m1", "openLifestyleProfileSection()", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayEightDimensionQuestionnaire(cleanliness, sleep, study, guests,\nsmoking, cooking, pets, noise)", S_RET, cx_sy, cx_act, y)
    y += STEP + 10
    b.msg("m3", "saveLifestyleProfile(cleanliness, sleep, study, guests,\nsmoking, cooking, pets, noise)", S_REQ, cx_act, cx_sy, y)
    y += 28
    b.self_call("m4", "validateAllEightDimensionsAnswered(selectedPreferences)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_complete", "alt", 40, fy, 1020, "g_incomplete", "[any of the 8 dimensions unselected]", 260)
    b.msg("m5", "highlightMissingQuestions('Please complete all lifestyle dimensions.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_complete", 40, y, 1020, "g_complete", "[all 8 required dimensions answered]", 250, to_self=True)
    b.self_call("m6", "storeLifestylePreferencesAndInitProfile(studentId, selectedPreferences)", y)
    y += SELF_STEP
    b.self_call("m7", "recalculateHousemateCompatibilityCache(studentId)", y)
    y += SELF_STEP
    b.msg("m8", "displaySaveConfirmation('Lifestyle profile saved successfully.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_complete", fy, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


def build_ssd022():
    """Build SSD022: Update Matching Priorities matching SRS §3.2.22 and AD022."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD022", "SSD022: Update Matching Priorities", page_w, cx_act, "Student", cx_sy)
    y = 176
    b.msg("m1", "openPriorityWeightsTab()", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayPriorityWeightControls(existingWeights, scale_1_to_3)", S_RET, cx_sy, cx_act, y)
    y += STEP

    f1_y = y
    y = b.open_frag("f_action", "alt", 40, f1_y, 1020, "g_reset", "[student selects Reset to Equal Weights]", 260)
    b.msg("m3", "resetToEqualWeights()", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "setAllEightDimensionsToDefaultWeightOne(studentId)", y)
    y += SELF_STEP
    b.self_call("m5", "recalibrateHousemateCompatibilityScores(studentId)", y)
    y += SELF_STEP
    b.msg("m6", "displayPriorityUpdateConfirmation('Priority weights updated successfully.\nCompatibility scores refreshed.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_action", 40, y, 1020, "g_adjust", "[student adjusts weights and clicks Update Weights]", 330)
    b.msg("m7", "updatePriorityWeights(weights_1_to_3)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m8", "captureAndValidateWeightsInRange(weights, min1, max3)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag("f_valid", "alt", 56, f2_y, 988, "g_invalid", "[any weight outside 1-3 range]", 230)
    b.msg("m9", "displayWeightRangeWarning('Priority weights must be between 1 and 3.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_valid", 56, y, 988, "g_valid", "[all weights within 1-3 range]", 220, to_self=True)
    b.self_call("m10", "saveCustomizedWeightVector(studentId, weights)", y)
    y += SELF_STEP
    b.self_call("m11", "recalibrateHousemateCompatibilityScores(studentId)", y)
    y += SELF_STEP
    b.msg("m12", "displayPriorityUpdateConfirmation('Priority weights updated successfully.\nCompatibility scores refreshed.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_valid", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_action", f1_y, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


def build_ssd023():
    """Build SSD023: View Compatible Housemates matching SRS §3.2.23 and AD023."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD023", "SSD023: View Compatible Housemates", page_w, cx_act, "Student", cx_sy)
    y = 176
    b.msg("m1", "requestHousemateRecommendations()", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "identifyGenderAndCheckLifestyleProfile(studentId)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_profile", "alt", 40, f1_y, 1020, "g_incomplete", "[lifestyle profile incomplete]", 210, to_2line=True)
    b.msg("m3", "redirectToLifestylePreferences('Please complete your lifestyle profile\nto unlock housemate recommendations.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_profile", 40, y, 1020, "g_complete", "[lifestyle profile completed]", 210, to_self=True)
    b.self_call("m4", "retrievePreferencesAndPriorityWeights(studentId)", y)
    y += SELF_STEP
    b.self_call("m5", "filterSameGenderExcludeOccupiedAndSelfAndScore(gender, weights)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag("f_filter", "opt", 56, f2_y, 988, "g_filter", "[student applies faculty or study year filter]", 280)
    b.msg("m6", "applyProgramFilter(faculty, studyYear)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m7", "narrowCompatibleListByFacultyOrYear(faculty, studyYear)", y)
    b.close_frag("f_filter", f2_y, y + SELF_H + 16)
    y += SELF_STEP

    b.self_call("m8", "rankCandidatesByMatchPercentageDescending(candidates)", y)
    y += SELF_STEP

    f3_y = y
    y = b.open_frag("f_candidates", "alt", 56, f3_y, 988, "g_empty", "[no compatible candidates in pool]", 240, to_2line=True)
    b.msg("m9", "displayEmptyRecommendations('No compatible housemates found at this time.\nCheck back later.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_candidates", 56, y, 988, "g_found", "[compatible candidates exist]", 210, to_2line=True)
    b.msg("m10", "displayRankedCandidateCards(matchScoreBadge, academicProgram,\ntopCommonHabits, bio)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m11", "selectCandidateProfileCard(candidateId)", S_REQ, cx_act, cx_sy, y)
    y += STEP + 10
    b.msg("m12", "displayCompatibilityBreakdownAndSendMessage(sideBySideHabits,\nsendMessageAction)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_candidates", f3_y, y)
    y += CLOSE_GAP
    b.close_frag("f_profile", f1_y, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


BUILDERS = [
    ("SSD019_Submit_Rent_Receipt.drawio", build_ssd019),
    ("SSD020_Manage_Rent_Ledger.drawio", build_ssd020),
    ("SSD021_Set_Lifestyle_Preferences.drawio", build_ssd021),
    ("SSD022_Update_Matching_Priorities.drawio", build_ssd022),
    ("SSD023_View_Compatible_Housemates.drawio", build_ssd023),
]


def main(out_dir="docs/diagrams/SSD"):
    """Write all five Batch 05 SSD .drawio files to out_dir."""
    out = Path(out_dir)
    out.mkdir(parents=True, exist_ok=True)
    for fname, builder in BUILDERS:
        (out / fname).write_text(builder(), encoding="utf-8", newline="\n")
    print(f"Wrote {len(BUILDERS)} SSD files to {out}")


if __name__ == "__main__":
    main()
