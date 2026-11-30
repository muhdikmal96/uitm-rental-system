import os
import shutil
import xml.etree.ElementTree as ET

def update_detail_diagrams():
    # 1. Update UC008: Delete Rental Listing -> Archive Listing
    old_uc8_dir = 'docs/diagrams/UC008_Delete_Rental_Listing'
    new_uc8_dir = 'docs/diagrams/UC008_Archive_Listing'
    
    if os.path.exists(old_uc8_dir):
        if os.path.exists(new_uc8_dir):
            shutil.rmtree(new_uc8_dir)
        os.rename(old_uc8_dir, new_uc8_dir)
        old_file = os.path.join(new_uc8_dir, 'UC008_Delete_Rental_Listing.drawio')
        new_file = os.path.join(new_uc8_dir, 'UC008_Archive_Listing.drawio')
        if os.path.exists(old_file):
            os.rename(old_file, new_file)
            
            with open(new_file, 'r', encoding='utf-8') as f:
                content = f.read()
            
            # Replace Delete with Archive
            content = content.replace('Delete Rental Listing', 'Archive Listing')
            content = content.replace('deleteRentalListing', 'archiveListing')
            content = content.replace('Delete', 'Archive / Restore')
            content = content.replace('delete', 'archive')
            content = content.replace('Deletion', 'Archival')
            content = content.replace('deleted', 'archived')
            
            with open(new_file, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f"Updated UC008 -> {new_file}")

    # 2. Update UC013: Submit Room Tenancy Application (Fixed 6/12 Month Duration)
    uc13_file = 'docs/diagrams/UC013_Submit_Room_Tenancy_Application/UC013_Submit_Room_Tenancy_Application.drawio'
    if os.path.exists(uc13_file):
        with open(uc13_file, 'r', encoding='utf-8') as f:
            content = f.read()
        
        content = content.replace(
            'Fill Check-In/Check-Out Dates &amp;#xa;Submit Application Form',
            'Select Start Date, Duration (6 or 12 Months) &amp;#xa;&amp; Review Continuous Holiday Rent Policy'
        )
        content = content.replace(
            'Fill Check-In/Check-Out Dates &amp;\nSubmit Application Form',
            'Select Start Date, Duration (6 or 12 Months) &\nReview Continuous Holiday Rent Policy'
        )
        content = content.replace(
            'submitApplication(roomId, checkInDate, checkOutDate, isPrivate, message)',
            'submitApplication(roomId, checkInDate, termMonths: 6 | 12, isPrivate, message)'
        )
        content = content.replace(
            'validateApplicationCriteria(activeTenancy, genderPolicy, schedule)',
            'validateApplicationCriteria(termMonths, deriveCheckOutDate, continuousRent)'
        )
        
        with open(uc13_file, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Updated UC013 -> {uc13_file}")

    # 3. Create UC025: Send Verification Code
    uc25_dir = 'docs/diagrams/UC025_Send_Verification_Code'
    os.makedirs(uc25_dir, exist_ok=True)
    uc25_file = os.path.join(uc25_dir, 'UC025_Send_Verification_Code.drawio')
    
    uc25_xml = """<mxfile host="65bd71144e">
    <diagram id="bad-uc25" name="Business Activity Diagram">
        <mxGraphModel dx="1186" dy="689" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">
            <root>
                <mxCell id="0"/>
                <mxCell id="1" parent="0"/>
                <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=16;fontColor=#000000;" value="&lt;b&gt;Send Verification Code&lt;/b&gt;" vertex="1">
                    <mxGeometry height="30" width="300" x="263" y="30" as="geometry"/>
                </mxCell>
                <mxCell id="pool" parent="1" style="shape=swimlane;childLayout=stackLayout;horizontal=1;startSize=0;horizontalStack=1;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;" value="" vertex="1">
                    <mxGeometry height="420" width="660" x="83" y="70" as="geometry"/>
                </mxCell>
                <mxCell id="lane_act" parent="pool" style="shape=swimlane;startSize=30;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;align=center;" value="&lt;b&gt;Invoking Process (UC001)&lt;/b&gt;" vertex="1">
                    <mxGeometry height="420" width="330" as="geometry"/>
                </mxCell>
                <mxCell id="s_node" parent="lane_act" style="ellipse;fillColor=#000000;strokeColor=none;html=1;" value="" vertex="1">
                    <mxGeometry height="28" width="28" x="151" y="45" as="geometry"/>
                </mxCell>
                <mxCell id="act_invoke" parent="lane_act" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Invoke UC025 with Landlord Email" vertex="1">
                    <mxGeometry height="38" width="210" x="60" y="105" as="geometry"/>
                </mxCell>
                <mxCell id="act_await" parent="lane_act" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Receive Dispatch Status &amp; Await User OTP" vertex="1">
                    <mxGeometry height="38" width="210" x="60" y="275" as="geometry"/>
                </mxCell>
                <mxCell id="e_node" parent="lane_act" style="ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;" value="" vertex="1">
                    <mxGeometry height="28" width="28" x="151" y="345" as="geometry"/>
                </mxCell>
                <mxCell id="lane_sys" parent="pool" style="shape=swimlane;startSize=30;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;align=center;" value="&lt;b&gt;:System &amp;amp; Mail Transport&lt;/b&gt;" vertex="1">
                    <mxGeometry height="420" width="330" x="330" as="geometry"/>
                </mxCell>
                <mxCell id="sys_gen" parent="lane_sys" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Generate Cryptographic 6-Digit OTP&amp;#xa;&amp; Store in email_verification_codes (10 min expiry)" vertex="1">
                    <mxGeometry height="44" width="230" x="50" y="102" as="geometry"/>
                </mxCell>
                <mxCell id="sys_dispatch" parent="lane_sys" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Dispatch LandlordVerificationOtpNotification&amp;#xa;via SMTP / Mail Transport" vertex="1">
                    <mxGeometry height="44" width="230" x="50" y="185" as="geometry"/>
                </mxCell>
                <mxCell id="f1" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="s_node" target="act_invoke"/>
                <mxCell id="f2" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="act_invoke" target="sys_gen"/>
                <mxCell id="f3" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="sys_gen" target="sys_dispatch"/>
                <mxCell id="f4" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="sys_dispatch" target="act_await"/>
                <mxCell id="f5" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="act_await" target="e_node"/>
            </root>
        </mxGraphModel>
    </diagram>
    <diagram id="ssd-uc25" name="System Sequence Diagram">
        <mxGraphModel dx="1186" dy="689" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">
            <root>
                <mxCell id="0"/>
                <mxCell id="1" parent="0"/>
                <mxCell id="title_ssd" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=16;fontColor=#000000;" value="&lt;b&gt;SSD: Send Verification Code&lt;/b&gt;" vertex="1">
                    <mxGeometry height="30" width="350" x="238" y="30" as="geometry"/>
                </mxCell>
                <mxCell id="actor_invoker" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;" value=":UC001 Register Account" vertex="1">
                    <mxGeometry height="320" width="180" x="140" y="80" as="geometry"/>
                </mxCell>
                <mxCell id="sys_inst" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;" value=":System" vertex="1">
                    <mxGeometry height="320" width="180" x="500" y="80" as="geometry"/>
                </mxCell>
                <mxCell id="msg1" parent="1" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#000000;strokeWidth=1;fontSize=10;" edge="1" source="actor_invoker" target="sys_inst">
                    <mxGeometry relative="1" as="geometry">
                        <mxPoint y="140" as="offset"/>
                        <mxPoint x="230" y="140" as="sourcePoint"/>
                        <mxPoint x="590" y="140" as="targetPoint"/>
                    </mxGeometry>
                    <mxPoint as="offset"/>
                    <mxCell id="msg1_lbl" value="invokeSendVerificationCode(email)" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;" vertex="1" connectable="0" parent="msg1">
                        <mxGeometry relative="1" as="geometry"/>
                    </mxCell>
                </mxCell>
                <mxCell id="msg2" parent="1" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;endSize=8;strokeColor=#000000;strokeWidth=1;fontSize=10;" edge="1" source="sys_inst" target="actor_invoker">
                    <mxGeometry relative="1" as="geometry">
                        <mxPoint y="240" as="offset"/>
                        <mxPoint x="590" y="240" as="sourcePoint"/>
                        <mxPoint x="230" y="240" as="targetPoint"/>
                    </mxGeometry>
                    <mxPoint as="offset"/>
                    <mxCell id="msg2_lbl" value="returnSuccess(otpExpiry: 10 minutes)" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;" vertex="1" connectable="0" parent="msg2">
                        <mxGeometry relative="1" as="geometry"/>
                    </mxCell>
                </mxCell>
            </root>
        </mxGraphModel>
    </diagram>
</mxfile>"""
    with open(uc25_file, 'w', encoding='utf-8') as f:
        f.write(uc25_xml)
    print(f"Created UC025 -> {uc25_file}")

    # 4. Create UC026: Submit Deposit Receipt
    uc26_dir = 'docs/diagrams/UC026_Submit_Deposit_Receipt'
    os.makedirs(uc26_dir, exist_ok=True)
    uc26_file = os.path.join(uc26_dir, 'UC026_Submit_Deposit_Receipt.drawio')
    
    uc26_xml = """<mxfile host="65bd71144e">
    <diagram id="bad-uc26" name="Business Activity Diagram">
        <mxGraphModel dx="1186" dy="689" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">
            <root>
                <mxCell id="0"/>
                <mxCell id="1" parent="0"/>
                <mxCell id="title" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=16;fontColor=#000000;" value="&lt;b&gt;Submit Deposit Receipt&lt;/b&gt;" vertex="1">
                    <mxGeometry height="30" width="300" x="263" y="30" as="geometry"/>
                </mxCell>
                <mxCell id="pool" parent="1" style="shape=swimlane;childLayout=stackLayout;horizontal=1;startSize=0;horizontalStack=1;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;" value="" vertex="1">
                    <mxGeometry height="420" width="660" x="83" y="70" as="geometry"/>
                </mxCell>
                <mxCell id="lane_act" parent="pool" style="shape=swimlane;startSize=30;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;align=center;" value="&lt;b&gt;Student&lt;/b&gt;" vertex="1">
                    <mxGeometry height="420" width="330" as="geometry"/>
                </mxCell>
                <mxCell id="s_node" parent="lane_act" style="ellipse;fillColor=#000000;strokeColor=none;html=1;" value="" vertex="1">
                    <mxGeometry height="28" width="28" x="151" y="45" as="geometry"/>
                </mxCell>
                <mxCell id="act_upload" parent="lane_act" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Upload Deposit Bank Transfer Receipt Slip&amp;#xa;via /rental-applications/{id}/pay-deposit" vertex="1">
                    <mxGeometry height="44" width="230" x="50" y="105" as="geometry"/>
                </mxCell>
                <mxCell id="act_confirm" parent="lane_act" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Receive Submission Banner &amp; Await Landlord Audit" vertex="1">
                    <mxGeometry height="38" width="210" x="60" y="275" as="geometry"/>
                </mxCell>
                <mxCell id="e_node" parent="lane_act" style="ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;" value="" vertex="1">
                    <mxGeometry height="28" width="28" x="151" y="345" as="geometry"/>
                </mxCell>
                <mxCell id="lane_sys" parent="pool" style="shape=swimlane;startSize=30;html=1;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;align=center;" value="&lt;b&gt;:System (uitm-rental-system)&lt;/b&gt;" vertex="1">
                    <mxGeometry height="420" width="330" x="330" as="geometry"/>
                </mxCell>
                <mxCell id="sys_store" parent="lane_sys" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Validate PDF/Image &amp; Store Receipt Slip&amp;#xa;Update deposit_status = 'submitted'" vertex="1">
                    <mxGeometry height="44" width="230" x="50" y="105" as="geometry"/>
                </mxCell>
                <mxCell id="sys_notify" parent="lane_sys" style="rounded=1;whiteSpace=wrap;html=1;arcSize=20;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=10;fontColor=#000000;align=center;" value="Dispatch Deposit Verification Alert&amp;#xa;to Landlord Dashboard (UC016)" vertex="1">
                    <mxGeometry height="44" width="230" x="50" y="185" as="geometry"/>
                </mxCell>
                <mxCell id="f1" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="s_node" target="act_upload"/>
                <mxCell id="f2" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="act_upload" target="sys_store"/>
                <mxCell id="f3" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="sys_store" target="sys_notify"/>
                <mxCell id="f4" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="sys_notify" target="act_confirm"/>
                <mxCell id="f5" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1;" edge="1" source="act_confirm" target="e_node"/>
            </root>
        </mxGraphModel>
    </diagram>
    <diagram id="ssd-uc26" name="System Sequence Diagram">
        <mxGraphModel dx="1186" dy="689" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">
            <root>
                <mxCell id="0"/>
                <mxCell id="1" parent="0"/>
                <mxCell id="title_ssd" parent="1" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontSize=16;fontColor=#000000;" value="&lt;b&gt;SSD: Submit Deposit Receipt&lt;/b&gt;" vertex="1">
                    <mxGeometry height="30" width="350" x="238" y="30" as="geometry"/>
                </mxCell>
                <mxCell id="actor_student" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;" value="Student" vertex="1">
                    <mxGeometry height="320" width="180" x="140" y="80" as="geometry"/>
                </mxCell>
                <mxCell id="sys_inst" parent="1" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1;fontSize=12;fontColor=#000000;" value=":System" vertex="1">
                    <mxGeometry height="320" width="180" x="500" y="80" as="geometry"/>
                </mxCell>
                <mxCell id="msg1" parent="1" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#000000;strokeWidth=1;fontSize=10;" edge="1" source="actor_student" target="sys_inst">
                    <mxGeometry relative="1" as="geometry">
                        <mxPoint y="140" as="offset"/>
                        <mxPoint x="230" y="140" as="sourcePoint"/>
                        <mxPoint x="590" y="140" as="targetPoint"/>
                    </mxGeometry>
                    <mxPoint as="offset"/>
                    <mxCell id="msg1_lbl" value="submitDepositReceipt(applicationId, depositSlipFile)" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;" vertex="1" connectable="0" parent="msg1">
                        <mxGeometry relative="1" as="geometry"/>
                    </mxCell>
                </mxCell>
                <mxCell id="msg2" parent="1" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;endSize=8;strokeColor=#000000;strokeWidth=1;fontSize=10;" edge="1" source="sys_inst" target="actor_student">
                    <mxGeometry relative="1" as="geometry">
                        <mxPoint y="240" as="offset"/>
                        <mxPoint x="590" y="240" as="sourcePoint"/>
                        <mxPoint x="230" y="240" as="targetPoint"/>
                    </mxGeometry>
                    <mxPoint as="offset"/>
                    <mxCell id="msg2_lbl" value="displayConfirmation('Deposit slip submitted. Awaiting landlord verification.')" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;" vertex="1" connectable="0" parent="msg2">
                        <mxGeometry relative="1" as="geometry"/>
                    </mxCell>
                </mxCell>
            </root>
        </mxGraphModel>
    </diagram>
</mxfile>"""
    with open(uc26_file, 'w', encoding='utf-8') as f:
        f.write(uc26_xml)
    print(f"Created UC026 -> {uc26_file}")

if __name__ == '__main__':
    update_detail_diagrams()
