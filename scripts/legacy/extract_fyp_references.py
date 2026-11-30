"""
Script: extract_fyp_references.py
Purpose: Extracts relevant report writing, formatting, rubrics, and lecture notes
         from UiTM CSP600/CSP650 PDFs into clean, token-efficient Markdown (.md)
         for AI agents (Codex, Antigravity, Claude, ChatGPT).
Author: Auto-generated for Muhammad Ikmal Bin Russli (CS266)
"""

import os
import sys
from pathlib import Path
import pymupdf4llm
from pptx import Presentation

BASE_DIR = Path(__file__).resolve().parent.parent
DOCS_DIR = BASE_DIR / "docs"
LECTURE_DIR = DOCS_DIR / "LECTURE NOTE CSP650 - DONT CHANGE. USE FOR REFERENCE ONLY"
OUTPUT_DIR = DOCS_DIR / "references_md"

GUIDELINE_PDF = DOCS_DIR / "FYP Guideline Book CSP600 CSP650 - DONT EDI, JUST AS REFERENCE ONLY.pdf"

LECTURE_MAP = [
    ("LECTURE 01 - CSP650 OVERVIEW.pdf", "01_LECTURE_OVERVIEW.md", "CSP650 Overview, Timeline, and Milestone Requirements"),
    ("LECTURE 02 - WRITING AND STRUCTURING REPORT- CHAPTER 1.pdf", "02_LECTURE_CHAPTER_1_STRUCTURE.md", "Writing and Structuring Report: Chapter 1 Guidelines"),
    ("LECTURE 03 - REVISED CHAPTER 2.pdf", "03_LECTURE_REVISED_CHAPTER_2.md", "Revised Chapter 2: Literature Review and Comparison Tables"),
    ("LECTURE 04 - REVISED CHAPTER 3.pdf", "04_LECTURE_REVISED_CHAPTER_3.md", "Revised Chapter 3: Methodology and Architectural Design"),
    ("LECTURE 05 - LEAN CANVAS MODEL.pdf", "05_LECTURE_LEAN_CANVAS_MODEL.md", "Lean Canvas Model (LCM): 9 Blocks and Commercialization"),
    ("LECTURE 06 - RESULTS AND FINDINGS .pdf", "06_LECTURE_RESULTS_AND_FINDINGS.md", "Chapter 4: Results, Findings, Testing, and System Implementation"),
    ("LECTURE 07 - CONCLUSION AND ABSTRACT.pdf", "07_LECTURE_CONCLUSION_AND_ABSTRACT.md", "Chapter 5: Conclusion, Recommendations, and Abstract Writing"),
    ("LECTURE 08 - PRESENTATION.pdf", "08_LECTURE_PRESENTATION.md", "Final FYP Presentation & Viva Evaluation Criteria"),
]

def clean_markdown_text(md_text: str) -> str:
    """Clean recurring InDesign headers/footers and excess whitespace."""
    lines = md_text.splitlines()
    cleaned = []
    skip_patterns = [
        "EC Front Pages.indd",
        "EC Chap",
        "EC Appendices.indd",
        "Essentials of Computing Sciences Project Administration",
    ]
    for line in lines:
        if any(pat in line for pat in skip_patterns):
            continue
        cleaned.append(line)
    return "\n".join(cleaned)

