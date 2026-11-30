import os
import xml.etree.ElementTree as ET

def fix_uc008_sdd():
    path = 'docs/diagrams/sdd/UC008_SDD.drawio'
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Detail Class Diagram updates
    content = content.replace('8.8.1 Detail Class Diagram - Delete Rental Listing', '8.8.1 Detail Class Diagram - Archive Listing')
    content = content.replace('deleteConfirmModal: Modal', 'archiveConfirmModal: Modal&lt;br&gt;- restoreConfirmModal: Modal')
    content = content.replace('deletionSuccessBanner: Alert', 'archivalSuccessBanner: Alert')
    content = content.replace('promptDeleteConfirmation(propertyId): void<br>+ confirmDeletion(propertyId): void<br>+ displayDeletionSuccess(): void<br>+ displayActiveTenantsError(message): void',
                              'promptArchiveConfirmation(propertyId): void&lt;br&gt;+ confirmArchive(propertyId): void&lt;br&gt;+ confirmRestore(propertyId): void&lt;br&gt;+ displayArchivalSuccess(): void')
    content = content.replace('+ destroy(id: bigint): RedirectResponse', '+ archive(id: bigint): RedirectResponse&lt;br&gt;+ restore(id: bigint): RedirectResponse')
    content = content.replace('- status: string = &quot;pending&quot;', '- status: string = &quot;pending&quot;&lt;br&gt;- archived_at: timestamp {nullable}')
    content = content.replace('+ delete(): boolean', '+ archive(): void&lt;br&gt;+ restore(): void&lt;br&gt;+ isArchived(): boolean')
    content = content.replace('+ deleteProperty(id: bigint): boolean', '+ updateArchivedAt(id: bigint, timestamp: timestamp): boolean')
    content = content.replace('deletes via', 'updates via')

    # Sequence Diagram updates
    content = content.replace('8.8.2 Multilayer Sequence Diagram - Delete Rental Listing', '8.8.2 Multilayer Sequence Diagram - Archive Listing')
    content = content.replace('clickDeleteListing(propertyId)', 'clickArchiveListing(propertyId)')
    content = content.replace('displayDeleteConfirmationModal()', 'displayArchiveConfirmationModal()')
    content = content.replace('confirmDeleteListing(propertyId)', 'confirmArchiveListing(propertyId)')
    content = content.replace('destroy(propertyId)', 'archive(propertyId)')
    content = content.replace('[else 0 active tenants: cascade delete related rooms &amp; applications]', '[proceed: withdraw publication without deleting records]')
    content = content.replace('deleteRooms()', 'preserveRoomsAndTenants()')
    content = content.replace('roomsDeleted', 'recordsPreserved')
    content = content.replace('deleteRentalApplications()', 'setArchivedAt(now())')
    content = content.replace('applicationsDeleted', 'timestampSet')
    content = content.replace('delete()', 'updateArchivedAt(id, now())')
    content = content.replace('redirectRoute(&quot;landlord.properties&quot;, &quot;Property listing deleted successfully.&quot;)',
                              'redirectRoute(&quot;landlord.properties&quot;, &quot;Listing archived successfully. Advertisement withdrawn from public directory.&quot;)')
    content = content.replace('displayDeletionSuccess()', 'displayArchivalSuccess()')

    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("Fixed UC008_SDD.drawio")

def fix_uc013_sdd():
    path = 'docs/diagrams/sdd/UC013_SDD.drawio'
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Class diagram: remove transitive property_id and landlord_id (Strict 3NF), add term_months
    old_attrs = '- id: bigint {key}&lt;br&gt;- property_id: bigint {fk}&lt;br&gt;- room_id: bigint {fk}&lt;br&gt;- student_id: bigint {fk}&lt;br&gt;- landlord_id: bigint {fk}&lt;br&gt;- check_in_date: date&lt;br&gt;- check_out_date: date&lt;br&gt;- is_private: boolean&lt;br&gt;- message: text&lt;br&gt;- status: string = &quot;pending&quot;&lt;br&gt;- deposit_status: string = &quot;pending&quot;'
    new_attrs = '- id: bigint {key}&lt;br&gt;- room_id: bigint {fk}&lt;br&gt;- student_id: bigint {fk}&lt;br&gt;- term_months: integer (6 | 12)&lt;br&gt;- check_in_date: date&lt;br&gt;- check_out_date: date (derived)&lt;br&gt;- is_private: boolean&lt;br&gt;- message: text&lt;br&gt;- status: string = &quot;pending&quot;&lt;br&gt;- deposit_status: string = &quot;pending&quot;'
    content = content.replace(old_attrs, new_attrs)

    # Sequence diagram updates
    content = content.replace('validate(room_id, check_in_date, check_out_date, is_private, message)',
                              'validate(room_id, check_in_date, term_months: 6 | 12, is_private, message)')
    content = content.replace('fillDates(checkIn, checkOut)', 'selectStartDateAndTerm(checkIn, termMonths: 6 | 12)')
    content = content.replace('calculateDerivedCheckOutDate()', 'deriveCheckOutDate(checkIn, termMonths)')
    content = content.replace('Application submitted successfully.', 'Application submitted with continuous holiday rent schedule.')

    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("Fixed UC013_SDD.drawio")

