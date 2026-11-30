"""
SRS-INTEGRATION-01-R1: Automated Appendix A, TOC, and Pagination Integration Pipeline.

Executes:
  SRS-INT-01: Renders 36 AD pages + 1 DCD page + 36 SSD pages (73 total) to crisp 2x PNGs
              in %TEMP%/srs_integration_01_r1/diagrams/ using headless Chrome + Draw.io 1.19.0.
  SRS-INT-02: Updates docs/SRS/SRS.md (Cover v1.2, TOC indentation + Appendix A sub-entries,
              Revisions v1.2 row, and structured Appendix A with 36 AD + DCD + 36 SSD registers).
  SRS-INT-03: Updates docs/SRS/SRS_Pyxis_Final_V2_Updated.docx (Cover v1.2 / 29 Nov 2026,
              Table 0 v1.2 row, Appendix A 36 AD + DCD + 36 SSD PNGs with keep_with_next=True
              and proportional margin-safe scaling, preserving all 86 tables).
  SRS-INT-04: Evaluates & saves live DOCX TOC page numbers via headless Word COM, exports PDF
              to %TEMP%/srs_integration_01_r1/, audits 100% TOC-to-PDF match, zero orphans,
              zero blank pages, 73 Appendix A diagrams, and renders inspection PNGs.
"""

from __future__ import annotations

import argparse
import concurrent.futures
import hashlib
import http.server
import json
import os
import re
import shutil
import socketserver
import subprocess
import sys
import tempfile
import threading
import xml.etree.ElementTree as ET
from pathlib import Path
from typing import Dict, List, Tuple

import docx
from docx.enum.style import WD_STYLE_TYPE
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT, WD_TAB_LEADER
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn
from docx.shared import Inches, Pt, RGBColor
from PIL import Image
import pymupdf
import win32com.client


REPO_ROOT = Path(__file__).resolve().parent.parent
SRS_MD_PATH = REPO_ROOT / "docs" / "SRS" / "SRS.md"
SRS_DOCX_PATH = REPO_ROOT / "docs" / "SRS" / "SRS_Pyxis_Final_V2_Updated.docx"
AD_DIR = REPO_ROOT / "docs" / "diagrams" / "AD"
SSD_DIR = REPO_ROOT / "docs" / "diagrams" / "SSD"
DCD_PATH = REPO_ROOT / "docs" / "diagrams" / "domain_class_diagram.drawio"

VIEWER_JS = Path(
    r"C:\Users\User\.vscode\extensions\hediet.vscode-drawio-1.19.0\drawio\src\main\webapp\js\viewer-static.min.js"
)
CHROME_EXE = Path(r"C:\Program Files\Google\Chrome\Application\chrome.exe")

SCRATCH_DIR = Path(os.environ.get("TEMP", tempfile.gettempdir())) / "srs_integration_01_r1"
DIAGRAMS_OUT_DIR = SCRATCH_DIR / "diagrams"
PDF_OUT_PATH = SCRATCH_DIR / "SRS_Pyxis_Final_V2_Updated.pdf"
PDF_PAGES_DIR = SCRATCH_DIR / "pdf_pages"
MANIFEST_PATH = DIAGRAMS_OUT_DIR / "render_manifest.json"


def sha256_file(path: Path) -> str:
    return hashlib.sha256(path.read_bytes()).hexdigest().upper()


def normalize_diagram_title(raw_name: str, kind: str) -> Tuple[str, str, str]:
    """Return (diagram_id, clean_title, canonical_caption) for AD, SSD, or DCD."""
    if kind == "DCD":
        return "DCD", "Domain Class Diagram", "Domain Class Diagram"
    m = re.match(r"^((?:AD|SSD)\d{3}(?:\.\d+)?)\s*:?\s*(.+)$", raw_name.strip())
    if not m:
        raise ValueError(f"Unexpected diagram name format: {raw_name!r}")
    diag_id, title = m.group(1), m.group(2).strip()
    return diag_id, title, f"{diag_id}: {title}"


def collect_canonical_diagrams() -> List[Dict]:
    """Collect all 73 ratified canonical diagram pages in exact SRS order."""
    items: List[Dict] = []

    ad_files = sorted(AD_DIR.glob("AD*.drawio"))
    assert len(ad_files) == 27, f"Expected 27 AD files, got {len(ad_files)}"
    for fpath in ad_files:
        root = ET.fromstring(fpath.read_bytes())
        diags = root.findall("diagram")
        for p_idx, diag in enumerate(diags):
            mg = diag.find("mxGraphModel")
            pw, ph = int(mg.attrib["pageWidth"]), int(mg.attrib["pageHeight"])
            diag_id, title, caption = normalize_diagram_title(diag.attrib["name"], "AD")
            items.append({
                "kind": "AD",
                "id": diag_id,
                "title": title,
                "caption": caption,
                "source_path": fpath,
                "rel_from_srs": f"../diagrams/AD/{fpath.name}",
                "rel_from_repo": f"docs/diagrams/AD/{fpath.name}",
                "page_index": p_idx,
                "page_count": len(diags),
                "canvas_w": pw,
                "canvas_h": ph,
                "png_name": f"{diag_id.replace('.', '_')}.png",
            })

    dcd_root = ET.fromstring(DCD_PATH.read_bytes())
    dcd_diags = dcd_root.findall("diagram")
    assert len(dcd_diags) == 1, f"Expected 1 DCD page, got {len(dcd_diags)}"
    dcd_mg = dcd_diags[0].find("mxGraphModel")
    items.append({
        "kind": "DCD",
        "id": "DCD",
        "title": "Domain Class Diagram",
        "caption": "Domain Class Diagram",
        "source_path": DCD_PATH,
        "rel_from_srs": "../diagrams/domain_class_diagram.drawio",
        "rel_from_repo": "docs/diagrams/domain_class_diagram.drawio",
        "page_index": 0,
        "page_count": 1,
        "canvas_w": int(dcd_mg.attrib["pageWidth"]),
        "canvas_h": int(dcd_mg.attrib["pageHeight"]),
        "png_name": "domain_class_diagram.png",
    })

    ssd_files = sorted(SSD_DIR.glob("SSD*.drawio"))
    assert len(ssd_files) == 27, f"Expected 27 SSD files, got {len(ssd_files)}"
    for fpath in ssd_files:
        root = ET.fromstring(fpath.read_bytes())
        diags = root.findall("diagram")
        for p_idx, diag in enumerate(diags):
            mg = diag.find("mxGraphModel")
            pw, ph = int(mg.attrib["pageWidth"]), int(mg.attrib["pageHeight"])
            diag_id, title, caption = normalize_diagram_title(diag.attrib["name"], "SSD")
            items.append({
                "kind": "SSD",
                "id": diag_id,
                "title": title,
                "caption": caption,
                "source_path": fpath,
                "rel_from_srs": f"../diagrams/SSD/{fpath.name}",
                "rel_from_repo": f"docs/diagrams/SSD/{fpath.name}",
                "page_index": p_idx,
                "page_count": len(diags),
                "canvas_w": pw,
                "canvas_h": ph,
                "png_name": f"{diag_id.replace('.', '_')}.png",
            })

    ad_cnt = sum(1 for x in items if x["kind"] == "AD")
    dcd_cnt = sum(1 for x in items if x["kind"] == "DCD")
    ssd_cnt = sum(1 for x in items if x["kind"] == "SSD")
    assert (ad_cnt, dcd_cnt, ssd_cnt) == (36, 1, 36), f"Unexpected counts: {(ad_cnt, dcd_cnt, ssd_cnt)}"
    return items


