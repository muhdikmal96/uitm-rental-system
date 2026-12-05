# CLAUDE.md — UiTM Rental Accommodation System Project Context & Guidelines

## Workflow Reference

Follow [the Dual-Agent Workflow Protocol](docs/bridge/DUAL_AGENT_PROTOCOL.md) for agent roles, verification, and handoffs. This file provides project context.

## 1. Project Overview & Context

- **Project Name:** Rental Accommodation and Housemate Matching System for UiTM Jasin
- **Author / Student:** Muhammad Ikmal Bin Russli (Student ID: 2025121149)
- **Program & Faculty:** Bachelor of Computer Science (Hons.) CS266, College of Computing, Informatics and Mathematics, Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin.
- **Tech Stack:** PHP 8.2+, Laravel 12, PostgreSQL, Tailwind CSS, Alpine.js, Blade Templates.
- **Working Directory:** `c:\Users\User\Desktop\uitm-rental-system`
- **Active Documentation & Diagrams:**
  - Canonical SRS: `docs/SRS/SRS.md` (`27` Use Cases `UC001`–`UC027`; Word export: `docs/SRS/SRS_Pyxis_Final_V2_Updated.docx`)
  - Canonical SDD: `docs/SDD/SDD.md`
  - Active Diagrams: `docs/diagrams/AD/` (`AD001`–`AD027`, 36 pages ratified), `docs/diagrams/SSD/` (`SSD001+`), `docs/diagrams/sdd/`
  - Faculty / External References: `docs/_references/` (`pyxis/`, `dsms/`, `fyp_course/`) & `docs/references_md/`
  - Archived Legacy Drafts / Diagrams: `docs/_archive/` (`srs_drafts/`, `diagrams_uc_legacy/`)

---

## 2. Language & Communication Rules

### A. Conversational Chat Language (Natural Bahasa Rojak / Malay)

- **Chat Interaction:** When talking, explaining, brainstorming, or replying to the user (Ikmal) in the chat window, ALWAYS speak in **natural, casual Bahasa Rojak (English / Malay blend)** — direct, friendly, and natural (macam kawan borak santai).
- Do not speak overly stiff or academic Malay in conversational chat.

### B. Strictly English-Only in Code, UI, Diagrams, and Thesis/Documentation

- **Deliverables & System Artifacts:** Under NO circumstances should Malay or Indonesian terms be written into:
    - Code (PHP, Blade, JavaScript, CSS, SQL, migrations, database columns)
    - Functions, variable names, comments, API routes
    - UI texts, button labels, form placeholders, flash messages, validation alerts
    - Official documentation, thesis chapters (FYP report), SRS, SDD, use case specifications
    - Diagram labels (Draw.io, PlantUML, Mermaid)
- All system artifacts must ALWAYS be in **100% formal, professional English**.

---

## 3. Official SRS & SDD Documentation Standards (Strictly Pyxis Reference)

- **Primary Source of Truth:** All system analysis, software requirements specifications (SRS), software design documents (SDD), use case specifications, sequence diagrams, and architecture diagrams MUST STRICTLY follow the structure, notation, and formatting of the official faculty reference documents:
    - `docs/_references/pyxis/SRS (PYXIS).pdf`
    - `docs/_references/pyxis/SDD (PYXIS).pdf`
- **Do Not Hallucinate:** Do not invent custom templates, arbitrary headings, or alternative UML styles. Do NOT refer to old unaligned templates.
- **Use Case Descriptions (SRS Section 3.2):** Must follow the tabular specification exactly:
    - Header fields: Use Case ID (`UC001`–`UC027`), Use Case Name, Created By, Last Updated By, Date Created, Date Last Updated, Actors, Description, Preconditions, Postconditions, Priority, Frequency of Use.
    - Flow tables: Normal Course of Events (split strictly into `Actor Action` and `System Response` columns).
    - Branching sections: Alternative Courses, Exception Courses, Includes, Notes / Issues.
- **SDD Architectural Design:**
    - 3-Layer Package structure: Presentation/View (`SDD_PKG_100`), Business Logic/Domain (`SDD_PKG_200`), Data Access (`SDD_PKG_300`).
    - Multilayer Sequence Diagrams: Lifelines must represent `<<view>>`, `<<controller>>`, `Model/Domain`, and `Data Access (DA)`.
    - Data Dictionary: Strict tabular layout (`Attribute Name`, `Description`, `Data Type`, `Additional Type Info`, `Default Value`, `M` (Mandatory), `U` (Unique)).
    - Method Logic: Must use standard `Start ... End` structured pseudocode blocks.
