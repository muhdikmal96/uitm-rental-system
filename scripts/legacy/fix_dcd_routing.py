import re

def fix_dcd():
    file_path = 'docs/diagrams/domain_class_diagram.drawio'
    with open(file_path, 'r', encoding='utf-8') as f:
        xml = f.read()

    # 1. Remove stray lbl_e_prop_life elements
    xml = re.sub(r'<mxCell id="lbl_e_prop_life_s".*?</mxCell>\s*', '', xml, flags=re.DOTALL)
    xml = re.sub(r'<mxCell id="lbl_e_prop_life_t".*?</mxCell>\s*', '', xml, flags=re.DOTALL)

    # 2. Match e_user_app and its labels
    pattern = r'(<mxCell id="e_user_app".*?</mxCell>\s*<mxCell id="lbl_e_user_app_name".*?</mxCell>\s*<mxCell id="lbl_e_user_app_s".*?</mxCell>\s*<mxCell id="lbl_e_user_app_t".*?</mxCell>)'
    
    new_block = '''<mxCell id="e_user_app" edge="1" parent="1" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#000000;strokeWidth=1.2;startArrow=none;endArrow=none;exitX=1.0;exitY=0.85;exitDx=0;exitDy=0;entryX=0.0;entryY=0.25;entryDx=0;entryDy=0;" value="">
                    <mxGeometry relative="1" as="geometry">
                        <Array as="points">
                            <mxPoint x="760" y="379"/>
                            <mxPoint x="760" y="606"/>
                        </Array>
                    </mxGeometry>
                </mxCell>
                <mxCell id="lbl_e_user_app_name" connectable="0" parent="e_user_app" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=10;fontColor=#000000;fillColor=#ffffff;strokeColor=none;fontFamily=Helvetica;" value="submits" vertex="1">
                    <mxGeometry relative="1" x="0.0" as="geometry">
                        <mxPoint x="26" y="0" as="offset"/>
                    </mxGeometry>
                </mxCell>
                <mxCell id="lbl_e_user_app_s" connectable="0" parent="e_user_app" style="edgeLabel;html=1;align=center;verticalAlign=bottom;resizable=0;points=[];fontSize=10;fontStyle=1;fontColor=#000000;fillColor=#ffffff;strokeColor=none;fontFamily=Helvetica;" value="1" vertex="1">
                    <mxGeometry relative="1" x="-0.85" as="geometry">
                        <mxPoint x="14" y="-12" as="offset"/>
                    </mxGeometry>
                </mxCell>
                <mxCell id="lbl_e_user_app_t" connectable="0" parent="e_user_app" style="edgeLabel;html=1;align=center;verticalAlign=bottom;resizable=0;points=[];fontSize=10;fontStyle=1;fontColor=#000000;fillColor=#ffffff;strokeColor=none;fontFamily=Helvetica;" value="0..*" vertex="1">
                    <mxGeometry relative="1" x="0.85" as="geometry">
                        <mxPoint x="-14" y="-12" as="offset"/>
                    </mxGeometry>
                </mxCell>'''

    xml, count = re.subn(pattern, new_block, xml, flags=re.DOTALL)
    print(f"Replaced e_user_app block: {count} matches")

    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(xml)
    print(f"Saved {file_path} successfully!")

if __name__ == '__main__':
    fix_dcd()
