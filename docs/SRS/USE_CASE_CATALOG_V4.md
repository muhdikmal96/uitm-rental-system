# Use Case Catalog V4

**Rental Accommodation and Housemate Matching System for UiTM Jasin**

**DOC-R5B · 15 December 2026 · Prepared for owner review**

The owner approved the DOC-R5A scope and the WEB-R9A website corrections. This catalog defines **41 use cases**, comprising **39 directly initiated goals** and **two supporting cases**. The three actors have **54 associations**. The catalog specifies **17 logical inclusions**, no extensions and no generalizations.

## Revision history

V4 retains all 36 identifiers and 44 actor associations in the [V3 catalog](USE_CASE_CATALOG_V3.md). UC028 becomes **View Applications and Accommodation**. UC040–UC044 add five goals and ten associations. UC018 Assign Tenant, UC029 Submit Rent and UC030 Update Rent Status remain retired and reserved. The [earlier migration tables](../DOC-R1_USE_CASE_PROPOSAL.md#december-40-case-catalog-to-v2-and-proposed-v3) distinguish historical numbering. In particular, the former export goal remains part of UC038. UC040 now identifies Reset Password.

## Use cases

S = Student, L = Landlord, A = URHP Admin. An asterisk identifies recipients of supporting behavior. The remaining role codes identify initiators. Public browsing belongs to UC009. Guest access introduces no fourth actor. Login and logout remain outside the catalog.

| ID | Name | Role | Decision from V3 | Scope |
| --- | --- | --- | --- | --- |
| UC001 | Register Account | SL | Retain | Register by landlord email or Google. Complete student gender or landlord onboarding as applicable. |
| UC002 | Send Verification Code | L* | Retain | Send the six-digit landlord OTP on initial registration, resend or email correction. Code entry stays in UC001. |
| UC003 | Send Notification | SLA* | Retain | Dispatch event-specific alerts. Recipient and delivery rules appear below. |
| UC004 | View Profile | SLA | Retain | Inspect account details. |
| UC005 | Edit Profile | SLA | Retain | Edit permitted personal fields. Select and preview a picture in edit mode. Save with the profile or cancel without changing the saved picture. Preserve it after validation failure and later Google sign-in. Protect pending and verified names. |
| UC006 | View Notifications | SLA | Retain | Read the personal feed, mark one or all notifications as read and follow a permitted destination. Use the dashboard when a destination is missing or unsafe. |
| UC007 | Submit e-KYC | L | Retain | Submit MyKad and selfie for automated checking. Request manual review when needed. |
| UC008 | Review e-KYC | A | Retain | Inspect restricted evidence for pending manual requests. Approve or reject and purge evidence. |
| UC009 | Browse Listings | S | Retain | Search and filter public listings. Sort by distance, room price or vacancies. Compare active rooms, inspect photos and available video, and open map directions or an address search. Guests share public browsing. Private evidence is excluded. |
| UC010 | Create Listing | L | Retain | Specify the location, rental terms and photos, with an optional video. Submit the listing for review with a recent electricity or water bill and a declaration of authority to advertise. |
| UC011 | View Listings | L | Retain | Switch between list and grid views. Inspect the photo gallery, listing status, private evidence for owned listings and room inventory, including archived rooms. |
| UC012 | Update Listing | L | Retain | Edit listing details, manage photos or resubmit a rejected listing. Location or bill changes require new evidence and review. Active tenancies and open applications block those changes. |
| UC013 | Archive Listing | L | Retain | Archive a listing to remove it from discovery. Restore the same record through the alternative flow. |
| UC014 | Delete Listing | L | Retain | Permanently delete an eligible listing. Protected history or dependencies cause archival instead. |
| UC015 | Add Room | L | Retain | Add a room or generate initial rooms only when no room records exist. |
| UC016 | Update Room | L | Retain | Edit the name and capacity of an active room. Reject blank names. Bulk edits change capacity only. Respect occupancy and private commitments and preserve application and tenancy history. |
| UC017 | Delete Room | L | Retain | Permanently delete an eligible unused room. Block archived rooms, history, occupants and unresolved applications. |
| UC019 | End Tenancy | LA | Retain | Confirm the tenant and room and provide a reason to end an active tenancy manually. Scheduled expiry follows the inclusive last day. Preserve history, release capacity and refresh matching eligibility. |
| UC020 | Update Lifestyle Preferences | S | Retain | Save lifestyle answers and priority weights together. Reset all weights to equal values when needed. Link accommodation to the active tenancy. |
| UC021 | View Housemates | S | Retain | Compare eligible hosts or searchers ranked by bilateral weighted compatibility and partial similarity. Inspect lifestyle comparisons and available rooms. Start a chat, invite a candidate or apply for a room when eligible. Exclude unavailable hosts. |
| UC022 | Apply Rental | S | Retain | Apply for a room, occupancy mode, check-in and offered duration. Enforce eligibility and duplicate checks. |
| UC023 | Withdraw Application | S | Retain | Withdraw a cancellable application before receipt submission. The student may supply a reason. |
| UC024 | Review Application | L | Retain | Review the application and payment details. Decline or issue an offer with rent, occupancy, deposit, payment instructions and terms. Retain earlier versions and clear prior consent when revising the offer. |
| UC025 | Sign Agreement | S | Retain | Review the current offer through UC043 before giving electronic consent. Reject superseded versions. An eligible zero-deposit signature can activate occupancy immediately. |
| UC026 | Submit Deposit | S | Retain | Upload or resubmit private receipt evidence for a signed positive-deposit offer. |
| UC027 | Verify Deposit | L | Retain | Verify submitted proof and recheck availability and the single active tenancy rule before placement. Alternatively, return the receipt with a reason and allow 48 hours for correction. |
| UC028 | View Applications and Accommodation | S | Rename | Track applications, deadlines and decisions. Review active accommodation, housemates, approved periods, tenancy history and authorized receipts. Active tenants can open proof of their tenancy address. Open available agreements through UC043. |
| UC031 | Send Message | SLA | Retain | Open a conversation, read its history and send messages or contextual inquiries. Preview attachments and retry failed sends. |
| UC032 | Report Landlord | S | Retain | Submit a confidential incident report with optional evidence linked to the correct landlord. |
| UC033 | View Complaints | S | Retain | View personal complaints, their status and authorized evidence. Access is limited to the reporting student. |
| UC034 | Review Complaint | A | Retain | Filter the complaint queue by status, category or landlord. Review evidence and history. Update, resolve, dismiss or reopen a complaint. |
| UC035 | Verify Listing | A | Retain | Review the current listing submission, utility bill and declaration. Approve the current evidence or reject the listing with a reason. |
| UC036 | View Landlords | A | Retain | Search and inspect landlord records and statuses. |
| UC037 | Update Landlord Status | A | Retain | Enter a reason for suspension, which may resolve a linked complaint. Confirm reinstatement to restore access. The form supplies the required audit reason, “Administrative compliance review passed.” |
| UC038 | View Report | A | Retain | View and print governance results or export CSV and Excel files. Default to the current month or select a period or all time. Show current status for the selected cohort. |
| UC039 | Archive Room | L | Retain | Archive an eligible room while retaining its identity and history. Restore the same record without recreating tenancies or applications. |
| UC040 | Reset Password | LA | Add | Request a reset link for an eligible local account. Return the same request acknowledgement for eligible, ineligible and unknown addresses. Confirm the new password with a valid, unused link. Reject invalid, expired or reused tokens. |
| UC041 | Change Password | LA | Add | While signed in, provide the current local password and confirm a new password. Only eligible landlords and administrators may change it. |
| UC042 | Manage Notification Preferences | SLA | Add | Review and save the email preferences available to the current role. Preserve other settings. These choices govern optional email delivery. |
| UC043 | View Tenancy Agreement | SL | Add | View a generated preview before issue or the stored terms of an issued or signed agreement. Review available historical records. Print the agreement or choose Save as PDF. Viewing alone never records consent. |
| UC044 | View Properties | A | Add | Search and filter the administrative property directory. Open View Details to inspect the property, landlord, restricted evidence, rooms and active tenancies. An administrator may initiate UC019 from an active tenancy. |

## Actor associations

Each row lists the goals the actor initiates. A shared goal contributes one association per initiator. UC002 and UC003 have no direct initiator. UC043 can be opened independently and is also required during UC025.

| Actor | Initiated goals |
| --- | --- |
| Student (17) | UC001, UC004, UC005, UC006, UC009, UC020, UC021, UC022, UC023, UC025, UC026, UC028, UC031, UC032, UC033, UC042, UC043 |
| Landlord (22) | UC001, UC004, UC005, UC006, UC007, UC010, UC011, UC012, UC013, UC014, UC015, UC016, UC017, UC019, UC024, UC027, UC031, UC039, UC040, UC041, UC042, UC043 |
| URHP Admin (15) | UC004, UC005, UC006, UC008, UC019, UC031, UC034, UC035, UC036, UC037, UC038, UC040, UC041, UC042, UC044 |

**Administrative boundaries.** Landlords initiate UC019 from their own room inventory. URHP Admin can initiate it from UC044. Scheduled expiry has no human initiator. UC035 covers verification decisions and UC044 covers the master directory. Administrative oversight of agreement records and authorized overrides for listing, room or application operations remain access conditions. They add no actor associations. UC033 covers personal complaint history. The landlord filter belongs to UC034.

## Supporting relationships

A directed `<<include>>` runs from the invoking use case to the required behavior. Each row counts once. Conditional steps invoke their target only when the stated event occurs. The 17 inclusions comprise one verification code source, 15 notification sources and one agreement presentation.

| Source | Target | Required invocation point | Recipient or viewer | Channel or presentation |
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
| UC034 | UC003 | Actual status change, including reopening. Editing notes alone does not trigger it. | Student reporter | In-app only |
| UC035 | UC003 | Listing approved or rejected | L | In-app and preference-based email |
| UC037 | UC003 | A suspension resolves a linked complaint whose prior status was not resolved. Ordinary suspension and reinstatement do not trigger this alert. | Student reporter | In-app only |
| UC025 | UC043 | Present the current issued agreement before the student accepts it. | S | Agreement view |

[Complaint status handling](../../app/Http/Controllers/LandlordReportController.php#L261) and [linked suspension](../../app/Http/Controllers/PropertyController.php#L859) use [ReportStatusChanged](../../app/Notifications/ReportStatusChanged.php) for the reporter. [Application expiry](../../app/Models/RentalApplication.php#L157) dispatches to both parties when a stale pre-payment record is processed. UC003 covers this event once, regardless of which page detects expiry. Automatic rejection of competing applications during placement is a bulk update without individual dispatch. No tenancy-end alert or monthly reminder is inferred. Dispatch evidence cannot establish delivery.

## Workflow dependencies and exceptions

The following sequence and access rules supplement the inclusions above.

1. **Account and listing.** UC001 covers first-time onboarding. UC007 may lead to a separate admin review in UC008. Identity verification permits listing submission but does not prove authority to advertise. UC010 or evidence resubmission in UC012 leads to UC035. Unapproved or archived listings and suspended landlords are excluded from discovery. The bill is private. Access is limited to the owner, URHP Admin and active tenants through the protected endpoint.
2. **Inventory.** UC011 displays inventory. UC015 creates or generates it. UC016 protects private commitments. An active occupant or unresolved application blocks room removal. UC039 can restore the original record. UC017 can permanently remove an unused record. Deletion of a parent listing must preserve archived-room and tenancy history.
3. **Application.** UC009 or UC021 can lead to UC022. UC024 offers, revises or declines. An offer is distinct from final approval. UC025 invokes UC043 before accepting consent to the current version. A preview cannot be signed. A positive deposit leads to UC026 then UC027. A returned receipt starts a fresh 48-hour correction period in UC026. A zero deposit bypasses both. Both successful paths recheck eligibility and capacity, create one active tenancy and expose the result in UC028. Preserve the agreed amount, shares, dates and historical receipts. The legacy approval endpoint shares the verification guards.
4. **Time and termination.** UC023 is available while pending, offered or awaiting a deposit. Pending applications have 72 hours. Offers and awaiting-deposit states have 48 hours each. Submitted proof does not auto-expire. The 48-hour verification threshold flags delay. UC019 runs manually or through the scheduled command at 00:05 Kuala Lumpur time after the inclusive last day. Settlement remains external. Replacement starts with a new application. UC020 and UC021 use the resulting active occupancy.
5. **Complaints and governance.** UC032 creates the record, UC033 displays the reporter's record, UC034 reviews it and UC037 may record a linked suspension. A complaint is not required for every account action. UC038 filters by creation or submission period and shows current status. It does not reconstruct historical month-end state.
6. **Credentials and profile.** UC040 and UC041 require a Landlord or URHP Admin account with a local password. Linking Google preserves that eligibility. Students and Google-only accounts manage credentials through Google. UC040 uses its own reset link without invoking UC002 or UC003. UC005 saves personal details and the selected picture together. UC041 and UC042 remain separate goals.
7. **Notification preferences.** UC042 offers chat email to all three roles. Students can configure application status and housemate requests. Landlords can configure rental applications and listing verification. URHP Admin can configure listing verification. In-app alerts and required messages retain their delivery rules.

## Implementation and verification index

[Web routes](../../routes/web.php) · [Authentication routes](../../routes/auth.php) · [Schedule](../../routes/console.php) · [Controllers](../../app/Http/Controllers) · [Feature tests](../../tests/Feature)

Route names are representative entry points. Controller references omit the Controller suffix. The service, notification classes and command retain their own names. Test references omit the Test suffix. They identify relevant evidence. Coverage varies by case. Inspection entries are source checks only. Each use case, including UC002 and UC003, requires a description, an activity diagram and a system sequence diagram in later rounds.

| ID | Routes or event | Implementation | Evidence |
| --- | --- | --- | --- |
| UC001 | register, auth.google.callback, otp.verify | Auth/RegisteredUser.store, Auth/GoogleAuth.callback, Auth/StudentOnboarding.save | Registration, GoogleAuthOnboarding |
| UC002 | otp.resend, otp.change_email.save | Auth/RegisteredUser.resendOtp, Auth/RegisteredUser.updateVerificationEmail | Registration, SecurityHardening |
| UC003 | Internal dispatch | RoomApplicationNotification, ReportStatusChanged | QueuedNotifications, RentLedger |
| UC004 | profile.edit | Profile.edit | Profile |
| UC005 | profile.update | Profile.update, Auth/GoogleAuth.callback | Profile, WebR9A |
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
| UC019 | rooms.remove_tenant, tenancies:conclude-expired | RoomManagement.removeTenant, TenancyConclusionService.concludeManually, TenancyConclusionService.concludeAutomatically | TenancyConclusion |
| UC020 | housemates.store | LifestyleProfile.storeOrUpdate | Inspect preference validation |
| UC021 | housemates.index | LifestyleProfile.index, LifestyleProfile.calculateCompatibilityScores | HousemateMatching, TenancyConclusion, RoomLifecycle |
| UC022 | rental.applications.store | RentalApplication.store | RentalApplicationExpiryAndWithdraw, TenancyTermAndGovernance |
| UC023 | rental.applications.withdraw | RentalApplication.withdraw | RentalApplicationExpiryAndWithdraw |
| UC024 | landlord.applications, rental.applications.offer, rental.applications.reject | Property.applications, RentalApplication.offerContract, RentalApplication.reject | RentLedger, Strict3NFRegression |
| UC025 | rental.applications.sign | RentalApplication.signAgreement | RentLedger |
| UC026 | rental.applications.submit_deposit | RentalApplication.submitDeposit | RentLedger, RentalApplicationExpiryAndWithdraw |
| UC027 | rental.applications.verify_deposit, rental.applications.reject_deposit | RentalApplication.verifyDeposit, RentalApplication.rejectDeposit | RentLedger, Strict3NFRegression |
| UC028 | student.accommodation, rental.applications.deposit_receipt, properties.verification_document | StudentAccommodation.index, RentalApplication.viewDepositReceipt, Property.viewVerificationDocument | RentLedger, TenancyConclusion |
| UC031 | chat.start, chat.show, chat.send, chat.attachment | Chat.startOrOpen, Chat.index, Chat.sendMessage, Chat.viewAttachment | PreSddAuditFixes, RentLedger |
| UC032 | landlord-reports.store | LandlordReport.store | LandlordReportNotification |
| UC033 | landlord-reports.index, landlord-reports.show, landlord-reports.evidence.download | LandlordReport.index, LandlordReport.show, LandlordReport.downloadEvidence | Inspect reporter access |
| UC034 | admin.landlord-reports.index, admin.landlord-reports.show, admin.landlord-reports.status | LandlordReport.adminIndex, LandlordReport.adminShow, LandlordReport.updateStatus | LandlordReportNotification |
| UC035 | admin.properties, admin.properties.approve, admin.properties.reject | Property.adminIndex, Property.approve, Property.reject | PropertyLifecycle, RentLedger |
| UC036 | admin.landlords | Property.adminLandlords | PortalHeaders |
| UC037 | admin.landlords.suspend, admin.landlords.reinstate | Property.adminSuspendLandlord, Property.adminReinstateLandlord | TenancyTermAndGovernance |
| UC038 | admin.reports, admin.export.csv, admin.export.excel | Property.adminGovernanceReport, Property.adminExportCsv, Property.adminExportExcel | SecurityHardening |
| UC039 | rooms.archive, rooms.restore | RoomManagement.archiveRoom, RoomManagement.restoreRoom | RoomLifecycle, RentLedger |
| UC040 | password.request, password.email, password.reset, password.store | Auth/PasswordResetLink.create, Auth/PasswordResetLink.store, Auth/NewPassword.create, Auth/NewPassword.store | PasswordReset, WebR9A |
| UC041 | password.update | Auth/Password.update | PasswordUpdate, WebR9A |
| UC042 | notifications.preferences, notifications.updatePreferences | Notification.preferences, Notification.updatePreferences | RentLedger, inspect role-specific controls |
| UC043 | rental.applications.contract | RentalApplication.viewContract | RentLedger, Strict3NFRegression, browser PDF checks |
| UC044 | admin.properties.all | Property.adminAllProperties | TenancyConclusion, RentLedger |
