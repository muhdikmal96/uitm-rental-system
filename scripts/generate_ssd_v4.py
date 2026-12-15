"""Regenerate the V4 SSD set from approved descriptions and traced interactions."""
from argparse import ArgumentParser
from pathlib import Path
import re
import xml.etree.ElementTree as ET

from generate_ssd_batch6 import SsdBuilder, S_REQ, S_RET

BASE = Path(__file__).resolve().parents[1]
DEFAULT = BASE / "docs/diagrams/SSD/V4"
ACTOR, SYSTEM, WIDTH = 175, 705, 1140


def build(code, title, actors, lines, courses):
    """Each line starts with SRS course references, followed by ordered UML events."""
    key = f"SSD{code}"
    b = SsdBuilder(key, f"{key}: {title}", WIDTH, ACTOR, actors, SYSTEM, actor_hdr_w=300)
    stack, refs, seen = [], {}, set()
    edge, floor, seq = 158, 178, 0
    for line in lines:
        tag, events = line.split(" ", 1)
        seen.update(tag.split(","))
        for token in events.split(";"):
            op, text = token[0], token[1:]
            seq += 1
            idx = str(seq)
            if op in "[?~":
                kind = {"[": "alt", "?": "opt", "~": "loop"}[op]
                x, top = 18 + 14 * len(stack), edge
                stack.append([idx, x, top, kind, 1])
                b.open_frag("f"+idx, kind, x, top, WIDTH-2*x, "g"+idx, f"[{text}]", 465)
                edge = top + 48 + 24
                refs["g"+idx] = tag
            elif op == "|":
                assert stack[-1][3] == "alt"
                stack[-1][4] += 1
                x = stack[-1][1]
                b.add_divider("d"+idx, x, edge, WIDTH-2*x, "g"+idx, f"[{text}]", 465)
                edge += 26 + 24
                refs["g"+idx] = tag
            elif op == "]":
                fid, _, top, kind, operands = stack.pop()
                assert not text and (kind != "alt" or operands >= 2)
                b.close_frag("f"+fid, top, edge)
                edge += 14
            else:
                assert op in "><*" and re.fullmatch(r"[a-z]\w*\(.*\)", text), token
                y = max(edge + (12 if op == "*" else 25), floor)
                if op == "*":
                    b.self_call("m"+idx, text, y)
                elif op == ">":
                    b.msg("m"+idx, text, S_REQ, ACTOR, SYSTEM, y)
                else:
                    b.msg("m"+idx, text, S_RET, SYSTEM, ACTOR, y)
                refs["m"+idx] = tag
                floor = y + 68
                edge = y + (45 if op == "*" else 22)
    assert not stack and seen == courses, (key, seen ^ courses, stack)
    page = b.to_diagram(edge + 16)
    for cell in page.findall(".//mxCell"):
        cid = cell.get("id")
        if cid in refs:
            cell.set("srs", f"UC{code} " + refs[cid])
        if cid.startswith("g"):
            cell.find("mxGeometry").set("x", str(ACTOR + 22))
    xml = ET.Element("mxfile", host="app.diagrams.net", type="device")
    xml.append(page)
    ET.indent(xml, space="  ")
    return ET.tostring(xml, encoding="utf-8") + b"\n"


def generate(folder):
    source = (BASE / "docs/SRS/SRS.md").read_text(encoding="utf-8")
    specs = re.split(r"^### 3\.2\.\d+ UC(\d+) (.*?) \{[^\n]+\n", source, flags=re.M)
    blocks = Path(__file__).with_name("ssd_v4.txt").read_text(encoding="utf-8").strip().split("\n\n")
    assert len(blocks) == 41 and len(specs) == 124
    if folder.resolve().is_relative_to(DEFAULT.parent.resolve()) and folder.resolve() != DEFAULT.resolve():
        raise ValueError("Preserve historical SSD versions.")
    folder.mkdir(parents=True, exist_ok=True)
    for code, title, body, block in zip(specs[1::3], specs[2::3], specs[3::3], blocks):
        ident, *lines = block.splitlines()
        assert code == ident, (code, ident)
        actor = re.search(r"\| Actor: \| (.*?) \|", body).group(1).split(" (")[0].replace(", ", " / ")
        courses = set(re.findall(r"\b(A\d+|E\d+\.\d+)\b", body))
        courses.update(re.findall(r"^\| \| (\d+)\.", body, re.M))
        ad = BASE / "docs/diagrams/AD_V4" / f"AD{code}_{title.replace(' ', '_')}.drawio"
        assert ET.parse(ad).find(".//mxCell[@id='lane_actor']").get("value") == actor
        data = build(code, title, actor, lines, courses)
        (folder / f"SSD{code}_{title.replace(' ', '_')}.drawio").write_bytes(data)


if __name__ == "__main__":
    parser = ArgumentParser(description=__doc__)
    parser.add_argument("--output", type=Path, default=DEFAULT)
    generate(parser.parse_args().output)
