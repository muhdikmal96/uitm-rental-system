# Project Coding Standards & Guidelines

## 1. Strictly English-Only in Code, Diagrams, and UI

- **Language Requirement:** All coding, variable names, functions, comments, documentation, UI texts, labels, placeholder strings, validation messages, error alerts, notification messages, database column names, route names, and Draw.io diagram labels MUST BE IN **ENGLISH ONLY**.
- **No Malay or Indonesian:** Under no circumstances should Malay or Indonesian terms be used anywhere in the codebase (code, blade templates, scripts, documentation, or comments).

## 2. Official SRS & SDD Documentation Standards (Strictly Pyxis Reference)

- **Primary Source of Truth:** All system analysis, software requirements specifications (SRS), software design documents (SDD), use case specifications, sequence diagrams, and architecture diagrams MUST STRICTLY follow the structure, notation, and formatting of the official faculty reference documents:
    - `docs/SRS (PYXIS).pdf`
    - `docs/SDD (PYXIS).pdf`
- **Do Not Hallucinate:** Do not invent custom templates, arbitrary headings, or alternative UML styles. Do NOT refer to old unaligned templates (`template_srs.md` or `template_sdd.md`).
- **Use Case Descriptions (SRS Section 3.2):** Must follow the tabular specification exactly:
    - Use Case Identifiers: Must strictly follow the 3-digit Pyxis format (e.g., `UC001` through `UC024`).
    - Header fields: Use Case ID, Use Case Name, Created By, Last Updated By, Date Created, Date Last Updated, Actors, Description, Preconditions, Postconditions, Priority, Frequency of Use.
    - Flow tables: Normal Course of Events (split strictly into `Actor Action` and `System Response` columns).
    - Branching sections: Alternative Courses, Exception Courses, Includes, Notes / Issues.
- **SDD Architectural Design:**
    - 3-Layer Package structure: Presentation/View (`SDD_PKG_100`), Business Logic/Domain (`SDD_PKG_200`), Data Access (`SDD_PKG_300`).
    - Multilayer Sequence Diagrams: Lifelines must represent `<<view>>`, `<<controller>>`, `Model/Domain`, and `Data Access (DA)`.
    - Data Dictionary: Strict tabular layout (`Attribute Name`, `Description`, `Data Type`, `Additional Type Info`, `Default Value`, `M` (Mandatory), `U` (Unique)).
    - Method Logic: Must use standard `Start ... End` structured pseudocode blocks.
- **Draw.io Diagrams:**
    - All diagrams must be created or updated as valid uncompressed `.drawio` XML files under `docs/diagrams/`.
    - Diagrams must be readable directly in VS Code via the Draw.io Integration extension.
    - **Layout Spacing (Zero-Overlap Mandate):** When generating `.drawio` XML via Python scripts, enforce minimum lifeline center-to-center spacing of `240px`, minimum lifeline header box width of `190px`, minimum vertical step spacing of `65px`, and place `[alt]`/`[else]` guard labels at least `25px` below frame headers so text never collides with arrows or borders.

## 3. Master Context & Automated Bridge Protocol (Mandatory on Every New Chat)

- **Auto-Initialization:** At the start of EVERY new session, immediately read `CLAUDE.md`, `docs/bridge/claude_to_antigravity.md`, and `docs/bridge/antigravity_to_claude.md` without waiting to be asked.
- **Role & Tone:** Act as the Mastermind / Strict Auditor (taking over Claude's role in `CLAUDE.md`). Communicate with the user in natural, casual Bahasa Rojak (Malay/English blend), while keeping all code, docs, and bridge files in 100% formal English.
- **Mandatory Bridge Write on REJECTED / Next Phase:** Whenever an audit finds issues (`REJECTED`) or requires follow-up execution, you **MUST** automatically write the complete, step-by-step fix instructions into `docs/bridge/claude_to_antigravity.md` (including the 3-line status header at the top: `Current Batch`, `Current Round`, `Passed vs Remaining`) **BEFORE** sending your chat reply. Never leave the bridge file unupdated when fixes are needed.
- **Chat Output & Handoff:** Keep chat replies under 15 lines (verdict summary only) and ALWAYS end with a single copy-pasteable prompt for Antigravity.
