import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
root = tree.getroot()

# 1. Update Actors: black color, label on TOP
actor_styles = {
    'actor_landlord': "shape=umlActor;verticalLabelPosition=top;verticalAlign=bottom;html=1;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;fontStyle=1;fontSize=12;fontColor=#000000;",
    'actor_admin': "shape=umlActor;verticalLabelPosition=top;verticalAlign=bottom;html=1;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;fontStyle=1;fontSize=12;fontColor=#000000;",
    'actor_student': "shape=umlActor;verticalLabelPosition=top;verticalAlign=bottom;html=1;outlineConnect=0;fillColor=#ffffff;strokeColor=#000000;fontStyle=1;fontSize=12;fontColor=#000000;"
}

for aid, st in actor_styles.items():
    cell = root.find(f".//*[@id='{aid}']")
    if cell is not None:
        cell.set('style', st)

# 2. Update all Edges: black color
for c in root.findall(".//mxCell"):
    cid = c.attrib.get('id', '')
    if cid.startswith('edge_'):
        style = c.attrib.get('style', '')
        # Replace colored stroke with #000000
        for col in ['#3b82f6', '#ef4444', '#10b981', '#475569']:
            style = style.replace(col, '#000000')
        style = style.replace('fontColor=#1e293b', 'fontColor=#000000')
        c.set('style', style)
        
        # Ensure edge_137 and edge_138 have source='actor_student'
        if cid in ['edge_137', 'edge_138']:
            if not c.attrib.get('source'):
                c.set('source', 'actor_student')

# 3. Save updated XML
tree.write('docs/diagrams/uitm_use_case.drawio', encoding='utf-8', xml_declaration=True)
print("Updated docs/diagrams/uitm_use_case.drawio successfully with black styles & top labels!")
