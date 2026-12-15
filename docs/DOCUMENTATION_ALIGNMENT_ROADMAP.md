# Documentation alignment roadmap

**Planning date** 14 December 2026 · [Approved website baseline](baselines/WEB-R9-2026-12-14/README.md)

The owner approved the website functionality freeze. The current assignment covers recording and planning. This roadmap preserves existing deliverables and proposes the order of revisions. Deployment remains on hold.

## Starting point

The [SRS](SRS/SRS.md) and updated Word source use the legacy 27-parent structure. The [December catalog](SRS/USE_CASE_CATALOG_LATEST.md) contains 40 unique IDs. The ratified [V2 diagram](diagrams/uitm_use_case_latest_v2.drawio) contains 38 unique IDs and 39 ellipses because UC003 appears in both panels. Its SHA-256 is `d844452d55adcb22a7cd17d9cd1a9437e8d2ab5da32bd27c752c66e92341d57f`. Preserve both prior diagrams and the catalog as lineage.

The initial file inventory found 27 activity files with 36 pages, 27 system sequence files with 36 pages and 26 SDD diagram files with 52 pages. These counts describe existing XML. They do not establish coverage or visual acceptance.

## Delivery sequence

| Stage | Work and output | Completion criterion |
| --- | --- | --- |
| DOC-R1 · Scope reconciliation | Build a crosswalk from legacy parent and child IDs through the 40-case catalog and V2 to each frozen actor goal. Record retained, merged, renamed and retired items, actors, triggers, routes, controller or service, tests and downstream references. | Every source ID has a disposition. Resolve discrepancies before assigning final IDs. Present the proposed count, names and relationship changes to the owner. |
| DOC-R2 · Diagram and catalog | Create a new uncompressed Draw.io revision under docs/diagrams, then synchronize a revision of the catalog. Preserve the V2 layout, actors, monochrome styling and two-panel UC003 convention. | Approved IDs, names, actors and relationships agree in both artifacts. Check every edge, duplicate, retirement and notification source. |
| DOC-R3 · Requirements | Align SRS scope, actors, functional requirements, rules, constraints and §3.2 specifications to the approved catalog. Use the Pyxis header fields, two-column normal course, alternative and exception courses, includes and notes. | Trace every actor action and system response to frozen behavior or an explicitly identified requirement. Check validation, authorization, timing, historical records and non-functional claims. |
| DOC-R4 · Activity diagrams | Reconcile the existing AD files against the revised §3.2 flows. Apply the AD001 baseline and §4.1 child-only multi-page convention. | Every executable flow, branch, guard, retry and terminal state agrees with the corresponding specification. Verify geometry and rendered output. |
| DOC-R5 · System sequence diagrams | Reconcile Appendix A SSDs against accepted SRS flows and AD decisions using §4.2. Keep external actors on the left and the system boundary on the right. | Confirm message direction, responses, guards, loops, child order, IDs and page titles. Keep controller and database lifelines in the design diagrams. |
| DOC-R6 · Software design | Align the [SDD](SDD/SDD.md), architecture, domain classes, data dictionary, method logic and multilayer sequences with the frozen Laravel implementation and migrations. | Trace presentation, domain and data access through SDD_PKG_100, SDD_PKG_200 and SDD_PKG_300. Check view, controller, model/domain and DA lifelines, seven-column dictionaries and Start–End pseudocode. |
| DOC-R7 · Final verification | Reconcile the traceability matrix, Markdown, Word, diagrams and exports. Update thesis results and viva references only within the approved writing scope. | No orphan IDs or contradictory claims. Validate captions, numbering, cross-references, evaluated and saved TOC pages, candidate hashes and every rendered final SRS page. Separate system tests, user evaluation and unverified integrations. |

## DOC-R1 decisions to verify

All IDs below refer to V2. **35 cases is provisional** and includes UC002 and UC003. It follows from retiring three of 38 goals. Keep the existing IDs until the crosswalk is accepted. Do not reuse retired IDs.

| V2 reference | Alignment instruction |
| --- | --- |
| UC001–UC008 | Keep Google onboarding and OTP retry or email correction within registration. Distinguish identity review from listing authorization. Check profile name locks and available notification settings. |
| UC009–UC017, UC035 | Cover utility bill review, authority declaration, correction requests, address and map changes, rediscovery, listing restoration, room generation, capacity and history-safe room removal. Avoid claims of ownership verification. |
| UC018, UC029, UC030 | Retire manual assignment, monthly rent submission and rent status updates. Preserve monthly rent as an agreement term and historical records as evidence. Remove retired notification links. |
| UC019–UC021 | Propose renaming Remove Tenant to End Tenancy. Model early conclusion and scheduled expiry, room release, private occupancy, active inventory, eligibility, bilateral weighting and partial similarity. |
| UC022–UC028 | Keep offer issuance within Review Application. Trace revised terms, withdrawal, expiry, signature, zero deposit, receipt rejection and resubmission, verification, placement and concluded accommodation history. |
| UC031–UC034, UC036–UC038 | Trace messaging, confidential complaints and reopening, suspension and reinstatement. Include exports within View Report. Explain monthly versus all-time selection and current status of records in the selected period. |
| UC002 and UC003 across workflows | Trace each real dispatch and recipient. Distinguish OTP, database alerts and preference-dependent email. Recheck UC034 and report-linked UC037 for the reporter notification. Document conditional triggers with the appropriate Pyxis relationship. |

## Evidence and review rules

Use the [Pyxis SRS](<_references/pyxis/SRS (PYXIS).pdf>) and [Pyxis SDD](<_references/pyxis/SDD (PYXIS).pdf>) for structure and notation. Apply the [project diagram rules](../.agents/rules/srs-sdd-standards.md) and [verification protocol](bridge/DUAL_AGENT_PROTOCOL.md). Use formal English and three-digit identifiers. Preserve legacy files while preparing candidates.

For each diagram revision, retain the file hash, page identity, structural checks and matching visual evidence from a compatible renderer or export. Leave visual checks pending if evidence is unavailable. A documentation discrepancy does not authorize website changes. Record unresolved business choices separately and keep deployment outside this sequence.