# ---------------------------------------------------------------------------
# SRS-INT-01: Headless Chrome + Draw.io 1.19.0 High-Resolution PNG Rendering
# ---------------------------------------------------------------------------

def render_all_diagrams(items: List[Dict], dpr: int = 2, skip_existing: bool = False) -> List[Dict]:
    DIAGRAMS_OUT_DIR.mkdir(parents=True, exist_ok=True)
    if skip_existing and MANIFEST_PATH.exists():
        manifest = json.loads(MANIFEST_PATH.read_text(encoding="utf-8"))
        if len(manifest) == 73 and all(Path(m["png_path"]).exists() for m in manifest):
            print(f"[SRS-INT-01] Reusing 73 existing PNGs from {DIAGRAMS_OUT_DIR}")
            return manifest

    assert VIEWER_JS.exists(), f"Missing viewer-static.min.js: {VIEWER_JS}"
    assert CHROME_EXE.exists(), f"Missing Chrome executable: {CHROME_EXE}"

    with tempfile.TemporaryDirectory() as tmp:
        tp = Path(tmp)
        shutil.copy2(VIEWER_JS, tp / "viewer-static.min.js")

        # Write all 73 static HTML files first
        jobs = []
        for idx, it in enumerate(items):
            xml_text = it["source_path"].read_text(encoding="utf-8")
            pw, ph = it["canvas_w"], it["canvas_h"]
            cfg = {"highlight": "#0000ff", "nav": False, "resize": True, "page": it["page_index"], "xml": xml_text}
            cfg_esc = (
                json.dumps(cfg)
                .replace("&", "&amp;")
                .replace('"', "&quot;")
                .replace("<", "&lt;")
                .replace(">", "&gt;")
            )
            html_name = f"page_{idx:03d}.html"
            html = (
                f'<!doctype html><html><head><meta charset="utf-8"><link rel="icon" href="data:,"><style>'
                f'html,body{{margin:0;padding:0;background:#fff;width:{pw}px;height:{ph}px;overflow:hidden;}}'
                f'.mxgraph{{width:{pw}px;height:{ph}px;}}'
                f'</style></head><body>'
                f'<div id="graph" class="mxgraph" data-mxgraph="{cfg_esc}"></div>'
                f'<script src="viewer-static.min.js"></script></body></html>'
            )
            (tp / html_name).write_text(html, encoding="utf-8")
            out_png = DIAGRAMS_OUT_DIR / it["png_name"]
            jobs.append((idx, it, html_name, out_png))

        class QuietHandler(http.server.SimpleHTTPRequestHandler):
            def __init__(self, *a, **k):
                super().__init__(*a, directory=str(tp), **k)

            def log_message(self, *a):
                pass

        class FastHTTPServer(socketserver.ThreadingTCPServer):
            daemon_threads = True
            allow_reuse_address = True

        with FastHTTPServer(("127.0.0.1", 0), QuietHandler) as httpd:
            port = httpd.server_address[1]
            srv_thread = threading.Thread(target=httpd.serve_forever, daemon=True)
            srv_thread.start()
            try:
                def run_one(job):
                    idx, it, html_name, out_png = job
                    pw, ph = it["canvas_w"], it["canvas_h"]
                    prof = tp / f"prof_{idx:03d}"
                    subprocess.run(
                        [
                            str(CHROME_EXE),
                            "--headless=new",
                            "--disable-gpu",
                            "--hide-scrollbars",
                            f"--force-device-scale-factor={dpr}",
                            f"--user-data-dir={prof}",
                            f"--window-size={pw},{ph}",
                            f"--screenshot={out_png}",
                            f"http://127.0.0.1:{port}/{html_name}",
                        ],
                        check=True,
                        capture_output=True,
                        text=True,
                        timeout=60,
                    )
                    im = Image.open(out_png)
                    exp_size = (pw * dpr, ph * dpr)
                    assert im.size == exp_size, f"{it['id']} PNG size {im.size} != {exp_size}"
                    return {
                        "index": idx + 1,
                        "kind": it["kind"],
                        "id": it["id"],
                        "title": it["title"],
                        "caption": it["caption"],
                        "source_rel": it["rel_from_repo"],
                        "source_srs_rel": it["rel_from_srs"],
                        "source_sha256": sha256_file(it["source_path"]),
                        "page_index": it["page_index"],
                        "page_count": it["page_count"],
                        "canvas_w": pw,
                        "canvas_h": ph,
                        "png_path": str(out_png),
                        "png_w": im.size[0],
                        "png_h": im.size[1],
                        "png_bytes": out_png.stat().st_size,
                        "png_sha256": sha256_file(out_png),
                    }

                with concurrent.futures.ThreadPoolExecutor(max_workers=4) as pool:
                    manifest = list(pool.map(run_one, jobs))
            finally:
                httpd.shutdown()

    MANIFEST_PATH.write_text(json.dumps(manifest, indent=2), encoding="utf-8")
    print(f"[SRS-INT-01] Rendered 73/73 diagrams at {dpr}x DPR into {DIAGRAMS_OUT_DIR}")
    return manifest


