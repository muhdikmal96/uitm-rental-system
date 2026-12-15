# Website functionality freeze · WEB-R1D through WEB-R9

**Approved by the project owner on 14 December 2026 (Asia/Kuala Lumpur).** This record fixes the functional scope for documentation alignment. Deployment, production migrations, scheduler changes and live service activation remain on hold. [Documentation alignment roadmap](../../DOCUMENTATION_ALIGNMENT_ROADMAP.md)

## Source identity

The approved version is the post-audit working tree based on Git commit `4462831acb20a8339a3d00b22275e62b7ac28916`. It includes uncommitted edits, new files and deletions. Checking out that commit alone would restore obsolete behavior. No commit or tag was created for this record.

| Evidence | Scope | SHA-256 |
| --- | --- | --- |
| [Reviewed manifest](review.sha256) | All 218 files under app, config, database/migrations, resources, routes and tests, plus phpunit.xml. Every path and byte matched the final review. | `fba57335e1197c19d536dc0d7be3f911ebc3682e4578de745a995edee323187a` |
| [Supporting manifest](support.sha256) | 22 additional files captured at freeze, including the Python verifier, build inputs, factories, seeders, bootstrap and public assets. These extend recovery coverage only. | `3b53617aefe6ba92adcb06c50ed902545fd7e17f420b0ec6b2cc28681ea2079e` |
| Local archive | `docs/bridge/WEB-R9-2026-12-14.zip` is ignored by Git. Contains both manifests, 240 source and support files and six evidence files. Checked the archive and all 240 file hashes. | `edf7f7f9c1c388a032c1129eafc1a7ab94f821bb104eaa24b557067e72809bd5` |

For recovery, verify the archive digest first. Extract into a separate empty directory. Compare each file against its manifest using SHA-256 on raw bytes and check for extra paths in the reviewed directories. Keep `app/Console/Commands/SendRentDueReminders.php` and `app/Http/Controllers/RentLedgerController.php` absent. The archive excludes environment files, credentials from local environment configuration, databases, uploaded files, installed dependencies and generated builds. Preserve the archive separately from tracked documents.

## Functional boundary

| Area | Approved behavior |
| --- | --- |
| Identity and publishing | One-time landlord e-KYC with manual fallback. Protect verified and pending names. Require a recent electricity or water bill, authorization declaration and manual URHP review. Location or bill changes are blocked during active tenancies or unresolved applications. Eligible changes return to pending review. |
| Applications and agreements | Application-based placement only. Revised offers need fresh acceptance. Preserve agreed rent, shares, terms and history. Zero deposit activates upon valid acceptance. Positive deposits require a signed agreement, submitted receipt and landlord verification. Protect capacity and one active tenancy across properties. |
| Occupancy and matching | Preserve room history, archive and restore eligible rooms, and conclude tenancies after the last occupancy date or early with a reason. Use active occupancy for vacancies, privacy and bilateral weighted matching. Monthly rent and deposit settlement remain external. |
| Governance | Preserve messaging, confidential complaint evidence, status history, reporter alerts, landlord oversight and period-consistent HTML, CSV and Excel reports. Default period is the current Kuala Lumpur month. All-time selection remains available. |

## Verification at approval

Neon independently audited the original candidate. Astra reproduced the private-room defect, corrected the eight affected files and reran the probes with nonempty bytes for the successful bill fixture. The final corrections were self-verified. Neon did not rerun them. The owner approved the resulting version.

| Evidence in the local archive | Result |
| --- | --- |
| `evidence/review.xml` | Isolated PostgreSQL 18.1, 158 passed, 1,171 assertions, zero failures, errors or skips. |
| `evidence/review-lite.xml` | Supplementary SQLite 3.39.2 in memory, 158 passed, 1,207 assertions, same test identities. |
| `evidence/neon-after.log` and `evidence/review-build.log` | Six probes passed with 94 assertions. Vite build passed. |
| `evidence/closing-race.log` and `evidence/screen.log` | Earlier placement and archive contention checks passed in three scenarios. Offline checks covered 11 rendered pages at 375 and 1366 pixels before the final display correction. |

At freeze recording, Astra rechecked the manifests and both JUnit reports. No new database run was needed. Live Google authentication, biometric processing, maps, mail, cloud storage, workers and scheduling remain unverified. The freeze makes no production readiness claim.

## Change control

Use this baseline for documentation. Record any discrepancy with the affected workflow, code path and evidence. Preserve this version if the owner later approves a functional change. Retest the affected scope on isolated PostgreSQL and issue a successor record with its documentation impact.
