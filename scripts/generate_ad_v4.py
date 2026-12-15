"""Build the approved SRS 1.4 activity pages. Run with Python 3.12."""
from pathlib import Path
from argparse import ArgumentParser
import re
import textwrap
import xml.etree.ElementTree as ET

from generate_ad_batch1 import (
    add_cell, new_diagram, S_START, S_END, S_DEC, S_ACT, S_WP, S_EDGE, S_LINE,
)

BASE = Path(__file__).resolve().parents[1]
OUTPUT = BASE / "docs/diagrams/AD_V4"


def page(code, name, actor, lines):
    """One vertical path with guarded exits, local returns and a terminal rail."""
    caption = f"AD{code}: {name}"
    rows = []
    y = 96
    note = ""
    for line in lines:
        kind, value = line[0], line[1:]
        if kind == "#":
            note = value
            continue
        assert kind in "AS+-", line
        prior = rows[-1][0] if rows else ""
        y += 128 if kind in "+-" and prior in ("+", "-") else (
            108 if kind in "+-" or prior in ("+", "-") else 84)
        rows.append((kind, value, y))
    assert note and rows[-1][0] == "S"
    bottom = y + 158
    tree, root = new_diagram("v4-ad" + code, caption, caption, name, actor,
                             bottom + 148, bottom + 58)
    tree.attrib = {"host": "app.diagrams.net", "type": "device"}
    root.find("mxCell[@id='lane_sys']").set("value", ":System")
    root.find("mxCell[@id='title']/mxGeometry").attrib.update(x="110", width="800")
    coords = {}
    rail = []

    def vertex(key, x, y, w, h, style, value=""):
        left = x < 370
        coords[key] = (x, y)
        add_cell(root, key, value, style, "lane_actor" if left else "lane_sys",
                 vertex=True, x=x-w//2-(0 if left else 370), y=y-32-h//2, w=w, h=h)
        return key

    def link(src, dst, guard="", points=None, ports=""):
        style = S_LINE if dst.startswith("wp_") else S_EDGE
        if ports:
            sides = {"B": ("0.5", "1"), "T": ("0.5", "0"),
                     "L": ("0", "0.5"), "R": ("1", "0.5")}
            for key, side in zip(("exit", "entry"), ports):
                xx, yy = sides[side]
                style += f"{key}X={xx};{key}Y={yy};"
        cell = add_cell(root, f"e_{src}_{dst}", guard, style, "frame", edge=True,
                        source=src, target=dst, points=points)
        if guard and ports == "BR":
            cell.find("mxGeometry").set("x", "-0.79")

    previous = vertex("n_start", 185 if rows[0][0] == "A" else 520, 96, 32, 32, S_START)
    guard = ""
    joins = []
    for index, (kind, value, y) in enumerate(rows):
        decision = kind in "+-"
        label, *branch = value.split("|")
        x = 185 if kind == "A" else 520
        key = ("d" if decision else kind.lower()) + str(index)
        if decision:
            vertex(key, x, y, 196, 84, S_DEC, label.replace("/", "\n"))
        else:
            vertex(key, x, y, 262 if x == 185 else 250, 54, S_ACT, textwrap.fill(label, 39, break_on_hyphens=False))
        px, py = coords[previous]
        if px == x:
            link(previous, key, guard, ports="BT")
        elif px == 185:
            link(previous, key, guard, [(px, y)], "BL")
        else:
            link(previous, key, guard, [(px, y)], "BR")
        previous = key
        guard = ""
        if decision:
            outcome, *redirect = branch
            side = vertex(f"b{index}", 770, y, 206, 60, S_ACT, textwrap.fill(outcome, 32, break_on_hyphens=False))
            link(key, side, "Yes" if kind == "+" else "No", ports="RL")
            guard = "No" if kind == "+" else "Yes"
            if redirect:
                target = index + int(redirect[0])
                assert rows[target][0] == "S", (code, value, target)
                joins.append((side, target, index))
            else:
                dot = vertex(f"wp_{index}", 910, y, 12, 12, S_WP)
                link(side, dot)
                rail.append(dot)
    for side, target, index in joins:
        link(side, f"s{target}", points=[(770, rows[target][2])],
             ports="BR" if target > index else "TR")
    dot = vertex("wp_result", 910, y, 12, 12, S_WP)
    link(previous, dot)
    rail.append(dot)
    rail.append(vertex("wp_end", 520, bottom-76, 12, 12, S_WP))
    for a, b in zip(rail, rail[1:]):
        link(a, b, points=[(910, bottom-76)] if b == "wp_end" else None)
    link("wp_end", vertex("n_end", 520, bottom, 32, 32, S_END))
    vertex("note_scope", 185, bottom-25, 310, 90,
           "shape=note;size=12;whiteSpace=wrap;html=1;align=left;spacing=10;"
           "fontSize=10;fontFamily=Arial;fontColor=#000000;fillColor=#FFFFFF;"
           "strokeColor=#000000;strokeWidth=1;", textwrap.fill(note, 51))
    ET.indent(tree, space="  ")
    return ET.tostring(tree, encoding="utf-8") + b"\n"


def generate(folder):
    source = (BASE / "docs/SRS/SRS.md").read_text(encoding="utf-8")
    specs = re.findall(r"^### 3\.2\.\d+ UC(\d+) (.*?) \{[^\n]+.*?^\| Actor: \| (.*?) \|", source, re.M | re.S)
    # Each block begins with a V4 ID. A and S identify actions. A plus
    # sends Yes to the side branch and a minus sends No. The optional
    # signed row offset rejoins the main path. A hash introduces a note.
    plans = Path(__file__).with_name("activity_v4.txt").read_text(encoding="utf-8")
    blocks = [block.splitlines() for block in plans.strip().split("\n\n")]
    assert [block[0] for block in blocks] == [n for n, _, _ in specs] and len(specs) == 41
    legacy = (BASE / "docs/diagrams/AD").resolve()
    if any(folder.resolve().is_relative_to(p) for p in (legacy, legacy.with_name("AD_V3"))):
        raise ValueError("Choose an output outside the historical AD directories.")
    folder.mkdir(exist_ok=True, parents=True)
    for (code, name, actor), block in zip(specs, blocks):
        actor = actor.split(" (")[0].replace(", ", " / ")
        data = page(code, name, actor, block[1:])
        dest = folder / f"AD{code}_{name.replace(' ', '_')}.drawio"
        dest.write_bytes(data)


if __name__ == "__main__":
    parser = ArgumentParser(description=__doc__)
    parser.add_argument("--output", type=Path, default=OUTPUT)
    generate(parser.parse_args().output)