# ---------------------------------------------------------------------------
# SRS-INT-02: Update docs/SRS/SRS.md (Cover, TOC, Revisions, Appendix A)
# ---------------------------------------------------------------------------

def update_srs_markdown(manifest: List[Dict]) -> None:
    text = SRS_MD_PATH.read_text(encoding="utf-8")

    # 1. Cover metadata Version 1.2 & Date 29 November 2026
    text = re.sub(r"\*\*Version:\*\*\s*[^\n]+", "**Version:** 1.2  ", text, count=1)
    text = re.sub(r"\*\*Date:\*\*\s*[^\n]+", "**Date:** 29 November 2026", text, count=1)

    # 2. Fix TOC indentation under 3.2 USE CASE DESCRIPTION + add Appendix A sub-entries
    toc_start = text.index("# Contents {#contents}")
    toc_end = text.index("\n---\n\n# Revisions {#revisions}")
    toc_block = text[toc_start:toc_end]

    fixed_lines = []
    for line in toc_block.splitlines():
        m_uc = re.match(r"^\s*-\s+\[(3\.2\.(\d+)(?:\.(\d+))?\s+[^\]]+)\]\((#[^)]+)\)\s*$", line)
        if m_uc:
            label, _major, minor, anchor = m_uc.group(1), m_uc.group(2), m_uc.group(3), m_uc.group(4)
            indent = "      " if minor is not None else "    "
            fixed_lines.append(f"{indent}- [{label}]({anchor})")
        elif line.strip().startswith("- [Appendix A - REQUIREMENT MODELS]") or re.match(
            r"^\s*-\s+\[[123]\.\s+(?:BUSINESS ACTIVITY DIAGRAM|CLASS DIAGRAM|SYSTEM SEQUENCE DIAGRAM)\]", line
        ):
            # Replace Appendix A block cleanly below
            continue
        else:
            fixed_lines.append(line)

    # Append canonical Appendix A TOC entries at end of TOC block
    while fixed_lines and not fixed_lines[-1].strip():
        fixed_lines.pop()
    fixed_lines.extend([
        "- [Appendix A - REQUIREMENT MODELS](#appendix-a--requirement-models)",
        "  - [1. BUSINESS ACTIVITY DIAGRAM](#1-business-activity-diagram)",
        "  - [2. CLASS DIAGRAM](#2-class-diagram)",
        "  - [3. SYSTEM SEQUENCE DIAGRAM](#3-system-sequence-diagram)",
    ])
    text = text[:toc_start] + "\n".join(fixed_lines) + text[toc_end:]

    # 3. Revisions table: preserve 1.0 and 1.1 intact, append 1.2 (idempotent)
    rev_start = text.index("# Revisions {#revisions}")
    rev_end = text.index("\n---\n\n# 1 Introduction {#1-introduction}")
    rev_block = text[rev_start:rev_end]
    v12_row = (
        "| **1.2** | Muhammad Ikmal Bin Russli | Integrated all 36 ratified Business Activity Diagram pages "
        "(AD001-AD027), Domain Class Diagram (DCD), and 36 ratified System Sequence Diagram pages "
        "(SSD001-SSD027) into Appendix A, aligned TOC structure with Pyxis subsections, and evaluated "
        "live DOCX TOC page numbers. | 29 November 2026 |"
    )
    rev_lines = [l for l in rev_block.splitlines() if not l.lstrip().startswith("| **1.2**")]
    while rev_lines and not rev_lines[-1].strip():
        rev_lines.pop()
    rev_lines.append(v12_row)
    text = text[:rev_start] + "\n".join(rev_lines) + text[rev_end:]

    # 4. Extract existing DCD Mermaid block and Note from Appendix A so we preserve them cleanly
    app_start = text.index("# Appendix A - REQUIREMENT MODELS {#appendix-a--requirement-models}")
    old_app = text[app_start:]
    m_mermaid = re.search(r"```mermaid\s*\nclassDiagram.*?```", old_app, re.DOTALL)
    assert m_mermaid, "Could not locate existing Mermaid classDiagram block in SRS.md Appendix A"
    mermaid_block = m_mermaid.group(0)
    m_note = re.search(r"^> Note:.*$", old_app, re.MULTILINE)
    dcd_note = m_note.group(0) if m_note else ""

    ad_rows = []
    for idx, m in enumerate([x for x in manifest if x["kind"] == "AD"], 1):
        fn = Path(m["source_rel"]).name
        page_label = f"Page {m['page_index'] + 1} of {m['page_count']}"
        ad_rows.append(f"| {idx} | {m['id']} | {m['title']} | [{fn}]({m['source_srs_rel']}) | {page_label} |")

    ssd_rows = []
    for idx, m in enumerate([x for x in manifest if x["kind"] == "SSD"], 1):
        fn = Path(m["source_rel"]).name
        page_label = f"Page {m['page_index'] + 1} of {m['page_count']}"
        ssd_rows.append(f"| {idx} | {m['id']} | {m['title']} | [{fn}]({m['source_srs_rel']}) | {page_label} |")

    new_appendix_a = "\n".join([
        "# Appendix A - REQUIREMENT MODELS {#appendix-a--requirement-models}",
        "",
        "Formal requirement models supporting all twenty-seven canonical use cases (UC001 through UC027, comprising 36 executable leaf and child behavioral/sequence models) are documented below and linked to their ratified Draw.io sources:",
        "",
        "Appendix A includes:",
        "1. **Business Activity Diagrams (AD001-AD027, 36 canonical pages):** Complete swimlane workflows (Actor | :System) for all twenty-seven use cases, including decomposed child models (AD012.1-AD012.4, AD020.1-AD020.4, AD025.1-AD025.2, AD026.1-AD026.3).",
        "2. **Class Diagram (Domain Model):** Complete conceptual class specification (`domain_class_diagram.drawio`) depicting the 10 core domain entities, attributes, methods, data types, and structural multiplicities.",
        "3. **System Sequence Diagrams (SSD001-SSD027, 36 canonical pages):** Complete two-lifeline sequence models (Actor | :System) for all twenty-seven use cases featuring exact method signatures, return types, alternative/optional fragments, and decomposed child models (SSD012.1-SSD012.4, SSD020.1-SSD020.4, SSD025.1-SSD025.2, SSD026.1-SSD026.3).",
        "",
        "---",
        "",
        "## 1. BUSINESS ACTIVITY DIAGRAM {#1-business-activity-diagram}",
        "",
        "All thirty-six canonical swimlane Business Activity Diagram pages (`AD001` through `AD027`, child-only multi-page structure for decomposed umbrella use cases) are registered below in exact SRS order:",
        "",
        "| # | Diagram ID | Use Case / Child Title | Source File | Page |",
        "| :---: | :--- | :--- | :--- | :---: |",
        *ad_rows,
        "",
        "---",
        "",
        "## 2. CLASS DIAGRAM {#2-class-diagram}",
        "",
        "The Domain Class Diagram defines the static conceptual structure of the Rental Accommodation and Housemate Matching System for UiTM Jasin, detailing the 10 core domain entities, their attributes, domain operations, and structural associations:",
        "",
        "**Draw.io File:** [`docs/diagrams/domain_class_diagram.drawio`](../diagrams/domain_class_diagram.drawio)  ",
        "**Rendered Graphic:** [`docs/diagrams/domain_class_diagram.png`](../diagrams/domain_class_diagram.png)",
        "",
        mermaid_block,
        "",
        dcd_note,
        "",
        "---",
        "",
        "## 3. SYSTEM SEQUENCE DIAGRAM {#3-system-sequence-diagram}",
        "",
        "All thirty-six canonical two-lifeline System Sequence Diagram pages (`SSD001` through `SSD027`, child-only multi-page structure for decomposed umbrella use cases) are registered below in exact SRS order:",
        "",
        "| # | Diagram ID | Use Case / Child Title | Source File | Page |",
        "| :---: | :--- | :--- | :--- | :---: |",
        *ssd_rows,
        "",
    ])

    text = text[:app_start] + new_appendix_a
    SRS_MD_PATH.write_text(text, encoding="utf-8")
    print(f"[SRS-INT-02] Updated {SRS_MD_PATH} (TOC, Revisions v1.2, Appendix A 36 AD + DCD + 36 SSD).")


