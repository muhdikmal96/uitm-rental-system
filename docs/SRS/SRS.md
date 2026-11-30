# Software Requirements Specification

**For**  
**Rental Accommodation and Housemate Matching System for UiTM Jasin**

**Student Name :** Muhammad Ikmal Bin Russli  
**Number Matrix :** 2025121149  
**Supervisor Name:** En. Mohd Shukor Bin Abd Rahman  
**Version:** 1.2  
**Date:** 29 November 2026

---

# Contents {#contents}

- [Revisions](#revisions)
- [1 Introduction](#1-introduction)
  - [1.1 Document Purpose](#11-document-purpose)
  - [1.2 Product Scope](#12-product-scope)
  - [1.3 Intended Audience and Document Overview](#13-intended-audience-and-document-overview)
  - [1.4 Definitions, Acronyms and Abbreviations](#14-definitions-acronyms-and-abbreviations)
  - [1.5 Document Conventions](#15-document-conventions)
  - [1.6 References and Acknowledgments](#16-references-and-acknowledgments)
    - [1.6.1 References](#161-references)
    - [1.6.2 Acknowledgments](#162-acknowledgments)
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
    - [3.1.1 PlantUML Specification (Draw.io Native)](#311-plantuml-specification-drawio-native)
    - [3.1.2 Mermaid.js Specification (Draw.io Native)](#312-mermaidjs-specification-drawio-native)
    - [3.1.3 Tabular Use Case Summary](#313-tabular-use-case-summary)
  - [3.2 USE CASE DESCRIPTION](#32-use-case-description)
    - [3.2.1 UC001 Register Account](#321-uc001-register-account)
    - [3.2.2 UC002 Send Verification Code](#322-uc002-send-verification-code)
    - [3.2.3 UC003 View Profile](#323-uc003-view-profile)
    - [3.2.4 UC004 Update Profile](#324-uc004-update-profile)
    - [3.2.5 UC005 Verify Landlord](#325-uc005-verify-landlord)
    - [3.2.6 UC006 Create Listing](#326-uc006-create-listing)
    - [3.2.7 UC007 View Listings](#327-uc007-view-listings)
    - [3.2.8 UC008 Update Listing](#328-uc008-update-listing)
    - [3.2.9 UC009 Archive Listing](#329-uc009-archive-listing)
    - [3.2.10 UC010 Resubmit Listing](#3210-uc010-resubmit-listing)
    - [3.2.11 UC011 Verify Listing](#3211-uc011-verify-listing)
    - [3.2.12 UC012: Maintain Room Inventory](#3212-uc012-maintain-room-inventory)
      - [3.2.12.1 UC012.1: Create Room](#32121-uc0121-create-room)
      - [3.2.12.2 UC012.2: View Rooms](#32122-uc0122-view-rooms)
      - [3.2.12.3 UC012.3: Assign Tenant](#32123-uc0123-assign-tenant)
      - [3.2.12.4 UC012.4: Remove Tenant](#32124-uc0124-remove-tenant)
    - [3.2.13 UC013 Apply Rental](#3213-uc013-apply-rental)
    - [3.2.14 UC014 Review Application](#3214-uc014-review-application)
    - [3.2.15 UC015 Accept Agreement](#3215-uc015-accept-agreement)
    - [3.2.16 UC016 Submit Deposit Receipt](#3216-uc016-submit-deposit-receipt)
    - [3.2.17 UC017 Verify Deposit](#3217-uc017-verify-deposit)
    - [3.2.18 UC018 View Accommodation](#3218-uc018-view-accommodation)
    - [3.2.19 UC019 Submit Rent Receipt](#3219-uc019-submit-rent-receipt)
    - [3.2.20 UC020: Manage Rent Ledger](#3220-uc020-manage-rent-ledger)
      - [3.2.20.1 UC020.1: View Rent Ledger](#32201-uc0201-view-rent-ledger)
      - [3.2.20.2 UC020.2: Verify Rent Receipt](#32202-uc0202-verify-rent-receipt)
      - [3.2.20.3 UC020.3: Record Rent Payment](#32203-uc0203-record-rent-payment)
      - [3.2.20.4 UC020.4: Revert Payment Status](#32204-uc0204-revert-payment-status)
    - [3.2.21 UC021 Set Lifestyle Preferences](#3221-uc021-set-lifestyle-preferences)
    - [3.2.22 UC022 Update Matching Priorities](#3222-uc022-update-matching-priorities)
    - [3.2.23 UC023 View Compatible Housemates](#3223-uc023-view-compatible-housemates)
    - [3.2.24 UC024 Send Message](#3224-uc024-send-message)
    - [3.2.25 UC025: Manage Notifications](#3225-uc025-manage-notifications)
      - [3.2.25.1 UC025.1: View Notifications](#32251-uc0251-view-notifications)
      - [3.2.25.2 UC025.2: Manage Preferences](#32252-uc0252-manage-preferences)
    - [3.2.26 UC026: Manage Landlord Accounts](#3226-uc026-manage-landlord-accounts)
      - [3.2.26.1 UC026.1: View Landlord Directory](#32261-uc0261-view-landlord-directory)
      - [3.2.26.2 UC026.2: Suspend Landlord](#32262-uc0262-suspend-landlord)
      - [3.2.26.3 UC026.3: Activate Landlord](#32263-uc0263-activate-landlord)
    - [3.2.27 UC027 Report Landlord](#3227-uc027-report-landlord)
- [4 Other Non-functional Requirements](#4-other-non-functional-requirements)
  - [4.0 Performance Requirements](#40-performance-requirements)
  - [4.1 Safety and Security Requirements](#41-safety-and-security-requirements)
  - [4.2 Software Quality Attributes](#42-software-quality-attributes)
- [5 Other Requirements](#5-other-requirements)
  - [5.1 Database Requirements](#51-database-requirements)
  - [5.2 Language and Regional Settings](#52-language-and-regional-settings)
  - [5.3 Performance Requirements](#53-performance-requirements)
  - [5.4 Safety and Compliance](#54-safety-and-compliance)
- [Appendix A - REQUIREMENT MODELS](#appendix-a--requirement-models)
  - [1. BUSINESS ACTIVITY DIAGRAM](#1-business-activity-diagram)
  - [2. CLASS DIAGRAM](#2-class-diagram)
  - [3. SYSTEM SEQUENCE DIAGRAM](#3-system-sequence-diagram)
---

# Revisions {#revisions}

| Version | Primary Author(s) | Description of Version | Date Completed |
| :---: | :--- | :--- | :---: |
| **1.0** | Muhammad Ikmal Bin Russli | Complete Software Requirements Specification for Rental Accommodation and Housemate Matching System for UiTM Jasin, incorporating 26 canonical use cases, Pyxis two-column tabular specifications, zero-collision master use case diagram, and domain models. | 14 November 2026 |
| **1.1** | Muhammad Ikmal Bin Russli | Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments. | 24 November 2026 |
| **1.2** | Muhammad Ikmal Bin Russli | Integrated all 36 ratified Business Activity Diagram pages (AD001-AD027), Domain Class Diagram (DCD), and 36 ratified System Sequence Diagram pages (SSD001-SSD027) into Appendix A, aligned TOC structure with Pyxis subsections, and evaluated live DOCX TOC page numbers. | 29 November 2026 |
---

# 1 Introduction {#1-introduction}

## 1.1 Document Purpose {#11-document-purpose}

This Software Requirements Specification (SRS) document describes the functional and non-functional requirements of the Rental Accommodation and Housemate Matching System for UiTM Jasin (`uitm-rental-system`), version 1.1. The system is developed to assist Non-Resident (NR) students, private property Landlords, and the *Unit Residensi & Hospitaliti Pelajar* (URHP) administration at Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin. The purpose of this document is to state the complete set of verified requirements for designing, developing, testing, and evaluating the platform.

The Rental Accommodation and Housemate Matching System for UiTM Jasin is designed to replace the unstructured off-campus housing search currently conducted through informal Telegram and WhatsApp chat groups as well as manual record keeping. Existing informal channels expose students to scattered listing information, unverified landlord ownership, and incompatible roommate placements. This platform centralizes property discovery, administrative verification, room tenancy lifecycle tracking, and compatibility-based housemate matching within one governed web system.

This SRS covers the entire operational lifecycle of the system. It encompasses institutional account registration and identity verification, rental property listing publication and administrative approval, room inventory and vacancy tracking, tenancy application, digital agreement acceptance, security deposit verification, monthly rent ledger management, lifestyle-weighted housemate recommendation, in-app communication and notifications, landlord directory moderation, and confidential landlord misconduct reporting.

## 1.2 Product Scope {#12-product-scope}

The Rental Accommodation and Housemate Matching System for UiTM Jasin is a centralized web-based platform serving NR students, landlords, and URHP administrators at UiTM Kampus Jasin. Landlords use the system to register property listings with ownership utility bills, maintain room capacities, review tenancy applications, verify deposit receipts, and track monthly rental ledgers. URHP administrators inspect ownership proof documents, approve or reject property listings, oversee landlord compliance, and audit confidential student complaints.

Non-Resident students authenticate through institutional `@student.uitm.edu.my` Google Single Sign-On with automated 10-digit student ID extraction and patronymic gender detection (with mandatory manual gender confirmation for non-patronymic or unmatched names). The system strictly enforces gender segregation rules across accommodation searches and dynamic tenant locking so a mixed property becomes locked to the gender of its first confirmed occupant. Students also complete an eight-dimension lifestyle profile with customizable priority weights to view ranked compatible housemates.

The system handles full-cycle rental administration, including digital agreement acceptance for 6- or 12-month tenancy terms, pre-generated monthly rental billing schedules, and receipt verification workflows, although direct online payment gateway checkouts remain outside scope (payments occur via direct bank transfer or cash with uploaded receipts). Real-time in-app messaging, configurable notification preferences, and confidential landlord incident reporting ensure transparency, accountability, and safer off-campus housing management for the UiTM Jasin student community.

## 1.3 Intended Audience and Document Overview {#13-intended-audience-and-document-overview}

This document is intended for all stakeholders involved in the development, verification, evaluation, and governance of the Rental Accommodation and Housemate Matching System for UiTM Jasin. Software developers use this specification as the functional blueprint to implement system workflows and validation rules. Quality assurance testers use it to prepare test cases and confirm expected outcomes. Academic supervisors and CSP650 examiners use it to evaluate system completeness, modeling consistency, and compliance with UiTM CS266 standards, while URHP staff and student representatives use it to confirm alignment with off-campus housing procedures.

This document consists of five main sections and one appendix. Section 1 introduces the document purpose, product scope, intended audience, definitions, conventions, references, and stakeholder acknowledgments. Section 2 presents the overall system description, user characteristics, operating environment, constraints, user documentation, and assumptions and dependencies. Section 3 details the functional requirements using the master Use Case Diagram and twenty-seven Use Case Specifications (UC001 through UC027, comprising 40 granular parent and child specifications). Section 4 defines non-functional requirements covering performance, security, and quality attributes, while Section 5 states database and institutional compliance requirements. Appendix A provides the supporting Business Activity Diagrams and System Sequence Diagrams.

Readers should begin with Sections 1 and 2 to understand the institutional context, user roles, and operational boundaries of the system. They may then inspect Sections 3 and 4 to examine specific use case workflows, business rules, exception behaviors, and system quality criteria relevant to their role.

## 1.4 Definitions, Acronyms and Abbreviations {#14-definitions-acronyms-and-abbreviations}

| TERMS | DESCRIPTION |
| :--- | :--- |
| **URHP** | *Unit Residensi & Hospitaliti Pelajar* (Student Residency and Hospitality Unit, formerly known as UPNR), the official university administrative body responsible for off-campus student housing governance at UiTM Jasin. |
| **HEP KJM** | *Bahagian Hal Ehwal Pelajar, Kolej Jasin Melaka*, the Student Affairs and College Unit overseeing residential and non-resident student welfare at UiTM Kampus Jasin. |
| **NR Student** | Non-Resident Student; an enrolled UiTM student residing in private off-campus accommodation. |
| **Landlord** | A residential property owner or authorized property manager registered to advertise rental units to UiTM students. |
| **SSO** | Single Sign-On; user authentication via Google OAuth 2.0 utilizing official `@student.uitm.edu.my` institutional email credentials. |
| **OTP** | One-Time Password; a 6-digit numeric verification code valid for 10 minutes used to verify landlord email ownership during registration. |
| **Dynamic Tenant Locking** | An automated rule whereby a residential property initially set to Any / Mixed gender becomes strictly locked to Male Only or Female Only as soon as the first student occupant is assigned. |
| **Weighted Scoring Model** | A compatibility calculation algorithm that evaluates similarity across eight student lifestyle dimensions multiplied by user-configured priority weights (1 to 3). |
| **PDPA** | Personal Data Protection Act 2010 (Laws of Malaysia Act 709) governing personal identity and housing data privacy. |
| **SRS** | Software Requirements Specification, the complete formal requirements specification presented in this document. |

## 1.5 Document Conventions {#15-document-conventions}

This document follows the IEEE Std 830-1998 standard and UiTM CS266 formatting guidelines for software requirements specifications. The body text uses Times New Roman font size 12 pt, while section headings and table labels appear in bold. Each use case is assigned a unique identifier beginning with `UC` (from `UC001` to `UC027`), and complex umbrella use cases (such as `UC012`, `UC020`, `UC025`, and `UC026`) are decomposed into hierarchical sub-use cases (for example `UC012.1`, `UC020.1`). Non-functional requirements begin with `NFR`, while supporting behavioral models in Appendix A share matching numeric identifiers (`UCD001` through `UCD027` and `SSD001` through `SSD027`). The modal verb "shall" is used wherever a mandatory system capability or constraint is stated.

## 1.6 References and Acknowledgments {#16-references-and-acknowledgments}

### 1.6.1 References

Off-Campus Student Accommodation Requirements Survey (Google Form) conducted among Non-Resident (NR) students of Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin, 2026.

Stakeholder Requirement-Gathering Interview with Cik Sabarina Binti Rosli, Hal Ehwal Pelajar (HEP) Kolej Jasin Melaka (KJM / Unit Kolej), UiTM Cawangan Melaka Kampus Jasin, 2026.

College of Computing, Informatics and Mathematics, UiTM Cawangan Melaka Kampus Jasin, *CS266 / CSP650 Final Year Project Guidelines*, 2026.

IEEE Std 830-1998, *IEEE Recommended Practice for Software Requirements Specifications*, IEEE Computer Society.

Laws of Malaysia, *Personal Data Protection Act 2010 (Act 709)*.

### 1.6.2 Acknowledgments

The author would like to express sincere appreciation to **Cik Sabarina Binti Rosli** from Hal Ehwal Pelajar (HEP) — Kolej Jasin Melaka (KJM / Unit Kolej), UiTM Cawangan Melaka Kampus Jasin, for her time, practical insights, and institutional information shared during the stakeholder interview. The author would also like to thank all **Non-Resident (NR) students of UiTM Kampus Jasin** who participated as respondents in the Google Form requirements survey, providing essential feedback regarding off-campus rental discovery, deposit transparency, and housemate compatibility needs.

---

# 2 Overall Description {#2-overall-description}

## 2.0 Product Perspective {#20-product-perspective}

The `uitm-rental-system` is an independent, specialized web application built to digitize student residential placement around UiTM Jasin. Rather than operating as an unmanaged bulletin board, the system incorporates an institutional governance layer managed by URHP. 

```
+-----------------------------------------------------------------------------------------+
|                                    uitm-rental-system                                   |
|                                                                                         |
|  +--------------------+     +-------------------------------+     +------------------+  |
|  |     STUDENTS       |     |        LANDLORD PORTAL        |     |    URHP ADMIN    |  |
|  | - Directory Search |     | - Listing Self-Service        |     | - Audit Pipeline |  |
|  | - Tenancy Apply    |     | - Room & Tenant Breakdown     |     | - Proof of Owner |  |
|  | - Housemate Match  |     | - Application Approvals       |     | - Rejection Chat |  |
|  +---------+----------+     +---------------+---------------+     +--------+---------+  |
|            |                                |                              |            |
|            +-----------------------+--------+------------------------------+            |
|                                    |                                                    |
|                                    v                                                    |
|                   +---------------------------------+                                   |
|                   |  CORE PLATFORM LOGIC & SECURITY |                                   |
|                   | - RBAC & Institutional Gender   |                                   |
|                   | - Weighted Matching Engine      |                                   |
|                   | - Contextual Chat Messaging     |                                   |
|                   +----------------+----------------+                                   |
|                                    |                                                    |
|                                    v                                                    |
|                   +---------------------------------+                                   |
|                   |   MySQL RELATIONAL DATA STORE   |                                   |
|                   +---------------------------------+                                   |
+-----------------------------------------------------------------------------------------+
```

1. **Student Workspace:** Provides an authenticated gateway for searching verified accommodation, reviewing room occupancy, lodging applications, inspecting personal active tenancy details, calculating rent share, and matching with compatible housemates.
2. **Landlord Workspace:** Grants self-service listing publication, inventory generation, student tenancy assignment, and application review.
3. **URHP Administrative Console:** Serves as the quality-assurance authority, inspecting utility bills, vetting landlord ownership, rejecting unverified listings with mandatory reasoning, and monitoring housing trends.

## 2.1 Product Functionality {#21-product-functionality}

The high-level capabilities of the system comprise:
1. **User Account Registration & Institutional Scoping:** Enforces student registration with `@student.uitm.edu.my` domain, 10-digit student ID, and automatic gender detection.
2. **Profile Management:** Allows actors to inspect personal profiles and update contact numbers, names, or passwords.
3. **Decomposed Listing Management (CRUD):** Enables landlords to create listings with ownership utility bills, view active listings, update property details, delete obsolete records, and resubmit rejected listings.
4. **Room Inventory Management (CRUD):** Provides room auto-generation, custom room additions, tenant allocations, and vacancy updates.
5. **URHP Governance:** Enables administrators to audit utility bills, verify listings, and inspect the landlord registry.
6. **Tenancy Booking & Accommodation Roster:** Enables students to submit room tenancy applications, landlords to review applications, and active tenants to inspect calculated rent shares.
7. **Decomposed Lifestyle Management:** Allows students to set 8 lifestyle preferences and independently update priority weights (1-3) for roommate matchmaking.
8. **Direct Real-Time Communication:** In-app messaging connecting students, landlords, and administrators.

## 2.2 Users and Characteristics {#22-users-and-characteristics}

| User Class | Description | Technical Literacy | Frequency of Use |
| :--- | :--- | :--- | :--- |
| **Landlord** (Left Primary) | Private property owners or house managers advertising rental units to UiTM students. | Low to Moderate (requires simple, clean forms and clear instructions). | Periodic (listing creation, room inventorying, application reviews). |
| **URHP Admin** (Left Primary) | University administrative officers in charge of non-resident housing welfare and safety. | Moderate (proficient with administrative dashboards and digital document audits). | Daily during intake peaks; weekly for routine audit and inquiries. |
| **Student** (Right Primary) | Enrolled UiTM Jasin non-resident undergraduate students seeking housing or housemates. | Moderate to High (proficient with web and mobile platforms). | High during semester intake; weekly during academic term. |

## 2.3 Operating Environment {#23-operating-environment}

* **Server Platform:** PHP 8.2 or higher running on Linux (Ubuntu Server 22.04 LTS / Debian 12) or Windows Server with Apache HTTP Server / Nginx.
* **Web Framework:** Laravel 12.x.
* **Database Management System:** MySQL 8.0+ or MariaDB 10.6+.
* **Client Interface:** Modern responsive web browsers (Google Chrome 110+, Mozilla Firefox 110+, Apple Safari 16+, Microsoft Edge 110+) across desktop, tablet, and mobile displays.
* **Storage Environment:** Local filesystem or cloud object storage for verification documents, property photos, and videos.

## 2.4 Design and Implementation Constraints {#24-design-and-implementation-constraints}

* **Architectural Pattern:** Model-View-Controller (MVC) architectural design pattern.
* **Institutional Domain Enforcement:** All student accounts must be validated against the domain suffix `@student.uitm.edu.my`.
* **Gender Separation Enforcement:** Gender boundaries are mandatory. Male and female students must never be cross-matched or assigned to overlapping non-resident residential units.
* **Document Audit Constraint:** A property listing cannot be published to the public directory without an uploaded ownership verification file (PDF, JPEG, PNG up to 5MB) vetted by URHP.
* **File Upload Limits:** Property images are capped at 10 files (5MB each); property walkthrough videos are capped at 25MB (MP4, MOV, WebM).

## 2.5 User Documentation {#25-user-documentation}

* **Online System Help & Tooltips:** Inline field validations, upload criteria guidance, and lifestyle priority weight explanations.
* **Student User Guide (PDF):** Instructions for searching, tenancy applications, and housemate profile setup.
* **Landlord Operations Manual (PDF):** Guide for property registration, room auto-generation, tenant management, and application handling.
* **URHP Verification Standard Operating Procedure (SOP):** Instructions for evaluating utility bills, approving listings, and recording rejection notices.

## 2.6 Assumptions and Dependencies {#26-assumptions-and-dependencies}

### Assumptions
1. All student users possess active, accessible UiTM student email accounts.
2. Landlords possess legitimate ownership or authorized management of the properties they list, evidenced by recent utility bills (TNB, Syabas, or property tax assessments).
3. Users access the web application via stable internet connections with modern JavaScript-enabled browsers.

### Dependencies
1. **Google OAuth 2.0 API:** Dependency on Google Cloud Identity API availability for Single Sign-On.
2. **Laravel Socialite Package:** Dependency on official Laravel Socialite maintenance for authentication tokens.
3. **Database Server Availability:** Uninterrupted connectivity to MySQL database server for session states and application data.

---

# 3 System Features {#3-system-features}

## 3.1 USE CASE DIAGRAM {#31-use-case-diagram}

In accordance with the faculty's CS266 architectural standard, the Use Case Diagram is configured with:
- **Left Primary Actors:** Landlord and URHP Admin.
- **Right Primary / Secondary Actor:** Student.
- **Centered Vertical System Boundary:** All functional use cases aligned in a single vertical column.
- **Clean Decomposition:** Login is eliminated (handled via session preconditions); generic "Manage" blocks are deconstructed into explicit operational CRUD use cases.
- **Minimal Relationships:** Master use-case diagrams focus on direct primary actor associations with the system boundary (no drawn extension edges, preventing visual clutter). Domain extensions discussed textually (such as `UC010 Resubmit Listing` extending `UC008 Update Listing`) are documented in tabular specifications and detailed use-case descriptions.

### 3.1.1 PlantUML Specification (Draw.io Native)

To import into Draw.io: Select `Arrange` $
ightarrow$ `Insert` $
ightarrow$ `Advanced` $
ightarrow$ `PlantUML`, and paste the following snippet:

```plantuml
@startuml
left to right direction
skinparam packageStyle rectangle
skinparam actorStyle awesome
skinparam defaultFontName Arial
skinparam shadowing false
skinparam roundcorner 8

actor "Landlord" as Landlord
actor "URHP Admin" as Admin
actor "Student" as Student

rectangle "Rental Accommodation and Housemate Matching System for UiTM Jasin" {
  usecase "UC001: Register Account" as UC001
  usecase "UC002: Send Verification Code" as UC002
  usecase "UC003: View Profile" as UC003
  usecase "UC004: Update Profile" as UC004
  usecase "UC005: Verify Landlord" as UC005
  usecase "UC006: Create Listing" as UC006
  usecase "UC007: View Listings" as UC007
  usecase "UC008: Update Listing" as UC008
  usecase "UC009: Archive Listing" as UC009
  usecase "UC010: Resubmit Listing" as UC010
  usecase "UC011: Verify Listing" as UC011
  usecase "UC012: Maintain Room Inventory" as UC012
  usecase "UC013: Apply Rental" as UC013
  usecase "UC014: Review Application" as UC014
  usecase "UC015: Accept Agreement" as UC015
  usecase "UC016: Submit Deposit Receipt" as UC016
  usecase "UC017: Verify Deposit" as UC017
  usecase "UC018: View Accommodation" as UC018
  usecase "UC019: Submit Rent Receipt" as UC019
  usecase "UC020: Manage Rent Ledger" as UC020
  usecase "UC021: Set Lifestyle Preferences" as UC021
  usecase "UC022: Update Matching Priorities" as UC022
  usecase "UC023: View Compatible Housemates" as UC023
  usecase "UC024: Send Message" as UC024
  usecase "UC025: Manage Notifications" as UC025
  usecase "UC026: Manage Landlord Accounts" as UC026
  usecase "UC027: Report Landlord" as UC027
}

' Supporting Included Use Case
UC001 ..> UC002 : <<include>>

' Left Primary Actors
Landlord --> UC001
Landlord --> UC003
Landlord --> UC004
Landlord --> UC005
Landlord --> UC006
Landlord --> UC007
Landlord --> UC008
Landlord --> UC009
Landlord --> UC010
Landlord --> UC012
Landlord --> UC014
Landlord --> UC017
Landlord --> UC020
Landlord --> UC024
Landlord --> UC025

Admin --> UC003
Admin --> UC004
Admin --> UC005
Admin --> UC007
Admin --> UC009
Admin --> UC011
Admin --> UC024
Admin --> UC025
Admin --> UC026

' Right Primary Actor
UC001 <-- Student
UC003 <-- Student
UC004 <-- Student
UC007 <-- Student
UC013 <-- Student
UC015 <-- Student
UC016 <-- Student
UC018 <-- Student
UC019 <-- Student
UC021 <-- Student
UC022 <-- Student
UC023 <-- Student
UC024 <-- Student
UC025 <-- Student
UC027 <-- Student
@enduml
```

### 3.1.2 Mermaid.js Specification (Draw.io Native)

To import into Draw.io: Select `Arrange` $
ightarrow$ `Insert` $
ightarrow$ `Advanced` $
ightarrow$ `Mermaid`, and paste the following snippet:

```mermaid
flowchart LR
    %% Left Primary Actors
    subgraph LeftActors [" "]
        direction TB
        Landlord["fa:fa-home Landlord"]
        Admin["fa:fa-user-shield URHP Admin"]
    end

    %% Centered Vertical System Boundary
    subgraph SystemBoundary ["Rental Accommodation and Housemate Matching System for UiTM Jasin"]
        direction TB
        UC001(["UC001: Register Account"])
        UC002(["UC002: Send Verification Code"])
        UC003(["UC003: View Profile"])
        UC004(["UC004: Update Profile"])
        UC005(["UC005: Verify Landlord"])
        UC006(["UC006: Create Listing"])
        UC007(["UC007: View Listings"])
        UC008(["UC008: Update Listing"])
        UC009(["UC009: Archive Listing"])
        UC010(["UC010: Resubmit Listing"])
        UC011(["UC011: Verify Listing"])
        UC012(["UC012: Maintain Room Inventory"])
        UC013(["UC013: Apply Rental"])
        UC014(["UC014: Review Application"])
        UC015(["UC015: Accept Agreement"])
        UC016(["UC016: Submit Deposit Receipt"])
        UC017(["UC017: Verify Deposit"])
        UC018(["UC018: View Accommodation"])
        UC019(["UC019: Submit Rent Receipt"])
        UC020(["UC020: Manage Rent Ledger"])
        UC021(["UC021: Set Lifestyle Preferences"])
        UC022(["UC022: Update Matching Priorities"])
        UC023(["UC023: View Compatible Housemates"])
        UC024(["UC024: Send Message"])
        UC025(["UC025: Manage Notifications"])
        UC026(["UC026: Manage Landlord Accounts"])
        UC027(["UC027: Report Landlord"])
    end

    %% Right Primary Actor
    subgraph RightActors [" "]
        direction TB
        Student["fa:fa-user-graduate Student"]
    end

    %% Supporting Included Use Case
    UC001 -.->|"<<include>>"| UC002

    %% Left Actor Associations
    Landlord --- UC001
    Landlord --- UC003
    Landlord --- UC004
    Landlord --- UC005
    Landlord --- UC006
    Landlord --- UC007
    Landlord --- UC008
    Landlord --- UC009
    Landlord --- UC010
    Landlord --- UC012
    Landlord --- UC014
    Landlord --- UC017
    Landlord --- UC020
    Landlord --- UC024
    Landlord --- UC025

    Admin --- UC003
    Admin --- UC004
    Admin --- UC005
    Admin --- UC007
    Admin --- UC009
    Admin --- UC011
    Admin --- UC024
    Admin --- UC025
    Admin --- UC026

    %% Right Actor Associations
    UC001 --- Student
    UC003 --- Student
    UC004 --- Student
    UC007 --- Student
    UC013 --- Student
    UC015 --- Student
    UC016 --- Student
    UC018 --- Student
    UC019 --- Student
    UC021 --- Student
    UC022 --- Student
    UC023 --- Student
    UC024 --- Student
    UC025 --- Student
    UC027 --- Student
```

### 3.1.3 Tabular Use Case Summary

| No. | Use Case ID | Use Case Name | Primary Actor(s) | Operational Description |
| :---: | :---: | :--- | :--- | :--- |
| **1** | **UC001** | Register Account | Student, Landlord | Creates user accounts enforcing institutional domain and 10-digit student ID (`<<include>>` UC002 for landlord OTP). |
| **2** | **UC002** | Send Verification Code | System (triggered by UC001) | Dispatches compulsory 6-digit One-Time Password (OTP) via email during landlord account registration (`<<include>>`). |
| **3** | **UC003** | View Profile | Student, Landlord, URHP Admin | Retrieves personal profile attributes, roles, and institutional details. |
| **4** | **UC004** | Update Profile | Student, Landlord, URHP Admin | Modifies user contact phone numbers, names, avatar, or passwords; no self-service account deletion. |
| **5** | **UC005** | Verify Landlord | Landlord, URHP Admin | Validates landlord identity via automated face verification and IC match or manual administrative review. |
| **6** | **UC006** | Create Listing | Landlord | Submits property details, photos, video walkthrough, and proof of ownership utility bill. |
| **7** | **UC007** | View Listings | Student, Landlord, URHP Admin | Browses rental directories with multi-attribute filtering and institutional gender isolation. |
| **8** | **UC008** | Update Listing | Landlord | Modifies rental fees, furnishing condition, photos, or listing descriptions. |
| **9** | **UC009** | Archive Listing | Landlord, URHP Admin | Withdraws listing from advertising via reversible archival without destructive deletion; supports safe restore. |
| **10** | **UC010** | Resubmit Listing | Landlord | Re-uploads corrected ownership documents following administrative rejection (`<<extend>>` UC008). |
| **11** | **UC011** | Verify Listing | URHP Admin | Audits utility bills; approves listings to go live or rejects with actionable feedback. |
| **12** | **UC012** | Maintain Room Inventory | Landlord | Cohesively inspects rooms, creates/generates room slots, assigns tenants, and removes occupants. |
| **13** | **UC013** | Apply Rental | Student | Lodges tenancy booking with fixed 6-month or 12-month duration, derived end date, and continuous holiday rent notice. |
| **14** | **UC014** | Review Application | Landlord | Evaluates pending applications, approves tenancy, and issues rental agreement terms. |
| **15** | **UC015** | Accept Agreement | Student | Reviews standard tenancy clauses and digitally accepts terms without uncertified legal claims. |
| **16** | **UC016** | Submit Deposit Receipt | Student | Uploads security deposit bank transfer payment slip to progress approved tenancy agreement to landlord audit. |
| **17** | **UC017** | Verify Deposit | Landlord | Landlord audits uploaded deposit receipt, activates tenancy, and pre-generates 6 or 12 monthly rent ledger cycles. |
| **18** | **UC018** | View Accommodation | Student | Displays assigned room, landlord info, active co-tenants, and dynamic rent shares. |
| **19** | **UC019** | Submit Rent Receipt | Student | Uploads proof of monthly rental bank transfer against scheduled billing cycles for landlord verification. |
| **20** | **UC020** | Manage Rent Ledger | Landlord | Inspects billing cycles, verifies submitted receipts, records external payments, and corrects payment states. |
| **21** | **UC021** | Set Lifestyle Preferences | Student | Records baseline living habits across 8 behavioral dimensions. |
| **22** | **UC022** | Update Matching Priorities | Student | Configures priority weights (1-3) across the 8 behavioral dimensions. |
| **23** | **UC023** | View Compatible Housemates | Student | Ranks same-gender roommates using the normalized Weighted Scoring Model. |
| **24** | **UC024** | Send Message | Student, Landlord, URHP Admin | Dispatches real-time messages with contextual inquiry cards for rooms and housemates. |
| **25** | **UC025** | Manage Notifications | Student, Landlord, URHP Admin | Displays in-app notifications, marks read status, and configures event notification channel preferences. |
| **26** | **UC026** | Manage Landlord Accounts | URHP Admin | Inspects landlord directory, suspends non-compliant landlord accounts with audit reasons, and reinstates accounts. |
| **27** | **UC027** | Report Landlord | Student | Submits a confidential report about suspected Landlord misconduct with category, incident description, optional property reference, and supporting evidence. |

## 3.2 USE CASE DESCRIPTION {#32-use-case-description}

### 3.2.1 UC001 Register Account {#321-uc001-register-account}

| Use Case ID: | UC001 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Register Account | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 July 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student, Landlord | |
| :--- | :--- | :--- |
| **Description:** | Registers a new user account through two dedicated authentication channels: Landlord email registration with a 6-digit One-Time Password (OTP) verification, and Student institutional Google Single Sign-On (SSO) restricted to @student.uitm.edu.my email domains with automatic 10-digit student ID extraction, patronymic/name-prefix gender classification, and mandatory manual gender confirmation fallback when patronymic tokens are absent. | |
| **Preconditions:** | The actor is an unauthenticated guest user navigating to the registration interface. | |
| **Postconditions:** | A verified user account is created in the system; user session is authenticated; Landlord is directed to the Landlord Dashboard; Student is directed to the Accommodation Directory (or the mandatory Gender Confirmation screen if gender could not be detected automatically). | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  typically upon initial user onboarding. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Registration page.<br>2. Selects the Landlord registration channel.<br>3. Enters Full Name, Email, Phone Number, Password, and Password Confirmation.<br>4. Submits the registration form.<br>5. Enters the 6-digit OTP code received in email into verification form and submits. | 1.1 Displays registration options for Landlord and Student.<br>2.1 Renders the Landlord registration form with required input fields.<br>3.1 Captures form input values.<br>4.1 Validates form inputs for required syntax and password complexity.<br>4.2 Checks email uniqueness in the system.<br>4.3 Generates a secure 6-digit OTP verification code with an expiration timestamp.<br>4.4 System invokes UC002 Send Verification Code to dispatch a 6-digit OTP code to the landlord's email address.<br>4.5 Displays the OTP verification interface.<br>5.1 Validates the submitted OTP against the stored code and expiration timestamp.<br>5.2 Saves the new landlord account with verified email status in the system.<br>5.3 Authenticates the user session and directs the user to the Landlord Dashboard with a confirmation message. |
| **Alternative Courses:** | A1: Student Google SSO Registration:<br>1. Student clicks 'Sign in with Google' button.<br>2. System redirects to the Google institutional authentication portal.<br>3. Student authenticates using official UiTM Google student credentials.<br>4. System validates that the email domain strictly ends with @student.uitm.edu.my.<br>5. System extracts the 10-digit Student ID from the email address and detects student gender using patronymic indicators (BIN, BINTI, BT, BTE, A/L, A/P, S/O, D/O) and recognized name prefixes.<br>6. If gender is detected, system creates a verified student account, authenticates the session, and directs the student to the Accommodation Directory.<br><br>A2: Mandatory Gender Confirmation Fallback (Non-Patronymic or Unmatched Student Names):<br>1. If automatic detection in A1 step 5 returns null (such as Chinese, Sabah/Sarawak, or non-patronymic student names lacking BIN, BINTI, A/L, or A/P), system saves the verified student account with gender left unset and authenticates the session.<br>2. System locks access to accommodation listings and redirects the student to the mandatory Gender Confirmation interface.<br>3. Student selects confirmed gender (Male or Female) and submits.<br>4. System validates selection, saves the confirmed gender onto the student profile, and redirects the student to the Accommodation Directory. | |
| **Exceptions:** | E4.1: Password or Input Validation Failure: If required fields are missing or password fields fail complexity criteria or do not match during step 4.1, the system halts registration and displays an inline validation alert.<br>E4.2: Duplicate Email Address: If the entered email already exists in the system during step 4.2, the system rejects submission with an error message: 'The email address is already registered.'<br>E5.1: Invalid or Expired OTP: If the entered OTP code is incorrect or has expired during step 5.1, the system prompts the user to re-enter the code or request a new OTP.<br>EA1.4: Non-UiTM Student Email: If a user attempts student Google SSO registration with a non-institutional email during A1 step 4, the system rejects access: 'Access restricted: Registration requires an official UiTM student email ending with @student.uitm.edu.my'. | |
| **Includes:** | UC002 Send Verification Code (invoked during Step 4.4 for compulsory landlord OTP email dispatch) | |
| **Notes and Issues:** | Automatic patronymic and name-prefix classification, paired with the mandatory Gender Confirmation fallback for non-Malay or non-patronymic student names, ensures institutional gender segregation policies for accommodation are strictly maintained from initial registration. | |

---

### 3.2.2 UC002 Send Verification Code {#322-uc002-send-verification-code}

| Use Case ID: | UC002 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send Verification Code | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 23 November 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | System (Supporting Use Case invoked by UC001 Register Account) | |
| :--- | :--- | :--- |
| **Description:** | Generates and dispatches a secure 6-digit One-Time Password (OTP) verification code via email to validate landlord email ownership during account registration. | |
| **Preconditions:** | UC001 Register Account invokes this supporting use case upon successful validation of landlord registration form inputs. | |
| **Postconditions:** | A secure 6-digit OTP code is stored with expiration timestamp in the system and dispatched to the landlord's registered email address. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  upon every landlord email registration attempt or OTP resend request. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. (Invoked by UC001 Register Account during landlord registration step 4.4). | 1.1 Generates a cryptographically secure 6-digit numeric OTP code.<br>1.2 Stores OTP code record with a 10-minute expiration timestamp in verification code storage.<br>1.3 Renders the official UiTM landlord verification email template containing the OTP code and security guidelines.<br>1.4 Dispatches email message to the recipient address via mail transport service (landlord verification notification service).<br>1.5 Returns execution control to UC001. |
| **Alternative Courses:** | A1: Resend OTP Code: Landlord requests a new code after expiration; system invalidates prior OTP and invokes UC002 to generate and dispatch a fresh code. | |
| **Exceptions:** | E1.4: Mail Transport Failure: If the mail server encounters a connection timeout or delivery rejection during step 1.4, the system logs the error and notifies UC001 to prompt the user to retry. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Compulsory supporting use case included by UC001 (`<<include>>`) for landlord email validation. Does not apply to student Google SSO registration. | |

---

### 3.2.3 UC003 View Profile {#323-uc003-view-profile}

| Use Case ID: | UC003 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Retrieves and displays personal account profile information, contact numbers, email address, assigned role, avatar photo, and academic identifier for authenticated users. | |
| **Preconditions:** | 1. Actor must be authenticated and logged into the system.<br>2. User account record exists in the system. | |
| **Postconditions:** | The system successfully displays the user's current profile details on the Profile page. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent  -  typically whenever a user checks settings or account status. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks the user profile icon or avatar in the navigation bar.<br>2. Selects 'View Profile'. | 1.1 System verifies active user session and displays user account menu.<br>2.1 System retrieves account attributes and displays the Profile page showing personal attributes, contact details, role badge, and read-only institutional identifiers. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1.1: Expired Session: If the user session has expired during step 1.1, the system redirects to the login screen with an alert: 'Your session has expired. Please log in again.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Sensitive fields such as Role and Student ID are displayed in read-only format to prevent unauthorized modifications. | |

---

### 3.2.4 UC004 Update Profile {#324-uc004-update-profile}

| Use Case ID: | UC004 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Updates editable personal profile information including full name, contact telephone number, and avatar profile picture. | |
| **Preconditions:** | 1. Actor must be authenticated and logged into the system.<br>2. User navigates to the profile editing interface. | |
| **Postconditions:** | 1. Updated profile information and avatar image are successfully saved in the system and system storage.<br>2. The system displays confirmation that the update was successful.<br>3. The user interface reflects the updated information. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  typically when personal contact details or photo need updating. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Edit Profile section.<br>2. Modifies Full Name or Contact Phone Number.<br>3. Uploads a new profile picture file.<br>4. Clicks the 'Save Changes' button. | 1.1 Displays the editable profile form pre-filled with current account information.<br>2.1 Captures updated text inputs.<br>3.1 Validates avatar image format (JPEG, PNG, WebP) and file size (up to 5MB).<br>3.2 Saves the uploaded image file in system storage.<br>4.1 Validates name and telephone syntax.<br>4.2 Preserves the original institutional student email address for student accounts to maintain domain integrity.<br>4.3 Saves updated profile data in the system.<br>4.4 Displays a confirmation notification: 'Profile updated successfully.' |
| **Alternative Courses:** | A1: Email Update by Landlord: If a Landlord modifies their email address, the system resets the email verification status and prompts for OTP re-verification. | |
| **Exceptions:** | E3.1: Invalid Avatar Format or Size: If the uploaded avatar exceeds 5MB or has an unsupported format during step 3.1, the system displays an error: 'The avatar must be an image (JPEG, PNG, WebP) not exceeding 5MB.'<br>E4.1: Invalid Contact Number: If phone number syntax is invalid during step 4.1, the system displays an inline validation alert. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Password updates are decoupled and handled independently via dedicated account security verification. Self-service account deletion is prohibited to preserve institutional audit trails and system data integrity; account governance is strictly administered under UC026 Manage Landlord Accounts. | |

---

### 3.2.5 UC005 Verify Landlord {#325-uc005-verify-landlord}

| Use Case ID: | UC005 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 July 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Verifies landlord identity through automated biometric Electronic Know-Your-Customer (e-KYC) matching, cross-referencing an uploaded government-issued MyKad identity card with a live webcam snapshot selfie against a facial recognition similarity threshold. | |
| **Preconditions:** | The actor is authenticated as a Landlord with unverified identity status. | |
| **Postconditions:** | 1. Landlord identity verification status is updated to verified in the system.<br>2. A verified landlord badge is granted.<br>3. Full property listing publishing privileges are unlocked. | |
| **Priority:** | High | |
| **Frequency of Use:** | Once per landlord onboarding lifecycle. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Identity Verification section on the Landlord Dashboard.<br>2. Uploads scanned MyKad identity card image file.<br>3. Activates device webcam and captures live front-facing snapshot selfie.<br>4. Clicks 'Submit for Biometric Verification' button. | 1.1 Displays the biometric verification interface and webcam camera viewfinder.<br>2.1 Validates identity document file format (JPEG, PNG) and file size (up to 5MB).<br>2.2 Stores temporary document image in secure local storage.<br>3.1 Captures live snapshot data and stores temporary selfie image.<br>4.1 Detects clear facial landmarks in both the uploaded identity card photo and live selfie and computes biometric similarity.<br>4.2 Verifies that the similarity score satisfies the verification threshold.<br>4.3 Updates landlord identity status to verified in the system.<br>4.4 Removes temporary selfie image from storage to protect user privacy.<br>4.5 Displays a success confirmation message: 'Biometric identity verified successfully.' |
| **Alternative Courses:** | A1: Request Manual Administrative Review: If biometric automated confidence falls below the automated threshold, the landlord selects 'Request Manual Review'; the system queues the verification request for manual inspection by URHP Admin. | |
| **Exceptions:** | E1.1: Camera Access Denied: If webcam permissions are not granted when initializing step 1.1, the system prompts the user to enable camera access in their browser.<br>E4.1: No Face Detected: If the system cannot detect a clear face in either the identity card or live selfie during step 4.1, the system prompts: 'Face detection failed: Please ensure an unobstructed, clearly visible face photo.'<br>E4.2: Facial Mismatch: If facial comparison does not satisfy the similarity threshold in step 4.2, the system displays: 'Face verification did not meet the similarity threshold. Please ensure adequate lighting and retake your selfie.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Biometric verification prevents fraudulent and impersonated rental listings, protecting students from off-campus rental scams. | |

---

### 3.2.6 UC006 Create Listing {#326-uc006-create-listing}

| Use Case ID: | UC006 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 July 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Submits a new rental accommodation listing including property title, description, address, monthly rent, deposit requirement, distance to campus, furnishing status, amenities, property photos, walkthrough video, and proof-of-ownership utility bill for administrative verification. | |
| **Preconditions:** | The actor is authenticated as Landlord and identity verification requirements are satisfied. | |
| **Postconditions:** | A new rental listing record with Pending Verification status is created in the system; uploaded media and verification documents are saved in system storage. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a landlord introduces a new accommodation unit into the system. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks 'Add New Property' on the Landlord Dashboard.<br>2. Enters listing Title, Description, Address, Monthly Rent, Deposit Amount, and Campus Distance.<br>3. Selects Furnishing Level (Fully Furnished, Partially Furnished, Unfurnished) and checks available amenities.<br>4. Uploads official ownership verification document (utility bill or assessment tax receipt, up to 5MB).<br>5. Uploads property gallery photos (1 to 10 images) and optional walkthrough video (up to 25MB).<br>6. Submits the property listing form. | 1.1 Displays the multi-part property creation form.<br>2.1 Captures and validates textual and numeric inputs.<br>3.1 Records selected amenities and accommodation attributes.<br>4.1 Validates verification document format (PDF, JPEG, PNG) and stores file in secure storage.<br>5.1 Validates that at least one property photo is provided.<br>5.2 Validates uploaded image counts (maximum 10 photos) and optional walkthrough video size (up to 25MB).<br>5.3 Stores media files in property storage and assigns cover thumbnail.<br>6.1 Creates property listing record with Pending Verification status in the system.<br>6.2 Directs landlord to the Room Inventory configuration screen with a confirmation message: 'Listing submitted successfully. Please configure your room inventory.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E4.1: Missing or Invalid Ownership Document: If the landlord omits an ownership proof document or uploads an unsupported format during step 4.1, the system halts submission with an error: 'Proof of ownership document is required.'<br>E5.1: Missing Property Images: If no photos are uploaded during step 5.1, the system prompts: 'At least one property photo must be provided.'<br>E5.2: File Limit Exceeded: If uploaded images exceed 10 files or video exceeds 25MB during step 5.2, the system displays an upload limit error. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | New listings remain hidden from student search results until audited and approved by URHP Admin. | |

---

### 3.2.7 UC007 View Listings {#327-uc007-view-listings}

| Use Case ID: | UC007 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Listings | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 July 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Displays the rental accommodation catalog with role-based filtering: Students view verified active listings filtered by institutional gender boundaries, budget, and distance; Landlords view their owned listing portfolio; URHP Admins view the master directory. | |
| **Preconditions:** | The actor navigates to the accommodation catalog interface. | |
| **Postconditions:** | Matching property listings are retrieved from the system and displayed with photos, monthly rent, vacancy status, and amenities. | |
| **Priority:** | High | |
| **Frequency of Use:** | Very Frequent  -  primary discovery catalog for students and portfolio dashboard for landlords. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Accommodation Directory.<br>2. Applies search keywords, maximum rent filter, furnishing type, or sorting order (lowest price, most vacancies, nearest campus).<br>3. Browses displayed property cards.<br>4. Selects a specific listing card to view detailed specifications. | 1.1 Identifies actor role and authentication state.<br>2.1 For student actors, filters listings to show only verified properties matching the student's gender category.<br>2.2 For landlord actors, retrieves properties owned by the authenticated landlord.<br>2.3 For admin actors, retrieves all registered listings across the system.<br>2.4 Calculates real-time room vacancy numbers across active tenancy records.<br>3.1 Displays paginated listing cards showing cover photos, monthly rent, campus distance, and vacancy badges.<br>4.1 Displays the comprehensive Property Details page. |
| **Alternative Courses:** | A1: Landlord Views Portfolio: Landlord navigates to owned listings; system displays properties categorized by status (Verified, Pending Verification, Rejected).<br>A2: URHP Admin Views Directory: URHP Admin navigates to master inventory; system displays all listings with moderation and verification controls. | |
| **Exceptions:** | E3.1: No Matching Listings Found: If zero properties match the applied filters when rendering results in step 3.1, the system displays an informative empty state: 'No accommodation listings match your selected search criteria.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Strict institutional gender filtering ensures that male students cannot view female-only properties and female students cannot view male-only properties. | |

---

### 3.2.8 UC008 Update Listing {#328-uc008-update-listing}

| Use Case ID: | UC008 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 02 August 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Modifies details of an existing rental listing, such as property description, rental rates, deposit amounts, furnishing levels, amenities, and property photos. | |
| **Preconditions:** | The actor is authenticated as Landlord and owns the selected property listing. | |
| **Postconditions:** | Listing details are updated in the system; if core structural or ownership changes occur, the listing is flagged for re-verification. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  when property details or rental terms change. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Landlord Properties dashboard.<br>2. Selects 'Edit Listing' on a specific property.<br>3. Modifies rental price, description, amenities, or uploads replacement photos.<br>4. Clicks the 'Save Changes' button. | 1.1 Verifies landlord ownership and retrieves owned property listings.<br>2.1 Displays property edit form pre-filled with existing data.<br>3.1 Validates updated inputs and media files.<br>4.1 Saves updated property data in the system.<br>4.2 Displays confirmation: 'Property listing updated successfully.' |
| **Alternative Courses:** | A1: Price Adjustment: If only rental price is updated without structural modification, verification status remains active. | |
| **Exceptions:** | E1.1: Unauthorized Modification: If a landlord attempts to edit a listing owned by another account during step 1.1, the system denies access with an authorization error.<br>E3.1: Validation Error: If required fields are omitted or numeric inputs such as monthly rent are negative during step 3.1, the system highlights inline validation errors. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Property ownership documents cannot be swapped silently; document revisions follow UC010. | |

---

### 3.2.9 UC009 Archive Listing {#329-uc009-archive-listing}

| Use Case ID: | UC009 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Archive Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 August 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows a landlord or URHP Admin to archive an existing rental listing from the active directory without destructive deletion, withdrawing advertising while preserving historical records, or to safely restore an archived listing. | |
| **Preconditions:** | The actor is authenticated with appropriate ownership or administrative moderation privileges. | |
| **Postconditions:** | The property listing is archived (archival timestamp is timestamped) or restored (archival timestamp is cleared) in the system and its discoverability status is updated accordingly. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  when withdrawing or restoring property advertising. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Landlord Properties dashboard.<br>2. Selects 'Archive Listing' on the target property.<br>3. Confirms archival in the confirmation prompt. | 1.1 Displays list of manageable property listings.<br>2.1 Displays confirmation prompt informing that advertising will be withdrawn while historical tenancy and ledger records are preserved.<br>3.1 Verifies that no active student tenancy contracts exist for the property.<br>3.2 Updates archival timestamp in the system (archive action).<br>3.3 Filters property out from public student directory discovery scopes (directory discovery).<br>3.4 Displays confirmation message: 'Listing archived successfully.' |
| **Alternative Courses:** | A1: Restore Archived Listing:<br>1. Landlord locates listing under archived filter and clicks 'Restore Listing'.<br>2. System verifies landlord identity and approval status remain valid.<br>3. System resets archival timestamp to null (restore action).<br>4. System restores property visibility in the public directory.<br>5. System displays confirmation: 'Listing restored successfully.'<br><br>A2: URHP Admin Moderation Archival: URHP Admin archives a non-compliant listing; system updates archival timestamp and dispatches explanatory notification to the landlord. | |
| **Exceptions:** | E3.1: Active Tenancy Exists: If the property has active student tenants or signed contracts during step 3.1, the system blocks archival: 'Cannot archive property with active tenancy contracts.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Reversible archival replaces destructive deletion, preserving institutional audit compliance and relational integrity across room tenants and rent ledger records. | |

---

### 3.2.10 UC010 Resubmit Listing {#3210-uc010-resubmit-listing}

| Use Case ID: | UC010 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Resubmit Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 August 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows a landlord to review administrative rejection notes, rectify missing or invalid ownership documents, and resubmit a rejected property listing for URHP verification. | |
| **Preconditions:** | The property listing has Rejected status with recorded administrative rejection feedback. | |
| **Postconditions:** | Property status is updated from Rejected to Pending Verification in the system; audit notification is dispatched to URHP Admin. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  following an administrative rejection. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Rejected Listings section on the Landlord Dashboard.<br>2. Selects 'Rectify and Resubmit' on the rejected listing.<br>3. Uploads a corrected proof-of-ownership document (e.g. updated utility bill).<br>4. Enters rectification notes and clicks 'Resubmit for Review'. | 1.1 Displays rejected properties with administrative rejection reasons.<br>2.1 Displays listing edit form highlighting the rejection feedback.<br>3.1 Validates uploaded document format and size (up to 5MB).<br>3.2 Replaces previous verification document in storage.<br>4.1 Updates property status to Pending Verification in the system.<br>4.2 Records resubmission timestamp and rectification notes.<br>4.3 Dispatches an audit notification to URHP Admin.<br>4.4 Displays confirmation: 'Listing resubmitted successfully for administrative review.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Missing or Invalid Replacement Document: If the landlord omits an updated document or uploads an invalid file during step 3.1, the system prompts: 'Please upload an updated verification document.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Extends UC008 Update Listing by introducing document rectification and administrative status transition. | |

---

### 3.2.11 UC011 Verify Listing {#3211-uc011-verify-listing}

| Use Case ID: | UC011 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 August 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Audits submitted property ownership documents (utility bills, assessment tax receipts) against registered landlord identity records, and either approves the listing to go live or rejects it with structured feedback. | |
| **Preconditions:** | URHP Admin is authenticated and navigating the URHP Verification Queue. | |
| **Postconditions:** | Property listing status is updated to Verified (published) or Rejected in the system; notification is dispatched to the landlord. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  regular administrative moderation workflow. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Property Verification Queue.<br>2. Selects a pending listing for review.<br>3. Audits the utility bill name, address, and account against landlord identity records.<br>4. Selects 'Approve Listing' and confirms. | 1.1 Retrieves and displays pending property listings ordered by submission timestamp.<br>2.1 Displays property details, uploaded media, and proof-of-ownership document.<br>3.1 Displays verification decision controls (Approve / Reject).<br>4.1 Updates property status to Verified in the system.<br>4.2 Publishes listing to the active public student directory.<br>4.3 Dispatches an approval notification to the landlord.<br>4.4 Displays confirmation: 'Property listing approved and published successfully.' |
| **Alternative Courses:** | A1: Reject Listing with Feedback:<br>1. URHP Admin selects 'Reject Listing'.<br>2. URHP Admin enters specific rejection reason (e.g. 'Utility bill address does not match property location').<br>3. System validates that rejection reason is non-empty.<br>4. System updates property status to Rejected in the system, stores feedback, and notifies landlord with actionable rectification guidance. | |
| **Exceptions:** | EA1.3: Missing Rejection Reason: If URHP Admin attempts rejection without providing feedback during A1 step 3, the system halts rejection and requires input: 'Rejection reason is required.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Ensures off-campus accommodation meets institutional safety, legitimacy, and student welfare standards. | |

---

### 3.2.12 UC012: Maintain Room Inventory {#3212-uc012-maintain-room-inventory}

| Use Case ID: | UC012 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Maintain Room Inventory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manage room inventory within an owned rental property. This use case covers creating rooms, viewing room inventory, assigning tenants, and concluding tenancies, which are described in UC012.1, UC012.2, UC012.3, and UC012.4. | |
| **Preconditions:** | The actor is authenticated as Landlord and owns the selected property. | |
| **Postconditions:** | Room records are created, displayed, assigned, or concluded in the system; real-time property capacity and vacancy numbers are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - during listing setup and whenever room occupancy changes. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Rental rates and gender policies are defined at property level and inherited by rooms.<br>• Deleting an occupied room is strictly prevented; tenancies must be concluded first.<br>• Financial history and rent ledgers are permanently preserved when tenancies conclude. | |

---

#### 3.2.12.1 UC012.1: Create Room {#32121-uc0121-create-room}

| Use Case ID: | UC012.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Room | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to add a new room unit with room name and capacity (1 to 6 persons) to property room inventory. | |
| **Preconditions:** | 1. The Landlord is authenticated and logged in.<br>2. The target property exists and is owned by the authenticated Landlord. | |
| **Postconditions:** | The new room is added to room inventory with active status, and property total capacity and vacancy are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Low - during initial property listing setup or room re-configuration. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab of an owned property.<br>2. Landlord selects Add Custom Room.<br>3. Landlord enters Room Name and Capacity (integer between 1 and 6), then selects Save. | 1.1 System displays room inventory management view.<br>2.1 System displays room creation form modal.<br>3.1 System validates that room name is provided (max 100 characters) and capacity is between 1 and 6.<br>3.2 System saves room details in room inventory with shared room mode associated with the property.<br>3.3 System recalculates total property capacity and vacancy.<br>3.4 System displays confirmation: 'New room added successfully.' |
| **Alternative Courses:** | A1: Auto-Generate Rooms: When property has zero configured rooms, landlord selects 'Auto-Generate Rooms'; system automatically creates rooms from 1 to property room count with standard 2-person capacity (Master Bedroom, Bedroom 2, Bedroom 3, etc.). | |
| **Exceptions:** | E3.1: Invalid Room Input: Room name is empty or capacity is outside 1 to 6 during step 3.1. System displays validation message: 'Capacity must be an integer between 1 and 6.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | For room creation, inputs are room name and capacity (1-6). Rental rates and gender restrictions inherit from parent property. | |

---

#### 3.2.12.2 UC012.2: View Rooms {#32122-uc0122-view-rooms}

| Use Case ID: | UC012.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rooms | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to view room inventory, active tenant rosters, and room vacancy counters for an owned property. | |
| **Preconditions:** | 1. The Landlord is authenticated and logged in.<br>2. The property exists and is owned by the Landlord. | |
| **Postconditions:** | Room inventory details, occupant names, active lease terms, and vacancy counters are displayed (View-only; no system records altered). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | High - regular property monitoring. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Room Inventory tab of an owned property.<br>2. Landlord inspects room cards and tenant allocations. | 1.1 System retrieves room inventory and active tenant allocations for the property.<br>1.2 System displays list of rooms showing Room Name, Capacity, Active Occupants count, and Available Vacancy.<br>2.1 System displays occupant details (name, matric number, tenancy period) for each occupied room slot. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1.1: Unconfigured Room Inventory: No rooms are configured yet for the property during step 1.1. System displays message: 'No rooms configured yet. Click Add Room or Auto-Generate Rooms to set up inventory.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Pure inspection scenario. Vacancy is dynamically derived from capacity minus active occupied shares. | |

---

#### 3.2.12.3 UC012.3: Assign Tenant {#32123-uc0123-assign-tenant}

| Use Case ID: | UC012.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Assign Tenant | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manually allocate a registered student tenant to an available room slot, supporting shared or private room occupancy. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected room has available vacancy (active occupants < capacity). | |
| **Postconditions:** | An active room tenancy record is created; room vacancy decrements by 1 (shared) or by full capacity (private); property vacancy counters refresh. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for manual student allocations or walk-in arrangements. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord selects Room Inventory tab.<br>2. Landlord clicks Assign Tenant on a target room with available vacancy.<br>3. Landlord selects a registered student from the user selector dropdown (student account), optionally checks 'Private Room' (private room flag), and confirms assignment. | 1.1 System displays configured rooms and vacancy counters.<br>2.1 System displays tenant assignment modal with registered student dropdown list.<br>3.1 System verifies student is not already an active occupant in any room within this property.<br>3.2 If shared room: verifies active occupants < capacity, creates room tenancy records with one occupant share, and decrements available vacancy by 1.<br>3.3 If private room: verifies active occupants == 0, creates room tenancy records with full room capacity, sets room private room mode, and decrements available vacancy by full room capacity.<br>3.4 System displays confirmation: 'Student successfully assigned to [Room Name].' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Duplicate House Occupant: Student is already assigned to a room in this property during step 3.1. System displays error: 'This student is already assigned to a room in this house.'<br>E3.2: Room Capacity Exhausted: Room has reached maximum capacity during step 3.2. System displays error: 'This room has already reached its maximum capacity.'<br>E3.3: Occupied Private Room Conflict: Private room selected while another occupant exists during step 3.3. System displays error: 'Cannot set as private room because another student is currently occupying it.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Manual tenant assignment creates direct active occupancy without requiring an approved tenancy application. It is distinguished from formal lease-activated tenancies created through application deposit verification (UC017). | |

---

#### 3.2.12.4 UC012.4: Remove Tenant {#32124-uc0124-remove-tenant}

| Use Case ID: | UC012.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Remove Tenant | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to conclude an active room occupancy upon lease completion or departure, releasing room vacancy while permanently preserving rent ledger records and financial audit trails. | |
| **Preconditions:** | 1. The Landlord is authenticated and owns the property.<br>2. Selected tenant has an active tenancy record (status is Active) in room tenancy records. | |
| **Postconditions:** | Tenancy record in room tenancy records transitions to Concluded status and records conclusion timestamp; all associated rent records and payment slips are preserved; occupied shares are released, incrementing available room vacancy. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - at the end of semester or upon contract completion. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Room Inventory tab.<br>2. Landlord selects Conclude Tenancy for an active occupant.<br>3. Landlord confirms tenancy conclusion in the confirmation dialog. | 1.1 System displays room inventory and active occupant list.<br>2.1 System displays confirmation modal reminding landlord that financial history will be preserved.<br>3.1 System updates tenant status to 'concluded' and records current timestamp in conclusion timestamp.<br>3.2 System retains all corresponding monthly rent records and payment receipts intact for financial audit trail.<br>3.3 System releases occupant's consumed shares (1 share if shared, full room capacity if private), incrementing room available vacancy accordingly.<br>3.4 If room has zero active occupants remaining, system resets room shared room mode.<br>3.5 System displays confirmation: 'Student tenancy concluded successfully. Rent ledger records and receipts preserved.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Inactive Tenancy Record: Tenancy record not found or already concluded during step 3.1. System displays warning: 'Tenancy record is no longer active.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Destructive cascade deletion is strictly prohibited. Preserves complete financial evidence in compliance with institutional audit guidelines. | |

---

### 3.2.13 UC013 Apply Rental {#3213-uc013-apply-rental}

| Use Case ID: | UC013 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Apply Rental | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 01 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables a student to apply for tenancy in a specific room within a verified accommodation listing by selecting a fixed Tenancy Duration (6 months or 12 months) with a server-derived check-out date, acknowledging the continuous holiday rent payment policy, and submitting application notes. | |
| **Preconditions:** | Student is authenticated, has completed gender profile, and property is verified with available vacancies matching student gender. | |
| **Postconditions:** | A tenancy application record with Pending status and derived lease dates is created in the system; notification is dispatched to the landlord. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a student applies for accommodation. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Property Details page.<br>2. Selects an available room matching student gender.<br>3. Selects Tenancy Duration (6 months or 12 months) and Intended Move-in Date.<br>4. Reviews the explicit continuous rent obligation notice (rent remains strictly payable during semester breaks and academic holidays).<br>5. Enters optional message to landlord and submits application. | 1.1 Displays property details, room list, and available vacancy indicators.<br>2.1 Displays room application modal with monthly rent rate and estimated deposit amount.<br>3.1 Captures lease duration selection and move-in start date; derives lease check-out date server-side.<br>4.1 Displays continuous semester-break rent obligation policy notice.<br>5.1 Verifies room has not reached maximum capacity.<br>5.2 Validates lease duration (6 or 12 months) and move-in date.<br>5.3 Enforces property gender policy matching student profile.<br>5.4 Verifies student has no conflicting active tenancy or duplicate pending application for the room.<br>5.5 Saves tenancy application record with Pending status and derived lease dates in the system.<br>5.6 Dispatches in-app notification to landlord (with email dispatched conditionally if landlord preference permits).<br>5.7 Displays confirmation: 'Application submitted successfully. Awaiting landlord review.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E5.1: Room Fully Occupied: If selected room has reached maximum capacity during step 5.1, the system displays: 'Selected room is fully occupied.'<br>E5.2: Invalid Term Duration: If submitted duration is not 6 or 12 months during step 5.2, the system displays: 'Tenancy duration must be either 6 or 12 months.'<br>E5.3: Gender Policy Violation: If a student attempts to apply for a property restricted to the opposite gender during step 5.3, the system blocks application: 'Application restricted: Property gender policy does not match your profile.'<br>E5.4: Duplicate or Conflicting Application: If student already has a pending application for the same room or an active conflicting tenancy during step 5.4, the system notifies: 'You already have a pending application for this room.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Fixed 6-month or 12-month terms prevent arbitrary short-term datepicker entries, aligning with student tenancy conventions where rent remains payable throughout academic semester breaks. | |

---

### 3.2.14 UC014 Review Application {#3214-uc014-review-application}

| Use Case ID: | UC014 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Enables a landlord to evaluate pending student room tenancy applications, inspect applicant student profiles, and approve or reject applications with contractual terms. | |
| **Preconditions:** | Landlord is authenticated and has received pending applications for owned properties. | |
| **Postconditions:** | Application status is updated to Approved or Rejected in the system; if approved, a digital tenancy agreement draft is initialized and dispatched to the student. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever tenancy applications are submitted. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Tenancy Applications tab on the Landlord Dashboard.<br>2. Selects an application to inspect details.<br>3. Clicks 'Approve Application'. | 1.1 Displays list of pending applications with student names, room applied, term duration, and submission dates.<br>2.1 Displays applicant profile, proposed move-in date, lease term, and contact information.<br>3.1 Verifies remaining room vacancy and prompts landlord to confirm agreement terms, monthly rent, and deposit requirement.<br>3.2 Updates application status to Approved in the system.<br>3.3 Initializes a digital tenancy agreement record.<br>3.4 Sends approval notification and contract acceptance prompt to student.<br>3.5 Displays confirmation: 'Application approved. Tenancy agreement forwarded to student.' |
| **Alternative Courses:** | A1: Reject Application:<br>1. Landlord selects 'Reject Application'.<br>2. Enters optional explanation reason.<br>3. System updates application status to Rejected in the system.<br>4. System dispatches notification to student informing them of the outcome. | |
| **Exceptions:** | E3.1: Room Capacity Exhausted: If room capacity was filled by another confirmed tenancy in the interim during step 3.1, the system alerts: 'Room has reached maximum capacity.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Approval triggers the formal digital contracting workflow in UC015. | |

---

### 3.2.15 UC015 Accept Agreement {#3215-uc015-accept-agreement}

| Use Case ID: | UC015 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Accept Agreement | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables an approved student applicant to review standard tenancy clauses (house rules, rental rates, deposit conditions, continuous holiday rent policy, and agreed 6/12-month term) and digitally accept the agreement terms to progress towards deposit submission. | |
| **Preconditions:** | Student application has been approved by the landlord and contract is in Pending Acceptance status. | |
| **Postconditions:** | Agreement record is updated with student digital acceptance timestamp in the system; status transitions to Awaiting Deposit; landlord is notified. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  finalizing approved accommodation bookings. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Tenancy Agreement notification or My Accommodation section.<br>2. Reviews tenancy clauses, inventory checklist, student conduct rules, and continuous rent obligation.<br>3. Checks agreement acknowledgment box and clicks 'Accept Tenancy Agreement'. | 1.1 Retrieves active agreement draft within validity period displaying property details, rent amount, deposit sum, and term duration.<br>2.1 Renders digital agreement document with terms acceptance panel.<br>3.1 Validates acceptance input and acknowledgment.<br>3.2 Records digital acceptance timestamp and student identifier in the system.<br>3.3 Updates agreement status to Accepted / Awaiting Deposit.<br>3.4 Dispatches notification to landlord.<br>3.5 Displays confirmation: 'Agreement accepted successfully. Please proceed to submit your deposit payment receipt.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1.1: Agreement Expired: If acceptance deadline has passed during step 1.1, the system displays: 'This tenancy agreement offer has expired.'<br>E3.1: Incomplete Acknowledgment: If agreement acknowledgment is omitted during step 3.1, the system alerts: 'Please check the agreement acknowledgment.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Reflects digital institutional terms acceptance without uncertified electronic signature or statutory legal enforceability claims, conforming to System Limitations line 124. | |

---

### 3.2.16 UC016 Submit Deposit Receipt {#3216-uc016-submit-deposit-receipt}

| Use Case ID: | UC016 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Deposit Receipt | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 23 November 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables an approved student applicant who has accepted digital tenancy agreement terms to upload proof of security deposit bank transfer to await landlord verification. | |
| **Preconditions:** | Student application is approved (UC014) and digital agreement terms have been accepted (UC015); agreement status is Awaiting Deposit. | |
| **Postconditions:** | Deposit receipt document is saved in secure storage; deposit payment record is created with Pending Verification status; landlord is notified. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  concluding the student's pre-tenancy onboarding steps. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Deposit Submission section from the notification link or My Accommodation dashboard.<br>2. Reviews landlord bank transfer details, required security deposit amount, and deposit policy.<br>3. Enters external bank transaction reference number and payment date.<br>4. Uploads proof-of-transfer receipt file (PDF, JPEG, PNG, up to 5MB).<br>5. Submits the deposit payment receipt. | 1.1 Retrieves approved tenancy application, room rental terms, and landlord bank account info.<br>2.1 Displays deposit submission interface with receipt upload zone.<br>3.1 Captures reference number and transaction timestamp.<br>4.1 Validates that a proof-of-transfer receipt file is attached.<br>4.2 Validates receipt file format (PDF, JPEG, PNG) and file size (up to 5MB).<br>4.3 Stores uploaded receipt in secure payment storage.<br>5.1 Updates agreement deposit status to Pending Verification in the system.<br>5.2 Dispatches audit notification to landlord prompting deposit verification (UC017).<br>5.3 Displays confirmation: 'Deposit receipt submitted successfully. Awaiting landlord verification.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E4.1: Missing Receipt File: If student attempts submission without attaching a receipt during step 4.1, the system prompts: 'Payment receipt file is required.'<br>E4.2: Invalid File Type or Size: If file exceeds 5MB or has unsupported format during step 4.2, the system displays a validation error. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Establishes a distinct student-initiated goal separating receipt submission from landlord audit (UC017 Verify Deposit). Submission does not activate tenancy until landlord confirms receipt. | |

---

### 3.2.17 UC017 Verify Deposit {#3217-uc017-verify-deposit}

| Use Case ID: | UC017 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Deposit | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Enables a landlord to audit and verify a student's uploaded security deposit payment slip, transitioning tenancy status to Active, enrolling the student in room tenant inventory, and pre-generating the agreed 6 or 12 monthly rent billing cycle records in the rent ledger. | |
| **Preconditions:** | Student has submitted deposit payment receipt via UC016 Submit Deposit Receipt; status is Pending Verification. | |
| **Postconditions:** | Deposit payment record is verified in the system; tenancy status transitions to Active; room vacancy counter is decremented; student is enrolled in room tenancy records; 6 or 12 monthly billing cycles are pre-generated in monthly rent records. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  completing tenancy onboarding. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Tenancy Applications / Deposits tab on Landlord Dashboard.<br>2. Inspects submitted deposit payment slip and transfer details.<br>3. Clicks 'Verify Deposit'. | 1.1 Displays pending deposit verifications with applicant details, room info, and uploaded slip.<br>2.1 Displays uploaded slip image/document for audit.<br>3.1 Updates deposit record status to Verified in the system.<br>3.2 Creates an active room tenancy record (room tenancy records) with start date, end date, and lease duration.<br>3.3 Decrements available room vacancy count.<br>3.4 Automatically generates exactly 6 or 12 pre-scheduled monthly rent records billing cycles for the entire lease duration with Pending payment status.<br>3.5 Dispatches confirmation notification to student.<br>3.6 Displays confirmation: 'Deposit verified successfully. Tenancy is now active and lease billing cycles have been initialized.' |
| **Alternative Courses:** | A1: Deposit Receipt Rejection: Landlord rejects receipt with explanatory feedback; system transitions status to Rejected and notifies student to resubmit via UC016. | |
| **Exceptions:** | E1.1: Active Agreement Not Found: If agreement status is not Awaiting Deposit during step 1.1, system prevents verification.<br>E2.1: Invalid or Unreadable File: If deposit slip is corrupted or unreadable during step 2.1, system alerts landlord to reject with feedback. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Final deposit verification activates tenancy and pre-generates 6 or 12 ledger cycles, establishing boundary-enforced billing for UC019 and UC020. | |

---

### 3.2.18 UC018 View Accommodation {#3218-uc018-view-accommodation}

| Use Case ID: | UC018 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Accommodation | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Displays comprehensive details of the student's current active rental accommodation, including property address, landlord contact information, assigned room number, list of active co-tenants, and dynamic rent breakdown. | |
| **Preconditions:** | Student has an active, verified tenancy contract in the system. | |
| **Postconditions:** | Active tenancy and accommodation details are retrieved from the system and displayed on the student portal. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a resident student accesses their housing dashboard. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to 'My Accommodation' on the Student Portal.<br>2. Reviews accommodation details. | 1.1 Retrieves active tenancy record for the student from the system.<br>2.1 Displays property title, full address, landlord name, phone number, and email.<br>2.2 Displays assigned room number, room type, and monthly rental amount.<br>2.3 Displays active co-tenants in the same residential unit with names and contact details.<br>2.4 Displays quick links for monthly rent payment submission. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1.1: No Active Tenancy: If student has no active accommodation in step 1.1, the system displays an informative empty state: 'You do not have an active rental accommodation. Browse the directory to find a home.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Facilitates house coordination and communication among off-campus student housemates. | |

---

### 3.2.19 UC019 Submit Rent Receipt {#3219-uc019-submit-rent-receipt}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Rent Receipt | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Allows a resident student to submit proof of monthly rental bank transfer by uploading a payment slip against an existing pre-scheduled billing cycle, specifying payment reference number for landlord auditing. | |
| **Preconditions:** | Student has an active tenancy with pre-scheduled billing cycles in the system. | |
| **Postconditions:** | The targeted billing cycle in monthly rent records is updated with uploaded slip and Pending status; landlord is notified. | |
| **Priority:** | High | |
| **Frequency of Use:** | Monthly  -  per billing cycle. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Rent Payment section on the Student Portal.<br>2. Selects scheduled Billing Month and enters Payment Reference Number.<br>3. Uploads bank transfer receipt file.<br>4. Submits payment slip. | 1.1 Displays pre-scheduled billing cycles, monthly rent amount due, and payment submission form.<br>2.1 Captures payment details, selects targeted cycle record, and verifies cycle is not already marked as Paid.<br>3.1 Validates receipt file format (PDF, JPEG, PNG) and size (up to 5MB).<br>3.2 Stores receipt in payment storage.<br>4.1 Updates cycle record with uploaded slip and Pending Verification status in the system.<br>4.2 Dispatches audit notification to landlord.<br>4.3 Displays confirmation: 'Monthly rent slip submitted successfully. Awaiting landlord verification.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E2.1: Duplicate Submission: If payment was already recorded as verified for that billing cycle during step 2.1, the system alerts: 'Payment for this month is already verified.'<br>E3.1: Missing or Invalid Receipt: If slip file is omitted or fails validation during step 3.1, the system alerts: 'Payment receipt file is required.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Payments are strictly mapped to pre-scheduled lease billing cycles initialized under UC017, preventing arbitrary or out-of-lease submissions. | |

---

### 3.2.20 UC020: Manage Rent Ledger {#3220-uc020-manage-rent-ledger}

| Use Case ID: | UC020 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Rent Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manage monthly rent collection and financial ledger reconciliation across active tenancies. This use case covers viewing the rent ledger, verifying student rent receipts, recording external payments, and reverting payment verification statuses, which are described in UC020.1, UC020.2, UC020.3, and UC020.4. | |
| **Preconditions:** | The actor is authenticated as Landlord and possesses active tenancies across owned properties. | |
| **Postconditions:** | Rent ledger cycles in monthly rent records are displayed, verified as paid, rejected, recorded from external payments, or reverted to unpaid; tenant payment balances are refreshed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - regular monthly rent reconciliation and audit. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Billing cycles (6 or 12 periods) are pre-generated upon initial tenancy deposit verification.<br>• Continuous rent is mandatory throughout the tenancy term including semester breaks.<br>• Reverting a payment status resets cycle to unpaid for accounting correction without altering external bank accounts. | |

---

#### 3.2.20.1 UC020.1: View Rent Ledger {#32201-uc0201-view-rent-ledger}

| Use Case ID: | UC020.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rent Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to view pre-scheduled monthly billing cycles, due dates, payment status badges, and outstanding balances for an active tenancy. | |
| **Preconditions:** | 1. Landlord is authenticated and logged in.<br>2. Selected room tenancy has active lease records with pre-generated billing cycles. | |
| **Postconditions:** | Monthly billing cycles, status badges (Paid, Pending, Unpaid), and uploaded receipt slip links are displayed (View-only; no system records altered). | |
| **Priority:** | High | |
| **Frequency of Use:** | High - regular payment tracking. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger section of an owned property.<br>2. Landlord selects an active student tenancy.<br>3. Landlord inspects the 6- or 12-month billing schedule. | 1.1 System retrieves active tenancies for landlord's properties.<br>2.1 System retrieves all pre-generated monthly rental schedules for the tenancy.<br>3.1 System displays monthly schedule showing Billing Month, Due Date, Amount Due, Status Badge, and Receipt Slip link if submitted. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E2.1: Missing Billing Schedule: Tenancy has no pre-generated cycles during step 2.1. System displays warning: 'Billing cycles not initialized for this tenancy.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Pure viewing scenario. Schedule includes all agreed months regardless of academic holidays. | |

---

#### 3.2.20.2 UC020.2: Verify Rent Receipt {#32202-uc0202-verify-rent-receipt}

| Use Case ID: | UC020.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Rent Receipt | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to audit a student-submitted monthly rent payment slip against an existing billing cycle and mark it as Paid or Reject it with feedback. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle has status Pending with an uploaded student payment slip (receipt slip). | |
| **Postconditions:** | The tenancy billing cycle is updated to Paid (with verification timestamp) or reset to Unpaid with rejection reason stored in landlord notes; in-app notification is sent to student. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent - monthly payment verification workflow. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger and selects a cycle with status pending.<br>2. Landlord audits uploaded slip image, payment date, and transfer amount.<br>3. Landlord selects Verify Payment and confirms. | 1.1 System displays uploaded receipt slip image and payment audit modal.<br>2.1 System enables verification action buttons.<br>3.1 System updates billing cycle status to 'paid' and records verification timestamp.<br>3.2 System saves optional landlord notes if provided.<br>3.3 System dispatches in-app notification (payment verification notification) to student.<br>3.4 System displays confirmation: 'Rent payment for [month] has been verified and marked as PAID.' |
| **Alternative Courses:** | A1: Reject Payment Slip: Landlord selects 'Reject Slip', enters mandatory rejection reason (max 500 characters), and confirms; system updates cycle status to 'unpaid', clears verification timestamp, saves rejection reason in landlord notes, dispatches notification (payment rejection notification) with the reason to student, and displays notice: 'Payment slip rejected and student has been notified.' Student may rectify and resubmit via UC019. | |
| **Exceptions:** | E3.1: Unauthorized Property Cycle: Cycle is not owned by landlord's property during step 3.1. System denies action (HTTP 403 Forbidden).<br>EA1.1: Missing Rejection Reason: Rejection reason is missing during A1. System displays validation message: 'The rejection reason field is required.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Landlord may approve or reject submitted receipts. Rejected receipts transition status to Unpaid with feedback provided in landlord notes. | |

---

#### 3.2.20.3 UC020.3: Record Rent Payment {#32203-uc0203-record-rent-payment}

| Use Case ID: | UC020.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Record Rent Payment | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to manually record an offline cash payment or external direct bank transfer without requiring a student-uploaded slip. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target billing cycle belongs to active tenancy and is currently Unpaid or Pending. | |
| **Postconditions:** | Tenancy billing cycle is updated to Paid with verification timestamp and payment method notation (`Direct Bank Transfer / Cash`); outstanding balance is refreshed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for students paying via cash or direct physical handover. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord opens Rent Ledger for an active tenancy.<br>2. Landlord clicks Record Manual Payment on an unpaid billing cycle.<br>3. Landlord enters payment notes and confirms recording. | 1.1 System displays billing schedule.<br>2.1 System displays manual payment modal.<br>3.1 System verifies pre-generated cycle row exists for the specified month.<br>3.2 System updates billing cycle status to 'paid', sets payment method to Direct Bank Transfer / Cash, records current verification timestamp, and saves landlord notes.<br>3.3 System dispatches in-app notification (payment verification notification) to student.<br>3.4 System displays confirmation: 'Tenant marked as PAID for [month] successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Missing Active Cycle: No active pre-generated billing cycle found for the specified month during step 3.1. System displays error message.<br>E3.2: Already Recorded as Paid: Target cycle is already marked as paid when checked before status update. System displays notice: 'Rent for [month] has already been recorded as paid.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Manual payment recording is bound strictly to existing pre-generated cycle rows and records the verification timestamp upon confirmation. | |

---

#### 3.2.20.4 UC020.4: Revert Payment Status {#32204-uc0204-revert-payment-status}

| Use Case ID: | UC020.4 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Revert Payment Status | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows the Landlord to reset an erroneously verified billing cycle back to unpaid status for accounting correction. | |
| **Preconditions:** | 1. Landlord is authenticated.<br>2. Target cycle currently has Paid status. | |
| **Postconditions:** | Tenancy billing cycle status is reset to Unpaid; verification timestamp is cleared; ledger balance is adjusted. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - exception handling for bookkeeping or verification errors. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Landlord navigates to Rent Ledger.<br>2. Landlord selects a verified Paid cycle and clicks Revert Status. | 1.1 System displays billing schedule.<br>2.1 System verifies property ownership.<br>2.2 System updates cycle status to 'unpaid' and clears verification timestamp to null.<br>2.3 System recalculates ledger balance.<br>2.4 System displays confirmation: 'Rent status for [month] has been reset to UNPAID.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E2.1: Unauthorized Property Cycle: Cycle is not owned by landlord's property during step 2.1. System denies action (HTTP 403 Forbidden). | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Status reversion performs a direct status reset to Unpaid for bookkeeping correction without altering external bank accounts. | |

---

### 3.2.21 UC021 Set Lifestyle Preferences {#3221-uc021-set-lifestyle-preferences}

| Use Case ID: | UC021 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Set Lifestyle Preferences | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Allows a student to declare personal living habits and lifestyle preferences across 8 behavioral dimensions (Cleanliness, Sleep Schedule, Study Environment, Guest Policy, Smoking/Vaping, Cooking Frequency, Pet Policy, and Noise Tolerance). | |
| **Preconditions:** | Student is authenticated and possesses an active account. | |
| **Postconditions:** | Student lifestyle preference records are saved in the system; baseline profile is initialized for housemate recommendation matching. | |
| **Priority:** | High | |
| **Frequency of Use:** | Initial setup  -  updated whenever personal lifestyle habits change. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Lifestyle Profile section on the Student Portal.<br>2. Selects preference options across all 8 behavioral dimensions (Cleanliness, Sleep, Study, Guests, Smoking, Cooking, Pets, Noise).<br>3. Clicks 'Save Lifestyle Profile'. | 1.1 Displays lifestyle questionnaire across the 8 behavioral dimensions with descriptive options.<br>2.1 Captures selected options for all dimensions.<br>3.1 Validates that all required dimensions are answered.<br>3.2 Stores lifestyle preference record in the system.<br>3.3 Recalculates housemate matching compatibility cache.<br>3.4 Displays confirmation: 'Lifestyle profile saved successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Incomplete Questionnaire: If any dimension is left unselected during step 3.1, the system highlights missing questions: 'Please complete all lifestyle dimensions.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Forms the foundational habit vectors utilized by the Weighted Scoring Model in UC023. | |

---

### 3.2.22 UC022 Update Matching Priorities {#3222-uc022-update-matching-priorities}

| Use Case ID: | UC022 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Matching Priorities | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables a student to customize the relative importance weights (Low = 1, Medium = 2, High = 3) assigned to each of the 8 lifestyle dimensions, personalizing the recommendation algorithm to prioritize their most critical compatibility criteria. | |
| **Preconditions:** | Student has completed initial lifestyle preference questionnaire (UC021). | |
| **Postconditions:** | Custom weight coefficients are updated in the system; housemate compatibility scores are recalibrated based on the updated weights. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  when student wants to fine-tune recommendation rankings. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Priority Weights tab in the Lifestyle Profile section.<br>2. Adjusts weight levels for individual dimensions (e.g. sets Cleanliness to High, Sleep Schedule to High, Cooking to Low).<br>3. Clicks 'Update Weights'. | 1.1 Retrieves existing priority weight settings and displays rating controls for each dimension.<br>2.1 Captures adjusted weight values between 1 and 3.<br>3.1 Validates weight inputs.<br>3.2 Saves customized weight vector in the system.<br>3.3 Triggers recalibration of compatibility scores against potential housemate profiles.<br>3.4 Displays confirmation: 'Priority weights updated successfully. Compatibility scores refreshed.' |
| **Alternative Courses:** | A1: Reset to Default Weights: Student selects 'Reset to Equal Weights'; system sets all dimensions to default weight of 1. | |
| **Exceptions:** | E3.1: Invalid Weight Range: If weight falls outside acceptable scale (1-3) during step 3.1, system displays validation warning. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Directly influences the denominator and numerator of the Weighted Scoring Model. | |

---

### 3.2.23 UC023 View Compatible Housemates {#3223-uc023-view-compatible-housemates}

| Use Case ID: | UC023 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Compatible Housemates | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 29 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Renders an institutional recommendation list of compatible potential housemates of the same gender, computed via the Weighted Scoring Model, displaying compatibility match percentages, shared lifestyle habits, and direct contact options. | |
| **Preconditions:** | Student has configured lifestyle preferences (UC021). | |
| **Postconditions:** | Compatible housemate profiles are retrieved from the system, ranked by match percentage, and displayed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  core housemate discovery feature. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the 'Find Housemates' section.<br>2. Requests housemate recommendations.<br>3. Browses ranked list of compatible student profiles.<br>4. Selects a profile card. | 1.1 Identifies student gender and retrieves active lifestyle preferences and priority weights.<br>2.1 Enforces strict institutional gender segregation, filtering pool to candidates of the same gender.<br>2.2 Excludes currently occupied housemates or student's own account.<br>2.3 Calculates compatibility scores across all 8 lifestyle dimensions using the Weighted Scoring Model.<br>2.4 Ranks candidates in descending order of overall match percentage.<br>3.1 Displays candidate cards with match score badge, academic program, top common habits, and bio.<br>4.1 Displays detailed compatibility breakdown comparing side-by-side habits.<br>4.2 Provides 'Send Message' action to initiate in-app inquiry. |
| **Alternative Courses:** | A1: Filter by Program: Student applies faculty or study year filters to narrow compatible housemates. | |
| **Exceptions:** | E1.1: Lifestyle Profile Incomplete: If student has not set lifestyle preferences during step 1.1, system redirects to UC021 with prompt: 'Please complete your lifestyle profile to unlock housemate recommendations.'<br>E2.4: No Profiles Matching Criteria: If no candidates exist in the same-gender pool after filtering and ranking in step 2.4, system displays: 'No compatible housemates found at this time. Check back later.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Cross-gender matching is strictly blocked at the system architecture level to comply with UiTM non-resident student welfare policies. | |

---

### 3.2.24 UC024 Send Message {#3224-uc024-send-message}

| Use Case ID: | UC024 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send Message | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 30 September 2026 | **Date Last Updated:** | 23 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows authenticated users to send real-time in-app messages and exchange accommodation inquiries, including contextual inquiry cards for specific properties or housemate profiles. | |
| **Preconditions:** | Actor is authenticated and possesses active access to messaging conversations. | |
| **Postconditions:** | Message record is saved in the system; conversation thread is updated; recipient receives an in-app message notification. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent  -  during accommodation inquiry and negotiation. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks 'Message Landlord' or 'Contact Housemate', or opens Messages tab.<br>2. Views conversation thread.<br>3. Types message text in the input box.<br>4. Clicks 'Send Message'. | 1.1 Retrieves existing conversation history between participants from the system.<br>2.1 Displays message bubbles with timestamps, sender identity, and any attached property inquiry card.<br>3.1 Captures message text.<br>4.1 Validates message text is not empty and within character limit (up to 2000 characters).<br>4.2 Verifies recipient account status is active.<br>4.3 Saves message record in the system.<br>4.4 Updates conversation last-message timestamp.<br>4.5 Dispatches real-time notification to recipient.<br>4.6 Appends message to chat thread and displays delivery confirmation. |
| **Alternative Courses:** | A1: Contextual Listing Inquiry: Student initiates chat from a listing page; system automatically attaches property summary card to the first message. | |
| **Exceptions:** | E4.1: Empty or Oversized Message: If message body is blank or exceeds 2000 characters during step 4.1, system prevents dispatch and displays an inline validation alert.<br>E4.2: Blocked / Inactive Account: If recipient account has been suspended by URHP Admin during step 4.2, system displays: 'Cannot send message: Recipient account is inactive.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Keeps communications on-platform for auditability in case of tenancy disputes. | |

---

### 3.2.25 UC025: Manage Notifications {#3225-uc025-manage-notifications}

| Use Case ID: | UC025 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows authenticated system users to manage personal alerts and notification delivery. This use case covers viewing and reading in-app notification alerts, and configuring notification delivery preferences, which are described in UC025.1 and UC025.2. | |
| **Preconditions:** | The actor is authenticated and logged into the system. | |
| **Postconditions:** | In-app notification alerts are displayed or marked as read; notification delivery preferences are updated in the system. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent - regular user interaction with platform alerts. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Mandatory in-app notifications are generated for all qualifying business events.<br>• Email notifications are optional secondary copies governed by user delivery preferences.<br>• Marking alerts as read does not alter notification delivery preferences. | |

---

#### 3.2.25.1 UC025.1: View Notifications {#32251-uc0251-view-notifications}

| Use Case ID: | UC025.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the user to inspect in-app notification alerts, view message summaries, and mark individual alerts or all alerts as read. | |
| **Preconditions:** | 1. User is authenticated and logged in. | |
| **Postconditions:** | Selected notification or all unread notifications are marked as read (read timestamp recorded); navigation unread counter badge is decremented or reset (No preference mutation). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | High - daily platform monitoring. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. User clicks notification bell icon in navigation header.<br>2. User inspects list of notification alerts.<br>3. User clicks on a specific notification alert. | 1.1 System retrieves active notifications for the authenticated user.<br>1.2 System displays dropdown showing unread count and latest alerts.<br>2.1 System displays alert titles, summaries, and relative timestamps.<br>3.1 System marks the notification as read with the current timestamp.<br>3.2 System decrements unread counter badge in navigation bar.<br>3.3 System redirects user to relevant contextual view (such as Tenancy Agreement or Rent Ledger). |
| **Alternative Courses:** | A1: Mark All as Read: User clicks 'Mark All as Read'; system updates all unread notifications for the user to read status and resets badge counter to 0.<br><br>A2: Empty Notification List: User opens bell with zero notifications; system displays: 'No notifications available.' | |
| **Exceptions:** | E3.1: Notification Unavailable: Notification alert is not found during step 3.1. System displays notice: 'Notification is no longer available.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Accessible via notification bell interface and provides options to view details or mark all notifications as read. | |

---

#### 3.2.25.2 UC025.2: Manage Preferences {#32252-uc0252-manage-preferences}

| Use Case ID: | UC025.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Preferences | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 October 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the user to configure notification delivery preferences, enabling or disabling optional email notifications for specific event types while retaining mandatory in-app alerts. | |
| **Preconditions:** | 1. User is authenticated and logged in.<br>2. User has an active profile. | |
| **Postconditions:** | Notification preference flags (email delivery preferences) are saved in the system. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - initial setup or occasional preference modification. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. User navigates to Notification Preferences in Profile Settings.<br>2. User toggles optional email checkboxes for specific business events (e.g. applications, chat messages, ledger verification).<br>3. User selects Save Preferences. | 1.1 System displays current notification delivery preference toggles.<br>2.1 System reflects selected toggle states in UI.<br>3.1 System validates and saves preference flags in user settings in system.<br>3.2 System displays confirmation: 'Notification preferences saved successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Save Failure or Expired Session: Network failure or session expiry occurs during step 3.1. System displays: 'Failed to save preferences. Please sign in again.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Managed via user settings profile. In-app notifications remain mandatory regardless of external email preferences. | |

---

### 3.2.26 UC026: Manage Landlord Accounts {#3226-uc026-manage-landlord-accounts}

| Use Case ID: | UC026 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Landlord Accounts | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to oversee and govern registered landlord accounts. This use case covers auditing the landlord directory, suspending non-compliant landlords, and reinstating suspended landlord accounts, which are described in UC026.1, UC026.2, and UC026.3. | |
| **Preconditions:** | The actor is authenticated as URHP Admin and logged into the administrative portal. | |
| **Postconditions:** | Landlord accounts are displayed, suspended, or reinstated; audit trails are recorded in audit logs; property visibility is synchronized. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional - for institutional monitoring and enforcement of landlord compliance. | |
| **Normal Course of Events:** | Not applicable | |
| **Alternative Courses:** | Not applicable | |
| **Exceptions:** | Not applicable | |
| **Includes/Extends:** | Not applicable | |
| **Notes and Issues:** | • Account suspension requires a mandatory audit justification reason.<br>• Suspending a landlord immediately hides all their properties from public student search.<br>• Reinstating an account restores verified listings to public discoverability. | |

---

#### 3.2.26.1 UC026.1: View Landlord Directory {#32261-uc0261-view-landlord-directory}

| Use Case ID: | UC026.1 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Landlord Directory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to view, search, and inspect the registered landlord directory, account statuses, and verification badges. | |
| **Preconditions:** | 1. URHP Admin is authenticated and logged in.<br>2. At least one landlord account exists in the system. | |
| **Postconditions:** | Registered landlord directory, contact details, verification statuses, and property portfolios are displayed (View-only; no system records altered). | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent - regular administrative moderation and registry oversight. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. URHP Admin navigates to Landlord Directory section in URHP Admin Portal.<br>2. URHP Admin enters a search keyword (matching name, email, or phone number) or browses the paginated registry.<br>3. URHP Admin selects a specific landlord to inspect details. | 1.1 System retrieves registered landlords from user accounts where role is Landlord.<br>1.2 System displays landlord directory list with Name, Email, Phone, Status badge (Active or Suspended), and Owned Property count.<br>2.1 System filters directory records by search keyword across name, email, or phone number, and displays matching results.<br>3.1 System displays detailed landlord profile modal with identity verification history, listed properties, and open student report indicators from UC027. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E2.1: No Matching Landlords: Zero landlords match the search keyword during step 2.1. System displays: 'No landlord records found matching search.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | View-only inspection scenario. Text search is performed via landlord directory view. Conforms to audit requirement that browsing directory does not mutate account status. | |

---

#### 3.2.26.2 UC026.2: Suspend Landlord {#32262-uc0262-suspend-landlord}

| Use Case ID: | UC026.2 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Suspend Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to suspend a non-compliant landlord account, providing a mandatory audit reason, revoking login privileges, and hiding owned listings. | |
| **Preconditions:** | 1. URHP Admin is authenticated.<br>2. Target landlord account has active status (status is Active). | |
| **Postconditions:** | Landlord account status is updated to Suspended; suspension reason and suspension timestamp are persisted; audit log is created in audit logs; landlord listings are hidden from public directory. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Low - disciplinary enforcement upon student complaints or safety violations. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. URHP Admin locates active landlord in Landlord Directory and selects Suspend.<br>2. URHP Admin enters mandatory suspension justification reason in modal.<br>3. URHP Admin selects Confirm Suspension. | 1.1 System displays account suspension confirmation modal.<br>2.1 System enables submission control upon text entry.<br>3.1 System validates suspension reason is non-empty (max 1000 characters) and confirms target account is not the admin's own account.<br>3.2 System updates landlord account status to 'suspended' and records suspension reason and suspension timestamp.<br>3.3 System logs audit entry in audit logs capturing admin ID, landlord ID, optional originating report ID from UC027, action ('suspended'), and reason.<br>3.4 System withdraws landlord's properties from active student search directory.<br>3.5 System displays confirmation: 'Landlord has been suspended successfully. Their listings are now hidden from public search.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E3.1: Blank Suspension Reason: Suspension reason is blank during step 3.1. System displays validation message: 'The reason field is required.'<br>E3.2: Self-Suspension Prohibited: URHP Admin attempts to suspend own account during step 3.1. System rejects action: 'You cannot suspend your own administrative account.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Ensures immediate platform safety by preventing non-compliant landlords from taking new tenancies while preserving existing lease records. | |

---

#### 3.2.26.3 UC026.3: Activate Landlord {#32263-uc0263-activate-landlord}

| Use Case ID: | UC026.3 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Activate Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows the URHP Admin to reinstate a previously suspended landlord account following resolution of compliance issues. | |
| **Preconditions:** | 1. URHP Admin is authenticated.<br>2. Target landlord account currently has suspended status (status is Suspended). | |
| **Postconditions:** | Landlord account status is restored to Active; suspension reason and suspension timestamp are cleared; audit entry is recorded in audit logs; eligible verified property listings are restored to public search. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Low - upon verified dispute resolution or compliance rectification. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. URHP Admin locates suspended landlord in Landlord Directory and selects Reinstate.<br>2. URHP Admin enters mandatory reinstatement justification reason and selects Confirm Reinstatement. | 1.1 System displays reinstatement confirmation modal.<br>2.1 System validates reinstatement reason (max 1000 characters).<br>2.2 System updates landlord account status to 'active', and clears suspension reason and suspension timestamp.<br>2.3 System logs audit record in audit logs with action 'reinstated' and provided reason.<br>2.4 System restores discoverability of landlord's verified listings in the student directory.<br>2.5 System displays confirmation: 'Landlord account reinstated successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E2.1: Blank Reinstatement Reason: Reinstatement reason is blank during step 2.1. System displays validation message: 'The reason field is required.' | |
| **Includes/Extends:** | Not Applicable | |
| **Notes and Issues:** | Audit trail in governance audit logs is immutable; historic suspension events remain preserved for institutional records. | |

---

### 3.2.27 UC027 Report Landlord {#3227-uc027-report-landlord}

| Use Case ID: | UC027 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Report Landlord | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 24 November 2026 | **Date Last Updated:** | 24 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables an authenticated student to submit a confidential report regarding landlord misconduct, fraud, safety concerns, harassment, payment disputes, or unauthorized listing practices with optional property linkage and supporting evidence. | |
| **Preconditions:** | Student is authenticated; target landlord exists in the system; student provides valid category and incident description. | |
| **Postconditions:** | Incident report is recorded with Submitted status and unique reference; evidence is securely stored; report is queued for URHP Admin review; no automated account status changes occur. | |
| **Priority:** | High | |
| **Frequency of Use:** | Occasional - when student encounters suspected non-compliance, fraud, safety concerns, or serious misconduct. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Student selects Report Landlord from a landlord profile or property listing.<br>2. Student selects an incident category.<br>3. Student enters the incident description.<br>4. Student attaches supporting evidence, if available, and selects Submit Report. | 1.1 Verifies student authentication.<br>1.2 Validates that target landlord exists and is not the reporting student's own account, then displays report form with target landlord preselected.<br>1.3 If opened from property listing, preselects related property.<br>2.1 Displays incident categories including Fraud or Misrepresentation, Safety Concern, Harassment, Payment or Deposit Dispute, Unauthorized Listing, and Other.<br>3.1 Validates incident category selection, description presence, and length constraints.<br>3.2 Displays evidence upload controls and submission declaration.<br>4.1 Validates file format, size, and attachment count.<br>4.2 Creates report record with unique UUID reference and Submitted status.<br>4.3 Securely stores evidence attachments in secure private storage.<br>4.4 Dispatches administrative notification to URHP Admin review queue (UC025).<br>4.5 Displays submission confirmation and reference code to student. |
| **Alternative Courses:** | A1: Report From Property Listing: Student initiates report directly from a listing page; system automatically associates both the landlord and property to the complaint.<br>A2: No Supporting Evidence: Student submits report without file attachments; system accepts report based on category and valid description.<br>A3: Similar Report Warning: If existing open reports exist for the same landlord, system notifies student of pending investigations while permitting submission. | |
| **Exceptions:** | E1.1: Unauthenticated Access: If student session is unauthenticated during step 1.1, system redirects student to login portal.<br>E1.2: Invalid Target Landlord or Self-Report Attempt: If selected target is invalid, not a landlord, or matches the reporting student's own account during step 1.2, system halts submission with an error.<br>E3.1: Missing Required Fields: If category or incident description is empty or fails length constraints during step 3.1, system flags validation errors.<br>E4.1: Invalid Evidence File: If attachment exceeds 5MB or has unsupported format (only PDF, PNG, JPG allowed) during step 4.1, system displays file validation error.<br>E4.3: Storage Failure: If attachment cannot be stored during step 4.3, system displays retry prompt without creating an incomplete report. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Report intake acts as an evidence collection and administrative governance mechanism; it does not trigger automatic landlord suspension. URHP Admin audits reports via UC026.1 and may initiate suspension via UC026.2. Landlords cannot view student reporter identities or confidential evidence files. | |

---

# 4 Other Non-functional Requirements {#4-other-non-functional-requirements}

## 4.0 Performance Requirements {#40-performance-requirements}

### Response Time
* **Directory Search & Filtering:** The property directory shall return paginated results within **2.0 seconds** under normal database loads of up to 1,000 listings.
* **Housemate Recommendation Algorithm:** Pairwise calculation and sorting for the Housemate Matching Board shall execute within **1.5 seconds** for active candidate pools of up to 500 profiles.
* **Form Submissions:** Listing creation, profile updates, and tenancy applications shall be processed and return a confirmation within **3.0 seconds** (excluding client upload transmission time).

### Data Throughput
* The system shall comfortably support at least **100 concurrent active student and landlord sessions** during semester peak intake without performance degradation.
* The MySQL relational database engine shall support sustained throughput of at least **50 transactional queries per second** with ACID compliance.

## 4.1 Safety and Security Requirements {#41-safety-and-security-requirements}

### Authentication & Authorization
* Access control is enforced via role-based authorization for Administrator, Landlord, and Student roles.
* Passwords must be hashed using the **Bcrypt** cryptographic algorithm with a default work factor of 12.
* Google OAuth 2.0 Single Sign-On tokens are verified against Google's public key infrastructure.

### Data Protection
* File uploads (utility bills, lease documentation) are stored in secure repositories outside the public document root and served via controlled authorization gates.
* In accordance with Malaysia’s **Personal Data Protection Act (PDPA) 2010**, personal contact numbers, IC numbers, and student IDs are protected from unauthorized public scraping.

### Session Management
* Inactive web sessions terminate automatically after **120 minutes** of inactivity.
* Cross-Site Request Forgery (CSRF) tokens are validated on all state-altering POST, PUT, PATCH, and DELETE requests.

### Institutional Gender Scoping
* Database-level query scopes strictly isolate property visibility and housemate matching pools based on student gender, preventing unauthorized cross-gender co-living arrangements.

## 4.2 Software Quality Attributes {#42-software-quality-attributes}

| Attribute | Specification |
| :--- | :--- |
| **Usability** | The user interface utilizes responsive Tailwind CSS components, clear contrast ratios, and intuitive layouts, allowing students to complete a room application in under 3 minutes. |
| **Flexibility** | The Weighted Scoring Model allows students to dynamically adjust priority weights (1-3) across eight dimensions, tailoring compatibility rankings to their individual priorities. |
| **Testability** | All business logic (gender restriction enforcement, rent-share calculation, and weighted compatibility scoring) is organized into separately testable components. |
| **Portability** | Built on standard PHP 8.2 and modern web standards (HTML5, ECMAScript 6, CSS3), ensuring full compatibility across Chrome, Firefox, Safari, Edge, Android, and iOS browsers without device-specific plugins. |
| **Availability** | The system targets **99.5% uptime** during active university semesters, hosted on cloud infrastructure with daily automated database backups. |

---

# 5 Other Requirements {#5-other-requirements}

## 5.1 Database Requirements {#51-database-requirements}

* The system utilizes a relational database management system (**MySQL 8.0+** or **MariaDB 10.6+**) with the InnoDB engine to support foreign key constraints and transactional integrity.
* Core transactional entities (room tenancy allocations, monthly rent schedules, and rental applications) are normalized to **Third Normal Form (3NF)** by eliminating transitive dependencies to remove data redundancy while supporting efficient relational queries across properties, rooms, tenants, and applications; the contextual relationship between property and room references within lifestyle matching profiles reflects an intentional domain scoping boundary.
* Geographic coordinates (latitude and longitude) are stored with high decimal precision to accurately position properties on campus proximity maps.
* Multimedia paths are stored as structured string or JSON arrays pointing to disk storage locations.

## 5.2 Language and Regional Settings {#52-language-and-regional-settings}

* **System Language:** English (with localized Malay terms where appropriate, such as institutional naming: *Unit Residensi & Hospitaliti Pelajar* / URHP).
* **Currency Formatting:** Ringgit Malaysia (**RM**), displayed with two decimal places (e.g. `RM 450.00`) or rounded to the nearest integer for monthly rental summaries.
* **Date & Time Conventions:** Standard Malaysian conventions: `DD/MM/YYYY` (e.g., `22/10/2026`) and 12-hour/24-hour formats for messaging timestamps.
* **Geographic Reference:** Centered around UiTM Cawangan Melaka Kampus Jasin (Latitude: `2.2280° N`, Longitude: `102.4480° E`).

## 5.3 Performance Requirements {#53-performance-requirements}

* Query execution times for accommodation directory searches shall remain below **250 milliseconds** under standard network conditions.
* Frequently filtered listing attributes (such as verification status, gender policy, rental rates, and campus distance) must be searchable within the stated response time.
* Pagination is enforced across all listing views (9 items per page for students, 10-12 per page for administration) to prevent unbounded memory consumption.

## 5.4 Safety and Compliance {#54-safety-and-compliance}

* **UiTM Non-Resident Housing Guidelines:** System business logic aligns with university regulations governing student off-campus conduct and welfare, specifically enforcing gender segregation in multi-tenant rental arrangements.
* **Malaysian Communications and Multimedia Act 1998:** Platform chat channels operate with logged sender IDs and message timestamps, ensuring user accountability and discouraging offensive or fraudulent communications.

---

# Appendix A - REQUIREMENT MODELS {#appendix-a--requirement-models}

Formal requirement models supporting all twenty-seven canonical use cases (UC001 through UC027, comprising 36 executable leaf and child behavioral/sequence models) are documented below and linked to their ratified Draw.io sources:

Appendix A includes:
1. **Business Activity Diagrams (AD001-AD027, 36 canonical pages):** Complete swimlane workflows (Actor | :System) for all twenty-seven use cases, including decomposed child models (AD012.1-AD012.4, AD020.1-AD020.4, AD025.1-AD025.2, AD026.1-AD026.3).
2. **Class Diagram (Domain Model):** Complete conceptual class specification (`domain_class_diagram.drawio`) depicting the 10 core domain entities, attributes, methods, data types, and structural multiplicities.
3. **System Sequence Diagrams (SSD001-SSD027, 36 canonical pages):** Complete two-lifeline sequence models (Actor | :System) for all twenty-seven use cases featuring exact method signatures, return types, alternative/optional fragments, and decomposed child models (SSD012.1-SSD012.4, SSD020.1-SSD020.4, SSD025.1-SSD025.2, SSD026.1-SSD026.3).

---

## 1. BUSINESS ACTIVITY DIAGRAM {#1-business-activity-diagram}

All thirty-six canonical swimlane Business Activity Diagram pages (`AD001` through `AD027`, child-only multi-page structure for decomposed umbrella use cases) are registered below in exact SRS order:

| # | Diagram ID | Use Case / Child Title | Source File | Page |
| :---: | :--- | :--- | :--- | :---: |
| 1 | AD001 | Register Account | [AD001_Register_Account.drawio](../diagrams/AD/AD001_Register_Account.drawio) | Page 1 of 1 |
| 2 | AD002 | Send Verification Code | [AD002_Send_Verification_Code.drawio](../diagrams/AD/AD002_Send_Verification_Code.drawio) | Page 1 of 1 |
| 3 | AD003 | View Profile | [AD003_View_Profile.drawio](../diagrams/AD/AD003_View_Profile.drawio) | Page 1 of 1 |
| 4 | AD004 | Update Profile | [AD004_Update_Profile.drawio](../diagrams/AD/AD004_Update_Profile.drawio) | Page 1 of 1 |
| 5 | AD005 | Verify Landlord | [AD005_Verify_Landlord.drawio](../diagrams/AD/AD005_Verify_Landlord.drawio) | Page 1 of 1 |
| 6 | AD006 | Create Listing | [AD006_Create_Listing.drawio](../diagrams/AD/AD006_Create_Listing.drawio) | Page 1 of 1 |
| 7 | AD007 | View Listings | [AD007_View_Listings.drawio](../diagrams/AD/AD007_View_Listings.drawio) | Page 1 of 1 |
| 8 | AD008 | Update Listing | [AD008_Update_Listing.drawio](../diagrams/AD/AD008_Update_Listing.drawio) | Page 1 of 1 |
| 9 | AD009 | Archive Listing | [AD009_Archive_Listing.drawio](../diagrams/AD/AD009_Archive_Listing.drawio) | Page 1 of 1 |
| 10 | AD010 | Resubmit Listing | [AD010_Resubmit_Listing.drawio](../diagrams/AD/AD010_Resubmit_Listing.drawio) | Page 1 of 1 |
| 11 | AD011 | Verify Listing | [AD011_Verify_Listing.drawio](../diagrams/AD/AD011_Verify_Listing.drawio) | Page 1 of 1 |
| 12 | AD012.1 | Create Room | [AD012_Maintain_Room_Inventory.drawio](../diagrams/AD/AD012_Maintain_Room_Inventory.drawio) | Page 1 of 4 |
| 13 | AD012.2 | View Rooms | [AD012_Maintain_Room_Inventory.drawio](../diagrams/AD/AD012_Maintain_Room_Inventory.drawio) | Page 2 of 4 |
| 14 | AD012.3 | Assign Tenant | [AD012_Maintain_Room_Inventory.drawio](../diagrams/AD/AD012_Maintain_Room_Inventory.drawio) | Page 3 of 4 |
| 15 | AD012.4 | Remove Tenant | [AD012_Maintain_Room_Inventory.drawio](../diagrams/AD/AD012_Maintain_Room_Inventory.drawio) | Page 4 of 4 |
| 16 | AD013 | Apply Rental | [AD013_Apply_Rental.drawio](../diagrams/AD/AD013_Apply_Rental.drawio) | Page 1 of 1 |
| 17 | AD014 | Review Application | [AD014_Review_Application.drawio](../diagrams/AD/AD014_Review_Application.drawio) | Page 1 of 1 |
| 18 | AD015 | Accept Agreement | [AD015_Accept_Agreement.drawio](../diagrams/AD/AD015_Accept_Agreement.drawio) | Page 1 of 1 |
| 19 | AD016 | Submit Deposit Receipt | [AD016_Submit_Deposit_Receipt.drawio](../diagrams/AD/AD016_Submit_Deposit_Receipt.drawio) | Page 1 of 1 |
| 20 | AD017 | Verify Deposit | [AD017_Verify_Deposit.drawio](../diagrams/AD/AD017_Verify_Deposit.drawio) | Page 1 of 1 |
| 21 | AD018 | View Accommodation | [AD018_View_Accommodation.drawio](../diagrams/AD/AD018_View_Accommodation.drawio) | Page 1 of 1 |
| 22 | AD019 | Submit Rent Receipt | [AD019_Submit_Rent_Receipt.drawio](../diagrams/AD/AD019_Submit_Rent_Receipt.drawio) | Page 1 of 1 |
| 23 | AD020.1 | View Rent Ledger | [AD020_Manage_Rent_Ledger.drawio](../diagrams/AD/AD020_Manage_Rent_Ledger.drawio) | Page 1 of 4 |
| 24 | AD020.2 | Verify Rent Receipt | [AD020_Manage_Rent_Ledger.drawio](../diagrams/AD/AD020_Manage_Rent_Ledger.drawio) | Page 2 of 4 |
| 25 | AD020.3 | Record Rent Payment | [AD020_Manage_Rent_Ledger.drawio](../diagrams/AD/AD020_Manage_Rent_Ledger.drawio) | Page 3 of 4 |
| 26 | AD020.4 | Revert Payment Status | [AD020_Manage_Rent_Ledger.drawio](../diagrams/AD/AD020_Manage_Rent_Ledger.drawio) | Page 4 of 4 |
| 27 | AD021 | Set Lifestyle Preferences | [AD021_Set_Lifestyle_Preferences.drawio](../diagrams/AD/AD021_Set_Lifestyle_Preferences.drawio) | Page 1 of 1 |
| 28 | AD022 | Update Matching Priorities | [AD022_Update_Matching_Priorities.drawio](../diagrams/AD/AD022_Update_Matching_Priorities.drawio) | Page 1 of 1 |
| 29 | AD023 | View Compatible Housemates | [AD023_View_Compatible_Housemates.drawio](../diagrams/AD/AD023_View_Compatible_Housemates.drawio) | Page 1 of 1 |
| 30 | AD024 | Send Message | [AD024_Send_Message.drawio](../diagrams/AD/AD024_Send_Message.drawio) | Page 1 of 1 |
| 31 | AD025.1 | View Notifications | [AD025_Manage_Notifications.drawio](../diagrams/AD/AD025_Manage_Notifications.drawio) | Page 1 of 2 |
| 32 | AD025.2 | Manage Preferences | [AD025_Manage_Notifications.drawio](../diagrams/AD/AD025_Manage_Notifications.drawio) | Page 2 of 2 |
| 33 | AD026.1 | View Landlord Directory | [AD026_Manage_Landlord_Accounts.drawio](../diagrams/AD/AD026_Manage_Landlord_Accounts.drawio) | Page 1 of 3 |
| 34 | AD026.2 | Suspend Landlord | [AD026_Manage_Landlord_Accounts.drawio](../diagrams/AD/AD026_Manage_Landlord_Accounts.drawio) | Page 2 of 3 |
| 35 | AD026.3 | Activate Landlord | [AD026_Manage_Landlord_Accounts.drawio](../diagrams/AD/AD026_Manage_Landlord_Accounts.drawio) | Page 3 of 3 |
| 36 | AD027 | Report Landlord | [AD027_Report_Landlord.drawio](../diagrams/AD/AD027_Report_Landlord.drawio) | Page 1 of 1 |

---

## 2. CLASS DIAGRAM {#2-class-diagram}

The Domain Class Diagram defines the static conceptual structure of the Rental Accommodation and Housemate Matching System for UiTM Jasin, detailing the 10 core domain entities, their attributes, domain operations, and structural associations:

**Draw.io File:** [`docs/diagrams/domain_class_diagram.drawio`](../diagrams/domain_class_diagram.drawio)  
**Rendered Graphic:** [`docs/diagrams/domain_class_diagram.png`](../diagrams/domain_class_diagram.png)

```mermaid
classDiagram
    class User {
        +bigint id
        +string name
        +string email
        +timestamp email_verified_at
        +string password
        +string role
        +string student_id
        +string phone_number
        +string gender
        +string google_id
        +string avatar
        +json notification_preferences
        +boolean is_identity_verified
        +timestamp identity_verified_at
        +decimal identity_score
        +string mykad_name
        +string mykad_number
        +string verification_method
        +string verification_status
        +string identity_selfie_path
        +string identity_mykad_path
        +isIdentityVerified() bool
        +wantsEmailFor(key: string) bool
    }

    class Property {
        +bigint id
        +bigint user_id
        +string title
        +decimal monthly_rent
        +text address
        +int room_count
        +decimal distance_km
        +decimal latitude
        +decimal longitude
        +string furnishing
        +json amenities
        +string verification_document
        +string property_image
        +json property_images
        +string property_video
        +string status
        +text rejection_reason
        +string gender_preference
        +decimal deposit_amount
        +string bank_name
        +string bank_account_number
        +string bank_account_holder
        +string duitnow_qr
        +text house_rules
        +scopeForStudentGender(query, gender: string) Builder
        +isLockedByTenants() bool
    }

    class PropertyRoom {
        +bigint id
        +bigint property_id
        +string room_name
        +int capacity
        +is_private: boolean
        +getVacanciesCountAttribute() int
    }

    class RoomTenant {
        +bigint id
        +bigint property_room_id
        +bigint user_id
        +int share_count
        +timestamp joined_at
        +rentRecordForMonth(month: string) MonthlyRentRecord
    }

    class RentalApplication {
        +bigint id
        +bigint room_id
        +bigint student_id
        +date check_in_date
        +date check_out_date
        +is_private: boolean
        +text message
        +decimal deposit_amount
        +string deposit_receipt
        +string deposit_status
        +timestamp deposit_paid_at
        +timestamp deposit_verified_at
        +string status
        +text contract_terms
        +house_rules: text
        +timestamp student_agreed_at
        +string student_agreed_ip
        +string student_signature_name
        +text landlord_notes
        +isPending() bool
        +isContractOffered() bool
        +isAwaitingDeposit() bool
        +isPaymentSubmitted() bool
        +isApproved() bool
        +isRejected() bool
        +generateDefaultContract() string
    }

    class MonthlyRentRecord {
        +bigint id
        +bigint room_tenant_id
        +string billing_month
        +decimal amount
        +string status
        +string payment_method
        +string receipt_slip
        +text student_notes
        +text landlord_notes
        +timestamp submitted_at
        +timestamp verified_at
        +isPaid() bool
        +isPending() bool
        +isUnpaid() bool
    }

    class LifestyleProfile {
        +bigint id
        +bigint user_id
        +bigint property_id
        +bigint property_room_id
        +string gender
        +string course_code
        +int part_number
        +string target_unit
        +int roommates_needed
        +string sleeping_routine
        +string cleanliness_level
        +string smoking_vaping
        +string guest_policy
        +string study_environment
        +string transport_mode
        +string cooking_habit
        +string ac_usage
        +int weight_sleeping
        +int weight_cleanliness
        +int weight_smoking
        +int weight_guest
        +int weight_study
        +int weight_transport
        +int weight_cooking
        +int weight_ac
        +calculateMatchWith(other: LifestyleProfile) int
    }

    class Conversation {
        +bigint id
        +bigint sender_id
        +bigint receiver_id
        +timestamp created_at
        +timestamp updated_at
    }

    class Message {
        +bigint id
        +bigint conversation_id
        +bigint user_id
        +text body
        +boolean is_read
        +timestamp created_at
        +timestamp updated_at
    }

    class Notification {
        +uuid id
        +string type
        +string notifiable_type
        +bigint notifiable_id
        +text data
        +timestamp read_at
        +timestamp created_at
        +timestamp updated_at
    }

    User "1" --> "0..*" Property : owns (user_id)
    User "1" --> "0..*" LifestyleProfile : defines (user_id)
    User "1" --> "0..*" RentalApplication : submits as student (student_id)
    User "1" --> "0..*" RoomTenant : occupies (user_id)
    User "1" --> "0..*" Conversation : starts (sender_id)
    User "1" --> "0..*" Conversation : receives (receiver_id)
    User "1" --> "0..*" Message : sends (user_id)
    User "1" --> "0..*" Notification : receives (notifiable_id)
    Property "1" *-- "0..*" PropertyRoom : contains (property_id)
    PropertyRoom "1" --> "0..*" RoomTenant : houses (property_room_id)
    PropertyRoom "1" --> "0..*" RentalApplication : targets (room_id)
    PropertyRoom "0..1" <-- "0..*" LifestyleProfile : targeted by (property_room_id)
    RoomTenant "1" --> "0..*" MonthlyRentRecord : billed by (room_tenant_id)
    Conversation "1" *-- "0..*" Message : contains (conversation_id)
```

> Note: `Room` (`app/Models/Room.php`) is an alias subclass of `PropertyRoom` mapped to the same room inventory records table and is not a separate domain entity. In accordance with 3NF normalization, `LifestyleProfile` targets a property strictly through `PropertyRoom` (`property_room_id`), removing transitive `property_id` redundancy.

---

## 3. SYSTEM SEQUENCE DIAGRAM {#3-system-sequence-diagram}

All thirty-six canonical two-lifeline System Sequence Diagram pages (`SSD001` through `SSD027`, child-only multi-page structure for decomposed umbrella use cases) are registered below in exact SRS order:

| # | Diagram ID | Use Case / Child Title | Source File | Page |
| :---: | :--- | :--- | :--- | :---: |
| 1 | SSD001 | Register Account | [SSD001_Register_Account.drawio](../diagrams/SSD/SSD001_Register_Account.drawio) | Page 1 of 1 |
| 2 | SSD002 | Send Verification Code | [SSD002_Send_Verification_Code.drawio](../diagrams/SSD/SSD002_Send_Verification_Code.drawio) | Page 1 of 1 |
| 3 | SSD003 | View Profile | [SSD003_View_Profile.drawio](../diagrams/SSD/SSD003_View_Profile.drawio) | Page 1 of 1 |
| 4 | SSD004 | Update Profile | [SSD004_Update_Profile.drawio](../diagrams/SSD/SSD004_Update_Profile.drawio) | Page 1 of 1 |
| 5 | SSD005 | Verify Landlord | [SSD005_Verify_Landlord.drawio](../diagrams/SSD/SSD005_Verify_Landlord.drawio) | Page 1 of 1 |
| 6 | SSD006 | Create Listing | [SSD006_Create_Listing.drawio](../diagrams/SSD/SSD006_Create_Listing.drawio) | Page 1 of 1 |
| 7 | SSD007 | View Listings | [SSD007_View_Listings.drawio](../diagrams/SSD/SSD007_View_Listings.drawio) | Page 1 of 1 |
| 8 | SSD008 | Update Listing | [SSD008_Update_Listing.drawio](../diagrams/SSD/SSD008_Update_Listing.drawio) | Page 1 of 1 |
| 9 | SSD009 | Archive Listing | [SSD009_Archive_Listing.drawio](../diagrams/SSD/SSD009_Archive_Listing.drawio) | Page 1 of 1 |
| 10 | SSD010 | Resubmit Listing | [SSD010_Resubmit_Listing.drawio](../diagrams/SSD/SSD010_Resubmit_Listing.drawio) | Page 1 of 1 |
| 11 | SSD011 | Verify Listing | [SSD011_Verify_Listing.drawio](../diagrams/SSD/SSD011_Verify_Listing.drawio) | Page 1 of 1 |
| 12 | SSD012.1 | Create Room | [SSD012_Maintain_Room_Inventory.drawio](../diagrams/SSD/SSD012_Maintain_Room_Inventory.drawio) | Page 1 of 4 |
| 13 | SSD012.2 | View Rooms | [SSD012_Maintain_Room_Inventory.drawio](../diagrams/SSD/SSD012_Maintain_Room_Inventory.drawio) | Page 2 of 4 |
| 14 | SSD012.3 | Assign Tenant | [SSD012_Maintain_Room_Inventory.drawio](../diagrams/SSD/SSD012_Maintain_Room_Inventory.drawio) | Page 3 of 4 |
| 15 | SSD012.4 | Remove Tenant | [SSD012_Maintain_Room_Inventory.drawio](../diagrams/SSD/SSD012_Maintain_Room_Inventory.drawio) | Page 4 of 4 |
| 16 | SSD013 | Apply Rental | [SSD013_Apply_Rental.drawio](../diagrams/SSD/SSD013_Apply_Rental.drawio) | Page 1 of 1 |
| 17 | SSD014 | Review Application | [SSD014_Review_Application.drawio](../diagrams/SSD/SSD014_Review_Application.drawio) | Page 1 of 1 |
| 18 | SSD015 | Accept Agreement | [SSD015_Accept_Agreement.drawio](../diagrams/SSD/SSD015_Accept_Agreement.drawio) | Page 1 of 1 |
| 19 | SSD016 | Submit Deposit Receipt | [SSD016_Submit_Deposit_Receipt.drawio](../diagrams/SSD/SSD016_Submit_Deposit_Receipt.drawio) | Page 1 of 1 |
| 20 | SSD017 | Verify Deposit | [SSD017_Verify_Deposit.drawio](../diagrams/SSD/SSD017_Verify_Deposit.drawio) | Page 1 of 1 |
| 21 | SSD018 | View Accommodation | [SSD018_View_Accommodation.drawio](../diagrams/SSD/SSD018_View_Accommodation.drawio) | Page 1 of 1 |
| 22 | SSD019 | Submit Rent Receipt | [SSD019_Submit_Rent_Receipt.drawio](../diagrams/SSD/SSD019_Submit_Rent_Receipt.drawio) | Page 1 of 1 |
| 23 | SSD020.1 | View Rent Ledger | [SSD020_Manage_Rent_Ledger.drawio](../diagrams/SSD/SSD020_Manage_Rent_Ledger.drawio) | Page 1 of 4 |
| 24 | SSD020.2 | Verify Rent Receipt | [SSD020_Manage_Rent_Ledger.drawio](../diagrams/SSD/SSD020_Manage_Rent_Ledger.drawio) | Page 2 of 4 |
| 25 | SSD020.3 | Record Rent Payment | [SSD020_Manage_Rent_Ledger.drawio](../diagrams/SSD/SSD020_Manage_Rent_Ledger.drawio) | Page 3 of 4 |
| 26 | SSD020.4 | Revert Payment Status | [SSD020_Manage_Rent_Ledger.drawio](../diagrams/SSD/SSD020_Manage_Rent_Ledger.drawio) | Page 4 of 4 |
| 27 | SSD021 | Set Lifestyle Preferences | [SSD021_Set_Lifestyle_Preferences.drawio](../diagrams/SSD/SSD021_Set_Lifestyle_Preferences.drawio) | Page 1 of 1 |
| 28 | SSD022 | Update Matching Priorities | [SSD022_Update_Matching_Priorities.drawio](../diagrams/SSD/SSD022_Update_Matching_Priorities.drawio) | Page 1 of 1 |
| 29 | SSD023 | View Compatible Housemates | [SSD023_View_Compatible_Housemates.drawio](../diagrams/SSD/SSD023_View_Compatible_Housemates.drawio) | Page 1 of 1 |
| 30 | SSD024 | Send Message | [SSD024_Send_Message.drawio](../diagrams/SSD/SSD024_Send_Message.drawio) | Page 1 of 1 |
| 31 | SSD025.1 | View Notifications | [SSD025_Manage_Notifications.drawio](../diagrams/SSD/SSD025_Manage_Notifications.drawio) | Page 1 of 2 |
| 32 | SSD025.2 | Manage Preferences | [SSD025_Manage_Notifications.drawio](../diagrams/SSD/SSD025_Manage_Notifications.drawio) | Page 2 of 2 |
| 33 | SSD026.1 | View Landlord Directory | [SSD026_Manage_Landlord_Accounts.drawio](../diagrams/SSD/SSD026_Manage_Landlord_Accounts.drawio) | Page 1 of 3 |
| 34 | SSD026.2 | Suspend Landlord | [SSD026_Manage_Landlord_Accounts.drawio](../diagrams/SSD/SSD026_Manage_Landlord_Accounts.drawio) | Page 2 of 3 |
| 35 | SSD026.3 | Activate Landlord | [SSD026_Manage_Landlord_Accounts.drawio](../diagrams/SSD/SSD026_Manage_Landlord_Accounts.drawio) | Page 3 of 3 |
| 36 | SSD027 | Report Landlord | [SSD027_Report_Landlord.drawio](../diagrams/SSD/SSD027_Report_Landlord.drawio) | Page 1 of 1 |
