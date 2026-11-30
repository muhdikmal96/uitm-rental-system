"""Generate SSD024-SSD027 System Sequence Diagrams (.drawio) matching Pyxis/DSMS & §4.2."""

from pathlib import Path
import re
import xml.etree.ElementTree as ET


# Shared layout & typography constants matching ratified SSD001-SSD023 baseline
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
AFTER_SELF_PAD = 16   # >= 15 px bottom clearance below self-call targetPoint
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

    def __init__(self, diag_id, title, page_w, cx_act, actor_label, cx_sy, actor_hdr_w=200):
        """Initialize participant geometry and empty diagram collections."""
        self.diag_id = diag_id
        self.title = title
        self.page_w = page_w
        self.cx_act = cx_act
        self.actor_label = actor_label
        self.cx_sy = cx_sy
        self.actor_hdr_w = actor_hdr_w
        self.frames = []
        self.frame_heights = {}
        self.items = []

    def open_frag(
        self,
        fid,
        label,
        x,
        y,
        w,
        guard_id,
        guard_text,
        guard_w,
        to_self=False,
        extra_guard_h=0,
        to_2line=False,
    ):
        """Record an enclosing umlFrame and its top guard, returning next arrow y."""
        self.frames.append((fid, label, x, y, w))
        gy = y + FRAG_HDR_CLEAR
        gh = 20 + extra_guard_h
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w, gh))
        gap = GUARD_TO_SELF if to_self else (GUARD_TO_MSG_2L if to_2line else GUARD_TO_MSG)
        return gy + extra_guard_h + gap

    def add_divider(
        self,
        did,
        x,
        y,
        w,
        guard_id,
        guard_text,
        guard_w,
        to_self=False,
        extra_guard_h=0,
        to_2line=False,
    ):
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
        actor_hdr_w, actor_hdr_h, actor_hdr_y = self.actor_hdr_w, 26, 104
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

        title_w = 500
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


