"""Generate SSD002-SSD005 System Sequence Diagrams (.drawio) matching Pyxis/DSMS & §4.2."""

import os
from pathlib import Path
import xml.etree.ElementTree as ET


# Shared layout & typography constants matching ratified SSD001 pilot
STEP = 66
SELF_H = 22
SELF_ENTRY_MSG = 20   # horizontal request -> right-facing :System self-call top
SELF_STEP = 66        # self-call top -> next message start (>= 65 px)
FRAG_HDR_CLEAR = 48   # 22px umlFrame tab + 26px clearance (>= 25 px)
DIV_GUARD_GAP = 26    # >= 25 px below divider
GUARD_TO_MSG = 38     # guard y -> horizontal message y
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
    """Helper to assemble a single-page uncompressed Draw.io System Sequence Diagram."""

    def __init__(self, diag_id, title, page_w, cx_act, actor_label, cx_sy, cx_adm=None, adm_label=None):
        """Initialize participant geometry and empty diagram collections."""
        self.diag_id = diag_id
        self.title = title
        self.page_w = page_w
        self.cx_act = cx_act
        self.actor_label = actor_label
        self.cx_sy = cx_sy
        self.cx_adm = cx_adm
        self.adm_label = adm_label
        self.frames = []
        self.frame_heights = {}
        self.items = []

    def open_frag(self, fid, label, x, y, w, guard_id, guard_text, guard_w, to_self=False):
        """Record an enclosing umlFrame and its top guard, returning next arrow y."""
        self.frames.append((fid, label, x, y, w))
        gy = y + FRAG_HDR_CLEAR
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w))
        return gy + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    def add_divider(self, did, x, y, w, guard_id, guard_text, guard_w, to_self=False):
        """Record an operand divider and its guard, returning next arrow y."""
        self.items.append(("div", did, x, y, x + w))
        gy = y + DIV_GUARD_GAP
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w))
        return gy + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    def msg(self, mid, text, style, x0, x1, y):
        """Append a horizontal message between two lifelines at vertical coordinate y."""
        self.items.append(("msg", mid, text, style, x0, y, x1, y))

    def self_call(self, mid, text, y):
        """Append a right-facing :System self-call starting at vertical coordinate y."""
        self.items.append(("self", mid, text, self.cx_sy, y, self.cx_sy, y + SELF_H))

    def close_frag(self, fid, fy, end_y):
        """Store computed frame height from its opening y and closing y."""
        self.frame_heights[fid] = end_y - fy

    def to_mxfile(self, y_bot):
        """Build and return the complete mxfile XML Element."""
        page_h = y_bot + 24
        actor_icon_w, actor_icon_h, actor_icon_y = 34, 54, 48
        actor_hdr_w, actor_hdr_h, actor_hdr_y = 190, 26, 104
        sys_w, sys_h, sys_y = 190, 44, 62
        life_top_act = 134
        life_top_sy = 106

        mxfile = ET.Element(
            "mxfile",
            {
                "host": "app.diagrams.net",
                "modified": "2026-11-29T15:40:00.000Z",
                "agent": "Antigravity",
                "version": "24.7.17",
                "type": "device",
            },
        )
        diagram = ET.SubElement(mxfile, "diagram", {"id": self.diag_id, "name": self.title})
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

        title_w = 420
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

        # Primary actor lifeline header (34x54 stick figure + 190px centered label)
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

        if self.cx_adm is not None:
            add_cell(
                root,
                "h_adm_icon",
                "",
                S_ACTOR_ICON,
                vertex=True,
                x=self.cx_adm - actor_icon_w // 2,
                y=actor_icon_y,
                w=actor_icon_w,
                h=actor_icon_h,
            )
            add_cell(
                root,
                "h_adm",
                self.adm_label,
                S_ACTOR_HDR,
                vertex=True,
                x=self.cx_adm - actor_hdr_w // 2,
                y=actor_hdr_y,
                w=actor_hdr_w,
                h=actor_hdr_h,
            )

        add_cell(root, "l_act", "", S_LIFE, edge=True, x0=self.cx_act, y0=life_top_act, x1=self.cx_act, y1=y_bot)
        add_cell(root, "l_sy", "", S_LIFE, edge=True, x0=self.cx_sy, y0=life_top_sy, x1=self.cx_sy, y1=y_bot)
        if self.cx_adm is not None:
            add_cell(root, "l_adm", "", S_LIFE, edge=True, x0=self.cx_adm, y0=life_top_act, x1=self.cx_adm, y1=y_bot)

        for fid, label, x, fy, w in self.frames:
            add_cell(root, fid, label, S_FRAG, vertex=True, x=x, y=fy, w=w, h=self.frame_heights[fid])

        for item in self.items:
            kind = item[0]
            if kind == "guard":
                _, gid, text, gx, gy, gw = item
                add_cell(root, gid, text, S_GUARD, vertex=True, x=gx, y=gy, w=gw, h=20)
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

        return mxfile