def create_uc025_sdd():
    xml = '''<mxfile host="Electron" modified="2026-11-23T09:00:00.000Z" agent="Antigravity" version="21.6.8" type="device">
  <diagram id="sdd-uc025-class" name="8.25.1 Detail Class Diagram">
    <mxGraphModel dx="1200" dy="800" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1200" pageHeight="827" background="#ffffff" math="0" shadow="0">
      <root>
        <mxCell id="0" />
        <mxCell id="1" parent="0" />
        <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=15;fontColor=#000000;fontStyle=1;" value="8.25.1 Detail Class Diagram - Send Verification Code (Email OTP)" vertex="1">
          <mxGeometry x="100" y="25" width="950" height="30" as="geometry" />
        </mxCell>
        <mxCell id="v_otp" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=42;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&amp;laquo;view&amp;raquo;&lt;br&gt;&lt;b&gt;OtpVerificationView&lt;/b&gt;" vertex="1">
          <mxGeometry x="40" y="80" width="280" height="260" as="geometry" />
        </mxCell>
        <mxCell id="v_otp_attrs" parent="v_otp" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="- otpInput: InputField&lt;br&gt;- timerCountdown: Timer&lt;br&gt;- resendOtpButton: Button&lt;br&gt;- alertBanner: Alert" vertex="1">
          <mxGeometry y="42" width="280" height="86" as="geometry" />
        </mxCell>
        <mxCell id="v_otp_sep" parent="v_otp" style="line;strokeWidth=1;fillColor=none;align=left;verticalAlign=middle;rotatable=0;strokeColor=#000000;html=1;" value="" vertex="1">
          <mxGeometry y="128" width="280" height="8" as="geometry" />
        </mxCell>
        <mxCell id="v_otp_meths" parent="v_otp" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ displayOtpForm(): void&lt;br&gt;+ submitOtp(code: string): void&lt;br&gt;+ requestResendOtp(): void&lt;br&gt;+ displayOtpError(msg: string): void" vertex="1">
          <mxGeometry y="136" width="280" height="116" as="geometry" />
        </mxCell>
        <mxCell id="c_otp" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=42;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&amp;laquo;controller&amp;raquo;&lt;br&gt;&lt;b&gt;RegisteredUserController&lt;/b&gt;" vertex="1">
          <mxGeometry x="380" y="80" width="300" height="170" as="geometry" />
        </mxCell>
        <mxCell id="c_otp_meths" parent="c_otp" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ showOtpForm(): View&lt;br&gt;+ verifyOtp(request: Request): RedirectResponse&lt;br&gt;+ resendOtp(request: Request): RedirectResponse" vertex="1">
          <mxGeometry y="42" width="300" height="118" as="geometry" />
        </mxCell>
        <mxCell id="m_usr25" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=28;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&lt;b&gt;User&lt;/b&gt;" vertex="1">
          <mxGeometry x="740" y="80" width="340" height="230" as="geometry" />
        </mxCell>
        <mxCell id="m_usr25_attrs" parent="m_usr25" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="- id: bigint {key}&lt;br&gt;- email: string {unique}&lt;br&gt;- verification_code: string (6 digits)&lt;br&gt;- verification_code_expires_at: timestamp&lt;br&gt;- email_verified_at: timestamp {nullable}" vertex="1">
          <mxGeometry y="28" width="340" height="96" as="geometry" />
        </mxCell>
        <mxCell id="m_usr25_sep" parent="m_usr25" style="line;strokeWidth=1;fillColor=none;align=left;verticalAlign=middle;rotatable=0;strokeColor=#000000;html=1;" value="" vertex="1">
          <mxGeometry y="124" width="340" height="8" as="geometry" />
        </mxCell>
        <mxCell id="m_usr25_meths" parent="m_usr25" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ generateVerificationCode(): string&lt;br&gt;+ isOtpValid(code: string): boolean&lt;br&gt;+ markEmailAsVerified(): boolean" vertex="1">
          <mxGeometry y="132" width="340" height="88" as="geometry" />
        </mxCell>
        <mxCell id="assoc_1" edge="1" parent="1" source="v_otp" target="c_otp" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;endArrow=block;endFill=1;labelBackgroundColor=#ffffff;verticalAlign=bottom;fontSize=10;fontColor=#000000;" value="submits OTP to">
          <mxGeometry relative="1" as="geometry" />
        </mxCell>
        <mxCell id="assoc_2" edge="1" parent="1" source="c_otp" target="m_usr25" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;endArrow=block;endFill=1;labelBackgroundColor=#ffffff;verticalAlign=bottom;fontSize=10;fontColor=#000000;" value="validates code against">
          <mxGeometry relative="1" as="geometry" />
        </mxCell>
      </root>
    </mxGraphModel>
  </diagram>
  <diagram id="sdd-uc025-seq" name="8.25.2 Multilayer Sequence Diagram">
    <mxGraphModel dx="1200" dy="800" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1200" pageHeight="827" background="#ffffff" math="0" shadow="0">
      <root>
        <mxCell id="0" />
        <mxCell id="1" parent="0" />
        <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=15;fontColor=#000000;fontStyle=1;" value="8.25.2 Multilayer Sequence Diagram - Send Verification Code (Email OTP)" vertex="1">
          <mxGeometry x="100" y="25" width="950" height="30" as="geometry" />
        </mxCell>
        <mxCell id="act" parent="1" style="shape=umlLifeline;participant=umlActor;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="Landlord" vertex="1">
          <mxGeometry x="80" y="80" width="80" height="500" as="geometry" />
        </mxCell>
        <mxCell id="view" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="&amp;laquo;view&amp;raquo;&lt;br&gt;OtpVerificationView" vertex="1">
          <mxGeometry x="280" y="80" width="190" height="500" as="geometry" />
        </mxCell>
        <mxCell id="ctrl" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="&amp;laquo;controller&amp;raquo;&lt;br&gt;RegisteredUserController" vertex="1">
          <mxGeometry x="540" y="80" width="200" height="500" as="geometry" />
        </mxCell>
        <mxCell id="model" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="Model&lt;br&gt;User" vertex="1">
          <mxGeometry x="810" y="80" width="190" height="500" as="geometry" />
        </mxCell>
        <mxCell id="m1" edge="1" parent="1" source="act" target="view" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="enterOtpCode(code)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="120" y="160" as="sourcePoint" /><mxPoint x="375" y="160" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m2" edge="1" parent="1" source="view" target="ctrl" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="verifyOtp(request)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="375" y="200" as="sourcePoint" /><mxPoint x="640" y="200" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m3" edge="1" parent="1" source="ctrl" target="model" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="isOtpValid(code)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="640" y="240" as="sourcePoint" /><mxPoint x="905" y="240" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m4" edge="1" parent="1" source="model" target="ctrl" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="isValid = true">
          <mxGeometry relative="1" as="geometry"><mxPoint x="905" y="280" as="sourcePoint" /><mxPoint x="640" y="280" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m5" edge="1" parent="1" source="ctrl" target="model" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="createVerifiedUser(sessionData)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="640" y="320" as="sourcePoint" /><mxPoint x="905" y="320" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m6" edge="1" parent="1" source="model" target="ctrl" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="userCreated">
          <mxGeometry relative="1" as="geometry"><mxPoint x="905" y="360" as="sourcePoint" /><mxPoint x="640" y="360" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m7" edge="1" parent="1" source="ctrl" target="view" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="redirectRoute(&quot;landlord.properties&quot;, &quot;Account verified successfully!&quot;)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="640" y="400" as="sourcePoint" /><mxPoint x="375" y="400" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m8" edge="1" parent="1" source="view" target="act" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="renderLandlordWorkspace()">
          <mxGeometry relative="1" as="geometry"><mxPoint x="375" y="440" as="sourcePoint" /><mxPoint x="120" y="440" as="targetPoint" /></mxGeometry>
        </mxCell>
      </root>
    </mxGraphModel>
  </diagram>
</mxfile>'''
    path = 'docs/diagrams/sdd/UC025_SDD.drawio'
    with open(path, 'w', encoding='utf-8') as f:
        f.write(xml)
    print("Created UC025_SDD.drawio")

