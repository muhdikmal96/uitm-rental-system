import xml.etree.ElementTree as ET

left_column = [
    ('uc01', 'Register Account'),
    ('uc05', 'Create Listing'),
    ('uc07', 'Update Listing'),
    ('uc09', 'Resubmit Listing'),
    ('uc10', 'Maintain Room Inventory'),
    ('uc14', 'Review Tenancy Application'),
    ('uc16', 'Verify Deposit'),
    ('uc19', 'Manage Rent Ledger'),
    ('uc04', 'Verify Landlord Identity'),
    ('uc08', 'Archive Listing'),
    ('uc11', 'Verify Listing'),
    ('uc12', 'Manage Landlord Accounts'),
    ('uc06', 'View Listings'),
    ('uc02', 'View Profile'),
    ('uc03', 'Update Profile'),
    ('uc23', 'Send Message'),
    ('uc24', 'Manage Notifications'),
]

right_column = [
    ('uc25', 'Send Verification Code'), # include from uc01
    ('uc13', 'Submit Tenancy Application'),
    ('uc15', 'Accept Tenancy Agreement'),
    ('uc26', 'Submit Deposit Receipt'),
    ('uc17', 'View Accommodation Details'),
    ('uc18', 'Submit Rent Receipt'),
    ('uc20', 'Set Lifestyle Preferences'),
    ('uc21', 'Update Matching Priorities'),
    ('uc22', 'View Compatible Housemates'),
]

# Total = 17 + 9 = 26 use cases!

# Boundary & placement parameters
bx, by, bw, bh = 170, 30, 720, 1010
y_start = 55
y_step = 55
oval_w = 220
oval_h = 38

boxes = {}
# Left column
for idx, (cid, title) in enumerate(left_column):
    x = bx + 30
    y = by + y_start + (idx * y_step)
    boxes[cid] = (x, y, oval_w, oval_h)

# Right column
for idx, (cid, title) in enumerate(right_column):
    x = bx + 470
    y = by + y_start + (idx * y_step)
    boxes[cid] = (x, y, oval_w, oval_h)

actors = {
    'actor_landlord': (40, 250, 45, 85),
    'actor_admin': (40, 680, 45, 85),
    'actor_student': (950, 280, 45, 85)
}

landlord_targets = [
    'uc01', 'uc05', 'uc07', 'uc09', 'uc10', 'uc14', 'uc16', 'uc19',
    'uc04', 'uc08', 'uc06', 'uc02', 'uc03', 'uc23', 'uc24'
]

admin_targets = [
    'uc04', 'uc08', 'uc11', 'uc12', 'uc06', 'uc02', 'uc03', 'uc23', 'uc24'
]

student_targets = [
    'uc13', 'uc15', 'uc26', 'uc17', 'uc18', 'uc20', 'uc21', 'uc22', # Right column
    'uc01', 'uc06', 'uc02', 'uc03', 'uc23', 'uc24' # Left column
]

def line_rect_intersect(p1, p2, rect):
    rx, ry, rw, rh = rect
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

# Define edges with waypoints where needed
edges = []

# 1. Landlord edges -> Left Column
for tgt in landlord_targets:
    s_pt = (40 + 45, 250 + 42)
    tx, ty, tw, th = boxes[tgt]
    t_pt = (tx, ty + th/2)
    edges.append(('actor_landlord', tgt, [s_pt, t_pt]))

# 2. Admin edges -> Left Column
for tgt in admin_targets:
    s_pt = (40 + 45, 680 + 42)
    tx, ty, tw, th = boxes[tgt]
    t_pt = (tx, ty + th/2)
    edges.append(('actor_admin', tgt, [s_pt, t_pt]))

# 3. Student edges -> Right Column (direct)
for tgt in ['uc13', 'uc15', 'uc26', 'uc17', 'uc18', 'uc20', 'uc21', 'uc22']:
    s_pt = (950, 280 + 42)
    tx, ty, tw, th = boxes[tgt]
    t_pt = (tx + tw, ty + th/2)
    edges.append(('actor_student', tgt, [s_pt, t_pt]))

# 4. Student -> uc01 (over top)
s_pt = (950, 280 + 42)
t_pt = (boxes['uc01'][0] + boxes['uc01'][2]/2, boxes['uc01'][1])
wp1 = (920, 50)
wp2 = (boxes['uc01'][0] + boxes['uc01'][2]/2, 50)
edges.append(('actor_student', 'uc01', [s_pt, wp1, wp2, t_pt]))

# 5. Student -> Left Column bottom (uc06, uc02, uc03, uc23, uc24)
# Waypoint routes below row 8 of right column (row 8 ends at y = by + y_start + 8*55 + 38 = 30 + 55 + 440 + 38 = 563)
# So at y = 600, right side is completely clear!
for tgt in ['uc06', 'uc02', 'uc03', 'uc23', 'uc24']:
    s_pt = (950, 280 + 42)
    tx, ty, tw, th = boxes[tgt]
    t_pt = (tx + tw, ty + th/2)
    # Waypoint down the right margin to y = 580, then straight to t_pt
    wp = (920, 580)
    edges.append(('actor_student', tgt, [s_pt, wp, t_pt]))

# Check collisions
collisions = []
for src, tgt, pts in edges:
    for i in range(len(pts) - 1):
        seg_p1 = pts[i]
        seg_p2 = pts[i+1]
        for other_id, rect in boxes.items():
            if other_id != tgt and other_id != src:
                if line_rect_intersect(seg_p1, seg_p2, rect):
                    collisions.append((src, tgt, other_id))

print(f"Total collisions in 17/9 layout: {len(collisions)}")
for src, tgt, other in collisions:
    print(f"Collision: {src} -> {tgt} intersects {other}")
