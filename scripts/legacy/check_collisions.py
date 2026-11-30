import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
root = tree.getroot()

boundary = root.find(".//*[@id='boundary']")
b_geo = boundary.find('mxGeometry')
bx, by = float(b_geo.get('x')), float(b_geo.get('y'))

boxes = {}
for c in root.findall('.//mxCell'):
    cid = c.attrib.get('id', '')
    if cid.startswith('uc'):
        geo = c.find('mxGeometry')
        cx = bx + float(geo.get('x'))
        cy = by + float(geo.get('y'))
        cw = float(geo.get('width'))
        ch = float(geo.get('height'))
        boxes[cid] = (cx, cy, cw, ch)

actors = {}
for aid in ['actor_landlord', 'actor_admin', 'actor_student']:
    c = root.find(f'.//*[@id="{aid}"]')
    geo = c.find('mxGeometry')
    actors[aid] = (float(geo.get('x')), float(geo.get('y')), float(geo.get('width')), float(geo.get('height')))

def line_rect_intersect(p1, p2, rect):
    rx, ry, rw, rh = rect
    # 3px inner margin
    rx, ry, rw, rh = rx + 3, ry + 3, rw - 6, rh - 6
    x1, y1 = p1
    x2, y2 = p2
    dx = x2 - x1
    dy = y2 - y1
    p = [-dx, dx, -dy, dy]
    q = [x1 - rx, rx + rw - x1, y1 - ry, ry + rh - y1]
    u1, u2 = 0.0, 1.0
    for i in range(4):
        if p[i] == 0:
            if q[i] < 0:
                return False
        else:
            t = q[i] / p[i]
            if p[i] < 0:
                if t > u2: return False
                if t > u1: u1 = t
            else:
                if t < u1: return False
                if t < u2: u2 = t
    return u1 <= u2

collisions = []
for c in root.findall('.//mxCell'):
    src = c.attrib.get('source')
    tgt = c.attrib.get('target')
    cid = c.attrib.get('id', '')
    if src in actors and tgt in boxes:
        ax, ay, aw, ah = actors[src]
        s_pt = (ax + aw, ay + ah/2) if src != 'actor_student' else (ax, ay + ah/2)
        tx, ty, tw, th = boxes[tgt]
        
        # Check if entry is top or right
        style = c.attrib.get('style', '')
        if 'entryX=0.5;entryY=0' in style:
            t_pt = (tx + tw/2, ty)
        elif 'entryX=1' in style:
            t_pt = (tx + tw, ty + th/2)
        else:
            t_pt = (tx, ty + th/2)
        
        pts = [s_pt]
        geo = c.find('mxGeometry')
        if geo is not None:
            arr = geo.find('Array')
            if arr is not None:
                for pt in arr.findall('mxPoint'):
                    pts.append((float(pt.get('x')), float(pt.get('y'))))
        pts.append(t_pt)
        
        # Check each segment
        for i in range(len(pts) - 1):
            p1 = pts[i]
            p2 = pts[i+1]
            for other_id, rect in boxes.items():
                if other_id != tgt:
                    if line_rect_intersect(p1, p2, rect):
                        collisions.append((src, tgt, other_id, p1, p2))

print(f"Total segment collisions found in uitm_use_case.drawio: {len(collisions)}")
for src, tgt, other, p1, p2 in collisions:
    print(f"Collision: {src} -> {tgt} intersects {other} on segment {p1} -> {p2}")
