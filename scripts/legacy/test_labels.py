import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
root = tree.getroot()

for aid in ['actor_landlord', 'actor_admin', 'actor_student']:
    cell = root.find(f".//*[@id='{aid}']")
    geo = cell.find('mxGeometry')
    print(aid, cell.attrib.get('value'), cell.attrib.get('style'))
    print('Geometry:', geo.attrib)
