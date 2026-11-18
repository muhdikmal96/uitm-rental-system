# Software Requirements Specification (SRS)

## Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin (`uitm-rental-system`)

**Course:** CS266 Final Year Project  
**Faculty:** College of Computing, Informatics and Mathematics, Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin  
**Academic Session:** Semester March 2026 - August 2026 / October 2026 - February 2027  

**Prepared For:**  
Project Supervisor & Academic Reviewers  

**Prepared By:**  
Muhammad Ikmal Bin Russli (Student ID: 2025121149)  
Class: M3CS2666B  

**Document Version:** 4.0  
**Date:** 14 November 2026  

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
    - [3.1.1 PlantUML Specification (Draw.io Native)](#311-plantuml-specification-drawio-native)
    - [3.1.2 Mermaid.js Specification (Draw.io Native)](#312-mermaidjs-specification-drawio-native)
    - [3.1.3 Tabular Use Case Summary](#313-tabular-use-case-summary)
  - [3.2 USE CASE DESCRIPTION](#32-use-case-description)
    - [3.2.1 UC001 Register User Account](#321-uc001-register-user-account)
    - [3.2.2 UC002 View Profile](#322-uc002-view-profile)
    - [3.2.3 UC003 Update Profile](#323-uc003-update-profile)
    - [3.2.4 UC004 Verify Landlord Identity (Biometric e-KYC)](#324-uc004-verify-landlord-identity)
    - [3.2.5 UC005 Create Rental Listing](#325-uc005-create-rental-listing)
    - [3.2.6 UC006 View Rental Listings](#326-uc006-view-rental-listings)
    - [3.2.7 UC007 Update Rental Listing](#327-uc007-update-rental-listing)
    - [3.2.8 UC008 Delete Rental Listing](#328-uc008-delete-rental-listing)
    - [3.2.9 UC009 Resubmit Rejected Listing](#329-uc009-resubmit-rejected-listing)
    - [3.2.10 UC010 Manage Room Inventory & Vacancies](#3210-uc010-manage-room-inventory)
    - [3.2.11 UC011 Verify Rental Listing](#3211-uc011-verify-rental-listing)
    - [3.2.12 UC012 Audit Landlord Directory](#3212-uc012-audit-landlord-directory)
    - [3.2.13 UC013 Submit Room Tenancy Application](#3213-uc013-submit-room-tenancy-application)
    - [3.2.14 UC014 Review Tenancy Application](#3214-uc014-review-tenancy-application)
    - [3.2.15 UC015 Sign Digital Tenancy Agreement](#3215-uc015-sign-digital-tenancy-agreement)
    - [3.2.16 UC016 Manage Tenancy Deposit](#3216-uc016-manage-tenancy-deposit)
    - [3.2.17 UC017 View Active Accommodation Details](#3217-uc017-view-active-accommodation-details)
    - [3.2.18 UC018 Submit Monthly Rent Payment Slip](#3218-uc018-submit-monthly-rent-payment-slip)
    - [3.2.19 UC019 Manage Monthly Rent Payment Ledger](#3219-uc019-manage-monthly-rent-payment-ledger)
    - [3.2.20 UC020 Set Lifestyle Preferences](#3220-uc020-set-lifestyle-preferences)
    - [3.2.21 UC021 Update Lifestyle Priority Weights](#3221-uc021-update-lifestyle-priority-weights)
    - [3.2.22 UC022 View Compatible Housemates](#3222-uc022-view-compatible-housemates)
    - [3.2.23 UC023 Send In-App Message](#3223-uc023-send-in-app-message)
    - [3.2.24 UC024 Manage In-App Notifications](#3224-uc024-manage-in-app-notifications)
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
- [Appendix B - GROUP LOG](#appendix-b--group-log)

---

# Revisions {#revisions}

| Version | Primary Author(s) | Description of Version | Date Completed |
| :---: | :--- | :--- | :---: |
| **1.0** | Muhammad Ikmal Bin Russli | Initial draft of the Software Requirements Specification based on preliminary requirement gathering and survey findings from UiTM Jasin Non-Resident students. | 15/07/2026 |
| **2.0** | Muhammad Ikmal Bin Russli | Comprehensive architectural revision aligning all functional requirements, use cases, models, and sequence flows directly to the web platform requirements. | 21/10/2026 |
| **3.0** | Muhammad Ikmal Bin Russli | Critical architectural correction adhering to CS266 faculty standard: removed Login as a standalone use case; fully decomposed generic "Manage" groupings into explicit operational CRUD use cases (Profile, Rental Listings, Room Inventory, Lifestyle Profile); realigned architectural layout with Landlord and URHP Admin on the left and Student on the right. | 22/10/2026 |
| **4.0** | Muhammad Ikmal Bin Russli | Full Pyxis compliance alignment: adopted 3-digit identifiers (UC001-UC024), eliminated all design and implementation leakage across all use case specifications, and synchronized formal two-table layout with Pyxis faculty standard. | 14/11/2026 |

---

# 1 Introduction {#1-introduction}

## 1.0 Document Purpose {#10-document-purpose}

This Software Requirements Specification (SRS) document details the functional, non-functional, and behavioral requirements for the **Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin (`uitm-rental-system`)**. The primary purpose of this specification is to establish a rigorous, verified technical blueprint for developing, testing, deploying, and maintaining a centralized web-based accommodation and housemate compatibility platform. 

The system provides a governed ecosystem connecting three primary actors: **Non-Resident Students** seeking verified rental properties and compatible housemates, **Landlords** listing residential units and managing room inventories, and **URHP Administrators** (*Unit Residensi & Hospitaliti Pelajar*, formerly UPNR) overseeing institutional verification, utility bill authentications, and student off-campus welfare. 

In strict adherence to the UiTM CS266 final year project requirements and faculty reference standards (modeled after the Employee Leave Management System specification), operational functions are deconstructed into explicit Create, Read, Update, and Delete (CRUD) use cases. User onboarding begins directly with User Account Registration, while authentication is handled as a system-level security precondition rather than a discrete functional use case.

## 1.1 Product Scope {#11-product-scope}

The `uitm-rental-system` addresses the unstructured, fragmented, and vulnerable nature of off-campus student accommodation discovery around UiTM Cawangan Melaka Kampus Jasin. Currently, rental transactions rely on unvetted Telegram/WhatsApp chat groups, resulting in scattered listings, severe information decay, potential rental fraud, and frequent interpersonal roommate conflicts. The system replaces these informal channels with a secure, centralized web portal.

### System Products
* **Public & Student Accommodation Directory:** A structured catalog presenting verified rental listings with dynamic filtering (budget, distance, furnishing, room vacancies), interactive map coordinates, multi-photo galleries, and video walkthroughs.
* **Landlord Management Workspace:** A self-service portal enabling landlords to register properties, upload utility bills for ownership verification, auto-generate bedroom slots, manually assign or evict tenants, and evaluate rental tenancy applications.
* **URHP Administration Console:** A central governance dashboard enabling university housing officers to inspect landlord utility bills, approve or reject listings with actionable chat-based feedback, track verified portfolios, and audit landlord registries.
* **Housemate Recommendation & Matching Engine:** An algorithm-driven matchmaking board applying strict institutional gender isolation and a normalized Weighted Scoring Model across eight lifestyle behavioral dimensions with configurable priority weights.
* **Direct Real-Time Communication Hub:** An integrated messaging system providing contextual floating badges for property rental inquiries, housemate matchmaking discussions, and official URHP administrative notices.

### System Functions
* Enforce institutional registration using official UiTM student email domain (`@student.uitm.edu.my`), 10-digit student ID validation, and Google OAuth Single Sign-On (SSO).
* Provide automatic gender detection via Malay patronymic indicators (`BIN`, `BINTI`, etc.) and enforce strict opposite-gender access restrictions.
* Dynamically lock vacant or mixed-gender properties to a single gender once the first verified resident occupies a room.
* Automate room breakdown generation based on landlord-specified house capacities, supporting both shared-room and private-room tenancy arrangements.
* Provide dynamic rent-share calculations for active student occupants based on cumulative occupied shares within each property.

### System Limitations
* The system does not process direct financial transactions, rental deposits, or digital payment gateway checkouts (tenancy deposit status is tracked administratively).
* The system does not generate legally binding digital tenancy agreement contracts or provide electronic signature validation.
* Physical property inspections remain the responsibility of the tenant and landlord; administrative verification is strictly restricted to digital proof of ownership (e.g., utility bill authentication).

### Objectives and Benefits
* **Objective:** To eliminate inefficiencies and fraudulent risks associated with unmoderated Telegram and WhatsApp chat channels.
* **Benefit:** Reduces search time, eliminates repetitive inquiries, and guarantees that students only inspect legitimate properties vetted by university administration.
* **Objective:** To minimize roommate incompatibility, emotional distress, and premature lease terminations through an empirical weighted matching algorithm.
* **Benefit:** Pairs students according to compatible living routines, hygiene tolerance, and study habits while upholding strict institutional gender boundaries.
* **Goal:** To deliver a transparent, secure, and user-friendly web portal that empowers students, landlords, and university administrative staff.

## 1.2 Intended Audience and Document Overview {#12-intended-audience-and-document-overview}

This specification is prepared for:
1. **Academic Supervisors and FYP Examiners:** To evaluate architectural depth, algorithmic rigor, system modeling completeness, and alignment with UiTM CS266 degree standards.
2. **Software Engineers and Full-Stack Developers:** To inspect route definitions, controller logic, database schema mappings, validation rules, and algorithm implementations.
3. **Quality Assurance Engineers and Testers:** To design test suites, execute boundary condition verifications, and confirm functional acceptance criteria.
4. **URHP University Administrators:** To understand governance pipelines, verification responsibilities, and system access boundaries.

The document is organized into five numbered sections and two technical appendices. Section 2 describes user profiles, operational environments, and system constraints. Section 3 presents the formal Use Case Diagram (PlantUML and Mermaid.js) and twenty-four exhaustive Use Case Specifications. Section 4 specifies Non-Functional Requirements. Section 5 outlines database and compliance requirements. Appendix A references detailed requirement models, while Appendix B summarizes the development group log.

## 1.3 Definitions, Acronyms and Abbreviations {#13-definitions-acronyms-and-abbreviations}

| Term / Acronym | Definition |
| :--- | :--- |
| **URHP** | *Unit Residensi & Hospitaliti Pelajar* (Student Residency and Hospitality Unit, formerly known as UPNR), the official university administrative body responsible for student housing at UiTM Jasin. |
| **NR Student** | Non-Resident Student; an enrolled UiTM student residing in private off-campus accommodation. |
| **Landlord** | A property owner or authorized property manager registered to advertise rental units to UiTM students. |
| **SSO** | Single Sign-On; user authentication via Google OAuth 2.0 utilizing official institutional email credentials. |
| **CBF** | Content-Based Filtering; a recommendation method recommending items based on user preferences and property features. |
| **Weighted Scoring Model** | A mathematical algorithm calculating lifestyle compatibility percentages by weighting individual attribute similarities with user-defined priority levels. |
| **Dynamic Tenant Locking** | An automated constraint where a property designated as 'Any / Mixed' becomes locked to a single gender as soon as the first student tenant is assigned. |
| **CRUD** | Create, Read, Update, and Delete database operations. |
| **MVC** | Model-View-Controller software design pattern separating presentation, business logic, and data. |
| **ORM** | Object-Relational Mapping technique for interacting with relational databases through object-oriented paradigms. |
| **PDPA** | Personal Data Protection Act 2010 (Malaysia). |

## 1.4 Document Conventions {#14-document-conventions}

This document follows IEEE 830-1998 standards and UiTM Faculty of Computer and Mathematical Sciences formatting requirements:
* Font: Arial, 11 pt, single line spacing, with 1-inch margins on all sides.
* Requirements Identifiers:
  * **FR-xxx**: Functional Requirements
  * **NFR-xxx**: Non-Functional Requirements
  * **UCxxx**: Use Case identifiers (UC001 through UC024)
  * **UCDxxx**: Use Case Activity Diagrams
  * **SSDxxx**: System Sequence Diagrams
* Core system parameters and institutional entities are highlighted in bold.

## 1.5 References and Acknowledgments {#15-references-and-acknowledgments}

* Faculty of Computer and Mathematical Sciences, UiTM Melaka (Kampus Jasin), *Final Year Project Guidelines for CS266 (Bachelor of Computer Science (Hons.))*, 2026.
* IEEE Std 830-1998, *IEEE Recommended Practice for Software Requirements Specifications*, IEEE Computer Society.
* Laws of Malaysia, *Personal Data Protection Act 2010 (Act 709)*.
* Special acknowledgment to the administration of **Unit Residensi & Hospitaliti Pelajar (URHP) UiTM Jasin** and the **Jawatankuasa Perwakilan Non-Resident (JPNR) UiTM Jasin** for providing empirical operational context, workflow requirements, and student survey validation data.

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
- **Minimal Relationships:** Master use-case diagrams focus on direct primary actor associations with the system boundary (no drawn extension edges, preventing visual clutter). Domain extensions discussed textually (such as `UC009 Resubmit Rejected Listing` extending `UC007 Update Rental Listing`) are documented in tabular specifications and detailed use-case descriptions.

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

rectangle "UiTM Rental Accommodation and Housemate Recommendation System" {
  usecase "UC001: Register User Account" as UC001
  usecase "UC002: View Profile" as UC002
  usecase "UC003: Update Profile" as UC003
  usecase "UC004: Verify Landlord Identity (Biometric e-KYC)" as UC004
  usecase "UC005: Create Rental Listing" as UC005
  usecase "UC006: View Rental Listings" as UC006
  usecase "UC007: Update Rental Listing" as UC007
  usecase "UC008: Delete Rental Listing" as UC008
  usecase "UC009: Resubmit Rejected Listing" as UC009
  usecase "UC010: Manage Room Inventory & Vacancies" as UC010
  usecase "UC011: Verify Rental Listing" as UC011
  usecase "UC012: Audit Landlord Directory" as UC012
  usecase "UC013: Submit Room Tenancy Application" as UC013
  usecase "UC014: Review Tenancy Application" as UC014
  usecase "UC015: Sign Digital Tenancy Agreement" as UC015
  usecase "UC016: Manage Tenancy Deposit" as UC016
  usecase "UC017: View Active Accommodation Details" as UC017
  usecase "UC018: Submit Monthly Rent Payment Slip" as UC018
  usecase "UC019: Manage Monthly Rent Payment Ledger" as UC019
  usecase "UC020: Set Lifestyle Preferences" as UC020
  usecase "UC021: Update Lifestyle Priority Weights" as UC021
  usecase "UC022: View Compatible Housemates" as UC022
  usecase "UC023: Send In-App Message" as UC023
  usecase "UC024: Manage In-App Notifications" as UC024
}

' Left Primary Actors
Landlord --> UC001
Landlord --> UC002
Landlord --> UC003
Landlord --> UC004
Landlord --> UC005
Landlord --> UC006
Landlord --> UC007
Landlord --> UC008
Landlord --> UC009
Landlord --> UC010
Landlord --> UC014
Landlord --> UC016
Landlord --> UC019
Landlord --> UC023
Landlord --> UC024

Admin --> UC002
Admin --> UC003
Admin --> UC004
Admin --> UC006
Admin --> UC008
Admin --> UC011
Admin --> UC012
Admin --> UC023
Admin --> UC024

' Right Primary Actor
UC001 <-- Student
UC002 <-- Student
UC003 <-- Student
UC006 <-- Student
UC013 <-- Student
UC015 <-- Student
UC016 <-- Student
UC017 <-- Student
UC018 <-- Student
UC020 <-- Student
UC021 <-- Student
UC022 <-- Student
UC023 <-- Student
UC024 <-- Student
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
    subgraph SystemBoundary ["UiTM Rental Accommodation and Housemate Recommendation System"]
        direction TB
        UC001(["UC001: Register User Account"])
        UC002(["UC002: View Profile"])
        UC003(["UC003: Update Profile"])
        UC004(["UC004: Verify Landlord Identity (Biometric e-KYC)"])
        UC005(["UC005: Create Rental Listing"])
        UC006(["UC006: View Rental Listings"])
        UC007(["UC007: Update Rental Listing"])
        UC008(["UC008: Delete Rental Listing"])
        UC009(["UC009: Resubmit Rejected Listing"])
        UC010(["UC010: Manage Room Inventory & Vacancies"])
        UC011(["UC011: Verify Rental Listing"])
        UC012(["UC012: Audit Landlord Directory"])
        UC013(["UC013: Submit Room Tenancy Application"])
        UC014(["UC014: Review Tenancy Application"])
        UC015(["UC015: Sign Digital Tenancy Agreement"])
        UC016(["UC016: Manage Tenancy Deposit"])
        UC017(["UC017: View Active Accommodation Details"])
        UC018(["UC018: Submit Monthly Rent Payment Slip"])
        UC019(["UC019: Manage Monthly Rent Payment Ledger"])
        UC020(["UC020: Set Lifestyle Preferences"])
        UC021(["UC021: Update Lifestyle Priority Weights"])
        UC022(["UC022: View Compatible Housemates"])
        UC023(["UC023: Send In-App Message"])
        UC024(["UC024: Manage In-App Notifications"])
    end

    %% Right Primary Actor
    subgraph RightActors [" "]
        direction TB
        Student["fa:fa-user-graduate Student"]
    end

    %% Left Actor Associations
    Landlord --- UC001
    Landlord --- UC002
    Landlord --- UC003
    Landlord --- UC004
    Landlord --- UC005
    Landlord --- UC006
    Landlord --- UC007
    Landlord --- UC008
    Landlord --- UC009
    Landlord --- UC010
    Landlord --- UC014
    Landlord --- UC016
    Landlord --- UC019
    Landlord --- UC023
    Landlord --- UC024

    Admin --- UC002
    Admin --- UC003
    Admin --- UC004
    Admin --- UC006
    Admin --- UC008
    Admin --- UC011
    Admin --- UC012
    Admin --- UC023
    Admin --- UC024

    %% Right Actor Associations
    UC001 --- Student
    UC002 --- Student
    UC003 --- Student
    UC006 --- Student
    UC013 --- Student
    UC015 --- Student
    UC016 --- Student
    UC017 --- Student
    UC018 --- Student
    UC020 --- Student
    UC021 --- Student
    UC022 --- Student
    UC023 --- Student
    UC024 --- Student
```

### 3.1.3 Tabular Use Case Summary

| No. | Use Case ID | Use Case Name | Primary Actor(s) | Operational Description |
| :---: | :---: | :--- | :--- | :--- |
| **1** | **UC001** | Register User Account | Student, Landlord | Creates user accounts enforcing institutional domain and 10-digit student ID. |
| **2** | **UC002** | View Profile | Student, Landlord, Admin | Retrieves personal profile attributes, roles, and institutional details. |
| **3** | **UC003** | Update Profile | Student, Landlord, Admin | Modifies user contact phone numbers, names, avatar, or passwords. |
| **4** | **UC004** | Verify Landlord Identity (Biometric e-KYC) | Landlord, URHP Admin | Validates landlord identity via automated face verification and IC match or manual review. |
| **5** | **UC005** | Create Rental Listing | Landlord | Submits property details, photos, video walkthrough, and proof of ownership utility bill. |
| **6** | **UC006** | View Rental Listings | Student, Landlord, Admin | Browses rental directories with multi-attribute filtering and institutional gender isolation. |
| **7** | **UC007** | Update Rental Listing | Landlord | Modifies rental fees, furnishing condition, photos, or listing descriptions. |
| **8** | **UC008** | Delete Rental Listing | Landlord, URHP Admin | Removes or archives property listings from the active directory. |
| **9** | **UC009** | Resubmit Rejected Listing | Landlord | Re-uploads corrected ownership documents following administrative rejection (`<<extend>>` UC007). |
| **10** | **UC010** | Manage Room Inventory & Vacancies | Landlord | Auto-generates bedroom slots, adds custom rooms, sets occupancy status, and assigns tenants. |
| **11** | **UC011** | Verify Rental Listing | URHP Admin | Audits utility bills; approves listings to go live or rejects with actionable feedback. |
| **12** | **UC012** | Audit Landlord Directory | URHP Admin | Inspects registered landlords, contact numbers, and total registered listings. |
| **13** | **UC013** | Submit Room Tenancy Application | Student | Lodges tenancy booking for a specific room with intended move-in date. |
| **14** | **UC014** | Review Tenancy Application | Landlord | Evaluates pending applications, approves tenancy, and issues rental contract offer. |
| **15** | **UC015** | Sign Digital Tenancy Agreement | Student | Reviews standard tenancy clauses and digitally signs the rental contract. |
| **16** | **UC016** | Manage Tenancy Deposit | Student, Landlord | Student uploads deposit payment receipt; Landlord audits and verifies deposit status. |
| **17** | **UC017** | View Active Accommodation Details | Student | Displays assigned room, landlord info, active co-tenants, and dynamic rent shares. |
| **18** | **UC018** | Submit Monthly Rent Payment Slip | Student | Uploads proof of monthly rental bank transfer for landlord verification. |
| **19** | **UC019** | Manage Monthly Rent Payment Ledger | Landlord | Tracks monthly student rental payment checklist, marks paid records, and audits slips. |
| **20** | **UC020** | Set Lifestyle Preferences | Student | Records baseline living habits across 8 behavioral dimensions. |
| **21** | **UC021** | Update Lifestyle Priority Weights | Student | Configures priority weights (1-3) across the 8 behavioral dimensions. |
| **22** | **UC022** | View Compatible Housemates | Student | Ranks same-gender roommates using the normalized Weighted Scoring Model. |
| **23** | **UC023** | Send In-App Message | Student, Landlord, Admin | Dispatches real-time messages with contextual inquiry cards for rooms and housemates. |
| **24** | **UC024** | Manage In-App Notifications | Student, Landlord, Admin | Displays system notifications, marks read status, and configures alert preferences. |

## 3.2 USE CASE DESCRIPTION {#32-use-case-description}

### 3.2.1 UC001 Register User Account {#321-uc001-register-user-account}

| Use Case ID: | UC001 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Register User Account | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord | |
| :--- | :--- | :--- |
| **Description:** | Registers a new user account through two dedicated authentication channels: Landlord email registration with a 6-digit One-Time Password (OTP) verification, and Student institutional Google Single Sign-On (SSO) restricted to @student.uitm.edu.my email domains with automatic 10-digit student ID extraction and patronymic gender classification. | |
| **Preconditions:** | The actor is an unauthenticated guest user navigating to the registration interface. | |
| **Postconditions:** | A verified user account is created in the database; user session is authenticated; Landlord is directed to the Landlord Dashboard; Student is directed to the Accommodation Directory. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  typically upon initial user onboarding. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Registration page.<br>2. Selects the Landlord registration channel.<br>3. Enters Full Name, Email, Phone Number, Password, and Password Confirmation.<br>4. Submits the registration form.<br>5. Checks email inbox and retrieves the 6-digit OTP code.<br>6. Enters the 6-digit OTP code into the verification form and submits. | 1.1 Displays registration options for Landlord and Student.<br>2.1 Renders the Landlord registration form with required input fields.<br>3.1 Captures form input values.<br>4.1 Validates form inputs for required syntax, password complexity, and email uniqueness in the database.<br>4.2 Generates a secure 6-digit OTP verification code with an expiration timestamp.<br>4.3 Dispatches a verification email containing the OTP code to the landlord's email address.<br>4.4 Displays the OTP verification interface.<br>5.1 Validates the submitted OTP against the stored code and expiration timestamp.<br>5.2 Saves the new landlord account with verified email status in the database.<br>5.3 Authenticates the user session and directs the user to the Landlord Dashboard with a confirmation message. |
| **Alternative Courses:** | A1: Student Google SSO Registration:<br>1. Student clicks 'Sign in with Google' button.<br>2. System redirects to the Google institutional authentication portal.<br>3. Student authenticates using official UiTM Google student credentials.<br>4. System validates that the email domain strictly ends with @student.uitm.edu.my.<br>5. System extracts the 10-digit Student ID from the email address and detects student gender from patronymic tokens in the name (BIN for Male, BINTI for Female).<br>6. System creates a verified student account in the database.<br>7. System authenticates the session and directs the student to the Accommodation Directory. | |
| **Exceptions:** | E1: Non-UiTM Student Email: If a user attempts student registration with a non-institutional email, the system rejects the attempt with an error message: 'Access restricted: Registration requires an official UiTM student email ending with @student.uitm.edu.my'.<br>E2: Duplicate Email Address: If the email already exists in the database, the system displays an error message: 'The email address is already registered.'<br>E3: Invalid or Expired OTP: If the entered OTP code is incorrect or has expired, the system prompts the user to re-enter the code or request a new OTP.<br>E4: Password Validation Failure: If password fields fail complexity criteria or do not match, the system displays an inline validation alert. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Automatic patronymic gender classification ensures institutional gender segregation policies for accommodation are strictly maintained from the point of registration. | |

---

### 3.2.2 UC002 View Profile {#322-uc002-view-profile}

| Use Case ID: | UC002 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Retrieves and displays personal account profile information, contact numbers, email address, assigned role, avatar photo, and academic identifier for authenticated users. | |
| **Preconditions:** | 1. Actor must be authenticated and logged into the system.<br>2. User account record exists in the system database. | |
| **Postconditions:** | The system successfully displays the user's current profile details on the Profile page. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent  -  typically whenever a user checks settings or account status. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks the user profile icon or avatar in the navigation bar.<br>2. Selects 'View Profile'.<br>3. Reviews personal details, email, contact telephone, account role, and student ID (if applicable). | 1.1 Retrieves account attributes (Name, Email, Phone, Role, Avatar, and Student ID if applicable) from the database.<br>2.1 Displays the Profile page showing current account attributes, avatar, and role badge.<br>2.2 Displays read-only institutional attributes alongside editable personal fields. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Expired Session: If the user session has expired, the system redirects to the login screen with an alert: 'Your session has expired. Please log in again.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Sensitive fields such as Role and Student ID are displayed in read-only format to prevent unauthorized modifications. | |

---

### 3.2.3 UC003 Update Profile {#323-uc003-update-profile}

| Use Case ID: | UC003 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Updates editable personal profile information including full name, contact telephone number, and avatar profile picture. | |
| **Preconditions:** | 1. Actor must be authenticated and logged into the system.<br>2. User navigates to the profile editing interface. | |
| **Postconditions:** | 1. Updated profile information and avatar image are successfully saved in the database and system storage.<br>2. The system displays confirmation that the update was successful.<br>3. The user interface reflects the updated information. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  typically when personal contact details or photo need updating. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Edit Profile section.<br>2. Modifies Full Name or Contact Phone Number.<br>3. Uploads a new profile picture file.<br>4. Clicks the 'Save Changes' button. | 1.1 Displays the editable profile form pre-filled with current account information.<br>2.1 Captures updated text inputs.<br>3.1 Validates avatar image format (JPEG, PNG, WebP) and file size (up to 5MB).<br>3.2 Saves the uploaded image file in system storage.<br>4.1 Validates name and telephone syntax.<br>4.2 Preserves the original institutional student email address for student accounts to maintain domain integrity.<br>4.3 Saves updated profile data in the database.<br>4.4 Displays a confirmation notification: 'Profile updated successfully.' |
| **Alternative Courses:** | A1: Email Update by Landlord: If a Landlord modifies their email address, the system resets the email verification status and prompts for OTP re-verification. | |
| **Exceptions:** | E1: Invalid Avatar Format or Size: If the uploaded avatar exceeds 5MB or has an unsupported format, the system displays an error: 'The avatar must be an image (JPEG, PNG, WebP) not exceeding 5MB.'<br>E2: Invalid Contact Number: If phone number format is invalid, the system displays an inline validation alert. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Password updates are decoupled and handled independently via dedicated account security verification. | |

---

### 3.2.4 UC004 Verify Landlord Identity (Biometric e-KYC) {#324-uc004-verify-landlord-identity-biometric-e-kyc}

| Use Case ID: | UC004 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Landlord Identity (Biometric e-KYC) | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Verifies landlord identity through automated biometric Electronic Know-Your-Customer (e-KYC) matching, cross-referencing an uploaded government-issued MyKad identity card with a live webcam snapshot selfie against a facial recognition similarity threshold. | |
| **Preconditions:** | The actor is authenticated as a Landlord with unverified identity status. | |
| **Postconditions:** | 1. Landlord identity verification status is updated to verified in the database.<br>2. A verified landlord badge is granted.<br>3. Full property listing publishing privileges are unlocked. | |
| **Priority:** | High | |
| **Frequency of Use:** | Once per landlord onboarding lifecycle. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Identity Verification section on the Landlord Dashboard.<br>2. Uploads scanned MyKad identity card image file.<br>3. Activates device webcam and captures live front-facing snapshot selfie.<br>4. Clicks 'Submit for Biometric Verification' button. | 1.1 Displays the biometric verification interface and webcam camera viewfinder.<br>2.1 Validates identity document file format (JPEG, PNG) and file size (up to 5MB).<br>2.2 Stores temporary document image in secure local storage.<br>3.1 Captures live snapshot data and stores temporary selfie image.<br>4.1 Executes automated facial feature extraction and similarity comparison between the identity card photo and live selfie.<br>4.2 Verifies that the similarity score satisfies the verification threshold.<br>4.3 Updates landlord identity status to verified in the database.<br>4.4 Removes temporary selfie image from storage to protect user privacy.<br>4.5 Displays a success confirmation message: 'Biometric identity verified successfully.' |
| **Alternative Courses:** | A1: Request Manual Administrative Review: If biometric automated confidence falls below the automated threshold, the landlord selects 'Request Manual Review'; the system queues the verification request for manual inspection by URHP Admin. | |
| **Exceptions:** | E1: Facial Mismatch: If facial comparison does not satisfy the similarity threshold, the system displays: 'Face verification did not meet the similarity threshold. Please ensure adequate lighting and retake your selfie.'<br>E2: No Face Detected: If the system cannot detect a clear face in either the identity card or the selfie, the system prompts: 'Face detection failed: Please ensure an unobstructed, clearly visible face photo.'<br>E3: Camera Access Denied: If webcam permissions are not granted, the system prompts the user to enable camera access in their browser. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Biometric verification prevents fraudulent and impersonated rental listings, protecting students from off-campus rental scams. | |

---

### 3.2.5 UC005 Create Rental Listing {#325-uc005-create-rental-listing}

| Use Case ID: | UC005 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Submits a new rental accommodation listing including property title, description, address, monthly rent, deposit requirement, distance to campus, furnishing status, amenities, property photos, walkthrough video, and proof-of-ownership utility bill for administrative verification. | |
| **Preconditions:** | The actor is authenticated as Landlord and identity verification requirements are satisfied. | |
| **Postconditions:** | A new rental listing record with Pending Verification status is created in the database; uploaded media and verification documents are saved in system storage. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a landlord introduces a new accommodation unit into the system. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks 'Add New Property' on the Landlord Dashboard.<br>2. Enters listing Title, Description, Address, Monthly Rent, Deposit Amount, and Campus Distance.<br>3. Selects Furnishing Level (Fully Furnished, Partially Furnished, Unfurnished) and checks available amenities.<br>4. Uploads official ownership verification document (utility bill or assessment tax receipt, up to 5MB).<br>5. Uploads property gallery photos (1 to 10 images) and optional walkthrough video (up to 25MB).<br>6. Submits the property listing form. | 1.1 Displays the multi-part property creation form.<br>2.1 Captures and validates textual and numeric inputs.<br>3.1 Records selected amenities and accommodation attributes.<br>4.1 Validates verification document format (PDF, JPEG, PNG) and stores file in verification repository.<br>5.1 Validates media formats and file counts.<br>5.2 Stores media files in property storage and assigns cover thumbnail.<br>6.1 Creates property listing record with Pending Verification status in the database.<br>6.2 Directs landlord to the Room Inventory configuration screen with a confirmation message: 'Listing submitted successfully. Please configure your room inventory.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Missing Ownership Document: If the landlord does not upload an ownership proof document, the system halts submission with an error: 'Proof of ownership document is required.'<br>E2: Missing Property Images: If no photos are uploaded, the system prompts: 'At least one property photo must be provided.'<br>E3: File Limit Exceeded: If uploaded images exceed 10 files or video exceeds 25MB, the system displays an upload limit error. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | New listings remain hidden from student search results until audited and approved by URHP Admin. | |

---

### 3.2.6 UC006 View Rental Listings {#326-uc006-view-rental-listings}

| Use Case ID: | UC006 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rental Listings | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 July 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Displays the rental accommodation catalog with role-based filtering: Students view verified active listings filtered by institutional gender boundaries, budget, and distance; Landlords view their owned listing portfolio; URHP Admins view the master directory. | |
| **Preconditions:** | The actor navigates to the accommodation catalog interface. | |
| **Postconditions:** | Matching property listings are retrieved from the database and displayed with photos, monthly rent, vacancy status, and amenities. | |
| **Priority:** | High | |
| **Frequency of Use:** | Very Frequent  -  primary discovery catalog for students and portfolio dashboard for landlords. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Accommodation Directory.<br>2. Applies search keywords, maximum rent filter, furnishing type, or sorting order (lowest price, most vacancies, nearest campus).<br>3. Browses displayed property cards.<br>4. Selects a specific listing card to view detailed specifications. | 1.1 Identifies actor role and authentication state.<br>2.1 For student actors, filters listings to show only verified properties matching the student's gender category.<br>2.2 For landlord actors, retrieves properties owned by the authenticated landlord.<br>2.3 For admin actors, retrieves all registered listings across the system.<br>2.4 Calculates real-time room vacancy numbers across active tenancy records.<br>3.1 Displays paginated listing cards showing cover photos, monthly rent, campus distance, and vacancy badges.<br>4.1 Displays the comprehensive Property Details page. |
| **Alternative Courses:** | A1: Landlord Views Portfolio: Landlord navigates to owned listings; system displays properties categorized by status (Verified, Pending Verification, Rejected).<br>A2: URHP Admin Views Directory: Admin navigates to master inventory; system displays all listings with moderation and verification controls. | |
| **Exceptions:** | E1: No Matching Listings Found: If no properties match search filters, the system displays an informative empty state: 'No accommodation listings match your selected search criteria.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Strict institutional gender filtering ensures that male students cannot view female-only properties and female students cannot view male-only properties. | |

---

### 3.2.7 UC007 Update Rental Listing {#327-uc007-update-rental-listing}

| Use Case ID: | UC007 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 02 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Modifies details of an existing rental listing, such as property description, rental rates, deposit amounts, furnishing levels, amenities, and property photos. | |
| **Preconditions:** | The actor is authenticated as Landlord and owns the selected property listing. | |
| **Postconditions:** | Listing details are updated in the database; if core structural or ownership changes occur, the listing is flagged for re-verification. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  when property details or rental terms change. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Landlord Properties dashboard.<br>2. Selects 'Edit Listing' on a specific property.<br>3. Modifies rental price, description, amenities, or uploads replacement photos.<br>4. Clicks the 'Save Changes' button. | 1.1 Retrieves and displays owned property listings.<br>2.1 Displays property edit form pre-filled with existing data.<br>3.1 Validates updated inputs and media files.<br>4.1 Saves updated property data in the database.<br>4.2 Displays confirmation: 'Property listing updated successfully.' |
| **Alternative Courses:** | A1: Price Adjustment: If only rental price is updated without structural modification, verification status remains active. | |
| **Exceptions:** | E1: Unauthorized Modification: If a landlord attempts to edit a listing owned by another account, the system denies access with an authorization error.<br>E2: Validation Error: If required fields are omitted or rent value is negative, the system highlights errors. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Property ownership documents cannot be swapped silently; document revisions follow UC009. | |

---

### 3.2.8 UC008 Delete Rental Listing {#328-uc008-delete-rental-listing}

| Use Case ID: | UC008 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Delete Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Removes or archives a rental property listing from the active directory. | |
| **Preconditions:** | The actor is authenticated with appropriate ownership or administrative moderation privileges. | |
| **Postconditions:** | The property listing is archived or deleted in the database and removed from public search results. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Rare  -  when property is no longer offered for student rent. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Property Management screen.<br>2. Selects 'Delete Listing' on the target property.<br>3. Confirms deletion action in the confirmation prompt. | 1.1 Displays list of manageable property listings.<br>2.1 Displays confirmation prompt warning of irreversible deletion.<br>3.1 Verifies that no active student tenancy contracts exist for the property.<br>3.2 Archives the listing and updates status in the database.<br>3.3 Removes property from the active public directory.<br>3.4 Displays confirmation message: 'Listing deleted successfully.' |
| **Alternative Courses:** | A1: Admin Moderation Removal: URHP Admin deletes a non-compliant listing; system dispatches an explanatory notification to the landlord. | |
| **Exceptions:** | E1: Active Tenancy Exists: If the property has active student tenants or signed contracts, the system blocks deletion: 'Cannot delete property with active tenancy contracts.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Historical financial and payment records remain preserved for institutional audit compliance. | |

---

### 3.2.9 UC009 Resubmit Rejected Listing {#329-uc009-resubmit-rejected-listing}

| Use Case ID: | UC009 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Resubmit Rejected Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Allows a landlord to review administrative rejection notes, rectify missing or invalid ownership documents, and resubmit a rejected property listing for URHP verification. | |
| **Preconditions:** | The property listing has Rejected status with recorded administrative rejection feedback. | |
| **Postconditions:** | Property status is updated from Rejected to Pending Verification in the database; audit notification is dispatched to URHP Admin. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  following an administrative rejection. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Rejected Listings section on the Landlord Dashboard.<br>2. Selects 'Rectify and Resubmit' on the rejected listing.<br>3. Uploads a corrected proof-of-ownership document (e.g. updated utility bill).<br>4. Enters rectification notes and clicks 'Resubmit for Review'. | 1.1 Displays rejected properties with administrative rejection reasons.<br>2.1 Displays listing edit form highlighting the rejection feedback.<br>3.1 Validates uploaded document format and size (up to 5MB).<br>3.2 Replaces previous verification document in storage.<br>4.1 Updates property status to Pending Verification in the database.<br>4.2 Records resubmission timestamp and rectification notes.<br>4.3 Dispatches an audit notification to URHP Admin.<br>4.4 Displays confirmation: 'Listing resubmitted successfully for administrative review.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Missing Replacement Document: If landlord attempts resubmission without attaching an updated document, the system prompts: 'Please upload an updated verification document.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Extends UC007 Update Rental Listing by introducing document rectification and administrative status transition. | |

---

### 3.2.10 UC010 Manage Room Inventory & Vacancies {#3210-uc010-manage-room-inventory-and-vacancies}

| Use Case ID: | UC010 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Room Inventory & Vacancies | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Manages individual room units within a rental property, including auto-generating room slots based on total bedrooms, creating custom rooms, setting gender restrictions, defining room capacities, and updating vacancy statuses. | |
| **Preconditions:** | The actor is authenticated as Landlord and owns the selected property. | |
| **Postconditions:** | Room records are created, updated, or deleted in the database; real-time property capacity and vacancy numbers are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  during listing setup and whenever room vacancies change. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Room Inventory tab of a property.<br>2. Selects 'Auto-Generate Rooms' or clicks 'Add Custom Room'.<br>3. Configures room details (Room Name, Capacity, Room Type, Monthly Rate) and submits. | 1.1 Retrieves and displays configured rooms, tenant assignments, and occupancy counters.<br>2.1 Displays room configuration options.<br>3.1 Validates room capacity (minimum 1) and rental values.<br>3.2 Saves room records in the database associated with the property.<br>3.3 Recalculates total property vacancy and capacity.<br>3.4 Displays updated room list with confirmation: 'Room inventory updated successfully.' |
| **Alternative Courses:** | A1: Update Room Availability Status: Landlord manually marks a room as fully occupied or available for rent. | |
| **Exceptions:** | E1: Cannot Delete Occupied Room: If landlord attempts to delete a room with active student tenants, the system prevents deletion: 'Cannot delete room with active tenants.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Room vacancies dynamically synchronize with accepted student tenancy applications. | |

---

### 3.2.11 UC011 Verify Rental Listing {#3211-uc011-verify-rental-listing}

| Use Case ID: | UC011 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Audits submitted property ownership documents (utility bills, assessment tax receipts) against registered landlord identity records, and either approves the listing to go live or rejects it with structured feedback. | |
| **Preconditions:** | Admin is authenticated and navigating the URHP Verification Queue. | |
| **Postconditions:** | Property listing status is updated to Verified (published) or Rejected in the database; notification is dispatched to the landlord. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  regular administrative moderation workflow. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Property Verification Queue.<br>2. Selects a pending listing for review.<br>3. Audits the utility bill name, address, and account against landlord identity records.<br>4. Selects 'Approve Listing' and confirms. | 1.1 Retrieves and displays pending property listings ordered by submission timestamp.<br>2.1 Displays property details, uploaded media, and proof-of-ownership document.<br>3.1 Displays verification decision controls (Approve / Reject).<br>4.1 Updates property status to Verified in the database.<br>4.2 Publishes listing to the active public student directory.<br>4.3 Dispatches an approval notification to the landlord.<br>4.4 Displays confirmation: 'Property listing approved and published successfully.' |
| **Alternative Courses:** | A1: Reject Listing with Feedback:<br>1. Admin selects 'Reject Listing'.<br>2. Admin enters specific rejection reason (e.g. 'Utility bill address does not match property location').<br>3. System updates property status to Rejected in the database and stores feedback.<br>4. System notifies landlord of rejection with actionable rectification guidance. | |
| **Exceptions:** | E1: Missing Rejection Reason: If admin attempts rejection without providing feedback, the system requires input: 'Rejection reason is required.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Ensures off-campus accommodation meets institutional safety, legitimacy, and student welfare standards. | |

---

### 3.2.12 UC012 Audit Landlord Directory {#3212-uc012-audit-landlord-directory}

| Use Case ID: | UC012 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Audit Landlord Directory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Provides comprehensive administrative oversight of all registered landlords, their identity verification statuses, contact details, owned properties, and active student tenant counts. | |
| **Preconditions:** | URHP Admin is authenticated and logged into the system. | |
| **Postconditions:** | Landlord directory data is compiled from the database and displayed with administrative oversight controls. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  for institutional monitoring and student welfare audits. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Landlord Directory section in the Admin Portal.<br>2. Applies search or filters by verification status (Verified, Pending, Unverified).<br>3. Selects a specific landlord record to view complete history. | 1.1 Queries the database for registered landlords, property counts, and verification records.<br>2.1 Displays landlord table with Name, Email, Contact, Verification Badge, and Total Listings.<br>3.1 Displays landlord profile summary, uploaded identity documents, and list of owned properties. |
| **Alternative Courses:** | A1: Administrative Landlord Suspension: Admin suspends a non-compliant landlord account; system revokes listing publishing rights and hides properties. | |
| **Exceptions:** | E1: Unauthorized Access: If non-admin user attempts access, the system denies permission. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Centralized registry assists UiTM administration in liaising with local residential communities and resolving off-campus issues. | |

---

### 3.2.13 UC013 Submit Room Tenancy Application {#3213-uc013-submit-room-tenancy-application}

| Use Case ID: | UC013 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Room Tenancy Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 01 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables a student to apply for rental tenancy in a specific room within a verified accommodation listing, specifying intended move-in date, lease duration, and personal notes. | |
| **Preconditions:** | Student is authenticated, has completed gender profile, and property is verified with available vacancies matching student gender. | |
| **Postconditions:** | A tenancy application record with Pending status is created in the database; notification is dispatched to the landlord. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a student applies for accommodation. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Property Details page.<br>2. Selects an available room matching student gender.<br>3. Enters Intended Move-in Date, Lease Duration, and optional message to landlord.<br>4. Submits the tenancy application. | 1.1 Displays property details, room list, and available vacancy indicators.<br>2.1 Displays room booking form with rent rate and deposit terms.<br>3.1 Captures application parameters.<br>4.1 Validates move-in date and room availability.<br>4.2 Verifies student has no conflicting active tenancy.<br>4.3 Saves tenancy application record with Pending status in the database.<br>4.4 Sends in-app and email notification to the landlord.<br>4.5 Displays confirmation: 'Application submitted successfully. Awaiting landlord review.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Room Fully Occupied: If selected room has reached maximum capacity, the system displays: 'Selected room is fully occupied.'<br>E2: Gender Policy Violation: If a student attempts to apply for a property restricted to the opposite gender, the system blocks application: 'Application restricted: Property gender policy does not match your profile.'<br>E3: Duplicate Application: If student already has a pending application for the same room, the system notifies: 'You already have a pending application for this room.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Application does not hold room vacancy until approved by landlord and formalized via digital tenancy contract. | |

---

### 3.2.14 UC014 Review Tenancy Application {#3214-uc014-review-tenancy-application}

| Use Case ID: | UC014 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review Tenancy Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Enables a landlord to evaluate pending student room tenancy applications, inspect applicant student profiles, and approve or reject applications with contractual terms. | |
| **Preconditions:** | Landlord is authenticated and has received pending applications for owned properties. | |
| **Postconditions:** | Application status is updated to Approved or Rejected in the database; if approved, a digital tenancy agreement draft is initialized and dispatched to the student. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever tenancy applications are submitted. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Tenancy Applications tab on the Landlord Dashboard.<br>2. Selects an application to inspect details.<br>3. Clicks 'Approve Application'. | 1.1 Displays list of pending applications with student names, room applied, and submission dates.<br>2.1 Displays applicant profile, proposed move-in date, and contact information.<br>3.1 Prompts landlord to confirm agreement terms, monthly rent, and deposit requirement.<br>3.2 Updates application status to Approved in the database.<br>3.3 Initializes a digital tenancy agreement record.<br>3.4 Sends approval notification and contract signing prompt to student.<br>3.5 Displays confirmation: 'Application approved. Tenancy agreement forwarded to student.' |
| **Alternative Courses:** | A1: Reject Application:<br>1. Landlord selects 'Reject Application'.<br>2. Enters optional explanation reason.<br>3. System updates application status to Rejected in the database.<br>4. System dispatches notification to student informing them of the outcome. | |
| **Exceptions:** | E1: Room Capacity Exhausted: If room capacity was filled by another confirmed tenancy in the interim, the system alerts: 'Room has reached maximum capacity.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Approval triggers the formal digital contracting workflow in UC015. | |

---

### 3.2.15 UC015 Sign Digital Tenancy Agreement {#3215-uc015-sign-digital-tenancy-agreement}

| Use Case ID: | UC015 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Sign Digital Tenancy Agreement | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables a student to review standard digital tenancy agreement terms (house rules, rental rates, deposit conditions, and lease duration) and digitally sign the contract to formalize tenancy. | |
| **Preconditions:** | Student application has been approved by the landlord and contract is in Pending Signature status. | |
| **Postconditions:** | Agreement record is updated with student digital signature timestamp in the database; status transitions to Awaiting Deposit; landlord is notified. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  finalizing approved accommodation bookings. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Tenancy Agreement notification or My Tenancy section.<br>2. Reviews tenancy clauses, inventory checklist, and student conduct rules.<br>3. Types full legal name or draws digital signature in agreement panel.<br>4. Checks agreement acknowledgment box and clicks 'Sign and Accept Agreement'. | 1.1 Retrieves agreement draft and displays terms, property details, rent amount, and deposit sum.<br>2.1 Renders digital agreement document with signature panel.<br>3.1 Captures signature data.<br>4.1 Validates signature input and acknowledgment.<br>4.2 Records digital signature timestamp and student identifier in the database.<br>4.3 Updates agreement status to Signed / Awaiting Deposit.<br>4.4 Dispatches notification to landlord.<br>4.5 Displays confirmation: 'Agreement signed successfully. Please proceed with deposit payment.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Incomplete Signature: If signature or agreement acknowledgment is omitted, the system alerts: 'Please sign and check the agreement acknowledgment.'<br>E2: Agreement Expired: If signing deadline has passed, the system displays: 'This tenancy agreement offer has expired.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Provides a legally binding institutional record protecting student welfare and preventing arbitrary eviction. | |

---

### 3.2.16 UC016 Manage Tenancy Deposit {#3216-uc016-manage-tenancy-deposit}

| Use Case ID: | UC016 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Tenancy Deposit | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord | |
| :--- | :--- | :--- |
| **Description:** | Facilitates the tenancy deposit workflow where the student uploads proof of security deposit bank transfer, and the landlord audits and verifies deposit receipt to finalize room booking. | |
| **Preconditions:** | Tenancy agreement is digitally signed by the student. | |
| **Postconditions:** | Deposit payment record is verified in the database; tenancy status transitions to Active; room vacancy counter is decremented; student is officially enrolled as room tenant. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  completing tenancy onboarding. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Student navigates to the Deposit Payment section.<br>2. Student uploads bank transfer payment slip.<br>3. Student submits deposit slip.<br>4. Landlord inspects uploaded payment slip on Landlord Dashboard.<br>5. Landlord clicks 'Verify Deposit'. | 1.1 Displays bank transfer details, required deposit sum, and receipt upload form.<br>2.1 Validates receipt file format (PDF, JPEG, PNG) and stores receipt in system storage.<br>3.1 Updates deposit record status to Pending Verification in the database.<br>3.2 Sends audit notification to landlord.<br>4.1 Displays submitted deposit receipt and amount.<br>5.1 Updates deposit status to Verified in the database.<br>5.2 Activates tenancy record and assigns student to room tenant inventory.<br>5.3 Decrements available room vacancy count.<br>5.4 Sends confirmation notification to student.<br>5.5 Displays confirmation: 'Deposit verified successfully. Tenancy is now active.' |
| **Alternative Courses:** | A1: Deposit Slip Rejection: If slip is illegible or amount is insufficient, landlord rejects slip with feedback; student is notified to re-upload receipt. | |
| **Exceptions:** | E1: Invalid File Type: If uploaded slip is not PDF or image, the system displays a validation error. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Final verification commits room reservation and creates active accommodation records. | |

---

### 3.2.17 UC017 View Active Accommodation Details {#3217-uc017-view-active-accommodation-details}

| Use Case ID: | UC017 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Active Accommodation Details | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Displays comprehensive details of the student's current active rental accommodation, including property address, landlord contact information, assigned room number, list of active co-tenants, and dynamic rent breakdown. | |
| **Preconditions:** | Student has an active, verified tenancy contract in the system. | |
| **Postconditions:** | Active tenancy and accommodation details are retrieved from the database and displayed on the student portal. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  whenever a resident student accesses their housing dashboard. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to 'My Accommodation' on the Student Portal.<br>2. Reviews accommodation details. | 1.1 Retrieves active tenancy record for the student from the database.<br>2.1 Displays property title, full address, landlord name, phone number, and email.<br>2.2 Displays assigned room number, room type, and monthly rental amount.<br>2.3 Displays active co-tenants in the same residential unit with names and contact details.<br>2.4 Displays quick links for monthly rent payment submission. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: No Active Tenancy: If student has no active accommodation, the system displays an informative empty state: 'You do not have an active rental accommodation. Browse the directory to find a home.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Facilitates house coordination and communication among off-campus student housemates. | |

---

### 3.2.18 UC018 Submit Monthly Rent Payment Slip {#3218-uc018-submit-monthly-rent-payment-slip}

| Use Case ID: | UC018 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Monthly Rent Payment Slip | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Allows a resident student to submit proof of monthly rental bank transfer by uploading a payment slip, specifying the payment month and reference number for landlord auditing. | |
| **Preconditions:** | Student has an active tenancy in the system. | |
| **Postconditions:** | A rent payment record with Pending status and uploaded slip is recorded in the database; landlord is notified. | |
| **Priority:** | High | |
| **Frequency of Use:** | Monthly  -  per billing cycle. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Rent Payment section on the Student Portal.<br>2. Selects Billing Month and enters Payment Reference Number.<br>3. Uploads bank transfer receipt file.<br>4. Submits payment slip. | 1.1 Displays current billing cycle, monthly rent amount due, and payment submission form.<br>2.1 Captures payment details.<br>3.1 Validates receipt file format (PDF, JPEG, PNG) and size (up to 5MB).<br>3.2 Stores receipt in payment storage.<br>4.1 Saves payment record with Pending status in the database.<br>4.2 Dispatches audit notification to landlord.<br>4.3 Displays confirmation: 'Monthly rent slip submitted successfully. Awaiting landlord verification.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Missing Receipt: If slip file is omitted, the system alerts: 'Payment receipt file is required.'<br>E2: Duplicate Submission: If payment was already recorded as verified for that billing cycle, the system alerts: 'Payment for this month is already verified.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Provides a verifiable paper trail for both student and landlord, eliminating payment disputes. | |

---

### 3.2.19 UC019 Manage Monthly Rent Payment Ledger {#3219-uc019-manage-monthly-rent-payment-ledger}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage Monthly Rent Payment Ledger | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Enables a landlord to monitor and manage the monthly rent collection ledger across all active tenants, audit uploaded payment slips, and record payment verifications. | |
| **Preconditions:** | Landlord is authenticated and has active tenancies across owned properties. | |
| **Postconditions:** | Rent ledger records are updated to Paid or Rejected in the database; tenant payment status is refreshed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  especially around the monthly rental due date. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Rent Ledger section on the Landlord Dashboard.<br>2. Filters or inspects tenants with Pending Payment Slips.<br>3. Selects a tenant payment record and views the payment slip.<br>4. Clicks 'Verify Payment'. | 1.1 Retrieves active tenants, billing schedules, and payment statuses for the current month from the database.<br>2.1 Displays submitted receipts, payment timestamps, and amounts.<br>3.1 Displays uploaded slip image/document for audit.<br>4.1 Updates payment record status to Paid in the database.<br>4.2 Updates ledger summary and payment balance.<br>4.3 Dispatches payment receipt confirmation notification to student.<br>4.4 Displays confirmation: 'Payment verified successfully.' |
| **Alternative Courses:** | A1: Reject Payment Slip:<br>1. Landlord selects 'Reject Slip'.<br>2. Enters reason (e.g. 'Amount transferred does not match rent due').<br>3. System updates payment record to Rejected and notifies student to resubmit. | |
| **Exceptions:** | E1: Unverified Tenancy: System prevents recording rent for non-active agreements. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Ledger gives landlords an automated overview of paid versus overdue tenant balances. | |

---

### 3.2.20 UC020 Set Lifestyle Preferences {#3220-uc020-set-lifestyle-preferences}

| Use Case ID: | UC020 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Set Lifestyle Preferences | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Allows a student to declare personal living habits and lifestyle preferences across 8 behavioral dimensions (Cleanliness, Sleep Schedule, Study Environment, Guest Policy, Smoking/Vaping, Cooking Frequency, Pet Policy, and Noise Tolerance). | |
| **Preconditions:** | Student is authenticated and possesses an active account. | |
| **Postconditions:** | Student lifestyle preference records are saved in the database; baseline profile is initialized for housemate recommendation matching. | |
| **Priority:** | High | |
| **Frequency of Use:** | Initial setup  -  updated whenever personal lifestyle habits change. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Lifestyle Profile section on the Student Portal.<br>2. Selects preference options across all 8 behavioral dimensions (Cleanliness, Sleep, Study, Guests, Smoking, Cooking, Pets, Noise).<br>3. Clicks 'Save Lifestyle Profile'. | 1.1 Displays lifestyle questionnaire across the 8 behavioral dimensions with descriptive options.<br>2.1 Captures selected options for all dimensions.<br>3.1 Validates that all required dimensions are answered.<br>3.2 Stores lifestyle preference record in the database.<br>3.3 Recalculates housemate matching compatibility cache.<br>3.4 Displays confirmation: 'Lifestyle profile saved successfully.' |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | E1: Incomplete Questionnaire: If any dimension is left unselected, the system highlights missing questions: 'Please complete all lifestyle dimensions.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Forms the foundational habit vectors utilized by the Weighted Scoring Model in UC022. | |

---

### 3.2.21 UC021 Update Lifestyle Priority Weights {#3221-uc021-update-lifestyle-priority-weights}

| Use Case ID: | UC021 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Lifestyle Priority Weights | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Enables a student to customize the relative importance weights (Low = 1, Medium = 2, High = 3) assigned to each of the 8 lifestyle dimensions, personalizing the recommendation algorithm to prioritize their most critical compatibility criteria. | |
| **Preconditions:** | Student has completed initial lifestyle preference questionnaire (UC020). | |
| **Postconditions:** | Custom weight coefficients are updated in the database; housemate compatibility scores are recalibrated based on the updated weights. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional  -  when student wants to fine-tune recommendation rankings. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the Priority Weights tab in the Lifestyle Profile section.<br>2. Adjusts weight levels for individual dimensions (e.g. sets Cleanliness to High, Sleep Schedule to High, Cooking to Low).<br>3. Clicks 'Update Weights'. | 1.1 Retrieves existing priority weight settings and displays rating controls for each dimension.<br>2.1 Captures adjusted weight values between 1 and 3.<br>3.1 Validates weight inputs.<br>3.2 Saves customized weight vector in the database.<br>3.3 Triggers recalibration of compatibility scores against potential housemate profiles.<br>3.4 Displays confirmation: 'Priority weights updated successfully. Compatibility scores refreshed.' |
| **Alternative Courses:** | A1: Reset to Default Weights: Student selects 'Reset to Equal Weights'; system sets all dimensions to default weight of 1. | |
| **Exceptions:** | E1: Invalid Weight Range: If weight falls outside acceptable scale (1-3), system displays validation warning. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Directly influences the denominator and numerator of the Weighted Scoring Model. | |

---

### 3.2.22 UC022 View Compatible Housemates {#3222-uc022-view-compatible-housemates}

| Use Case ID: | UC022 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Compatible Housemates | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 29 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Renders an institutional recommendation list of compatible potential housemates of the same gender, computed via the Weighted Scoring Model, displaying compatibility match percentages, shared lifestyle habits, and direct contact options. | |
| **Preconditions:** | Student has configured lifestyle preferences (UC020). | |
| **Postconditions:** | Compatible housemate profiles are retrieved from the database, ranked by match percentage, and displayed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent  -  core housemate discovery feature. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Navigates to the 'Find Housemates' section.<br>2. Requests housemate recommendations.<br>3. Browses ranked list of compatible student profiles.<br>4. Selects a profile card. | 1.1 Identifies student gender and retrieves active lifestyle preferences and priority weights.<br>2.1 Enforces strict institutional gender segregation, filtering pool to candidates of the same gender.<br>2.2 Excludes currently occupied housemates or student's own account.<br>2.3 Calculates compatibility scores across all 8 lifestyle dimensions using the Weighted Scoring Model.<br>2.4 Ranks candidates in descending order of overall match percentage.<br>3.1 Displays candidate cards with match score badge, academic program, top common habits, and bio.<br>4.1 Displays detailed compatibility breakdown comparing side-by-side habits.<br>4.2 Provides 'Send Message' action to initiate in-app inquiry. |
| **Alternative Courses:** | A1: Filter by Program: Student applies faculty or study year filters to narrow compatible housemates. | |
| **Exceptions:** | E1: No Profiles Matching Criteria: If no candidates exist in the same-gender pool, system displays: 'No compatible housemates found at this time. Check back later.'<br>E2: Lifestyle Profile Incomplete: If student has not set lifestyle preferences, system redirects to UC020 with prompt: 'Please complete your lifestyle profile to unlock housemate recommendations.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Cross-gender matching is strictly blocked at the system architecture level to comply with UiTM non-resident student welfare policies. | |

---

### 3.2.23 UC023 Send In-App Message {#3223-uc023-send-in-app-message}

| Use Case ID: | UC023 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send In-App Message | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 30 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Allows authenticated users to send real-time in-app messages and exchange accommodation inquiries, including contextual inquiry cards for specific properties or housemate profiles. | |
| **Preconditions:** | Actor is authenticated and possesses active access to messaging conversations. | |
| **Postconditions:** | Message record is saved in the database; conversation thread is updated; recipient receives an in-app message notification. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent  -  during accommodation inquiry and negotiation. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks 'Message Landlord' or 'Contact Housemate', or opens Messages tab.<br>2. Views conversation thread.<br>3. Types message text in the input box.<br>4. Clicks 'Send Message'. | 1.1 Retrieves existing conversation history between participants from the database.<br>2.1 Displays message bubbles with timestamps, sender identity, and any attached property inquiry card.<br>3.1 Captures message text.<br>4.1 Validates message text is not empty and within character limit (up to 2000 characters).<br>4.2 Saves message record in the database.<br>4.3 Updates conversation last-message timestamp.<br>4.4 Dispatches real-time notification to recipient.<br>4.5 Appends message to chat thread and displays delivery confirmation. |
| **Alternative Courses:** | A1: Contextual Listing Inquiry: Student initiates chat from a listing page; system automatically attaches property summary card to the first message. | |
| **Exceptions:** | E1: Empty Message: If message body is blank, system disables send action.<br>E2: Blocked / Inactive Account: If recipient account has been suspended by URHP Admin, system displays: 'Cannot send message: Recipient account is inactive.' | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Keeps communications on-platform for auditability in case of tenancy disputes. | |

---

### 3.2.24 UC024 Manage In-App Notifications {#3224-uc024-manage-in-app-notifications}

| Use Case ID: | UC024 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Manage In-App Notifications | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 30 September 2026 | **Date Last Updated:** | 14 November 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Displays real-time system notifications and alerts (such as application status changes, contract offers, deposit verifications, and new messages), enabling users to inspect alerts, mark individual or all notifications as read, and jump to related resource pages. | |
| **Preconditions:** | Actor is authenticated and logged into the system. | |
| **Postconditions:** | Notification records have read status updated in the database; unread counter badge in navigation is refreshed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent  -  whenever users receive updates or check alerts. | |
| **Normal Course of Events:** | **Actor Action** | **System Response** |
| | 1. Clicks notification bell icon in top navigation header.<br>2. Browses the list of unread notification alerts.<br>3. Selects a specific notification item. | 1.1 Retrieves unread notification records for the user from the database.<br>1.2 Displays notification dropdown list showing alert summary, timestamp, and unread count.<br>2.1 Displays notification summaries with actionable links.<br>3.1 Updates selected notification status to read in the database.<br>3.2 Decrements unread badge counter in the navigation bar.<br>3.3 Navigates user to the relevant page associated with the notification (such as Tenancy Agreement or Rent Payment Tracker). |
| **Alternative Courses:** | A1: Mark All as Read:<br>1. User clicks 'Mark All as Read' button.<br>2. System updates all unread notifications for the user to read status in the database.<br>3. System resets unread badge counter to zero.<br><br>A2: Empty Notification List:<br>1. System detects no notifications for the user.<br>2. System displays: 'No notifications available.' | |
| **Exceptions:** | E1: Notification Record Not Found: System displays an error alert stating the notification record is no longer available.<br>E2: Unauthorized Access: System blocks access if a user attempts to view notifications belonging to another account. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | System notifications are generated automatically upon critical lifecycle events, including tenancy application submissions, contract offers, deposit verifications, and new messages. | |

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
* Core transactional entity schemas (`room_tenants`, `monthly_rent_records`, and `rental_applications`) are normalized to **Third Normal Form (3NF)** by eliminating transitive foreign keys to remove data redundancy while supporting efficient join queries across properties, rooms, tenants, and applications; the co-dependency between `property_id` and `property_room_id` in `lifestyle_profiles` is an acknowledged domain dependency boundary.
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

Formal requirement models supporting the twenty-four decomposed CRUD use cases are documented below and in the companion specification:  
👉 **[`docs/diagrams_mermaid.md`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams_mermaid.md)**  
👉 **Draw.io File:** [`docs/diagrams/domain_class_diagram.drawio`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams/domain_class_diagram.drawio)

Appendix A includes:
1. **Master Use Case Diagram (PlantUML & Mermaid.js):** Landlord and URHP Admin on the left, Student on the right, and centered vertical boundary.
2. **Business Activity Diagrams (Swimlane Format: Actor vs System):** Complete visual workflows for all twenty-four Use Cases (UC001 through UC024).
3. **Class Diagram (Domain Model):** Complete class specifications depicting attributes, methods, data types, and multiplicities across domain entity models.
4. **System Sequence Diagrams (SSD):** Detailed sequence diagrams for all twenty-four Use Cases featuring Actor, `:System` lifelines, exact method signatures, return types, and decision fragments (alternative and optional courses).

---

## A.1 Domain Class Diagram (DCD)

The Domain Class Diagram defines the static conceptual structure of the UiTM Rental Accommodation and Housemate Recommendation System, detailing the 10 core domain entities, their attributes, domain operations, and structural associations:

👉 **Draw.io File:** [`docs/diagrams/domain_class_diagram.drawio`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams/domain_class_diagram.drawio)  
👉 **Rendered Graphic:** [`docs/diagrams/domain_class_diagram.png`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams/domain_class_diagram.png)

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
    Property "0..1" <-- "0..*" LifestyleProfile : targeted by (property_id)
    PropertyRoom "1" --> "0..*" RoomTenant : houses (property_room_id)
    PropertyRoom "1" --> "0..*" RentalApplication : targets (room_id)
    PropertyRoom "0..1" <-- "0..*" LifestyleProfile : targeted by (property_room_id)
    RoomTenant "1" --> "0..*" MonthlyRentRecord : billed by (room_tenant_id)
    Conversation "1" *-- "0..*" Message : contains (conversation_id)
```

> Note: `Room` (`app/Models/Room.php`) is an alias subclass of `PropertyRoom` mapped to the same `property_rooms` table and is not a separate domain entity.

---

# Appendix B - GROUP LOG {#appendix-b--group-log}

| Date | Phase / Milestone | Tasks Completed | Responsible Person(s) | Status |
| :---: | :--- | :--- | :--- | :---: |
| **15/03/2026** | Project Initiation | Project ideation, supervisor consultation, problem identification for UiTM Jasin NR students. | Muhammad Ikmal | Completed |
| **05/04/2026** | Requirement Gathering | Distributed empirical survey (33 NR respondents); interviewed JPNR / URHP representatives. | Muhammad Ikmal | Completed |
| **20/05/2026** | Architectural Design | Established IEEE SRS template; mapped database schemas, ERD, and core actors (Student, Landlord, URHP Admin). | Muhammad Ikmal | Completed |
| **15/07/2026** | SRS Specification v1.0 | Initial documentation of Functional & Non-Functional Requirements, Use Case descriptions, and mockups. | Muhammad Ikmal | Completed |
| **15/08/2026** | Core Development | Implemented Laravel 12 authentication, Google OAuth SSO, and landlord property submission with utility bill upload. | Muhammad Ikmal | Completed |
| **15/09/2026** | Advanced Workflows | Implemented room management, auto-generation, tenancy application pipeline, and dynamic gender locking. | Muhammad Ikmal | Completed |
| **30/09/2026** | Recommendation Engine | Developed Weighted Scoring Model for Housemate Matching Board with 8 lifestyle criteria and custom priority weights. | Muhammad Ikmal | Completed |
| **15/10/2026** | Verification & Messaging | Integrated URHP admin audit pipeline, rejection reasoning, and real-time in-app contextual chat messaging. | Muhammad Ikmal | Completed |
| **22/10/2026** | CS266 Architectural Alignment | Removed Login use case; decomposed all generic "Manage" groupings into 19 explicit CRUD use cases; aligned layout with Landlord and URHP Admin on the left and Student on the right. | Muhammad Ikmal | Completed |
