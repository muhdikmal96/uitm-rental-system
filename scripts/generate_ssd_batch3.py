"""Generate SSD006-SSD012 System Sequence Diagrams (.drawio) matching Pyxis/DSMS & §4.2."""

import os
from pathlib import Path
import xml.etree.ElementTree as ET


# Shared layout & typography constants matching ratified SSD001-SSD005 baseline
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

    def open_frag(self, fid, label, x, y, w, guard_id, guard_text, guard_w, to_self=False, extra_guard_h=0):
        """Record an enclosing umlFrame and its top guard, returning next arrow y."""
        self.frames.append((fid, label, x, y, w))
        gy = y + FRAG_HDR_CLEAR
        gh = 20 + extra_guard_h
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w, gh))
        return gy + extra_guard_h + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    def add_divider(self, did, x, y, w, guard_id, guard_text, guard_w, to_self=False, extra_guard_h=0):
        """Record an operand divider and its guard, returning next arrow y."""
        self.items.append(("div", did, x, y, x + w))
        gy = y + DIV_GUARD_GAP
        gh = 20 + extra_guard_h
        self.items.append(("guard", guard_id, guard_text, x + 14, gy, guard_w, gh))
        return gy + extra_guard_h + (GUARD_TO_SELF if to_self else GUARD_TO_MSG)

    def msg(self, mid, text, style, x0, x1, y):
        """Append a horizontal message between two lifelines at vertical coordinate y."""
        self.items.append(("msg", mid, text, style, x0, y, x1, y))

    def self_call(self, mid, text, y):
        """Append a right-facing :System self-call starting at vertical coordinate y."""
        self.items.append(("self", mid, text, self.cx_sy, y, self.cx_sy, y + SELF_H))

    def close_frag(self, fid, fy, end_y):
        """Store computed frame height from its opening y and closing y."""
        self.frame_heights[fid] = end_y - fy

    def to_diagram(self, y_bot):
        """Build and return the <diagram> Element for this SSD page."""
        page_h = y_bot + 24
        actor_icon_w, actor_icon_h, actor_icon_y = 34, 54, 48
        actor_hdr_w, actor_hdr_h, actor_hdr_y = 220, 26, 104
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

        # Left external actor header (34x54 stick figure + >=190px centered label)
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
            "modified": "2026-11-29T20:20:00.000Z",
            "agent": "Antigravity",
            "version": "24.7.17",
            "type": "device",
        },
    )
    for diag in diagrams:
        mxfile.append(diag)
    return mxfile