# ---------------------------------------------------------------------------
# SRS-INT-03 & SRS-INT-04 Part A: Update DOCX Structure, Appendix A & Styles
# ---------------------------------------------------------------------------

def set_outline_level(p, level: int | None) -> None:
    pPr = p._p.get_or_add_pPr()
    for child in list(pPr):
        if child.tag == qn("w:outlineLvl"):
            pPr.remove(child)
    if level is not None:
        ol = OxmlElement("w:outlineLvl")
        ol.set(qn("w:val"), str(level))
        pPr.append(ol)


def set_keep_with_next(p, enabled: bool = True) -> None:
    p.paragraph_format.keep_with_next = enabled


def set_page_break_before(p, enabled: bool = True) -> None:
    p.paragraph_format.page_break_before = enabled


def ensure_toc_styles(doc: docx.Document) -> None:
    """Ensure TOC 1..4 styles exist with clean Pyxis formatting and right dotted tab stop."""
    configs = [
        ("TOC 1", "TOC1", "toc 1", 10.0, True, 0.0),
        ("TOC 2", "TOC2", "toc 2", 10.0, False, 0.25),
        ("TOC 3", "TOC3", "toc 3", 10.0, False, 0.45),
        ("TOC 4", "TOC4", "toc 4", 9.5, False, 0.65),
    ]
    for style_name, style_id, xml_name, size_pt, is_bold, left_in in configs:
        st = None
        for candidate in (style_name, xml_name):
            if candidate in doc.styles:
                st = doc.styles[candidate]
                break
        if st is None:
            st = doc.styles.add_style(style_name, WD_STYLE_TYPE.PARAGRAPH)
            st._element.set(qn("w:styleId"), style_id)
            name_el = st._element.find(qn("w:name"))
            if name_el is not None:
                name_el.set(qn("w:val"), xml_name)
            st.base_style = doc.styles["Normal"]
        st.font.name = "Times New Roman"
        st.font.size = Pt(size_pt)
        st.font.bold = is_bold
        st.font.color.rgb = RGBColor(0, 0, 0)
        pf = st.paragraph_format
        pf.left_indent = Inches(left_in)
        pf.space_before = Pt(1)
        pf.space_after = Pt(1)
        pf.line_spacing = 1.0
        pf.tab_stops.clear_all()
        # 9640 dxa = 6.694 in (right margin of printable area: 8.28 - 2*0.79 = 6.70 in)
        pf.tab_stops.add_tab_stop(Pt(482.0), WD_TAB_ALIGNMENT.RIGHT, WD_TAB_LEADER.DOTS)

    # Also ensure Hyperlink character style isn't blue underlined inside TOC if present
    if "Hyperlink" in doc.styles:
        hl = doc.styles["Hyperlink"]
        hl.font.color.rgb = RGBColor(0, 0, 0)
        hl.font.underline = False


def enable_update_fields(doc: docx.Document) -> None:
    settings = doc.settings._element
    for child in list(settings):
        if child.tag == qn("w:updateFields"):
            settings.remove(child)
    uf = OxmlElement("w:updateFields")
    uf.set(qn("w:val"), "true")
    settings.append(uf)


def format_cover_paragraph(p, text: str, font_size: float = 12.0, bold: bool = True,
                           space_before: float = 0.0, space_after: float = 4.0) -> None:
    p.text = ""
    p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.line_spacing = 1.15
    if text:
        r = p.add_run(text)
        r.font.name = "Arial"
        r.font.size = Pt(font_size)
        r.bold = bold
        r.font.color.rgb = RGBColor(0, 0, 0)


def fit_dimensions_in_inches(px_w: int, px_h: int, max_w_in: float, max_h_in: float) -> Tuple[float, float]:
    ratio = px_w / px_h
    w = max_w_in
    h = w / ratio
    if h > max_h_in:
        h = max_h_in
        w = h * ratio
    return round(w, 3), round(h, 3)