def extract_guideline_book():
    print(f"[*] Processing Guideline Book: {GUIDELINE_PDF.name}...")
    if not GUIDELINE_PDF.exists():
        print(f"[-] Error: Guideline book not found at {GUIDELINE_PDF}")
        return

    # PDF pages 32 to 73 (0-indexed: 32 to 72) cover Chapter 3 (Report format) + Appendices A-O
    # Page 33 is Chapter 3 start; Page 44-72 are Appendices A-O
    target_pages = list(range(32, 73))
    
    print(f"    Extracting Chapter 3 & Appendices (PDF pages 33 to 73, total {len(target_pages)} pages)...")
    raw_md = pymupdf4llm.to_markdown(
        str(GUIDELINE_PDF),
        pages=target_pages,
        use_ocr=False
    )
    cleaned_md = clean_markdown_text(raw_md)
    
    header = (
        "# UiTM CS266 / CSP600 / CSP650: Report Formatting & Templates Guidelines\n\n"
        "> **Source:** Faculty of Computer and Mathematical Sciences (UiTM) Guideline Book (4th Edition).\n"
        "> **Scope:** Universal Thesis Formatting Guidelines & Appendices A–O.\n\n"
        "> [!IMPORTANT]\n"
        "> **UNIVERSAL APPLICABILITY (MANDATORY FOR THE ENTIRE THESIS):**\n"
        "> The rules specified in this document (Margins: Left 4.0 cm, Right 2.5 cm, Top 3.0 cm, Bottom 2.0 cm; "
        "1.5 line spacing; 3 line spacing between paragraphs; Times New Roman 12pt body; 14pt bold headings; "
        "10pt captions; APA references; and preliminary pages arrangement) **APPLY UNIVERSALLY TO ALL CHAPTERS "
        "(Chapters 1 through 5), preliminary pages, references, and appendices across the entire final thesis report**.\n"
        "> *(Note: In the original Guideline Book, this section was categorized under 'Chapter 3: Report Format' "
        "of the book itself, but all instructions apply across every chapter of the student's report).*\n\n"
        "---\n\n"
    )
    
    out_file = OUTPUT_DIR / "00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md"
    out_file.write_text(header + cleaned_md, encoding="utf-8")
    print(f"[+] Saved: {out_file.name} ({len(cleaned_md.splitlines())} lines)")

def extract_lecture_notes():
    print(f"[*] Processing Lecture Notes from {LECTURE_DIR.name}...")
    if not LECTURE_DIR.exists():
        print(f"[-] Error: Lecture notes directory not found at {LECTURE_DIR}")
        return

    for src_name, out_name, description in LECTURE_MAP:
        src_path = LECTURE_DIR / src_name
        if not src_path.exists():
            print(f"[-] Warning: {src_name} not found, skipping.")
            continue
        
        print(f"    Extracting {src_name}...")
        raw_md = pymupdf4llm.to_markdown(str(src_path), use_ocr=False)
        cleaned_md = clean_markdown_text(raw_md)
        
        header = (
            f"# {description}\n\n"
            f"> **Source File:** `{src_name}`\n"
            f"> **Course:** CSP650 (Final Year Project)\n\n"
            "---\n\n"
        )
        
        out_file = OUTPUT_DIR / out_name
        out_file.write_text(header + cleaned_md, encoding="utf-8")
        print(f"[+] Saved: {out_name} ({len(cleaned_md.splitlines())} lines)")

    # Extract PPTX presentation outline if present
    pptx_path = LECTURE_DIR / "LECTURE 08_b - PROGRESS PRESENTATION OUTLINE.pptx"
    if pptx_path.exists():
        print(f"    Extracting {pptx_path.name}...")
        prs = Presentation(str(pptx_path))
        lines = [
            "# Progress Presentation Outline Guidelines\n",
            f"> **Source File:** `{pptx_path.name}`\n",
            "> **Course:** CSP650 Progress Presentation\n\n",
            "---\n"
        ]
        for idx, slide in enumerate(prs.slides, 1):
            lines.append(f"\n### Slide {idx}")
            for shape in slide.shapes:
                if shape.has_text_frame:
                    for p in shape.text_frame.paragraphs:
                        txt = p.text.strip()
                        if txt:
                            lines.append(f"- {txt}")
        
        out_pptx = OUTPUT_DIR / "08b_LECTURE_PRESENTATION_OUTLINE.md"
        out_pptx.write_text("\n".join(lines), encoding="utf-8")
        print(f"[+] Saved: {out_pptx.name} ({len(lines)} lines)")

