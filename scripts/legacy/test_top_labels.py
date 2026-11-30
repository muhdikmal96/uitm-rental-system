import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import matplotlib.patches as patches
import xml.etree.ElementTree as ET

tree = ET.parse('docs/diagrams/uitm_use_case.drawio')
root = tree.getroot()
graph_model = root.find('.//mxGraphModel')
mx_root = graph_model.find('root')

# Canvas
fig, ax = plt.subplots(figsize=(14, 14), dpi=220)
ax.set_xlim(0, 920)
ax.set_ylim(1080, 0) # Invert Y
ax.axis('off')

# Boundary
boundary = mx_root.find(".//*[@id='boundary']")
b_geo = boundary.find('mxGeometry')
bx, by, bw, bh = float(b_geo.get('x')), float(b_geo.get('y')), float(b_geo.get('width')), float(b_geo.get('height'))

rect_b = patches.FancyBboxPatch((bx, by), bw, bh, boxstyle="round,pad=0",
                                facecolor="#ffffff", edgecolor="#000000", linewidth=1.5)
ax.add_patch(rect_b)
# Header
rect_h = patches.Rectangle((bx, by), bw, 28, facecolor="#f1f5f9", edgecolor="#000000", linewidth=1.2)
ax.add_patch(rect_h)
ax.text(bx + bw/2, by + 18, boundary.attrib.get('value', ''), ha='center', va='center',
        fontsize=10, fontweight='bold', color='#000000', fontfamily='sans-serif')

# Actors: All black, label on TOP
actors = ['actor_landlord', 'actor_admin', 'actor_student']
node_centers = {}

for aid in actors:
    act = mx_root.find(f".//*[@id='{aid}']")
    geo = act.find('mxGeometry')
    ax_pos, ay_pos, aw, ah = float(geo.get('x')), float(geo.get('y')), float(geo.get('width')), float(geo.get('height'))
    
    # Head & Body
    head = patches.Circle((ax_pos + aw/2, ay_pos + 18), 12, facecolor="#ffffff", edgecolor="#000000", linewidth=1.5)
    ax.add_patch(head)
    ax.plot([ax_pos + aw/2, ax_pos + aw/2], [ay_pos + 30, ay_pos + 60], color="#000000", linewidth=1.5)
    ax.plot([ax_pos, ax_pos + aw], [ay_pos + 42, ay_pos + 42], color="#000000", linewidth=1.5)
    ax.plot([ax_pos + aw/2, ax_pos + 5], [ay_pos + 60, ay_pos + 80], color="#000000", linewidth=1.5)
    ax.plot([ax_pos + aw/2, ax_pos + aw - 5], [ay_pos + 60, ay_pos + 80], color="#000000", linewidth=1.5)
    
    # Label ABOVE head
    ax.text(ax_pos + aw/2, ay_pos - 8, act.attrib.get('value', ''), ha='center', va='bottom',
            fontsize=10, fontweight='bold', color="#000000", fontfamily='sans-serif')
    
    # Connection point: right side for landlord/admin, left side for student
    if aid == 'actor_student':
        node_centers[aid] = (ax_pos, ay_pos + 42)
    else:
        node_centers[aid] = (ax_pos + aw, ay_pos + 42)

# Use Cases: All black borders
for c in mx_root.findall(".//mxCell"):
    cid = c.attrib.get('id', '')
    if cid.startswith('uc'):
        geo = c.find('mxGeometry')
        cx = bx + float(geo.get('x'))
        cy = by + float(geo.get('y'))
        cw = float(geo.get('width'))
        ch = float(geo.get('height'))
        
        is_inc = (cid == 'uc25')
        fc = "#f8fafc" if is_inc else "#ffffff"
        ls = "--" if is_inc else "-"
        ellipse = patches.Ellipse((cx + cw/2, cy + ch/2), cw, ch,
                                  facecolor=fc, edgecolor="#000000", linestyle=ls, linewidth=1.2)
        ax.add_patch(ellipse)
        val = c.attrib.get('value', '')
        style_str = 'italic' if is_inc else 'normal'
        ax.text(cx + cw/2, cy + ch/2, val, ha='center', va='center',
                fontsize=7.8, color="#000000", fontfamily='sans-serif', fontstyle=style_str)
        node_centers[cid] = {
            'left': (cx, cy + ch/2),
            'right': (cx + cw, cy + ch/2),
            'top': (cx + cw/2, cy),
            'bottom': (cx + cw/2, cy + ch),
            'center': (cx + cw/2, cy + ch/2)
        }

# Edges: All black
for c in mx_root.findall(".//mxCell"):
    src = c.attrib.get('source')
    tgt = c.attrib.get('target')
    cid = c.attrib.get('id', '')
    
    if cid == 'edge_inc_01_25':
        pt_src = node_centers['uc01']['right']
        pt_tgt = node_centers['uc25']['left']
        ax.annotate("", xy=pt_tgt, xytext=pt_src,
                    arrowprops=dict(arrowstyle="->", color="#000000", linestyle="--", lw=1.3))
        mid_x = (pt_src[0] + pt_tgt[0]) / 2
        mid_y = (pt_src[1] + pt_tgt[1]) / 2
        ax.text(mid_x, mid_y, "<<include>>", ha='center', va='center',
                fontsize=8, color="#000000", fontstyle='italic',
                bbox=dict(boxstyle="square,pad=0.2", facecolor="#ffffff", edgecolor="none"))
    else:
        # Check if edge has source/target or sourcePoint
        if not tgt:
            continue
        
        t_nodes = node_centers.get(tgt)
        if not t_nodes:
            continue
        
        style = c.attrib.get('style', '')
        if 'entryX=0.5;entryY=0' in style or 'entryY=-' in style:
            t_pt = t_nodes['top']
        elif 'entryX=0.989' in style or 'entryX=1' in style:
            t_pt = t_nodes['right']
        elif 'entryX=0' in style:
            t_pt = t_nodes['left']
        else:
            t_pt = t_nodes['left']
            
        if src in node_centers:
            s_pt = node_centers[src]
        else:
            # Check sourcePoint
            geo = c.find('mxGeometry')
            if geo is not None:
                sp_x = geo.attrib.get('sourcePoint')
                # fallback to student if edge_137/138
                s_pt = node_centers['actor_student']
            else:
                s_pt = node_centers['actor_student']
        
        pts_x = [s_pt[0]]
        pts_y = [s_pt[1]]
        geo = c.find('mxGeometry')
        if geo is not None:
            arr = geo.find('Array')
            if arr is not None:
                for pt in arr.findall('mxPoint'):
                    pts_x.append(float(pt.get('x')))
                    pts_y.append(float(pt.get('y')))
        pts_x.append(t_pt[0])
        pts_y.append(t_pt[1])
        
        ax.plot(pts_x, pts_y, color="#000000", linewidth=0.9)

plt.tight_layout()
plt.savefig('docs/diagrams/test_black_toplabel.png', dpi=220, bbox_inches='tight')
plt.close()
print("Saved test_black_toplabel.png")
