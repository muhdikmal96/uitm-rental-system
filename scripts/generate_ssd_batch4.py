"""Generate SSD013-SSD018 System Sequence Diagrams (.drawio) matching Pyxis/DSMS & §4.2."""

from pathlib import Path
import re
import xml.etree.ElementTree as ET


# Shared layout & typography constants matching ratified SSD001-SSD012 baseline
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

        add_cell(root, "l_act", "", S_LIFE, edge=True, x0=self.cx_act, y0=life_top_act, x1=self.cx_act, y1=y_bot)
        add_cell(root, "l_sy", "", S_LIFE, edge=True, x0=self.cx_sy, y0=life_top_sy, x1=self.cx_sy, y1=y_bot)

        for fid, label, x, fy, w in self.frames:
            add_cell(root, fid, label, S_FRAG, vertex=True, x=x, y=fy, w=w, h=self.frame_heights[fid])

        for item in self.items:
            kind = item[0]
            if kind == "guard":
                _, gid, text, gx, gy, gw, gh = item
                add_cell(root, gid, text, S_GUARD, vertex=True, x=gx, y=gy, w=gw, h=gh)
            elif kind == "div":
                _, did, dx0, dy, dx1 = item
                add_cell(root, did, "", S_DIV, edge=True, x0=dx0, y0=dy, x1=dx1, y1=dy)
            elif kind == "msg":
                _, mid, text, style, x0, my0, x1, my1 = item
                add_cell(root, mid, text, style, edge=True, x0=x0, y0=my0, x1=x1, y1=my1)
            elif kind == "self":
                _, mid, text, x0, my0, x1, my1 = item
                add_cell(
                    root,
                    mid,
                    text,
                    S_SELF,
                    edge=True,
                    x0=x0,
                    y0=my0,
                    x1=x1,
                    y1=my1,
                    points=[(x0 + 46, my0), (x0 + 46, my1)],
                    offset_x=8,
                )

        return diagram


def wrap_mxfile(diagrams):
    """Wrap one or more <diagram> elements into an uncompressed <mxfile>."""
    mxfile = ET.Element(
        "mxfile",
        {
            "host": "app.diagrams.net",
            "modified": "2026-11-29T21:20:00.000Z",
            "agent": "Antigravity",
            "version": "24.7.17",
            "type": "device",
        },
    )
    for diag in diagrams:
        mxfile.append(diag)
    return mxfile


