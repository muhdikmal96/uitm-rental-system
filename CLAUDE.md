# CLAUDE.md — UiTM Rental Accommodation System Project Context & Guidelines

## 1. Project Overview & Context

- **Project Name:** UiTM Non-Resident Rental Accommodation & Housemate Recommendation System (URHP)
- **Author / Student:** Muhammad Ikmal Bin Russli (Student ID: 2025121149)
- **Program & Faculty:** Bachelor of Computer Science (Hons.) CS266, College of Computing, Informatics and Mathematics, Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin.
- **Tech Stack:** PHP 8.2+, Laravel 12, PostgreSQL, Tailwind CSS, Alpine.js, Blade Templates.
- **Working Directory:** `c:\Users\User\Desktop\uitm-rental-system`
- **Active Deliverables:** 24 Use Cases with multi-page Draw.io XML diagrams (`docs/diagrams/UC001_*` to `UC024_*`).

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
    - `docs/SRS (PYXIS).pdf`
    - `docs/SDD (PYXIS).pdf`
- **Do Not Hallucinate:** Do not invent custom templates, arbitrary headings, or alternative UML styles. Do NOT refer to old unaligned templates.
- **Use Case Descriptions (SRS Section 3.2):** Must follow the tabular specification exactly:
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

---

## 4. Key System Actors & 24 Use Cases

- **Actors:**
    1. `Student`
    2. `Landlord`
    3. `URHP Admin`
- **Use Cases (UC001 - UC024):**
    - **Account & Identity:** UC001 Register User Account, UC002 View Profile, UC003 Update Profile, UC004 Verify Landlord Identity (Biometric e-KYC).
    - **Rental Property Listings:** UC005 Create Rental Listing, UC006 View Rental Listings, UC007 Update Rental Listing, UC008 Delete Rental Listing, UC009 Resubmit Rejected Listing, UC010 Manage Room Inventory & Vacancies, UC011 Verify Rental Listing, UC012 Audit Landlord Directory.
    - **Tenancy Contracts & Deposit:** UC013 Submit Room Tenancy Application, UC014 Review Tenancy Application, UC015 Sign Digital Tenancy Agreement, UC016 Manage Tenancy Deposit, UC017 View Active Accommodation Details.
    - **Monthly Rent Ledger:** UC018 Submit Monthly Rent Payment Slip, UC019 Manage Monthly Rent Payment Ledger.
    - **Housemate Matching Engine:** UC020 Set Lifestyle Preferences, UC021 Update Lifestyle Priority Weights, UC022 View Compatible Housemates.
    - **Communication & System:** UC023 Send In-App Message, UC024 Manage In-App Notifications.

---

## 5. Multi-Agent Bridge Protocol (`docs/bridge/`)

- **Role Division:** Claude acts as the Mastermind / Strict Auditor; Antigravity acts as the Executor.
- **Session Reset Context:** Every new Claude chat session MUST start by reading BOTH bridge files to reconstruct the current audit state:
    1. `docs/bridge/claude_to_antigravity.md` (to see the exact instructions, batch/round number, and pending items assigned in the previous turn)
    2. `docs/bridge/antigravity_to_claude.md` (to see Antigravity's latest completion report)
- **Verification Standard:** Never trust Antigravity's report blindly. Always cross-verify claims against the actual codebase (`grep`/file reads) and inspect ONLY the specific rendered `.png` diagrams modified in the current round.
- **State Header:** Whenever updating `docs/bridge/claude_to_antigravity.md`, always include a 3-line status header at the very top (`Current Batch`, `Current Round`, and `Passed vs Remaining Use Cases`) so the next fresh session immediately knows exact progress.
- **Do Not Re-Render PNGs:** Antigravity handles Draw.io CLI rendering. Read existing `.png` files directly; never run render commands yourself unless a file is missing.
- **Ultra-Concise Chat Output:** Keep chat responses under 8 lines (high-level verdict only). Never repeat full instructions already written into `claude_to_antigravity.md`.
- **Mandatory Handoff Line:** ALWAYS end every response (whether APPROVED or REJECTED) with a single copy-pasteable prompt for Antigravity.
