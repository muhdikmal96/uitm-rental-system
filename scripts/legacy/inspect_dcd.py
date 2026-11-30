import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/domain_class_diagram.drawio')
root = tree.getroot()
graph_model = root.find('.//mxGraphModel')
mx_root = graph_model.find('root')

cells = mx_root.findall('mxCell')
print(f'Total cells in DCD: {len(cells)}')
for c in cells:
    cid = c.attrib.get('id')
    val = c.attrib.get('value', '')
    parent = c.attrib.get('parent')
    style = c.attrib.get('style', '')
    geo = c.find('mxGeometry')
    g_str = f"x={geo.get('x')}, y={geo.get('y')}, w={geo.get('width')}, h={geo.get('height')}" if geo is not None else 'no-geo'
    if 'swimlane' in style:
        print(f"Class {cid}: {val} [{g_str}]")
    elif cid.startswith('attrs_'):
        first_few = val.replace('\n', ', ')[:80]
        print(f"  Attrs for {cid}: {first_few}...")
    elif c.attrib.get('source') or c.attrib.get('target'):
        print(f"Edge {cid}: {c.attrib.get('source')} -> {c.attrib.get('target')} (lbl={val})")
