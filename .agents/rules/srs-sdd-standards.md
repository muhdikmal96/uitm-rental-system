# SRS & SDD Documentation Standards (PYXIS Reference)

This document serves as the permanent, strict standard for all Software Requirements Specifications (SRS), Software Design Documents (SDD), and diagram deliverables in the `uitm-rental-system` project. All AI agents and chat sessions MUST follow these conventions without deviation.

---

## 1. Primary References
- **SRS Reference:** `docs/_references/pyxis/SRS (PYXIS).pdf` (92 pages, UiTM Faculty standard)
- **SDD Reference:** `docs/_references/pyxis/SDD (PYXIS).pdf` (100 pages, UiTM Faculty standard)
- **Use Case Identifiers:** Strictly 3-digit identifiers (`UC001` through `UC027`) matching `docs/SRS/SRS.md` (`AD001`–`AD027`).
- **Diagram Storage:** `docs/diagrams/AD/` (`AD001`–`AD027`), `docs/diagrams/SSD/` (`SSD001+`), `docs/diagrams/sdd/` (Uncompressed XML, VS Code Draw.io compatible)
- **Language:** Strictly **ENGLISH ONLY** for all documentation, table headers, attribute names, diagrams, and comments.

---

## 2. SRS Use Case Specification Format (Section 3.2)
Every Use Case description must be formatted as standardized tables matching the Pyxis faculty template (two tables per UC with 3-digit ID e.g. `UC001` through `UC024`):

```markdown
### 3.2.x UCxxx [Use Case Name]

| Use Case ID: | UCxxx | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | [Use Case Name] | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | [Date] | **Date Last Updated:** | [Date] |

| Actor: | [Actors] | |
| :--- | :--- | :--- |
| **Description:** | [Functional Description] | |
| **Preconditions:** | [Preconditions] | |
| **Postconditions:** | [Postconditions] | |
| **Priority:** | High / Medium / Low | |
| **Frequency of Use:** | [Frequency] | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. [Actor Action] | 1.1 [System Response] |
| **Alternative Courses:** | [Alternative Courses] | |
| **Exceptions:** | [Exceptions] | |
| **Includes:** | Not Applicable / [Included UC] | |
| **Notes and Issues:** | [Notes and Issues] | |
```

---

## 3. SDD Architecture & Component Specifications

### 3.1 Three-Layer Architectural Packages
All software design modules must be mapped to the Pyxis 3-layer pattern:
1. **`SDD_PKG_100` (Presentation / View Layer):** Blade views, Alpine.js client interactions, Tailwind UI components.
2. **`SDD_PKG_200` (Domain / Business Logic Layer):** Laravel Controllers, Form Request Validators, Services, Recommendation Engine algorithms.
3. **`SDD_PKG_300` (Data Access Layer):** Eloquent Models, Database Migrations, Query Builders, PostgreSQL schema.

### 3.2 Database Data Dictionary Format
Every table specification in the SDD must strictly follow the Pyxis data dictionary table format:

```markdown
### Table: [table_name]
**Description:** [Purpose of the table in the system]

| Attribute Name | Description | Data Type | Additional Type Info | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Primary key | BIGINT | Auto-increment, Unsigned | None | Yes | Yes |
| `user_id` | Foreign key referencing users | BIGINT | Foreign Key -> `users(id)` | None | Yes | No |
| `status` | Current processing state | VARCHAR | Length: 50 (`pending`,`approved`) | `'pending'` | Yes | No |
| `created_at` | Record creation timestamp | TIMESTAMP | Nullable | Current Time | No | No |
| `updated_at` | Record modification timestamp| TIMESTAMP | Nullable | Current Time | No | No |

*(Note: M = Mandatory [Yes/No], U = Unique [Yes/No])*
```

### 3.3 Method Logic Pseudocode Format
Method descriptions inside SDD component specifications must use structured pseudocode:

```text
Start Method: [methodName(parameters)]
    1. Validate input parameters against business rules.
    2. IF input is invalid THEN
           Return error response with validation status.
       ENDIF
    3. Query SDD_PKG_300 Data Access layer for existing records.
    4. Process domain business logic (e.g. calculate match score).
    5. Save modified entity to database.
    6. Return success status and redirect payload.
End Method
```

### 3.4 Multilayer Sequence Diagram Pattern
Sequence diagrams in SDD must depict the flow across architectural layers:
- **Lifelines:**
  1. `Actor` (Student / Landlord / Admin)
  2. `<<view>> View / Blade Page` (`SDD_PKG_100`)
  3. `<<controller>> Controller / Handler` (`SDD_PKG_200`)
  4. `<<domain>> Domain Model / Service` (`SDD_PKG_200`)
  5. `<<data_access>> Eloquent ORM / Database` (`SDD_PKG_300`)