def update_srs_docx(manifest: List[Dict]) -> None:
    doc = docx.Document(str(SRS_DOCX_PATH))
    assert len(doc.tables) == 86, f"Expected 86 tables in baseline DOCX, got {len(doc.tables)}"

    ensure_toc_styles(doc)
    enable_update_fields(doc)

    # 1. Update Cover Page (Version: 1.2, Date: 29 November 2026) cleanly within Page 1
    doc.paragraphs[0].paragraph_format.space_before = Pt(12)
    doc.paragraphs[0].paragraph_format.space_after = Pt(18)
    doc.paragraphs[1].paragraph_format.space_before = Pt(8)
    doc.paragraphs[1].paragraph_format.space_after = Pt(6)
    doc.paragraphs[3].paragraph_format.space_after = Pt(24)
    doc.paragraphs[5].paragraph_format.space_after = Pt(12)
    doc.paragraphs[7].paragraph_format.space_after = Pt(12)
    doc.paragraphs[9].paragraph_format.space_after = Pt(18)

    format_cover_paragraph(doc.paragraphs[10], "Version:", font_size=12, bold=True, space_after=3)
    format_cover_paragraph(doc.paragraphs[11], "1.2", font_size=12, bold=True, space_after=10)
    format_cover_paragraph(doc.paragraphs[12], "Date:", font_size=12, bold=True, space_after=3)

    # Check if Date value paragraph already exists right before Revisions
    p_rev_idx = next(i for i, p in enumerate(doc.paragraphs) if p.text.strip() == "Revisions")
    if p_rev_idx == 13:
        p_date_val = doc.add_paragraph()
        format_cover_paragraph(p_date_val, "29 November 2026", font_size=12, bold=True, space_after=0)
        doc.paragraphs[12]._p.addnext(p_date_val._p)
    else:
        format_cover_paragraph(doc.paragraphs[13], "29 November 2026", font_size=12, bold=True, space_after=0)

    # 2. Update Table 0 (Revisions): keep 1.0 and 1.1 intact, append/update 1.2
    t0 = doc.tables[0]
    row_12 = None
    for r in t0.rows[1:]:
        if r.cells[0].text.strip() == "1.2":
            row_12 = r
            break
    if row_12 is None:
        row_12 = t0.add_row()
    v12_cells = [
        ("1.2", True),
        ("Muhammad Ikmal Bin Russli", False),
        (
            "Integrated all 36 ratified Business Activity Diagram pages (AD001-AD027), "
            "Domain Class Diagram (DCD), and 36 ratified System Sequence Diagram pages "
            "(SSD001-SSD027) into Appendix A, aligned TOC structure with Pyxis subsections, "
            "and evaluated live DOCX TOC page numbers.",
            False,
        ),
        ("29 November 2026", False),
    ]
    for idx, (val, is_bold) in enumerate(v12_cells):
        c = row_12.cells[idx]
        c.text = ""
        p = c.paragraphs[0]
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(2)
        run = p.add_run(val)
        run.font.name = "Times New Roman"
        run.font.size = Pt(10)
        run.bold = is_bold
    trPr = row_12._tr.get_or_add_trPr()
    if trPr.find(qn("w:cantSplit")) is None:
        trPr.append(OxmlElement("w:cantSplit"))

    # 3. Clean up TOC field placeholder & ensure clean page breaks / outline levels
    # Locate body '1   Introduction' (the LAST occurrence, not the TOC entry)
    intro_candidates = [
        i for i, p in enumerate(doc.paragraphs)
        if p.text.strip() == "1   Introduction"
    ]
    body_intro_p = doc.paragraphs[intro_candidates[-1]]
    rev_heading_p = doc.paragraphs[next(i for i, p in enumerate(doc.paragraphs) if p.text.strip() == "Revisions")]
    contents_p = doc.paragraphs[next(i for i, p in enumerate(doc.paragraphs) if p.text.strip() == "Contents")]

    # Strip outlineLvl from front matter first
    for p in doc.paragraphs:
        if p._p is body_intro_p._p:
            break
        set_outline_level(p, None)

    set_page_break_before(rev_heading_p, True)
    set_keep_with_next(rev_heading_p, True)
    set_outline_level(rev_heading_p, 0)

    set_page_break_before(contents_p, True)
    set_keep_with_next(contents_p, True)
    set_outline_level(contents_p, None)

    # Remove empty paragraphs containing manual page break before Contents (prevent double break)
    prev_el = contents_p._p.getprevious()
    while prev_el is not None and prev_el.tag.endswith("p"):
        txt = docx.text.paragraph.Paragraph(prev_el, doc).text.strip()
        if not txt and 'w:br w:type="page"' in prev_el.xml:
            to_del = prev_el
            prev_el = prev_el.getprevious()
            to_del.getparent().remove(to_del)
        else:
            break

    # Fix TOC field instruction to \o "1-4" \h \z \u (already present) and placeholder text
    # Note: Word COM TablesOfContents(1).Update() will completely regenerate everything between separate and end!
    # We still clean the placeholder TOC entries inside Appendix A preview just in case.

    # 4. Set outline levels cleanly across body Sections 1-5 and remove double page breaks
    in_body = False
    for p in doc.paragraphs:
        if p._p is body_intro_p._p:
            in_body = True
        if not in_body:
            continue
        txt = p.text.strip()
        if txt == "Appendix A - REQUIREMENT MODELS":
            break
        if re.match(r"^[1-5]\s+[A-Z]", txt):
            set_outline_level(p, 0)
            if txt in ("1   Introduction", "3   System Features", "5   Other Requirements"):
                set_page_break_before(p, True)
        elif re.match(r"^3\.1\.3\s+Tabular Use Case Summary", txt):
            set_outline_level(p, 1)
            set_page_break_before(p, True)
        elif re.match(r"^\d+\.\d+\s+[A-Z]", txt) and not re.match(r"^3\.2\.\d+", txt):
            set_outline_level(p, 1)
            if txt == "3.2   USE CASE DESCRIPTION":
                set_page_break_before(p, True)
        elif re.match(r"^3\.2\.\d+\s+UC\d{3}(?::|\s)", txt):
            set_outline_level(p, 2)
        elif re.match(r"^3\.2\.\d+\.\d+\s+UC\d{3}\.\d", txt):
            set_outline_level(p, 3)
        else:
            set_outline_level(p, None)

    # 5. Locate Appendix A heading and final preserved Table 85 (Group Log)
    body_children = list(doc.element.body)
    app_idx = [
        i for i, el in enumerate(body_children)
        if el.tag.endswith("p") and docx.text.paragraph.Paragraph(el, doc).text.strip() == "Appendix A - REQUIREMENT MODELS"
    ][-1]
    app_el = body_children[app_idx]
    app_p = docx.text.paragraph.Paragraph(app_el, doc)
    set_page_break_before(app_p, True)
    set_keep_with_next(app_p, True)
    set_outline_level(app_p, 0)

    # Remove redundant empty manual page-break paragraphs right before a paragraph that has pageBreakBefore
    for i, el in enumerate(body_children[:-1]):
        if el.tag.endswith("p"):
            txt = docx.text.paragraph.Paragraph(el, doc).text.strip()
            if not txt and 'w:br w:type="page"' in el.xml:
                nxt = body_children[i + 1]
                if nxt.tag.endswith("p") and "pageBreakBefore" in nxt.xml:
                    el.getparent().remove(el)

    body_children = list(doc.element.body)
    app_idx = body_children.index(app_el)

    # Preserve final Group Log table (Table 85) right before sectPr
    tbl_indices = [i for i, el in enumerate(body_children) if el.tag.endswith("tbl")]
    last_tbl_el = body_children[tbl_indices[-1]]
    assert tbl_indices[-1] > app_idx, "Expected final table (Table 85) after Appendix A heading"

    # Remove everything between app_el and last_tbl_el
    curr = app_el.getnext()
    while curr is not None and curr is not last_tbl_el:
        nxt = curr.getnext()
        curr.getparent().remove(curr)
        curr = nxt

    # Ensure there is a clean page break paragraph before the preserved Group Log table
    # (and verify Table 85 sits cleanly on its own final page)
    anchor = app_el

    def insert_para_after(anchor_el, text="", font_size=12.0, bold=False, align=WD_ALIGN_PARAGRAPH.LEFT,
                          space_before=0.0, space_after=4.0, keep_with_next=False,
                          page_break_before=False, outline_level: int | None = None):
        p = doc.add_paragraph()
        p.alignment = align
        p.paragraph_format.space_before = Pt(space_before)
        p.paragraph_format.space_after = Pt(space_after)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.keep_with_next = keep_with_next
        p.paragraph_format.page_break_before = page_break_before
        set_outline_level(p, outline_level)
        if text:
            r = p.add_run(text)
            r.font.name = "Times New Roman"
            r.font.size = Pt(font_size)
            r.bold = bold
            r.font.color.rgb = RGBColor(0, 0, 0)
        anchor_el.addnext(p._p)
        return p._p, p

    # Intro paragraph for Appendix A
    anchor, _ = insert_para_after(
        anchor,
        "This appendix presents the complete formal behavioral, domain class, and system sequence models "
        "supporting all twenty-seven canonical use cases (UC001 through UC027, comprising 36 executable "
        "leaf and child models):",
        font_size=12.0,
        bold=False,
        align=WD_ALIGN_PARAGRAPH.JUSTIFY,
        space_before=0.0,
        space_after=6.0,
        keep_with_next=True,
    )

    def add_diagram_entry(anchor_el, entry: Dict, max_w_in: float, max_h_in: float,
                          caption_text: str | None, page_break_before: bool):
        if caption_text is not None:
            anchor_el, _ = insert_para_after(
                anchor_el,
                caption_text,
                font_size=12.0,
                bold=True,
                align=WD_ALIGN_PARAGRAPH.LEFT,
                space_before=2.0 if not page_break_before else 0.0,
                space_after=4.0,
                keep_with_next=True,
                page_break_before=page_break_before,
                outline_level=None,
            )
        w_in, h_in = fit_dimensions_in_inches(entry["png_w"], entry["png_h"], max_w_in, max_h_in)
        p_img = doc.add_paragraph()
        p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_img.paragraph_format.space_before = Pt(0)
        p_img.paragraph_format.space_after = Pt(0)
        p_img.paragraph_format.line_spacing = 1.0
        p_img.paragraph_format.keep_with_next = False
        set_outline_level(p_img, None)
        run_img = p_img.add_run()
        run_img.add_picture(entry["png_path"], width=Inches(w_in), height=Inches(h_in))
        anchor_el.addnext(p_img._p)
        return p_img._p

    # Section 1: BUSINESS ACTIVITY DIAGRAM (36 AD pages)
    anchor, _ = insert_para_after(
        anchor,
        "1.   BUSINESS ACTIVITY DIAGRAM",
        font_size=13.0,
        bold=True,
        align=WD_ALIGN_PARAGRAPH.LEFT,
        space_before=4.0,
        space_after=4.0,
        keep_with_next=True,
        page_break_before=False,
        outline_level=1,
    )
    ad_items = [m for m in manifest if m["kind"] == "AD"]
    for idx, item in enumerate(ad_items):
        # First AD shares page with Appendix A title + intro + 1. BUSINESS ACTIVITY DIAGRAM
        max_h = 7.55 if idx == 0 else 8.95
        anchor = add_diagram_entry(
            anchor, item, max_w_in=6.50, max_h_in=max_h,
            caption_text=item["caption"], page_break_before=(idx > 0),
        )

    # Section 2: CLASS DIAGRAM (1 DCD page)
    anchor, _ = insert_para_after(
        anchor,
        "2.   CLASS DIAGRAM",
        font_size=13.0,
        bold=True,
        align=WD_ALIGN_PARAGRAPH.LEFT,
        space_before=0.0,
        space_after=6.0,
        keep_with_next=True,
        page_break_before=True,
        outline_level=1,
    )
    dcd_item = next(m for m in manifest if m["kind"] == "DCD")
    anchor = add_diagram_entry(
        anchor, dcd_item, max_w_in=6.50, max_h_in=8.60,
        caption_text=None, page_break_before=False,
    )

    # Section 3: SYSTEM SEQUENCE DIAGRAM (36 SSD pages)
    anchor, _ = insert_para_after(
        anchor,
        "3.   SYSTEM SEQUENCE DIAGRAM",
        font_size=13.0,
        bold=True,
        align=WD_ALIGN_PARAGRAPH.LEFT,
        space_before=0.0,
        space_after=4.0,
        keep_with_next=True,
        page_break_before=True,
        outline_level=1,
    )
    ssd_items = [m for m in manifest if m["kind"] == "SSD"]
    for idx, item in enumerate(ssd_items):
        max_h = 8.40 if idx == 0 else 8.95
        anchor = add_diagram_entry(
            anchor, item, max_w_in=6.50, max_h_in=max_h,
            caption_text=item["caption"], page_break_before=(idx > 0),
        )

    # Put clean page break before preserved Table 85 (Group Log)
    p_brk = doc.add_paragraph()
    p_brk.paragraph_format.space_before = Pt(0)
    p_brk.paragraph_format.space_after = Pt(0)
    p_brk.paragraph_format.line_spacing = 1.0
    r_brk = p_brk.add_run()
    r_brk.add_break(docx.enum.text.WD_BREAK.PAGE)
    anchor.addnext(p_brk._p)

    doc.save(str(SRS_DOCX_PATH))
    reloaded = docx.Document(str(SRS_DOCX_PATH))
    assert len(reloaded.tables) == 86, f"Table count changed after DOCX edit: {len(reloaded.tables)}"
    print(f"[SRS-INT-03] Saved {SRS_DOCX_PATH} with 86 tables preserved and 73 Appendix A diagrams embedded.")