def create_uc026_sdd():
    xml = '''<mxfile host="Electron" modified="2026-11-23T09:00:00.000Z" agent="Antigravity" version="21.6.8" type="device">
  <diagram id="sdd-uc026-class" name="8.26.1 Detail Class Diagram">
    <mxGraphModel dx="1200" dy="800" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1200" pageHeight="827" background="#ffffff" math="0" shadow="0">
      <root>
        <mxCell id="0" />
        <mxCell id="1" parent="0" />
        <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=15;fontColor=#000000;fontStyle=1;" value="8.26.1 Detail Class Diagram - Submit Deposit Receipt" vertex="1">
          <mxGeometry x="100" y="25" width="950" height="30" as="geometry" />
        </mxCell>
        <mxCell id="v_dep" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=42;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&amp;laquo;view&amp;raquo;&lt;br&gt;&lt;b&gt;DepositUploadModal&lt;/b&gt;" vertex="1">
          <mxGeometry x="40" y="80" width="280" height="260" as="geometry" />
        </mxCell>
        <mxCell id="v_dep_attrs" parent="v_dep" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="- fileInput: FileChooser&lt;br&gt;- bankInfoCard: Card&lt;br&gt;- uploadButton: Button&lt;br&gt;- statusBadge: Badge" vertex="1">
          <mxGeometry y="42" width="280" height="86" as="geometry" />
        </mxCell>
        <mxCell id="v_dep_sep" parent="v_dep" style="line;strokeWidth=1;fillColor=none;align=left;verticalAlign=middle;rotatable=0;strokeColor=#000000;html=1;" value="" vertex="1">
          <mxGeometry y="128" width="280" height="8" as="geometry" />
        </mxCell>
        <mxCell id="v_dep_meths" parent="v_dep" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ openDepositModal(appId): void&lt;br&gt;+ submitSlip(slipFile: File): void&lt;br&gt;+ displayUploadSuccess(): void&lt;br&gt;+ displayFileError(msg: string): void" vertex="1">
          <mxGeometry y="136" width="280" height="116" as="geometry" />
        </mxCell>
        <mxCell id="c_dep" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=42;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&amp;laquo;controller&amp;raquo;&lt;br&gt;&lt;b&gt;RentalApplicationController&lt;/b&gt;" vertex="1">
          <mxGeometry x="380" y="80" width="300" height="170" as="geometry" />
        </mxCell>
        <mxCell id="c_dep_meths" parent="c_dep" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ submitDeposit(request: Request, id: bigint): RedirectResponse" vertex="1">
          <mxGeometry y="42" width="300" height="118" as="geometry" />
        </mxCell>
        <mxCell id="m_app26" parent="1" style="swimlane;fontStyle=0;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=28;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;" value="&lt;b&gt;RentalApplication&lt;/b&gt;" vertex="1">
          <mxGeometry x="740" y="80" width="340" height="230" as="geometry" />
        </mxCell>
        <mxCell id="m_app26_attrs" parent="m_app26" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="- id: bigint {key}&lt;br&gt;- room_id: bigint {fk}&lt;br&gt;- student_id: bigint {fk}&lt;br&gt;- deposit_slip: string {nullable}&lt;br&gt;- deposit_status: string = &quot;submitted&quot;&lt;br&gt;- status: string = &quot;payment_submitted&quot;" vertex="1">
          <mxGeometry y="28" width="340" height="96" as="geometry" />
        </mxCell>
        <mxCell id="m_app26_sep" parent="m_app26" style="line;strokeWidth=1;fillColor=none;align=left;verticalAlign=middle;rotatable=0;strokeColor=#000000;html=1;" value="" vertex="1">
          <mxGeometry y="124" width="340" height="8" as="geometry" />
        </mxCell>
        <mxCell id="m_app26_meths" parent="m_app26" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=8;overflow=hidden;rotatable=0;whiteSpace=wrap;html=1;fontSize=10;fontColor=#000000;" value="+ update(attributes: array): boolean&lt;br&gt;+ room(): BelongsTo&lt;br&gt;+ student(): BelongsTo" vertex="1">
          <mxGeometry y="132" width="340" height="88" as="geometry" />
        </mxCell>
        <mxCell id="assoc_1" edge="1" parent="1" source="v_dep" target="c_dep" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;endArrow=block;endFill=1;labelBackgroundColor=#ffffff;verticalAlign=bottom;fontSize=10;fontColor=#000000;" value="submits slip to">
          <mxGeometry relative="1" as="geometry" />
        </mxCell>
        <mxCell id="assoc_2" edge="1" parent="1" source="c_dep" target="m_app26" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;endArrow=block;endFill=1;labelBackgroundColor=#ffffff;verticalAlign=bottom;fontSize=10;fontColor=#000000;" value="updates deposit on">
          <mxGeometry relative="1" as="geometry" />
        </mxCell>
      </root>
    </mxGraphModel>
  </diagram>
  <diagram id="sdd-uc026-seq" name="8.26.2 Multilayer Sequence Diagram">
    <mxGraphModel dx="1200" dy="800" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1200" pageHeight="827" background="#ffffff" math="0" shadow="0">
      <root>
        <mxCell id="0" />
        <mxCell id="1" parent="0" />
        <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=15;fontColor=#000000;fontStyle=1;" value="8.26.2 Multilayer Sequence Diagram - Submit Deposit Receipt" vertex="1">
          <mxGeometry x="100" y="25" width="950" height="30" as="geometry" />
        </mxCell>
        <mxCell id="act" parent="1" style="shape=umlLifeline;participant=umlActor;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="Student" vertex="1">
          <mxGeometry x="80" y="80" width="80" height="500" as="geometry" />
        </mxCell>
        <mxCell id="view" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="&amp;laquo;view&amp;raquo;&lt;br&gt;DepositUploadModal" vertex="1">
          <mxGeometry x="280" y="80" width="190" height="500" as="geometry" />
        </mxCell>
        <mxCell id="ctrl" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="&amp;laquo;controller&amp;raquo;&lt;br&gt;RentalApplicationController" vertex="1">
          <mxGeometry x="540" y="80" width="200" height="500" as="geometry" />
        </mxCell>
        <mxCell id="model" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;verticalAlign=top;spacingTop=36;labelBackgroundColor=none;strokeColor=#000000;fillColor=#ffffff;fontColor=#000000;size=40;" value="Model&lt;br&gt;RentalApplication" vertex="1">
          <mxGeometry x="810" y="80" width="190" height="500" as="geometry" />
        </mxCell>
        <mxCell id="m1" edge="1" parent="1" source="act" target="view" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="uploadDepositSlip(file)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="120" y="160" as="sourcePoint" /><mxPoint x="375" y="160" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m2" edge="1" parent="1" source="view" target="ctrl" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="submitDeposit(request, id)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="375" y="200" as="sourcePoint" /><mxPoint x="640" y="200" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m3" edge="1" parent="1" source="ctrl" target="model" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=block;endFill=1;verticalAlign=bottom;" value="storeReceiptAndUpdateStatus(file, 'submitted')">
          <mxGeometry relative="1" as="geometry"><mxPoint x="640" y="240" as="sourcePoint" /><mxPoint x="905" y="240" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m4" edge="1" parent="1" source="model" target="ctrl" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="updated = true">
          <mxGeometry relative="1" as="geometry"><mxPoint x="905" y="280" as="sourcePoint" /><mxPoint x="640" y="280" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m5" edge="1" parent="1" source="ctrl" target="view" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="redirectBack(&quot;Deposit receipt submitted successfully. Awaiting landlord verification.&quot;)">
          <mxGeometry relative="1" as="geometry"><mxPoint x="640" y="320" as="sourcePoint" /><mxPoint x="375" y="320" as="targetPoint" /></mxGeometry>
        </mxCell>
        <mxCell id="m6" edge="1" parent="1" source="view" target="act" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;endArrow=open;endFill=0;dashed=1;verticalAlign=bottom;" value="renderUpdatedStatusBadge('payment_submitted')">
          <mxGeometry relative="1" as="geometry"><mxPoint x="375" y="360" as="sourcePoint" /><mxPoint x="120" y="360" as="targetPoint" /></mxGeometry>
        </mxCell>
      </root>
    </mxGraphModel>
  </diagram>
</mxfile>'''
    path = 'docs/diagrams/sdd/UC026_SDD.drawio'
    with open(path, 'w', encoding='utf-8') as f:
        f.write(xml)
    print("Created UC026_SDD.drawio")

if __name__ == '__main__':
    fix_uc008_sdd()
    fix_uc013_sdd()
    create_uc025_sdd()
    create_uc026_sdd()
