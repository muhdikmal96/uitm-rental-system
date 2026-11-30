# Software Design Document (SDD)

## Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin (`uitm-rental-system`)

**Course:** CSP650 - Final Year Project  
**Programme:** CS266 - Bachelor of Information Systems (Hons.) Information Systems Engineering  
**Faculty:** College of Computing, Informatics and Mathematics, Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin  
**Academic Session:** Semester March 2026 - August 2026 / October 2026 - February 2027  

**Prepared For:**  
Project Supervisor & Academic Reviewers  

**Prepared By:**  
Muhammad Ikmal Bin Russli (Student ID: 2025121149)  
Class: M3CS2666B  

**Document Version:** 2.0  
**Date:** 23 November 2026  

---

# Table of Contents
1. [1. Introduction](#1-introduction)
   - [1.1 Purpose](#11-purpose)
   - [1.2 Scope](#12-scope)
   - [1.3 References](#13-references)
   - [1.4 Document Structure](#14-document-structure)
   - [1.5 Definitions, Acronyms and Abbreviations](#15-definitions-acronyms-and-abbreviations)
   - [1.6 System Overview](#16-system-overview)
2. [2. System Architecture](#2-system-architecture)
   - [2.1 Architectural Description](#21-architectural-description)
   - [2.2 Design Rationale](#22-design-rationale)
   - [2.3 Domain Class Diagram](#23-domain-class-diagram)
   - [2.4 Design Class Diagram](#24-design-class-diagram)
   - [2.5 Database Description & Normalization Proof](#25-database-description--normalization-proof)
   - [2.6 Data Dictionary](#26-data-dictionary)
3. [3. Package Diagram](#3-package-diagram)
   - [3.1 Package Diagram](#31-package-diagram)
   - [4.1.1 Package Functions](#411-package-functions)
   - [4.1.2 Package Content](#412-package-content)
4. [4. Class Description](#4-class-description) *(Phase 3)*
5. [5. Human Interface Design (Screens)](#5-human-interface-design-screens) *(Phase 5)*
6. [6. Traceability Requirements Matrix](#6-traceability-requirements-matrix) *(Phase 5)*
7. [7. Appendices](#7-appendices) *(Phase 4)*

---

# 1. Introduction

## 1.1 Purpose
This Software Design Document (SDD) specifies the complete architectural, package, class, database, and behavioral design for the Rental Accommodation and Housemate Recommendation System for Non-Resident Students UiTM Jasin (`uitm-rental-system`). The primary objective of this document is to translate the functional and non-functional requirements established in the Software Requirements Specification (SRS) into formal, implementable software designs. It serves as the definitive technical reference for developers, system architects, and academic evaluators within the CS266 Final Year Project curriculum.

## 1.2 Scope
The `uitm-rental-system` is an integrated, full-stack web application designed to digitize off-campus rental housing operations for UiTM Melaka Kampus Jasin. The system encompasses:
- Institutional role-based authentication and student onboarding supporting official UiTM email validation and Google OAuth 2.0 Single Sign-On (SSO).
- Automated landlord identity verification utilizing biometric facial recognition and identity document cross-verification (e-KYC).
- Property and room inventory management featuring room configuration, vacancy tracking, and dynamic gender segregation rules.
- Institutional verification workflow executed by the Unit Pengurusan Non-Resident (UPNR) administrative team to moderate listings and audit landlord credentials.
- Digital tenancy management pipeline supporting rental booking requests, landlord review, digital tenancy contract signing with legal audit trails, and security deposit verification.
- In-platform monthly rental payment ledger allowing resident students to submit monthly transfer slips and landlords to track and adjudicate payments.
- Housemate compatibility recommendation board executing a multi-criteria Weighted Scoring Model based on 8 normalized lifestyle parameters and user-customized priority weights.
- Contextual real-time in-app chat messaging between prospective tenants, landlords, and roommates, accompanied by database notifications.

## 1.3 References
- IEEE Std 1016-2009: *IEEE Standard for Information Technology - Systems Design - Software Design Descriptions*.
- Faculty of Computer and Mathematical Sciences (FSKM), UiTM Melaka Kampus Jasin: *CS266 Final Year Project Guidelines and Documentation Standards*.
- Pyxis Reference Specifications: *Software Design Document (SDD) for Employee Leave Management System*, Version 3.0, July 2026 (`docs/SDD (PYXIS).pdf`).
- Companion Document: *Software Requirements Specification (SRS) for UiTM Rental Accommodation and Housemate Recommendation System*, Version 4.0, November 2026 (`docs/SRS.md`).
- Laravel Framework Documentation (v12.x): *Architecture Concepts, MVC Routing, Eloquent ORM, and Blade Templating Engines*.
- PostgreSQL 16 Documentation: *Relational Database Management System Standards and Constraints*.

## 1.4 Document Structure
This SDD document is organized into seven major sections adhering strictly to the official faculty Pyxis reference standard:
- **Section 1: Introduction:** Outlines purpose, technical scope, curricular references, document structure, terminology, and high-level system overview.
- **Section 2: System Architecture:** Details the multilayer MVC architecture, technical design rationales, formal Domain Class Diagram, Design Class Diagram, database storage strategy, and complete 10-table Data Dictionary.
- **Section 3: Package Diagram:** Presents the three-tier package model (`SDD_PKG_100` View Layer, `SDD_PKG_200` Domain Layer, `SDD_PKG_300` Data Access Layer), enumerating package responsibilities and class inventories.
- **Section 4: Class Description:** Details class attributes, operations, parameter signatures, and structured `Start ... End` pseudocode logic for all system controllers and domain entities.
- **Section 5: Human Interface Design (Screens):** Documents UI structure, layout conventions, and wireframe inventory corresponding to Blade views.
- **Section 6: Traceability Requirements Matrix:** Correlates SRS use cases and functional requirements with SDD classes, database tables, and verification test cases.
- **Section 7: Appendices:** Provides detailed Use Case Class Diagrams and Multilayer Sequence Diagrams for all twenty-six decomposed use cases.

## 1.5 Definitions, Acronyms and Abbreviations
| Term / Acronym | Definition |
| :--- | :--- |
| **API** | Application Programming Interface |
| **Bcrypt** | One-way adaptive hashing algorithm utilized for securing user passwords |
| **Blade** | High-performance, template engine bundled with the Laravel framework |
| **CSRF** | Cross-Site Request Forgery security protection mechanism |
| **DA** | Data Access layer entity responsible for database communication |
| **e-KYC** | Electronic Know Your Customer; digital identity verification system |
| **Eloquent** | Object-Relational Mapping (ORM) framework built into Laravel |
| **JSON** | JavaScript Object Notation data exchange format |
| **MVC** | Model-View-Controller software architectural design pattern |
| **NR** | Non-Resident student of Universiti Teknologi MARA |
| **ORM** | Object-Relational Mapping |
| **SDD** | Software Design Document |
| **SRS** | Software Requirements Specification |
| **SSO** | Single Sign-On authentication mechanism (e.g. Google OAuth 2.0) |
| **UiTM** | Universiti Teknologi MARA |
| **UPNR** | Unit Pengurusan Non-Resident (Administrative division of UiTM) |
| **URHP** | UiTM Rental Accommodation and Housemate Recommendation Platform |

## 1.6 System Overview
The `uitm-rental-system` architecture operates on a robust three-tier Model-View-Controller (MVC) paradigm:
1. **Client / Presentation Layer:** Delivers modern, responsive Blade templates styled with TailwindCSS and enhanced with Alpine.js for client-side state manipulation.
2. **Application / Business Logic Layer:** Powered by Laravel 12 on PHP 8.2+, orchestrating routing, policy-based authorization, request validation, transaction controllers, and recommendation services.
3. **Data Persistence Layer:** Managed by PostgreSQL 16 via Eloquent ORM, enforcing strict foreign key constraints, unique indexing, and automated cascading deletes.

```mermaid
graph TD
    User([Actor: Student / Landlord / Admin]) -->|HTTPS Request| WebRouter[Laravel Web Router: routes/web.php]
    WebRouter -->|Dispatches| Controllers[Domain Controllers: SDD_PKG_200]
    Controllers -->|Renders Data| BladeViews[View Templates: SDD_PKG_100]
    BladeViews -->|HTML / CSS / JS| User
    Controllers -->|Invokes Logic| Services[Domain Services / Matching Engine: SDD_PKG_200]
    Controllers -->|CRUD Operations| EloquentModels[Domain Models: SDD_PKG_200]
    EloquentModels -->|SQL Queries| DataAccess[Data Access Layer: SDD_PKG_300]
    DataAccess -->|TCP/IP SQL| DB[(PostgreSQL 16 Database)]
```

---

# 2. System Architecture

## 2.1 Architectural Description
The system adopts an enterprise multi-tier Model-View-Controller (MVC) layered software architecture. The tiers are strictly decoupled:
- **Presentation / View Layer (`SDD_PKG_100`):** Responsible exclusively for user interaction, input capture, and UI representation. Built with Laravel Blade templates, Tailwind CSS utilities, and Alpine.js reactive components. It communicates with the Domain Layer via HTTP requests (GET, POST, PUT, DELETE) secured with CSRF verification tokens.
- **Domain / Business Logic Layer (`SDD_PKG_200`):** Encapsulates core application logic, request validation rules, controller actions, domain models, and algorithmic services. Controllers process incoming user requests, invoke business rules (e.g. gender locking enforcement, room capacity calculations, weighted compatibility scoring), and instruct domain models to update state.
- **Data Access Layer (`SDD_PKG_300`):** Implemented via Laravel's Eloquent ORM and Query Builder. It abstracts low-level SQL database communication, manages relational eager-loading (`with()`), coordinates atomic database transactions (`DB::transaction()`), and enforces entity lifecycle events.

## 2.2 Design Rationale
- **Laravel 12 Framework:** Chosen for its proven developer ergonomics, native security primitives (CSRF, SQL injection mitigation, Bcrypt hashing), dependency injection container, and expressive Eloquent ORM.
- **PostgreSQL 16:** Selected as the enterprise relational database engine due to its ACID compliance, support for JSONB indexing, robust foreign key constraint enforcement, and mathematical precision for geolocation distance calculations.
- **Server-Rendered Blade with Alpine.js:** Provides instant page loads, SEO optimization, and progressive enhancement without the heavy build overhead or client-side hydration complexity of full Single Page Applications (SPAs).
- **Strict Gender Scoping Engine:** Enforced at the architectural database query scope level (`Property::forStudentGender()`), ensuring male students cannot discover female-restricted accommodations and vice-versa, adhering to university housing mandates.
- **Biometric e-KYC Integration:** Designed into the landlord onboarding lifecycle to mitigate fraudulent rental advertisements, utilizing automated computer vision facial similarity matching.

## 2.3 Domain Class Diagram
The Domain Class Diagram depicts the core domain concepts, their conceptual business attributes, operations, and relationships within the `uitm-rental-system`. In accordance with UiTM Information Systems Engineering standards, this analysis model focuses on domain responsibilities, omitting physical relational foreign keys and framework persistence artifacts (such as Eloquent Query Builders):

👉 **Draw.io File:** [`docs/diagrams/domain_class_diagram.drawio`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams/domain_class_diagram.drawio)  
👉 **Rendered Graphic:** [`docs/diagrams/domain_class_diagram.png`](file:///c:/Users/User/Desktop/uitm-rental-system/docs/diagrams/domain_class_diagram.png)

```mermaid
classDiagram
    class User {
        +bigint id
        +string name
        +string email
        +timestamp email_verified_at
        +string role
        +string status
        +string student_id
        +string phone_number
        +string gender
        +string avatar
        +boolean is_identity_verified
        +timestamp identity_verified_at
        +decimal identity_score
        +string verification_status
        +text suspension_reason
        +timestamp suspended_at
        +isIdentityVerified() bool
        +isActive() bool
        +isSuspended() bool
        +wantsEmailFor(key: string) bool
    }

    class Property {
        +bigint id
        +string title
        +decimal monthly_rent
        +text address
        +int room_count
        +decimal distance_km
        +decimal latitude
        +decimal longitude
        +string furnishing
        +json amenities
        +string status
        +text rejection_reason
        +string gender_preference
        +decimal deposit_amount
        +string bank_name
        +string bank_account_number
        +string bank_account_holder
        +timestamp archived_at
        +text house_rules
        +isArchived() bool
        +isLockedByTenants() bool
        +archive() void
        +restore() void
    }

    class PropertyRoom {
        +bigint id
        +string room_name
        +int capacity
        +boolean is_private
        +getVacanciesCount() int
    }

    class RoomTenant {
        +bigint id
        +int share_count
        +string status
        +int term_months
        +date start_date
        +date end_date
        +timestamp concluded_at
        +timestamp joined_at
        +rentRecordForMonth(month: string) MonthlyRentRecord
    }

    class RentalApplication {
        +bigint id
        +int term_months
        +date check_in_date
        +date check_out_date
        +boolean is_private
        +text message
        +decimal deposit_amount
        +string deposit_status
        +string status
        +text landlord_notes
        +text contract_terms
        +text house_rules
        +timestamp student_agreed_at
        +isPending() bool
        +isAwaitingDeposit() bool
        +isApproved() bool
    }

    class MonthlyRentRecord {
        +bigint id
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
        +timestamp created_at
        +timestamp updated_at
    }

    class Message {
        +bigint id
        +text body
        +boolean is_read
        +timestamp created_at
    }

    class LandlordAuditLog {
        +bigint id
        +string action
        +text reason
        +string ip_address
        +timestamp created_at
    }

    class Notification {
        +uuid id
        +string type
        +text data
        +timestamp read_at
        +timestamp created_at
    }

    User "1" --> "0..*" Property : owns
    User "1" --> "0..1" LifestyleProfile : defines
    User "1" --> "0..*" RentalApplication : submits as student
    User "1" --> "0..*" RoomTenant : occupies as student
    User "1" --> "0..*" Conversation : initiates
    User "1" --> "0..*" Conversation : receives
    User "1" --> "0..*" Message : authors
    User "1" --> "0..*" Notification : receives
    User "1" --> "0..*" LandlordAuditLog : audited / governed
    Property "1" *-- "1..*" PropertyRoom : contains
    PropertyRoom "1" --> "0..*" RoomTenant : houses
    PropertyRoom "1" --> "0..*" RentalApplication : targets
    PropertyRoom "0..1" <-- "0..*" LifestyleProfile : assigned to
    RoomTenant "1" --> "1..*" MonthlyRentRecord : billed by
    Conversation "1" *-- "0..*" Message : contains
```

> Note: `Room` (`app/Models/Room.php`) is an alias subclass of `PropertyRoom` mapped to the same `property_rooms` table and is not a separate domain entity. In accordance with 3NF normalization, `LifestyleProfile` targets a property strictly through `PropertyRoom` (`property_room_id`), eliminating transitive property dependency redundancy.

## 2.4 Design Class Diagram
The Design Class Diagram illustrates the architectural relationship between View templates, Domain Controllers, Domain Models, and Data Access components:

```mermaid
classDiagram
    class PropertyDirectoryView {
        <<view>>
        +resources_views_student_directory_blade_php
        +renderCatalog()
        +displayFilterBar()
        +showPropertyDetailsModal()
    }

    class PropertyController {
        <<controller>>
        +directory(Request request) View
        +index() View
        +create() View
        +store(Request request) RedirectResponse
        +edit(int id) View
        +update(Request request, int id) RedirectResponse
        +destroy(int id) RedirectResponse
        +adminIndex() View
        +approve(int id) RedirectResponse
        +reject(Request request, int id) RedirectResponse
    }

    class Property {
        <<model>>
        +scopeForStudentGender(query, gender)
        +rooms() HasMany
        +landlord() BelongsTo
    }

    class PropertyDA {
        <<data access>>
        +findWithRelations(int id) Property
        +saveProperty(Property property) bool
        +fetchVerifiedCatalog(Criteria criteria) Collection
    }

    PropertyDirectoryView --> PropertyController : HTTP GET /directory
    PropertyController --> Property : invokes business scopes
    Property --> PropertyDA : delegates query execution
```

## 2.5 Database Description & Normalization Proof
The `uitm-rental-system` data persistence layer utilizes the PostgreSQL 16 Object-Relational Database Management System (RDBMS). In accordance with UiTM CS266 Information Systems Engineering core curriculum requirements, the relational schema is formally derived from Unnormalized Form (0NF) through Third Normal Form (3NF):

### 2.5.1 Relational Normalization Derivation (0NF to 3NF)

1. **Unnormalized Form (0NF / UNF):**
   The initial domain captures raw accommodation listings, room allocations, student tenancy contracts, payment receipts, and lifestyle matching vectors. In 0NF, records contain multi-valued repeating groups (e.g., a landlord record storing nested lists of properties, rooms within properties, active student tenants, and monthly payment slips within a single composite document).

2. **First Normal Form (1NF):**
   Repeating groups are eliminated by decomposing entities into distinct tabular relations with atomic (indivisible) column values and unique primary keys (`id`):
   - `users(id, name, email, role, student_id, phone_number, gender, ...)`
   - `properties(id, user_id, title, monthly_rent, address, room_count, ...)`
   - `property_rooms(id, property_id, room_name, capacity, is_private, ...)`
   - `room_tenants(id, property_room_id, user_id, share_count, term_months, start_date, end_date, ...)`
   - `rental_applications(id, room_id, student_id, term_months, check_in_date, check_out_date, ...)`
   - `monthly_rent_records(id, room_tenant_id, billing_month, amount, status, ...)`
   - `lifestyle_profiles(id, user_id, property_room_id, gender, course_code, ...)`
   - `conversations(id, sender_id, receiver_id, ...)`
   - `messages(id, conversation_id, user_id, body, ...)`
   - `landlord_audit_logs(id, admin_id, landlord_id, action, reason, ip_address, ...)`

3. **Second Normal Form (2NF):**
   The schema satisfies 1NF and eliminates all partial functional dependencies. In relations with composite unique candidates (such as `room_tenants` on `(property_room_id, user_id)` and `monthly_rent_records` on `(room_tenant_id, billing_month)`), every non-prime attribute is fully functionally dependent on the entire candidate key rather than any proper subset. For instance, in `monthly_rent_records`, attributes `amount`, `status`, `receipt_slip`, and `verified_at` depend strictly on the combination of the specific lease (`room_tenant_id`) and the specific billing cycle (`billing_month`).

4. **Third Normal Form (3NF) & Derived Attribute Classification:**
   The schema satisfies 2NF and eliminates all transitive functional dependencies across independent domain entities (i.e., for every non-trivial functional dependency $X \rightarrow Y$, either $X$ is a superkey, or $Y$ is a prime attribute). All transitive foreign key columns have been rigorously eliminated across the domain:
   - **`room_tenants.property_id` Removed:** Because `property_room_id \rightarrow property_rooms.property_id`. Property association is navigated canonically via `hasOneThrough(Property::class, PropertyRoom::class)`.
   - **`monthly_rent_records.property_id` and `user_id` Removed:** Because both are functionally determined by `room_tenant_id` (`room_tenant_id \rightarrow room_tenants.property_room_id \rightarrow property_rooms.property_id` and `room_tenant_id \rightarrow room_tenants.user_id`). Associations are accessed via `$record->roomTenant->room->property` and `hasOneThrough(User::class, RoomTenant::class)`.
   - **`rental_applications.landlord_id` and `property_id` Removed:** The application's location and ownership dependencies are strictly transitive: `application.room_id \rightarrow property_rooms.property_id \rightarrow properties.user_id`. Property association is navigated canonically via `$application->room->property` and landlord via `$application->room->property->landlord`.
   - **`lifestyle_profiles.property_id` Removed:** Transitive property co-dependency was permanently eliminated via migration `remove_property_id_from_lifestyle_profiles_table`. A resident profile identifies its assigned accommodation strictly through `property_room_id` (`property_room_id \rightarrow property_rooms.property_id`). Property access is resolved through `hasOneThrough(Property::class, PropertyRoom::class)`.
   - **`lifestyle_profiles.user_id` Candidate Key (Unique):** Enforces a database-level `unique('user_id')` constraint via migration `add_unique_to_user_id_in_lifestyle_profiles_table`. Consequently, `user_id` is an alternate superkey, ensuring functional dependencies $\text{user\_id} \rightarrow \{\text{gender}, \text{course\_code}, \dots\}$ strictly satisfy Boyce-Codd and Third Normal Form.
   - **Formal Normalization Treatment of $\{\text{start\_date}, \text{term\_months}\} \rightarrow \text{end\_date}$ (Accepted-Contract Snapshot & Lossless Decomposition):**
     In formal relational database theory (Codd, Date), a non-trivial functional dependency $X \rightarrow Y$ in relation $R$ satisfies 3NF if and only if $X$ is a superkey of $R$, or $Y$ is a prime attribute. In `room_tenants` and `rental_applications`, the determinant $X = \{\text{start\_date}, \text{term\_months}\}$ is not an independent candidate key, and $Y = \{\text{end\_date}\}$ (or `check_out_date`) is a non-prime attribute.
     To resolve this theoretical dependency with formal rigor, the system architecture establishes two complementary frameworks:
     1. **Theoretical Lossless Decomposition:** Pure relational normalization losslessly decomposes the lease term parameters into a dedicated schedule relation $R_{\text{term\_schedule}}(\underline{\text{start\_date}, \text{term\_months}}, \text{end\_date})$, where $\{\text{start\_date}, \text{term\_months}\}$ serves as the primary candidate key, with $R_{\text{room\_tenants}}$ and $R_{\text{rental\_applications}}$ maintaining foreign key references to this schedule.
     2. **Accepted-Contract Snapshot Architectural Design:** In enterprise contract and leasing workflows, an approved and signed tenancy agreement represents a legally binding **Accepted-Contract Snapshot**. Storing `end_date` directly on the tenancy record captures the immutable temporal boundary of the executed lease contract. This materialization enables high-throughput B-tree indexing on lease expiry boundaries (`WHERE end_date < CURRENT_DATE`) without invoking non-sargable runtime calendar functions or cross-table joins during portal queries.
     3. **Scope of 3NF Verification:** Unconditional 3NF compliance is mathematically verified across all core domain relations (`users`, `properties`, `property_rooms`, `monthly_rent_records`, `lifestyle_profiles`, `conversations`, `messages`, and `landlord_audit_logs`). For `room_tenants` and `rental_applications`, the schema preserves 3NF integrity via the accepted-contract snapshot design.
   
   Consequently, the entire database schema achieves rigorous Third Normal Form (3NF) across all transactional, lifestyle, and administrative entities.

### 2.5.2 Relational Integrity & Architectural Constraints
- **Referential Integrity & Cascading:** Foreign keys enforce database-level relational integrity with strict `ON DELETE CASCADE` actions for hierarchical composition child entities (`properties` -> `property_rooms` -> `room_tenants` -> `monthly_rent_records`, and `property_rooms` -> `rental_applications`).
- **Financial History Preservation:** To protect financial audit trails and rent ledger integrity, concluding or checking out a resident via `RoomManagementController::removeTenant` does **NOT** delete the `room_tenants` record. Instead, it transitions `room_tenants.status = 'concluded'` and records `concluded_at = now()`. This ensures all associated `monthly_rent_records`, billing cycles, and uploaded payment receipt slips are permanently retained for institutional auditing.
- **Composite Unique Constraints & Concurrency Serialization:**
   - `lifestyle_profiles` enforces `unique('user_id')`, ensuring a 1-to-1 relationship between a registered student and their matching profile.
   - `room_tenants` enforces `unique(['property_room_id', 'user_id'])` to prevent duplicate tenancy assignments to the same room.
   - To prevent duplicate assignments within the same property, both assignment controllers (`RentalApplicationController::verifyDeposit` and `RoomManagementController::assignTenant`) execute within a database transaction and acquire a pessimistic lock on the parent property (`Property::lockForUpdate()`). Specifically, `RentalApplicationController::verifyDeposit` performs a sequential global tenancy check (`RoomTenant::where('user_id', $studentId)->where('status', 'active')->exists()`).
   - `monthly_rent_records` enforces `unique(['room_tenant_id', 'billing_month'])` ensuring exactly one monthly rent billing record per tenant per month. Submissions are strictly restricted to pre-generated lease cycles; arbitrary rows (such as foreign years or unactivated months) are rejected.
- **Coordinate Storage & Distance Computation:** Geographic coordinates (`latitude`, `longitude`) are stored as `DECIMAL(10, 7)`. Distance from UiTM Kampus Jasin (reference coordinates: 2.2227° N, 102.4514° E) is computed client-side in JavaScript using the spherical Haversine formula, and the validated result (`distance_km`) is persisted by `PropertyController`.
- **Status Lifecycle Constraints:**
  - `properties.status` is enforced at the database level via a CHECK constraint (`pending`, `verified`, `rejected`), with nullable `archived_at` controlling publication withdrawal without destructive deletion.
  - `users.status` controls account access (`active`, `suspended`), with `landlord_audit_logs` capturing governance history.
  - `rental_applications.status` and `deposit_status` are stored as `VARCHAR(50)`:
    - Application `status` progression: `pending` -> `contract_offered` -> `awaiting_deposit` -> `payment_submitted` -> `approved` (or `rejected`).
    - `deposit_status` progression: `pending` -> `submitted` -> `verified` (or `rejected`).

---

## 2.6 Data Dictionary

### Table: `users`
**Description:** Stores account credentials, student matriculation details, contact info, and landlord biometric e-KYC verification records.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique user account identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `name` | Full legal name of user | VARCHAR(255) |  |  | Y | N |
| `email` | Official UiTM student or landlord email address | VARCHAR(255) | UNIQUE |  | Y | Y |
| `email_verified_at` | Timestamp of email verification confirmation | TIMESTAMP | NULLABLE | NULL | N | N |
| `password` | Bcrypt hashed user password | VARCHAR(255) | NULLABLE | NULL | N | N |
| `remember_token` | Session persistence token | VARCHAR(100) | NULLABLE | NULL | N | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `role` | System access role (student, landlord, admin) | VARCHAR(255) |  | 'student' | Y | N |
| `phone_number` | User contact mobile phone number | VARCHAR(255) | NULLABLE | NULL | N | N |
| `student_id` | UiTM Student Matrix ID (e.g. 2025121149) | VARCHAR(255) | NULLABLE | NULL | N | N |
| `gender` | Biological gender for gender-scoped listings | VARCHAR(255) | NULLABLE | NULL | N | N |
| `google_id` | Google OAuth 2.0 provider ID | VARCHAR(255) | UNIQUE; NULLABLE | NULL | N | Y |
| `avatar` | Storage path or URL to profile avatar image | VARCHAR(255) | NULLABLE | NULL | N | N |
| `notification_preferences` | JSON preferences for in-app and email alerts | JSON | NULLABLE | NULL | N | N |
| `verification_code` | Six-digit one-time password (OTP) verification code | VARCHAR(6) | NULLABLE | NULL | N | N |
| `verification_code_expires_at` | Timestamp of OTP code expiration | TIMESTAMP | NULLABLE | NULL | N | N |
| `is_identity_verified` | Boolean flag indicating successful e-KYC verification | BOOLEAN |  | false | Y | N |
| `identity_verified_at` | Timestamp of identity verification completion | TIMESTAMP | NULLABLE | NULL | N | N |
| `identity_score` | Biometric facial similarity confidence score (0.00-100.00) | DECIMAL(5,2) | NULLABLE | NULL | N | N |
| `mykad_name` | Full legal name extracted from MyKad via OCR/e-KYC | VARCHAR(255) | NULLABLE | NULL | N | N |
| `mykad_number` | National Identity Card Number (NRIC) | VARCHAR(255) | NULLABLE | NULL | N | N |
| `verification_method` | Verification method utilized (biometric_ekyc or manual_ic) | VARCHAR(255) | NULLABLE | NULL | N | N |
| `verification_status` | Verification audit status (unverified, pending, verified, rejected) | VARCHAR(255) |  | 'unverified' | Y | N |
| `identity_selfie_path` | Storage path to live webcam selfie photo | VARCHAR(255) | NULLABLE | NULL | N | N |
| `identity_mykad_path` | Storage path to MyKad identity card scan | VARCHAR(255) | NULLABLE | NULL | N | N |
| `status` | Account operational status (active, suspended) | VARCHAR(20) |  | 'active' | Y | N |
| `suspension_reason` | Administrative reason explaining account suspension | TEXT | NULLABLE | NULL | N | N |
| `suspended_at` | Timestamp of account suspension by URHP admin | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `properties`
**Description:** Stores landlord accommodation listings, location, rent, amenities, media assets, and UPNR moderation status.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique property listing identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `user_id` | Foreign key referencing listing owner (landlord) | BIGINT | FK to users.id |  | Y | N |
| `title` | Public listing headline / accommodation name | VARCHAR(255) |  |  | Y | N |
| `monthly_rent` | Base monthly rental price in Ringgit Malaysia (RM) | DECIMAL(8,2) |  |  | Y | N |
| `address` | Full physical street address of the property | TEXT |  |  | Y | N |
| `room_count` | Total number of bedrooms in the property | INTEGER |  |  | Y | N |
| `distance_km` | Calculated road transit distance to UiTM Jasin campus | DECIMAL(4,1) |  | '1' | Y | N |
| `furnishing` | Furnishing condition (Partially Furnished, Fully Furnished, Unfurnished) | VARCHAR(255) |  | 'Partially Furnished' | Y | N |
| `amenities` | JSON list of property amenities (WiFi, aircond, washing machine, etc.) | JSON | NULLABLE | NULL | N | N |
| `verification_document` | Storage path to landlord utility bill / ownership proof document | VARCHAR(255) | NULLABLE | NULL | N | N |
| `property_image` | Storage path to primary showcase photo | VARCHAR(255) | NULLABLE | NULL | N | N |
| `status` | Administrative moderation status (pending, verified, rejected) | VARCHAR(255) |  | 'pending' | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `rejection_reason` | Administrative feedback explanation if listing is rejected | TEXT | NULLABLE | NULL | N | N |
| `latitude` | GPS latitude coordinate of property location | DECIMAL(10,7) | NULLABLE | NULL | N | N |
| `longitude` | GPS longitude coordinate of property location | DECIMAL(10,7) | NULLABLE | NULL | N | N |
| `property_video` | Storage path or URL to 360 virtual tour video | VARCHAR(255) | NULLABLE | NULL | N | N |
| `property_images` | JSON array of secondary gallery photo storage paths | JSON | NULLABLE | NULL | N | N |
| `gender_preference` | Institutional gender scoping rule (Male Only, Female Only, Any / Mixed) | VARCHAR(255) |  | 'Any / Mixed' | Y | N |
| `house_rules` | Landlord tenancy rules and code of conduct | TEXT | NULLABLE | NULL | N | N |
| `deposit_amount` | Required booking security deposit amount (RM) | DECIMAL(10,2) | NULLABLE | NULL | N | N |
| `bank_name` | Designated commercial bank name for rental payments | VARCHAR(255) | NULLABLE | NULL | N | N |
| `bank_account_number` | Landlord bank account number for rental payments | VARCHAR(255) | NULLABLE | NULL | N | N |
| `bank_account_holder` | Registered legal name of bank account holder | VARCHAR(255) | NULLABLE | NULL | N | N |
| `duitnow_qr` | Storage path to landlord DuitNow QR image for instant transfer | VARCHAR(255) | NULLABLE | NULL | N | N |
| `archived_at` | Timestamp of reversible listing archival / advertising withdrawal | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `property_rooms`
**Description:** Manages individual bedroom inventory, occupancy capacity, and private vs shared room designations.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique property room record identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `property_id` | Foreign key referencing parent property | BIGINT | FK to properties.id |  | Y | N |
| `room_name` | Room label or designation (e.g. Master Bedroom, Room 2) | VARCHAR(255) |  |  | Y | N |
| `capacity` | Maximum student occupant capacity for this room | INTEGER |  | 2 | Y | N |
| `is_private` | Boolean flag indicating single private room vs shared occupancy | BOOLEAN |  | false | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `room_tenants`
**Description:** Tracks current student room leases, tenancy duration (6 or 12 months), and lease boundary dates in strict 3NF (transitive `property_id` removed). Concluded tenancies retain all financial history.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique room tenancy assignment identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `property_room_id` | Foreign key referencing leased bedroom | BIGINT | FK to property_rooms.id; COMPOSITE UNIQUE with user_id |  | Y | N |
| `user_id` | Foreign key referencing resident student | BIGINT | FK to users.id; COMPOSITE UNIQUE with property_room_id |  | Y | N |
| `share_count` | Tenant room occupancy share count factor | INTEGER |  | 1 | Y | N |
| `status` | Tenancy lifecycle status (active, concluded) | VARCHAR(20) |  | 'active' | Y | N |
| `term_months` | Agreed tenancy duration in months (6 or 12) | INTEGER | NULLABLE | NULL | N | N |
| `start_date` | Lease commencement start date | DATE | NULLABLE | NULL | N | N |
| `end_date` | Lease expiration end date derived from term duration | DATE | NULLABLE | NULL | N | N |
| `concluded_at` | Official tenancy conclusion timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `joined_at` | Official tenancy inception timestamp | TIMESTAMP |  | CURRENT_TIMESTAMP | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `rental_applications`
**Description:** Manages end-to-end tenancy booking workflows, digital contract signing audit trails, and security deposits in strict 3NF (transitive `landlord_id` and `property_id` removed).

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique rental booking application identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `room_id` | Foreign key referencing target property room | BIGINT | FK to property_rooms.id |  | Y | N |
| `student_id` | Foreign key referencing applicant student user | BIGINT | FK to users.id |  | Y | N |
| `term_months` | Selected tenancy term duration in months (6 or 12) | INTEGER |  | 6 | Y | N |
| `check_in_date` | Proposed student check-in tenancy commencement date | DATE |  |  | Y | N |
| `check_out_date` | Proposed tenancy expiration date derived from term | DATE |  |  | Y | N |
| `is_private` | Flag indicating booking request for private whole-room option | BOOLEAN |  | false | Y | N |
| `message` | Introductory message and inquiry submitted by applicant | TEXT | NULLABLE | NULL | N | N |
| `deposit_amount` | Booking security deposit amount required (RM) | DECIMAL(10,2) |  | '0' | Y | N |
| `deposit_status` | Deposit payment progression status (pending, submitted, verified, rejected) | VARCHAR(50) |  | 'pending' | Y | N |
| `status` | Application lifecycle status (pending, contract_offered, awaiting_deposit, payment_submitted, approved, rejected) | VARCHAR(50) |  | 'pending' | Y | N |
| `landlord_notes` | Landlord feedback or rejection reason notes | TEXT | NULLABLE | NULL | N | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `contract_terms` | Landlord custom contract stipulations and terms | TEXT | NULLABLE | NULL | N | N |
| `house_rules` | Tenancy rules incorporated into digital tenancy agreement | TEXT | NULLABLE | NULL | N | N |
| `deposit_receipt` | Storage path to student deposit bank transfer receipt | VARCHAR(255) | NULLABLE | NULL | N | N |
| `deposit_paid_at` | Timestamp of student deposit payment submission | TIMESTAMP | NULLABLE | NULL | N | N |
| `deposit_verified_at` | Timestamp of landlord deposit verification confirmation | TIMESTAMP | NULLABLE | NULL | N | N |
| `student_agreed_at` | Timestamp of student digital contract signing | TIMESTAMP | NULLABLE | NULL | N | N |
| `student_agreed_ip` | IP address recorded during digital contract agreement signing | VARCHAR(255) | NULLABLE | NULL | N | N |
| `student_signature_name` | Typed legal digital signature string of student | VARCHAR(255) | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `monthly_rent_records`
**Description:** Maintains the monthly rental ledger, payment slips, verification audits, and reconciliation statuses in strict 3NF (transitive `property_id` and `user_id` removed).

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique monthly rent ledger record identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `room_tenant_id` | Foreign key referencing active room lease | BIGINT | FK to room_tenants.id; COMPOSITE UNIQUE with billing_month |  | Y | N |
| `billing_month` | Rental billing cycle month (format: YYYY-MM) | VARCHAR(7) | COMPOSITE UNIQUE with room_tenant_id |  | Y | N |
| `amount` | Rental amount assessed for the billing month (RM) | DECIMAL(10,2) |  |  | Y | N |
| `status` | Payment reconciliation status (unpaid, pending, paid) | VARCHAR(255) |  | 'unpaid' | Y | N |
| `payment_method` | Payment channel utilized (e.g. online_banking, duitnow_qr) | VARCHAR(255) | NULLABLE | NULL | N | N |
| `receipt_slip` | Storage path to banking transfer receipt image or PDF | VARCHAR(255) | NULLABLE | NULL | N | N |
| `student_notes` | Optional payment description or remarks submitted by student | TEXT | NULLABLE | NULL | N | N |
| `landlord_notes` | Landlord review remarks or rejection explanation | TEXT | NULLABLE | NULL | N | N |
| `submitted_at` | Timestamp of payment transfer receipt submission | TIMESTAMP | NULLABLE | NULL | N | N |
| `verified_at` | Timestamp of landlord payment approval confirmation | TIMESTAMP | NULLABLE | NULL | N | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `lifestyle_profiles`
**Description:** Stores student living habits, priority weights, and compatibility criteria for the housemate matching engine in strict 3NF (transitive `property_id` removed; `user_id` is unique candidate key).

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique student lifestyle profile identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `user_id` | Foreign key referencing student account | BIGINT | FK to users.id; UNIQUE KEY |  | Y | Y |
| `gender` | Student gender for segregated matching boards (Male, Female) | VARCHAR(255) |  |  | Y | N |
| `course_code` | UiTM academic program code (e.g. CS266, CS251) | VARCHAR(255) | NULLABLE | NULL | N | N |
| `part_number` | Current academic semester part number (1-8) | INTEGER |  | 1 | Y | N |
| `target_unit` | Target preferred residential area or condominium name | VARCHAR(255) | NULLABLE | NULL | N | N |
| `roommates_needed` | Number of prospective compatible roommates sought | INTEGER |  | 1 | Y | N |
| `sleeping_routine` | Sleeping schedule habit (Early Bird, Night Owl, Flexible) | VARCHAR(255) |  |  | Y | N |
| `cleanliness_level` | Living cleanliness standard (High / Neat Freak, Moderate, Relaxed) | VARCHAR(255) |  |  | Y | N |
| `smoking_vaping` | Smoking tolerance (Strict Non-Smoker, Smoker / Vaper, Outside Only) | VARCHAR(255) |  |  | Y | N |
| `guest_policy` | Visitor hosting policy (No Guests Allowed, Daytime Only, Flexible) | VARCHAR(255) |  |  | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `study_environment` | Preferred study atmosphere (Silent, Moderate, Social) | VARCHAR(255) |  | 'silent' | Y | N |
| `transport_mode` | Commute mode to campus (Walking, Motorcycle, Car, Shuttle) | VARCHAR(255) |  | 'own_transport' | Y | N |
| `cooking_habit` | Kitchen utilization habit (Heavy Cooking, Light Cooking, Dining Out) | VARCHAR(255) |  | 'light_dining_out' | Y | N |
| `ac_usage` | Climate habit (Fan Only, AC Night Only, AC All Day) | VARCHAR(255) |  | 'fan_minimal' | Y | N |
| `weight_sleeping` | Priority weight for sleeping routine criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_cleanliness` | Priority weight for cleanliness criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_smoking` | Priority weight for smoking tolerance criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_guest` | Priority weight for guest policy criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_study` | Priority weight for study atmosphere criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_transport` | Priority weight for commute mode criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_cooking` | Priority weight for cooking habit criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `weight_ac` | Priority weight for air conditioning criteria (1-3) | SMALLINT |  | '2' | Y | N |
| `property_room_id` | Foreign key referencing prospective or assigned room | BIGINT | FK to property_rooms.id; NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `conversations`
**Description:** Maintains direct 1-to-1 in-app chat messaging channels between platform participants.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique chat conversation thread identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `sender_id` | Foreign key referencing initiating participant user | BIGINT | FK to users.id |  | Y | N |
| `receiver_id` | Foreign key referencing recipient participant user | BIGINT | FK to users.id |  | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `messages`
**Description:** Stores textual messages sent within an established chat conversation thread.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique chat message record identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `conversation_id` | Foreign key referencing parent conversation thread | BIGINT | FK to conversations.id |  | Y | N |
| `user_id` | Foreign key referencing message author user | BIGINT | FK to users.id |  | Y | N |
| `body` | Textual body content of chat message | TEXT |  |  | Y | N |
| `is_read` | Boolean read receipt flag (true = read, false = unread) | BOOLEAN |  | false | Y | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `notifications`
**Description:** Standard Laravel polymorphic notification ledger tracking alerts, verification notices, and payment receipts.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Universally Unique Identifier (UUID) for notification | UUID | PRIMARY KEY |  | Y | Y |
| `type` | Notification event class name (e.g. RentPaymentNotification) | VARCHAR(255) |  |  | Y | N |
| `notifiable_type` | Polymorphic model class name (App\Models\User) | VARCHAR(255) |  |  | Y | N |
| `notifiable_id` | Polymorphic target user ID | BIGINT |  |  | Y | N |
| `data` | JSON-encoded alert payload containing event metadata | TEXT |  |  | Y | N |
| `read_at` | Timestamp when notification was viewed by user | TIMESTAMP | NULLABLE | NULL | N | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*

### Table: `landlord_audit_logs`
**Description:** Records administrative governance and moderation actions executed against landlord accounts by URHP Admin.

| Attribute Name | Description | Type | Additional Type Information | Default Value | M | U |
| :--- | :--- | :--- | :--- | :--- | :---: | :---: |
| `id` | Unique audit log record identifier | BIGINT | PRIMARY KEY | Auto Increment | Y | Y |
| `admin_id` | Foreign key referencing URHP Admin executing the action | BIGINT | FK to users.id |  | Y | N |
| `landlord_id` | Foreign key referencing targeted landlord user | BIGINT | FK to users.id |  | Y | N |
| `action` | Administrative action performed (e.g. 'suspend', 'reinstate') | VARCHAR(50) |  |  | Y | N |
| `reason` | Administrative explanation and audit remarks | TEXT | NULLABLE | NULL | N | N |
| `ip_address` | Network IP address of administrative actor | VARCHAR(45) | NULLABLE | NULL | N | N |
| `created_at` | Record creation timestamp | TIMESTAMP | NULLABLE | NULL | N | N |
| `updated_at` | Record last update timestamp | TIMESTAMP | NULLABLE | NULL | N | N |

*Legend: M = Mandatory? (Y = Yes, N = No); U = Unique? (Y = Yes, N = No)*


# 3. Package Diagram

## 3.1 Package Diagram
The system's modular architecture is divided into three interconnected packages adhering to the 3-Tier Enterprise architecture standard:
1. **View Layer Package (`SDD_PKG_100`):** Manages user interactions, form submissions, and data presentation.
2. **Domain Layer Package (`SDD_PKG_200`):** Enforces business logic, request validation, transaction coordination, and matching algorithms.
3. **Data Access Layer Package (`SDD_PKG_300`):** Manages database connections, ORM persistence, and SQL query execution.

```mermaid
graph TD
    subgraph SDD_PKG_100["View Layer (SDD_PKG_100)"]
        V1[Auth & Onboarding Blade Views]
        V2[Profile Management Blade Views]
        V3[Property Catalog & Form Blade Views]
        V4[Tenancy Application & Contract Blade Views]
        V5[Rent Ledger Blade Views]
        V6[Housemate Matching Blade Views]
        V7[Chat & Notification Blade Views]
    end

    subgraph SDD_PKG_200["Domain Layer (SDD_PKG_200)"]
        C1[Auth Controllers: RegisteredUserController, GoogleAuthController]
        C2[ProfileController]
        C3[IdentityVerificationController]
        C4[PropertyController]
        C5[RoomManagementController]
        C6[RentalApplicationController]
        C7[StudentAccommodationController]
        C8[RentLedgerController]
        C9[LifestyleProfileController]
        C10[ChatController]
        C11[NotificationController]
        S1[Domain Services: BiometricVerificationService, ImageService]
        M1[Domain Entity Models: User, Property, PropertyRoom, etc.]
    end

    subgraph SDD_PKG_300["Data Access Layer (SDD_PKG_300)"]
        DA1[UserDA]
        DA2[PropertyDA]
        DA3[PropertyRoomDA]
        DA4[RoomTenantDA]
        DA5[RentalApplicationDA]
        DA6[MonthlyRentRecordDA]
        DA7[LifestyleProfileDA]
        DA8[ConversationDA]
        DA9[MessageDA]
        DA10[NotificationDA]
    end

    SDD_PKG_100 -->|HTTP Form Submissions / AJAX| SDD_PKG_200
    SDD_PKG_200 -->|Invokes CRUD / Repositories| SDD_PKG_300
    SDD_PKG_300 -->|TCP/IP SQL Queries| Database[(PostgreSQL 16 DB)]
```

---

## 4.1.1 Package Functions
*Following the Pyxis specification standard (Table 4.1, Page 22):*

| Package | Package Functions |
| :--- | :--- |
| **View Layer (`SDD_PKG_100`)** | ● To capture user inputs and handle client-side form submissions.<br>● To render responsive Blade templates and UI components tailored to specific user roles (Student, Landlord, Admin).<br>● To upload supporting documents (NRIC images, utility bills, tenancy payment transfer slips, and property media).<br>● To provide real-time reactive feedback and interactive modals via Alpine.js.<br>● To display paginated catalogs, matching score badges, and tabular payment ledgers. |
| **Domain Layer (`SDD_PKG_200`)** | ● To execute use case controller operations and request lifecycle validation.<br>● To enforce business rules, such as institutional student email verification, dynamic gender locking, and listing verification status changes.<br>● To execute the 8-criteria Weighted Scoring Model algorithm for housemate compatibility recommendations.<br>● To encapsulate domain entity models (`User`, `Property`, `PropertyRoom`, `RentalApplication`, etc.).<br>● To coordinate multi-step transactional pipelines (e.g. rental agreement signing and deposit reconciliation). |
| **Data Access Layer (`SDD_PKG_300`)** | ● To abstract database persistence and connection pooling to PostgreSQL 16.<br>● To execute atomic database transactions (`DB::transaction()`) for multi-entity creation.<br>● To execute Eloquent ORM queries, dynamic scopes (`forStudentGender`), and relationship loading (`with()`).<br>● To enforce relational integrity, unique constraints, and cascade delete propagation. |

---

## 4.1.2 Package Content
> [!NOTE]
> In this Laravel architecture, the data access layer is realised directly by the Eloquent ORM models (`App\Models\...`). The `*DA` designations (e.g., `UserDA`, `PropertyDA`) serve as logical layer representations conforming to Pyxis architectural conventions. Specialized business services are encapsulated within `app/Services/` (`BiometricVerificationService` for e-KYC facial matching and `ImageService` for media processing). Multi-criteria compatibility scoring logic is implemented within `LifestyleProfileController::calculateCompatibilityScores()`.

*Following the Pyxis specification standard (Table 4.2, Pages 23–24) with verified filesystem paths:*

| Package | Class ID | Class Name / Blade View | Underlying Verified Component / File Path |
| :--- | :--- | :--- | :--- |
| **View Layer (`SDD_PKG_100`)** | `SDD_CLASS_101`<br>`SDD_CLASS_102`<br>`SDD_CLASS_103`<br>`SDD_CLASS_104`<br>`SDD_CLASS_105`<br>`SDD_CLASS_106`<br>`SDD_CLASS_107`<br>`SDD_CLASS_108`<br>`SDD_CLASS_109`<br>`SDD_CLASS_110`<br>`SDD_CLASS_111`<br>`SDD_CLASS_112`<br>`SDD_CLASS_113`<br>`SDD_CLASS_114`<br>`SDD_CLASS_115`<br>`SDD_CLASS_116`<br>`SDD_CLASS_117`<br>`SDD_CLASS_118`<br>`SDD_CLASS_119`<br>`SDD_CLASS_120`<br>`SDD_CLASS_121`<br>`SDD_CLASS_122`<br>`SDD_CLASS_123`<br>`SDD_CLASS_124` | `RegisterAccountView`<br>`StudentOnboardingView`<br>`LandlordOnboardingView`<br>`ViewProfileView`<br>`UpdateProfileView`<br>`LandlordEkycView`<br>`CreatePropertyView`<br>`EditPropertyView`<br>`LandlordPropertiesView`<br>`StudentDirectoryView`<br>`AdminPropertiesView`<br>`AdminLandlordsView`<br>`AdminAllPropertiesView`<br>`RentalContractView`<br>`ContractModalsPartialView`<br>`StudentAccommodationView`<br>`StudentHousematesView`<br>`ChatIndexView`<br>`ProfileNotificationsView`<br>`NavigationLayoutView`<br>`AppLayoutView`<br>`GuestLayoutView`<br>`VerifyOtpView`<br>`ChangeVerificationEmailView` | `resources/views/auth/register.blade.php`<br>`resources/views/auth/student-gender-onboarding.blade.php`<br>`resources/views/auth/landlord-onboarding.blade.php`<br>`resources/views/profile/edit.blade.php`<br>`resources/views/profile/partials/update-profile-information-form.blade.php`<br>`resources/views/landlord/ekyc.blade.php`<br>`resources/views/landlord/create.blade.php`<br>`resources/views/landlord/edit_property.blade.php`<br>`resources/views/landlord/properties.blade.php`<br>`resources/views/student/directory.blade.php`<br>`resources/views/admin/properties.blade.php`<br>`resources/views/admin/landlords.blade.php`<br>`resources/views/admin/all-properties.blade.php`<br>`resources/views/rental/contract.blade.php`<br>`resources/views/student/partials/contract-modals.blade.php`<br>`resources/views/student/my-accommodation.blade.php`<br>`resources/views/student/housemates.blade.php`<br>`resources/views/chat/index.blade.php`<br>`resources/views/profile/notifications.blade.php`<br>`resources/views/layouts/navigation.blade.php`<br>`resources/views/layouts/app.blade.php`<br>`resources/views/layouts/guest.blade.php`<br>`resources/views/auth/verify-otp.blade.php`<br>`resources/views/auth/change-verification-email.blade.php` |
| **Domain Layer (`SDD_PKG_200`)** | `SDD_CLASS_201`<br>`SDD_CLASS_202`<br>`SDD_CLASS_203`<br>`SDD_CLASS_204`<br>`SDD_CLASS_205`<br>`SDD_CLASS_206`<br>`SDD_CLASS_207`<br>`SDD_CLASS_208`<br>`SDD_CLASS_209`<br>`SDD_CLASS_210`<br>`SDD_CLASS_211`<br>`SDD_CLASS_212`<br>`SDD_CLASS_213`<br>`SDD_CLASS_214`<br>`SDD_CLASS_215`<br>`SDD_CLASS_216`<br>`SDD_CLASS_217`<br>`SDD_CLASS_218`<br>`SDD_CLASS_219`<br>`SDD_CLASS_220`<br>`SDD_CLASS_221`<br>`SDD_CLASS_222`<br>`SDD_CLASS_223` | `RegisteredUserController`<br>`GoogleAuthController`<br>`ProfileController`<br>`IdentityVerificationController`<br>`PropertyController`<br>`RoomManagementController`<br>`RentalApplicationController`<br>`StudentAccommodationController`<br>`RentLedgerController`<br>`LifestyleProfileController`<br>`ChatController`<br>`NotificationController`<br>`BiometricVerificationService`<br>`ImageService`<br>`User`<br>`Property`<br>`PropertyRoom`<br>`RoomTenant`<br>`RentalApplication`<br>`MonthlyRentRecord`<br>`LifestyleProfile`<br>`Conversation`<br>`Message` | `app/Http/Controllers/Auth/RegisteredUserController.php`<br>`app/Http/Controllers/Auth/GoogleAuthController.php`<br>`app/Http/Controllers/ProfileController.php`<br>`app/Http/Controllers/IdentityVerificationController.php`<br>`app/Http/Controllers/PropertyController.php`<br>`app/Http/Controllers/RoomManagementController.php`<br>`app/Http/Controllers/RentalApplicationController.php`<br>`app/Http/Controllers/StudentAccommodationController.php`<br>`app/Http/Controllers/RentLedgerController.php`<br>`app/Http/Controllers/LifestyleProfileController.php`<br>`app/Http/Controllers/ChatController.php`<br>`app/Http/Controllers/NotificationController.php`<br>`app/Services/BiometricVerificationService.php`<br>`app/Services/ImageService.php`<br>`app/Models/User.php`<br>`app/Models/Property.php`<br>`app/Models/PropertyRoom.php`<br>`app/Models/RoomTenant.php`<br>`app/Models/RentalApplication.php`<br>`app/Models/MonthlyRentRecord.php`<br>`app/Models/LifestyleProfile.php`<br>`app/Models/Conversation.php`<br>`app/Models/Message.php` |
| **Data Access Layer (`SDD_PKG_300`)** | `SDD_CLASS_301`<br>`SDD_CLASS_302`<br>`SDD_CLASS_303`<br>`SDD_CLASS_304`<br>`SDD_CLASS_305`<br>`SDD_CLASS_306`<br>`SDD_CLASS_307`<br>`SDD_CLASS_308`<br>`SDD_CLASS_309`<br>`SDD_CLASS_310` | `UserDA`<br>`PropertyDA`<br>`PropertyRoomDA`<br>`RoomTenantDA`<br>`RentalApplicationDA`<br>`MonthlyRentRecordDA`<br>`LifestyleProfileDA`<br>`ConversationDA`<br>`MessageDA`<br>`NotificationDA` | `App\Models\User` (Data Access)<br>`App\Models\Property` (Data Access)<br>`App\Models\PropertyRoom` (Data Access)<br>`App\Models\RoomTenant` (Data Access)<br>`App\Models\RentalApplication` (Data Access)<br>`App\Models\MonthlyRentRecord` (Data Access)<br>`App\Models\LifestyleProfile` (Data Access)<br>`App\Models\Conversation` (Data Access)<br>`App\Models\Message` (Data Access)<br>`Illuminate\Notifications\DatabaseNotification` |

---

# 4. Class Description

## 5.1 SDD_CLASS_213 - Users

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique user account record identifier |
| `name` | VARCHAR(255) | Full legal name of user |
| `email` | VARCHAR(255) | Official UiTM student or landlord email address |
| `email_verified_at` | TIMESTAMP | Timestamp of email verification confirmation |
| `password` | VARCHAR(255) | Bcrypt hashed user password |
| `role` | VARCHAR(255) | System access role (student, landlord, admin) |
| `phone_number` | VARCHAR(255) | Contact mobile phone number |
| `student_id` | VARCHAR(255) | UiTM Student Matrix ID (e.g., 2025121149) |
| `gender` | VARCHAR(255) | Biological gender for gender-scoped listings |
| `google_id` | VARCHAR(255) | Google OAuth 2.0 provider ID |
| `avatar` | VARCHAR(255) | Storage path or URL to profile avatar image |
| `notification_preferences` | JSON | JSON preferences for in-app and email alerts |
| `verification_code` | VARCHAR(6) | Six-digit one-time password (OTP) verification code |
| `verification_code_expires_at` | TIMESTAMP | Timestamp of OTP code expiration |
| `is_identity_verified` | BOOLEAN | Boolean flag indicating successful e-KYC verification |
| `identity_verified_at` | TIMESTAMP | Timestamp of identity verification completion |
| `identity_score` | DECIMAL(5,2) | Biometric facial similarity confidence score |
| `mykad_name` | VARCHAR(255) | Full legal name extracted from MyKad via OCR/e-KYC |
| `mykad_number` | VARCHAR(255) | National Identity Card Number (NRIC) |
| `verification_method` | VARCHAR(255) | Verification method utilized (biometric_ekyc or manual_ic) |
| `verification_status` | VARCHAR(255) | Verification audit status (unverified, pending, verified, rejected) |
| `identity_selfie_path` | VARCHAR(255) | Storage path to live webcam selfie photo |
| `identity_mykad_path` | VARCHAR(255) | Storage path to MyKad identity card scan |
| `remember_token` | VARCHAR(100) | Session persistence token |
| `created_at` | TIMESTAMP | Record creation timestamp |
| `updated_at` | TIMESTAMP | Record last update timestamp |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `registerUserAccount()` | Validates landlord registration input, auto-detects gender, generates 6-digit OTP, stores pending data in session, and dispatches email notification (UC001). |
| `verifyRegistrationOtp()` | Validates 6-digit OTP from session against expiration, checks concurrent registrations, and creates User record upon successful verification (UC001). |
| `googleSsoCallback()` | Handles Google OAuth callback, extracts student matric ID from email digits, resolves role and gender, creates or updates account, and directs onboarding (UC001). |
| `viewProfile()` | Retrieves authenticated user model instance, matriculation ID, contact details, and role verification badge (UC002). |
| `updateProfile()` | Validates and updates user contact information and student ID, resetting email verification if email changed (UC003). |
| `updateAvatar()` | Validates uploaded avatar image, stores in public storage, and updates profile picture path (UC003). |
| `verifyLandlordIdentity()` | Processes MyKad and webcam selfie via biometric face verification service, updating identity status upon successful match (UC004). |
| `requestManualEkycReview()` | Updates landlord verification status to pending manual review for administrative evaluation by UPNR (UC004). |

#### 5.1.2.1 registerUserAccount()
**Associated Use Case:** UC001 Register User Account  
**Parameter:** `name`, `email`, `password`, `password_confirmation`, `phone_number`  

**Pseudocode:**  
Landlord  
Start  
    Validate input particulars: name (maximum length 255), email (lowercase, valid format, maximum length 255, unique in user accounts), password (required, confirmed, minimum 8 characters with mixed case, numbers, and symbols), and phone_number (maximum length 20)  
    If email address is already registered, display "This email address is already registered in our system." and stop  
    If password confirmation does not match, display "The password confirmation does not match." and stop  
    Generate a 6-digit verification OTP valid for 15 minutes  
    Automatically detect gender from name  
    Set user role as 'landlord'  
    Hold pending registration data until code is verified  
    Send OTP verification email to landlord  
    If sending fails, record error and continue  
    Navigate to the OTP verification page with message "A 6-digit verification code has been dispatched to {email}."  
End  

#### 5.1.2.2 verifyRegistrationOtp()
**Associated Use Case:** UC001 Register User Account  
**Parameter:** `otp`  

**Pseudocode:**  
Landlord  
Start  
    Validate verification code: required string of exactly 6 digits  
    If pending registration data is held:  
        If verification code is expired (past 15 minutes), display "This verification code has expired. Please click \"Resend Code\" below." and stop  
        If code does not match stored verification code, display "Invalid verification code. Please check your email or click resend." and stop  
        If email was registered concurrently by another session:  
            Clear pending registration data  
            Display "This email address is already registered. Please log in." and stop  
        End If  
        Create new user account with role 'landlord', verified email, and detected gender  
        Clear pending registration data  
        Sign in user  
        Navigate to Landlord Dashboard with message "Email verified successfully! Welcome to your Landlord Portal."  
        Stop  
    End If  
    Retrieve existing user by session or input email; if no user found, display "Registration session expired. Please register again." and stop  
    If verification code does not match, display "Invalid verification code. Please check your email or click resend." and stop  
    If verification code is expired, display "This verification code has expired. Please click \"Resend Code\" below." and stop  
    Mark email as verified and clear verification code  
    Clear temporary verification data and sign in user  
    If user role is 'landlord':  
        Navigate to Landlord Dashboard with message "Email verified successfully! Welcome to your Landlord Portal."  
    Else:  
        Navigate to Accommodation Directory with message "Email verified successfully! Welcome to the Accommodation Portal."  
    End If  
End  

#### 5.1.2.3 googleSsoCallback()
**Associated Use Case:** UC001 Register User Account  
**Parameter:** Google OAuth response code  

**Pseudocode:**  
Student / Landlord / Admin  
Start  
    Receive authenticated profile from Google; if authentication failed, return to sign in page  
    Find existing user account by Google email address  
    Determine role and gender:  
        If email matches configured admin email or existing user has role 'admin', assign role as 'admin'  
        Else if existing user has an established role:  
            Retain existing user role  
            If gender is empty and email ends with '@student.uitm.edu.my', detect gender from name  
        Else if email ends with '@student.uitm.edu.my':  
            Assign role as 'student'  
            Detect gender from name  
        Else:  
            Assign role as 'landlord'  
        End If  
    If student ID is empty and (role is 'student' or email ends with '@student.uitm.edu.my'):  
        Extract student matriculation number digits from email username  
    End If  
    Save or update user account with email, name (preserving existing name if present), Google ID, avatar, role, student ID, gender, and verified email status  
    Sign in user  
    Redirect user based on assigned role:  
        If role is 'admin', redirect to Admin Dashboard  
        If role is 'student':  
            If gender is empty, redirect to gender confirmation page with message "Please confirm your gender to view eligible accommodation listings."  
            Else, redirect to Student Accommodation Directory  
        If role is 'landlord':  
            If phone_number is missing, redirect to landlord onboarding page with message "Please complete your Full Name as per IC and phone number to finalize your house provider profile."  
            Else, redirect to Landlord Dashboard  
End  

#### 5.1.2.4 viewProfile()
**Associated Use Case:** UC003 Manage User Profile  
**Parameter:** Authenticated user session  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Retrieve authenticated user profile and account details  
    If user role is 'landlord', load owned properties count and identity verification badge  
    If user role is 'student', load active room tenancy and compatibility lifestyle profile  
    Display Profile page with personal details, role badge, and security settings  
End  

#### 5.1.2.5 updateProfile()
**Associated Use Case:** UC003 Manage User Profile  
**Parameter:** `name`, `email`, `phone_number`  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Validate input particulars: name, phone_number, and email  
    If user signed in via Google and attempts to change email, deny update and stop  
    If email address is changed:  
        Verify new email is not registered by another user  
        Reset email verification status to unverified  
    End If  
    Save updated name, phone_number, and email to user profile  
    Display profile view with confirmation message "Profile updated successfully."  
End  

#### 5.1.2.6 updateAvatar()
**Associated Use Case:** UC003 Manage User Profile  
**Parameter:** `avatar` (Profile photo file)  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Validate avatar: required image file (jpeg, png, jpg, webp, gif) with maximum file size 5120 KB (5 MB)  
    Store uploaded avatar image in public avatar storage  
    Save new avatar image URL to user profile  
    Return success response with message "Profile picture updated successfully."  
End  

#### 5.1.2.7 verifyLandlordIdentity()
**Associated Use Case:** UC004 Verify Landlord Identity via e-KYC  
**Parameter:** `mykad_document` (MyKad document photo), `webcam_selfie` (Live camera selfie)  

**Pseudocode:**  
Landlord  
Start  
    Validate input: mykad_document (required image file of type jpg, jpeg, png, or webp, maximum file size 5120 KB) and webcam_selfie (required base64 data URI string)  
    If webcam snapshot format is invalid, return failure response "Invalid webcam snapshot format. Please retake your selfie." and stop  
    Store temporary MyKad document and decoded selfie in local storage  
    Execute biometric verification engine comparing MyKad photo against selfie snapshot  
    Delete temporary image files regardless of verification outcome  
    If biometric processing fails, return error response "Face matching could not be completed." and stop  
    If biometric face match is successful:  
        Update user account: set is_identity_verified to true, identity_verified_at to current time, record identity_score, set verification_status to 'verified', set verification_method to 'biometric_ekyc', and record extracted MyKad name and number  
        Return success response "Biometric identity verified successfully! Your landlord account is now approved."  
    Else:  
        Do not modify user account  
        Return failure response "Face verification did not meet the similarity threshold."  
    End If  
End  

#### 5.1.2.8 requestManualEkycReview()
**Associated Use Case:** UC004 Verify Landlord Identity via e-KYC  
**Parameter:** `notes` (Optional review explanation)  

**Pseudocode:**  
Landlord  
Start  
    Update user account: set verification_status to 'pending_manual_review'  
    Return success response "Your request for manual UPNR verification has been submitted successfully."  
End  

---

## 5.2 SDD_CLASS_214 - Property

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique property listing identifier |
| `user_id` | BIGINT | Foreign key referencing listing owner (landlord) |
| `title` | VARCHAR(255) | Public listing headline / accommodation name |
| `monthly_rent` | DECIMAL(8,2) | Base monthly rental price in Ringgit Malaysia (RM) |
| `address` | TEXT | Full physical street address of the property |
| `room_count` | INTEGER | Total number of bedrooms in the property |
| `distance_km` | DECIMAL(4,1) | Calculated road transit distance to UiTM Jasin campus |
| `furnishing` | VARCHAR(255) | Furnishing condition (Partially Furnished, Fully Furnished, Unfurnished) |
| `amenities` | JSON | JSON list of property amenities |
| `verification_document` | VARCHAR(255) | Storage path to utility bill / ownership proof document |
| `property_image` | VARCHAR(255) | Storage path to primary showcase photo |
| `status` | VARCHAR(255) | Administrative moderation status (pending, verified, rejected) |
| `created_at` | TIMESTAMP | Record creation timestamp |
| `updated_at` | TIMESTAMP | Record last update timestamp |
| `rejection_reason` | TEXT | Administrative feedback explanation if listing is rejected |
| `latitude` | DECIMAL(10,7) | GPS latitude coordinate of property location |
| `longitude` | DECIMAL(10,7) | GPS longitude coordinate of property location |
| `property_video` | VARCHAR(255) | Storage path or URL to 360 virtual tour video |
| `property_images` | JSON | JSON array of secondary gallery photo storage paths |
| `gender_preference` | VARCHAR(255) | Institutional gender scoping rule (Male Only, Female Only, Any / Mixed) |
| `house_rules` | TEXT | Landlord tenancy rules and code of conduct |
| `deposit_amount` | DECIMAL(10,2) | Required booking security deposit amount (RM) |
| `bank_name` | VARCHAR(255) | Designated commercial bank name for rental payments |
| `bank_account_number` | VARCHAR(255) | Landlord bank account number for rental payments |
| `bank_account_holder` | VARCHAR(255) | Registered legal name of bank account holder |
| `duitnow_qr` | VARCHAR(255) | Storage path to landlord DuitNow QR image |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `createRentalListing()` | Renders creation form and validates property details, ownership utility bill, and media uploads (UC005). |
| `viewRentalListingsDirectory()` | Queries verified listings scoped to student gender with keyword, distance, and budget filtering (UC006). |
| `viewLandlordPropertiesPortfolio()` | Queries landlord owned accommodations, calculates portfolio metrics, and retrieves pending applications (UC006). |
| `updateRentalListing()` | Authorizes ownership or admin role and updates property attributes, resetting status if rejected (UC007). |
| `archiveRentalListing()` | Authorizes ownership or admin role and toggles listing archived status (archived_at), safely withdrawing or restoring advertisement while preserving all lease and rent records (UC008). |
| `resubmitRentalListing()` | Authorizes landlord ownership, validates utility bill file (max 5120 KB), deletes old document, and resets status to pending (UC009). |
| `viewPendingVerificationQueue()` | Authorizes UPNR Admin and queries pending, verified, and rejected accommodation queues for moderation (UC011). |
| `approveRentalListing()` | Authorizes UPNR Admin, transitions property status to verified, and dispatches notification to landlord (UC011). |
| `rejectRentalListing()` | Authorizes UPNR Admin, validates rejection reason (max 1000), sets status to rejected, notifies landlord, and sends notice chat (UC011). |
| `viewAllPropertiesAudit()` | Authorizes UPNR Admin, searches accommodation inventory by title or address with status filter, and paginates at 12 listings per page (UC012). |
| `viewLandlordsAuditDirectory()` | Authorizes UPNR Admin, searches registered landlords by name, email, or phone with accommodation counts, and paginates at 10 landlords per page (UC012). |

#### 5.2.2.1 createRentalListing()
**Associated Use Case:** UC005 Create Rental Listing  
**Parameter:** `title`, `address`, `monthly_rent`, `distance_km`, `room_count`, `furnishing`, `verification_document`, `property_images`, `latitude`, `longitude`, `gender_preference`, `property_video`, `house_rules`, `deposit_amount`, `bank_name`, `bank_account_number`, `bank_account_holder`, `duitnow_qr`  

**Pseudocode:**  
Landlord  
Start  
    If landlord identity is not verified via e-KYC, redirect to e-KYC page and stop  
    Prefill saved bank details from landlord profile if available  
    Validate property particulars:  
        title (maximum length 255), physical address, monthly_rent (minimum 1), distance_km (minimum 0), room_count (minimum 1), furnishing type  
        verification_document: required ownership proof file (pdf, jpg, jpeg, png) with maximum file size 5120 KB (5 MB)  
        property_images: required array between 1 and 10 photos, each with maximum file size 5120 KB (5 MB)  
        optional video tour (maximum file size 25600 KB / 25 MB), house_rules (maximum length 3000), deposit_amount (minimum 0)  
        bank_name (maximum length 100), bank_account_number (maximum length 50), bank_account_holder (maximum length 150), and DuitNow QR image (maximum file size 3072 KB / 3 MB)  
    Store verification document in secure storage  
    Store primary thumbnail and secondary gallery photos in property image storage  
    If DuitNow QR is uploaded, auto-crop QR code and store image  
    Save new Property listing with status 'pending'  
    Display confirmation message "Rental house submitted successfully for UPNR verification."  
End  

#### 5.2.2.2 viewRentalListingsDirectory()
**Associated Use Case:** UC006 View Rental Listings  
**Parameter:** `search`, `max_budget`, `max_distance`, `furnishing`, `sort`  

**Pseudocode:**  
Student / Public  
Start  
    Initialize listings view filtering for status 'verified'  
    If student is signed in with identified gender:  
        Filter out opposite-gender restricted properties  
        For properties with 'Any / Mixed' preference having active residents, restrict visibility to active resident gender  
    End If  
    If search keyword is provided, filter listings by title or address  
    If max_budget is provided, filter listings by monthly room rent  
    If max_distance is provided, filter listings by distance to campus  
    If furnishing is selected, filter listings by furnishing condition  
    Apply sorting: by nearest distance, lowest rent, available vacancies, or newest  
    Display results with pagination (9 listings per page)  
End  

#### 5.2.2.3 viewLandlordPropertiesPortfolio()
**Associated Use Case:** UC006 View Rental Listings  
**Parameter:** Authenticated landlord session  

**Pseudocode:**  
Landlord  
Start  
    Retrieve listings owned by authenticated landlord, ordered from newest to oldest  
    Calculate portfolio summary: total properties, approved listings, pending listings, rejected listings, and total active tenants  
    Retrieve pending tenancy applications across all owned accommodations  
    Display Landlord Properties Dashboard with listing cards, status badges, and action buttons  
End  

#### 5.2.2.4 updateRentalListing()
**Associated Use Case:** UC007 Update Rental Listing  
**Parameter:** `id`, listing details, updated documents, and media files  

**Pseudocode:**  
Landlord  
Start  
    Retrieve property listing; if not found, stop  
    If current user is not the listing owner and not an administrator, deny access and stop  
    Validate updated listing particulars, media file sizes, and bank account fields  
    If a new verification document is uploaded:  
        Store new file (maximum file size 5120 KB)  
        If listing was 'rejected', reset status to 'pending' and clear rejection reason  
    End If  
    If new photos, video tour, or DuitNow QR are uploaded, store files and update media records  
    Save updated listing particulars  
    Display Landlord Portfolio with confirmation message "Property listing updated successfully."  
End  

#### 5.2.2.5 archiveRentalListing()
**Associated Use Case:** UC008 Archive Listing  
**Parameter:** `id` (Target property ID), `action` ('archive' or 'restore')  

**Pseudocode:**  
Landlord / URHP Admin  
Start  
    Retrieve property listing; if not found, stop  
    If current user is not the listing owner and not an administrator, deny access and stop  
    If action is 'archive':  
        Set property archived_at = current timestamp  
        Preserve all room records, active room_tenants, and monthly_rent_records integrity  
        Display Landlord Portfolio with confirmation message "Property listing archived successfully. Withdrawn from public directory."  
    Else If action is 'restore':  
        Set property archived_at = null  
        Display Landlord Portfolio with confirmation message "Property listing restored successfully to active directory."  
    End If  
End  

#### 5.2.2.6 resubmitRentalListing()
**Associated Use Case:** UC009 Resubmit Rejected Listing  
**Parameter:** `id` (Target property ID), `verification_document` (Proof of ownership file)  

**Pseudocode:**  
Landlord  
Start  
    Retrieve property listing owned by authenticated landlord; if not found, stop  
    Validate verification_document: required file (pdf, jpg, jpeg, png) with maximum file size 5120 KB (5 MB)  
    If old verification document exists in storage, delete it  
    Store newly uploaded document in verification storage  
    Save property listing with new document path and reset status to 'pending'  
    Display message "Listing '{title}' has been re-submitted with new proof of ownership and is now back in the UPNR verification queue."  
End  

#### 5.2.2.7 viewPendingVerificationQueue()
**Associated Use Case:** UC011 Verify Rental Listing  
**Parameter:** Authenticated UPNR Admin session  

**Pseudocode:**  
UPNR Admin  
Start  
    If authenticated user role is not 'admin', deny access and stop  
    Retrieve pending listings with status 'pending'  
    Retrieve verified listings with status 'verified'  
    Retrieve rejected listings with status 'rejected'  
    Display Admin Properties Verification view with Pending, Verified, and Rejected tabs  
End  

#### 5.2.2.8 approveRentalListing()
**Associated Use Case:** UC011 Verify Rental Listing  
**Parameter:** `id` (Target property ID)  

**Pseudocode:**  
UPNR Admin  
Start  
    If authenticated user role is not 'admin', deny access and stop  
    Retrieve property listing; if not found, stop  
    Save property listing with status 'verified'  
    Notify landlord that listing is approved and now live  
    If notification cannot be sent, record failure and continue  
    Display confirmation message "Property '{title}' approved successfully and is now LIVE!"  
End  

#### 5.2.2.9 rejectRentalListing()
**Associated Use Case:** UC011 Verify Rental Listing  
**Parameter:** `id` (Target property ID), `rejection_reason` (Feedback explanation)  

**Pseudocode:**  
UPNR Admin  
Start  
    If authenticated user role is not 'admin', deny access and stop  
    Validate rejection_reason: required text with maximum length 1000 characters  
    Retrieve property listing; if not found, stop  
    Save property listing with status 'rejected' and record rejection_reason  
    Notify landlord that listing was rejected with stated reason; if sending fails, record error and continue  
    Find or open conversation channel with landlord  
    Send official UPNR notice message containing listing title, status 'REJECTED', rejection reason, and re-upload instructions  
    Display confirmation message "Property '{title}' rejected. Reason recorded and sent to landlord's inbox."  
End  

#### 5.2.2.10 viewAllPropertiesAudit()
**Associated Use Case:** UC012 Audit Landlord Directory  
**Parameter:** `search` (Search keyword), `status` (Moderation status filter)  

**Pseudocode:**  
UPNR Admin  
Start  
    If authenticated user role is not 'admin', deny access and stop  
    Initialize accommodation inventory list  
    If status filter is selected, filter by status ('pending', 'verified', or 'rejected')  
    If search keyword is provided, filter by title or address  
    Display results with pagination (12 listings per page)  
End  

#### 5.2.2.11 viewLandlordsAuditDirectory()
**Associated Use Case:** UC012 Audit Landlord Directory  
**Parameter:** `search` (Search keyword)  

**Pseudocode:**  
UPNR Admin  
Start  
    If authenticated user role is not 'admin', deny access and stop  
    Initialize landlord directory list with owned property counts  
    If search keyword is provided, filter by name, email, or phone number  
    Display results with pagination (10 landlords per page)  
End  

---

## 5.3 SDD_CLASS_216 - RentalApplication

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique rental application identifier |
| `room_id` | BIGINT | Foreign key referencing specific accommodation room |
| `student_id` | BIGINT | Foreign key referencing applicant user (student) |
| `check_in_date` | DATE | Requested tenancy lease commencement date |
| `check_out_date` | DATE | Requested tenancy lease expiry / checkout date |
| `is_private` | BOOLEAN | Private single-occupancy room reservation flag (default: false) |
| `message` | TEXT | Optional student introduction or inquiry message to landlord |
| `deposit_amount` | DECIMAL(10,2) | Prescribed security deposit amount in Ringgit Malaysia (default: 0.00) |
| `deposit_status` | VARCHAR(50) | Deposit settlement status (pending, submitted, verified, rejected) |
| `status` | VARCHAR(50) | Application lifecycle state (pending, contract_offered, awaiting_deposit, payment_submitted, approved, rejected) |
| `landlord_notes` | TEXT | Landlord feedback notes, contract remarks, or rejection explanation |
| `created_at` | TIMESTAMP | Application submission timestamp |
| `updated_at` | TIMESTAMP | Record last update timestamp |
| `contract_terms` | TEXT | Full text of tenancy agreement clauses and legal terms |
| `house_rules` | TEXT | Stipulated property rules and resident obligations |
| `deposit_receipt` | VARCHAR(255) | Storage path to uploaded bank transfer receipt document |
| `deposit_paid_at` | TIMESTAMP | Timestamp when student submitted deposit transfer slip |
| `deposit_verified_at` | TIMESTAMP | Timestamp when landlord confirmed receipt of deposit funds |
| `student_agreed_at` | TIMESTAMP | Timestamp of digital agreement signing by student |
| `student_agreed_ip` | VARCHAR(255) | IP address captured at moment of student digital signature |
| `student_signature_name` | VARCHAR(255) | Legal signatory name recorded during agreement acceptance |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `submitTenancyApplication()` | Validates student role, active tenancy restriction, gender policy, and room availability, creating pending application (UC013). |
| `offerTenancyContract()` | Authorizes landlord or admin to issue customized tenancy agreement terms, deposit amount, and bank details (UC014). |
| `approveTenancyApplication()` | Direct landlord approval proxy delegating immediately to deposit verification and room assignment (UC014). |
| `rejectTenancyApplication()` | Landlord rejects pending tenancy application with recorded notes and dispatches notification to student (UC014). |
| `viewTenancyContract()` | Authorizes applicant student, landlord, or admin to inspect generated or executed digital tenancy agreement (UC015). |
| `signDigitalTenancyAgreement()` | Student electronically signs tenancy contract, capturing IP and timestamp, and transitions state to awaiting deposit (UC015). |
| `submitTenancyDepositSlip()` | Student uploads bank transfer receipt slip for security deposit, transitioning status to payment submitted (UC016). |
| `verifyTenancyDeposit()` | Landlord verifies deposit receipt, creates active room tenant record, auto-rejects conflicting applications, and approves tenancy (UC016). |
| `rejectTenancyDeposit()` | Landlord rejects invalid deposit receipt slip with recorded feedback, returning state to awaiting deposit (UC016). |

#### 5.3.2.1 submitTenancyApplication()
**Associated Use Case:** UC013 Submit Tenancy Application  
**Parameter:** `room_id`, `check_in_date`, `term_months`, `is_private`, `message`  

**Pseudocode:**  
Student  
Start  
    If user is not a registered student or administrator, display "Only registered students can apply for rental rooms." and stop  
    If student already has an active room tenancy, display "Active Tenancy Restricted: You are currently an active resident at {property_title}. You cannot submit new applications while your current tenancy contract is active." and stop  
    Retrieve selected room and property details; if not found, stop  
    If property is archived:  
        Display error "Cannot apply: This property listing is currently archived and not accepting new tenancy applications." and stop  
    End If  
    Validate application input:  
        room_id: required valid room  
        check_in_date: required date on or after today  
        term_months: required integer in [6, 12]  
        is_private: optional boolean  
        message: optional text with maximum length 500 characters  
    Derive check_out_date = check_in_date + term_months - 1 day  
    Display computed lease schedule and continuous holiday rent notice: "Rent is payable every month throughout the agreed tenancy, including semester breaks and holidays."  
    Resolve student gender in order: user account gender, lifestyle profile gender, or detection from name  
    If student gender is resolved:  
        If property effective gender preference is 'Female Only' and student is male:  
            If property is locked by residents, display "Unauthorized: This accommodation is currently locked to Female students due to existing female residents." and stop  
            Else, display "Unauthorized: This accommodation is restricted to Female students only." and stop  
        End If  
        If property effective gender preference is 'Male Only' and student is female:  
            If property is locked by residents, display "Unauthorized: This accommodation is currently locked to Male students due to existing male residents." and stop  
            Else, display "Unauthorized: This accommodation is restricted to Male students only." and stop  
        End If  
    End If  
    If student already has an unresolved pending application for this room, display "You already have a pending application for this room." and stop  
    Create new tenancy application with status 'pending' and deposit_status 'pending'  
    Notify landlord of new application; if notification fails, record error and continue  
    Display confirmation message "Your tenancy application has been submitted to the landlord successfully!"  
End  

#### 5.3.2.2 offerTenancyContract()
**Associated Use Case:** UC014 Review Tenancy Application  
**Parameter:** `id`, `deposit_amount`, `house_rules`, `contract_terms`, `bank_name`, `bank_account_number`, `bank_account_holder`, `duitnow_qr`  

**Pseudocode:**  
Landlord  
Start  
    Retrieve tenancy application with room and property; if not found, stop  
    If user is not the listing landlord (derived via application -> room -> property -> landlord) and not an administrator, deny access and stop  
    Validate contract terms:  
        deposit_amount: required numeric (minimum 0)  
        house_rules: optional text (maximum length 3000 characters)  
        contract_terms: optional text (maximum length 10000 characters)  
        bank_name (maximum length 100), bank_account_number (maximum length 50), bank_account_holder (maximum length 150)  
        duitnow_qr: optional image (maximum file size 3072 KB / 3 MB)  
    If landlord bank details or DuitNow QR are provided, update property records  
    Resolve contract terms using provided text or standard tenancy template  
    Save application with deposit_amount, house_rules, contract_terms, status 'contract_offered', and deposit_status 'pending'  
    Notify student of contract offer; if notification fails, record error and continue  
    Display confirmation message "Tenancy contract and deposit terms have been issued to the student successfully!"  
End  

#### 5.3.2.3 approveTenancyApplication()
**Associated Use Case:** UC014 Review Tenancy Application  
**Parameter:** `id` (Target rental application ID)  

**Pseudocode:**  
Landlord  
Start  
    Verify the security deposit and activate the tenancy (see 5.3.2.8)  
End  

#### 5.3.2.4 rejectTenancyApplication()
**Associated Use Case:** UC014 Review Tenancy Application  
**Parameter:** `id` (Target rental application ID), `landlord_notes` (Optional rejection notes)  

**Pseudocode:**  
Landlord  
Start  
    Retrieve tenancy application with room and property; if not found, stop  
    If user is not the listing landlord (derived via application -> room -> property -> landlord) and not an administrator, deny access and stop  
    Resolve rejection reason from notes (default: "Room slot is no longer available.")  
    Save application with status 'rejected' and record landlord_notes  
    Notify student that application was rejected; if notification fails, record error and continue  
    Display confirmation message "Application rejected."  
End  

#### 5.3.2.5 viewTenancyContract()
**Associated Use Case:** UC015 Sign Digital Tenancy Agreement  
**Parameter:** `id` (Target rental application ID)  

**Pseudocode:**  
Student / Landlord / UPNR Admin  
Start  
    Retrieve tenancy application with room, property, and landlord; if not found, stop  
    If user is not the applicant student, listing landlord (derived via application -> room -> property -> landlord), or administrator, deny access and stop  
    Retrieve contract terms or generate standard agreement template  
    Display Tenancy Contract view with terms, rent particulars, deposit schedule, and signatory section  
End  

#### 5.3.2.6 signDigitalTenancyAgreement()
**Associated Use Case:** UC015 Sign Digital Tenancy Agreement  
**Parameter:** `id`, `consent_agreed`, `signature_name`  

**Pseudocode:**  
Student  
Start  
    Retrieve tenancy application; if not found, stop  
    If user is not the applicant student, deny access and stop  
    If application status is not 'contract_offered', display "This agreement cannot be signed at this stage." and stop  
    Validate input: consent_agreed must be accepted; signature_name is optional with maximum length 150 characters  
    Resolve signatory name using provided name or student account name  
    Record signature name, agreement timestamp, and originating IP address  
    Save application with status 'awaiting_deposit' and deposit_status 'pending'  
    Notify landlord that agreement has been signed; if notification fails, record error and continue  
    Redirect to student accommodation page with message "Tenancy Agreement signed successfully! Please transfer the security deposit to complete room reservation."  
End  

#### 5.3.2.7 submitTenancyDepositSlip()
**Associated Use Case:** UC016 Manage Tenancy Deposit  
**Parameter:** `id`, `deposit_receipt` (Bank transfer slip document)  

**Pseudocode:**  
Student  
Start  
    Retrieve tenancy application; if not found, stop  
    If user is not the applicant student, deny access and stop  
    If application status is not 'awaiting_deposit' and not 'contract_offered', display error and stop  
    Validate deposit_receipt: required document (pdf, jpg, jpeg, png) with maximum file size 5120 KB (5 MB)  
    Store receipt file in deposit storage  
    Save application with receipt path, payment timestamp, deposit_status 'submitted', and status 'payment_submitted'  
    Notify landlord of deposit submission; if notification fails, record error and continue  
    Redirect to student accommodation page with message "Deposit payment proof submitted! The landlord will verify and activate your room tenancy."  
End  

#### 5.3.2.8 verifyTenancyDeposit()
**Associated Use Case:** UC016 Manage Tenancy Deposit  
**Parameter:** `id` (Target rental application ID)  

**Pseudocode:**  
Landlord  
Start  
    Retrieve tenancy application with room and property; if not found, stop  
    If user is not the listing landlord (derived via application -> room -> property -> landlord) and not an administrator, deny access and stop  
    Within database transaction:  
        Acquire pessimistic lock on parent property (derived via application -> room -> property_id)  
        If student is already actively assigned to an accommodation, display "This student is already actively assigned to an accommodation." and stop  
        If student is already assigned to another room in this property, display error and stop  
        Lock target room and verify room availability and occupancy:  
            If application is for a private room and the room already has occupants, display "Cannot assign as private room: this room already has active occupants." and stop  
            If application is for a shared room and room has reached full capacity, display "Cannot assign: this room has reached full capacity." and stop  
        Set share_count: full room capacity for private room, or 1 for shared bed  
        Assign student as active resident in room with determined share_count  
        Update student lifestyle profile with assigned property and room  
        If room is reserved as private, mark room as private  
        Save application with deposit_status 'verified', verification timestamp, and status 'approved'  
        If room is now at full capacity or private, automatically reject other pending applications for this room with note "Room has reached maximum capacity."  
        Notify student of approved tenancy; if notification fails, record error and continue  
    End Transaction  
    Display confirmation message "Deposit verified successfully! Student is now actively assigned to the room."  
End  

#### 5.3.2.9 rejectTenancyDeposit()
**Associated Use Case:** UC016 Manage Tenancy Deposit  
**Parameter:** `id` (Target rental application ID), `notes` (Feedback explanation)  

**Pseudocode:**  
Landlord  
Start  
    Retrieve tenancy application with room and property; if not found, stop  
    If user is not the listing landlord (derived via application -> room -> property -> landlord) and not an administrator, deny access and stop  
    Resolve rejection notes (default: "The uploaded receipt was unreadable or funds were not received.")  
    Save application with deposit_status 'rejected', status 'awaiting_deposit', and record notes  
    Notify student that deposit was rejected with stated reason; if notification fails, record error and continue  
    Display message "Deposit slip rejected. The student has been notified to re-upload valid payment proof."  
End  

---

## 5.4 SDD_CLASS_215 - PropertyRoom & RoomTenant

### Class Attributes & Methods
#### 5.4.1.1 PropertyRoom Attributes
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique room identifier |
| `property_id` | BIGINT | Foreign key referencing parent accommodation property |
| `room_name` | VARCHAR(255) | Descriptive room title (e.g. Master Bedroom, Bedroom 2) |
| `capacity` | INTEGER | Maximum tenant bed capacity of the room (default: 2) |
| `is_private` | BOOLEAN | Exclusive single-occupancy reservation flag (default: false) |
| `created_at` | TIMESTAMP | Record creation timestamp |
| `updated_at` | TIMESTAMP | Record last update timestamp |

#### 5.4.1.2 RoomTenant Attributes
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique tenancy assignment record identifier |
| `property_room_id` | BIGINT | Foreign key referencing assigned accommodation room |
| `user_id` | BIGINT | Foreign key referencing residing student user |
| `share_count` | INTEGER | Room share weight units occupied by tenant (1 for shared, capacity for private) |
| `joined_at` | TIMESTAMP | Official room tenancy commencement timestamp (default: CURRENT_TIMESTAMP) |
| `created_at` | TIMESTAMP | Record creation timestamp |
| `updated_at` | TIMESTAMP | Record last update timestamp |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `autoGenerateRooms()` | Authorizes owner or admin and generates default room records based on property room count (UC010). |
| `storeRoom()` | Authorizes owner or admin and adds a custom room with name and capacity (1 to 6) (UC010). |
| `assignTenant()` | Authorizes owner or admin, validates capacity and single-occupancy locks, and assigns student (UC010). |
| `removeTenant()` | Authorizes owner or admin, removes student from tenancy, and resets private room flag if empty (UC010). |

#### 5.4.2.1 autoGenerateRooms()
**Associated Use Case:** UC010 Manage Room Inventory & Vacancies  
**Parameter:** `property` (Target Property model instance)  

**Pseudocode:**  
Landlord  
Start  
    If user is not the listing landlord and not an administrator, deny access and stop  
    If property has no existing rooms:  
        Determine room count: minimum of 1 and property room count specification  
        Generate room records: name first room "Master Bedroom" and subsequent rooms "Bedroom 2", "Bedroom 3", etc.  
        Set each room capacity to 2 persons and private flag to false  
    End If  
    Display confirmation message "Rooms generated successfully according to house specs."  
End  

#### 5.4.2.2 storeRoom()
**Associated Use Case:** UC010 Manage Room Inventory & Vacancies  
**Parameter:** `property` (Target Property model instance), `room_name`, `capacity`  

**Pseudocode:**  
Landlord  
Start  
    If user is not the listing landlord and not an administrator, deny access and stop  
    Validate input: room_name is required (maximum length 100 characters); capacity is required integer between 1 and 6  
    Save new room linked to property with validated name, capacity, and private flag as false  
    Display confirmation message "New room added successfully."  
End  

#### 5.4.2.3 assignTenant()
**Associated Use Case:** UC010 Manage Room Inventory & Vacancies  
**Parameter:** `room`, `user_id` (Student ID), `is_private` (Single-occupancy flag)  

**Pseudocode:**  
Landlord  
Start  
    If user is not the listing landlord and not an administrator, deny access and stop  
    Validate input: user_id must be a registered user  
    If student is already assigned to any room in this house, display "This student is already assigned to a room in this house." and stop  
    If assignment is shared and room occupants count has reached capacity, display "This room has already reached its maximum capacity." and stop  
    If assignment is private and room already has occupants, display "Cannot set as private room because another student is currently occupying it." and stop  
    Set share_count: full room capacity if private, or 1 if shared  
    Assign student to room with determined share_count  
    If assignment is private, update room as private  
    Display confirmation message "Student successfully assigned to {room_name}."  
End  

#### 5.4.2.4 removeTenant()
**Associated Use Case:** UC010 Maintain Room Inventory  
**Parameter:** `tenant` (Target RoomTenant model instance)  

**Pseudocode:**  
Landlord / URHP Admin  
Start  
    If user is not the listing landlord and not an administrator, deny access and stop  
    Retrieve assigned room and tenant record  
    Conclude tenancy by updating tenant status = 'concluded' and concluded_at = current timestamp  
    Preserve all associated monthly_rent_records, billing cycles, and uploaded payment receipts for financial audit integrity  
    Clear student lifestyle profile room assignment (property_room_id = null)  
    If room has no remaining active occupants (where status = 'active'), reset room private flag to false  
    Display confirmation message "Student tenancy concluded successfully. Rent ledger records and receipts preserved."  
End
---

## 5.5 SDD_CLASS_208 - StudentAccommodation

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `myTenancy` | RoomTenant | Active tenancy record associated with the authenticated student |
| `property` | Property | Accommodation property entity where the student resides |
| `myRoom` | PropertyRoom | Specific room assigned to the student |
| `housemates` | Collection | List of co-tenants residing in the same property |
| `financials` | Array | Calculated rent share breakdown, total property rent, and bed share units |
| `myApplications` | Collection | History of tenancy applications submitted by student |
| `currentRentRecord` | MonthlyRentRecord | Rent settlement status record for the current billing month |
| `rentHistory` | Collection | Chronological history of monthly rent payment records |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `viewAccommodationStatus()` | Coordinates active tenancy, dynamic rent share calculations, housemate list, rent ledger, and application history (UC017). |

#### 5.5.2.1 viewAccommodationStatus()
**Associated Use Case:** UC017 View Student Accommodation & Housemates  
**Parameter:** Authenticated student session  

**Pseudocode:**  
Student  
Start  
    Retrieve authenticated student ID  
    Retrieve active tenancy record for the student  
    Retrieve all submitted rental applications for the student  
    If active tenancy exists:  
        Retrieve assigned room and parent property details  
        Calculate total property shares by summing share counts across all residing tenants in the property  
        Identify housemates: collect all other active tenants residing in the property  
        Calculate dynamic rent share: divide property monthly rent by total shares (rounded), and multiply by student share count  
        Retrieve rent payment records for current billing month and full billing history  
        Display My Accommodation view showing property details, assigned room, bed share count, calculated monthly rent, housemate list, and payment history  
    Else:  
        Display empty tenancy state displaying submitted rental applications with status badges and options to browse available listings  
    End If  
End  

---

## 5.6 SDD_CLASS_220 - MonthlyRentRecord

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique primary key identifying the monthly rent record |
| `room_tenant_id` | BIGINT | Foreign key referencing the active tenancy lease assignment |
| `billing_month` | VARCHAR(7) | Billing cycle month formatted as YYYY-MM (e.g., 2026-11) |
| `amount` | DECIMAL(10,2) | Rental charge amount due for the specified billing cycle |
| `status` | VARCHAR(255) | Payment settlement status (`pending`, `paid`, `unpaid`) |
| `payment_method` | VARCHAR(255) | Mode of payment settlement (e.g., Online Transfer, Cash) |
| `receipt_slip` | VARCHAR(255) | Storage path to uploaded bank transfer receipt document |
| `student_notes` | TEXT | Optional transaction remarks or memo submitted by student |
| `landlord_notes` | TEXT | Landlord remarks, verification notes, or rejection feedback |
| `submitted_at` | TIMESTAMP | Timestamp when student uploaded payment receipt slip |
| `verified_at` | TIMESTAMP | Timestamp when landlord or admin verified payment |
| `created_at` | TIMESTAMP | Timestamp of record creation |
| `updated_at` | TIMESTAMP | Timestamp of last record update |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `submitRentPaymentSlip()` | Student uploads bank transfer slip for monthly rent, transitioning status to pending and alerting landlord (UC018). |
| `confirmPaymentVerification()` | Landlord or admin verifies transfer receipt slip, transitions status to paid, and dispatches confirmation to student (UC019). |
| `manualMarkPaymentAsPaid()` | Landlord or admin manually marks rent as paid without requiring slip upload for offline/direct cash settlements (UC019). |
| `revertPaymentToUnpaid()` | Landlord or admin resets rent status to unpaid for dispute resolution or rejected transactions (UC019). |
| `rejectRentPaymentSlip()` | Landlord or admin rejects invalid payment receipt with feedback notes, notifying student to re-upload (UC019). |

#### 5.6.2.1 submitRentPaymentSlip()
**Associated Use Case:** UC018 Submit Monthly Rental Payment Slip  
**Parameter:** `room_tenant_id`, `billing_month`, `amount`, `receipt_slip`, `student_notes`, optional `payment_method`  

**Pseudocode:**  
Student  
Start  
    Validate input: room_tenant_id (must be valid tenancy), billing_month (format YYYY-MM), amount (minimum 1), optional payment_method (maximum length 50, defaults to 'Online Transfer'), receipt_slip (required document of type pdf, jpg, jpeg, png, or webp, maximum file size 5120 KB), and optional student_notes (maximum length 500 characters)  
    Retrieve tenancy record; if not found, stop  
    If student does not own this tenancy, display "Unauthorized: You can only submit payment slips for your own tenancy." and stop  
    Store uploaded transfer receipt document in rent receipts storage  
    If a payment record already exists for this tenancy and billing month, replace it with the new submission; otherwise create a new record, setting status to 'pending', payment_method, receipt path, student_notes, and submission timestamp to current time  
    Notify landlord that payment slip has been submitted; if notification fails, record error and continue  
    Display confirmation message "Payment receipt slip for {billing_month} submitted successfully! Your landlord has been notified for verification."  
End  

#### 5.6.2.2 confirmPaymentVerification()
**Associated Use Case:** UC019 Manage Monthly Rent Payment Ledger  
**Parameter:** `id` (Target monthly rent record ID), `landlord_notes`  

**Pseudocode:**  
Landlord / UPNR Admin  
Start  
    Retrieve monthly rent record; if not found, stop  
    If user is not the property landlord and not an administrator, display "Unauthorized action: You do not own this property." and stop  
    Save monthly rent record with status 'paid' and set verification timestamp to current time  
    Notify student that payment has been verified; if notification fails, record error and continue  
    Display confirmation message "Rent payment for {billing_month} has been verified and marked as PAID."  
End  

#### 5.6.2.3 manualMarkPaymentAsPaid()
**Associated Use Case:** UC019 Manage Monthly Rent Payment Ledger  
**Parameter:** `room_tenant_id`, `billing_month`, `amount`, `landlord_notes`  

**Pseudocode:**  
Landlord / UPNR Admin  
Start  
    Validate input: room_tenant_id (must be valid tenancy), billing_month (format YYYY-MM), amount (minimum 1), and optional landlord_notes (maximum length 500 characters)  
    Retrieve tenancy record; if not found, stop  
    If user is not the property landlord and not an administrator, display "Unauthorized action: You do not own this property." and stop  
    Save monthly rent record with room_tenant_id, billing_month, amount, status 'paid', payment_method 'Direct Bank Transfer / Cash', set verification timestamp to current time, and record landlord notes  
    Notify student that payment has been verified; if notification fails, record error and continue  
    Display confirmation message "Tenant marked as PAID for {billing_month} successfully."  
End  

#### 5.6.2.4 revertPaymentToUnpaid()
**Associated Use Case:** UC019 Manage Monthly Rent Payment Ledger  
**Parameter:** `id` (Target monthly rent record ID)  

**Pseudocode:**  
Landlord / UPNR Admin  
Start  
    Retrieve monthly rent record; if not found, stop  
    If user is not the property landlord and not an administrator, display "Unauthorized action: You do not own this property." and stop  
    Save monthly rent record with status 'unpaid' and clear verification timestamp  
    Display message "Rent status for {billing_month} has been reset to UNPAID."  
End  

#### 5.6.2.5 rejectRentPaymentSlip()
**Associated Use Case:** UC019 Manage Monthly Rent Payment Ledger  
**Parameter:** `id` (Target monthly rent record ID), `rejection_reason`  

**Pseudocode:**  
Landlord / UPNR Admin  
Start  
    Validate input: rejection_reason is required text with maximum length 500 characters  
    Retrieve monthly rent record; if not found, stop  
    If user is not the property landlord and not an administrator, display "Unauthorized action: You do not own this property." and stop  
    Save monthly rent record with status 'unpaid', clear verification timestamp, and save rejection reason in landlord_notes  
    Notify student that payment slip was rejected with stated reason; if notification fails, record error and continue  
    Display message "Payment slip rejected and student has been notified."  
End  

---

## 5.7 SDD_CLASS_221 - LifestyleProfile

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique primary key identifying the lifestyle compatibility profile |
| `user_id` | BIGINT | Foreign key referencing the student user account |
| `gender` | VARCHAR(255) | Biological gender (`Male`, `Female`) enforcing strict institutional isolation |
| `course_code` | VARCHAR(255) | UiTM academic programme code (e.g., CS266) |
| `part_number` | INTEGER | Current academic semester part (1 to 10) |
| `target_unit` | VARCHAR(255) | Preferred accommodation name or residential area |
| `roommates_needed` | INTEGER | Target number of housemates sought by student (1 to 10) |
| `sleeping_routine` | VARCHAR(255) | Sleep schedule habit (`early_bird` before 12 AM, `night_owl` after 12 AM) |
| `cleanliness_level` | VARCHAR(255) | Living space hygiene standard (`strict`, `moderate`) |
| `smoking_vaping` | VARCHAR(255) | Tobacco and vape tolerance policy (`strictly_no`, `yes`) |
| `guest_policy` | VARCHAR(255) | Visitor policy (`same_gender`, `no_guests`) |
| `study_environment` | VARCHAR(255) | Preferred study atmosphere (`silent`, `moderate`) |
| `transport_mode` | VARCHAR(255) | Daily transit mode (`own_transport`, `need_carpool`) |
| `cooking_habit` | VARCHAR(255) | Kitchen usage preference (`frequent`, `light_dining_out`) |
| `ac_usage` | VARCHAR(255) | Air conditioning electricity usage (`aircond_shared`, `fan_minimal`) |
| `weight_sleeping` | SMALLINT | Importance weight for sleep schedule (1=Low, 2=Medium, 3=High) |
| `weight_cleanliness` | SMALLINT | Importance weight for hygiene standard (1=Low, 2=Medium, 3=High) |
| `weight_smoking` | SMALLINT | Importance weight for smoke-free policy (1=Low, 2=Medium, 3=High) |
| `weight_guest` | SMALLINT | Importance weight for visitor policy (1=Low, 2=Medium, 3=High) |
| `weight_study` | SMALLINT | Importance weight for study atmosphere (1=Low, 2=Medium, 3=High) |
| `weight_transport` | SMALLINT | Importance weight for commute coordination (1=Low, 2=Medium, 3=High) |
| `weight_cooking` | SMALLINT | Importance weight for kitchen preferences (1=Low, 2=Medium, 3=High) |
| `weight_ac` | SMALLINT | Importance weight for air conditioning utility split (1=Low, 2=Medium, 3=High) |
| `property_id` | BIGINT | Optional foreign key linking current residence if student is a host |
| `property_room_id` | BIGINT | Optional foreign key linking assigned room if student is a host |
| `created_at` | TIMESTAMP | Profile creation timestamp |
| `updated_at` | TIMESTAMP | Last profile update timestamp |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `viewMatchBoard()` | Renders compatibility match board in Host or Searcher mode with strict same-gender isolation (UC022). |
| `updateLifestyleProfile()` | Validates and saves student lifestyle habits, academic particulars, and 8 priority weights (UC020, UC021). |
| `calculateCompatibilityScores()` | Computes dynamic weighted compatibility percentage score across 8 habit dimensions (UC022). |

#### 5.7.2.1 viewMatchBoard()
**Associated Use Case:** UC022 View Compatible Housemates  
**Parameter:** Authenticated student session  

**Pseudocode:**  
Student  
Start  
    Retrieve authenticated student lifestyle profile and verified accommodation listings  
    Retrieve student biological gender from account record  
    Determine roommate matching mode:  
        If student occupies an active room that is private or at full capacity:  
            Display full capacity notice that room has no available vacancies  
        Else if student occupies a shared room with available vacancies:  
            Operate in Host Mode: find prospective searchers who do not have an active room tenancy  
            Filter candidates strictly matching student biological gender  
            Calculate weighted compatibility scores for candidates and rank in descending order  
            Display candidate cards with compatibility percentages and profile details  
        Else:  
            Operate in Searcher Mode: find host students occupying shared rooms with available vacancies  
            Filter candidates strictly matching student biological gender  
            Calculate weighted compatibility scores for candidates and rank in descending order  
            Display host candidate cards with compatibility percentages, room vacancy counts, and accommodation details  
    End If  
End  

#### 5.7.2.2 updateLifestyleProfile()
**Associated Use Case:** UC020 Set Lifestyle Preferences, UC021 Update Lifestyle Priority Weights  
**Parameter:** `course_code`, `part_number`, `roommates_needed`, `target_unit`, 8 habit fields, 8 weight fields  

**Pseudocode:**  
Student  
Start  
    Validate input particulars:  
        course_code (maximum length 20), part_number (integer between 1 and 10), roommates_needed (integer between 1 and 10), target_unit (maximum length 255)  
        8 lifestyle habits: sleeping_routine, cleanliness_level, smoking_vaping, guest_policy, study_environment, transport_mode, cooking_habit, and ac_usage  
        8 priority weights (weight_sleeping, weight_cleanliness, weight_smoking, weight_study, weight_ac, weight_guest, weight_cooking, weight_transport): integer between 1 and 3 (default: 2)  
    Enforce verified institutional gender from student account record  
    If student occupies an active room tenancy, link property and room IDs; otherwise clear property links  
    Save lifestyle profile with validated habits, course details, and priority weights  
    Redirect to housemate matching board with message "Your lifestyle profile and matching criteria have been successfully updated."  
End  

> Note: UC020 and UC021 share one controller entry point. Route housemates.store maps to LifestyleProfileController::storeOrUpdate(), which calls store(). One submission saves profile habits and gender enforcement (UC020) and the 8 priority weights (UC021, in:1,2,3, default 2), and returns the same success message.  

#### 5.7.2.3 calculateCompatibilityScores()
**Associated Use Case:** UC022 View Compatible Housemates  
**Parameter:** Candidate profile collection, authenticated student profile  

**Pseudocode:**  
System  
Start  
    If student profile is missing, return candidate list without scores  
    Retrieve 8 priority weights from student profile (1 = Low, 2 = Medium, 3 = High; default: 2)  
    Normalize weights by dividing each priority by the sum of all 8 priorities  
    For each candidate profile:  
        Evaluate habit matches:  
            Check exact match for sleeping_routine, cleanliness_level, smoking_vaping, study_environment, ac_usage, guest_policy, and cooking_habit  
            Check transport_mode match (matched if either student has personal transport)  
        Multiply each match outcome (1 for match, 0 for conflict) by its normalized weight  
        Sum weighted score components and convert to percentage (multiply by 100 and round to integer)  
        Assign compatibility percentage score and detailed dimension breakdown to candidate  
    End For  
    Return candidate list sorted by compatibility score in descending order  
End  

---

## 5.8 SDD_CLASS_222 - Conversation & Message

### Class Attributes & Methods
#### 5.8.1.1 Conversation Attributes
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique primary key identifying the messaging conversation thread |
| `sender_id` | BIGINT | Foreign key referencing the initiating participant user |
| `receiver_id` | BIGINT | Foreign key referencing the recipient participant user |
| `created_at` | TIMESTAMP | Conversation creation timestamp |
| `updated_at` | TIMESTAMP | Timestamp of latest message activity in conversation |

#### 5.8.1.2 Message Attributes
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT | Unique primary key identifying the chat message |
| `conversation_id` | BIGINT | Foreign key referencing parent conversation thread |
| `user_id` | BIGINT | Foreign key referencing the sender user |
| `body` | TEXT | Message text payload (maximum 1000 characters) or structured inquiry card |
| `is_read` | BOOLEAN | Boolean flag indicating read status by recipient (default: false) |
| `created_at` | TIMESTAMP | Timestamp when message was transmitted |
| `updated_at` | TIMESTAMP | Timestamp of message record update |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `viewChatInbox()` | Renders conversation list, active thread, incoming message read sync, and inquiry context cards (UC023). |
| `startOrOpenConversation()` | Locates existing chat or initiates new conversation channel between users without premature insertion (UC023). |
| `sendMessage()` | Validates text payload (max 1000), stores inquiry reference card, creates message, and dispatches notification (UC023). |

#### 5.8.2.1 viewChatInbox()
**Associated Use Case:** UC023 Send In-App Message  
**Parameter:** `conversationId` (Optional target conversation ID), inquiry parameters  

**Pseudocode:**  
Student / Landlord / UPNR Admin  
Start  
    Retrieve authenticated user ID  
    Retrieve all conversations involving the user as sender or recipient, ordered by latest activity  
    If specific conversation is selected:  
        Verify user is a participant; if unauthorized, stop  
        Mark all incoming unread messages in this conversation as read  
        Resolve chat partner profile, tenancy details, and compatibility match score  
        If inquiry parameters are present, format inquiry summary card  
        Display chat view with conversation thread, partner details, and messaging input form  
    Else if conversations exist:  
        Open first conversation in the list  
    Else:  
        Display empty inbox view indicating no active conversations  
    End If  
End  

#### 5.8.2.2 startOrOpenConversation()
**Associated Use Case:** UC023 Send In-App Message  
**Parameter:** `receiverId` (Target recipient user ID), optional inquiry query parameters  

**Pseudocode:**  
Student / Landlord / UPNR Admin  
Start  
    Retrieve authenticated user ID and recipient user ID  
    If recipient ID equals authenticated user ID, display "You cannot start a chat with yourself." and stop  
    Find existing conversation between both participants  
    If no conversation exists, create new conversation linking sender and recipient  
    Redirect to chat room with conversation ID and optional inquiry reference parameters without inserting messages yet  
End  

#### 5.8.2.3 sendMessage()
**Associated Use Case:** UC023 Send In-App Message  
**Parameter:** `conversationId`, `body`, `inquiry_context`  

**Pseudocode:**  
Student / Landlord / UPNR Admin  
Start  
    Validate input: body is required text with maximum length 1000 characters; inquiry_context is optional text  
    Retrieve conversation; if user is not a participant, stop  
    If inquiry_context is provided, create an initial inquiry card message  
    Create user message with validated body  
    Update conversation activity timestamp  
    Identify message recipient  
    If inquiry context relates to housemates, notify recipient of housemate request; else notify recipient of new message  
    If notification fails, record error and continue  
    Redirect to conversation thread displaying the newly sent message  
End  

---

## 5.9 SDD_CLASS_223 - Notification

### Class Attributes & Methods
| Attribute Name | Attribute Type | Description |
| :--- | :--- | :--- |
| `id` | UUID | Unique universally unique identifier for the notification record |
| `type` | VARCHAR(255) | Fully qualified notification event class name |
| `notifiable_type` | VARCHAR(255) | Entity class receiving the notification (`App\Models\User`) |
| `notifiable_id` | BIGINT | Foreign key referencing recipient user account |
| `data` | TEXT | Encoded notification payload containing title, message snippet, and action URL |
| `read_at` | TIMESTAMP | Timestamp when notification was viewed by recipient |
| `created_at` | TIMESTAMP | Timestamp of notification dispatch |
| `updated_at` | TIMESTAMP | Timestamp of notification update |

### Project Notification Classes
| Notification Class | Associated Use Case | Target Actor | Event Description & Purpose |
| :--- | :--- | :--- | :--- |
| `LandlordVerificationOtpNotification` | UC001 | Landlord | Dispatches 6-digit email OTP for registration verification. |
| `PropertyVerificationNotification` | UC011 | Landlord | Notifies moderation outcome (verified or rejected with stated reason). |
| `RoomApplicationNotification` | UC013, UC014, UC015, UC016 | Student & Landlord | Alerts application milestones (submitted, contract offered, signed, deposit verified). |
| `RentPaymentNotification` | UC018, UC019 | Landlord & Student | Alerts rent receipt submission, verification confirmation, or rejection. |
| `NewMessageReceivedNotification` | UC023 | Recipient | Alerts incoming instant message with preview and direct chat link. |
| `HousemateRequestNotification` | UC023 | Student | Alerts housemate inquiry with compatibility match score and profile link. |

### Method Description
| Method Name | Description |
| :--- | :--- |
| `markNotificationAsRead()` | Marks a single notification as read and redirects user to target action URL (UC024). |
| `markAllNotificationsAsRead()` | Marks all unread alerts as read for the authenticated user (UC024). |
| `viewNotificationPreferences()` | Renders user notification preference toggles for email and in-app channels (UC024). |
| `updateNotificationPreferences()` | Validates and updates user channel notification preference flags in database (UC024). |

#### 5.9.2.1 markNotificationAsRead()
**Associated Use Case:** UC024 Manage In-App Notifications  
**Parameter:** `id` (Target notification UUID)  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Retrieve authenticated user  
    Retrieve notification by ID belonging to user; if not found, stop  
    Mark notification as read by setting read timestamp to current time  
    Retrieve action destination URL from notification data (fallback: dashboard)  
    Redirect user to the action destination URL  
End  

#### 5.9.2.2 markAllNotificationsAsRead()
**Associated Use Case:** UC024 Manage In-App Notifications  
**Parameter:** Authenticated user session  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Retrieve authenticated user  
    Mark all unread notifications belonging to user as read  
    Display confirmation message "All notifications marked as read."  
End  

#### 5.9.2.3 viewNotificationPreferences()
**Associated Use Case:** UC024 Manage In-App Notifications  
**Parameter:** Authenticated user session  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Retrieve authenticated user account and saved notification preferences  
    Display Notification Preferences view with alert toggle options for chat messages, reminders, applications, housemate matches, and verifications  
End  

#### 5.9.2.4 updateNotificationPreferences()
**Associated Use Case:** UC024 Manage In-App Notifications  
**Parameter:** `preferences` (Array of preference toggles)  

**Pseudocode:**  
All authenticated actors (Student, Landlord, Admin)  
Start  
    Retrieve authenticated user  
    Define recognized alert preference keys: chat message, chat reminder, rental application, application status, housemate request, housemate match, property verification, and announcements  
    Retrieve submitted preferences and map toggle states (enabled or disabled) for each key  
    Save updated notification preferences on user profile  
    Display confirmation message "Notification preferences saved successfully!"  
End

---