# ---------------------------------------------------------------------------
# SRS-INT-04 Part B: Headless Word COM TOC Evaluation, Save, PDF Export & Audit
# ---------------------------------------------------------------------------

def evaluate_toc_and_export_pdf() -> None:
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    PDF_PAGES_DIR.mkdir(parents=True, exist_ok=True)

    word = win32com.client.DispatchEx("Word.Application")
    word.Visible = False
    word.DisplayAlerts = 0
    doc_com = None
    try:
        doc_com = word.Documents.Open(str(SRS_DOCX_PATH.resolve()), ReadOnly=False)
        assert doc_com.TablesOfContents.Count >= 1, "No TOC object found in DOCX"
        doc_com.TablesOfContents(1).Update()
        doc_com.Fields.Update()
        for sec in doc_com.Sections:
            sec.Headers(1).Range.Fields.Update()
            sec.Footers(1).Range.Fields.Update()
        doc_com.Repaginate()
        doc_com.Save()
        doc_com.ExportAsFixedFormat(str(PDF_OUT_PATH.resolve()), 17)
        print(f"[SRS-INT-04] Word COM updated TOC/fields, saved DOCX, and exported PDF -> {PDF_OUT_PATH}")
    finally:
        if doc_com is not None:
            try:
                doc_com.Close(False)
            except Exception:
                pass
        word.Quit()


