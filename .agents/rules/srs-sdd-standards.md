# SRS & SDD Documentation Standards (PYXIS Reference)

This document serves as the permanent, strict standard for all Software Requirements Specifications (SRS), Software Design Documents (SDD), and diagram deliverables in the `uitm-rental-system` project. All AI agents and chat sessions MUST follow these conventions without deviation.

---

## 1. Primary References
- **SRS Reference:** `docs/SRS (PYXIS).pdf` (92 pages, UiTM Faculty standard)
- **SDD Reference:** `docs/SDD (PYXIS).pdf` (100 pages, UiTM Faculty standard)
- **Use Case Identifiers:** Strictly 3-digit identifiers (`UC001` through `UC024`) matching Pyxis (`UC005`).
- **Diagram Storage:** `docs/diagrams/UC001_[Name]/` through `docs/diagrams/UC024_[Name]/` (Uncompressed XML, VS Code Draw.io compatible)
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
- Diagrams generated for the project must be placed in `docs/diagrams/`.
- File naming convention:
  - Use Case Diagram: `docs/diagrams/uitm_use_case.drawio`
  - System Sequence Diagrams: `docs/diagrams/ssd_[use_case_id].drawio`
  - Multilayer Sequence Diagrams: `docs/diagrams/seq_[feature_name].drawio`
  - Architecture / Class Diagrams: `docs/diagrams/class_diagram.drawio`
- Format: Uncompressed XML (`<mxfile ...><diagram ...><mxGraphModel ...>...</mxGraphModel></diagram></mxfile>`).