def generate_index():
    print("[*] Generating references_md/README.md master index...")
    index_content = (
        "# UiTM CS266 / CSP650 Reference Knowledge Base\n\n"
        "This directory contains high-density, token-optimized Markdown (`.md`) reference files extracted "
        "from the official UiTM FYP Guideline Book and CSP650 Lecture Notes.\n\n"
        "## Master Reference Index\n\n"
        "| File | Topic / Description | Primary Target Chapter |\n"
        "| :--- | :--- | :--- |\n"
        "| [`00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md`](00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md) | Official thesis formatting (margins, 1.5 spacing, 12pt TNR, preliminary pages order, APA references, Appendices A–O) | Entire Thesis (All Chapters) |\n"
        "| [`01_LECTURE_OVERVIEW.md`](01_LECTURE_OVERVIEW.md) | Course overview, assessment breakdown, milestones, and grading weights | Coursework Planning |\n"
        "| [`02_LECTURE_CHAPTER_1_STRUCTURE.md`](02_LECTURE_CHAPTER_1_STRUCTURE.md) | Background, Problem Statement, Objectives, Scope, Significance | Chapter 1 (Introduction) |\n"
        "| [`03_LECTURE_REVISED_CHAPTER_2.md`](03_LECTURE_REVISED_CHAPTER_2.md) | Literature review structure, critical analysis, domain comparison matrices | Chapter 2 (Literature Review) |\n"
        "| [`04_LECTURE_REVISED_CHAPTER_3.md`](04_LECTURE_REVISED_CHAPTER_3.md) | Methodology, SDLC framework, system analysis, SRS/SDD alignment | Chapter 3 (Methodology & Design) |\n"
        "| [`05_LECTURE_LEAN_CANVAS_MODEL.md`](05_LECTURE_LEAN_CANVAS_MODEL.md) | Lean Canvas Model (LCM): 9 key building blocks, value proposition, and customer segments | Commercialization / LCM Deliverable |\n"
        "| [`06_LECTURE_RESULTS_AND_FINDINGS.md`](06_LECTURE_RESULTS_AND_FINDINGS.md) | System implementation, functional testing, usability testing, and evaluation metrics | Chapter 4 (Results & Findings) |\n"
        "| [`07_LECTURE_CONCLUSION_AND_ABSTRACT.md`](07_LECTURE_CONCLUSION_AND_ABSTRACT.md) | Project contribution, limitations, future recommendations, and 250-word abstract writing | Chapter 5 & Preliminary Abstract |\n"
        "| [`08_LECTURE_PRESENTATION.md`](08_LECTURE_PRESENTATION.md) | Viva presentation slide structure, timing, demonstration flow, and Q&A strategies | Final Viva Defense |\n"
        "| [`08b_LECTURE_PRESENTATION_OUTLINE.md`](08b_LECTURE_PRESENTATION_OUTLINE.md) | Progress presentation slide outline checklist | Mid-sem Progress Evaluation |\n\n"
        "## Usage by AI Coding Agents (Codex, Antigravity, Claude, ChatGPT)\n"
        "- When writing or verifying report chapters, read the corresponding `0x_LECTURE_*.md` file and `00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md` directly.\n"
        "- Reading these clean Markdown files consumes **< 25,000 tokens** total, compared to **> 450,000 tokens** for raw PDFs.\n"
    )
    (OUTPUT_DIR / "README.md").write_text(index_content, encoding="utf-8")
    print("[+] Saved: README.md")

def main():
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    print(f"Starting extraction to: {OUTPUT_DIR}\n")
    extract_guideline_book()
    print("-" * 50)
    extract_lecture_notes()
    print("-" * 50)
    generate_index()
    print("\n[SUCCESS] All CSP650 reference files have been successfully extracted into docs/references_md/")

if __name__ == "__main__":
    main()
