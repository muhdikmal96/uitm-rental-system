# Software Requirements Specification (SRS)

## Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin (`uitm-rental-system`)

**Course:** CS266 Final Year Project  
**Faculty:** Faculty of Computer and Mathematical Sciences, Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin  
**Academic Session:** Semester March 2026 – August 2026 / October 2026 – February 2027  

**Prepared For:**  
Project Supervisor & Academic Reviewers  

**Prepared By:**  
Muhammad Ikmal Bin Russli (Student ID: 2025121149)  
Class: M3CS2666B  

**Document Version:** 3.0  
**Date:** 22 October 2026  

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
    - [3.2.1 UC001 User Account Registration](#321-uc001-user-account-registration)
    - [3.2.2 UC002 View Profile](#322-uc002-view-profile)
    - [3.2.3 UC003 Update Profile](#323-uc003-update-profile)
    - [3.2.4 UC004 Create Rental Listing](#324-uc004-create-rental-listing)
    - [3.2.5 UC005 View Rental Listings](#325-uc005-view-rental-listings)
    - [3.2.6 UC006 Update Rental Listing](#326-uc006-update-rental-listing)
    - [3.2.7 UC007 Delete Rental Listing](#327-uc007-delete-rental-listing)
    - [3.2.8 UC008 Resubmit Rejected Listing](#328-uc008-resubmit-rejected-listing)
    - [3.2.9 UC009 Add Room Details](#329-uc009-add-room-details)
    - [3.2.10 UC010 Update Room Status](#3210-uc010-update-room-status)
    - [3.2.11 UC011 Verify Rental Listing](#3211-uc011-verify-rental-listing)
    - [3.2.12 UC012 View Landlord Directory](#3212-uc012-view-landlord-directory)
    - [3.2.13 UC013 Submit Room Tenancy Application](#3213-uc013-submit-room-tenancy-application)
    - [3.2.14 UC014 Review Tenancy Application](#3214-uc014-review-tenancy-application)
    - [3.2.15 UC015 View Active Accommodation Details](#3215-uc015-view-active-accommodation-details)
    - [3.2.16 UC016 Set Lifestyle Preferences](#3216-uc016-set-lifestyle-preferences)
    - [3.2.17 UC017 Update Lifestyle Priorities](#3217-uc017-update-lifestyle-priorities)
    - [3.2.18 UC018 View Compatible Housemates Matching Board](#3218-uc018-view-compatible-housemates-matching-board)
    - [3.2.19 UC019 Send In-App Message](#3219-uc019-send-in-app-message)
- [4 Other Non-functional Requirements](#4-other-non-functional-requirements)
  - [4.0 Performance Requirements](#40-performance-requirements)
  - [4.1 Safety and Security Requirements](#41-safety-and-security-requirements)
  - [4.2 Software Quality Attributes](#42-software-quality-attributes)
- [5 Other Requirements](#5-other-requirements)
  - [5.1 Database Requirements](#51-database-requirements)
  - [5.2 Language and Regional Settings](#52-language-and-regional-settings)
  - [5.3 Performance Requirements](#53-performance-requirements)
  - [5.4 Safety and Compliance](#54-safety-and-compliance)
- [Appendix A – REQUIREMENT MODELS](#appendix-a--requirement-models)
- [Appendix B – GROUP LOG](#appendix-b--group-log)

---

# Revisions {#revisions}

| Version | Primary Author(s) | Description of Version | Date Completed |
| :---: | :--- | :--- | :---: |
| **1.0** | Muhammad Ikmal Bin Russli | Initial draft of the Software Requirements Specification based on preliminary requirement gathering and survey findings from UiTM Jasin Non-Resident students. | 15/07/2026 |
| **2.0** | Muhammad Ikmal Bin Russli | Comprehensive architectural revision aligning all functional requirements, use cases, models, and sequence flows directly to the implemented Laravel 11 MVC codebase. | 21/10/2026 |
| **3.0** | Muhammad Ikmal Bin Russli | Critical architectural correction adhering to CS266 faculty standard: removed Login as a standalone use case; fully decomposed generic "Manage" groupings into explicit operational CRUD use cases (Profile, Rental Listings, Room Inventory, Lifestyle Profile); realigned architectural layout with Landlord/Admin on left and Student on right. | 22/10/2026 |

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

The document is organized into five numbered sections and two technical appendices. Section 2 describes user profiles, operational environments, and system constraints. Section 3 presents the formal Use Case Diagram (PlantUML and Mermaid.js) and nineteen exhaustive Use Case Specifications. Section 4 specifies Non-Functional Requirements. Section 5 outlines database and compliance requirements. Appendix A references detailed requirement models, while Appendix B summarizes the development group log.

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
| **MVC** | Model-View-Controller software design pattern. |
| **ORM** | Object-Relational Mapping (Laravel Eloquent). |
| **PDPA** | Personal Data Protection Act 2010 (Malaysia). |

## 1.4 Document Conventions {#14-document-conventions}

This document follows IEEE 830-1998 standards and UiTM Faculty of Computer and Mathematical Sciences formatting requirements:
* Font: Arial, 11 pt, single line spacing, with 1-inch margins on all sides.
* Requirements Identifiers:
  * **FR-xxx**: Functional Requirements
  * **NFR-xxx**: Non-Functional Requirements
  * **UCxxx**: Use Case identifiers
  * **UCDxxx**: Use Case Activity Diagrams
  * **SSDxxx**: System Sequence Diagrams
* Database tables, column names, and code identifiers are written in fixed-width font (e.g., `lifestyle_profiles`, `monthly_rent`).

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
* **Web Framework:** Laravel 11.x (Model-View-Controller architecture).
* **Database Management System:** MySQL 8.0+ or MariaDB 10.6+ supporting InnoDB engine, foreign keys, and JSON columns.
* **Client Interface:** Modern responsive web browsers (Google Chrome 110+, Mozilla Firefox 110+, Apple Safari 16+, Microsoft Edge 110+) across desktop, tablet, and mobile displays.
* **Storage Environment:** Local filesystem or cloud object storage (AWS S3-compatible) with public symlink routing for proof documents, property photos, and videos.

## 2.4 Design and Implementation Constraints {#24-design-and-implementation-constraints}

* **Architectural Pattern:** Strict adherence to MVC design pattern utilizing Laravel controllers, Eloquent models, Blade templating, and Tailwind CSS.
* **Institutional Domain Enforcement:** All student accounts must be validated against the domain suffix `@student.uitm.edu.my`.
* **Gender Separation Enforcement:** Gender boundaries are mandatory. Male and female students must never be cross-matched or assigned to overlapping non-resident residential units.
* **Document Audit Constraint:** A property listing cannot be published to the public directory without an uploaded ownership verification file (`pdf`, `jpg`, `jpeg`, `png` up to 5MB) vetted by URHP.
* **File Upload Limits:** Property images are capped at 10 files (5MB each); property walkthrough videos are capped at 25MB (`mp4`, `mov`, `webm`).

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
- **Minimal Relationships:** Only essential domain extensions (such as `UC008 Resubmit Rejected Listing` extending `UC006 Update Rental Listing`) are modeled.

### 3.1.1 PlantUML Specification (Draw.io Native)

To import into Draw.io: Select `Arrange` $\rightarrow$ `Insert` $\rightarrow$ `Advanced` $\rightarrow$ `PlantUML`, and paste the following snippet:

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
  usecase "UC001: User Account Registration" as UC001
  usecase "UC002: View Profile" as UC002
  usecase "UC003: Update Profile" as UC003
  usecase "UC004: Create Rental Listing" as UC004
  usecase "UC005: View Rental Listings" as UC005
  usecase "UC006: Update Rental Listing" as UC006
  usecase "UC007: Delete Rental Listing" as UC007
  usecase "UC008: Resubmit Rejected Listing" as UC008
  usecase "UC009: Add Room Details" as UC009
  usecase "UC010: Update Room Status" as UC010
  usecase "UC011: Verify Rental Listing" as UC011
  usecase "UC012: View Landlord Directory" as UC012
  usecase "UC013: Submit Room Tenancy Application" as UC013
  usecase "UC014: Review Tenancy Application" as UC014
  usecase "UC015: View Active Accommodation Details" as UC015
  usecase "UC016: Set Lifestyle Preferences" as UC016
  usecase "UC017: Update Lifestyle Priorities" as UC017
  usecase "UC018: View Compatible Housemates" as UC018
  usecase "UC019: Send In-App Message" as UC019
}

' Left Primary Actors
Landlord --> UC001
Landlord --> UC002
Landlord --> UC003
Landlord --> UC004
Landlord --> UC005
Landlord --> UC006
Landlord --> UC007
Landlord --> UC009
Landlord --> UC010
Landlord --> UC014
Landlord --> UC019

Admin --> UC002
Admin --> UC003
Admin --> UC005
Admin --> UC007
Admin --> UC011
Admin --> UC012
Admin --> UC019

' Right Primary Actor
UC001 <-- Student
UC002 <-- Student
UC003 <-- Student
UC005 <-- Student
UC013 <-- Student
UC015 <-- Student
UC016 <-- Student
UC017 <-- Student
UC018 <-- Student
UC019 <-- Student

' Domain Extension
UC008 .> UC006 : <<extend>>
@enduml
```

### 3.1.2 Mermaid.js Specification (Draw.io Native)

To import into Draw.io: Select `Arrange` $\rightarrow$ `Insert` $\rightarrow$ `Advanced` $\rightarrow$ `Mermaid`, and paste the following snippet:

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
        UC001(["UC001: User Account Registration"])
        UC002(["UC002: View Profile"])
        UC003(["UC003: Update Profile"])
        UC004(["UC004: Create Rental Listing"])
        UC005(["UC005: View Rental Listings"])
        UC006(["UC006: Update Rental Listing"])
        UC007(["UC007: Delete Rental Listing"])
        UC008(["UC008: Resubmit Rejected Listing"])
        UC009(["UC009: Add Room Details"])
        UC010(["UC010: Update Room Status"])
        UC011(["UC011: Verify Rental Listing"])
        UC012(["UC012: View Landlord Directory"])
        UC013(["UC013: Submit Room Tenancy Application"])
        UC014(["UC014: Review Tenancy Application"])
        UC015(["UC015: View Active Accommodation Details"])
        UC016(["UC016: Set Lifestyle Preferences"])
        UC017(["UC017: Update Lifestyle Priorities"])
        UC018(["UC018: View Compatible Housemates"])
        UC019(["UC019: Send In-App Message"])

        UC008 -.->|"<<extend>>"| UC006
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
    Landlord --- UC009
    Landlord --- UC010
    Landlord --- UC014
    Landlord --- UC019

    Admin --- UC002
    Admin --- UC003
    Admin --- UC005
    Admin --- UC007
    Admin --- UC011
    Admin --- UC012
    Admin --- UC019

    %% Right Actor Associations
    UC001 --- Student
    UC002 --- Student
    UC003 --- Student
    UC005 --- Student
    UC013 --- Student
    UC015 --- Student
    UC016 --- Student
    UC017 --- Student
    UC018 --- Student
    UC019 --- Student
```

---

### 3.1.3 Tabular Use Case Summary

| No. | Use Case ID | Use Case Name | Primary Actor(s) | Operational Description |
| :---: | :---: | :--- | :--- | :--- |
| **1** | **UC001** | User Account Registration | Student, Landlord | Creates user accounts enforcing institutional domain and 10-digit student ID. |
| **2** | **UC002** | View Profile | Student, Landlord, Admin | Retrieves personal profile attributes, roles, and institutional details. |
| **3** | **UC003** | Update Profile | Student, Landlord, Admin | Modifies user contact phone numbers, names, or passwords. |
| **4** | **UC004** | Create Rental Listing | Landlord | Submits property details, photos, video tour, and proof of ownership utility bill. |
| **5** | **UC005** | View Rental Listings | Student, Landlord, Admin | Browses rental directories with multi-attribute filtering and gender isolation. |
| **6** | **UC006** | Update Rental Listing | Landlord | Modifies rental fees, furnishing condition, or listing descriptions. |
| **7** | **UC007** | Delete Rental Listing | Landlord, Admin | Removes or archives property records from the directory. |
| **8** | **UC008** | Resubmit Rejected Listing | Landlord | Re-uploads revised utility bills following administrative rejection (`<<extend>>` UC006). |
| **9** | **UC009** | Add Room Details | Landlord | Auto-generates bedroom partitions or adds custom rooms with capacities. |
| **10** | **UC010** | Update Room Status | Landlord | Assigns registered students, sets private exclusivity, or evicts occupants. |
| **11** | **UC011** | Verify Rental Listing | URHP Admin | Audits utility bills; approves listings to go live or rejects with feedback. |
| **12** | **UC012** | View Landlord Directory | URHP Admin | Inspects registered landlords, contact details, and listing counts. |
| **13** | **UC013** | Submit Room Tenancy Application | Student | Lodges tenancy booking for a specific room with check-in/out dates. |
| **14** | **UC014** | Review Tenancy Application | Landlord | Evaluates pending applications; approval auto-assigns student to room. |
| **15** | **UC015** | View Active Accommodation Details | Student | Displays assigned room, landlord info, co-tenants, and dynamic rent shares. |
| **16** | **UC016** | Set Lifestyle Preferences | Student | Records baseline living habits across 8 behavioral dimensions. |
| **17** | **UC017** | Update Lifestyle Priorities | Student | Configures priority weights (1–3) across the 8 dimensions. |
| **18** | **UC018** | View Compatible Housemates | Student | Ranks same-gender roommates using the normalized Weighted Scoring Model. |
| **19** | **UC019** | Send In-App Message | Student, Landlord, Admin | Dispatches real-time messages with floating contextual inquiry cards. |

---

## 3.2 USE CASE DESCRIPTION {#32-use-case-description}

### 3.2.1 UC001 User Account Registration {#321-uc001-user-account-registration}

| Use Case ID: | UC001 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | User Account Registration | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 July 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student, Landlord | |
| :--- | :--- | :--- |
| **Description:** | Registers a new user account with role selection, phone number, and institutional validation rules. For students, enforces `@student.uitm.edu.my` domain, 10-digit student ID, and automatic gender detection. | |
| **Preconditions:** | The actor is an unauthenticated guest user on the registration page. | |
| **Postconditions:** | A new record is created in `users` table; account is prepared for authentication. | |
| **Priority:** | High | |
| **Frequency of Use:** | Occasional; upon initial user onboarding. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/register`.<br>2. Selects intended role (Student or Landlord).<br>3. Enters Full Name, Email, Phone Number, Password, and Confirmation.<br>4. If Student role, enters 10-digit UiTM Student ID.<br>5. Submits registration form. | 1.1 Displays registration form.<br>2.1 Toggles Student ID field visibility based on role selection.<br>3.1 Validates inputs against database uniqueness and syntax rules.<br>3.2 Parses full name for patronymic indicators (`BIN`, `BINTI`, etc.) to set gender.<br>4.1 Persists user record into `users` table.<br>5.1 Dispatches `Registered` event and redirects to login with success flash alert. |
| **Alternative Courses:** | **A1: Google SSO Registration:** Actor clicks "Sign in with Google"; system resolves role via email domain and creates account automatically. | |
| **Exceptions:** | **E1: Non-UiTM Email for Student:** System rejects with message: "Student registration requires an official UiTM student email ending with @student.uitm.edu.my".<br>**E2: Invalid Student ID:** System rejects if not exactly 10 digits.<br>**E3: Duplicate Email:** System alerts that email is already registered. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Automatic gender classification ensures students cannot bypass institutional gender restriction rules. | |

---

### 3.2.2 UC002 View Profile {#322-uc002-view-profile}

| Use Case ID: | UC002 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Retrieves and displays personal account attributes, contact details, role type, and student academic identifier. | |
| **Preconditions:** | Actor is authenticated and possesses an active web session. | |
| **Postconditions:** | Personal profile details are rendered on screen. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Frequent; whenever user accesses account settings. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Clicks Profile icon in top navigation.<br>2. Reviews personal details, email, contact phone, and assigned role. | 1.1 Queries `users` table for authenticated user record.<br>1.2 Renders Profile view with user attributes. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Unauthenticated Session:** System redirects actor to login screen. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Role and Student ID fields are displayed in read-only format to prevent tampering. | |

---

### 3.2.3 UC003 Update Profile {#323-uc003-update-profile}

| Use Case ID: | UC003 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Profile | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 July 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Modifies editable user contact details, telephone numbers, and password credentials. | |
| **Preconditions:** | Actor is authenticated. | |
| **Postconditions:** | Updated user attributes are persisted in `users` table. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Periodic; upon phone number or password changes. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/profile`.<br>2. Edits full name or phone number.<br>3. Clicks "Save Changes". | 1.1 Validates format and uniqueness.<br>2.1 Updates record in `users` table.<br>2.2 Displays success notification banner. |
| **Alternative Courses:** | **A1: Password Update:** Actor enters current password and new confirmed password; system re-hashes and updates password. | |
| **Exceptions:** | **E1: Current Password Mismatch:** System rejects password update with validation alert. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Modifying email requires re-verification if email verification is enabled. | |

---

### 3.2.4 UC004 Create Rental Listing {#324-uc004-create-rental-listing}

| Use Case ID: | UC004 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Create Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 July 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Submits a new rental property listing with specifications, monthly rent, campus distance, coordinates, furnishing condition, photos, video walkthrough, and proof of ownership utility bill. | |
| **Preconditions:** | Landlord is authenticated with an authorized Landlord role account. | |
| **Postconditions:** | A new property record is stored with status `pending`, awaiting URHP verification. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent during pre-semester listing campaigns. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to Landlord Dashboard (`/landlord/properties`).<br>2. Fills in Property Title, Full Address, Monthly Rent, Distance to Campus (km), Coordinates, and Room Count.<br>3. Selects Gender Preference (`Any / Mixed`, `Male Only`, `Female Only`) and Furnishing Type.<br>4. Uploads proof of ownership document (Utility Bill PDF/image up to 5MB).<br>5. Uploads between 1 and 10 property photos and optional video walkthrough.<br>6. Submits listing form. | 1.1 Renders property registration form.<br>2.1 Validates all required fields, numeric boundaries, and file MIME types.<br>3.1 Stores ownership document in secure storage path `verification_documents/`.<br>3.2 Stores gallery photos in `properties/images/` and video in `properties/videos/`.<br>4.1 Creates record in `properties` table with `status = 'pending'`.<br>5.1 Redirects back with success notice: "Rental house submitted successfully for UPNR verification." |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Missing Verification File:** Form submission blocked; error: "Please upload proof of ownership / utility bill."<br>**E2: Missing Property Photos:** Form blocked; error: "Please upload at least one property photo."<br>**E3: File Over Limit:** System rejects files exceeding 5MB (documents/images) or 25MB (video). | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Pending listings are strictly hidden from student search queries until verified by URHP Admin. | |

---

### 3.2.5 UC005 View Rental Listings {#325-uc005-view-rental-listings}

| Use Case ID: | UC005 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Rental Listings | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 July 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Renders property listings catalog tailored to each actor: Student sees verified accommodations with gender and budget filtering; Landlord sees personal portfolio; Admin sees master directory. | |
| **Preconditions:** | None for public view; authenticated session required for landlord/admin catalogs. | |
| **Postconditions:** | Filtered, paginated listing cards or tables are displayed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Constant; core discovery tool. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to directory or property management screen.<br>2. Enters search keyword, maximum budget per pax, campus distance, or status filter.<br>3. Submits query. | 1.1 Applies role-based query scopes:<br>   - Student: `where('status', 'verified')` + `forStudentGender(gender)`.<br>   - Landlord: `where('user_id', Auth::id)`.<br>   - Admin: master catalog with status filters.<br>2.1 Computes dynamic budget: `(monthly_rent / capacity) <= budget`.<br>3.1 Renders paginated listings. |
| **Alternative Courses:** | **A1: Open Listing Modal:** Student clicks listing card; system serves Alpine modal with photos, video walkthrough, GPS map, and room vacancies. | |
| **Exceptions:** | **E1: No Matches Found:** Displays notice: "No properties found matching your filter criteria." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Dynamic tenant locking ensures mixed-gender listings lock to the gender of the first active tenant. | |

---

### 3.2.6 UC006 Update Rental Listing {#326-uc006-update-rental-listing}

| Use Case ID: | UC006 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 01 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Modifies rental fees, furnishing conditions, title, or property details for an existing property. | |
| **Preconditions:** | Landlord owns the property record. | |
| **Postconditions:** | Updated attributes are persisted in `properties` table. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional; upon rate adjustments or renovation. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Selects "Edit Listing" on Landlord Dashboard.<br>2. Updates rental price, furnishing status, or description.<br>3. Submits update form. | 1.1 Verifies ownership (`user_id == Auth::id`).<br>2.1 Validates modified fields.<br>3.1 Updates record in `properties` table.<br>4.1 Displays success alert. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Unauthorized Access:** Returns HTTP 403 if property belongs to another landlord. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Resubmitting rejected documents extends this use case via UC008. | |

---

### 3.2.7 UC007 Delete Rental Listing {#327-uc007-delete-rental-listing}

| Use Case ID: | UC007 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Delete Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Deletes or archives a property listing and its associated rooms when no longer available for student rent. | |
| **Preconditions:** | Landlord owns the property, or user is URHP Admin. Property must not have active student tenancies. | |
| **Postconditions:** | Property record and associated media files are removed. | |
| **Priority:** | Low | |
| **Frequency of Use:** | Infrequent. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Clicks "Delete Listing" on property item.<br>2. Confirms deletion dialog. | 1.1 Verifies authorization.<br>2.1 Checks for active tenants in `room_tenants`.<br>3.1 Deletes related room records and media files.<br>4.1 Deletes `properties` record.<br>5.1 Displays confirmation notice. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Active Tenancy Present:** System blocks deletion: "Cannot delete property with active student tenants." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Prevents orphaned tenant allocations. | |

---

### 3.2.8 UC008 Resubmit Rejected Listing {#328-uc008-resubmit-rejected-listing}

| Use Case ID: | UC008 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Resubmit Rejected Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Re-uploads an authenticated utility bill or ownership document for a rejected listing, returning it to the URHP verification queue. | |
| **Preconditions:** | Property status is `rejected` and owned by authenticated landlord. | |
| **Postconditions:** | Old document deleted; new document saved; status reset from `rejected` to `pending`. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Occasional; following URHP administrative feedback. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Reads rejection justification received in chat or dashboard.<br>2. Clicks "Resubmit Document" on rejected property card.<br>3. Attaches valid utility bill (PDF/JPG/PNG max 5MB).<br>4. Submits resubmission form. | 1.1 Displays rejection reason and document re-upload form.<br>2.1 Validates file format and size.<br>3.1 Deletes outdated file from disk storage.<br>3.2 Saves new document and updates `verification_document` path.<br>4.1 Updates `status = 'pending'` in `properties` table.<br>5.1 Notifies landlord that listing is back in verification queue. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Invalid File Format:** System rejects non-document files.<br>**E2: File Exceeds 5MB:** System rejects file. | |
| **Includes:** | Not Applicable (`<<extend>>` UC006 Update Rental Listing) | |
| **Notes and Issues:** | Extends UC006 by replacing defective ownership documentation without re-entering property metadata. | |

---

### 3.2.9 UC009 Add Room Details {#329-uc009-add-room-details}

| Use Case ID: | UC009 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Add Room Details | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 12 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Partitions a rental property into discrete bedroom records, either by auto-generating rooms based on `room_count` or creating custom rooms with designated capacities (1 to 6 pax). | |
| **Preconditions:** | Landlord owns the property and is authenticated. | |
| **Postconditions:** | New records are stored in `property_rooms` table. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent upon initial listing setup. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to Room Management section on property card.<br>2. Clicks "Auto-Generate Rooms" button.<br>3. System creates bedrooms ("Master Bedroom", "Bedroom 2", etc.) with 2-person capacity. | 1.1 Verifies existing room count is 0.<br>2.1 Creates `PropertyRoom` records matching `room_count`.<br>3.1 Renders generated room list. |
| **Alternative Courses:** | **A1: Add Custom Room:** Landlord enters custom room name (e.g., "Single Annex") and capacity (1–6); system inserts custom `PropertyRoom`. | |
| **Exceptions:** | **E1: Auto-Generate on Existing Rooms:** System prevents duplicate generation if rooms already exist.<br>**E2: Capacity Out of Range:** System rejects capacities < 1 or > 6. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Establishes the room inventory required for student applications and tenant locking. | |

---

### 3.2.10 UC010 Update Room Status {#3210-uc010-update-room-status}

| Use Case ID: | UC010 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Room Status | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 15 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Manages room occupancy by assigning registered student tenants, setting private room exclusivity, or removing/checking out departing occupants. | |
| **Preconditions:** | Property room exists and is owned by authenticated landlord. | |
| **Postconditions:** | `room_tenants` records and room private flags are updated. | |
| **Priority:** | High | |
| **Frequency of Use:** | Regular; during tenant intake or checkout. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Selects room on Landlord Dashboard.<br>2. Chooses registered student from dropdown.<br>3. Checks private room checkbox if single-occupancy.<br>4. Clicks "Assign Student". | 1.1 Verifies capacity availability.<br>2.1 Checks student does not already hold tenancy.<br>3.1 Creates `RoomTenant` record with designated share count.<br>4.1 If private, sets `is_private = true` on `PropertyRoom`.<br>5.1 Displays success alert. |
| **Alternative Courses:** | **A1: Remove / Checkout Tenant:** Landlord clicks "Remove Tenant"; system deletes `RoomTenant` record and resets private status if room is empty. | |
| **Exceptions:** | **E1: Room at Full Capacity:** System rejects assignment: "Room has reached maximum capacity."<br>**E2: Student Already Assigned:** System blocks assignment: "Student is already assigned to a room." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Dynamically triggers tenant locking for mixed-gender properties. | |

---

### 3.2.11 UC011 Verify Rental Listing {#3211-uc011-verify-rental-listing}

| Use Case ID: | UC011 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Verify Rental Listing | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 18 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Audits landlord ownership documentation (utility bills) and either approves listing (making it live) or rejects it with mandatory written feedback dispatched via chat. | |
| **Preconditions:** | User is authenticated with verified `admin` role. | |
| **Postconditions:** | Listing status transitions to `verified` or `rejected`; landlord receives chat notification. | |
| **Priority:** | High | |
| **Frequency of Use:** | Daily during academic intake periods. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/upnr/verification`.<br>2. Inspects pending listings table.<br>3. Clicks utility bill link to verify owner name and address.<br>4. Clicks "Approve" button. | 1.1 Renders pending queue.<br>2.1 Serves document stream from secure storage.<br>3.1 Updates `status = 'verified'` in `properties` table.<br>4.1 Listing immediately goes live in Student Directory.<br>5.1 Displays confirmation notice. |
| **Alternative Courses:** | **A1: Reject Listing:** Admin clicks "Reject", enters justification (e.g. "Utility bill address mismatch"), and confirms; system sets `status = 'rejected'` and sends rejection notice to landlord's chat. | |
| **Exceptions:** | **E1: Non-Admin Access:** Returns HTTP 403 Forbidden.<br>**E2: Empty Rejection Reason:** System blocks rejection without justification. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Eliminates bogus listings and enforces institutional accountability. | |

---

### 3.2.12 UC012 View Landlord Directory {#3212-uc012-view-landlord-directory}

| Use Case ID: | UC012 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Landlord Directory | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 20 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Displays a centralized registry of all registered landlords, their contact information, and their associated property portfolios. | |
| **Preconditions:** | User is authenticated with `admin` role. | |
| **Postconditions:** | Paginated landlord portfolio directory is displayed. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Weekly for operational oversight and compliance auditing. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/upnr/landlords`.<br>2. Applies keyword search (name, email, phone).<br>3. Inspects landlord contact details and listed properties count. | 1.1 Queries `users` where `role = 'landlord'` with eager-loaded `properties`.<br>2.1 Renders paginated registry table. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Non-Admin Access:** Returns HTTP 403 Forbidden. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Equips URHP with contact points for non-resident community liaison. | |

---

### 3.2.13 UC013 Submit Room Tenancy Application {#3213-uc013-submit-room-tenancy-application}

| Use Case ID: | UC013 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Submit Room Tenancy Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 22 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Submits a tenancy application for a specific room within a verified property, specifying check-in/out dates, occupancy type, and an optional message. | |
| **Preconditions:** | Student is authenticated and does not already hold an active or pending application for the room. | |
| **Postconditions:** | A `rental_applications` record is created with status `pending`; an inquiry card is sent to landlord chat. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent during peak booking periods. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Opens property details modal from directory.<br>2. Selects an available room from room list.<br>3. Clicks "Apply for Room".<br>4. Selects Check-In and Check-Out dates.<br>5. Selects Private Room checkbox (optional).<br>6. Submits application. | 1.1 Validates dates (`check_in >= today`, `check_out > check_in`).<br>2.1 Verifies student gender matches property effective gender policy.<br>3.1 Checks student does not have existing pending request for that room.<br>4.1 Creates `RentalApplication` record (status = `pending`).<br>5.1 Creates contextual application card in landlord's chat inbox.<br>6.1 Displays success alert. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Gender Restriction Violation:** Blocks submission: "Accommodation restricted by gender policy."<br>**E2: Duplicate Application:** Blocks submission: "You already have a pending application for this room." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Eliminates unmanaged double-booking by routing applications directly to landlord. | |

---

### 3.2.14 UC014 Review Tenancy Application {#3214-uc014-review-tenancy-application}

| Use Case ID: | UC014 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Review Tenancy Application | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 25 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Landlord | |
| :--- | :--- | :--- |
| **Description:** | Evaluates incoming student tenancy applications; approving automatically assigns the student into the room tenancy ledger, while rejecting updates status with notes. | |
| **Preconditions:** | Landlord owns the property and is authenticated. | |
| **Postconditions:** | Application status becomes `approved` or `rejected`; room tenant allocation is created upon approval. | |
| **Priority:** | High | |
| **Frequency of Use:** | Regular during intake campaigns. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Inspects "Pending Applications" queue on Landlord Dashboard.<br>2. Reviews student name, requested room, dates, and occupancy type.<br>3. Clicks "Approve Application". | 1.1 Verifies landlord ownership.<br>2.1 Checks student is not actively assigned to another accommodation.<br>3.1 Inserts record into `room_tenants` with assigned room and share count.<br>4.1 If private room, sets `is_private = true` on `PropertyRoom`.<br>5.1 Updates `RentalApplication` status to `approved`.<br>6.1 Dispatches congratulations message to student chat.<br>7.1 Displays success flash message. |
| **Alternative Courses:** | **A1: Reject Application:** Landlord clicks "Reject", enters optional note; system updates status to `rejected` and notifies student via chat. | |
| **Exceptions:** | **E1: Student Already Assigned:** Rejects approval: "Student is already actively assigned elsewhere." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Automates the transition from application to active tenancy ledger. | |

---

### 3.2.15 UC015 View Active Accommodation Details {#3215-uc015-view-active-accommodation-details}

| Use Case ID: | UC015 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Active Accommodation Details | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 28 August 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Displays an active student tenant's current room allocation, house address, landlord contact details, co-tenants list, and dynamic rent-per-share calculations. | |
| **Preconditions:** | Student is authenticated and actively assigned in `room_tenants`. | |
| **Postconditions:** | Active tenancy breakdown and financial shares are rendered. | |
| **Priority:** | Medium | |
| **Frequency of Use:** | Monthly for rent verification or housemate contact. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/my-accommodation`.<br>2. Reviews assigned property details, room title, and landlord contact.<br>3. Reviews list of fellow roommates and housemates.<br>4. Inspects financial calculation breakdown. | 1.1 Queries `room_tenants` for authenticated student ID.<br>2.1 Eager-loads room, property, landlord, and co-tenants.<br>3.1 Calculates total shares and individual monthly rent share.<br>4.1 Renders comprehensive tenancy summary view. |
| **Alternative Courses:** | **A1: Unassigned Student:** If student has no active tenancy, system displays prompt to browse directory. | |
| **Exceptions:** | Not Applicable | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Promotes financial transparency by calculating exact rent shares dynamically. | |

---

### 3.2.16 UC016 Set Lifestyle Preferences {#3216-uc016-set-lifestyle-preferences}

| Use Case ID: | UC016 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Set Lifestyle Preferences | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 01 September 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Records baseline student living habits across eight dimensions: sleep routine, cleanliness, smoking, study environment, air-cond usage, guest policy, cooking habits, and campus commute. | |
| **Preconditions:** | Student is authenticated with verified `student` role. | |
| **Postconditions:** | Baseline lifestyle preferences stored in `lifestyle_profiles` table. | |
| **Priority:** | High | |
| **Frequency of Use:** | Semi-annual; upon semester intake. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to Housemate Matching Board (`/housemates`).<br>2. Clicks "Edit Matching Profile".<br>3. Selects habits for 8 dimensions:<br>   - Sleep: Early Bird vs. Night Owl<br>   - Cleanliness: Strict vs. Moderate<br>   - Smoking: Strictly No vs. Smoker/Vaper<br>   - Study: Silent vs. Ambient Music<br>   - AC: Air-Cond Shared vs. Fan Only<br>   - Guests: Same-Gender vs. No Guests<br>   - Cooking: Frequent vs. Light/Dines Out<br>   - Commute: Own Transport vs. Carpool<br>4. Submits form. | 1.1 Validates enumeration inputs.<br>2.1 Executes `updateOrCreate` on `lifestyle_profiles`.<br>3.1 Displays confirmation notice. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Incomplete Form:** System highlights unselected dimensions. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Baseline preferences establish the comparison vector for compatibility calculations. | |

---

### 3.2.17 UC017 Update Lifestyle Priorities {#3217-uc017-update-lifestyle-priorities}

| Use Case ID: | UC017 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Update Lifestyle Priorities | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 05 September 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Adjusts dynamic priority weights ($p_i \in \{1, 2, 3\}$, Low, Medium, High) for each of the eight lifestyle dimensions, tailoring compatibility rankings to personal preferences. | |
| **Preconditions:** | Student has created a lifestyle profile (UC016). | |
| **Postconditions:** | Updated weight columns (`weight_sleeping`, etc.) saved in `lifestyle_profiles`. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent when refining housemate search criteria. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Opens "Priority Weights" tab on profile modal.<br>2. Adjusts priority slider or radio button (1=Low, 2=Medium, 3=High) for each dimension.<br>3. Clicks "Update Priorities". | 1.1 Validates integer weight boundaries (1, 2, or 3).<br>2.1 Updates priority columns in `lifestyle_profiles`.<br>3.1 Re-calculates normalized candidate rankings.<br>4.1 Displays success notification. |
| **Alternative Courses:** | Not Applicable | |
| **Exceptions:** | **E1: Invalid Weight:** Rejects values outside {1, 2, 3}. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Weights are dynamically normalized at runtime: $w_i = \frac{p_i}{\sum p_k}$. | |

---

### 3.2.18 UC018 View Compatible Housemates Matching Board {#3218-uc018-view-compatible-housemates-matching-board}

| Use Case ID: | UC018 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | View Compatible Housemates Matching Board | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 08 September 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student | |
| :--- | :--- | :--- |
| **Description:** | Ranks potential housemate candidates of the same gender using the normalized Weighted Scoring Model. Displays match percentages, detailed match/conflict badges, target houses, and initiates inquiries. | |
| **Preconditions:** | Authenticated student has configured lifestyle preferences (UC016). | |
| **Postconditions:** | Compatibility scores and ranked housemate profiles are computed and displayed. | |
| **Priority:** | High | |
| **Frequency of Use:** | Frequent when searching for roommates. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Navigates to `/housemates`.<br>2. Reviews ranked candidate cards, sorted from highest to lowest compatibility percentage.<br>3. Inspects compatibility score (e.g. 88%) and match breakdown badges.<br>4. Clicks "View Target Unit" to inspect candidate's chosen accommodation.<br>5. Clicks "Chat with Candidate" to initiate an inquiry. | 1.1 Retrieves student's lifestyle profile and priority weights.<br>2.1 Enforces strict same-gender query constraint: `where('gender', $myProfile->gender)`.<br>3.1 Normalizes weights: $w_i = \frac{p_i}{\sum p_k}$.<br>3.2 Computes pairwise attribute similarity $\text{sim}_i \in \{0, 1\}$.<br>3.3 Calculates total score: $\text{Score} = \text{round}\left(\sum (w_i \cdot \text{sim}_i) \cdot 100\right)$.<br>4.1 Sorts candidate collection in descending order of compatibility score.<br>5.1 Prepares Alpine modal payload with property photos, room details, and vacancies.<br>6.1 Renders matching board view. |
| **Alternative Courses:** | **A1: Incomplete Profile:** System displays onboarding banner prompting student to complete UC016 first. | |
| **Exceptions:** | **E1: No Candidates Available:** Displays notice: "No housemate candidates currently available matching your criteria." | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Strict institutional gender isolation prevents male and female students from appearing on each other's matching boards. | |

---

### 3.2.19 UC019 Send In-App Message {#3219-uc019-send-in-app-message}

| Use Case ID: | UC019 | | |
| :--- | :--- | :--- | :--- |
| **Use Case Name:** | Send In-App Message | | |
| **Created By:** | Muhammad Ikmal Bin Russli | **Last Updated By:** | Muhammad Ikmal Bin Russli |
| **Date Created:** | 10 September 2026 | **Date Last Updated:** | 22 October 2026 |

| Actor: | Student, Landlord, URHP Admin | |
| :--- | :--- | :--- |
| **Description:** | Dispatches direct in-app messages between platform users, attaching floating contextual reference cards for rental listings, tenancy applications, or administrative verification notices. | |
| **Preconditions:** | User is authenticated. | |
| **Postconditions:** | Message record is saved in `messages` table and delivered to recipient's conversation thread. | |
| **Priority:** | High | |
| **Frequency of Use:** | Daily for tenant-landlord communication and roommate vetting. | |
| **Normal Course of Events:** | **Actor** | **System** |
| | 1. Clicks "Chat" on a property card, housemate card, or navigation bar.<br>2. System navigates to `/chat/start/{receiverId}` with context query parameters (`inquiry_type`, `ref_id`).<br>3. Prepares inquiry header with property or candidate details.<br>4. Actor enters message body and clicks "Send". | 1.1 Finds or creates `Conversation` record between the two participants.<br>2.1 Resolves inquiry metadata and renders floating context badge in chat header.<br>3.1 Upon submission, creates `Message` record with `conversation_id`, `user_id`, and `body`.<br>4.1 Updates conversation `updated_at` timestamp.<br>5.1 Appends message to thread and marks unread messages as read. |
| **Alternative Courses:** | **A1: Receive URHP Rejection Notice:** Landlord views official verification rejection message from Admin, detailing required documentation corrections. | |
| **Exceptions:** | **E1: Chat With Self:** System rejects attempt: "You cannot start a chat with yourself."<br>**E2: Empty Message:** System blocks submission of blank messages. | |
| **Includes:** | Not Applicable | |
| **Notes and Issues:** | Context badges prevent communication ambiguity by embedding listing or roommate context directly in the chat header. | |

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
* Access control is enforced via Laravel middleware (`auth`, `role:admin`, `role:landlord`, `role:student`).
* Passwords must be hashed using the **Bcrypt** cryptographic algorithm with a default work factor of 12.
* Google OAuth 2.0 Single Sign-On tokens are verified against Google's public key infrastructure.

### Data Protection
* File uploads (utility bills, lease documentation) are stored outside the public document root and served via controlled routes or secured symlinks.
* In accordance with Malaysia’s **Personal Data Protection Act (PDPA) 2010**, personal contact numbers, IC numbers, and student IDs are protected from unauthorized public scraping.

### Session Management
* Inactive web sessions terminate automatically after **120 minutes** of inactivity (configurable in `config/session.php`).
* Cross-Site Request Forgery (CSRF) tokens are validated on all state-altering POST, PUT, PATCH, and DELETE requests.

### Institutional Gender Scoping
* Database-level query scopes (`forStudentGender`) strictly isolate property visibility and housemate matching pools, preventing unauthorized cross-gender co-living arrangements.

## 4.2 Software Quality Attributes {#42-software-quality-attributes}

| Attribute | Specification |
| :--- | :--- |
| **Usability** | The user interface utilizes responsive Tailwind CSS components, clear contrast ratios, and intuitive layouts, allowing students to complete a room application in under 3 minutes. |
| **Flexibility** | The Weighted Scoring Model allows students to dynamically adjust priority weights (1-3) across eight dimensions, tailoring compatibility rankings to their individual priorities. |
| **Testability** | All business logic (gender restriction scopes, rent-share calculation, weighted compatibility scoring) is organized into testable service layers, controller methods, and Eloquent model accessors. |
| **Portability** | Built on standard PHP 8.2 and modern web standards (HTML5, ECMAScript 6, CSS3), ensuring full compatibility across Chrome, Firefox, Safari, Edge, Android, and iOS browsers without device-specific plugins. |
| **Availability** | The system targets **99.5% uptime** during active university semesters, hosted on cloud infrastructure with daily automated database backups. |

---

# 5 Other Requirements {#5-other-requirements}

## 5.1 Database Requirements {#51-database-requirements}

* The system utilizes a relational database management system (**MySQL 8.0+** or **MariaDB 10.6+**) with the InnoDB engine to support foreign key constraints and transactional integrity.
* Schemas are normalized to **Third Normal Form (3NF)** to eliminate data redundancy while supporting efficient join queries across properties, rooms, tenants, and applications.
* Spatial columns (`latitude`, `longitude`) are stored with decimal precision `(10, 7)` to accurately position properties on campus proximity maps.
* Multimedia paths are stored as structured string or JSON arrays pointing to disk storage locations.

## 5.2 Language and Regional Settings {#52-language-and-regional-settings}

* **System Language:** English (with localized Malay terms where appropriate, such as institutional naming: *Unit Residensi & Hospitaliti Pelajar* / URHP).
* **Currency Formatting:** Ringgit Malaysia (**RM**), displayed with two decimal places (e.g. `RM 450.00`) or rounded to the nearest integer for monthly rental summaries.
* **Date & Time Conventions:** Standard Malaysian conventions: `DD/MM/YYYY` (e.g., `22/10/2026`) and 12-hour/24-hour formats for messaging timestamps.
* **Geographic Reference:** Centered around UiTM Cawangan Melaka Kampus Jasin (Latitude: `2.2280° N`, Longitude: `102.4480° E`).

## 5.3 Performance Requirements {#53-performance-requirements}

* Query execution times for directory searches with full eager loading (`with(['landlord', 'rooms.tenants', 'allTenants.student'])`) shall remain below **250 milliseconds**.
* Database queries utilize composite indexing on frequently filtered columns (`status`, `gender_preference`, `monthly_rent`, `distance_km`, `user_id`).
* Pagination is enforced across all listing views (9 items per page for students, 10-12 per page for administration) to prevent unbounded memory consumption.

## 5.4 Safety and Compliance {#54-safety-and-compliance}

* **UiTM Non-Resident Housing Guidelines:** System business logic aligns with university regulations governing student off-campus conduct and welfare, specifically enforcing gender segregation in multi-tenant rental arrangements.
* **Malaysian Communications and Multimedia Act 1998:** Platform chat channels operate with logged sender IDs and message timestamps, ensuring user accountability and discouraging offensive or fraudulent communications.

---

# Appendix A – REQUIREMENT MODELS {#appendix-a--requirement-models}

Formal requirement models supporting the nineteen decomposed CRUD use cases are documented in the companion specification:  
👉 **[`docs/diagrams_mermaid.md`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams_mermaid.md)**

Appendix A includes:
1. **Master Use Case Diagram (PlantUML & Mermaid.js):** Landlord and URHP Admin on the left, Student on the right, and centered vertical boundary.
2. **Business Activity Diagrams (Swimlane Format: Actor vs System):** Complete visual workflows for all nineteen Use Cases (UC001 through UC019).
3. **Class Diagram (Domain Model & Controller Entities):** Complete class specifications depicting attributes, methods, data types, and multiplicities across all models and controllers.
4. **System Sequence Diagrams (SSD):** Detailed sequence diagrams for all nineteen Use Cases featuring Actor, `:System` lifelines, exact method signatures, return types, and `alt`/`opt` decision fragments.

---

# Appendix B – GROUP LOG {#appendix-b--group-log}

| Date | Phase / Milestone | Tasks Completed | Responsible Person(s) | Status |
| :---: | :--- | :--- | :--- | :---: |
| **15/03/2026** | Project Initiation | Project ideation, supervisor consultation, problem identification for UiTM Jasin NR students. | Muhammad Ikmal | Completed |
| **05/04/2026** | Requirement Gathering | Distributed empirical survey (33 NR respondents); interviewed JPNR / URHP representatives. | Muhammad Ikmal | Completed |
| **20/05/2026** | Architectural Design | Established IEEE SRS template; mapped database schemas, ERD, and core actors (Student, Landlord, URHP Admin). | Muhammad Ikmal | Completed |
| **15/07/2026** | SRS Specification v1.0 | Initial documentation of Functional & Non-Functional Requirements, Use Case descriptions, and mockups. | Muhammad Ikmal | Completed |
| **15/08/2026** | Core Development | Implemented Laravel 11 authentication, Google OAuth SSO, and landlord property submission with utility bill upload. | Muhammad Ikmal | Completed |
| **15/09/2026** | Advanced Workflows | Implemented room management, auto-generation, tenancy application pipeline, and dynamic gender locking. | Muhammad Ikmal | Completed |
| **30/09/2026** | Recommendation Engine | Developed Weighted Scoring Model for Housemate Matching Board with 8 lifestyle criteria and custom priority weights. | Muhammad Ikmal | Completed |
| **15/10/2026** | Verification & Messaging | Integrated URHP admin audit pipeline, rejection reasoning, and real-time in-app contextual chat messaging. | Muhammad Ikmal | Completed |
| **22/10/2026** | CS266 Architectural Alignment | Removed Login use case; decomposed all generic "Manage" groupings into 19 explicit CRUD use cases; aligned layout with Landlord/Admin on left and Student on right. | Muhammad Ikmal | Completed |
