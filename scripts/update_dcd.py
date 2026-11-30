import xml.etree.ElementTree as ET

def update_dcd():
    # First checkout original to do clean update
    import subprocess
    subprocess.run(["git", "checkout", "docs/diagrams/domain_class_diagram.drawio"], check=True)

    tree = ET.parse('docs/diagrams/domain_class_diagram.drawio')
    root = tree.getroot()
    graph_model = root.find('.//mxGraphModel')
    mx_root = graph_model.find('root')

    # 1. Update c_lifestyle attributes (remove property_id)
    attrs_lifestyle = mx_root.find(".//*[@id='attrs_c_lifestyle']")
    if attrs_lifestyle is not None:
        val = attrs_lifestyle.attrib.get('value', '')
        lines = val.split('\n')
        if 'property_id' in lines:
            lines.remove('property_id')
        attrs_lifestyle.attrib['value'] = '\n'.join(lines)
        c_life = mx_root.find(".//*[@id='c_lifestyle']")
        geo = c_life.find('mxGeometry') if c_life is not None else None
        if geo is not None:
            geo.attrib['height'] = str(int(geo.attrib.get('height', '385')) - 15)

    # 2. Update c_user attributes (add status, suspension_reason, suspended_at)
    attrs_user = mx_root.find(".//*[@id='attrs_c_user']")
    if attrs_user is not None:
        val = attrs_user.attrib.get('value', '')
        lines = val.split('\n')
        if 'status' not in lines:
            if 'role' in lines:
                lines.insert(lines.index('role') + 1, 'status')
            else:
                lines.append('status')
        if 'suspension_reason' not in lines:
            lines.extend(['suspension_reason', 'suspended_at'])
        attrs_user.attrib['value'] = '\n'.join(lines)
        c_user = mx_root.find(".//*[@id='c_user']")
        geo = c_user.find('mxGeometry') if c_user is not None else None
        if geo is not None:
            geo.attrib['height'] = str(int(geo.attrib.get('height', '330')) + 45)

    # 3. Update c_property attributes (add archived_at)
    attrs_prop = mx_root.find(".//*[@id='attrs_c_property']")
    if attrs_prop is not None:
        val = attrs_prop.attrib.get('value', '')
        lines = val.split('\n')
        if 'archived_at' not in lines:
            lines.append('archived_at')
        attrs_prop.attrib['value'] = '\n'.join(lines)
        c_prop = mx_root.find(".//*[@id='c_property']")
        geo = c_prop.find('mxGeometry') if c_prop is not None else None
        if geo is not None:
            geo.attrib['height'] = str(int(geo.attrib.get('height', '370')) + 15)

    # 4. Update c_tenant attributes (add term_months, start_date, end_date)
    attrs_tenant = mx_root.find(".//*[@id='attrs_c_tenant']")
    if attrs_tenant is not None:
        val = attrs_tenant.attrib.get('value', '')
        lines = val.split('\n')
        for fld in ['term_months', 'start_date', 'end_date']:
            if fld not in lines:
                lines.append(fld)
        attrs_tenant.attrib['value'] = '\n'.join(lines)
        c_ten = mx_root.find(".//*[@id='c_tenant']")
        geo = c_ten.find('mxGeometry') if c_ten is not None else None
        if geo is not None:
            geo.attrib['height'] = str(int(geo.attrib.get('height', '130')) + 45)

    # 5. Update c_application attributes (add term_months)
    attrs_app = mx_root.find(".//*[@id='attrs_c_application']")
    if attrs_app is not None:
        val = attrs_app.attrib.get('value', '')
        lines = val.split('\n')
        if 'term_months' not in lines:
            lines.insert(lines.index('check_in_date') if 'check_in_date' in lines else 1, 'term_months')
        attrs_app.attrib['value'] = '\n'.join(lines)
        c_app = mx_root.find(".//*[@id='c_application']")
        geo = c_app.find('mxGeometry') if c_app is not None else None
        if geo is not None:
            geo.attrib['height'] = str(int(geo.attrib.get('height', '330')) + 15)

    # 6. Remove e_prop_life and its labels
    for elem in list(mx_root):
        eid = elem.attrib.get('id', '')
        if eid in ['e_prop_life', 'lbl_e_prop_life_name', 'lbl_e_prop_life_mult_s', 'lbl_e_prop_life_mult_t']:
            mx_root.remove(elem)
            print(f"Removed element {eid}")

    # 7. Add LandlordAuditLog class and edge to User
    c_audit = ET.SubElement(mx_root, 'mxCell', 
                            id="c_audit_log", 
                            value="LandlordAuditLog", 
                            style="swimlane;fontStyle=1;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=26;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=0;marginBottom=0;fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.5;fontColor=#000000;fontSize=12;fontFamily=Helvetica;",
                            vertex="1", parent="1")
    ET.SubElement(c_audit, 'mxGeometry', x="50", y="520", width="210", height="115", **{'as': 'geometry'})

    attrs_audit = ET.SubElement(c_audit, 'mxCell',
                                 id="attrs_c_audit_log",
                                 value="id\naction\nreason\nip_address\ncreated_at",
                                 style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=8;spacingRight=6;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=10;fontColor=#000000;fontFamily=Helvetica;",
                                 vertex="1", parent="c_audit_log")
    ET.SubElement(attrs_audit, 'mxGeometry', y="26", width="210", height="89", **{'as': 'geometry'})

    # Edge from c_user to c_audit_log
    e_user_audit = ET.SubElement(mx_root, 'mxCell',
                                 id="e_user_audit",
                                 value="",
                                 style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;startArrow=none;endArrow=none;exitX=0;exitY=0.75;exitDx=0;exitDy=0;entryX=1;entryY=0.5;entryDx=0;entryDy=0;",
                                 edge="1", parent="1", source="c_user", target="c_audit_log")
    ET.SubElement(e_user_audit, 'mxGeometry', relative="1", **{'as': 'geometry'})

    # Label: audited / governed
    lbl_name = ET.SubElement(mx_root, 'mxCell',
                             id="lbl_e_user_audit_name",
                             value="audited / governed",
                             style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;fillColor=#ffffff;strokeColor=none;fontFamily=Helvetica;",
                             vertex="1", connectable="0", parent="e_user_audit")
    ET.SubElement(lbl_name, 'mxGeometry', x="0.0", y="0", relative="1", **{'as': 'geometry'})

    # Multiplicity User: 1
    lbl_s = ET.SubElement(mx_root, 'mxCell',
                          id="lbl_e_user_audit_mult_s",
                          value="1",
                          style="edgeLabel;html=1;align=left;verticalAlign=bottom;resizable=0;points=[];fontSize=10;fontColor=#000000;fillColor=none;strokeColor=none;fontFamily=Helvetica;",
                          vertex="1", connectable="0", parent="e_user_audit")
    ET.SubElement(lbl_s, 'mxGeometry', x="-0.85", y="0", relative="1", **{'as': 'geometry'})

    # Multiplicity AuditLog: 0..*
    lbl_t = ET.SubElement(mx_root, 'mxCell',
                          id="lbl_e_user_audit_mult_t",
                          value="0..*",
                          style="edgeLabel;html=1;align=right;verticalAlign=bottom;resizable=0;points=[];fontSize=10;fontColor=#000000;fillColor=none;strokeColor=none;fontFamily=Helvetica;",
                          vertex="1", connectable="0", parent="e_user_audit")
    ET.SubElement(lbl_t, 'mxGeometry', x="0.85", y="0", relative="1", **{'as': 'geometry'})

    print("Added LandlordAuditLog class and edge e_user_audit")

    # Serialize back
    xml_str = ET.tostring(root, encoding='utf-8').decode('utf-8')
    full_xml = '<?xml version="1.0" encoding="UTF-8"?>\n' + xml_str
    with open('docs/diagrams/domain_class_diagram.drawio', 'w', encoding='utf-8') as f:
        f.write(full_xml)
    print("Updated docs/diagrams/domain_class_diagram.drawio successfully!")

if __name__ == '__main__':
    update_dcd()