- **Messages:** Synchronous request calls with parameters, dashed return arrows (`-->`) with response objects/data.

---

## 4. Draw.io Diagram Guidelines
- Diagrams generated for the project must be placed in `docs/diagrams/` (Activity Diagrams in `docs/diagrams/AD/`, System Sequence Diagrams in `docs/diagrams/SSD/`, SDD diagrams in `docs/diagrams/sdd/`).
- File naming convention:
  - Use Case Diagram: `docs/diagrams/uitm_use_case.drawio`
  - Activity Diagrams: `docs/diagrams/AD/AD[xxx]_[Name].drawio` (`AD001`–`AD027`)
  - System Sequence Diagrams: `docs/diagrams/SSD/SSD[xxx]_[Name].drawio`
  - Multilayer Sequence Diagrams: `docs/diagrams/seq_[feature_name].drawio`
  - Architecture / Class Diagrams: `docs/diagrams/class_diagram.drawio`
- Format: Uncompressed XML (`<mxfile ...><diagram ...><mxGraphModel ...>...</mxGraphModel></diagram></mxfile>`), directly readable in VS Code via the Draw.io Integration extension.

### 4.1 Activity Diagram Standards (`AD001`–`AD027` / Pyxis + DSMS Baseline)

This subsection is the single source of truth for Activity Diagram modeling, layout, typography, wording, and verification across all agents.

1. **Hierarchy & Multi-Page Scope (SRS §3.2 + DSMS Child-Only Rule):**
   - Strictly **100% Formal English** in all titles, frames, swimlanes, actions, decisions, guards, and notes.
   - Composite/umbrella use cases whose parent `Normal Course` in `docs/SRS/SRS.md` is `Not applicable` **must not** have a Page 1 parent-overview tab or any `Execute UC0xx.x:` wrapper box. Start directly on **Page 1 = `.1`** (e.g., `AD012.1`, `AD020.1`, `AD025.1`, `AD026.1`), naming each tab `ADxxx.x: [Child Use Case Name]`.

2. **Canvas, Swimlanes & Geometry (`AD001` Visual Baseline):**
   - Canvas: `pageWidth="1020"`, `background="#FFFFFF"`, monochrome print palette (`fillColor=#FFFFFF`, `strokeColor=#000000`, `fontColor=#000000`).
   - Outer frame (`id="frame"`): `x=40`, `y=52`, `width=940`, `startSize=32`, `horizontalStack=1`, `strokeWidth=1.5`.
   - Swimlanes (`id="lane_*"`): standard actor lane `width=370`, system lane `width=570`, `startSize=30`, `strokeWidth=1`; enforced minimums: lane width **`>= 190 px`**, lane center-to-center spacing **`>= 240 px`** (standard 2-lane spacing = `470 px`).
   - Nodes & connectors:
     - Start (`id="n_start"`): `startState`, `32x32`, `#000000`.
     - End (`id="n_end"`): terminal state; use waypoints (`id="wp_*"`) along merge rails (`endArrow=none` into the rail, `endArrow=classic` into `n_end`).
     - Action boxes: `rounded=1;whiteSpace=wrap;arcSize=18;strokeWidth=1.2`.
     - Decisions: `rhombus;whiteSpace=wrap;strokeWidth=1.2` with explicit `Yes` and `No` exits (only documented multi-channel exceptions such as `AD001` `d_chan` may qualify `No (Student SSO)`).
     - Connectors: `edgeStyle=orthogonalEdgeStyle;rounded=0;strokeWidth=1.2;endArrow=classic`.
   - Spacing & Graph Integrity: sequential vertical center-to-center step spacing **`>= 65 px`**, bottom clearance below `n_end` inside `frame` **`>= 30 px`**, zero box overlaps, zero edge-over-box crossings, and **100%** forward BFS reachability from `n_start` and reverse BFS reachability from `n_end`.

3. **Typography (`Arial` Only — Zero `Helvetica`):**
   - Every text-bearing cell must declare `fontFamily=Arial;fontColor=#000000;`:
     - Title (`title`): `Arial 16` bold
     - Frame header (`frame`): `Arial 13` bold
     - Swimlane header (`lane_*`): `Arial 12` bold
     - Action box: `Arial 11`
     - Decision diamond, guard label (`labelBackgroundColor=#FFFFFF`), and diagram note (`note_*`): `Arial 10`