def build_ssd013():
    """Build SSD013: Apply Rental matching SRS §3.2.13 and AD013."""
    b = SsdBuilder(
        diag_id="ssd013-apply-rental",
        title="SSD013: Apply Rental",
        page_w=1140,
        cx_act=165,
        actor_label="Student",
        cx_sy=675,
    )

    y = 172
    b.msg("m1", "navigateToPropertyDetails(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayPropertyDetailsAndRooms(roomList, vacancyIndicators)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m3", "selectAvailableRoom(roomId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m4", "displayRoomApplicationModal(monthlyRent, estimatedDeposit)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "selectLeaseTermAndMoveInDate(duration, moveInDate)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "deriveLeaseCheckOutDate(duration, moveInDate)", y)
    y += SELF_STEP + 10
    b.msg(
        "m7",
        "displayLeaseDatesAndRentNotice(leaseStartDate, leaseEndDate,\n'Rent remains strictly payable during semester breaks and academic holidays.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m8", "submitRentalApplication(optionalMessage)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m9", "verifyRoomBelowMaxCapacity(roomId)", y)
    y += SELF_STEP

    f_cap_x, f_cap_y, f_cap_w = 20, y, 1100
    y = b.open_frag("f_cap", "alt", f_cap_x, f_cap_y, f_cap_w, "g_cap_fail", "[room has reached maximum capacity]", 245)
    b.msg("m10", "displayCapacityError('Selected room is fully occupied.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_cap", f_cap_x, y, f_cap_w, "g_cap_ok", "[room below maximum capacity]", 210, to_self=True)
    b.self_call("m11", "validateLeaseDurationAndMoveInDate(duration, moveInDate)", y)
    y += SELF_STEP

    f_dur_x, f_dur_y, f_dur_w = 34, y, 1072
    y = b.open_frag("f_dur", "alt", f_dur_x, f_dur_y, f_dur_w, "g_dur_fail", "[duration not 6 or 12 months]", 205)
    b.msg("m12", "displayDurationError('Tenancy duration must be either 6 or 12 months.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_dur", f_dur_x, y, f_dur_w, "g_dur_ok", "[duration is 6 or 12 months]", 205, to_self=True)
    b.self_call("m13", "checkGenderPolicyMatch(studentId, propertyId)", y)
    y += SELF_STEP

    f_gen_x, f_gen_y, f_gen_w = 48, y, 1044
    y = b.open_frag("f_gen", "alt", f_gen_x, f_gen_y, f_gen_w, "g_gen_fail", "[property gender policy mismatches student profile]", 335, to_2line=True)
    b.msg(
        "m14",
        "displayGenderRestrictionError('Application restricted: Property gender policy\ndoes not match your profile.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_gen", f_gen_x, y, f_gen_w, "g_gen_ok", "[student gender matches property policy]", 275, to_self=True)
    b.self_call("m15", "checkDuplicateOrConflictingTenancy(studentId, roomId)", y)
    y += SELF_STEP

    f_dup_x, f_dup_y, f_dup_w = 62, y, 1016
    y = b.open_frag("f_dup", "alt", f_dup_x, f_dup_y, f_dup_w, "g_dup_fail", "[duplicate pending application or active conflicting tenancy]", 360, to_2line=True)
    b.msg(
        "m16",
        "displayDuplicateApplicationNotice('You already have a pending application\nfor this room.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_dup", f_dup_x, y, f_dup_w, "g_dup_ok", "[no duplicate application or conflicting tenancy]", 315, to_self=True)
    b.self_call("m17", "createPendingApplication(studentId, roomId,\nleaseStartDate, leaseEndDate)", y)
    y += SELF_STEP
    b.self_call("m18", "dispatchInAppNotificationToLandlord(landlordId, applicationId)", y)
    y += SELF_STEP

    f_em_x, f_em_y, f_em_w = 76, y, 988
    y = b.open_frag("f_email", "opt", f_em_x, f_em_y, f_em_w, "g_email", "[landlord email notification preference permits]", 305, to_self=True)
    b.self_call("m19", "dispatchEmailNotificationToLandlord(landlordEmail, applicationId)", y)
    f_em_end = y + SELF_H + AFTER_SELF_PAD + 2
    b.close_frag("f_email", f_em_y, f_em_end)

    y = max(y + SELF_STEP + 10, f_em_end + 52)
    b.msg(
        "m20",
        "displayApplicationConfirmation('Application submitted successfully.\nAwaiting landlord review.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_dup_end = y + AFTER_MSG_PAD
    b.close_frag("f_dup", f_dup_y, f_dup_end)
    f_gen_end = f_dup_end + CLOSE_GAP
    b.close_frag("f_gen", f_gen_y, f_gen_end)
    f_dur_end = f_gen_end + CLOSE_GAP
    b.close_frag("f_dur", f_dur_y, f_dur_end)
    f_cap_end = f_dur_end + CLOSE_GAP
    b.close_frag("f_cap", f_cap_y, f_cap_end)

    return [b.to_diagram(f_cap_end + 18)]


def build_ssd014():
    """Build SSD014: Review Application matching SRS §3.2.14 and AD014."""
    b = SsdBuilder(
        diag_id="ssd014-review-application",
        title="SSD014: Review Application",
        page_w=1100,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=675,
    )

    y = 172
    b.msg("m1", "navigateToTenancyApplicationsTab()", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayPendingApplications(studentNames, room, term, submissionDates)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m3", "selectPendingApplication(applicationId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m4", "displayApplicantDetails(profile, moveInDate, leaseTerm, contactInfo)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP

    f_dec_x, f_dec_y, f_dec_w = 20, y, 1060
    y = b.open_frag("f_decision", "alt", f_dec_x, f_dec_y, f_dec_w, "g_reject", "[landlord rejects application]", 210)
    b.msg("m5", "rejectApplication(applicationId, optionalReason)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "updateApplicationStatusToRejected(applicationId)", y)
    y += SELF_STEP
    b.self_call("m7", "dispatchRejectionNotificationToStudent(studentId, applicationId)", y)
    y += SELF_H + AFTER_SELF_PAD

    y = b.add_divider("d_decision", f_dec_x, y, f_dec_w, "g_approve", "[landlord approves application]", 210)
    b.msg("m8", "clickApproveApplication(applicationId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m9", "recheckRemainingRoomVacancy(roomId)", y)
    y += SELF_STEP

    f_cap_x, f_cap_y, f_cap_w = 34, y, 1032
    y = b.open_frag("f_cap", "alt", f_cap_x, f_cap_y, f_cap_w, "g_cap_fail", "[room capacity exhausted in interim]", 245)
    b.msg("m10", "displayCapacityExhaustedAlert('Room has reached maximum capacity.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_cap", f_cap_x, y, f_cap_w, "g_cap_ok", "[remaining room vacancy available]", 240)
    b.msg("m11", "promptConfirmAgreementTerms(agreementTerms, monthlyRent, deposit)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m12", "confirmAgreementTerms(applicationId, confirmedTerms)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m13", "updateApplicationStatusToApproved(applicationId)", y)
    y += SELF_STEP
    b.self_call("m14", "initializeTenancyAgreementDraft(applicationId, 'Pending Acceptance')", y)
    y += SELF_STEP
    b.self_call("m15", "dispatchApprovalAndAcceptancePromptToStudent(studentId, agreementId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m16",
        "displayApprovalConfirmation('Application approved.\nTenancy agreement forwarded to student.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_cap_end = y + AFTER_MSG_PAD
    b.close_frag("f_cap", f_cap_y, f_cap_end)
    f_dec_end = f_cap_end + CLOSE_GAP
    b.close_frag("f_decision", f_dec_y, f_dec_end)

    return [b.to_diagram(f_dec_end + 18)]


def build_ssd015():
    """Build SSD015: Accept Agreement matching SRS §3.2.15 and AD015."""
    b = SsdBuilder(
        diag_id="ssd015-accept-agreement",
        title="SSD015: Accept Agreement",
        page_w=1100,
        cx_act=165,
        actor_label="Student",
        cx_sy=675,
    )

    y = 172
    b.msg("m1", "navigateToTenancyAgreement(agreementId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "validateAgreementOfferValidity(agreementId)", y)
    y += SELF_STEP

    f_val_x, f_val_y, f_val_w = 20, y, 1060
    y = b.open_frag("f_valid", "alt", f_val_x, f_val_y, f_val_w, "g_expired", "[agreement offer deadline expired]", 235)
    b.msg("m3", "displayAgreementExpiredError('This tenancy agreement offer has expired.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_valid", f_val_x, y, f_val_w, "g_valid", "[agreement within validity period]", 225, to_2line=True)
    b.msg(
        "m4",
        "displayDigitalAgreementAndAcceptancePanel(propertyDetails, rent, deposit,\nterm, clauses, inventoryChecklist, conductRules, holidayRentObligation)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m5", "acceptTenancyAgreement(agreementId, acknowledgmentChecked)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateAgreementAcknowledgment(acknowledgmentChecked)", y)
    y += SELF_STEP

    f_ack_x, f_ack_y, f_ack_w = 34, y, 1032
    y = b.open_frag("f_ack", "alt", f_ack_x, f_ack_y, f_ack_w, "g_ack_fail", "[agreement acknowledgment omitted]", 235)
    b.msg("m7", "displayAcknowledgmentAlert('Please check the agreement acknowledgment.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_ack", f_ack_x, y, f_ack_w, "g_ack_ok", "[agreement acknowledgment checked]", 235, to_self=True)
    b.self_call("m8", "recordDigitalAcceptance(agreementId, studentId, acceptanceTimestamp)", y)
    y += SELF_STEP
    b.self_call("m9", "updateAgreementStatus(agreementId, 'Accepted / Awaiting Deposit')", y)
    y += SELF_STEP
    b.self_call("m10", "dispatchAcceptanceNotificationToLandlord(landlordId, agreementId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m11",
        "displayAcceptanceConfirmation('Agreement accepted successfully.\nPlease proceed to submit your deposit payment receipt.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_ack_end = y + AFTER_MSG_PAD
    b.close_frag("f_ack", f_ack_y, f_ack_end)
    f_val_end = f_ack_end + CLOSE_GAP
    b.close_frag("f_valid", f_val_y, f_val_end)

    return [b.to_diagram(f_val_end + 18)]


def build_ssd016():
    """Build SSD016: Submit Deposit Receipt matching SRS §3.2.16 and AD016."""
    b = SsdBuilder(
        diag_id="ssd016-submit-deposit-receipt",
        title="SSD016: Submit Deposit Receipt",
        page_w=1100,
        cx_act=165,
        actor_label="Student",
        cx_sy=675,
    )

    y = 172
    b.msg("m1", "navigateToDepositSubmission(agreementId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveApprovedApplicationTermsAndBankInfo(agreementId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m3",
        "displayDepositSubmissionInterface(bankAccountInfo, depositAmount,\npolicy, uploadZone)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m4", "enterBankTransferDetails(referenceNumber, paymentDate)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m5", "captureReferenceNumberAndTransactionTimestamp(referenceNumber, paymentDate)", y)
    y += SELF_STEP
    b.msg("m6", "uploadDepositReceiptFile(receiptFile)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m7", "validateReceiptFileAttached(receiptFile)", y)
    y += SELF_STEP

    f_file_x, f_file_y, f_file_w = 20, y, 1060
    y = b.open_frag("f_file", "alt", f_file_x, f_file_y, f_file_w, "g_file_missing", "[receipt file not attached]", 195)
    b.msg("m8", "displayMissingReceiptPrompt('Payment receipt file is required.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_file", f_file_x, y, f_file_w, "g_file_present", "[receipt file attached]", 175, to_self=True)
    b.self_call("m9", "validateReceiptFormatAndSize(receiptFile, 'PDF/JPEG/PNG', '5 MB')", y)
    y += SELF_STEP

    f_fmt_x, f_fmt_y, f_fmt_w = 34, y, 1032
    y = b.open_frag("f_fmt", "alt", f_fmt_x, f_fmt_y, f_fmt_w, "g_fmt_fail", "[unsupported format or file size > 5 MB]", 270)
    b.msg("m10", "displayReceiptValidationError('Unsupported file format or size exceeds 5 MB.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_fmt", f_fmt_x, y, f_fmt_w, "g_fmt_ok", "[valid format (PDF/JPEG/PNG) and size <= 5 MB]", 295, to_self=True)
    b.self_call("m11", "storeReceiptInSecurePaymentStorage(receiptFile)", y)
    y += SELF_STEP
    b.msg("m12", "submitDepositPaymentReceipt(agreementId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m13", "createDepositPaymentRecord(agreementId, 'Pending Verification')", y)
    y += SELF_STEP
    b.self_call("m14", "updateAgreementDepositStatus(agreementId, 'Pending Verification')", y)
    y += SELF_STEP
    b.self_call("m15", "dispatchAuditNotificationToLandlord(landlordId, depositId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m16",
        "displaySubmissionConfirmation('Deposit receipt submitted successfully.\nAwaiting landlord verification.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_fmt_end = y + AFTER_MSG_PAD
    b.close_frag("f_fmt", f_fmt_y, f_fmt_end)
    f_file_end = f_fmt_end + CLOSE_GAP
    b.close_frag("f_file", f_file_y, f_file_end)

    return [b.to_diagram(f_file_end + 18)]


def build_ssd017():
    """Build SSD017: Verify Deposit matching SRS §3.2.17 and AD017."""
    b = SsdBuilder(
        diag_id="ssd017-verify-deposit",
        title="SSD017: Verify Deposit",
        page_w=1120,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=675,
    )

    y = 172
    b.msg("m1", "navigateToDepositsTab()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyAgreementAwaitingDepositStatus(agreementId)", y)
    y += SELF_STEP

    f_el_x, f_el_y, f_el_w = 20, y, 1080
    y = b.open_frag("f_elig", "alt", f_el_x, f_el_y, f_el_w, "g_inelig", "[agreement status not Awaiting Deposit]", 260, to_2line=True)
    b.msg("m3", "displayVerificationBlockedError('Verification unavailable:\nagreement is not Awaiting Deposit.')", S_RET, b.cx_sy, b.cx_act, y)
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_elig", f_el_x, y, f_el_w, "g_elig", "[agreement status is Awaiting Deposit]", 245)
    b.msg("m4", "displayPendingDepositVerifications(applicantDetails, roomInfo, uploadedSlip)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "inspectDepositReceipt(depositId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "checkDepositSlipReadability(depositId)", y)
    y += SELF_STEP

    f_rd_x, f_rd_y, f_rd_w = 34, y, 1052
    y = b.open_frag("f_read", "alt", f_rd_x, f_rd_y, f_rd_w, "g_unread", "[deposit slip corrupted or unreadable]", 250, to_2line=True)
    b.msg(
        "m7",
        "alertUnreadableReceipt('Uploaded deposit slip is corrupted or unreadable.\nPlease reject with feedback.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_read", f_rd_x, y, f_rd_w, "g_read_ok", "[deposit slip valid and readable]", 225)
    b.msg("m8", "displayUploadedDepositSlipForAudit(slipDocument, transferDetails)", S_RET, b.cx_sy, b.cx_act, y)
    f_rd_end = y + AFTER_MSG_PAD
    b.close_frag("f_read", f_rd_y, f_rd_end)

    y = f_rd_end + 16
    f_dec_x, f_dec_y, f_dec_w = 34, y, 1052
    y = b.open_frag("f_decision", "alt", f_dec_x, f_dec_y, f_dec_w, "g_reject", "[deposit slip unreadable or landlord rejects receipt with feedback]", 380)
    b.msg("m9", "rejectDepositReceipt(depositId, explanatoryFeedback)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m10", "updateDepositStatusToRejected(depositId, explanatoryFeedback)", y)
    y += SELF_STEP
    b.self_call("m11", "notifyStudentToResubmitDeposit(studentId, depositId, explanatoryFeedback)", y)
    y += SELF_H + AFTER_SELF_PAD

    y = b.add_divider("d_decision", f_dec_x, y, f_dec_w, "g_verify", "[deposit slip readable and landlord verifies deposit]", 325)
    b.msg("m12", "clickVerifyDeposit(depositId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m13", "updateDepositStatusToVerified(depositId)", y)
    y += SELF_STEP
    b.self_call("m14", "createActiveRoomTenancyAndEnrollStudent(\nstudentId, roomId, startDate, endDate, term)", y)
    y += SELF_STEP
    b.self_call("m15", "decrementAvailableRoomVacancy(roomId)", y)
    y += SELF_STEP
    b.self_call("m16", "generateMonthlyRentBillingCycles(tenancyId, leaseTerm_6_or_12, 'Pending')", y)
    y += SELF_STEP
    b.self_call("m17", "dispatchActivationNotificationToStudent(studentId, tenancyId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m18",
        "displayVerificationConfirmation('Deposit verified successfully. Tenancy is now active\nand lease billing cycles have been initialized.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_dec_end = y + AFTER_MSG_PAD
    b.close_frag("f_decision", f_dec_y, f_dec_end)
    f_el_end = f_dec_end + CLOSE_GAP
    b.close_frag("f_elig", f_el_y, f_el_end)

    return [b.to_diagram(f_el_end + 18)]


def build_ssd018():
    """Build SSD018: View Accommodation matching SRS §3.2.18 and AD018."""
    b = SsdBuilder(
        diag_id="ssd018-view-accommodation",
        title="SSD018: View Accommodation",
        page_w=1260,
        cx_act=175,
        actor_label="Student",
        cx_sy=745,
    )

    y = 172
    b.msg("m1", "navigateToMyAccommodation()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "checkStudentActiveTenancy(studentId)", y)
    y += SELF_STEP

    f_act_x, f_act_y, f_act_w = 20, y, 1220
    y = b.open_frag("f_active", "alt", f_act_x, f_act_y, f_act_w, "g_no_active", "[no active tenancy record]", 195, to_2line=True)
    b.msg(
        "m3",
        "displayEmptyAccommodationState('You do not have an active rental accommodation.\nBrowse the directory to find a home.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 14

    y = b.add_divider("d_active", f_act_x, y, f_act_w, "g_active", "[student has active verified tenancy]", 245, to_self=True)
    b.self_call("m4", "retrieveActiveTenancyRecord(studentId)", y)
    y += SELF_STEP
    b.msg("m5", "displayPropertyAndLandlordContacts(propertyTitle, address, landlordName, phone, email)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m6", "displayRoomAndRentDetails(roomNumber, roomType, monthlyRentalAmount)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m7", "displayActiveCoTenants(coTenantNames, contactDetails)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m8", "displayMonthlyRentSubmissionLinks(rentPaymentLinks)", S_RET, b.cx_sy, b.cx_act, y)

    f_act_end = y + AFTER_MSG_PAD
    b.close_frag("f_active", f_act_y, f_act_end)

    return [b.to_diagram(f_act_end + 18)]


SPECS = [
    ("SSD013_Apply_Rental.drawio", build_ssd013),
    ("SSD014_Review_Application.drawio", build_ssd014),
    ("SSD015_Accept_Agreement.drawio", build_ssd015),
    ("SSD016_Submit_Deposit_Receipt.drawio", build_ssd016),
    ("SSD017_Verify_Deposit.drawio", build_ssd017),
    ("SSD018_View_Accommodation.drawio", build_ssd018),
]


def main(out_dir="docs/diagrams/SSD"):
    """Generate all 6 SSD-BATCH-04 uncompressed Draw.io XML files into out_dir."""
    out_path = Path(out_dir)
    out_path.mkdir(parents=True, exist_ok=True)
    written = []
    for fname, builder in SPECS:
        mx = wrap_mxfile(builder())
        ET.indent(mx, space="  ")
        xml_str = ET.tostring(mx, encoding="unicode")
        target = out_path / fname
        target.write_text(xml_str + "\n", encoding="utf-8", newline="\n")
        written.append(str(target))
    return written


if __name__ == "__main__":
    for p in main():
        print("Wrote", p)
