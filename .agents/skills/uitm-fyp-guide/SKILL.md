---
name: uitm-fyp-guide
description: Expert guidance on UiTM CS266 / CSP650 FYP thesis writing, chapter structuring, universal formatting rules, and alignment with the Pyxis SRS/SDD standards.
---

# UiTM CS266 / CSP650 FYP System & Thesis Skill

This skill guides AI agents (Antigravity, Codex, Claude, ChatGPT) when writing, auditing, or refactoring the thesis report, system documentation, and architecture for the **Rental Accommodation and Housemate Matching System for UiTM Jasin**.

## Core Knowledge Sources
All detailed guidelines are available in token-optimized Markdown inside `docs/references_md/`:
- **Universal Thesis Formatting:** [`docs/references_md/00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md`](../../docs/references_md/00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md)
- **Chapter 1 Writing:** [`docs/references_md/02_LECTURE_CHAPTER_1_STRUCTURE.md`](../../docs/references_md/02_LECTURE_CHAPTER_1_STRUCTURE.md)
- **Chapter 2 Writing:** [`docs/references_md/03_LECTURE_REVISED_CHAPTER_2.md`](../../docs/references_md/03_LECTURE_REVISED_CHAPTER_2.md)
- **Chapter 3 Writing:** [`docs/references_md/04_LECTURE_REVISED_CHAPTER_3.md`](../../docs/references_md/04_LECTURE_REVISED_CHAPTER_3.md)
- **Lean Canvas Model:** [`docs/references_md/05_LECTURE_LEAN_CANVAS_MODEL.md`](../../docs/references_md/05_LECTURE_LEAN_CANVAS_MODEL.md)
- **Chapter 4 Writing:** [`docs/references_md/06_LECTURE_RESULTS_AND_FINDINGS.md`](../../docs/references_md/06_LECTURE_RESULTS_AND_FINDINGS.md)
- **Chapter 5 & Abstract:** [`docs/references_md/07_LECTURE_CONCLUSION_AND_ABSTRACT.md`](../../docs/references_md/07_LECTURE_CONCLUSION_AND_ABSTRACT.md)
- **Viva Presentation:** [`docs/references_md/08_LECTURE_PRESENTATION.md`](../../docs/references_md/08_LECTURE_PRESENTATION.md)

## Universal Formatting Checklist (All Chapters 1–5)
- [ ] Font: Times New Roman, 12pt for body text.
- [ ] Headings: 14pt Bold Times New Roman.
- [ ] Margins: Left 4.0 cm (binding margin), Right 2.5 cm, Top 3.0 cm, Bottom 2.0 cm.
- [ ] Line Spacing: 1.5 spacing in body paragraphs; 3 line spacing between paragraphs.
- [ ] Tables: Centered, Title Case caption (10pt TNR) placed **ABOVE** the table, bold "Table X.X".
- [ ] Figures: Centered, boxed, caption (10pt TNR) placed **BELOW** the figure, bold "Figure X.X".
- [ ] Citations: Strict APA 6th/7th style.
- [ ] Tone & Language: 100% formal academic English (no Malay/Indonesian in the report body).

## Pyxis SRS/SDD Reference Standards
- System documentation must strictly follow the official faculty standard in `docs/_references/pyxis/SRS (PYXIS).pdf` and `docs/_references/pyxis/SDD (PYXIS).pdf`.
- 3-Layer Architecture:
  - Presentation (`SDD_PKG_100`)
  - Business Logic / Domain (`SDD_PKG_200`)
  - Data Access (`SDD_PKG_300`)
- Sequence lifelines must be multilayered: `<<view>>`, `<<controller>>`, `Model/Domain`, and `Data Access (DA)`.
- Activity Diagram Standards (reusable single source of truth): [`srs-sdd-standards.md §4.1`](../../rules/srs-sdd-standards.md#41-activity-diagram-standards-ad001ad027--pyxis--dsms-baseline).
