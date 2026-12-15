# DOC-R1 · Proposed use case catalog and relationships

**Owner review draft · 14 December 2026**

[Approved functional baseline](baselines/WEB-R9-2026-12-14/README.md) · [Roadmap](DOCUMENTATION_ALIGNMENT_ROADMAP.md) · [Legacy SRS](SRS/SRS.md) · [December catalog](SRS/USE_CASE_CATALOG_LATEST.md) · [Ratified V2](diagrams/uitm_use_case_latest_v2.drawio)

## Decision requested

Approve **36 unique cases**, comprising **34 actor goals and two supporting cases**. Keep the V2 numbering for surviving cases. Reserve the three retired identifiers and propose UC039 for Archive Room. This is a proposed V3 namespace. December UC039 View Report already maps to V2 UC038. Use the edition in every migration reference. No current identifier, official text or diagram has been changed.

| Decision | Proposed treatment | Evidence and reason |
| --- | --- | --- |
| Retain | 34 V2 titles, including UC002 and UC003 | Preserve established actor goals and the two numbered supporting behaviors. Several flows need revised conditions even when their names remain. |
| Rename | UC019 Remove Tenant → End Tenancy | Manual conclusion needs confirmation and a reason. Scheduled conclusion follows the last occupancy date. Both retain history and release capacity. |
| Retire | UC018 Assign Tenant, UC029 Submit Rent, UC030 Update Rent Status | Only application-based placement remains. Monthly collection, manual marking, reversals and reminders are outside the frozen product. Agreed monthly rent, deposit evidence and historical records remain. |
| Preserve earlier merges | December UC025 → UC024 and December UC040 → UC038 | Offer and revision belong to application review. Print, CSV and Excel belong to the report. These two reductions already occurred before V2. |
| Add | UC039 Archive Room, with Restore Room as an alternative | Archival preserves identity and dependencies. Deletion is permanent. The listing lifecycle already separates equivalent goals in UC013 and UC014. |