def build_ssd002():
    """Build SSD002: Send Verification Code matching SRS §3.2.2 and AD002."""
    b = SsdBuilder(
        diag_id="ssd002-send-verification-code",
        title="SSD002: Send Verification Code",
        page_w=980,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=565,
    )

    f_disp_x, f_disp_y, f_disp_w = 20, 152, 940
    b.open_frag(
        "f_dispatch",
        "opt",
        f_disp_x,
        f_disp_y,
        f_disp_w,
        "g_dispatch",
        "[initial registration invocation OR\n((OTP expired, resend offered, or resend delivery pending) & resend requested)]",
        470,
    )

    f_en_x, f_en_y, f_en_w = 36, f_disp_y + 92, 908
    y = b.open_frag("f_entry", "alt", f_en_x, f_en_y, f_en_w, "g_init", "[initial registration invocation]", 200)
    b.msg("m1", "sendVerificationCode(email)", S_REQ, b.cx_act, b.cx_sy, y)

    y = b.add_divider(
        "d_resend",
        f_en_x,
        y + AFTER_MSG_PAD,
        f_en_w,
        "g_resend",
        "[(OTP expired, resend offered, or resend delivery pending) & resend requested]",
        445,
    )
    b.msg("m2", "resendVerificationCode(email)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m3", "invalidatePriorOtp(email)", y)

    f_en_end = y + SELF_H + AFTER_SELF_PAD
    b.close_frag("f_entry", f_en_y, f_en_end)

    # Ensure >= 65 px start-to-start after self-call m3
    y = max(y + SELF_STEP, f_en_end + 28)
    b.self_call("m4", "generateAndStoreOtp(email,\n6-digit, 10-minExpiry)", y)
    y += SELF_STEP
    b.self_call("m5", "renderVerificationEmailTemplate(otpCode)", y)
    y += SELF_STEP
    b.self_call("m6", "dispatchVerificationEmail(email)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_del_x, f_del_y, f_del_w = 36, y, 908
    y = b.open_frag("f_delivery", "alt", f_del_x, f_del_y, f_del_w, "g_del_ok", "[mail delivery succeeded]", 175)
    b.msg("m7", "returnOtpDispatched(email, expiresAt)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_del_fail",
        f_del_x,
        y + AFTER_MSG_PAD,
        f_del_w,
        "g_del_fail",
        "[mail transport timeout or delivery rejection]",
        310,
        to_self=True,
    )
    b.self_call("m8", "logMailTransportFailure(email, error)", y)
    y += SELF_STEP
    b.msg("m9", "notifyUC001PromptRetry(deliveryError)", S_RET, b.cx_sy, b.cx_act, y)

    f_del_end = y + AFTER_MSG_PAD
    b.close_frag("f_delivery", f_del_y, f_del_end)

    f_disp_end = f_del_end + 14
    b.close_frag("f_dispatch", f_disp_y, f_disp_end)
    return b.to_mxfile(f_disp_end + 18)


def build_ssd003():
    """Build SSD003: View Profile matching SRS §3.2.3 and AD003."""
    b = SsdBuilder(
        diag_id="ssd003-view-profile",
        title="SSD003: View Profile",
        page_w=960,
        cx_act=165,
        actor_label="Student / Landlord / URHP Admin",
        cx_sy=565,
    )

    y = 172
    b.msg("m1", "clickProfileIcon()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyActiveSession()", y)
    y += SELF_H + AFTER_SELF_PAD

    f_sess_x, f_sess_y, f_sess_w = 20, y, 920
    y = b.open_frag("f_session", "alt", f_sess_x, f_sess_y, f_sess_w, "g_sess_exp", "[session expired]", 135)
    y += 14
    b.msg(
        "m3",
        "redirectToLogin('Your session has expired.\nPlease log in again.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider("d_sess_ok", f_sess_x, y + AFTER_MSG_PAD, f_sess_w, "g_sess_ok", "[active session valid]", 165)
    b.msg("m4", "displayUserAccountMenu()", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "selectViewProfile()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "retrieveAccountAttributes(userId)", y)
    y += SELF_STEP
    b.msg(
        "m7",
        "displayProfilePage(profileDetails,\nroleBadge, readOnlyIdentifiers)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_sess_end = y + AFTER_MSG_PAD
    b.close_frag("f_session", f_sess_y, f_sess_end)
    return b.to_mxfile(f_sess_end + 18)


def build_ssd004():
    """Build SSD004: Update Profile matching SRS §3.2.4 and AD004."""
    b = SsdBuilder(
        diag_id="ssd004-update-profile",
        title="SSD004: Update Profile",
        page_w=980,
        cx_act=165,
        actor_label="Student / Landlord / URHP Admin",
        cx_sy=565,
    )

    y = 172
    b.msg("m1", "navigateToEditProfile()", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayEditableProfileForm(currentProfile)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP

    # Optional new avatar upload (Steps 3, 3.1, 3.2, E3.1) before Save Changes
    f_up_x, f_up_y, f_up_w = 20, y - 34, 940
    y = b.open_frag("f_upload", "opt", f_up_x, f_up_y, f_up_w, "g_new_av", "[new avatar file uploaded]", 175)
    b.msg("m3", "uploadAvatar(avatarFile)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "validateAvatarFormatAndSize(avatarFile)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_av_x, f_av_y, f_av_w = 34, y, 912
    y = b.open_frag(
        "f_avatar",
        "alt",
        f_av_x,
        f_av_y,
        f_av_w,
        "g_av_bad",
        "[invalid avatar format or size > 5 MB]",
        260,
    )
    y += 14
    b.msg(
        "m5",
        "displayAvatarError('The avatar must be an image\n(JPEG, PNG, WebP) not exceeding 5MB.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_av_ok",
        f_av_x,
        y + AFTER_MSG_PAD,
        f_av_w,
        "g_av_ok",
        "[valid avatar (JPEG, PNG, WebP <= 5 MB)]",
        265,
        to_self=True,
    )
    b.self_call("m6", "saveUploadedAvatarToStorage(avatarFile)", y)
    f_av_end = y + SELF_H + AFTER_SELF_PAD
    f_up_end = f_av_end + CLOSE_GAP
    b.close_frag("f_avatar", f_av_y, f_av_end)
    b.close_frag("f_upload", f_up_y, f_up_end)

    # Save Changes path reachable only when no invalid upload halted the edit (Step 2 & Step 4)
    f_sv_x, f_sv_y, f_sv_w = 20, f_up_end + 14, 940
    y = b.open_frag(
        "f_save",
        "opt",
        f_sv_x,
        f_sv_y,
        f_sv_w,
        "g_save_ok",
        "[valid uploaded avatar stored or avatar unchanged]",
        315,
    )
    b.msg("m7", "clickSaveChanges(fullName, phone, email)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m8", "validateNameAndPhoneSyntax(fullName, phone)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_syn_x, f_syn_y, f_syn_w = 34, y, 912
    y = b.open_frag(
        "f_syntax",
        "alt",
        f_syn_x,
        f_syn_y,
        f_syn_w,
        "g_syn_bad",
        "[invalid name or contact number syntax]",
        265,
    )
    b.msg("m9", "displayInlineValidationAlert()", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_syn_ok",
        f_syn_x,
        y + AFTER_MSG_PAD,
        f_syn_w,
        "g_syn_ok",
        "[valid name and contact number syntax]",
        255,
    )

    f_em_x, f_em_y, f_em_w = 48, y - 12, 884
    y = b.open_frag(
        "f_email",
        "alt",
        f_em_x,
        f_em_y,
        f_em_w,
        "g_em_mod",
        "[Landlord modified email address]",
        220,
        to_self=True,
    )
    b.self_call("m10", "persistChangedEmailAnd\nResetVerification(profileData)", y)
    y += SELF_STEP
    b.msg("m11", "promptOtpEmailReverification()", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_em_same",
        f_em_x,
        y + AFTER_MSG_PAD,
        f_em_w,
        "g_em_same",
        "[Student email preserved or email unchanged]",
        295,
        to_self=True,
    )
    b.self_call("m12", "preserveStudentEmailAnd\nSaveUpdatedProfile(profileData)", y)
    y += SELF_STEP
    b.msg(
        "m13",
        "displayProfileUpdated('Profile updated\nsuccessfully.', updatedProfile)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_em_end = y + AFTER_MSG_PAD
    f_syn_end = f_em_end + CLOSE_GAP
    f_sv_end = f_syn_end + CLOSE_GAP
    b.close_frag("f_email", f_em_y, f_em_end)
    b.close_frag("f_syntax", f_syn_y, f_syn_end)
    b.close_frag("f_save", f_sv_y, f_sv_end)
    return b.to_mxfile(f_sv_end + 18)


def build_ssd005():
    """Build SSD005: Verify Landlord matching SRS §3.2.5 and AD005."""
    b = SsdBuilder(
        diag_id="ssd005-verify-landlord",
        title="SSD005: Verify Landlord",
        page_w=1100,
        cx_act=165,
        actor_label="Landlord / URHP Admin",
        cx_sy=565,
    )

    y = 172
    b.msg("m1", "navigateToIdentityVerification()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "checkCameraAccessPermission()", y)
    y += SELF_H + AFTER_SELF_PAD

    f_cam_x, f_cam_y, f_cam_w = 20, y, 1060
    y = b.open_frag("f_cam", "alt", f_cam_x, f_cam_y, f_cam_w, "g_cam_no", "[camera access denied]", 165)
    b.msg("m3", "promptEnableCameraAccess()", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider("d_cam_ok", f_cam_x, y + AFTER_MSG_PAD, f_cam_w, "g_cam_yes", "[camera access granted]", 165)
    b.msg("m4", "displayBiometricInterfaceAndViewfinder()", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "uploadMyKadImage(myKadImage)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateMyKadFormatAndSize(myKadImage)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_doc_x, f_doc_y, f_doc_w = 34, y, 1032
    y = b.open_frag(
        "f_doc",
        "alt",
        f_doc_x,
        f_doc_y,
        f_doc_w,
        "g_doc_bad",
        "[invalid MyKad format or size > 5 MB]",
        255,
    )
    b.msg("m7", "displayInvalidDocumentAlert()", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_doc_ok",
        f_doc_x,
        y + AFTER_MSG_PAD,
        f_doc_w,
        "g_doc_ok",
        "[valid MyKad (JPEG, PNG <= 5 MB)]",
        230,
        to_self=True,
    )
    b.self_call("m8", "storeTempMyKad(myKadImage)", y)
    y += SELF_STEP
    b.msg("m9", "captureLiveSelfie(liveSelfie)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m10", "storeTempSelfie(liveSelfie)", y)
    y += SELF_STEP
    b.msg("m11", "submitBiometricVerification()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m12", "detectFacialLandmarks(myKadImage, liveSelfie)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_face_x, f_face_y, f_face_w = 48, y, 1004
    y = b.open_frag(
        "f_face",
        "alt",
        f_face_x,
        f_face_y,
        f_face_w,
        "g_face_no",
        "[no clear face detected]",
        165,
    )
    y += 14
    b.msg(
        "m13",
        "displayFaceDetectionError('Face detection failed:\nPlease ensure an unobstructed, clearly visible face photo.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_face_ok",
        f_face_x,
        y + AFTER_MSG_PAD,
        f_face_w,
        "g_face_yes",
        "[clear faces detected]",
        155,
        to_self=True,
    )
    b.self_call("m14", "computeBiometricSimilarity(myKadImage, liveSelfie)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_mat_x, f_mat_y, f_mat_w = 62, y, 976
    y = b.open_frag(
        "f_match",
        "alt",
        f_mat_x,
        f_mat_y,
        f_mat_w,
        "g_match_ok",
        "[similarity score meets threshold]",
        225,
        to_self=True,
    )
    b.self_call("m15", "verifyLandlordGrantBadgeAnd\nUnlockPublishing(landlordId)", y)
    y += SELF_STEP
    b.self_call("m16", "removeTempSelfie(liveSelfie)", y)
    y += SELF_STEP
    b.msg(
        "m17",
        "displayVerificationSuccess('Biometric identity\nverified successfully.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_match_no",
        f_mat_x,
        y + AFTER_MSG_PAD,
        f_mat_w,
        "g_match_no",
        "[similarity score below threshold]",
        225,
    )
    y += 38
    b.msg(
        "m18",
        "displayFacialMismatchError('Face verification did not\nmeet the similarity threshold. Please ensure\nadequate lighting and retake your selfie.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += 30

    f_man_x, f_man_y, f_man_w = 76, y, 948
    y = b.open_frag(
        "f_manual",
        "alt",
        f_man_x,
        f_man_y,
        f_man_w,
        "g_man_no",
        "[retake selfie selected]",
        170,
    )
    b.msg("m19", "promptRetakeSelfieAndResubmit()", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_man_yes",
        f_man_x,
        y + AFTER_MSG_PAD,
        f_man_w,
        "g_man_yes",
        "[request manual administrative review]",
        255,
    )
    b.msg("m20", "requestManualReview()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m21", "queueManualVerificationRequest(landlordId,\nmyKadImage, liveSelfie)", y)
    y += SELF_STEP
    b.msg("m22", "notifyURHPAdminQueuedRequest(landlordId, requestId)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m23", "displayManualReviewPendingNotice()", S_RET, b.cx_sy, b.cx_act, y)

    f_man_end = y + AFTER_MSG_PAD
    f_mat_end = f_man_end + CLOSE_GAP
    f_face_end = f_mat_end + CLOSE_GAP
    f_doc_end = f_face_end + CLOSE_GAP
    f_cam_end = f_doc_end + CLOSE_GAP

    b.close_frag("f_manual", f_man_y, f_man_end)
    b.close_frag("f_match", f_mat_y, f_mat_end)
    b.close_frag("f_face", f_face_y, f_face_end)
    b.close_frag("f_doc", f_doc_y, f_doc_end)
    b.close_frag("f_cam", f_cam_y, f_cam_end)
    return b.to_mxfile(f_cam_end + 18)


SPECS = [
    ("SSD002_Send_Verification_Code.drawio", build_ssd002),
    ("SSD003_View_Profile.drawio", build_ssd003),
    ("SSD004_Update_Profile.drawio", build_ssd004),
    ("SSD005_Verify_Landlord.drawio", build_ssd005),
]


def main(out_dir="docs/diagrams/SSD"):
    """Generate and write SSD002-SSD005 Draw.io XML files into out_dir."""
    os.makedirs(out_dir, exist_ok=True)
    written = []
    for fname, builder_fn in SPECS:
        mxfile = builder_fn()
        out_path = str(Path(out_dir) / fname)
        ET.indent(mxfile, space="  ")
        ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)
        print(f"OK: {out_path}")
        written.append(out_path)
    return written


if __name__ == "__main__":
    main()
