# Project Coding Standards & Guidelines

## 0. Agent Governance

- The project owner has final decision authority. Astra plans and independently ratifies project work. Antigravity executes approved work. The ChatGPT Work meta-advisor advises on workflow and governance.
- Follow [the Dual-Agent Workflow Protocol](docs/bridge/DUAL_AGENT_PROTOCOL.md) for authority, verification, sessions, and handoffs. Antigravity must read its execution rules there.
- Keep user chat in natural Bahasa Rojak and official project artifacts in formal English.

## 1. Strictly English-Only in Code, Diagrams, and UI

- **Language Requirement:** All coding, variable names, functions, comments, documentation, UI texts, labels, placeholder strings, validation messages, error alerts, notification messages, database column names, route names, and Draw.io diagram labels MUST BE IN **ENGLISH ONLY**.
- **No Malay or Indonesian:** Under no circumstances should Malay or Indonesian terms be used anywhere in the codebase (code, blade templates, scripts, documentation, or comments).

## 2. Official SRS & SDD Documentation Standards (Strictly Pyxis Reference)

- **Primary Source of Truth:** All system analysis, software requirements specifications (SRS), software design documents (SDD), use case specifications, sequence diagrams, and architecture diagrams MUST STRICTLY follow the structure, notation, and formatting of the official faculty reference documents:
    - `docs/_references/pyxis/SRS (PYXIS).pdf`
    - `docs/_references/pyxis/SDD (PYXIS).pdf`
- **Do Not Hallucinate:** Do not invent custom templates, arbitrary headings, or alternative UML styles. Do NOT refer to old unaligned templates (`template_srs.md` or `template_sdd.md`).
- **Use Case Descriptions (SRS Section 3.2):** Must follow the tabular specification exactly:
    - Use Case Identifiers: Must strictly follow the 3-digit Pyxis format (e.g., `UC001` through `UC027`, matching `docs/SRS/SRS.md`).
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
    - Audit saved diagrams without desktop control. Follow the file-based structural and visual evidence rules in the Dual-Agent Workflow Protocol.
    - **Layout Spacing (Zero-Overlap Mandate):** When generating `.drawio` XML via Python scripts, enforce minimum lifeline center-to-center spacing of `240px`, minimum lifeline header box width of `190px`, minimum vertical step spacing of `65px`, and place `[alt]`/`[else]` guard labels at least `25px` below frame headers so text never collides with arrows or borders.

## 3. Session Entry and Project Context

- Astra and Antigravity must use [SRS & SDD Standards §4.2](.agents/rules/srs-sdd-standards.md#42-system-sequence-diagrams) when planning, creating or auditing an SRS System Sequence Diagram.

- For project execution or audit, start with the active bridge sections as described in [the Dual-Agent Workflow Protocol](docs/bridge/DUAL_AGENT_PROTOCOL.md).
- Use [CLAUDE.md](CLAUDE.md) for relevant project context. Its filename does not assign an agent role or select a bridge destination.
- **Activity Diagram Single Source of Truth:** All agents (Antigravity and Astra) must follow the finalized Activity Diagram rules (child-only `.1+` multi-page scope, `AD001` monochrome geometry/typography, clean wording, and visual verification gates) in [SRS & SDD Standards §4.1](.agents/rules/srs-sdd-standards.md#41-activity-diagram-standards-ad001ad027--pyxis--dsms-baseline).
