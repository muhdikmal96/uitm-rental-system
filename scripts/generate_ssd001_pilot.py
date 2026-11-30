"""Generate SSD001: Register Account System Sequence Diagram (.drawio) matching Pyxis/DSMS & §4.2."""

import os
from pathlib import Path
import xml.etree.ElementTree as ET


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


def build_ssd001():
    """Build the uncompressed Draw.io XML tree for SSD001: Register Account (R4 owner self-call tuning)."""
    page_w = 980

    s_title = (
        "text;html=1;align=center;verticalAlign=middle;resizable=0;points=[];"
        "autosize=1;strokeColor=none;fillColor=none;fontSize=17;fontStyle=1;"
        "fontFamily=Arial;fontColor=#000000;"
    )
    s_actor_icon = (
        "shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;"
        "fillColor=#FFFFFF;strokeColor=#000000;strokeWidth=1.4;"
    )
    s_actor_hdr = (
        "rounded=0;whiteSpace=wrap;html=0;align=center;verticalAlign=middle;"
        "fillColor=none;strokeColor=none;fontSize=13;fontStyle=1;"
        "fontFamily=Arial;fontColor=#000000;"
    )
    s_sys = (
        "rounded=0;whiteSpace=wrap;html=0;fillColor=#FFFFFF;strokeColor=#000000;"
        "strokeWidth=1.4;fontSize=13;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
    )
    s_life = "endArrow=none;dashed=1;html=1;strokeColor=#000000;strokeWidth=1.2;dashPattern=6 6;"
    s_req = (
        "html=0;verticalAlign=bottom;endArrow=classic;endFill=1;strokeColor=#000000;"
        "strokeWidth=1.2;fontSize=13;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
    )
    s_self = (
        "html=0;align=left;verticalAlign=middle;labelPosition=right;verticalLabelPosition=middle;"
        "endArrow=classic;endFill=1;strokeColor=#000000;strokeWidth=1.2;"
        "fontSize=13;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;"
    )
    s_ret = (
        "html=0;verticalAlign=bottom;endArrow=open;endFill=0;dashed=1;dashPattern=6 4;"
        "strokeColor=#000000;strokeWidth=1.2;fontSize=13;fontFamily=Arial;fontColor=#000000;"
        "labelBackgroundColor=#FFFFFF;"
    )
    s_frag = (
        "shape=umlFrame;whiteSpace=wrap;html=1;pointerEvents=0;recursiveResize=0;"
        "container=0;collapsible=0;width=48;height=22;fillColor=none;strokeColor=#000000;"
        "strokeWidth=1.2;fontSize=11;fontStyle=1;fontFamily=Arial;fontColor=#000000;"
    )
    s_guard = (
        "text;html=0;align=left;verticalAlign=middle;resizable=0;points=[];"
        "autosize=1;strokeColor=none;fillColor=#FFFFFF;fontSize=11;fontStyle=1;"
        "fontFamily=Arial;fontColor=#000000;"
    )
    s_div = "endArrow=none;dashed=1;html=1;dashPattern=6 6;strokeColor=#000000;strokeWidth=1.1;"

    # Two lifelines: Landlord / Student (cx=165), :System (cx=565, gap=400>=240)
    cx_act = 165
    cx_sy = 565

    actor_icon_w = 34
    actor_icon_h = 54
    actor_icon_y = 48
    actor_hdr_w = 190
    actor_hdr_h = 26
    actor_hdr_y = 104
    sys_w = 190
    sys_h = 44
    sys_y = 62
    life_top_act = 134
    life_top_sy = 106

    frames = []
    items = []

    STEP = 66
    SELF_H = 22
    SELF_ENTRY_MSG = 20  # horizontal request -> self-call top (label sits to the right, not above)
    SELF_STEP = 66       # self-call top -> next horizontal message (>= 65 px; 44 px clear below loop)
    FRAG_HDR_CLEAR = 48  # 22px header + 26px (>=25px)
    DIV_GUARD_GAP = 26   # >=25px below divider
    GUARD_TO_MSG = 38    # guard y -> horizontal msg y
    GUARD_TO_SELF = 10   # guard y -> self-call top (guard is left of :System, self-call label is right)
    AFTER_MSG_PAD = 15   # horizontal arrow y -> divider / close
    AFTER_SELF_PAD = 14  # self-call bottom -> alt frame top / close
    CLOSE_GAP = 10

    def open_frag(fid, label, x, y, w, guard_id, guard_text, guard_w, to_self=False):
        frames.append((fid, label, x, y, w))
        gy = y + FRAG_HDR_CLEAR
        items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w))
        return gy + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    def add_divider(did, x, y, w, guard_id, guard_text, guard_w, to_self=False):
        items.append(("div", did, x, y, x + w))
        gy = y + DIV_GUARD_GAP
        items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w))
        return gy + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    # Shared registration entry
    y = 172
    items.append(("msg", "m1", "openRegistrationPage()", s_req, cx_act, y, cx_sy, y))
    y += STEP
    items.append(("msg", "m2", "displayRegistrationChannels(Landlord, Student)", s_ret, cx_sy, y, cx_act, y))
    y += STEP

    # Outer alt: Landlord Email Registration vs Student Institutional Google SSO (x=20..960)
    f_main_x, f_main_y, f_main_w = 20, y - 34, 940
    y = open_frag("f_main", "alt", f_main_x, f_main_y, f_main_w, "g_ll", "[Landlord email registration]", 195)

    items.append(("msg", "m3", "selectLandlordChannel()", s_req, cx_act, y, cx_sy, y))
    y += STEP
    items.append(("msg", "m4", "displayLandlordForm()", s_ret, cx_sy, y, cx_act, y))
    y += STEP
    items.append((
        "msg",
        "m5",
        "submitRegistrationForm(fullName, email,\nphone, password, confirmPassword)",
        s_req,
        cx_act,
        y,
        cx_sy,
        y,
    ))
    y += SELF_ENTRY_MSG
    items.append((
        "self",
        "m6",
        "validateInputsAndEmail(formData)",
        cx_sy,
        y,
        cx_sy,
        y + SELF_H,
    ))
    y += SELF_H + AFTER_SELF_PAD

    # f_reg_val: 3-operand alt (invalid input | valid & duplicate email | valid & unique email) (x=34..946)
    f_rv_x, f_rv_y, f_rv_w = 34, y, 912
    y = open_frag(
        "f_reg_val",
        "alt",
        f_rv_x,
        f_rv_y,
        f_rv_w,
        "g_invalid",
        "[invalid input or password mismatch]",
        250,
    )
    items.append(("msg", "m7", "displayValidationAlert()", s_ret, cx_sy, y, cx_act, y))

    y = add_divider(
        "d_dup",
        f_rv_x,
        y + AFTER_MSG_PAD,
        f_rv_w,
        "g_dup",
        "[valid input and email already exists]",
        250,
    )
    items.append((
        "msg",
        "m8",
        "rejectRegistration('The email address\nis already registered.')",
        s_ret,
        cx_sy,
        y,
        cx_act,
        y,
    ))

    y = add_divider(
        "d_uniq",
        f_rv_x,
        y + AFTER_MSG_PAD,
        f_rv_w,
        "g_uniq",
        "[valid input and unique email]",
        210,
        to_self=True,
    )
    items.append(("self", "m9", "invokeUC002_SendVerificationCode(email)", cx_sy, y, cx_sy, y + SELF_H))
    y += SELF_H + AFTER_SELF_PAD

    # f_init_mail: initial UC002 observable outcome (x=48..932)
    f_im_x, f_im_y, f_im_w = 48, y, 884
    y = open_frag("f_init_mail", "alt", f_im_x, f_im_y, f_im_w, "g_init_fail", "[mail delivery failed]", 165)
    items.append(("msg", "m10", "promptRegistrationRetry(deliveryError)", s_ret, cx_sy, y, cx_act, y))

    y = add_divider("d_init_ok", f_im_x, y + AFTER_MSG_PAD, f_im_w, "g_init_ok", "[mail delivery succeeded]", 180)
    items.append(("msg", "m11", "displayOtpVerificationForm()", s_ret, cx_sy, y, cx_act, y))
    f_im_end = y + AFTER_MSG_PAD
    y = f_im_end + 14

    # f_otp_loop: explicit delivered OR pending resend-delivery state while unverified (x=48..932)
    f_loop_x, f_loop_y, f_loop_w = 48, y, 884
    y = open_frag(
        "f_otp_loop",
        "loop",
        f_loop_x,
        f_loop_y,
        f_loop_w,
        "g_otp_loop",
        "[while (current OTP delivered or resend delivery pending) and unverified]",
        420,
    )

    # f_otp_act: delivered-code submission vs eligible resend/retry request (x=62..918)
    f_act_x, f_act_y, f_act_w = 62, y - 14, 856
    y = open_frag("f_otp_act", "alt", f_act_x, f_act_y, f_act_w, "g_otp_sub", "[current OTP delivered and submit OTP]", 250)
    items.append(("msg", "m12", "submitOtp(otpCode)", s_req, cx_act, y, cx_sy, y))
    y += 28

    # f_otp_res: invalid/expired vs valid OTP (x=76..904)
    f_res_x, f_res_y, f_res_w = 76, y, 828
    y = open_frag("f_otp_res", "alt", f_res_x, f_res_y, f_res_w, "g_otp_bad", "[invalid or expired OTP]", 175)
    items.append(("msg", "m13", "promptOtpReentryOrResend()", s_ret, cx_sy, y, cx_act, y))

    y = add_divider("d_otp_ok", f_res_x, y + AFTER_MSG_PAD, f_res_w, "g_otp_ok", "[valid and unexpired OTP]", 185, to_self=True)
    items.append(("self", "m14", "saveVerifiedLandlord() &\nauthenticateSession()", cx_sy, y, cx_sy, y + SELF_H))
    y += SELF_STEP
    items.append(("msg", "m15", "redirectToLandlordDashboard(confirmation)", s_ret, cx_sy, y, cx_act, y))
    f_res_end = y + AFTER_MSG_PAD

    # Eligible resend or pending-retry operand inside f_otp_act
    y = add_divider(
        "d_resend",
        f_act_x,
        f_res_end + CLOSE_GAP,
        f_act_w,
        "g_resend",
        "[(OTP expired, resend offered, or resend delivery pending) & resend requested]",
        445,
    )
    items.append(("msg", "m16", "requestResendOtp()", s_req, cx_act, y, cx_sy, y))
    y += SELF_ENTRY_MSG
    items.append(("self", "m17", "invalidatePriorOtpAnd\nInvokeUC002(email)", cx_sy, y, cx_sy, y + SELF_H))
    y += SELF_H + AFTER_SELF_PAD

    # f_resend_mail: resend UC002 observable outcome (x=76..904)
    f_rm_x, f_rm_y, f_rm_w = 76, y, 828
    y = open_frag("f_resend_mail", "alt", f_rm_x, f_rm_y, f_rm_w, "g_res_fail", "[mail delivery failed]", 165)
    items.append(("msg", "m18", "promptResendRetry(deliveryError)", s_ret, cx_sy, y, cx_act, y))

    y = add_divider("d_res_ok", f_rm_x, y + AFTER_MSG_PAD, f_rm_w, "g_res_ok", "[mail delivery succeeded]", 180)
    items.append(("msg", "m19", "displayNewOtpSentNotice()", s_ret, cx_sy, y, cx_act, y))

    f_rm_end = y + AFTER_MSG_PAD
    f_act_end = f_rm_end + CLOSE_GAP
    f_loop_end = f_act_end + CLOSE_GAP
    f_rv_end = f_loop_end + CLOSE_GAP

    # Student Institutional Google SSO Channel
    y = add_divider(
        "d_main",
        f_main_x,
        f_rv_end + 14,
        f_main_w,
        "g_st",
        "[Student institutional Google SSO]",
        235,
    )
    items.append(("msg", "m20", "authenticateWithUitmGoogleSso(email, fullName)", s_req, cx_act, y, cx_sy, y))
    y += 28

    # f_dom: non-UiTM rejection vs valid @student.uitm.edu.my (x=34..946)
    f_dom_x, f_dom_y, f_dom_w = 34, y, 912
    y = open_frag(
        "f_dom",
        "alt",
        f_dom_x,
        f_dom_y,
        f_dom_w,
        "g_dom_bad",
        "[email does not end with @student.uitm.edu.my]",
        300,
    )
    y += 16
    items.append((
        "msg",
        "m21",
        "rejectAccess('Access restricted: Registration requires an\nofficial UiTM student email ending with @student.uitm.edu.my')",
        s_ret,
        cx_sy,
        y,
        cx_act,
        y,
    ))

    y = add_divider(
        "d_dom_ok",
        f_dom_x,
        y + AFTER_MSG_PAD,
        f_dom_w,
        "g_dom_ok",
        "[email ends with @student.uitm.edu.my]",
        255,
        to_self=True,
    )
    items.append((
        "self",
        "m22",
        "extractStudentIdAnd\nDetectGender(email, fullName)",
        cx_sy,
        y,
        cx_sy,
        y + SELF_H,
    ))
    y += SELF_H + AFTER_SELF_PAD

    # f_gen: gender detected vs gender unset (mandatory confirmation) (x=48..932)
    f_gen_x, f_gen_y, f_gen_w = 48, y, 884
    y = open_frag("f_gen", "alt", f_gen_x, f_gen_y, f_gen_w, "g_gen_ok", "[gender detected]", 135, to_self=True)
    items.append((
        "self",
        "m23",
        "saveVerifiedStudent(studentId, gender) &\nauthenticateSession()",
        cx_sy,
        y,
        cx_sy,
        y + SELF_H,
    ))
    y += SELF_STEP
    items.append(("msg", "m24", "redirectToAccommodationDirectory()", s_ret, cx_sy, y, cx_act, y))

    y = add_divider("d_gen_no", f_gen_x, y + AFTER_MSG_PAD, f_gen_w, "g_gen_no", "[gender unset]", 115, to_self=True)
    items.append((
        "self",
        "m25",
        "saveVerifiedStudent(gender=null),\nauthenticateSession() &\nlockListingsAccess()",
        cx_sy,
        y,
        cx_sy,
        y + SELF_H,
    ))
    y += SELF_STEP + 6
    items.append(("msg", "m26", "redirectToGenderConfirmation()", s_ret, cx_sy, y, cx_act, y))
    y += STEP
    items.append(("msg", "m27", "submitConfirmedGender(gender)", s_req, cx_act, y, cx_sy, y))
    y += SELF_ENTRY_MSG
    items.append(("self", "m28", "saveConfirmedGenderAnd\nUnlockListings(gender)", cx_sy, y, cx_sy, y + SELF_H))
    y += SELF_STEP
    items.append(("msg", "m29", "redirectToAccommodationDirectory()", s_ret, cx_sy, y, cx_act, y))

    f_gen_end = y + AFTER_MSG_PAD
    f_dom_end = f_gen_end + CLOSE_GAP
    f_main_end = f_dom_end + 14
    y_bot = f_main_end + 16
    page_h = y_bot + 24

    frame_heights = {
        "f_main": f_main_end - f_main_y,
        "f_reg_val": f_rv_end - f_rv_y,
        "f_init_mail": f_im_end - f_im_y,
        "f_otp_loop": f_loop_end - f_loop_y,
        "f_otp_act": f_act_end - f_act_y,
        "f_otp_res": f_res_end - f_res_y,
        "f_resend_mail": f_rm_end - f_rm_y,
        "f_dom": f_dom_end - f_dom_y,
        "f_gen": f_gen_end - f_gen_y,
    }

    mxfile = ET.Element(
        "mxfile",
        {
            "host": "app.diagrams.net",
            "modified": "2026-11-29T15:00:00.000Z",
            "agent": "Antigravity",
            "version": "24.7.17",
            "type": "device",
        },
    )
    diagram = ET.SubElement(
        mxfile,
        "diagram",
        {
            "id": "ssd001-register-account",
            "name": "SSD001: Register Account",
        },
    )
    model = ET.SubElement(
        diagram,
        "mxGraphModel",
        {
            "dx": str(page_w + 20),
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
            "pageWidth": str(page_w),
            "pageHeight": str(page_h),
            "math": "0",
            "shadow": "0",
            "background": "#FFFFFF",
        },
    )
    root = ET.SubElement(model, "root")
    ET.SubElement(root, "mxCell", {"id": "0"})
    ET.SubElement(root, "mxCell", {"id": "1", "parent": "0"})

    add_cell(root, "title", "SSD001: Register Account", s_title, vertex=True, x=(page_w - 320) // 2, y=14, w=320, h=30)

    # Actor stick figure (34x54 proportions preserved) + centered 190px actor header area
    add_cell(
        root,
        "h_act_icon",
        "",
        s_actor_icon,
        vertex=True,
        x=cx_act - actor_icon_w // 2,
        y=actor_icon_y,
        w=actor_icon_w,
        h=actor_icon_h,
    )
    add_cell(
        root,
        "h_act",
        "Landlord / Student",
        s_actor_hdr,
        vertex=True,
        x=cx_act - actor_hdr_w // 2,
        y=actor_hdr_y,
        w=actor_hdr_w,
        h=actor_hdr_h,
    )
    add_cell(
        root,
        "h_sy",
        ":System",
        s_sys,
        vertex=True,
        x=cx_sy - sys_w // 2,
        y=sys_y,
        w=sys_w,
        h=sys_h,
    )

    add_cell(root, "l_act", "", s_life, edge=True, x0=cx_act, y0=life_top_act, x1=cx_act, y1=y_bot)
    add_cell(root, "l_sy", "", s_life, edge=True, x0=cx_sy, y0=life_top_sy, x1=cx_sy, y1=y_bot)

    for fid, label, x, fy, w in frames:
        add_cell(root, fid, label, s_frag, vertex=True, x=x, y=fy, w=w, h=frame_heights[fid])

    for item in items:
        kind = item[0]
        if kind == "guard":
            _, gid, text, gx, gy, gw = item
            add_cell(root, gid, text, s_guard, vertex=True, x=gx, y=gy, w=gw, h=20)
        elif kind == "div":
            _, did, dx0, dy, dx1 = item
            add_cell(root, did, "", s_div, edge=True, x0=dx0, y0=dy, x1=dx1, y1=dy)
        elif kind == "msg":
            _, mid, text, style, x0, my0, x1, my1 = item
            add_cell(root, mid, text, style, edge=True, x0=x0, y0=my0, x1=x1, y1=my1)
        elif kind == "self":
            _, mid, text, x0, my0, x1, my1 = item
            add_cell(
                root,
                mid,
                text,
                s_self,
                edge=True,
                x0=x0,
                y0=my0,
                x1=x1,
                y1=my1,
                points=[(x0 + 46, my0), (x0 + 46, my1)],
                offset_x=8,
            )

    return mxfile


def main(out_dir="docs/diagrams/SSD"):
    """Generate and write SSD001_Register_Account.drawio to out_dir."""
    mxfile = build_ssd001()
    os.makedirs(out_dir, exist_ok=True)
    out_path = str(Path(out_dir) / "SSD001_Register_Account.drawio")
    ET.indent(mxfile, space="  ")
    ET.ElementTree(mxfile).write(out_path, encoding="utf-8", xml_declaration=True)
    print(f"OK: {out_path}")
    return out_path


if __name__ == "__main__":
    main()