**Why the projection changed.** Subtracting the three retired cases from 38 leaves 35. The [landlord inventory](../resources/views/landlord/properties.blade.php#L1021) presents separate archive and permanent deletion confirmations and a later restore action. The [room controller](../app/Http/Controllers/RoomManagementController.php#L217) exposes three operations. The UI directs rooms with history to archival. The server checks removal blockers and refuses permanent deletion of archived or dependent rooms. [RoomLifecycleTest](../tests/Feature/RoomLifecycleTest.php) exercises these distinct outcomes. This justifies the additional goal. If the owner prefers **35**, replace UC017 Delete Room with **Remove Room**, specify archive, restore and permanent deletion as distinct flows, and omit UC039. That alternative is less consistent with the listing lifecycle.

## Proposed catalog

S = Student, L = Landlord, A = URHP Admin. A star marks recipients of supporting behavior. Letters indicate the business participants proposed for the diagram. Guest viewing is part of discovery. The application, scheduler and UC identifiers are never stick figures.

| ID | Name | Role | Decision from V2 | Frozen scope |
| --- | --- | --- | --- | --- |
| UC001 | Register Account | SL | Retain | Register by landlord email or Google. Complete student gender or landlord onboarding as applicable. |
| UC002 | Send Verification Code | L* | Retain | Send the six-digit landlord OTP on initial registration, resend or email correction. Code entry stays in UC001. |
| UC003 | Send Notification | SLA* | Retain | Dispatch event-specific alerts. Recipient and delivery rules appear below. |
| UC004 | View Profile | SLA | Retain | Inspect account details. |
| UC005 | Edit Profile | SLA | Retain | Edit permitted fields, avatar, password and supported email preferences. Protect pending and verified names. |
| UC006 | View Notifications | SLA | Retain | Read the personal feed and mark one or all items read. |
| UC007 | Submit e-KYC | L | Retain | Submit MyKad and selfie for automated checking. Request manual review when needed. |
| UC008 | Review e-KYC | A | Retain | Inspect restricted evidence for pending manual requests. Approve or reject and purge evidence. |
| UC009 | Browse Listings | S | Retain | Browse, filter and compare discoverable listings and active room counts. Guests share public browsing. Private evidence is excluded. |
| UC010 | Create Listing | L | Retain | Submit a listing with a recent electricity or water bill, authority declaration, rental terms and media for review. |
| UC011 | View Listings | L | Retain | Inspect portfolio, listing states, own evidence and room inventory, including archived rooms. |
| UC012 | Update Listing | L | Retain | Edit or resubmit. Location or bill changes require new evidence and review. Active tenancies and open applications block those changes. |
| UC013 | Archive Listing | L | Retain | Archive a listing to remove it from discovery. Restore the same record through the alternative flow. |
| UC014 | Delete Listing | L | Retain | Permanently delete an eligible listing. Protected history or dependencies cause archival instead. |
| UC015 | Add Room | L | Retain | Add a room or generate initial rooms only when no room records exist. |
| UC016 | Update Room | L | Retain | Edit room name or capacity individually or in bulk. Respect occupancy, archival and private commitments. |
| UC017 | Delete Room | L | Retain | Permanently delete an eligible unused room. Block archived rooms, history, occupants and unresolved applications. |
| UC019 | End Tenancy | LA | Rename | End occupancy early with a confirmed reason or conclude after the inclusive last date. Preserve evidence, release capacity and refresh eligibility. |
| UC020 | Update Lifestyle Preferences | S | Retain | Save lifestyle answers and priority weights together. Link accommodation to the active tenancy. |
| UC021 | View Housemates | S | Retain | View eligible hosts or searchers ranked by bilateral weighted compatibility and partial similarity. Exclude unavailable hosts. |
| UC022 | Apply Rental | S | Retain | Apply for a room, occupancy mode, check-in and offered duration. Enforce eligibility and duplicate checks. |
| UC023 | Withdraw Application | S | Retain | Withdraw before receipt submission while the application remains cancellable. |
| UC024 | Review Application | L | Retain | Inspect an application, decline it or issue and revise an offer. Preserve earlier versions and clear superseded consent. |
| UC025 | Sign Agreement | S | Retain | Read and accept the current agreement. A valid zero-deposit signature can activate occupancy immediately. |
| UC026 | Submit Deposit | S | Retain | Upload or resubmit private receipt evidence for a signed positive-deposit offer. |
| UC027 | Verify Deposit | L | Retain | Verify a submitted receipt to place the student or return it for correction. Recheck availability and one active tenancy. |
| UC028 | View Accommodation | S | Retain | View application progress, accommodation, housemates, agreement, approved periods and authorized receipt history. |
| UC031 | Send Message | SLA | Retain | Open conversations, read and send messages, attachments and contextual inquiries. |
| UC032 | Report Landlord | S | Retain | Submit a confidential incident report with optional evidence linked to the correct landlord. |
| UC033 | View Complaints | S | Retain | Inspect personal reports, status and authorized evidence. |
| UC034 | Review Complaint | A | Retain | Inspect the complaint queue, evidence and history. Update, resolve, dismiss or reopen a complaint. |
| UC035 | Verify Listing | A | Retain | Inspect pending and existing listings. Check the bill and declaration manually. Approve current evidence or reject with a reason. |
| UC036 | View Landlords | A | Retain | Search and inspect landlord records and statuses. |
| UC037 | Update Landlord Status | A | Retain | Suspend or reinstate a landlord with a reason. Suspension can resolve a linked complaint. |
| UC038 | View Report | A | Retain | View, print and export governance results. Current month by default or explicit all-time scope. Status is current for the selected cohort. |
| UC039 | Archive Room | L | Add | Archive an eligible room while retaining its identity and history. Restore the same record without recreating tenancies or applications. |

## Actor associations

Each row gives the complete proposed set of initiated goals. Shared associations repeat across actors. UC002 and UC003 are traced by invocation and recipient, with no independent initiation. If the existing two-panel presentation is preserved, two appearances of UC003 give **37 ellipses for 36 IDs**.

| Actor | Initiated goals |
| --- | --- |
| Student (15) | UC001, UC004, UC005, UC006, UC009, UC020, UC021, UC022, UC023, UC025, UC026, UC028, UC031, UC032, UC033 |
| Landlord (18) | UC001, UC004, UC005, UC006, UC007, UC010, UC011, UC012, UC013, UC014, UC015, UC016, UC017, UC019, UC024, UC027, UC031, UC039 |
| URHP Admin (11) | UC004, UC005, UC006, UC008, UC019, UC031, UC034, UC035, UC036, UC037, UC038 |

**Administrative boundaries.** Add the UC019 association for URHP Admin because [TenancyConclusionService](../app/Services/TenancyConclusionService.php) explicitly permits a manual administrative decision and the conclusion suite exercises it. Keep UC019 under Landlord as well. An automatic expiry has no initiating human. Preserve the existing V2 business actors elsewhere. Document authorized administrative overrides for property edits, archival, deletion, room operations and application decisions in preconditions and alternatives. A shared middleware group alone does not establish another actor goal. The master listing directory belongs to UC035, the moderation queue to UC034 and the student's own complaint history to UC033.

## Supporting relationships

Use the established faculty convention of a directed `<<include>>` from the invoking flow to its required support. For a conditional invocation, attach the stated condition to the calling step and preserve it in the specification and diagram notes. The inclusion applies only when that step runs. Counting logical sources independently of shared connectors gives **one OTP source and 15 notification sources**. No new `<<extend>>` or generalization is proposed.

| Source | Target | Required invocation point | Recipient | Channel |
| --- | --- | --- | --- | --- |
| UC001 | UC002 | Landlord email registration, resend or corrected address. Google registration bypasses the OTP step. | L | OTP email |
| UC007 | UC003 | Manual review submission only | A | In-app and email |
| UC008 | UC003 | Manual approval or rejection | L | In-app and email |
| UC010 | UC003 | Successful listing submission | L, A | In-app and preference-based email |
| UC012 | UC003 | New evidence returns a listing to review, including rejected listing resubmission | L, A | In-app and preference-based email |
| UC022 | UC003 | New application saved | L | In-app and preference-based email |
| UC023 | UC003 | Eligible withdrawal saved | L | In-app and preference-based email |
| UC024 | UC003 | Issue or revise terms, or explicitly decline | S | In-app and preference-based email |
| UC025 | UC003 | Accepted signature alerts the landlord. Successful zero-deposit placement also alerts the student. | L, plus S on placement | In-app and preference-based email |
| UC026 | UC003 | Receipt submitted or resubmitted | L | In-app and preference-based email |
| UC027 | UC003 | Deposit verified and placement completed, or receipt returned for correction | S | In-app and preference-based email |
| UC031 | UC003 | A message or housemate inquiry is sent to the other participant | Recipient by conversation | In-app and preference-based email |
| UC032 | UC003 | Complaint submitted | A | In-app only |
| UC034 | UC003 | **New link.** Actual status change, including reopening. Editing notes alone does not trigger it. | Student reporter | In-app only |
| UC035 | UC003 | Listing approved or rejected | L | In-app and preference-based email |
| UC037 | UC003 | **New link.** A suspension resolves a linked complaint whose prior status was not resolved. Ordinary suspension and reinstatement do not trigger this alert. | Student reporter | In-app only |

Remove V2 UC029 and UC030 notification links. UC018 had no notification link. Preserve all other V2 support sources. [Complaint status handling](../app/Http/Controllers/LandlordReportController.php#L261) and [linked suspension](../app/Http/Controllers/PropertyController.php#L854) use [ReportStatusChanged](../app/Notifications/ReportStatusChanged.php) for the reporter. [Application expiry](../app/Models/RentalApplication.php#L157) dispatches to both parties when a stale pre-payment record is processed. Document this event under UC003 without attaching notification arrows to every page that checks for expiry. Automatic rejection of competing applications during placement is a bulk update without individual dispatch. No tenancy-end alert or monthly reminder is inferred. Dispatch evidence cannot establish delivery.

## Workflow dependencies and exceptions

These are ordering rules and alternative outcomes for later specifications. Do not draw them as unconditional use case inclusions.

1. **Account and listing.** UC001 covers first-time onboarding. UC007 may lead to a separate admin review in UC008. Identity verification permits listing submission but does not prove authority to advertise. UC010 or evidence resubmission in UC012 leads to UC035. Unapproved or archived listings and suspended landlords are excluded from discovery. The bill is private. Access is limited to the owner, URHP Admin and active tenants through the protected endpoint.
2. **Inventory.** UC011 displays inventory. UC015 creates or generates it. UC016 protects private commitments. An active occupant or unresolved application blocks room removal. UC039 can restore the original record. UC017 can permanently remove an unused record. Deletion of a parent listing must preserve archived-room and tenancy history.
3. **Application.** UC009 or UC021 can lead to UC022. UC024 offers, revises or declines. An offer is distinct from final approval. UC025 requires consent to the current version. A positive deposit leads to UC026 then UC027. Returned evidence loops to UC026. A zero deposit bypasses both. Both successful paths recheck eligibility and capacity, create one active tenancy and expose the result in UC028. Preserve the agreed amount, shares, dates and historical receipts. The legacy approval endpoint shares the verification guards.
4. **Time and termination.** UC023 is available while pending, offered or awaiting a deposit. Pending applications have 72 hours. Offers and awaiting-deposit states have 48 hours each. Submitted proof does not auto-expire. The 48-hour verification threshold flags delay. UC019 runs manually or through the scheduled command at 00:05 Kuala Lumpur time after the inclusive last day. Settlement remains external. Replacement starts with a new application. UC020 and UC021 use the resulting active occupancy.
5. **Complaints and governance.** UC032 creates the record, UC033 displays the reporter's record, UC034 reviews it and UC037 may record a linked suspension. A complaint is not required for every account action. UC038 filters by creation or submission period and shows current status. It does not reconstruct historical month-end state.

## Implementation and verification index

[Web routes](../routes/web.php) · [Authentication routes](../routes/auth.php) · [Schedule](../routes/console.php) · [Controllers](../app/Http/Controllers) · [Feature tests](../tests/Feature)

Route names are representative entry points. Controller references omit the Controller suffix. The service, notification classes and command retain their own names. Test references omit the Test suffix. They identify relevant evidence, not exhaustive coverage. Inspection entries are source checks only. The numbered support cases each require a description, AD and SSD in later rounds.

| ID | Routes or event | Implementation | Evidence |
| --- | --- | --- | --- |
| UC001 | register, auth.google.callback, otp.verify | Auth/RegisteredUser.store, Auth/GoogleAuth.callback, Auth/StudentOnboarding.save | Registration, GoogleAuthOnboarding |
| UC002 | otp.resend, otp.change_email.save | Auth/RegisteredUser.resendOtp, Auth/RegisteredUser.updateVerificationEmail | Registration, SecurityHardening |
| UC003 | Internal dispatch | RoomApplicationNotification, ReportStatusChanged | QueuedNotifications, RentLedger |
| UC004 | profile.edit | Profile.edit | Profile |
| UC005 | profile.update, profile.avatar.update, password.update, notifications.updatePreferences | Profile.update, Profile.updateAvatar, Auth/Password.update, Notification.updatePreferences | Profile, PasswordUpdate, SecurityHardening |
| UC006 | notifications.feed, notifications.markAsRead, notifications.markAllRead | Notification.feed, Notification.markAsRead, Notification.markAllRead | Inspect feed ownership |
| UC007 | landlord.ekyc.verify, landlord.ekyc.manual | IdentityVerification.verify, IdentityVerification.requestManualReview | SecurityHardening |
| UC008 | admin.landlords.kyc_evidence, admin.landlords.kyc_approve, admin.landlords.kyc_reject | IdentityVerification.adminEvidence, IdentityVerification.adminApproveManual, IdentityVerification.adminRejectManual | SecurityHardening |
| UC009 | properties.directory, student.directory | Property.directory | GenderLocking, RoomLifecycle |
| UC010 | landlord.properties.store | Property.store | SecurityHardening |
| UC011 | landlord.properties, properties.verification_document | Property.index, Property.viewVerificationDocument | RoomLifecycle, SecurityHardening |
| UC012 | landlord.properties.update, landlord.properties.resubmit | Property.update, Property.resubmit | PropertyLifecycle, GenderLocking |
| UC013 | landlord.properties.archive, landlord.properties.restore | Property.archive, Property.restore | PropertyLifecycle |
| UC014 | landlord.properties.destroy | Property.destroy | RoomLifecycle |
| UC015 | rooms.store, rooms.auto_generate | RoomManagement.storeRoom, RoomManagement.autoGenerateRooms | RoomLifecycle |
| UC016 | rooms.update, rooms.update_capacities | RoomManagement.updateRoom, RoomManagement.updateRoomCapacities | RoomLifecycle |
| UC017 | rooms.destroy | RoomManagement.destroyRoom | RoomLifecycle |
| UC019 | rooms.remove_tenant, tenancies:conclude-expired | RoomManagement.removeTenant, TenancyConclusionService.concludeManually | TenancyConclusion |
| UC020 | housemates.store | LifestyleProfile.storeOrUpdate | Inspect preference validation |
| UC021 | housemates.index | LifestyleProfile.index, LifestyleProfile.calculateCompatibilityScores | HousemateMatching, TenancyConclusion, RoomLifecycle |
| UC022 | rental.applications.store | RentalApplication.store | RentalApplicationExpiryAndWithdraw, TenancyTermAndGovernance |
| UC023 | rental.applications.withdraw | RentalApplication.withdraw | RentalApplicationExpiryAndWithdraw |
| UC024 | landlord.applications, rental.applications.offer, rental.applications.reject | Property.applications, RentalApplication.offerContract, RentalApplication.reject | RentLedger, Strict3NFRegression |
| UC025 | rental.applications.contract, rental.applications.sign | RentalApplication.viewContract, RentalApplication.signAgreement | RentLedger |
| UC026 | rental.applications.submit_deposit | RentalApplication.submitDeposit | RentLedger, RentalApplicationExpiryAndWithdraw |
| UC027 | rental.applications.verify_deposit, rental.applications.reject_deposit | RentalApplication.verifyDeposit, RentalApplication.rejectDeposit | RentLedger, Strict3NFRegression |
| UC028 | student.accommodation, rental.applications.deposit_receipt | StudentAccommodation.index, RentalApplication.viewDepositReceipt | RentLedger, TenancyConclusion |
| UC031 | chat.start, chat.show, chat.send, chat.attachment | Chat.startOrOpen, Chat.index, Chat.sendMessage, Chat.viewAttachment | PreSddAuditFixes, RentLedger |
| UC032 | landlord-reports.store | LandlordReport.store | LandlordReportNotification |
| UC033 | landlord-reports.index, landlord-reports.show, landlord-reports.evidence.download | LandlordReport.index, LandlordReport.show, LandlordReport.downloadEvidence | Inspect reporter access |
| UC034 | admin.landlord-reports.index, admin.landlord-reports.show, admin.landlord-reports.status | LandlordReport.adminIndex, LandlordReport.adminShow, LandlordReport.updateStatus | LandlordReportNotification |
| UC035 | admin.properties, admin.properties.all, admin.properties.approve, admin.properties.reject | Property.adminIndex, Property.adminAllProperties, Property.approve, Property.reject | PropertyLifecycle, RentLedger |
| UC036 | admin.landlords | Property.adminLandlords | PortalHeaders |
| UC037 | admin.landlords.suspend, admin.landlords.reinstate | Property.adminSuspendLandlord, Property.adminReinstateLandlord | TenancyTermAndGovernance |
| UC038 | admin.reports, admin.export.csv, admin.export.excel | Property.adminGovernanceReport, Property.adminExportCsv, Property.adminExportExcel | SecurityHardening |
| UC039 | rooms.archive, rooms.restore | RoomManagement.archiveRoom, RoomManagement.restoreRoom | RoomLifecycle, RentLedger |

## December 40-case catalog to V2 and proposed V3

Read each ID in its own column. A shift preserves the goal under a different ID. The V2 title change from Verify Rent to Update Rent Status was historical. That entire goal is now retired.

| December ID and title | V2 ID and title | Proposed V3 | Disposition |
| --- | --- | --- | --- |
| UC001 Register Account | UC001 Register Account | UC001 Register Account | Retain |
| UC002 Send Verification Code | UC002 Send Verification Code | UC002 Send Verification Code | Retain |
| UC003 Send Notification | UC003 Send Notification | UC003 Send Notification | Retain |
| UC004 View Profile | UC004 View Profile | UC004 View Profile | Retain |
| UC005 Edit Profile | UC005 Edit Profile | UC005 Edit Profile | Retain |
| UC006 View Notifications | UC006 View Notifications | UC006 View Notifications | Retain |
| UC007 Submit e-KYC | UC007 Submit e-KYC | UC007 Submit e-KYC | Retain |
| UC008 Review e-KYC | UC008 Review e-KYC | UC008 Review e-KYC | Retain |
| UC009 Browse Listings | UC009 Browse Listings | UC009 Browse Listings | Retain |
| UC010 Create Listing | UC010 Create Listing | UC010 Create Listing | Retain |
| UC011 View Listings | UC011 View Listings | UC011 View Listings | Retain |
| UC012 Update Listing | UC012 Update Listing | UC012 Update Listing | Retain |
| UC013 Archive Listing | UC013 Archive Listing | UC013 Archive Listing | Retain |
| UC014 Delete Listing | UC014 Delete Listing | UC014 Delete Listing | Retain |
| UC015 Add Room | UC015 Add Room | UC015 Add Room | Retain |
| UC016 Update Room | UC016 Update Room | UC016 Update Room | Retain |
| UC017 Delete Room | UC017 Delete Room | UC017 Delete Room | Retain |
| UC018 Assign Tenant | UC018 Assign Tenant | — | Retire |
| UC019 Remove Tenant | UC019 Remove Tenant | UC019 End Tenancy | Rename |
| UC020 Update Lifestyle Preferences | UC020 Update Lifestyle Preferences | UC020 Update Lifestyle Preferences | Retain |
| UC021 View Housemates | UC021 View Housemates | UC021 View Housemates | Retain |
| UC022 Apply Rental | UC022 Apply Rental | UC022 Apply Rental | Retain |
| UC023 Withdraw Application | UC023 Withdraw Application | UC023 Withdraw Application | Retain |
| UC024 Review Application | UC024 Review Application | UC024 Review Application | Retain |
| UC025 Offer Contract | UC024 Review Application | UC024 Review Application | Merge into review |
| UC026 Sign Agreement | UC025 Sign Agreement | UC025 Sign Agreement | Retain |
| UC027 Submit Deposit | UC026 Submit Deposit | UC026 Submit Deposit | Retain |
| UC028 Verify Deposit | UC027 Verify Deposit | UC027 Verify Deposit | Retain |
| UC029 View Accommodation | UC028 View Accommodation | UC028 View Accommodation | Retain |
| UC030 Submit Rent | UC029 Submit Rent | — | Retire |
| UC031 Verify Rent | UC030 Update Rent Status | — | Retire |
| UC032 Send Message | UC031 Send Message | UC031 Send Message | Retain |
| UC033 Report Landlord | UC032 Report Landlord | UC032 Report Landlord | Retain |
| UC034 View Complaints | UC033 View Complaints | UC033 View Complaints | Retain |
| UC035 Review Complaint | UC034 Review Complaint | UC034 Review Complaint | Retain |
| UC036 Verify Listing | UC035 Verify Listing | UC035 Verify Listing | Retain |
| UC037 View Landlords | UC036 View Landlords | UC036 View Landlords | Retain |
| UC038 Update Landlord Status | UC037 Update Landlord Status | UC037 Update Landlord Status | Retain |
| UC039 View Report | UC038 View Report | UC038 View Report | Retain |
| UC040 Export Report | UC038 View Report | UC038 View Report | Merge into report |

UC039 Archive Room is an addition after V2. Neither the former December UC039 nor legacy UC012.3 denotes this behavior.

## Legacy SRS §3.2 to proposed V3

This table covers all 27 parent IDs and 13 child IDs. A parent can span several distinct goals. A retired case has no active target. The first column is the historical SRS namespace only.

| SRS ID and title | Proposed V3 IDs | Treatment |
| --- | --- | --- |
| UC001 Register Account | UC001 | Retain registration and onboarding |
| UC002 Send Verification Code | UC002 | Retain OTP dispatch |
| UC003 View Profile | UC004 | Retain profile viewing |
| UC004 Update Profile | UC005 | Rename and combine permitted account edits |
| UC005 Verify Landlord | UC007, UC008 | Split automated submission and manual review responsibilities |
| UC006 Create Listing | UC010 | Retain with current bill and declaration rules |
| UC007 View Listings | UC009, UC011, UC035 | Split public discovery, owner portfolio and URHP listing review |
| UC008 Update Listing | UC012 | Retain and include evidence changes |
| UC009 Archive Listing | UC013 | Retain with restoration as an alternative |
| UC010 Resubmit Listing | UC012 | Merge rejected listing resubmission into update |
| UC011 Verify Listing | UC035 | Retain with manual evidence review |
| UC012 Maintain Room Inventory | UC011, UC015, UC016, UC017, UC019, UC039 | Replace inventory umbrella with explicit operations and viewing |
| UC012.1 Create Room | UC015 | Rename and include initial generation |
| UC012.2 View Rooms | UC011 | Fold room visibility into the portfolio |
| UC012.3 Assign Tenant | — | Retire manual assignment. Placement is a result of UC025 or UC027 |
| UC012.4 Remove Tenant | UC019 | Rename and extend the flow to preserve concluded tenancies |
| UC013 Apply Rental | UC022 | Retain with current eligibility and private occupancy |
| UC014 Review Application | UC024 | Retain with offer, revision and decline alternatives |
| UC015 Accept Agreement | UC025 | Rename and require current-version consent |
| UC016 Submit Deposit Receipt | UC026 | Shorten title and retain receipt submission and retry |
| UC017 Verify Deposit | UC027 | Retain for positive deposits only |
| UC018 View Accommodation | UC028 | Retain and distinguish active and concluded periods |
| UC019 Submit Rent Receipt | — | Retire monthly receipt submission |
| UC020 Manage Rent Ledger | — | Retire monthly ledger umbrella |
| UC020.1 View Rent Ledger | — | Retire ledger viewing |
| UC020.2 Verify Rent Receipt | — | Retire monthly receipt verification |
| UC020.3 Record Rent Payment | — | Retire manual monthly marking |
| UC020.4 Revert Payment Status | — | Retire payment reversal |
| UC021 Set Lifestyle Preferences | UC020 | Combine preference values with priorities |
| UC022 Update Matching Priorities | UC020 | Merge weighting into the same save operation |
| UC023 View Compatible Housemates | UC021 | Shorten title and preserve bilateral scoring |
| UC024 Send Message | UC031 | Retain with reading, attachments and inquiry contexts |
| UC025 Manage Notifications | UC005, UC006 | Split preferences from reading alerts |
| UC025.1 View Notifications | UC006 | Retain feed and read state |
| UC025.2 Manage Preferences | UC005 | Merge preference editing into profile |
| UC026 Manage Landlord Accounts | UC036, UC037 | Split landlord directory from status decisions |
| UC026.1 View Landlord Directory | UC036 | Rename and retain search and inspection |
| UC026.2 Suspend Landlord | UC037 | Merge suspension into account status decisions |
| UC026.3 Activate Landlord | UC037 | Merge reinstatement as the alternative decision |
| UC027 Report Landlord | UC032 | Retain submission. Separately trace reporter views and moderation under UC033 and UC034 |

### Boundaries for the next revision

- Keep explicit goals first distinguished after the legacy SRS, including UC003 dispatch, UC014 permanent listing deletion, UC016 room editing, UC017 permanent room deletion, UC023 withdrawal, UC033 personal complaint history, UC034 moderation and UC038 reporting. UC039 is proposed for the current reversible room action.
- Keep login, logout, password recovery, dashboard navigation, polling, development helpers, algorithm internals and background scheduling outside the numbered goals. Avatar and email preferences remain within UC005. Authorized agreement and receipt views remain with the corresponding application and accommodation flows.
- After approval, prepare a separate diagram revision and catalog under DOC-R2. Preserve the original and V2 artifacts. Trace both supporting cases across the subsequent Pyxis specifications and child-level diagrams. Follow the [project standards](../.agents/rules/srs-sdd-standards.md). The website freeze and deployment hold remain unchanged.