def build_ssd006():
    """Build SSD006: Create Listing matching SRS §3.2.6 and AD006."""
    b = SsdBuilder(
        diag_id="ssd006-create-listing",
        title="SSD006: Create Listing",
        page_w=1120,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "clickAddNewProperty()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyLandlordIdentityStatus()", y)
    y += SELF_STEP
    b.msg("m3", "displayPropertyCreationForm()", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg(
        "m4",
        "enterListingDetailsAndAmenities(title, description,\naddress, rent, deposit, distance, furnishing, amenities)",
        S_REQ,
        b.cx_act,
        b.cx_sy,
        y,
    )
    y += SELF_ENTRY_MSG
    b.self_call("m5", "validateFieldsAndRecordAmenities(\nlistingDetails, furnishing, amenities)", y)
    y += SELF_STEP
    b.msg("m6", "uploadOwnershipDocument(ownershipDoc)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m7", "validateOwnershipDocumentFormatAndSize(ownershipDoc)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_doc_x, f_doc_y, f_doc_w = 20, y, 1080
    y = b.open_frag(
        "f_doc",
        "alt",
        f_doc_x,
        f_doc_y,
        f_doc_w,
        "g_doc_bad",
        "[missing or unsupported ownership document,\nwrong format, or size > 5 MB]",
        280,
        extra_guard_h=14,
    )
    y += 18
    b.msg(
        "m8",
        "displayOwnershipDocError('Proof of ownership\ndocument is required.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_doc_ok",
        f_doc_x,
        y + AFTER_MSG_PAD,
        f_doc_w,
        "g_doc_ok",
        "[valid ownership document (PDF, JPEG, PNG <= 5 MB)]",
        335,
        to_self=True,
    )
    b.self_call("m9", "storeOwnershipDocument(ownershipDoc)", y)
    y += SELF_STEP
    b.msg("m10", "uploadPropertyMedia(photos, optionalVideo)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m11", "validatePropertyPhotoCount(photos)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_ph_x, f_ph_y, f_ph_w = 34, y, 1052
    y = b.open_frag(
        "f_photo",
        "alt",
        f_ph_x,
        f_ph_y,
        f_ph_w,
        "g_ph_zero",
        "[zero property photos provided]",
        195,
    )
    y += 14
    b.msg(
        "m12",
        "displayMissingPhotoPrompt('At least one\nproperty photo must be provided.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_ph_ok",
        f_ph_x,
        y + AFTER_MSG_PAD,
        f_ph_w,
        "g_ph_ok",
        "[at least one property photo provided]",
        245,
        to_self=True,
    )
    b.self_call("m13", "validateMediaLimits(photos, optionalVideo)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_lim_x, f_lim_y, f_lim_w = 48, y, 1024
    y = b.open_frag(
        "f_limit",
        "alt",
        f_lim_x,
        f_lim_y,
        f_lim_w,
        "g_lim_bad",
        "[photos > 10 or walkthrough video > 25 MB]",
        265,
    )
    b.msg("m14", "displayUploadLimitError(limitViolationReason)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_lim_ok",
        f_lim_x,
        y + AFTER_MSG_PAD,
        f_lim_w,
        "g_lim_ok",
        "[1 to 10 photos & optional video <= 25 MB]",
        255,
        to_self=True,
    )
    b.self_call("m15", "storeMediaAndAssignCoverThumbnail(\nphotos, optionalVideo)", y)
    y += SELF_STEP
    b.msg("m16", "submitPropertyListingForm(listingPayload)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m17", "createPendingVerificationListing(listingData)", y)
    y += SELF_STEP
    b.self_call("m18", "queueListingForURHPAdminAudit(listingId)", y)
    y += SELF_STEP
    b.msg(
        "m19",
        "redirectToRoomInventory('Listing submitted successfully.\nPlease configure your room inventory.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_lim_end = y + AFTER_MSG_PAD
    f_ph_end = f_lim_end + CLOSE_GAP
    f_doc_end = f_ph_end + CLOSE_GAP
    b.close_frag("f_limit", f_lim_y, f_lim_end)
    b.close_frag("f_photo", f_ph_y, f_ph_end)
    b.close_frag("f_doc", f_doc_y, f_doc_end)
    return [b.to_diagram(f_doc_end + 18)]


def build_ssd007():
    """Build SSD007: View Listings matching SRS §3.2.7 and AD007."""
    b = SsdBuilder(
        diag_id="ssd007-view-listings",
        title="SSD007: View Listings",
        page_w=1080,
        cx_act=165,
        actor_label="Student / Landlord / URHP Admin",
        cx_sy=585,
    )

    y = 172
    b.msg(
        "m1",
        "navigateToAccommodationDirectory(\nkeywords, maxRent, furnishing, sortOrder)",
        S_REQ,
        b.cx_act,
        b.cx_sy,
        y,
    )
    y += SELF_ENTRY_MSG
    b.self_call("m2", "identifyActorRoleAndAuthState()", y)
    y += SELF_H + AFTER_SELF_PAD

    f_role_x, f_role_y, f_role_w = 20, y, 1040
    y = b.open_frag("f_role", "alt", f_role_x, f_role_y, f_role_w, "g_stu", "[Student actor]", 115, to_self=True)
    b.self_call("m3", "filterVerifiedListingsByStudentGender(\ngenderScope, filters, sortOrder)", y)

    y = b.add_divider(
        "d_ll",
        f_role_x,
        max(y + SELF_H + AFTER_SELF_PAD + 6, y + SELF_STEP - DIV_GUARD_GAP - GUARD_TO_SELF),
        f_role_w,
        "g_ll",
        "[Landlord actor]",
        120,
        to_self=True,
    )
    b.self_call("m4", "retrieveOwnedPortfolioByStatus(\nlandlordId, Verified, Pending Verification, Rejected)", y)

    y = b.add_divider(
        "d_adm",
        f_role_x,
        max(y + SELF_H + AFTER_SELF_PAD + 6, y + SELF_STEP - DIV_GUARD_GAP - GUARD_TO_SELF),
        f_role_w,
        "g_adm",
        "[URHP Admin actor]",
        135,
        to_self=True,
    )
    b.self_call("m5", "retrieveMasterDirectoryWithModerationControls(\nfilters, sortOrder)", y)

    f_role_end = y + SELF_H + AFTER_SELF_PAD + 6
    b.close_frag("f_role", f_role_y, f_role_end)

    y = max(y + SELF_STEP, f_role_end + 14)
    b.self_call("m6", "calculateRealTimeRoomVacancies(listings)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_res_x, f_res_y, f_res_w = 20, y, 1040
    y = b.open_frag(
        "f_results",
        "alt",
        f_res_x,
        f_res_y,
        f_res_w,
        "g_empty",
        "[zero matching listings found]",
        190,
    )
    y += 14
    b.msg(
        "m7",
        "displayEmptyCatalogState('No accommodation listings\nmatch your selected search criteria.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_match",
        f_res_x,
        y + AFTER_MSG_PAD,
        f_res_w,
        "g_match",
        "[one or more matching listings found]",
        235,
    )
    y += 14
    b.msg(
        "m8",
        "displayPaginatedListingCards(coverPhotos,\nmonthlyRent, campusDistance, vacancyBadges)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_dr_x, f_dr_y, f_dr_w = 34, y + AFTER_MSG_PAD, 1012
    y = b.open_frag("f_disp_role", "alt", f_dr_x, f_dr_y, f_dr_w, "g_disp_ll", "[Landlord actor]", 120)
    y += 14
    b.msg(
        "m9",
        "displayOwnedPortfolioByStatus(listings,\nVerified, Pending Verification, Rejected)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider("d_disp_adm", f_dr_x, y + AFTER_MSG_PAD, f_dr_w, "g_disp_adm", "[URHP Admin actor]", 135)
    y += 14
    b.msg(
        "m10",
        "displayMasterDirectoryWithControls(allListings,\nmoderationControls, verificationControls)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_dr_end = y + AFTER_MSG_PAD
    b.close_frag("f_disp_role", f_dr_y, f_dr_end)
    y = max(y + STEP, f_dr_end + 14)

    f_det_x, f_det_y, f_det_w = 34, y, 1012
    y = b.open_frag("f_detail", "opt", f_det_x, f_det_y, f_det_w, "g_det", "[actor selects a listing card]", 195)
    b.msg("m11", "selectListingCard(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m12", "retrievePropertyDetailsAndMedia(listingId)", y)
    y += SELF_STEP
    b.msg("m13", "displayPropertyDetailsPage(fullSpecifications)", S_RET, b.cx_sy, b.cx_act, y)

    f_det_end = y + AFTER_MSG_PAD
    f_res_end = f_det_end + CLOSE_GAP
    b.close_frag("f_detail", f_det_y, f_det_end)
    b.close_frag("f_results", f_res_y, f_res_end)
    return [b.to_diagram(f_res_end + 18)]


def build_ssd008():
    """Build SSD008: Update Listing matching SRS §3.2.8 and AD008."""
    b = SsdBuilder(
        diag_id="ssd008-update-listing",
        title="SSD008: Update Listing",
        page_w=1080,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "selectEditListing(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "verifyLandlordOwnership(landlordId, listingId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_auth_x, f_auth_y, f_auth_w = 20, y, 1040
    y = b.open_frag(
        "f_auth",
        "alt",
        f_auth_x,
        f_auth_y,
        f_auth_w,
        "g_unauth",
        "[landlord does not own target listing]",
        225,
    )
    b.msg("m3", "denyAccessWithAuthorizationError(unauthorizedMsg)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_own",
        f_auth_x,
        y + AFTER_MSG_PAD,
        f_auth_w,
        "g_own",
        "[landlord owns target listing]",
        195,
    )
    b.msg("m4", "displayPrefilledEditForm(currentListingData)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg(
        "m5",
        "modifyDetailsOrUploadPhotos(updatedFields,\nreplacementPhotos)",
        S_REQ,
        b.cx_act,
        b.cx_sy,
        y,
    )
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateUpdatedInputsAndMedia(\nupdatedFields, replacementPhotos)", y)
    y += SELF_H + AFTER_SELF_PAD + 6

    f_val_x, f_val_y, f_val_w = 34, y, 1012
    y = b.open_frag(
        "f_valid",
        "alt",
        f_val_x,
        f_val_y,
        f_val_w,
        "g_val_bad",
        "[missing required fields or invalid numeric/media inputs]",
        345,
    )
    b.msg("m7", "highlightInlineValidationErrors(fieldErrors)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_val_ok",
        f_val_x,
        y + AFTER_MSG_PAD,
        f_val_w,
        "g_val_ok",
        "[all updated inputs and media valid]",
        235,
    )
    b.msg("m8", "clickSaveChanges(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP - 32

    f_sc_x, f_sc_y, f_sc_w = 48, y, 984
    y = b.open_frag(
        "f_scope",
        "alt",
        f_sc_x,
        f_sc_y,
        f_sc_w,
        "g_price",
        "[only rental price updated without structural modification]",
        345,
        to_self=True,
    )
    b.self_call("m9", "savePriceUpdatePreserveActiveVerification(\nlistingId, monthlyRent)", y)

    y = b.add_divider(
        "d_ordinary",
        f_sc_x,
        max(y + SELF_H + AFTER_SELF_PAD + 6, y + SELF_STEP - DIV_GUARD_GAP - GUARD_TO_SELF - 14),
        f_sc_w,
        "g_ordinary",
        "[ordinary detail, amenity, or photo edit\nwithout core structural or ownership changes]",
        305,
        to_self=True,
        extra_guard_h=14,
    )
    b.self_call("m10", "saveUpdatedListingData(listingId, updatedData)", y)

    y = b.add_divider(
        "d_struct",
        f_sc_x,
        max(y + SELF_H + AFTER_SELF_PAD + 6, y + SELF_STEP - DIV_GUARD_GAP - GUARD_TO_SELF - 14),
        f_sc_w,
        "g_struct",
        "[core structural or ownership changes\n(document revisions follow UC010)]",
        275,
        to_self=True,
        extra_guard_h=14,
    )
    b.self_call("m11", "saveChangesAndFlagForReverification(\nlistingId, updatedData)", y)

    f_sc_end = y + SELF_H + AFTER_SELF_PAD + 6
    b.close_frag("f_scope", f_sc_y, f_sc_end)

    y = max(y + SELF_STEP, f_sc_end + 26)
    b.msg(
        "m12",
        "displayUpdateConfirmation('Property listing updated successfully.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_val_end = y + AFTER_MSG_PAD
    f_auth_end = f_val_end + CLOSE_GAP
    b.close_frag("f_valid", f_val_y, f_val_end)
    b.close_frag("f_auth", f_auth_y, f_auth_end)
    return [b.to_diagram(f_auth_end + 18)]


def build_ssd009():
    """Build SSD009: Archive Listing matching SRS §3.2.9 and AD009."""
    b = SsdBuilder(
        diag_id="ssd009-archive-listing",
        title="SSD009: Archive Listing",
        page_w=1120,
        cx_act=165,
        actor_label="Landlord / URHP Admin",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "navigateToPropertiesDashboard()", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayManageablePropertyListings(listings)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP - 32

    f_act_x, f_act_y, f_act_w = 20, y, 1080
    y = b.open_frag(
        "f_action",
        "alt",
        f_act_x,
        f_act_y,
        f_act_w,
        "g_archive",
        "[Landlord or URHP Admin archives listing]",
        255,
    )
    b.msg("m3", "selectArchiveListing(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg(
        "m4",
        "displayArchivalConfirmationPrompt(\nhistoryPreservationNotice)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m5", "confirmArchival(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "verifyActorAuthorityAndActiveTenancies(\nactorId, listingId)", y)
    y += SELF_H + AFTER_SELF_PAD + 6

    f_ten_x, f_ten_y, f_ten_w = 34, y, 1052
    y = b.open_frag(
        "f_tenancy",
        "alt",
        f_ten_x,
        f_ten_y,
        f_ten_w,
        "g_ten_yes",
        "[active student tenancy contracts exist]",
        245,
    )
    y += 14
    b.msg(
        "m7",
        "blockArchivalWithAlert('Cannot archive property\nwith active tenancy contracts.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_ten_no",
        f_ten_x,
        y + AFTER_MSG_PAD,
        f_ten_w,
        "g_ten_no",
        "[no active student tenancy contracts]",
        235,
        to_self=True,
    )
    b.self_call("m8", "setArchivalTimestampAndHideFromDirectory(\nlistingId)", y)
    y += SELF_H + AFTER_SELF_PAD + 6

    f_adm_x, f_adm_y, f_adm_w = 48, y, 1024
    y = b.open_frag(
        "f_admin_mod",
        "opt",
        f_adm_x,
        f_adm_y,
        f_adm_w,
        "g_adm_mod",
        "[URHP Admin moderation archival]",
        215,
        to_self=True,
    )
    b.self_call("m9", "dispatchExplanatoryNotificationToLandlord(\nlistingId, moderationReason)", y)
    f_adm_end = y + SELF_H + AFTER_SELF_PAD + 6
    b.close_frag("f_admin_mod", f_adm_y, f_adm_end)

    y = max(y + SELF_STEP, f_adm_end + 26)
    b.msg(
        "m10",
        "displayArchivalConfirmation('Listing archived successfully.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_ten_end = y + AFTER_MSG_PAD
    b.close_frag("f_tenancy", f_ten_y, f_ten_end)

    y = b.add_divider(
        "d_restore",
        f_act_x,
        f_ten_end + CLOSE_GAP,
        f_act_w,
        "g_restore",
        "[Landlord restores archived listing]",
        225,
    )
    b.msg("m11", "selectRestoreListing(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m12", "verifyLandlordIdentityAndApprovalStatus(landlordId)", y)
    y += SELF_H + AFTER_SELF_PAD + 6

    f_rst_x, f_rst_y, f_rst_w = 34, y, 1052
    y = b.open_frag(
        "f_restore_auth",
        "alt",
        f_rst_x,
        f_rst_y,
        f_rst_w,
        "g_rst_bad",
        "[landlord identity or landlord approval status invalid]",
        335,
    )
    b.msg("m13", "denyRestorationAlert(invalidIdentityOrApproval)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_rst_ok",
        f_rst_x,
        y + AFTER_MSG_PAD,
        f_rst_w,
        "g_rst_ok",
        "[landlord identity and landlord approval status valid]",
        315,
        to_self=True,
    )
    b.self_call("m14", "clearArchivalTimestampAndRestoreVisibility(\nlistingId)", y)
    y += SELF_STEP
    b.msg(
        "m15",
        "displayRestoreConfirmation('Listing restored successfully.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_rst_end = y + AFTER_MSG_PAD
    f_act_end = f_rst_end + CLOSE_GAP
    b.close_frag("f_restore_auth", f_rst_y, f_rst_end)
    b.close_frag("f_action", f_act_y, f_act_end)
    return [b.to_diagram(f_act_end + 18)]


def build_ssd010():
    """Build SSD010: Resubmit Listing matching SRS §3.2.10 and AD010."""
    b = SsdBuilder(
        diag_id="ssd010-resubmit-listing",
        title="SSD010: Resubmit Listing",
        page_w=1100,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "navigateToRejectedListings()", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayRejectedListingsWithReasons(rejectedList)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m3", "selectRectifyAndResubmit(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m4", "verifyRejectedListingEligibility(landlordId, listingId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_el_x, f_el_y, f_el_w = 20, y, 1060
    y = b.open_frag(
        "f_elig",
        "alt",
        f_el_x,
        f_el_y,
        f_el_w,
        "g_inelig",
        "[listing not owned or not in Rejected status]",
        270,
    )
    b.msg("m5", "displayIneligibleListingError(ineligibleListingMsg)", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_elig_ok",
        f_el_x,
        y + AFTER_MSG_PAD,
        f_el_w,
        "g_elig_ok",
        "[owned listing in Rejected status]",
        220,
    )
    b.msg(
        "m6",
        "displayListingEditFormWithFeedback(\nlistingData, rejectionFeedback)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m7", "uploadCorrectedOwnershipDocument(ownershipDoc)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m8", "validateDocumentFormatAndSize(ownershipDoc)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_doc_x, f_doc_y, f_doc_w = 34, y, 1032
    y = b.open_frag(
        "f_doc",
        "alt",
        f_doc_x,
        f_doc_y,
        f_doc_w,
        "g_doc_bad",
        "[document missing, invalid format, or size > 5 MB]",
        310,
    )
    y += 14
    b.msg(
        "m9",
        "displayDocumentError('Please upload an\nupdated verification document.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_doc_ok",
        f_doc_x,
        y + AFTER_MSG_PAD,
        f_doc_w,
        "g_doc_ok",
        "[valid replacement document (PDF, JPEG, PNG <= 5 MB)]",
        335,
        to_self=True,
    )
    b.self_call("m10", "replaceVerificationDocumentInStorage(\nlistingId, ownershipDoc)", y)
    y += SELF_STEP
    b.msg("m11", "submitResubmissionNotes(rectificationNotes)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m12", "setPendingVerificationAndRecordNotes(\nlistingId, rectificationNotes, timestamp)", y)
    y += SELF_STEP
    b.self_call("m13", "dispatchAuditNotificationToURHPAdmin(listingId)", y)
    y += SELF_STEP
    b.msg(
        "m14",
        "displayResubmissionConfirmation('Listing resubmitted\nsuccessfully for administrative review.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_doc_end = y + AFTER_MSG_PAD
    f_el_end = f_doc_end + CLOSE_GAP
    b.close_frag("f_doc", f_doc_y, f_doc_end)
    b.close_frag("f_elig", f_el_y, f_el_end)
    return [b.to_diagram(f_el_end + 18)]


def build_ssd011():
    """Build SSD011: Verify Listing matching SRS §3.2.11 and AD011."""
    b = SsdBuilder(
        diag_id="ssd011-verify-listing",
        title="SSD011: Verify Listing",
        page_w=1100,
        cx_act=165,
        actor_label="URHP Admin",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "navigateToPropertyVerificationQueue()", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrievePendingListingsOrderedBySubmission()", y)
    y += SELF_STEP
    b.msg("m3", "displayPendingVerificationQueue(pendingListings)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m4", "selectPendingListingForReview(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg(
        "m5",
        "displayPropertyDetailsMediaAndOwnershipDoc(\npropertyDetails, media, utilityBill)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg(
        "m6",
        "auditBillNameAddressAndAccountAgainstRecords(\nlistingId, utilityBill, landlordRecords)",
        S_REQ,
        b.cx_act,
        b.cx_sy,
        y,
    )
    y += STEP
    b.msg(
        "m7",
        "displayVerificationDecisionControls(approveReject)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP - 32

    f_dec_x, f_dec_y, f_dec_w = 20, y, 1060
    y = b.open_frag(
        "f_decision",
        "alt",
        f_dec_x,
        f_dec_y,
        f_dec_w,
        "g_approve",
        "[URHP Admin approves listing]",
        195,
    )
    b.msg("m8", "confirmApproveListing(listingId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m9", "updateListingStatusVerifiedAndPublish(listingId)", y)
    y += SELF_STEP
    b.self_call("m10", "dispatchApprovalNotificationToLandlord(\nlistingId, landlordId)", y)
    y += SELF_STEP
    b.msg(
        "m11",
        "displayApprovalConfirmation('Property listing\napproved and published successfully.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_reject",
        f_dec_x,
        y + AFTER_MSG_PAD,
        f_dec_w,
        "g_reject",
        "[URHP Admin rejects listing]",
        185,
    )
    b.msg("m12", "submitRejectListing(listingId, rejectionReason)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m13", "validateRejectionReasonNonEmpty(rejectionReason)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_rsn_x, f_rsn_y, f_rsn_w = 34, y, 1032
    y = b.open_frag(
        "f_reason",
        "alt",
        f_rsn_x,
        f_rsn_y,
        f_rsn_w,
        "g_rsn_empty",
        "[rejection reason is empty]",
        185,
    )
    b.msg("m14", "haltRejectionWithAlert('Rejection reason is required.')", S_RET, b.cx_sy, b.cx_act, y)

    y = b.add_divider(
        "d_rsn_ok",
        f_rsn_x,
        y + AFTER_MSG_PAD,
        f_rsn_w,
        "g_rsn_ok",
        "[rejection reason is non-empty]",
        205,
        to_self=True,
    )
    b.self_call("m15", "updateStatusRejectedAndStoreFeedback(\nlistingId, rejectionReason)", y)
    y += SELF_STEP
    b.self_call("m16", "notifyLandlordWithRectificationGuidance(\nlistingId, rejectionReason)", y)
    y += SELF_STEP
    b.msg("m17", "displayRejectionRecordedConfirmation(listingId)", S_RET, b.cx_sy, b.cx_act, y)

    f_rsn_end = y + AFTER_MSG_PAD
    f_dec_end = f_rsn_end + CLOSE_GAP
    b.close_frag("f_reason", f_rsn_y, f_rsn_end)
    b.close_frag("f_decision", f_dec_y, f_dec_end)
    return [b.to_diagram(f_dec_end + 18)]


def build_ssd012_1():
    """Build SSD012.1: Create Room matching SRS §3.2.12.1 and AD012.1."""
    b = SsdBuilder(
        diag_id="ssd012-1-create-room",
        title="SSD012.1: Create Room",
        page_w=1100,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "selectRoomInventoryTab(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayRoomInventoryManagementView(rooms)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP - 32

    f_mod_x, f_mod_y, f_mod_w = 20, y, 1060
    y = b.open_frag(
        "f_mode",
        "alt",
        f_mod_x,
        f_mod_y,
        f_mod_w,
        "g_custom",
        "[manual custom room creation selected]",
        245,
    )
    b.msg("m3", "selectAddCustomRoom()", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m4", "displayRoomCreationFormModal()", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "saveCustomRoom(roomName, capacity)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "validateRoomNameAndCapacity(roomName, capacity)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_val_x, f_val_y, f_val_w = 34, y, 1032
    y = b.open_frag(
        "f_valid",
        "alt",
        f_val_x,
        f_val_y,
        f_val_w,
        "g_val_bad",
        "[room name empty, room name > 100 chars,\nor capacity not an integer in 1..6]",
        270,
        extra_guard_h=14,
    )
    y += 14
    b.msg(
        "m7",
        "displayValidationAlert('Capacity must be\nan integer between 1 and 6.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_val_ok",
        f_val_x,
        y + AFTER_MSG_PAD,
        f_val_w,
        "g_val_ok",
        "[non-empty room name (<= 100 chars)\nand integer capacity in 1..6]",
        245,
        to_self=True,
        extra_guard_h=14,
    )
    b.self_call("m8", "saveSharedRoomAndRecalculateCapacityAndVacancy(\npropertyId, roomName, capacity)", y)
    y += SELF_STEP + 6
    b.msg(
        "m9",
        "displayRoomCreatedConfirmation(\n'New room added successfully.', totalCapacity, vacancy)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_val_end = y + AFTER_MSG_PAD
    b.close_frag("f_valid", f_val_y, f_val_end)

    y = b.add_divider(
        "d_auto",
        f_mod_x,
        f_val_end + CLOSE_GAP,
        f_mod_w,
        "g_auto",
        "[property has zero configured rooms\n& auto-generate selected]",
        255,
        extra_guard_h=14,
    )
    b.msg("m10", "selectAutoGenerateRooms(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m11", "autoGenerateRoomsAndRecalculateCapacityAndVacancy(\npropertyId, roomCount, capacity=2)", y)
    y += SELF_STEP + 6
    b.msg(
        "m12",
        "displayAutoGeneratedRoomsConfirmation(\n'New room added successfully.', createdRooms,\ntotalCapacity, vacancy)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_mod_end = y + AFTER_MSG_PAD
    b.close_frag("f_mode", f_mod_y, f_mod_end)
    return b.to_diagram(f_mod_end + 18)


def build_ssd012_2():
    """Build SSD012.2: View Rooms matching SRS §3.2.12.2 and AD012.2."""
    b = SsdBuilder(
        diag_id="ssd012-2-view-rooms",
        title="SSD012.2: View Rooms",
        page_w=1080,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "navigateToRoomInventoryTab(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m2", "retrieveRoomInventoryAndActiveTenants(propertyId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_rm_x, f_rm_y, f_rm_w = 20, y, 1040
    y = b.open_frag(
        "f_rooms",
        "alt",
        f_rm_x,
        f_rm_y,
        f_rm_w,
        "g_empty",
        "[zero rooms configured for property]",
        225,
    )
    y += 14
    b.msg(
        "m3",
        "displayEmptyInventoryMessage('No rooms configured yet.\nClick Add Room or Auto-Generate Rooms to set up inventory.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_has_rooms",
        f_rm_x,
        y + AFTER_MSG_PAD,
        f_rm_w,
        "g_has_rooms",
        "[one or more rooms configured]",
        205,
    )
    y += 14
    b.msg(
        "m4",
        "displayRoomsWithCapacityAndVacancy(\nroomName, capacity, activeOccupants, vacancy)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP - 32

    f_occ_x, f_occ_y, f_occ_w = 34, y, 1012
    y = b.open_frag(
        "f_occ",
        "opt",
        f_occ_x,
        f_occ_y,
        f_occ_w,
        "g_occ",
        "[landlord inspects occupied room slots]",
        235,
    )
    b.msg("m5", "inspectRoomCardsAndAllocations(roomId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg(
        "m6",
        "displayOccupantDetails(name, matricNumber, tenancyPeriod)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_occ_end = y + AFTER_MSG_PAD
    f_rm_end = f_occ_end + CLOSE_GAP
    b.close_frag("f_occ", f_occ_y, f_occ_end)
    b.close_frag("f_rooms", f_rm_y, f_rm_end)
    return b.to_diagram(f_rm_end + 18)


def build_ssd012_3():
    """Build SSD012.3: Assign Tenant matching SRS §3.2.12.3 and AD012.3."""
    b = SsdBuilder(
        diag_id="ssd012-3-assign-tenant",
        title="SSD012.3: Assign Tenant",
        page_w=1120,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "selectRoomInventoryTab(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayConfiguredRoomsAndVacancy(rooms)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m3", "clickAssignTenant(roomId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m4", "displayTenantAssignmentModal(registeredStudents)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m5", "confirmTenantAssignment(studentId, privateRoomFlag)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "verifyStudentNotActiveInProperty(studentId, propertyId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_dup_x, f_dup_y, f_dup_w = 20, y, 1080
    y = b.open_frag(
        "f_dup",
        "alt",
        f_dup_x,
        f_dup_y,
        f_dup_w,
        "g_dup",
        "[student already assigned to a room in property]",
        285,
    )
    y += 14
    b.msg(
        "m7",
        "displayDuplicateOccupantError('This student is already\nassigned to a room in this house.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_not_dup",
        f_dup_x,
        y + AFTER_MSG_PAD,
        f_dup_w,
        "g_not_dup",
        "[student not active in property]",
        205,
    )

    f_mod_x, f_mod_y, f_mod_w = 34, y - 14, 1052
    y = b.open_frag(
        "f_mode",
        "alt",
        f_mod_x,
        f_mod_y,
        f_mod_w,
        "g_shared",
        "[shared room assignment (privateRoomFlag = false)]",
        305,
        to_self=True,
    )
    b.self_call("m8", "checkActiveOccupantsBelowCapacity(roomId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_cap_x, f_cap_y, f_cap_w = 48, y, 1024
    y = b.open_frag(
        "f_cap",
        "alt",
        f_cap_x,
        f_cap_y,
        f_cap_w,
        "g_cap_full",
        "[active occupants >= room capacity]",
        235,
    )
    y += 14
    b.msg(
        "m9",
        "displayCapacityExhaustedError('This room has already\nreached its maximum capacity.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_cap_ok",
        f_cap_x,
        y + AFTER_MSG_PAD,
        f_cap_w,
        "g_cap_ok",
        "[active occupants < room capacity]",
        225,
        to_self=True,
    )
    b.self_call("m10", "createSharedTenancyAndDecrementVacancy(\nroomId, studentId, shares=1)", y)
    y += SELF_STEP
    b.self_call("m11", "refreshPropertyVacancyCounters(propertyId)", y)
    y += SELF_STEP
    b.msg(
        "m12",
        "displayAssignmentSuccess('Student successfully\nassigned to [Room Name].', propertyVacancy)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_cap_end = y + AFTER_MSG_PAD
    b.close_frag("f_cap", f_cap_y, f_cap_end)

    y = b.add_divider(
        "d_priv",
        f_mod_x,
        f_cap_end + CLOSE_GAP,
        f_mod_w,
        "g_priv",
        "[private room assignment (privateRoomFlag = true)]",
        305,
        to_self=True,
    )
    b.self_call("m13", "checkRoomZeroActiveOccupants(roomId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_emp_x, f_emp_y, f_emp_w = 48, y, 1024
    y = b.open_frag(
        "f_empty",
        "alt",
        f_emp_x,
        f_emp_y,
        f_emp_w,
        "g_occ_yes",
        "[another student currently occupies room]",
        255,
    )
    y += 28
    b.msg(
        "m14",
        "displayPrivateRoomConflict('Cannot set as private room\nbecause another student is currently occupying it.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_occ_no",
        f_emp_x,
        y + AFTER_MSG_PAD,
        f_emp_w,
        "g_occ_no",
        "[room has zero active occupants]",
        220,
        to_self=True,
    )
    b.self_call("m15", "createPrivateTenancyAndSetPrivateMode(\nroomId, studentId, fullCapacity)", y)
    y += SELF_STEP
    b.self_call("m16", "decrementRoomVacancyByFullCapacity(\nroomId, fullCapacity)", y)
    y += SELF_STEP
    b.self_call("m17", "refreshPropertyVacancyCounters(propertyId)", y)
    y += SELF_STEP
    b.msg(
        "m18",
        "displayAssignmentSuccess('Student successfully\nassigned to [Room Name].', propertyVacancy)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_emp_end = y + AFTER_MSG_PAD
    f_mod_end = f_emp_end + CLOSE_GAP
    f_dup_end = f_mod_end + CLOSE_GAP
    b.close_frag("f_empty", f_emp_y, f_emp_end)
    b.close_frag("f_mode", f_mod_y, f_mod_end)
    b.close_frag("f_dup", f_dup_y, f_dup_end)
    return b.to_diagram(f_dup_end + 18)


def build_ssd012_4():
    """Build SSD012.4: Remove Tenant matching SRS §3.2.12.4 and AD012.4."""
    b = SsdBuilder(
        diag_id="ssd012-4-remove-tenant",
        title="SSD012.4: Remove Tenant",
        page_w=1100,
        cx_act=165,
        actor_label="Landlord",
        cx_sy=585,
    )

    y = 172
    b.msg("m1", "navigateToRoomInventoryTab(propertyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg("m2", "displayRoomInventoryAndOccupants(rooms, occupants)", S_RET, b.cx_sy, b.cx_act, y)
    y += STEP
    b.msg("m3", "selectConcludeTenancy(tenancyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += STEP
    b.msg(
        "m4",
        "displayConclusionConfirmationModal(\nfinancialHistoryPreservedNotice)",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )
    y += STEP
    b.msg("m5", "confirmTenancyConclusion(tenancyId)", S_REQ, b.cx_act, b.cx_sy, y)
    y += SELF_ENTRY_MSG
    b.self_call("m6", "verifyTenancyRecordIsActive(tenancyId)", y)
    y += SELF_H + AFTER_SELF_PAD

    f_act_x, f_act_y, f_act_w = 20, y, 1060
    y = b.open_frag(
        "f_active",
        "alt",
        f_act_x,
        f_act_y,
        f_act_w,
        "g_inact",
        "[tenancy record not found or already concluded]",
        280,
    )
    y += 14
    b.msg(
        "m7",
        "displayInactiveTenancyWarning(\n'Tenancy record is no longer active.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    y = b.add_divider(
        "d_act_ok",
        f_act_x,
        y + AFTER_MSG_PAD,
        f_act_w,
        "g_act_ok",
        "[tenancy record is active]",
        180,
        to_self=True,
    )
    b.self_call("m8", "markTenancyConcludedAndTimestamp(tenancyId)", y)
    y += SELF_STEP
    b.self_call("m9", "preserveRentLedgerAndPaymentReceipts(tenancyId)", y)
    y += SELF_STEP
    b.self_call("m10", "releaseConsumedSharesAndIncrementVacancy(\nroomId, consumedShares)", y)
    y += SELF_H + AFTER_SELF_PAD + 6

    f_zr_x, f_zr_y, f_zr_w = 34, y, 1032
    y = b.open_frag(
        "f_zero",
        "opt",
        f_zr_x,
        f_zr_y,
        f_zr_w,
        "g_zero",
        "[zero active occupants remaining in room]",
        255,
        to_self=True,
    )
    b.self_call("m11", "resetRoomToSharedMode(roomId)", y)
    f_zr_end = y + SELF_H + AFTER_SELF_PAD
    b.close_frag("f_zero", f_zr_y, f_zr_end)

    y = max(y + SELF_STEP, f_zr_end + 46)
    b.msg(
        "m12",
        "displayConclusionConfirmation('Student tenancy concluded\nsuccessfully. Rent ledger records and receipts preserved.')",
        S_RET,
        b.cx_sy,
        b.cx_act,
        y,
    )

    f_act_end = y + AFTER_MSG_PAD
    b.close_frag("f_active", f_act_y, f_act_end)
    return b.to_diagram(f_act_end + 18)


def build_ssd012():
    """Build SSD012: Maintain Room Inventory (4 child pages in SRS order)."""
    return [
        build_ssd012_1(),
        build_ssd012_2(),
        build_ssd012_3(),
        build_ssd012_4(),
    ]


SPECS = [
    ("SSD006_Create_Listing.drawio", build_ssd006),
    ("SSD007_View_Listings.drawio", build_ssd007),
    ("SSD008_Update_Listing.drawio", build_ssd008),
    ("SSD009_Archive_Listing.drawio", build_ssd009),
    ("SSD010_Resubmit_Listing.drawio", build_ssd010),
    ("SSD011_Verify_Listing.drawio", build_ssd011),
    ("SSD012_Maintain_Room_Inventory.drawio", build_ssd012),
]


def main(out_dir="docs/diagrams/SSD"):
    """Generate all 7 SSD-BATCH-03 uncompressed Draw.io XML files into out_dir."""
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