4. **Wording, Quotes & Compliance:**
   - **Zero course/branch tags:** Never place `(A1)`, `(E1.1)`, `(E3.1)`, or `EA1.3` inside diagram labels.
   - **Zero intrusive UC IDs:** Never embed `UC0xx` or `Execute UC0xx` inside action or decision labels (allowed only in `frame` headers and explicit caller lanes such as `AD002` `UC001 / Landlord`).
   - **UI & Validation Quotes:** Use exact single-quoted strings (`'...'`) when the SRS specifies a verbatim UI/error message; write concise unquoted summaries for non-quoted outcomes.
   - **Unit Spacing & Notes:** Always include a space before storage units (`<= 5 MB`, `<= 25 MB`, never `5MB`). Put non-step side constraints into a separate `note_*` callout box (`Arial 10`) rather than inside an action node.

5. **Reproducibility & Visual Audit Gate:**
   - Generator-owned diagrams (`scripts/generate_ad_batch*.py`) must reproduce byte-identically in isolated temp directories.
   - All modified pages must pass XML/graph/geometry/typography/text-compliance checks and be rendered to full-page PNG (headless Chrome + Draw.io `viewer-static.min.js`) to confirm zero border contact or label collision before audit handoff.

### 4.2 System Sequence Diagrams

This section governs SSDs in SRS Appendix A for both Astra and Antigravity. The [Pyxis SRS](<../../docs/_references/pyxis/SRS (PYXIS).pdf>) establishes the notation. Compare Employee Account Registration on PDF pages 20, 52 and 73. The [DSMS SRS](<../../docs/_references/dsms/SRS IMAN PUNYA AND CHECKLIST/Software Requirements System DSMS.pdf>) illustrates child-level traceability through UC001.1, AD001.1 and SSD001.1 on PDF pages 22, 92 and 137.

1. **Scope and identity.** Take the ID, name, actors and behavior from the corresponding [project SRS §3.2](../../docs/SRS/SRS.md). Cross-check the matching activity diagram for ownership, decisions and outcomes. Model each standalone use case under its own SSD number. Where a parent has no executable normal course, keep its children in one file in SRS order, starting at `.1`. Use the same ID and use case name on the tab and canvas, for example `SSD012.1: Create Room`. Apply the file convention in §4.
2. **System boundary.** Show a single external actor lifeline on the **left** and `:System` on the **right** (`Actor | :System`, or `Actor1 / Actor2 | :System` when a use case has multiple external actors — matching `SSD001`, `SSD003`, and `SSD004`). Distinguish actor-specific flows using `alt` frames/guards and explicit message names rather than adding a 3rd lifeline that unrelated arrows would cross, and never place `:System` between two actors (`Actor1 | :System | Actor2`). Use exact actor names from SRS §3.2 (never put a Use Case ID such as `UC001` in an actor label). Treat the application as one participant. A self-call may express an SRS-defined responsibility such as validating an OTP. Reserve internal view, controller, domain and data-access lifelines for SDD §3.4.
3. **Messages.** Read time from top to bottom. Draw a solid directed message for an actor request and a dashed open-arrow response to the receiving actor for a displayed result, returned data or error. Use concise English operation names with meaningful inputs and results from the use case. Preserve exact wording where the SRS specifies a literal message. A single exchange may cover multiple activity steps when their order, conditions and observable effects remain clear.
4. **Branches and outcomes.** Trace the normal, alternative and exception courses, included behavior at its invocation point, and applicable postconditions. Use guarded `alt` operands for mutually exclusive paths, `opt` for conditional behavior and `loop` for a specified repetition where needed. Show whether an error ends the interaction, permits retry or preserves an already completed action. Place success messages and state changes only on paths that reach them.
5. **Acceptance.** Check the saved uncompressed XML, page identity and order, unique cell IDs, valid message endpoints, branch order and geometry. Apply the project minimums of 240 px between lifeline centers, 190 px for header width and 25 px below fragment headers for guard labels. Measure vertical message spacing between consecutive arrow starts. Allow at least 65 px, including every step to a horizontal arrow and every step out of a self-call.

   **SRS self-call entry exception.** A right-facing `:System` self-call with its label on the right may start at least 20 px below the preceding horizontal request. For entry under a guard on the opposite side of `:System`, place the start at least 10 px below the guard's top y-coordinate in the saved XML. If the preceding step is itself a self-call, its 65 px exit minimum also applies. Verify that the guard, label, loop and frame remain legible at the chosen spacing.

   Inspect every changed page at readable scale using file-based render evidence under the [Dual-Agent Workflow Protocol](../../docs/bridge/DUAL_AGENT_PROTOCOL.md). Check guard and message legibility, unrelated-box crossings and page containment. Reproduce generator-owned outputs byte for byte in isolation. Report the source steps and corresponding messages, guards and outcomes for independent audit.