def audit_docx_and_pdf(manifest: List[Dict]) -> Dict:
    doc = docx.Document(str(SRS_DOCX_PATH))
    assert len(doc.tables) == 86, f"Post-Word-save table count != 86: {len(doc.tables)}"

    # Extract evaluated TOC entries from saved DOCX (between fldChar separate and end)
    # Note: Word places TOC entries inside <w:hyperlink>, so we read .//w:t and .//w:tab directly!
    def para_full_text(p_el) -> str:
        parts = []
        for node in p_el.iter():
            if node.tag == qn("w:t") and node.text:
                parts.append(node.text)
            elif node.tag == qn("w:tab"):
                parts.append("\t")
        return "".join(parts)

    toc_entries: List[Tuple[str, int]] = []
    in_toc = False
    for p in doc.paragraphs:
        xml = p._p.xml
        if not in_toc and "TOC \\o" in xml:
            in_toc = True
        if in_toc:
            txt = para_full_text(p._p).strip()
            if txt:
                if "\t" in txt:
                    title_part, pg_part = txt.rsplit("\t", 1)
                    assert pg_part.strip().isdigit(), f"Non-numeric TOC page number in {txt!r}"
                    toc_entries.append((title_part.strip(), int(pg_part.strip())))
                else:
                    m = re.match(r"^(.*?)\s+(\d+)$", txt)
                    if m:
                        toc_entries.append((m.group(1).strip(), int(m.group(2))))
                    else:
                        raise AssertionError(f"TOC entry missing evaluated page number: {txt!r}")
            if 'fldCharType="end"' in xml and "PAGEREF" not in xml and "TOC \\o" not in xml:
                break

    assert len(toc_entries) >= 70, f"Unexpectedly few TOC entries: {len(toc_entries)}"

    # Verify required Pyxis Appendix A TOC entries in exact order
    app_entries = [t for t, _ in toc_entries if "Appendix A" in t or re.match(r"^[123]\.\s+(?:BUSINESS|CLASS|SYSTEM)", t)]
    expected_app = [
        "Appendix A - REQUIREMENT MODELS",
        "1.   BUSINESS ACTIVITY DIAGRAM",
        "2.   CLASS DIAGRAM",
        "3.   SYSTEM SEQUENCE DIAGRAM",
    ]
    assert app_entries == expected_app, f"Appendix A TOC mismatch: {app_entries} != {expected_app}"

    pdf = pymupdf.open(str(PDF_OUT_PATH))
    total_pages = len(pdf)

    # Check blank pages & extract text per page
    page_texts: List[str] = []
    page_norm_texts: List[str] = []
    blank_pages: List[int] = []
    for idx, page in enumerate(pdf):
        raw = page.get_text()
        page_texts.append(raw)
        page_norm_texts.append(re.sub(r"\s+", " ", raw).strip())
        lines = [l.strip() for l in raw.splitlines() if l.strip()]
        body_lines = [
            l for l in lines
            if not l.startswith("Software Requirements Specification for UiTM")
            and not re.match(r"^Page \d+$", l)
        ]
        if not body_lines and not page.get_images():
            blank_pages.append(idx + 1)

    assert not blank_pages, f"Blank pages detected in exported PDF: {blank_pages}"

    # Verify 100% TOC-to-PDF page number match
    toc_mismatches = []
    for title, toc_pg in toc_entries:
        assert 1 <= toc_pg <= total_pages, f"TOC page {toc_pg} out of range 1..{total_pages} for {title!r}"
        norm_title = re.sub(r"\s+", " ", title).strip()
        if norm_title not in page_norm_texts[toc_pg - 1]:
            toc_mismatches.append((title, toc_pg))
    assert not toc_mismatches, f"TOC-to-PDF page mismatches: {toc_mismatches}"

    # Verify all 73 Appendix A diagrams: presence, image on same page as caption, no clipping
    app_pdf_page = next(pg for t, pg in toc_entries if t == "Appendix A - REQUIREMENT MODELS")
    dcd_pdf_page = next(pg for t, pg in toc_entries if t == "2.   CLASS DIAGRAM")
    ssd_pdf_page = next(pg for t, pg in toc_entries if t == "3.   SYSTEM SEQUENCE DIAGRAM")

    # Check image clipping across every page in PDF (printable x: 56..540 pt, y: 65..775 pt approx on 596x842 A4)
    clipped_imgs = []
    app_image_pages = []
    for pno in range(app_pdf_page - 1, total_pages):
        pg = pdf[pno]
        imgs = pg.get_images(full=True)
        if imgs:
            for im_info in imgs:
                xref = im_info[0]
                for rect in pg.get_image_rects(xref):
                    app_image_pages.append(pno + 1)
                    # Page size A4 ~ 596 x 842 pt; margins ~ 56.8pt L/R, 72pt T/B
                    if rect.x0 < 40 or rect.x1 > pg.rect.width - 40 or rect.y0 < 50 or rect.y1 > pg.rect.height - 50:
                        clipped_imgs.append((pno + 1, tuple(round(v, 1) for v in rect)))

    assert not clipped_imgs, f"Images outside printable margins: {clipped_imgs}"
    assert len(app_image_pages) == 73, f"Expected 73 Appendix A images in PDF, found {len(app_image_pages)}"

    # Verify zero orphaned captions for AD001..AD027 and SSD001..SSD027
    orphans = []
    caption_pages = {}
    for m in manifest:
        if m["kind"] in ("AD", "SSD"):
            cap = re.sub(r"\s+", " ", m["caption"]).strip()
            found_pgs = [i + 1 for i in range(app_pdf_page - 1, total_pages) if cap in page_norm_texts[i]]
            assert len(found_pgs) == 1, f"Caption {cap!r} found on pages {found_pgs}"
            pg_num = found_pgs[0]
            caption_pages[m["id"]] = pg_num
            if not pdf[pg_num - 1].get_images():
                orphans.append((m["id"], pg_num))
        else:
            caption_pages["DCD"] = dcd_pdf_page
            if not pdf[dcd_pdf_page - 1].get_images():
                orphans.append(("DCD", dcd_pdf_page))

    assert not orphans, f"Orphaned captions (caption without image on same page): {orphans}"

    # Verify section headers sit on same page as their first diagram
    ad_sec_pg = next(pg for t, pg in toc_entries if t == "1.   BUSINESS ACTIVITY DIAGRAM")
    assert ad_sec_pg == caption_pages["AD001"], f"1. BUSINESS ACTIVITY DIAGRAM p.{ad_sec_pg} != AD001 p.{caption_pages['AD001']}"
    assert ssd_pdf_page == caption_pages["SSD001"], f"3. SYSTEM SEQUENCE DIAGRAM p.{ssd_pdf_page} != SSD001 p.{caption_pages['SSD001']}"

    # Render representative inspection PNGs at 150 DPI
    inspect_targets = {
        "cover": 1,
        "revisions": next(pg for t, pg in toc_entries if t == "Revisions"),
        "toc_first": 3,
        "toc_last": next(pg for t, pg in toc_entries if t == "1   Introduction") - 1,
        "sec31_ucd": next(pg for t, pg in toc_entries if t == "3.1   USE CASE DIAGRAM"),
        "sec32_uc001": next(pg for t, pg in toc_entries if t.startswith("3.2.1 UC001")),
        "app_a_ad001": app_pdf_page,
        "ad012_1": caption_pages["AD012.1"],
        "ad012_4": caption_pages["AD012.4"],
        "ad027": caption_pages["AD027"],
        "dcd": dcd_pdf_page,
        "ssd001": ssd_pdf_page,
        "ssd025_1": caption_pages["SSD025.1"],
        "ssd025_2": caption_pages["SSD025.2"],
        "ssd026_1": caption_pages["SSD026.1"],
        "ssd026_3": caption_pages["SSD026.3"],
        "ssd027": caption_pages["SSD027"],
        "last_page": total_pages,
    }
    rendered_inspect = {}
    for label, pno in inspect_targets.items():
        if 1 <= pno <= total_pages:
            pix = pdf[pno - 1].get_pixmap(dpi=150)
            out_p = PDF_PAGES_DIR / f"page_{pno:03d}_{label}.png"
            pix.save(str(out_p))
            rendered_inspect[label] = {"page": pno, "path": str(out_p)}

    audit = {
        "total_pdf_pages": total_pages,
        "toc_entries_count": len(toc_entries),
        "toc_entries": toc_entries,
        "appendix_a_image_count": len(app_image_pages),
        "blank_pages": blank_pages,
        "orphans": orphans,
        "clipped_imgs": clipped_imgs,
        "caption_pages": caption_pages,
        "rendered_inspect": rendered_inspect,
    }
    (SCRATCH_DIR / "audit_summary.json").write_text(json.dumps(audit, indent=2), encoding="utf-8")
    print(
        f"[SRS-INT-04 AUDIT PASS] pages={total_pages}, toc_entries={len(toc_entries)} (100% match), "
        f"appendix_a_images={len(app_image_pages)}, orphans=0, blank_pages=0, clipped=0"
    )
    return audit


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--skip-render", action="store_true", help="Reuse existing 73 PNGs if manifest matches")
    args = parser.parse_args()

    items = collect_canonical_diagrams()
    manifest = render_all_diagrams(items, dpr=2, skip_existing=args.skip_render)
    update_srs_markdown(manifest)
    update_srs_docx(manifest)
    evaluate_toc_and_export_pdf()
    audit_docx_and_pdf(manifest)


if __name__ == "__main__":
    main()