def build_ssd024():
    """Build SSD024: Send Message matching SRS §3.2.24 and AD024."""
    cx_act, cx_sy, page_w = 180, 695, 1120
    b = SsdBuilder(
        "SSD024",
        "SSD024: Send Message",
        page_w,
        cx_act,
        "Student / Landlord / URHP Admin",
        cx_sy,
        actor_hdr_w=230,
    )
    y = 176
    b.msg("m1", "openConversation(recipientId, optionalPropertyId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveConversationHistory(senderId, recipientId)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag(
        "f_inquiry",
        "opt",
        40,
        f1_y,
        1040,
        "g_inquiry",
        "[chat initiated from a property listing page]",
        270,
        to_self=True,
    )
    b.self_call("m3", "attachPropertySummaryCardToFirstMessage(propertyId)", y)
    b.close_frag("f_inquiry", f1_y, y + SELF_H + AFTER_SELF_PAD)
    y += SELF_STEP + 18

    b.msg(
        "m4",
        "displayConversationThread(messageBubbles, timestamps,\nsenderIdentity, attachedPropertyCard)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += STEP + 10
    b.msg("m5", "sendMessage(conversationId, messageText)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "captureAndValidateMessageText(messageText, max2000Chars)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag(
        "f_msg_valid",
        "alt",
        40,
        f2_y,
        1040,
        "g_msg_invalid",
        "[message body blank or exceeds 2000 characters]",
        310,
    )
    b.msg("m7", "preventDispatchAndDisplayInlineValidationAlert(messageLengthError)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_msg_valid",
        40,
        y,
        1040,
        "g_msg_valid",
        "[message text non-empty and <= 2000 characters]",
        305,
        to_self=True,
    )
    b.self_call("m8", "verifyRecipientAccountStatusActive(recipientId)", y)
    y += SELF_STEP

    f3_y = y
    y = b.open_frag(
        "f_recip",
        "alt",
        56,
        f3_y,
        1008,
        "g_recip_inactive",
        "[recipient account suspended by URHP Admin]",
        295,
    )
    b.msg(
        "m9",
        "displayInactiveRecipientError('Cannot send message: Recipient account is inactive.')",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_recip", 56, y, 1008, "g_recip_active", "[recipient account active]", 195, to_self=True)
    b.self_call("m10", "saveMessageRecord(conversationId, senderId, messageText, propertyCard)", y)
    y += SELF_STEP
    b.self_call("m11", "updateConversationLastMessageTimestamp(conversationId)", y)
    y += SELF_STEP
    b.self_call("m12", "dispatchRealTimeNotificationToRecipient(recipientId, messageId)", y)
    y += SELF_STEP
    b.msg("m13", "appendMessageToThreadAndDisplayDeliveryConfirmation(savedMessage)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_recip", f3_y, y)
    y += CLOSE_GAP
    b.close_frag("f_msg_valid", f2_y, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


def build_ssd025_1():
    """Build SSD025.1: View Notifications matching SRS §3.2.25.1 and AD025.1."""
    cx_act, cx_sy, page_w = 180, 695, 1140
    b = SsdBuilder(
        "SSD025_1",
        "SSD025.1: View Notifications",
        page_w,
        cx_act,
        "Student / Landlord / URHP Admin",
        cx_sy,
        actor_hdr_w=230,
    )
    y = 176
    b.msg("m1", "clickNotificationBellIcon()", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveActiveNotificationsForUser(userId)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_list", "alt", 40, f1_y, 1060, "g_empty", "[zero active notifications available]", 245)
    b.msg("m3", "displayEmptyNotificationNotice('No notifications available.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_list",
        40,
        y,
        1060,
        "g_has_alerts",
        "[active notifications exist]",
        195,
        to_2line=True,
    )
    b.msg(
        "m4",
        "displayNotificationDropdown(unreadCount, latestAlerts,\nalertTitles, summaries, relativeTimestamps)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += STEP + 10

    f2_y = y
    y = b.open_frag("f_action", "alt", 56, f2_y, 1028, "g_mark_all", "[user clicks Mark All as Read]", 215)
    b.msg("m5", "clickMarkAllAsRead()", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "markAllUnreadAsReadWithTimestampAndResetBadge(userId)", y)
    y += SELF_STEP
    b.msg("m7", "updateDropdownReadStatesAndResetBadgeCounter(unreadCount=0)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_action",
        56,
        y,
        1028,
        "g_click_one",
        "[user clicks specific notification alert]",
        255,
    )
    b.msg("m8", "selectNotificationAlert(notificationId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m9", "lookupNotificationAlert(notificationId, userId)", y)
    y += SELF_STEP

    f3_y = y
    y = b.open_frag("f_found", "alt", 72, f3_y, 996, "g_unavail", "[notification alert not found]", 215)
    b.msg("m10", "displayUnavailableNotice('Notification is no longer available.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_found", 72, y, 996, "g_found", "[notification alert found]", 190, to_self=True)
    b.self_call("m11", "markNotificationAsReadWithCurrentTimestamp(notificationId)", y)
    y += SELF_STEP
    b.self_call("m12", "decrementUnreadCounterBadge(userId)", y)
    y += SELF_STEP
    b.msg("m13", "redirectToContextualView(targetView, decrementedUnreadCount)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_found", f3_y, y)
    y += CLOSE_GAP
    b.close_frag("f_action", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_list", f1_y, y)
    return b.to_diagram(y + 40)


def build_ssd025_2():
    """Build SSD025.2: Manage Preferences matching SRS §3.2.25.2 and AD025.2."""
    cx_act, cx_sy, page_w = 180, 695, 1120
    b = SsdBuilder(
        "SSD025_2",
        "SSD025.2: Manage Preferences",
        page_w,
        cx_act,
        "Student / Landlord / URHP Admin",
        cx_sy,
        actor_hdr_w=230,
    )
    y = 176
    b.msg("m1", "openNotificationPreferences()", S_REQ, cx_act, cx_sy, y)
    y += STEP + 10
    b.msg(
        "m2",
        "displayDeliveryPreferenceToggles(emailCheckboxes,\nmandatoryInAppAlertsRetained=true)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += STEP + 10
    b.msg("m3", "toggleOptionalEmailCheckboxes(applications, chatMessages, ledgerVerification)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m4", "reflectSelectedToggleStatesInUI(updatedEmailFlags)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m5", "selectSavePreferences(emailDeliveryFlags)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateAndSaveEmailPreferenceFlags(userId, emailDeliveryFlags)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_save", "alt", 40, fy, 1040, "g_save_fail", "[network failure or session expired]", 245)
    b.msg("m7", "displaySaveError('Failed to save preferences. Please sign in again.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_save", 40, y, 1040, "g_save_ok", "[session valid and save succeeded]", 240)
    b.msg("m8", "displaySaveConfirmation('Notification preferences saved successfully.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_save", fy, y)
    return b.to_diagram(y + 40)


def build_ssd025():
    """Build SSD025: Manage Notifications (2 child pages in SRS order)."""
    return wrap_mxfile([build_ssd025_1(), build_ssd025_2()])


def build_ssd026_1():
    """Build SSD026.1: View Landlord Directory matching SRS §3.2.26.1 and AD026.1."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD026_1", "SSD026.1: View Landlord Directory", page_w, cx_act, "URHP Admin", cx_sy)
    y = 176
    b.msg("m1", "openLandlordDirectorySection()", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveRegisteredLandlords(role='Landlord')", y)
    y += SELF_STEP + 10
    b.msg(
        "m3",
        "displayLandlordDirectory(name, email, phone,\nstatusBadge, ownedPropertyCount)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += STEP + 10
    b.msg("m4", "searchOrBrowseDirectory(searchKeyword)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m5", "filterDirectoryByNameEmailOrPhone(searchKeyword)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_match", "alt", 40, fy, 1020, "g_empty", "[zero landlords match search keyword]", 250)
    b.msg("m6", "displayEmptySearchNotice('No landlord records found matching search.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_match", 40, y, 1020, "g_found", "[matching landlord records found]", 230)
    b.msg("m7", "displayMatchingLandlordResults(filteredLandlords)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m8", "selectLandlordToInspect(landlordId)", S_REQ, cx_act, cx_sy, y)
    y += STEP + 10
    b.msg(
        "m9",
        "displayDetailedLandlordModal(verificationHistory, listedProperties,\nopenStudentReportIndicators)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_match", fy, y)
    return b.to_diagram(y + 40)


def build_ssd026_2():
    """Build SSD026.2: Suspend Landlord matching SRS §3.2.26.2 and AD026.2."""
    cx_act, cx_sy, page_w = 165, 675, 1120
    b = SsdBuilder("SSD026_2", "SSD026.2: Suspend Landlord", page_w, cx_act, "URHP Admin", cx_sy)
    y = 176
    b.msg("m1", "selectSuspendOnActiveLandlord(landlordId)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displaySuspensionConfirmationModal(landlordId)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m3", "enterReasonAndConfirmSuspension(landlordId, suspensionReason, optionalReportId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "validateSuspensionReasonNonEmpty(suspensionReason, max1000Chars)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_reason", "alt", 40, f1_y, 1040, "g_reason_blank", "[suspension reason blank]", 200)
    b.msg("m5", "displayValidationError('The reason field is required.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_reason",
        40,
        y,
        1040,
        "g_reason_ok",
        "[suspension reason non-empty (<= 1000 chars)]",
        295,
        to_self=True,
    )
    b.self_call("m6", "verifyTargetNotAdminOwnAccount(adminId, landlordId)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag("f_self", "alt", 56, f2_y, 1008, "g_is_self", "[target account is admin's own account]", 265)
    b.msg("m7", "rejectSelfSuspension('You cannot suspend your own administrative account.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_self", 56, y, 1008, "g_not_self", "[target account is not admin's own account]", 285, to_self=True)
    b.self_call("m8", "revokeLoginAndSetStatusSuspended(landlordId, 'suspended', reason, timestamp)", y)
    y += SELF_STEP
    b.self_call("m9", "createAuditLog(adminId, landlordId, optionalReportId, 'suspended', reason)", y)
    y += SELF_STEP
    b.self_call("m10", "hideLandlordPropertiesFromStudentSearch(landlordId)", y)
    y += SELF_STEP + 10
    b.msg(
        "m11",
        "displaySuspensionConfirmation('Landlord has been suspended successfully.\nTheir listings are now hidden from public search.')",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += AFTER_MSG_PAD + 10

    b.close_frag("f_self", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_reason", f1_y, y)
    return b.to_diagram(y + 40)


def build_ssd026_3():
    """Build SSD026.3: Activate Landlord matching SRS §3.2.26.3 and AD026.3."""
    cx_act, cx_sy, page_w = 165, 675, 1100
    b = SsdBuilder("SSD026_3", "SSD026.3: Activate Landlord", page_w, cx_act, "URHP Admin", cx_sy)
    y = 176
    b.msg("m1", "selectReinstateOnSuspendedLandlord(landlordId)", S_REQ, cx_act, cx_sy, y)
    y += STEP
    b.msg("m2", "displayReinstatementConfirmationModal(landlordId)", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m3", "enterReasonAndConfirmReinstatement(landlordId, reinstatementReason)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "validateReinstatementReason(reinstatementReason, max1000Chars)", y)
    y += SELF_STEP

    fy = y
    y = b.open_frag("f_reason", "alt", 40, fy, 1020, "g_reason_blank", "[reinstatement reason blank]", 210)
    b.msg("m5", "displayValidationError('The reason field is required.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_reason",
        40,
        y,
        1020,
        "g_reason_ok",
        "[reinstatement reason non-empty (<= 1000 chars)]",
        310,
        to_self=True,
    )
    b.self_call("m6", "setStatusActiveAndClearSuspensionFields(landlordId, 'active')", y)
    y += SELF_STEP
    b.self_call("m7", "logImmutableAuditRecord(adminId, landlordId, 'reinstated', reason)", y)
    y += SELF_STEP
    b.self_call("m8", "restoreVerifiedListingsToStudentSearch(landlordId)", y)
    y += SELF_STEP
    b.msg("m9", "displayReinstatementConfirmation('Landlord account reinstated successfully.')", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_reason", fy, y)
    return b.to_diagram(y + 40)


def build_ssd026():
    """Build SSD026: Manage Landlord Accounts (3 child pages in SRS order)."""
    return wrap_mxfile([build_ssd026_1(), build_ssd026_2(), build_ssd026_3()])


def build_ssd027():
    """Build SSD027: Report Landlord matching SRS §3.2.27 and AD027."""
    cx_act, cx_sy, page_w = 165, 675, 1140
    b = SsdBuilder("SSD027", "SSD027: Report Landlord", page_w, cx_act, "Student", cx_sy)
    y = 176
    b.msg("m1", "selectReportLandlord(targetLandlordId, optionalPropertyId)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyStudentAuthentication(session)", y)
    y += SELF_STEP

    f1_y = y
    y = b.open_frag("f_auth", "alt", 20, f1_y, 1100, "g_unauth", "[student session unauthenticated]", 235)
    b.msg("m3", "redirectToLoginPortal()", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider("d_auth", 20, y, 1100, "g_auth", "[student session authenticated]", 215, to_self=True)
    b.self_call("m4", "validateTargetExistsIsLandlordAndNotSelf(studentId, targetLandlordId)", y)
    y += SELF_STEP

    f2_y = y
    y = b.open_frag(
        "f_target",
        "alt",
        34,
        f2_y,
        1072,
        "g_target_bad",
        "[target invalid, not a landlord, or self-report attempt]",
        335,
    )
    b.msg("m5", "haltWithInvalidTargetOrSelfReportError(errorMessage)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_target",
        34,
        y,
        1072,
        "g_target_ok",
        "[valid target landlord and not reporting student's own account]",
        375,
    )

    f3_y = y
    y = b.open_frag(
        "f_listing",
        "opt",
        48,
        f3_y,
        1044,
        "g_listing",
        "[opened from a property listing page]",
        245,
        to_self=True,
    )
    b.self_call("m6", "preselectRelatedPropertyWithLandlord(targetLandlordId, propertyId)", y)
    b.close_frag("f_listing", f3_y, y + SELF_H + AFTER_SELF_PAD)
    y += SELF_STEP + 10

    b.msg(
        "m7",
        "displayReportForm(preselectedLandlord, optionalProperty, categories:\nFraud/Misrepresentation, Safety, Harassment, Payment Dispute, Unauthorized, Other)",
        S_RET,
        cx_sy,
        cx_act,
        y,
    )
    y += STEP + 10

    f4_y = y
    y = b.open_frag(
        "f_similar",
        "opt",
        48,
        f4_y,
        1044,
        "g_similar",
        "[existing open reports exist for target landlord]",
        295,
    )
    b.msg("m8", "notifyPendingInvestigationsWhilePermittingSubmission(openReportNotice)", S_RET, cx_sy, cx_act, y)
    b.close_frag("f_similar", f4_y, y + AFTER_MSG_PAD + 4)
    y += STEP

    b.msg("m9", "selectCategoryAndEnterDescription(incidentCategory, incidentDescription)", S_REQ, cx_act, cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m10", "validateCategorySelectionDescriptionPresenceAndLength(category, description)", y)
    y += SELF_STEP

    f5_y = y
    y = b.open_frag(
        "f_fields",
        "alt",
        48,
        f5_y,
        1044,
        "g_fields_bad",
        "[category or incident description missing or fails length constraints]",
        395,
    )
    b.msg("m11", "flagMissingOrInvalidFieldErrors(validationErrors)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_fields",
        48,
        y,
        1044,
        "g_fields_ok",
        "[category and description valid]",
        220,
    )
    b.msg("m12", "displayEvidenceUploadControlsAndSubmissionDeclaration()", S_RET, cx_sy, cx_act, y)
    y += STEP
    b.msg("m13", "submitReport(optionalEvidenceFiles, declarationAccepted)", S_REQ, cx_act, cx_sy, y)
    y += STEP

    f6_y = y
    y = b.open_frag(
        "f_evidence",
        "opt",
        62,
        f6_y,
        1016,
        "g_evidence",
        "[supporting evidence files attached]",
        245,
        to_self=True,
    )
    b.self_call("m14", "validateEvidenceFormatSizeAndCount(files, 'PDF/PNG/JPG', '<= 5 MB')", y)
    y += SELF_STEP

    f7_y = y
    y = b.open_frag(
        "f_file_ok",
        "alt",
        76,
        f7_y,
        988,
        "g_file_bad",
        "[unsupported format, size > 5 MB, or attachment count exceeded]",
        385,
    )
    b.msg("m15", "displayFileValidationError(unsupportedFormatOrSizeError)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + CLOSE_GAP

    y = b.add_divider(
        "d_file_ok",
        76,
        y,
        988,
        "g_file_ok",
        "[evidence files valid (PDF/PNG/JPG <= 5 MB)]",
        290,
        to_self=True,
    )
    b.self_call("m16", "storeEvidenceInSecurePrivateStorage(evidenceFiles)", y)
    y += SELF_STEP

    f8_y = y
    y = b.open_frag(
        "f_store",
        "opt",
        90,
        f8_y,
        960,
        "g_store_fail",
        "[evidence storage failure]",
        190,
    )
    b.msg("m17", "displayStorageRetryPromptWithoutCreatingIncompleteReport()", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 4
    b.close_frag("f_store", f8_y, y)
    y += CLOSE_GAP
    b.close_frag("f_file_ok", f7_y, y)
    y += CLOSE_GAP
    b.close_frag("f_evidence", f6_y, y)
    y += CLOSE_GAP + 6

    f9_y = y
    y = b.open_frag(
        "f_persist",
        "opt",
        62,
        f9_y,
        1016,
        "g_persist",
        "[no evidence attached or evidence stored successfully]",
        330,
        to_self=True,
    )
    b.self_call("m18", "createReportWithUuidAndSubmittedStatus(reportData, noAutoLandlordStatusChange)", y)
    y += SELF_STEP
    b.self_call("m19", "enforceConfidentialAccessControls(blockLandlordAccess, permitAdminReview)", y)
    y += SELF_STEP
    b.self_call("m20", "dispatchAdminReviewQueueNotification(reportId)", y)
    y += SELF_STEP
    b.msg("m21", "displaySubmissionConfirmation(uuidReferenceCode)", S_RET, cx_sy, cx_act, y)
    y += AFTER_MSG_PAD + 10
    b.close_frag("f_persist", f9_y, y)
    y += CLOSE_GAP

    b.close_frag("f_fields", f5_y, y)
    y += CLOSE_GAP
    b.close_frag("f_target", f2_y, y)
    y += CLOSE_GAP
    b.close_frag("f_auth", f1_y, y)
    return wrap_mxfile([b.to_diagram(y + 40)])


BUILDERS = [
    ("SSD024_Send_Message.drawio", build_ssd024),
    ("SSD025_Manage_Notifications.drawio", build_ssd025),
    ("SSD026_Manage_Landlord_Accounts.drawio", build_ssd026),
    ("SSD027_Report_Landlord.drawio", build_ssd027),
]


def main(out_dir="docs/diagrams/SSD"):
    """Write all four Batch 06 SSD .drawio files to out_dir."""
    out = Path(out_dir)
    out.mkdir(parents=True, exist_ok=True)
    for fname, builder in BUILDERS:
        (out / fname).write_text(builder(), encoding="utf-8", newline="\n")
    print(f"Wrote {len(BUILDERS)} SSD files to {out}")


if __name__ == "__main__":
    main()
