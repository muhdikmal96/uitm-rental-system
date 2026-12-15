# Software Requirements Specification

**For**<br>
**Rental Accommodation and Housemate Matching System for UiTM Jasin**

**Student Name:** Muhammad Ikmal Bin Russli<br>
**Matriculation Number:** 2025121149<br>
**Supervisor Name:** En. Mohd Shukor Bin Abd Rahman<br>
**Version:** 1.3<br>
**Date:** 14 December 2026

---

# Contents {#contents}

- [Revisions](#revisions)
- [1 Introduction](#1-introduction)
  - [1.0 Document Purpose](#10-document-purpose)
  - [1.1 Product Scope](#11-product-scope)
  - [1.2 Intended Audience and Document Overview](#12-intended-audience-and-document-overview)
  - [1.3 Definitions, Acronyms and Abbreviations](#13-definitions-acronyms-and-abbreviations)
  - [1.4 Document Conventions](#14-document-conventions)
  - [1.5 References and Acknowledgments](#15-references-and-acknowledgments)
- [2 Overall Description](#2-overall-description)
  - [2.0 Product Perspective](#20-product-perspective)
  - [2.1 Product Functionality](#21-product-functionality)
  - [2.2 Users and Characteristics](#22-users-and-characteristics)
  - [2.3 Operating Environment](#23-operating-environment)
  - [2.4 Design and Implementation Constraints](#24-design-and-implementation-constraints)
  - [2.5 User Documentation](#25-user-documentation)
  - [2.6 Assumptions and Dependencies](#26-assumptions-and-dependencies)
- [3 System Features](#3-system-features)
  - [3.1 USE CASE DIAGRAM](#31-use-case-diagram)
  - [3.2 USE CASE DESCRIPTION](#32-use-case-description)
    - [3.2.1 UC001 Register Account](#321-uc001-register-account)
    - [3.2.2 UC002 Send Verification Code](#322-uc002-send-verification-code)
    - [3.2.3 UC003 Send Notification](#323-uc003-send-notification)
    - [3.2.4 UC004 View Profile](#324-uc004-view-profile)
    - [3.2.5 UC005 Edit Profile](#325-uc005-edit-profile)
    - [3.2.6 UC006 View Notifications](#326-uc006-view-notifications)
    - [3.2.7 UC007 Submit e-KYC](#327-uc007-submit-e-kyc)
    - [3.2.8 UC008 Review e-KYC](#328-uc008-review-e-kyc)
    - [3.2.9 UC009 Browse Listings](#329-uc009-browse-listings)
    - [3.2.10 UC010 Create Listing](#3210-uc010-create-listing)
    - [3.2.11 UC011 View Listings](#3211-uc011-view-listings)
    - [3.2.12 UC012 Update Listing](#3212-uc012-update-listing)
    - [3.2.13 UC013 Archive Listing](#3213-uc013-archive-listing)
    - [3.2.14 UC014 Delete Listing](#3214-uc014-delete-listing)
    - [3.2.15 UC015 Add Room](#3215-uc015-add-room)
    - [3.2.16 UC016 Update Room](#3216-uc016-update-room)
    - [3.2.17 UC017 Delete Room](#3217-uc017-delete-room)
    - [3.2.18 UC019 End Tenancy](#3218-uc019-end-tenancy)
    - [3.2.19 UC020 Update Lifestyle Preferences](#3219-uc020-update-lifestyle-preferences)
    - [3.2.20 UC021 View Housemates](#3220-uc021-view-housemates)
    - [3.2.21 UC022 Apply Rental](#3221-uc022-apply-rental)
    - [3.2.22 UC023 Withdraw Application](#3222-uc023-withdraw-application)
    - [3.2.23 UC024 Review Application](#3223-uc024-review-application)
    - [3.2.24 UC025 Sign Agreement](#3224-uc025-sign-agreement)
    - [3.2.25 UC026 Submit Deposit](#3225-uc026-submit-deposit)
    - [3.2.26 UC027 Verify Deposit](#3226-uc027-verify-deposit)
    - [3.2.27 UC028 View Accommodation](#3227-uc028-view-accommodation)
    - [3.2.28 UC031 Send Message](#3228-uc031-send-message)
    - [3.2.29 UC032 Report Landlord](#3229-uc032-report-landlord)
    - [3.2.30 UC033 View Complaints](#3230-uc033-view-complaints)
    - [3.2.31 UC034 Review Complaint](#3231-uc034-review-complaint)
    - [3.2.32 UC035 Verify Listing](#3232-uc035-verify-listing)
    - [3.2.33 UC036 View Landlords](#3233-uc036-view-landlords)
    - [3.2.34 UC037 Update Landlord Status](#3234-uc037-update-landlord-status)
    - [3.2.35 UC038 View Report](#3235-uc038-view-report)
    - [3.2.36 UC039 Archive Room](#3236-uc039-archive-room)
- [4 Other Non-functional Requirements](#4-other-non-functional-requirements)
  - [4.0 Performance Requirements](#40-performance-requirements)
  - [4.1 Safety and Security Requirements](#41-safety-and-security-requirements)
  - [4.2 Software Quality Attributes](#42-software-quality-attributes)
- [5 Other Requirements](#5-other-requirements)
  - [5.1 Database Requirements](#51-database-requirements)
  - [5.2 Language and Regional Settings](#52-language-and-regional-settings)
  - [5.3 Performance Requirements](#53-performance-requirements)
  - [5.4 Safety and Compliance](#54-safety-and-compliance)
- [Appendix A - REQUIREMENT MODELS](#appendix-a---requirement-models)
  - [1. BUSINESS ACTIVITY DIAGRAM](#1-business-activity-diagram)
  - [2. CLASS DIAGRAM](#2-class-diagram)
  - [3. SYSTEM SEQUENCE DIAGRAM](#3-system-sequence-diagram)

# Revisions {#revisions}

| Version | Primary Author(s) | Description of Version | Date Completed |
| :---: | :--- | :--- | :---: |
| **1.0** | Muhammad Ikmal Bin Russli | Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models. | 14 November 2026 |
| **1.1** | Muhammad Ikmal Bin Russli | Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments. | 24 November 2026 |
| **1.2** | Muhammad Ikmal Bin Russli | Integrated all 36 ratified Business Activity Diagram pages (AD001-AD027), Domain Class Diagram (DCD), and 36 ratified System Sequence Diagram pages (SSD001-SSD027) into Appendix A, aligned TOC structure with Pyxis subsections, and evaluated live DOCX TOC page numbers. | 29 November 2026 |
| **1.3** | Muhammad Ikmal Bin Russli | Aligned Sections 1–5 with V3 and the frozen website. Identified previous models in Appendix A. | 14 December 2026 |

---

# 1 Introduction {#1-introduction}

## 1.0 Document Purpose {#10-document-purpose}

This specification defines how students at UiTM Jasin find off-campus accommodation, compare housemates and enter a tenancy. It describes the decisions that landlords and URHP administrators make, the evidence they may inspect and the records that remain available after occupancy ends.

## 1.1 Product Scope {#11-product-scope}

The system supports discovery, identity checks, property review, room inventory, lifestyle matching, applications, agreements, deposit verification and tenancy conclusion. Participants can exchange messages. Students can report landlords and follow their own complaints. Administrators can review evidence, moderate complaints, manage account status and report outcomes.

Placement requires a rental application. A landlord cannot directly assign a student. Money moves outside the platform. The system records agreed monthly rent and the initial deposit decision. Subsequent rent collection, monthly receipt processing, reminders, refunds and settlement are outside scope.

## 1.2 Intended Audience and Document Overview {#12-intended-audience-and-document-overview}

Students, landlords and URHP personnel can use Section 2 to identify responsibilities. Developers and evaluators can use Section 3 to check successful decisions, alternatives and failures. Sections 4 and 5 define quality, data and operating requirements. Appendix A identifies the status of the supporting models.

## 1.3 Definitions, Acronyms and Abbreviations {#13-definitions-acronyms-and-abbreviations}

| Term | Description |
| --- | --- |
| UiTM | Universiti Teknologi MARA |
| URHP | Student Residency and Hospitality Unit |
| OTP | One-time password sent to a landlord’s email address |
| e-KYC | Electronic identity verification using MyKad evidence and a selfie |
| OCR | Optical character recognition used to extract identity information |
| Host | A student occupying an eligible shared room with space for another resident |
| Searcher | A student seeking accommodation without an active tenancy |
| Share | A unit of room capacity used to calculate the agreed rent |
| Offer | A version of rental terms awaiting the student’s decision |
| Active tenancy | An occupancy record created after successful placement and retained until conclusion |
| MiB | 1,048,576 bytes |

## 1.4 Document Conventions {#14-document-conventions}

Each three-digit UC identifier follows the [V3 catalog](USE_CASE_CATALOG_V3.md). Section and summary numbers follow reading order. Retired identifiers remain unused. Each numbered actor action corresponds to a system response with the same leading number. A indicates an alternative at the stated step. E identifies the response that handles an exception. An inclusion is required when its calling step executes. Postconditions describe the successful normal course unless an alternative states a different outcome. Priority and frequency describe expected use for planning, without implying measured traffic.

## 1.5 References and Acknowledgments {#15-references-and-acknowledgments}

The requirements draw on the 2026 Off-Campus Student Accommodation Requirements Survey and the stakeholder interview with Cik Sabarina Binti Rosli of Student Affairs, UiTM Jasin. The author acknowledges the participants and the project supervisor for their contributions.

The [faculty SRS reference](<../_references/pyxis/SRS (PYXIS).pdf>) defines the presentation. The [14 December 2026 baseline](../baselines/WEB-R9-2026-12-14/README.md) and the [implementation and verification index](USE_CASE_CATALOG_V3.md#implementation-and-verification-index) identify the behavior and evidence associated with each use case.

# 2 Overall Description {#2-overall-description}

## 2.0 Product Perspective {#20-product-perspective}

The web application connects students and landlords through a reviewed directory. A verified identity allows a landlord to submit a property. Each listing requires its own evidence review. A verified listing may still be unavailable because of archival, account suspension, room capacity or student eligibility.

## 2.1 Product Functionality {#21-product-functionality}

A student may compare listings before applying. For housemate discovery, the system compares eligible profiles in both directions. Each direction uses the evaluating student’s normalized priorities. For ordered criteria, identical values score 1, adjacent values score 0.5 and opposite values score 0. Transport scores 1 if either participant has transport and 0 otherwise. The displayed percentage is the rounded mean of both directional scores multiplied by 100. A high score grants no reservation.

An application identifies the room, requested occupancy and period. Shared occupancy uses an individual share. Private occupancy requires an empty room and commits its capacity. The rent calculation multiplies listing rent by the agreed shares and divides by the total capacity of the property’s active rooms, rounding to two decimal places. The agreement preserves the accepted terms.

A pending application expires after 72 hours. An offer and a request awaiting deposit each have a 48-hour window. When the system processes an overdue eligible record, it expires the request and alerts both parties. A submitted receipt stops automatic expiry. Returning it for correction starts another payment window. A landlord’s offer alone cannot create occupancy. Placement occurs at valid acceptance for RM0 or at successful receipt verification for a positive deposit.

The system shall retain prior agreements, authorized receipt history and concluded periods. Manual departure and scheduled expiry release capacity. Each subsequent placement requires a new application.

## 2.2 Users and Characteristics {#22-users-and-characteristics}

| User | Responsibilities |
| --- | --- |
| Student | Use an institutional Google account, complete required onboarding, compare housing and housemates, apply, sign, supply evidence and inspect personal records. |
| Landlord | Register by email or Google, verify identity, manage property and room inventory, decide applications, verify receipts and conclude tenancies. |
| URHP Admin | Review restricted evidence, decide listing and complaint outcomes, manage landlord status, conclude authorized tenancies and inspect governance reports. |

All three roles manage their profiles, personal notifications and conversations. Public browsing is available before authentication. Sign-in, sign-out, password recovery and navigation support access to the numbered goals.

## 2.3 Operating Environment {#23-operating-environment}

The application runs in a web browser with a Laravel server and PostgreSQL as the primary relational database. Identity checks depend on a Python service. Google authentication, email, map services and private file storage require configured connections. Time-dependent work requires an operational scheduler.

## 2.4 Design and Implementation Constraints {#24-design-and-implementation-constraints}

The server shall enforce role, ownership, participation and record state on protected operations. Administrative overrides for property, room and application management are limited to explicitly authorized actions. The system shall recheck placement under concurrent requests so that one student cannot acquire two active tenancies and a room cannot exceed its capacity. An invalid bulk capacity edit shall leave the entire batch unchanged.

## 2.5 User Documentation {#25-user-documentation}

The interface shall explain required evidence, decision status and available corrective actions. Applicants need to distinguish an offer from placement and a submitted receipt from a verified deposit. Landlords need to distinguish reversible archival from permanent deletion.

## 2.6 Assumptions and Dependencies {#26-assumptions-and-dependencies}

Students require access to their institutional Google account. Landlords need readable identity evidence and a recent utility bill. Administrators must assess discrepancies manually. Users arrange payment externally. Notification dispatch depends on the configured delivery services. Scheduled conclusion depends on execution of the daily command. These dependencies require separate operational verification.

# 3 System Features {#3-system-features}

## 3.1 USE CASE DIAGRAM {#31-use-case-diagram}

[Figure 3.1. Rental Accommodation and Housemate Matching System for UiTM Jasin, Use Case Diagram V3](../diagrams/uitm_use_case_latest_v3.drawio)

The two panels describe one system with 34 actor goals and two supporting use cases. Both appearances of UC003 refer to the same service. The 44 actor associations identify initiating roles. The 16 logical inclusions comprise one verification code request and 15 notification triggers. A recipient of an included service does not independently initiate that service.

## 3.2 USE CASE DESCRIPTION {#32-use-case-description}

| No. | Use Case | Brief Use Case Description |
| --- | --- | --- |
| 1 | UC001 Register Account | Register by landlord email or Google. |
| 2 | UC002 Send Verification Code | Send the six-digit landlord OTP on initial registration, resend or email correction. |
| 3 | UC003 Send Notification | Dispatch event-specific alerts. |
| 4 | UC004 View Profile | Inspect account details. |
| 5 | UC005 Edit Profile | Edit permitted fields, avatar, password and supported email preferences. |
| 6 | UC006 View Notifications | Read the personal feed and mark one or all items read. |
| 7 | UC007 Submit e-KYC | Submit MyKad and selfie for automated checking. |
| 8 | UC008 Review e-KYC | Inspect restricted evidence for pending manual requests. |
| 9 | UC009 Browse Listings | Browse, filter and compare discoverable listings and active room counts. |
| 10 | UC010 Create Listing | Submit a listing with a recent electricity or water bill, authority declaration, rental terms and media for review. |
| 11 | UC011 View Listings | Inspect portfolio, listing states, own evidence and room inventory, including archived rooms. |
| 12 | UC012 Update Listing | Edit or resubmit. |
| 13 | UC013 Archive Listing | Archive a listing to remove it from discovery. |
| 14 | UC014 Delete Listing | Permanently delete an eligible listing. |
| 15 | UC015 Add Room | Add a room or generate initial rooms only when no room records exist. |
| 16 | UC016 Update Room | Edit room name or capacity individually or in bulk. |
| 17 | UC017 Delete Room | Permanently delete an eligible unused room. |
| 18 | UC019 End Tenancy | End occupancy early with a confirmed reason or conclude after the inclusive last date. |
| 19 | UC020 Update Lifestyle Preferences | Save lifestyle answers and priority weights together. |
| 20 | UC021 View Housemates | View eligible hosts or searchers ranked by bilateral weighted compatibility and partial similarity. |
| 21 | UC022 Apply Rental | Apply for a room, occupancy mode, check-in and offered duration. |
| 22 | UC023 Withdraw Application | Withdraw before receipt submission while the application remains cancellable. |
| 23 | UC024 Review Application | Inspect an application, decline it or issue and revise an offer. |
| 24 | UC025 Sign Agreement | Read and accept the current agreement. |
| 25 | UC026 Submit Deposit | Upload or resubmit private receipt evidence for a signed positive-deposit offer. |
| 26 | UC027 Verify Deposit | Verify a submitted receipt to place the student or return it for correction. |
| 27 | UC028 View Accommodation | View application progress, accommodation, housemates, agreement, approved periods and authorized receipt history. |
| 28 | UC031 Send Message | Open conversations, read and send messages, attachments and contextual inquiries. |
| 29 | UC032 Report Landlord | Submit a confidential incident report with optional evidence linked to the correct landlord. |
| 30 | UC033 View Complaints | Inspect personal reports, status and authorized evidence. |
| 31 | UC034 Review Complaint | Inspect the complaint queue, evidence and history. |
| 32 | UC035 Verify Listing | Inspect pending and existing listings. |
| 33 | UC036 View Landlords | Search and inspect landlord records and statuses. |
| 34 | UC037 Update Landlord Status | Suspend or reinstate a landlord with a reason. |
| 35 | UC038 View Report | View, print and export governance results. |
| 36 | UC039 Archive Room | Archive an eligible room while retaining its identity and history. |

### 3.2.1 UC001 Register Account {#321-uc001-register-account}

| Use Case ID: | UC001 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Register Account | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord | |
| :--- | :--- | :--- |
| **Description:** | Register by landlord email or Google. Complete student gender or landlord onboarding as applicable. | |
| **Preconditions:** | The applicant has no completed account for the address. | |
| **Postconditions:** | A verified account is available after onboarding. | |
| **Priority:** | High | |
| **Frequency of Use:** | Once per account | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Choose landlord email registration. | 1.1 Request a name, contact number, email and confirmed password. |
| | 2. Submit the registration details. | 2.1 Validate the fields and address, hold the registration in the session and invoke UC002. |
| | 3. Enter the six-digit code. | 3.1 Verify the code and expiry, create the landlord account and start the session. |
| **Alternative Courses:** | A1. At step 1, choose Google instead. Use an address ending in @student.uitm.edu.my for student access and complete missing gender information when prompted. Other new Google landlords complete name and telephone onboarding without UC002.<br>A2. At step 3, correct the address or request another code through UC002 and retry step 3. | |
| **Exceptions:** | E2.1 Duplicate or invalid details prevent registration.<br>E3.1 An invalid or expired code prevents activation. Once the five-attempt limit is reached, a further attempt requires registration again. | |
| **Includes:** | UC002 Send Verification Code | |
| **Notes and Issues:** | Existing Google accounts follow sign-in. Landlord identity verification is separate. | |

### 3.2.2 UC002 Send Verification Code {#322-uc002-send-verification-code}

| Use Case ID: | UC002 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send Verification Code | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 23 November 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord (recipient) | |
| :--- | :--- | :--- |
| **Description:** | Send the six-digit landlord OTP on initial registration, resend or email correction. Code entry stays in UC001. | |
| **Preconditions:** | A landlord registration or eligible verification session exists. | |
| **Postconditions:** | A time-limited code has been issued to the verification address. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per code request | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Provide the registration email during UC001. | 1.1 Generate a six-digit code valid for 15 minutes and submit the email to the mail service. |
| | 2. Return to verification. | 2.1 Present the code entry form for UC001. |
| **Alternative Courses:** | A1. At step 1, request a resend or supply an acceptable corrected address. Issue a replacement code with a new validity period. | |
| **Exceptions:** | E1.1 An absent or expired registration context prevents issue and requires a fresh registration. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | UC001 handles code entry. Mail submission cannot guarantee receipt. | |

### 3.2.3 UC003 Send Notification {#323-uc003-send-notification}

| Use Case ID: | UC003 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send Notification | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord, URHP Admin (recipients) | |
| :--- | :--- | :--- |
| **Description:** | Dispatch event-specific alerts. Recipient and delivery rules appear below. | |
| **Preconditions:** | A qualifying event identifies an intended recipient. | |
| **Postconditions:** | The alert is dispatched through the applicable channels. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per qualifying event | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Participate as the recipient of a qualifying event. | 1.1 Identify the recipient, dispatch the in-app alert and send applicable email according to the channel rules. |
| | 2. Check the personal feed when convenient. | 2.1 Present the recorded alert through UC006 independently of email delivery. |
| **Alternative Courses:** | A1. At step 1, when a stale pre-payment application expires during processing, notify both parties.<br>A2. At step 1, for complaint events use the in-app channel only. Omit preference-controlled email when disabled. | |
| **Exceptions:** | E1.1 If external delivery fails, a dispatch request cannot establish receipt. The recipient can check the in-app feed independently. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | UC006 covers reading. Bulk rejection of competing applications and tenancy conclusion have no separate notification requirement. Invoked by UC007, UC008, UC010, UC012, UC022, UC023, UC024, UC025, UC026, UC027, UC031, UC032, UC034, UC035, UC037. Identity review events use in-app and email delivery. Complaint alerts are in-app only. Other listed sources use in-app and preference-based email delivery. | |

### 3.2.4 UC004 View Profile {#324-uc004-view-profile}

| Use Case ID: | UC004 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Inspect account details. | |
| **Preconditions:** | The user is signed in. | |
| **Postconditions:** | The user sees the current account details without changing them. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | On demand | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the profile page. | 1.1 Retrieve the authenticated account. |
| | 2. Inspect the displayed information. | 2.1 Show the available identity, contact and profile fields for that role. |
| **Alternative Courses:** | A1. At step 2, choose Edit Profile to continue with UC005. | |
| **Exceptions:** | E1.1 An expired session requires authentication before any private details are shown. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | This view concerns the current account only. | |

### 3.2.5 UC005 Edit Profile {#325-uc005-edit-profile}

| Use Case ID: | UC005 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Edit Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Edit permitted fields, avatar, password and supported email preferences. Protect pending and verified names. | |
| **Preconditions:** | The user has an authenticated profile. | |
| **Postconditions:** | Permitted changes are saved and protected identity fields remain intact. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | When details change | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open profile settings. | 1.1 Display editable fields and applicable restrictions. |
| | 2. Change permitted details and save. | 2.1 Validate and persist the changes and return the updated profile. |
| **Alternative Courses:** | A1. At step 2, update the avatar, change the password with the required credentials or save supported email preferences. | |
| **Exceptions:** | E2.1 Invalid fields or a disallowed name change prevent the requested update. Correct the values or retain the protected name. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Names under review or already verified remain protected. | |

### 3.2.6 UC006 View Notifications {#326-uc006-view-notifications}

| Use Case ID: | UC006 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Read the personal feed and mark one or all items read. | |
| **Preconditions:** | The user is signed in. | |
| **Postconditions:** | The personal feed reflects the selected read state. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | On demand | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open notifications. | 1.1 Retrieve personal notifications and unread information. |
| | 2. Mark an item as read. | 2.1 Update that item for its recipient and reflect the new unread state. |
| **Alternative Courses:** | A1. At step 2, mark all personal notifications as read in one action. | |
| **Exceptions:** | E2.1 An unavailable or unrelated notification cannot be marked for another account. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | An empty feed is a valid result. | |

### 3.2.7 UC007 Submit e-KYC {#327-uc007-submit-e-kyc}

| Use Case ID: | UC007 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit e-KYC | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Submit MyKad and selfie for automated checking. Request manual review when needed. | |
| **Preconditions:** | The landlord has signed in and still requires identity verification. | |
| **Postconditions:** | The landlord receives a verification outcome. | |
| **Priority:** | High | |
| **Frequency of Use:** | Once per identity, with retries as needed | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open identity verification. | 1.1 Request the MyKad image and a selfie. |
| | 2. Submit both images. | 2.1 Validate the evidence and compare the extracted identity and face with the submitted information and record the successful verification. |
| | 3. Return to the listing area after success. | 3.1 Allow submission under the verified identity. |
| **Alternative Courses:** | A1. At step 2, if automated verification cannot complete, request manual review with a live photograph holding the physical MyKad beside the face. Store it privately, record the pending request and invoke UC003 for URHP Admin. | |
| **Exceptions:** | E2.1 Invalid images or a failed comparison prevent automatic approval. Retry with clear evidence or use the available manual review option. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The MyKad image accepts JPEG, PNG or WebP up to 5 MiB. Verification establishes identity only. | |

### 3.2.8 UC008 Review e-KYC {#328-uc008-review-e-kyc}

| Use Case ID: | UC008 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review e-KYC | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Inspect restricted evidence for pending manual requests. Approve or reject and purge evidence. | |
| **Preconditions:** | A landlord has a pending manual verification request. | |
| **Postconditions:** | The decision is recorded and manual review evidence is purged. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per manual request | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the pending identity request. | 1.1 Check administrative access and display restricted evidence. |
| | 2. Compare the evidence and approve. | 2.1 Record approval, purge the review files and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 2, reject the request with an optional reason. Record rejection, purge the files and invoke UC003. | |
| **Exceptions:** | E1.1 Missing evidence or insufficient authority prevents inspection.<br>E2.1 A request that is no longer pending cannot receive another decision. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | Automated verification success requires no administrative decision. | |

### 3.2.9 UC009 Browse Listings {#329-uc009-browse-listings}

| Use Case ID: | UC009 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Browse Listings | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Browse, filter and compare discoverable listings and active room counts. Guests share public browsing. Private evidence is excluded. | |
| **Preconditions:** | The accommodation directory is available. | |
| **Postconditions:** | The student can compare eligible listings without reserving a place. | |
| **Priority:** | High | |
| **Frequency of Use:** | During a housing search | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the directory. | 1.1 Retrieve discoverable listings and available inventory. |
| | 2. Apply search criteria. | 2.1 Filter the results and display matching accommodation. |
| | 3. Inspect a result. | 3.1 Show public details, rent and room availability. |
| **Alternative Courses:** | A1. At step 2, clear or revise filters when the result set is empty. | |
| **Exceptions:** | E3.1 A listing withdrawn from discovery must be excluded from new applications. Refresh the directory. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Guests can browse. A private utility bill is excluded from public results. | |

### 3.2.10 UC010 Create Listing {#3210-uc010-create-listing}

| Use Case ID: | UC010 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Submit a listing with a recent electricity or water bill, authority declaration, rental terms and media for review. | |
| **Preconditions:** | The landlord is authenticated and identity-verified. | |
| **Postconditions:** | The listing awaits administrative review outside public discovery. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per new property | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the listing form. | 1.1 Request location, property details, room count and rental conditions. |
| | 2. Enter rent, deposit, available terms and bank details. | 2.1 Check amounts, permitted durations and required payment information. |
| | 3. Attach one to ten property photos and a recent electricity or water bill, declare authority and submit. | 3.1 Validate the submission, protect the bill, save the pending listing and invoke UC003 for the landlord and administrators. |
| **Alternative Courses:** | A1. At step 2, offer a zero deposit or supply a DuitNow QR image with the payment information. | |
| **Exceptions:** | E2.1 Rent below RM1, a missing photo or absent terms require correction.<br>E3.1 Missing authority confirmation or an invalid bill prevents submission. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | A bill may be PDF, JPEG or PNG up to 5 MiB. UC035 determines publication eligibility. | |

### 3.2.11 UC011 View Listings {#3211-uc011-view-listings}

| Use Case ID: | UC011 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Listings | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 July 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Inspect portfolio, listing states, own evidence and room inventory, including archived rooms. | |
| **Preconditions:** | The landlord is signed in. | |
| **Postconditions:** | The landlord sees the portfolio and its current inventory. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | On demand | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the property portfolio. | 1.1 Retrieve properties belonging to the landlord with their review and archive states. |
| | 2. Inspect a property. | 2.1 Show room inventory, occupancy and available management actions. |
| **Alternative Courses:** | A1. At step 2, inspect archived rooms or request the protected bill for the property. | |
| **Exceptions:** | E2.1 Ownership checks prevent unauthorized access to private evidence. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | An empty portfolio allows the landlord to begin UC010 when eligible. | |

### 3.2.12 UC012 Update Listing {#3212-uc012-update-listing}

| Use Case ID: | UC012 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 02 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Edit or resubmit. Location or bill changes require new evidence and review. Active tenancies and open applications block those changes. | |
| **Preconditions:** | The landlord controls an existing listing. | |
| **Postconditions:** | The permitted changes are stored with the applicable review status. | |
| **Priority:** | High | |
| **Frequency of Use:** | When listing information changes | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open a listing for editing. | 1.1 Check authority and load the current values. |
| | 2. Revise ordinary details and save. | 2.1 Validate the changes and update the listing without initiating a new evidence review. |
| **Alternative Courses:** | A1. At step 2, change the address, map pin or bill when no active tenancy or unresolved application exists. Supply a fresh bill and declaration, return to pending review and invoke UC003.<br>A2. At step 2, resubmit a rejected listing with replacement evidence and declaration. Return it to review and invoke UC003. | |
| **Exceptions:** | E2.1 Active tenancies or unresolved applications block location or bill changes. Missing replacement evidence prevents resubmission. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | Existing approvals remain valid for ordinary edits. Authorized administrative edits use the applicable property controls. | |

### 3.2.13 UC013 Archive Listing {#3213-uc013-archive-listing}

| Use Case ID: | UC013 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Archive Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Archive a listing to remove it from discovery. Restore the same record through the alternative flow. | |
| **Preconditions:** | The landlord controls a current listing. | |
| **Postconditions:** | The property is hidden from discovery and retained with its history. | |
| **Priority:** | High | |
| **Frequency of Use:** | When advertising pauses | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Select an active listing for archival. | 1.1 Identify the listing and check management permission. |
| | 2. Confirm archival. | 2.1 Record the archive time and exclude the listing from discovery. |
| **Alternative Courses:** | A1. At step 1, select an archived listing and restore it. Clear its archive state and apply ordinary visibility checks. | |
| **Exceptions:** | E2.1 An unauthorized request is denied and the listing is retained. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Archiving does not conclude existing tenancies. Authorized administrators may perform the operation. | |

### 3.2.14 UC014 Delete Listing {#3214-uc014-delete-listing}

| Use Case ID: | UC014 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Delete Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Permanently delete an eligible listing. Protected history or dependencies cause archival instead. | |
| **Preconditions:** | The landlord controls an existing listing. | |
| **Postconditions:** | An eligible listing is permanently removed. | |
| **Priority:** | High | |
| **Frequency of Use:** | When retiring an unused listing | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Choose permanent deletion. | 1.1 Identify the property selected for removal. |
| | 2. Confirm deletion. | 2.1 Check access and protected dependencies before permanently deleting an eligible property. |
| **Alternative Courses:** | A1. At step 2, if protected records prevent deletion, archive the listing instead and retain its history. | |
| **Exceptions:** | E2.1 A missing or unauthorized listing cannot be deleted. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Archived room records and tenancy history must survive. The same safeguards apply to authorized administrative removal. | |

### 3.2.15 UC015 Add Room {#3215-uc015-add-room}

| Use Case ID: | UC015 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Add Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Add a room or generate initial rooms only when no room records exist. | |
| **Preconditions:** | The landlord manages the selected property. | |
| **Postconditions:** | New rooms belong to that property and are available for inventory management. | |
| **Priority:** | High | |
| **Frequency of Use:** | When adding inventory | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open room management. | 1.1 Display existing room records. |
| | 2. Enter a room name and capacity and submit. | 2.1 Validate the name and capacity and create the room. |
| **Alternative Courses:** | A1. At step 2, generate initial rooms from the listing room count when no room records exist. | |
| **Exceptions:** | E2.1 Reject capacities outside one to six. Existing records, including archived rooms, prevent initial generation. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | An authorized administrator can manage the same inventory. | |

### 3.2.16 UC016 Update Room {#3216-uc016-update-room}

| Use Case ID: | UC016 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Edit room name or capacity individually or in bulk. Respect occupancy, archival and private commitments. | |
| **Preconditions:** | The landlord manages an active room. | |
| **Postconditions:** | Valid edits preserve current occupancy commitments. | |
| **Priority:** | High | |
| **Frequency of Use:** | When inventory changes | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Select a room. | 1.1 Display the name and capacity. |
| | 2. Submit the revised name or capacity. | 2.1 Check occupancy and private commitments before saving. |
| **Alternative Courses:** | A1. At step 2, submit a subset of room capacities together. Validate the entire set before applying it. | |
| **Exceptions:** | E2.1 Reject archived or unrelated rooms, conflicting room keys, capacities outside one to six and reductions below occupancy. An invalid batch leaves all members unchanged. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | A private commitment protects its agreed capacity. Authorized administrative edits follow the same constraints. | |

### 3.2.17 UC017 Delete Room {#3217-uc017-delete-room}

| Use Case ID: | UC017 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Delete Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Permanently delete an eligible unused room. Block archived rooms, history, occupants and unresolved applications. | |
| **Preconditions:** | The landlord manages an unused, unarchived room. | |
| **Postconditions:** | The eligible room is permanently deleted. | |
| **Priority:** | High | |
| **Frequency of Use:** | When correcting unused inventory | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Choose permanent room deletion. | 1.1 Identify the selected room and its property. |
| | 2. Confirm removal. | 2.1 Recheck access and dependencies and delete the unused room. |
| **Alternative Courses:** | A1. At step 1, choose UC039 instead to retain the record when eligible. | |
| **Exceptions:** | E2.1 Reject deletion of archived rooms and rooms with occupants, application dependencies or protected history. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Administrative access does not waive history protection. | |

### 3.2.18 UC019 End Tenancy {#3218-uc019-end-tenancy}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | End Tenancy | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | End occupancy early with a confirmed reason or conclude after the inclusive last date. Preserve evidence, release capacity and refresh eligibility. | |
| **Preconditions:** | An active tenancy exists within the actor’s authority. | |
| **Postconditions:** | The tenancy ends, capacity is released and historical records remain. | |
| **Priority:** | High | |
| **Frequency of Use:** | At early departure or term completion | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Select an active tenancy for early conclusion. | 1.1 Identify the tenant and room and check management authority. |
| | 2. Confirm the decision with a reason. | 2.1 Validate the reason, conclude the tenancy and refresh occupancy and matching eligibility. |
| **Alternative Courses:** | A1. Instead of manual conclusion, after the inclusive final occupancy date, the scheduled command concludes eligible tenancies without a human decision. | |
| **Exceptions:** | E2.1 A blank reason, more than 500 characters or missing confirmation prevents manual conclusion. An already concluded tenancy cannot release capacity twice. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | The daily command is scheduled for 00:05 Kuala Lumpur time. Settlement is external. Replacement requires a new application. | |

### 3.2.19 UC020 Update Lifestyle Preferences {#3219-uc020-update-lifestyle-preferences}

| Use Case ID: | UC020 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Lifestyle Preferences | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Save lifestyle answers and priority weights together. Link accommodation to the active tenancy. | |
| **Preconditions:** | The student has an authenticated account. | |
| **Postconditions:** | Lifestyle answers and priorities are saved together. | |
| **Priority:** | High | |
| **Frequency of Use:** | When preferences change | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open lifestyle preferences. | 1.1 Display current answers and accommodation context. |
| | 2. Enter course, semester, lifestyle answers and priorities and save. | 2.1 Validate the eight criteria and weights, store the profile and associate applicable active accommodation. |
| **Alternative Courses:** | A1. At step 2, edit an existing profile and replace its saved preferences. | |
| **Exceptions:** | E2.1 Incomplete answers, an invalid semester or unsupported weights require correction. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Weights range from one to three. The criteria cover sleep, cleanliness, smoking, guests, study, transport, cooking and air conditioning. | |

### 3.2.20 UC021 View Housemates {#3220-uc021-view-housemates}

| Use Case ID: | UC021 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Housemates | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 29 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | View eligible hosts or searchers ranked by bilateral weighted compatibility and partial similarity. Exclude unavailable hosts. | |
| **Preconditions:** | The student has access to housemate discovery. | |
| **Postconditions:** | The student sees the eligible candidates and available compatibility scores. | |
| **Priority:** | High | |
| **Frequency of Use:** | During a housemate search | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open housemate discovery as a student seeking a room. | 1.1 Check gender and occupancy and identify same-gender hosts with eligible shared vacancies. |
| | 2. Inspect the ranked matches. | 2.1 Display scores in descending order with the available comparison details. |
| **Alternative Courses:** | A1. At step 1, a host with eligible shared capacity sees compatible searchers instead.<br>A2. At step 2, without a completed profile, scores may be unavailable. | |
| **Exceptions:** | E1.1 Missing gender or unavailable host capacity prevents the affected matches. Exclude full, private or archived host rooms. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | The score is advisory. UC022 remains necessary for placement. | |

### 3.2.21 UC022 Apply Rental {#3221-uc022-apply-rental}

| Use Case ID: | UC022 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Apply Rental | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 01 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Apply for a room, occupancy mode, check-in and offered duration. Enforce eligibility and duplicate checks. | |
| **Preconditions:** | The student has no active tenancy and selects an eligible room. | |
| **Postconditions:** | A pending application is recorded without reserving occupancy. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per rental request | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Select a room and shared or private occupancy. | 1.1 Display the available terms and room conditions. |
| | 2. Choose a check-in date and offered duration, optionally add a message and submit. | 2.1 Validate the date, duration, gender eligibility, vacancy and duplicate status, save the request and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 1, request private occupancy of an empty eligible room instead of a shared place. | |
| **Exceptions:** | E2.1 Reject a past date, unavailable term, duplicate open request for the room, changed eligibility or insufficient vacancy. Refresh the choices. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | Available durations are drawn from 3, 4, 6 and 12 months. Pending requests have a 72-hour window. | |

### 3.2.22 UC023 Withdraw Application {#3222-uc023-withdraw-application}

| Use Case ID: | UC023 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Withdraw Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Withdraw before receipt submission while the application remains cancellable. | |
| **Preconditions:** | The student owns a cancellable application. | |
| **Postconditions:** | The application is withdrawn without creating a tenancy. | |
| **Priority:** | High | |
| **Frequency of Use:** | When a student cancels | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the pending application. | 1.1 Show its current status and available actions. |
| | 2. Choose withdrawal. | 2.1 Check ownership, expiry and receipt state, record withdrawal and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 1, withdraw an offered application or one awaiting deposit while it remains eligible. | |
| **Exceptions:** | E2.1 An expired or closed application cannot be withdrawn. Submitted proof blocks withdrawal while under review. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | A withdrawn application cannot be used to sign an agreement. | |

### 3.2.23 UC024 Review Application {#3223-uc024-review-application}

| Use Case ID: | UC024 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Inspect an application, decline it or issue and revise an offer. Preserve earlier versions and clear superseded consent. | |
| **Preconditions:** | The landlord has an application for a managed property. | |
| **Postconditions:** | The student receives an offer for review. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per application decision | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open a pending request. | 1.1 Show the applicant, requested room, occupancy and term. |
| | 2. Review the conditions and issue the agreement with deposit and applicable payment instructions. | 2.1 Recheck availability and state, preserve the quoted rent, shares and terms in the versioned offer and invoke UC003 for the student. |
| **Alternative Courses:** | A1. At step 2, revise terms before proof submission while the application is pending, offered or awaiting deposit, preserve the earlier version, clear superseded consent and invoke UC003.<br>A2. At step 2, decline an eligible request, record rejection and invoke UC003. | |
| **Exceptions:** | E2.1 Expired requests, occupied private rooms or insufficient capacity prevent an offer. Invalid deposit amounts require correction. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | An offer lasts 48 hours and grants no occupancy. Authorized administrative decisions remain subject to the application guards. | |

### 3.2.24 UC025 Sign Agreement {#3224-uc025-sign-agreement}

| Use Case ID: | UC025 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Sign Agreement | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Read and accept the current agreement. A valid zero-deposit signature can activate occupancy immediately. | |
| **Preconditions:** | The student owns an unexpired offer. | |
| **Postconditions:** | The current agreement is accepted and the applicable deposit or placement state is recorded. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per accepted version | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the latest agreement. | 1.1 Display the version, rent, dates, occupancy, rules and deposit. |
| | 2. Accept the terms and sign the displayed version. | 2.1 Validate consent and version, record acceptance, move a positive deposit to awaiting payment and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 2, for RM0, recheck eligibility and capacity and create the active tenancy immediately on success. Record that no deposit is required and also notify the student through UC003. Skip UC026 and UC027. | |
| **Exceptions:** | E2.1 A stale version requires reopening the latest offer. Missing consent, expiry or failed placement checks prevent completion. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The positive-deposit window is 48 hours. The signature alone cannot place a student who owes a deposit. | |

### 3.2.25 UC026 Submit Deposit {#3225-uc026-submit-deposit}

| Use Case ID: | UC026 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Deposit | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 23 November 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Upload or resubmit private receipt evidence for a signed positive-deposit offer. | |
| **Preconditions:** | The student has signed a current agreement with a positive deposit due. | |
| **Postconditions:** | Private proof awaits landlord review. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per receipt or correction | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the deposit request. | 1.1 Display the agreed amount and available bank or QR information. |
| | 2. Pay externally and upload the receipt. | 2.1 Check ownership, status, deadline and file, store the proof privately, stop automatic expiry and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 2, after a return for correction, submit replacement proof within the applicable payment window. | |
| **Exceptions:** | E2.1 Invalid or oversized files, an expired request or a missing signed agreement prevent acceptance. Correct the evidence where eligible. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | One PDF, JPEG or PNG up to 5 MiB is accepted. Uploading proof does not create a tenancy. | |

### 3.2.26 UC027 Verify Deposit {#3226-uc027-verify-deposit}

| Use Case ID: | UC027 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Deposit | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Verify a submitted receipt to place the student or return it for correction. Recheck availability and one active tenancy. | |
| **Preconditions:** | A signed positive-deposit agreement has submitted proof for a property under the landlord’s control. | |
| **Postconditions:** | Verification creates one active tenancy with the agreed terms. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per submitted receipt | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the application and inspect its private receipt. | 1.1 Check access and retrieve the submitted evidence. |
| | 2. Confirm that the deposit is verified. | 2.1 Recheck the agreement, evidence, period, vacancy and student eligibility, approve the application, record occupancy and invoke UC003 for the student. |
| **Alternative Courses:** | A1. At step 2, return the receipt for correction. Restore the awaiting-deposit state for 48 hours, invoke UC003 and allow resubmission under UC026. | |
| **Exceptions:** | E2.1 Missing evidence requires a new upload. A conflicting tenancy, invalid term, changed private capacity or unavailable room blocks placement. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The 48-hour review threshold signals delay without expiring submitted proof. Competing requests rejected in bulk have no individual alert. | |

### 3.2.27 UC028 View Accommodation {#3227-uc028-view-accommodation}

| Use Case ID: | UC028 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Accommodation | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | View application progress, accommodation, housemates, agreement, approved periods and authorized receipt history. | |
| **Preconditions:** | The student is signed in. | |
| **Postconditions:** | The student sees authorized application and tenancy records. | |
| **Priority:** | High | |
| **Frequency of Use:** | On demand | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open My Accommodation. | 1.1 Retrieve personal applications, occupancy and approved history. |
| | 2. Select the current accommodation. | 2.1 Show the room, private or shared mode, shares, agreed period and applicable housemates. |
| | 3. Inspect the agreement or receipt. | 3.1 Check access and present the available record. |
| **Alternative Courses:** | A1. At step 2, with no current tenancy, inspect pending applications or previous approved periods instead. | |
| **Exceptions:** | E3.1 A missing file or failed access check prevents disclosure. Other accessible records remain available. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Historical occupancy remains readable after conclusion. Private occupancy uses the room status and recorded share count. | |

### 3.2.28 UC031 Send Message {#3228-uc031-send-message}

| Use Case ID: | UC031 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send Message | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 30 September 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Open conversations, read and send messages, attachments and contextual inquiries. | |
| **Preconditions:** | The user is signed in and has an eligible conversation participant. | |
| **Postconditions:** | The conversation contains the new message. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per conversation | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Choose a recipient or existing conversation. | 1.1 Check participation and open the conversation with its history. |
| | 2. Enter a message and send it. | 2.1 Validate and store the message and invoke UC003 for the other participant. |
| **Alternative Courses:** | A1. At step 2, send an image with or without text, or submit a contextual housemate inquiry through the relevant entry point. | |
| **Exceptions:** | E1.1 Self-contact or an unavailable recipient prevents a new conversation.<br>E2.1 Reject an empty message without an attachment or invalid media. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | Text is limited to 2,000 characters. JPEG, PNG and WebP images may be up to 5 MiB. Attachments require conversation access. | |

### 3.2.29 UC032 Report Landlord {#3229-uc032-report-landlord}

| Use Case ID: | UC032 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Report Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 24 November 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Submit a confidential incident report with optional evidence linked to the correct landlord. | |
| **Preconditions:** | The student can identify a landlord account. | |
| **Postconditions:** | A confidential report is submitted for administrative review. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per incident | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the complaint form for a landlord. | 1.1 Identify the landlord and any selected property. |
| | 2. Provide the incident details and submit. | 2.1 Check the landlord, property association and submission limits, save the report and invoke UC003 for administrators. |
| **Alternative Courses:** | A1. At step 2, attach up to five PDF, JPEG or PNG files of up to 5 MiB each for restricted storage. | |
| **Exceptions:** | E2.1 Reject a mismatched property, self-report, invalid evidence or description outside 15 to 3,000 characters. A rate-limited student must wait before retrying. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The landlord does not receive the complaint submission alert. | |

### 3.2.30 UC033 View Complaints {#3230-uc033-view-complaints}

| Use Case ID: | UC033 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Complaints | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Inspect personal reports, status and authorized evidence. | |
| **Preconditions:** | The student is signed in. | |
| **Postconditions:** | The reporter sees the personal complaint history. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | When checking progress | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open personal complaints. | 1.1 List the signed-in reporter’s records and statuses. |
| | 2. Select a report. | 2.1 Check ownership and show the report details and accessible evidence. |
| **Alternative Courses:** | A1. At step 1, narrow the list by landlord or inspect an empty history. | |
| **Exceptions:** | E2.1 An unrelated report or inaccessible evidence cannot be disclosed. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Moderation actions belong to UC034. | |

### 3.2.31 UC034 Review Complaint {#3231-uc034-review-complaint}

| Use Case ID: | UC034 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review Complaint | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Inspect the complaint queue, evidence and history. Update, resolve, dismiss or reopen a complaint. | |
| **Preconditions:** | An administrator has access to a submitted complaint. | |
| **Postconditions:** | The current status and review history reflect the decision. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per complaint review | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the moderation queue and select a report. | 1.1 Show the report, evidence and decision history. |
| | 2. Move the complaint under review. | 2.1 Record the responsible administrator and changed status and invoke UC003 for the reporter. |
| **Alternative Courses:** | A1. At step 2, resolve or dismiss the complaint with applicable resolution details, or reopen it. Notify the reporter on a status change.<br>A2. At step 2, edit notes without changing status. Do not invoke UC003. | |
| **Exceptions:** | E2.1 Reject an unsupported status or invalid resolution details and retain the prior decision. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The supported states are submitted, under review, resolved and dismissed. Suspension is a separate decision. | |

### 3.2.32 UC035 Verify Listing {#3232-uc035-verify-listing}

| Use Case ID: | UC035 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Inspect pending and existing listings. Check the bill and declaration manually. Approve current evidence or reject with a reason. | |
| **Preconditions:** | The administrator has access to the property review directory. | |
| **Postconditions:** | An accepted listing is verified subject to discovery restrictions. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per listing review | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open a pending listing. | 1.1 Display its current evidence, declaration and property details. |
| | 2. Compare the utility bill address and date with the submission and approve. | 2.1 Check landlord identity, the current evidence and declaration, record verification and invoke UC003 for the landlord. |
| **Alternative Courses:** | A1. At step 2, reject with a reason, record the decision and invoke UC003. The landlord may resubmit through UC012.<br>A2. At step 1, inspect existing properties in the master directory without deciding. | |
| **Exceptions:** | E2.1 Missing required evidence or declaration prevents approval. A rejection without a reason requires correction. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | The account name supports manual review. Clarify discrepancies. Verification does not establish legal ownership. | |

### 3.2.33 UC036 View Landlords {#3233-uc036-view-landlords}

| Use Case ID: | UC036 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Landlords | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Search and inspect landlord records and statuses. | |
| **Preconditions:** | The administrator is authenticated. | |
| **Postconditions:** | The administrator can identify the intended landlord and current account status. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | During oversight | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open the landlord directory. | 1.1 Retrieve landlord records and statuses. |
| | 2. Search for a landlord and inspect the result. | 2.1 Return matching records and the available status information. |
| **Alternative Courses:** | A1. At step 2, clear or revise the search when no landlord matches. | |
| **Exceptions:** | E1.1 Deny directory access to a non-administrator. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | A status change requires a separate decision under UC037. | |

### 3.2.34 UC037 Update Landlord Status {#3234-uc037-update-landlord-status}

| Use Case ID: | UC037 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Landlord Status | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Suspend or reinstate a landlord with a reason. Suspension can resolve a linked complaint. | |
| **Preconditions:** | The administrator has identified a landlord and the proposed status change. | |
| **Postconditions:** | The landlord’s status and decision reason are recorded. | |
| **Priority:** | High | |
| **Frequency of Use:** | Per administrative decision | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Inspect the landlord account. | 1.1 Show the current status. |
| | 2. Enter a reason and suspend the landlord. | 2.1 Validate the decision, record suspension and exclude affected listings from discovery. |
| **Alternative Courses:** | A1. At step 2, reinstate with a reason and reapply ordinary visibility rules.<br>A2. At step 2, when suspension resolves a linked unresolved complaint, record its resolution and invoke UC003 for the reporter. | |
| **Exceptions:** | E2.1 A missing reason or one longer than 1,000 characters prevents the status change. | |
| **Includes:** | UC003 Send Notification | |
| **Notes and Issues:** | Ordinary suspension, reinstatement and a previously resolved complaint do not trigger the reporter alert. | |

### 3.2.35 UC038 View Report {#3235-uc038-view-report}

| Use Case ID: | UC038 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Report | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | View, print and export governance results. Current month by default or explicit all-time scope. Status is current for the selected cohort. | |
| **Preconditions:** | The administrator is authenticated. | |
| **Postconditions:** | The administrator sees the selected governance results. | |
| **Priority:** | High | |
| **Frequency of Use:** | During governance review | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Open governance reporting. | 1.1 Use the current month by default and retrieve the relevant cohort. |
| | 2. Choose a reporting month. | 2.1 Filter records by the applicable creation or submission dates and summarize current statuses. |
| **Alternative Courses:** | A1. At step 2, select all time explicitly, print the displayed report or export the results in CSV or Excel format. | |
| **Exceptions:** | E1.1 Deny report and export access to users without administrative authority. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | The report shows current outcomes for the selected cohort. It cannot reconstruct past month-end status. | |

### 3.2.36 UC039 Archive Room {#3236-uc039-archive-room}

| Use Case ID: | UC039 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Archive Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 14 December 2026 | **Date Last Updated:** | 14 December 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Archive an eligible room while retaining its identity and history. Restore the same record without recreating tenancies or applications. | |
| **Preconditions:** | The landlord controls an eligible room. | |
| **Postconditions:** | The room leaves active inventory with its identity and history intact. | |
| **Priority:** | High | |
| **Frequency of Use:** | When pausing room availability | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Select a room for archival. | 1.1 Identify the room and its management scope. |
| | 2. Confirm archival. | 2.1 Recheck occupants and unresolved applications, record archival and exclude the room from active capacity. |
| **Alternative Courses:** | A1. At step 1, select an archived room and restore the same record. Reapply inventory rules without recreating previous applications or tenancies. | |
| **Exceptions:** | E2.1 An active occupant or unresolved application blocks archival. Resolve the dependency before retrying. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Authorized administrative operations use the same protections. Permanent deletion is separate under UC017. | |

# 4 Other Non-functional Requirements {#4-other-non-functional-requirements}

## 4.0 Performance Requirements {#40-performance-requirements}

Directory filters shall return results for the selected criteria. The application shall recheck availability when placing a student even if an earlier view showed a vacancy. Performance evaluation shall record response times for browsing, matching and application decisions with the dataset size, concurrent users and test environment. The baseline establishes no production latency or throughput guarantee.

## 4.1 Safety and Security Requirements {#41-safety-and-security-requirements}

Protected requests shall verify the authenticated account and resource permissions even when a user supplies a direct link. Only authorized reviewers may inspect manual identity files. A listing bill is restricted to the owner, authorized administrators and eligible active tenants. Conversation files require participation. Complaint evidence is restricted to the reporter and authorized reviewers. Deposit evidence and agreements require access to the corresponding record.

The system shall reject stale agreement versions and invalid transitions. A failed placement shall leave no partial tenancy. A change to the listing location or evidence must pass the checks in UC012. The system shall prevent a second conclusion from releasing capacity twice.

## 4.2 Software Quality Attributes {#42-software-quality-attributes}

The system shall distinguish pending, accepted and completed decisions in the interface. Empty histories shall remain distinguishable from denied access. A user correcting evidence shall be able to identify the affected application. Repeated reads of a historical agreement shall preserve the terms accepted for that version.

# 5 Other Requirements {#5-other-requirements}

## 5.1 Database Requirements {#51-database-requirements}

The database shall preserve the relationships between accounts, properties, rooms, applications, agreement versions and tenancies. A room belongs to one property. Archival shall preserve its identifier. Occupancy changes shall be transactional. The system shall exclude archived rooms from active capacity and use only active tenancies for occupancy. An approved application may remain in history after the tenancy concludes.

## 5.2 Language and Regional Settings {#52-language-and-regional-settings}

The interface shall use English and express monetary amounts in Malaysian ringgit to two decimal places. Local business dates shall use Kuala Lumpur time. The last occupancy date is inclusive. A historical record with an unavailable period shall not acquire a fabricated date.

## 5.3 Performance Requirements {#53-performance-requirements}

The verification delay indicator shall distinguish a receipt awaiting review for 48 hours from an expired application. The reporting interface and its exports shall apply the same period and status interpretation. Evaluation shall compare the selected period, cohort and totals across the displayed report and its exports.

## 5.4 Safety and Compliance {#54-safety-and-compliance}

The system shall restrict access to sensitive evidence and remove temporary manual identity review files after a decision. Identity checks and utility evidence support administrative decisions. Neither constitutes a legal finding of ownership. A tenancy conclusion shall preserve authorized historical access and leave refund or forfeiture decisions to the parties.

# Appendix A - REQUIREMENT MODELS {#appendix-a---requirement-models}

The models listed below belong to the previous specification. The [historical crosswalk](../DOC-R1_USE_CASE_PROPOSAL.md) records the changes in scope and numbering. Section 3 defines the current requirements. The earlier models do not establish coverage of V3.

## 1. BUSINESS ACTIVITY DIAGRAM {#1-business-activity-diagram}

[Previous activity diagrams](../diagrams/AD/) await reconciliation with the normal, alternative and exception courses in Section 3.2.

## 2. CLASS DIAGRAM {#2-class-diagram}

The previous [class model](../diagrams/domain_class_diagram.drawio) remains subject to reconciliation with the current property, application and tenancy records.

## 3. SYSTEM SEQUENCE DIAGRAM {#3-system-sequence-diagram}

[Previous system sequence diagrams](../diagrams/SSD/) await reconciliation with the actor actions and system responses in Section 3.2.