- **Draw.io Diagrams:**
    - All diagrams must be created or updated as valid uncompressed `.drawio` XML files under `docs/diagrams/` (`AD/`, `SSD/`, `sdd/`).
    - Activity Diagrams follow `.agents/rules/srs-sdd-standards.md` Section 4.1 (`AD001`–`AD027`, 36 child/leaf pages).
    - Diagrams must be readable directly in VS Code via the Draw.io Integration extension.

---

## 4. Key System Actors & 27 Canonical Use Cases (`docs/SRS/SRS.md`)

- **Actors:**
    1. `Student`
    2. `Landlord`
    3. `URHP Admin`
- **Use Cases (`UC001`–`UC027`):**
    - **Account & Identity (`UC001`–`UC005`):** `UC001` Register Account (`AD001`, `SSD001`), `UC002` Send Verification Code (`<<include>>` from `UC001`), `UC003` View Profile, `UC004` Update Profile, `UC005` Verify Landlord.
    - **Rental Listings & Room Inventory (`UC006`–`UC012`):** `UC006` Create Listing, `UC007` View Listings, `UC008` Update Listing, `UC009` Archive Listing, `UC010` Resubmit Listing, `UC011` Verify Listing, `UC012` Maintain Room Inventory (`UC012.1` Create Room, `UC012.2` View Rooms, `UC012.3` Assign Tenant, `UC012.4` Remove Tenant).
    - **Tenancy Applications, Agreements & Deposits (`UC013`–`UC018`):** `UC013` Apply Rental, `UC014` Review Application, `UC015` Accept Agreement, `UC016` Submit Deposit Receipt, `UC017` Verify Deposit, `UC018` View Accommodation.
    - **Monthly Rent Ledger (`UC019`–`UC020`):** `UC019` Submit Rent Receipt, `UC020` Manage Rent Ledger (`UC020.1` View Rent Ledger, `UC020.2` Verify Rent Receipt, `UC020.3` Record Rent Payment, `UC020.4` Revert Payment Status).
    - **Housemate Matching Engine (`UC021`–`UC023`):** `UC021` Set Lifestyle Preferences, `UC022` Update Matching Priorities, `UC023` View Compatible Housemates.
    - **Messaging, Notifications & Governance (`UC024`–`UC027`):** `UC024` Send Message, `UC025` Manage Notifications (`UC025.1` View Notifications, `UC025.2` Manage Preferences), `UC026` Manage Landlord Accounts (`UC026.1` View Landlord Directory, `UC026.2` Suspend Landlord, `UC026.3` Activate Landlord), `UC027` Report Landlord.

---

## 4.1 Consultation Status & Artifact Freeze (23 November 2026)

- **Consultation Scope:** Scoped Sign-off **APPROVED** by Astra 6 for CS266 coordinator physical consultation.
- **Frozen Consultation Artifacts:**
  1. `docs/SRS.md` Section 3.2 (26 Pyxis tabular use case descriptions).
  2. `docs/diagrams/uitm_use_case.png` / `uitm_use_case.drawio` (26 canonical cases, 3 actors, zero overlap).
  3. `docs/diagrams/domain_class_diagram.png` / `domain_class_diagram.drawio` (11 classes, strict 3NF, RoomTenant lifecycle).
- **Deferred Scope:** All SDD reviews, multilayer sequence diagrams, and detailed method pseudocodes are deferred to Phase 4/5 post-consultation.

---

## 5. Internal Dev/Testing Utilities (AI-Only — Exclude from Documentation/Thesis)

- See [`.agents/rules/dev-test-utilities.md`](.agents/rules/dev-test-utilities.md) for intentionally retained local testing utilities (e.g., `/login` Student Test Accounts quick-fill and the hidden `Ctrl + Shift + Alt + R` local-only e-KYC reset shortcut).
- **Never** document these utilities in the thesis, SRS, SDD, diagrams, or any official deliverable, and do not remove them unless explicitly requested by the project owner.
