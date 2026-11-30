import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
root = tree.getroot()
graph_model = root.find('.//mxGraphModel')
mx_root = graph_model.find('root')

cells = mx_root.findall('mxCell')
print(f'Total cells: {len(cells)}')
for c in cells:
    cid = c.attrib.get('id')
    val = c.attrib.get('value', '')
    parent = c.attrib.get('parent')
    src = c.attrib.get('source')
    tgt = c.attrib.get('target')
    if src or tgt:
        print(f'Edge {cid}: {src} -> {tgt}')
    elif cid in ['0', '1']:
        continue
    else:
        geo = c.find('mxGeometry')
        g_str = f"x={geo.get('x')}, y={geo.get('y')}, w={geo.get('width')}, h={geo.get('height')}" if geo is not None else 'no-geo'
        print(f'Node {cid} (parent={parent}): {val} [{g_str}]')
