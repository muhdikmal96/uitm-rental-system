import os

def generate_diagrams_mermaid():
    content = """# Appendix A – Requirement Models (Mermaid.js & PlantUML Specification)

## Complete Architectural and Behavioral Models for Rental Accommodation and Housemate Matching System for UiTM Jasin (`uitm-rental-system`)

This document contains the complete collection of UML and behavioral models required by the UiTM CS266 Faculty SRS Guidelines (Appendix A). All diagrams are specified in clean, standardized **PlantUML** and **Mermaid.js** syntax and are fully compatible with **Draw.io** (`Arrange` -> `Insert` -> `Advanced` -> `PlantUML` or `Mermaid`).

---

# Table of Contents
1. [Master Use Case Diagram (Draw.io Specifications)](#1-master-use-case-diagram-drawio-specifications)
   - [1.1 PlantUML Specification (Native Draw.io Format)](#11-plantuml-specification-native-drawio-format)
   - [1.2 Mermaid.js Specification (Native Draw.io Format)](#12-mermaidjs-specification-native-drawio-format)
2. [Section 1: Business Activity Diagrams (Swimlane Format: Actor vs System)](#section-1-business-activity-diagrams-swimlane-format)
   - [UCD001: Register Account](#ucd001-register-account)
   - [UCD002: View Profile](#ucd002-view-profile)
   - [UCD003: Update Profile](#ucd003-update-profile)
   - [UCD004: Verify Landlord Identity](#ucd004-verify-landlord-identity)
   - [UCD005: Create Listing](#ucd005-create-listing)
   - [UCD006: View Listings](#ucd006-view-listings)
   - [UCD007: Update Listing](#ucd007-update-listing)
   - [UCD008: Archive Listing](#ucd008-archive-listing)
   - [UCD009: Resubmit Listing](#ucd009-resubmit-listing)
   - [UCD010: Maintain Room Inventory](#ucd010-maintain-room-inventory)
   - [UCD011: Verify Listing](#ucd011-verify-listing)
   - [UCD012: Manage Landlord Accounts](#ucd012-manage-landlord-accounts)
   - [UCD013: Submit Tenancy Application](#ucd013-submit-tenancy-application)
   - [UCD014: Review Tenancy Application](#ucd014-review-tenancy-application)
   - [UCD015: Accept Tenancy Agreement](#ucd015-accept-tenancy-agreement)
   - [UCD016: Verify Deposit](#ucd016-verify-deposit)
   - [UCD017: View Accommodation Details](#ucd017-view-accommodation-details)
   - [UCD018: Submit Rent Receipt](#ucd018-submit-rent-receipt)
   - [UCD019: Manage Rent Ledger](#ucd019-manage-rent-ledger)
   - [UCD020: Set Lifestyle Preferences](#ucd020-set-lifestyle-preferences)
   - [UCD021: Update Matching Priorities](#ucd021-update-matching-priorities)
   - [UCD022: View Compatible Housemates](#ucd022-view-compatible-housemates)
   - [UCD023: Send Message](#ucd023-send-message)
   - [UCD024: Manage Notifications](#ucd024-manage-notifications)
   - [UCD025: Send Verification Code](#ucd025-send-verification-code)
   - [UCD026: Submit Deposit Receipt](#ucd026-submit-deposit-receipt)
3. [Section 2: Class Diagram (Domain Model & Controllers)](#section-2-class-diagram-domain-model--controllers)
4. [Section 3: System Sequence Diagrams (SSD)](#section-3-system-sequence-diagrams-ssd)
   - [SSD001 through SSD026](#ssd001-register-account)

---

# 1. Master Use Case Diagram (Draw.io Specifications)

## 1.1 PlantUML Specification (Native Draw.io Format)

To render in Draw.io:
1. Open Draw.io $\\rightarrow$ Click **Arrange** $\\rightarrow$ **Insert** $\\rightarrow$ **Advanced** $\\rightarrow$ **PlantUML...**
2. Paste the snippet below and click **Insert**.

```plantuml
@startuml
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
  usecase "UC002: View Profile" as UC002
  usecase "UC003: Update Profile" as UC003
  usecase "UC004: Verify Landlord Identity" as UC004
  usecase "UC005: Create Listing" as UC005
  usecase "UC006: View Listings" as UC006
  usecase "UC007: Update Listing" as UC007
  usecase "UC008: Archive Listing" as UC008
  usecase "UC009: Resubmit Listing" as UC009
  usecase "UC010: Maintain Room Inventory" as UC010
  usecase "UC011: Verify Listing" as UC011
  usecase "UC012: Manage Landlord Accounts" as UC012
  usecase "UC013: Submit Tenancy Application" as UC013
  usecase "UC014: Review Tenancy Application" as UC014
  usecase "UC015: Accept Tenancy Agreement" as UC015
  usecase "UC016: Verify Deposit" as UC016
  usecase "UC017: View Accommodation Details" as UC017
  usecase "UC018: Submit Rent Receipt" as UC018
  usecase "UC019: Manage Rent Ledger" as UC019
  usecase "UC020: Set Lifestyle Preferences" as UC020
  usecase "UC021: Update Matching Priorities" as UC021
  usecase "UC022: View Compatible Housemates" as UC022
  usecase "UC023: Send Message" as UC023
  usecase "UC024: Manage Notifications" as UC024
  usecase "UC025: Send Verification Code" as UC025
  usecase "UC026: Submit Deposit Receipt" as UC026
}

' Supporting Included Use Case
UC001 ..> UC025 : <<include>>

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
UC017 <-- Student
UC018 <-- Student
UC020 <-- Student
UC021 <-- Student
UC022 <-- Student
UC023 <-- Student
UC024 <-- Student
UC026 <-- Student
@enduml
```

---

## 1.2 Mermaid.js Specification (Native Draw.io Format)

To render in Draw.io:
1. Open Draw.io $\\rightarrow$ Click **Arrange** $\\rightarrow$ **Insert** $\\rightarrow$ **Advanced** $\\rightarrow$ **Mermaid...**
2. Paste the snippet below and click **Insert**.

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
        UC002(["UC002: View Profile"])
        UC003(["UC003: Update Profile"])
        UC004(["UC004: Verify Landlord Identity"])
        UC005(["UC005: Create Listing"])
        UC006(["UC006: View Listings"])
        UC007(["UC007: Update Listing"])
        UC008(["UC008: Archive Listing"])
        UC009(["UC009: Resubmit Listing"])
        UC010(["UC010: Maintain Room Inventory"])
        UC011(["UC011: Verify Listing"])
        UC012(["UC012: Manage Landlord Accounts"])
        UC013(["UC013: Submit Tenancy Application"])
        UC014(["UC014: Review Tenancy Application"])
        UC015(["UC015: Accept Tenancy Agreement"])
        UC016(["UC016: Verify Deposit"])
        UC017(["UC017: View Accommodation Details"])
        UC018(["UC018: Submit Rent Receipt"])
        UC019(["UC019: Manage Rent Ledger"])
        UC020(["UC020: Set Lifestyle Preferences"])
        UC021(["UC021: Update Matching Priorities"])
        UC022(["UC022: View Compatible Housemates"])
        UC023(["UC023: Send Message"])
        UC024(["UC024: Manage Notifications"])
        UC025(["UC025: Send Verification Code"])
        UC026(["UC026: Submit Deposit Receipt"])
    end

    %% Right Primary Actor
    subgraph RightActors [" "]
        direction TB
        Student["fa:fa-user-graduate Student"]
    end

    %% Supporting Included Use Case
    UC001 -.->|"<<include>>"| UC025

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
    UC017 --- Student
    UC018 --- Student
    UC020 --- Student
    UC021 --- Student
    UC022 --- Student
    UC023 --- Student
    UC024 --- Student
    UC026 --- Student
```

---

# Section 1: Business Activity Diagrams (Swimlane Format)

### UCD001: Register Account

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord"]
        A_Start([Start]) --> A_SelectType{"Registration Channel"}
        A_SelectType -->|Student (Google OAuth)| A_GoogleAuth["Click 'Continue with UiTM Google'"]
        A_SelectType -->|Landlord (Credentials)| A_FillForm["Fill Registration Form (Name, Email, Phone, Password)"]
        A_FillForm --> A_SubmitCreds["Click 'Register as Landlord'"]
        A_EnterOtp["Enter 6-Digit Email Verification Code"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_OAuth["Verify Google OAuth Token & Institutional Domain (@student.uitm.edu.my)"]
        S_Extract["Extract Student ID & Patronmyic Gender Classification"]
        S_CreateStudent["Create Student Account in users Table"]
        S_ValCreds{"Validate Input Fields & Unique Email"}
        S_TriggerOtp["Invoke UC025 Send Verification Code (Generate OTP & Dispatch Email)"]
        S_VerifyOtp{"Verify OTP Match & Expiry (10 mins)"}
        S_CreateLandlord["Create Landlord Account in users Table (Status: Pending e-KYC)"]
        S_Redirect["Issue Session & Redirect to Role Dashboard"]
    end

    A_GoogleAuth --> S_OAuth
    S_OAuth --> S_Extract
    S_Extract --> S_CreateStudent
    S_CreateStudent --> S_Redirect
    A_SubmitCreds --> S_ValCreds
    S_ValCreds -->|Valid| S_TriggerOtp
    S_TriggerOtp --> A_EnterOtp
    A_EnterOtp --> S_VerifyOtp
    S_VerifyOtp -->|Valid| S_CreateLandlord
    S_CreateLandlord --> S_Redirect
    S_Redirect --> EndNode([Account Registered])
```

---

### UCD002: View Profile

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_NavProfile["Click Profile Avatar / Navigate to /profile"]
        A_View["Inspect Account Information, Roles, Verification Badges"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Auth["Authenticate Active Session"]
        S_Fetch["Retrieve User Record, Roles, Verification Status, and Lifestyle Details"]
        S_Render["Render Profile Overview Screen"]
    end

    A_NavProfile --> S_Auth
    S_Auth --> S_Fetch
    S_Fetch --> S_Render
    S_Render --> A_View
    A_View --> EndNode([Profile Viewed])
```

---

### UCD003: Update Profile

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_EditFields["Update Name, Phone Number, Password, or Upload Avatar"]
        A_EditFields --> A_Save["Click 'Save Changes'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Form Inputs, Password Security & Avatar Image"]
        S_Update["Update User Record in Database"]
        S_StoreFile["Store Avatar Image in Storage Disk & Update Path"]
        S_Flash["Display Success Notification Banner"]
    end

    A_Save --> S_Validate
    S_Validate -->|Valid| S_Update
    S_Update --> S_StoreFile
    S_StoreFile --> S_Flash
    S_Flash --> EndNode([Profile Updated])
```

---

### UCD004: Verify Landlord Identity

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_NavEkyc["Navigate to e-KYC Verification Page"]
        A_NavEkyc --> A_InputMyKad["Input Legal Name & MyKad Number"]
        A_InputMyKad --> A_UploadDocs["Upload Front MyKad Photo & Live Selfie"]
        A_UploadDocs --> A_SubmitEkyc["Submit Identity Verification Package"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ValidateDocs["Validate File Dimensions, MIME Types & MyKad Format"]
        S_StoreSecure["Store Identity Assets in Encrypted Private Storage"]
        S_Audit["Perform Biometric Face Matching & OCR Verification"]
        S_UpdateStatus["Update is_identity_verified=true & Record Score in users Table"]
        S_Notify["Dispatch Verification Confirmation Alert"]
    end

    A_SubmitEkyc --> S_ValidateDocs
    S_ValidateDocs --> S_StoreSecure
    S_StoreSecure --> S_Audit
    S_Audit --> S_UpdateStatus
    S_UpdateStatus --> S_Notify
    S_Notify --> EndNode([Identity Verified])
```

---

### UCD005: Create Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_NavCreate["Navigate to Landlord Listings -> Create Listing"]
        A_NavCreate --> A_FillForm["Enter Title, Rent, Address, Coordinates, Furnishing, Deposit Info"]
        A_FillForm --> A_UploadImages["Upload High-Resolution Property Photos"]
        A_UploadImages --> A_SubmitListing["Click 'Submit Listing for Verification'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckEkyc{"Is Landlord Identity Verified?"}
        S_ValInput["Validate Form Schema, Image Constraints & Coordinates"]
        S_Persist["Create Property Record in properties Table (Status: Pending)"]
        S_StoreMedia["Process and Store Property Images in Storage"]
        S_NotifyAdmin["Dispatch Moderation Notification to URHP Admin"]
        S_Confirm["Display Submission Confirmation Banner"]
    end

    A_SubmitListing --> S_CheckEkyc
    S_CheckEkyc -->|Yes| S_ValInput
    S_CheckEkyc -->|No| S_Confirm
    S_ValInput --> S_Persist
    S_Persist --> S_StoreMedia
    S_StoreMedia --> S_NotifyAdmin
    S_NotifyAdmin --> S_Confirm
    S_Confirm --> EndNode([Listing Submitted])
```

---

### UCD006: View Listings

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_Browse["Navigate to Accommodation Directory"]
        A_Browse --> A_ApplyFilter["Filter by Price Range, Distance, Gender Preference, Furnishing"]
        A_ApplyFilter --> A_Inspect["Click Property Card to Open Detailed Modal"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Query["Query properties Table (Status: Approved, archived_at: null)"]
        S_ApplyCriteria["Apply Distance Geo-Queries, Budget Bounds, & Gender Scopes"]
        S_Render["Render Responsive Listings Grid with Pagination"]
        S_ModalData["Retrieve Full Property Attributes, Room Inventory & Landlord Profile"]
    end

    A_Browse --> S_Query
    A_ApplyFilter --> S_ApplyCriteria
    S_ApplyCriteria --> S_Render
    S_Render --> A_Inspect
    A_Inspect --> S_ModalData
    S_ModalData --> EndNode([Listing Details Inspected])
```

---

### UCD007: Update Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_NavEdit["Click 'Edit Listing' on Landlord Dashboard"]
        A_NavEdit --> A_Modify["Modify Rent, Amenities, Furnishing, or Add Photos"]
        A_Modify --> A_Submit["Click 'Save Changes'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckOwnership["Verify Authenticated Landlord Owns Property"]
        S_Validate["Validate Form Inputs & Uploaded Media"]
        S_Update["Update Property Record in properties Table"]
        S_Flash["Display Update Confirmation Banner"]
    end

    A_Submit --> S_CheckOwnership
    S_CheckOwnership --> S_Validate
    S_Validate --> S_Update
    S_Update --> S_Flash
    S_Flash --> EndNode([Listing Updated])
```

---

### UCD008: Archive Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord / URHP Admin"]
        A_Start([Start]) --> A_SelectAction{"Choose Action"}
        A_SelectAction -->|Archive| A_Archive["Click 'Archive Listing'"]
        A_SelectAction -->|Restore| A_Restore["Click 'Restore Listing'"]
        A_Archive --> A_Confirm["Confirm Action Dialog"]
        A_Restore --> A_Confirm
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckAuth["Verify Landlord Ownership or URHP Admin Role"]
        S_PerformAction{"Action?"}
        S_SetArchived["Set archived_at = now() in properties Table (Withdrawn from Public Catalog)"]
        S_ClearArchived["Set archived_at = null in properties Table (Restored to Active Catalog)"]
        S_Preserve["Retain all room_tenants, lease agreements, and rent ledger integrity"]
        S_Flash["Display Confirmation Notification Banner"]
    end

    A_Confirm --> S_CheckAuth
    S_CheckAuth --> S_PerformAction
    S_PerformAction -->|Archive| S_SetArchived
    S_PerformAction -->|Restore| S_ClearArchived
    S_SetArchived --> S_Preserve
    S_ClearArchived --> S_Preserve
    S_Preserve --> S_Flash
    S_Flash --> EndNode([Listing Archive State Updated])
```

---

### UCD009: Resubmit Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_InspectRejection["Review Moderation Rejection Feedback on Dashboard"]
        A_InspectRejection --> A_Correct["Correct Rejected Information / Replace Disputed Photos"]
        A_Correct --> A_ClickResubmit["Click 'Resubmit for Moderation'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Corrected Property Form"]
        S_ResetStatus["Update status = 'pending', Clear Rejection Reason"]
        S_NotifyAdmin["Dispatch Resubmission Notice to URHP Admin"]
        S_Flash["Display Confirmation Banner"]
    end

    A_ClickResubmit --> S_Validate
    S_Validate --> S_ResetStatus
    S_ResetStatus --> S_NotifyAdmin
    S_NotifyAdmin --> S_Flash
    S_Flash --> EndNode([Listing Resubmitted])
```

---

### UCD010: Maintain Room Inventory

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_NavRooms["Navigate to Property Room Inventory"]
        A_NavRooms --> A_ChooseAction{"Select Inventory Operation"}
        A_ChooseAction -->|Create Room| A_AddRoom["Define Room Name, Capacity, and Privacy Scope"]
        A_ChooseAction -->|Remove Tenant| A_RemoveTenant["Evict / Conclude Tenant Tenancy"]
        A_AddRoom --> A_Submit["Click Save"]
        A_RemoveTenant --> A_Submit
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_VerifyOwner["Verify Landlord Ownership of Property"]
        S_ExecuteAction{"Operation?"}
        S_Create["Insert Record into property_rooms Table"]
        S_DeleteTenant["Remove Record from room_tenants & Increment Available Room Vacancies"]
        S_Flash["Render Updated Room Inventory Grid"]
    end

    A_Submit --> S_VerifyOwner
    S_VerifyOwner --> S_ExecuteAction
    S_ExecuteAction -->|Create Room| S_Create
    S_ExecuteAction -->|Remove Tenant| S_DeleteTenant
    S_Create --> S_Flash
    S_DeleteTenant --> S_Flash
    S_Flash --> EndNode([Room Inventory Maintained])
```

---

### UCD011: Verify Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: URHP Admin"]
        A_Start([Start]) --> A_OpenQueue["Navigate to URHP Property Moderation Queue"]
        A_OpenQueue --> A_Audit["Inspect Property Details, Title, Photos, Location, Pricing"]
        A_Audit --> A_Decision{"Decision"}
        A_Decision -->|Approve| A_Approve["Click 'Approve Listing'"]
        A_Decision -->|Reject| A_Reject["Click 'Reject Listing' and Input Reason"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Auth["Verify URHP Admin Role"]
        S_ProcessApproval["Set status = 'approved', Published to Public Directory"]
        S_ProcessRejection["Set status = 'rejected', Record rejection_reason"]
        S_NotifyLandlord["Dispatch Moderation Verdict Notification to Landlord"]
        S_Flash["Display Confirmation Notification Banner"]
    end

    A_Approve --> S_Auth
    A_Reject --> S_Auth
    S_Auth --> S_ProcessApproval
    S_Auth --> S_ProcessRejection
    S_ProcessApproval --> S_NotifyLandlord
    S_ProcessRejection --> S_NotifyLandlord
    S_NotifyLandlord --> S_Flash
    S_Flash --> EndNode([Listing Verified])
```

---

### UCD012: Manage Landlord Accounts

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: URHP Admin"]
        A_Start([Start]) --> A_OpenDirectory["Navigate to Landlord Directory (/upnr/landlords)"]
        A_OpenDirectory --> A_AuditAccount["Inspect Landlord Portfolios, Verification, Complaints"]
        A_AuditAccount --> A_ActionChoice{"Administrative Action"}
        A_ActionChoice -->|Suspend| A_Suspend["Click 'Suspend Account' & Enter Justification Reason"]
        A_ActionChoice -->|Reinstate| A_Reinstate["Click 'Reinstate Account'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Auth["Verify URHP Admin Role"]
        S_ProcessSuspend["Set status='suspended', Record suspension_reason & suspended_at in users Table"]
        S_ProcessReinstate["Set status='active', Clear suspension_reason & suspended_at"]
        S_AuditLog["Insert Immutable Entry into landlord_audit_logs (Admin ID, Landlord ID, Action, Reason, IP)"]
        S_EnforceAuth["EnsureUserHasRole Middleware Blocks Suspended Landlord Access (HTTP 403)"]
        S_Flash["Display Account Governance Status Banner"]
    end

    A_Suspend --> S_Auth
    A_Reinstate --> S_Auth
    S_Auth --> S_ProcessSuspend
    S_Auth --> S_ProcessReinstate
    S_ProcessSuspend --> S_AuditLog
    S_ProcessReinstate --> S_AuditLog
    S_AuditLog --> S_EnforceAuth
    S_EnforceAuth --> S_Flash
    S_Flash --> EndNode([Landlord Account Governed])
```

---

### UCD013: Submit Tenancy Application

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenModal["Open Property Detail Modal from Directory"]
        A_OpenModal --> A_SelectRoom["Select Available Room from Inventory List"]
        A_SelectRoom --> A_EnterTerm["Select Start Date & Choose Tenancy Duration (6 or 12 Months)"]
        A_EnterTerm --> A_ReviewPolicy["Review Computed End Date & Continuous Holiday Rent Policy"]
        A_ReviewPolicy --> A_SubmitApp["Submit Tenancy Application"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckPending{"Does Student Have an Existing Pending Application?"}
        S_ValTerm["Validate check_in_date >= today and term_months in [6, 12]"]
        S_DeriveEnd["Compute Server-Side check_out_date (Start Date + term_months - 1 Day)"]
        S_CreateApp["Create rental_applications Record (Status: 'pending')"]
        S_NotifyLandlord["Dispatch Application Alert Notification to Landlord"]
        S_Confirm["Display Application Submitted Confirmation Banner"]
    end

    A_SubmitApp --> S_CheckPending
    S_CheckPending -->|No| S_ValTerm
    S_CheckPending -->|Yes| S_Confirm
    S_ValTerm --> S_DeriveEnd
    S_DeriveEnd --> S_CreateApp
    S_CreateApp --> S_NotifyLandlord
    S_NotifyLandlord --> S_Confirm
    S_Confirm --> EndNode([Application Submitted])
```

---

### UCD014: Review Tenancy Application

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_NavApps["Navigate to Tenancy Applications on Landlord Dashboard"]
        A_NavApps --> A_Inspect["Inspect Applicant Profile, Lifestyle Compatibility, and Dates"]
        A_Inspect --> A_Decision{"Decision"}
        A_Decision -->|Accept| A_Accept["Click 'Offer Tenancy Agreement'"]
        A_Decision -->|Reject| A_Reject["Click 'Reject Application'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ValidateOwner["Verify Landlord Ownership of Room/Property"]
        S_ProcessAccept["Update application status = 'approved', Populate Contract Terms & Rules"]
        S_ProcessReject["Update application status = 'rejected'"]
        S_NotifyStudent["Dispatch Status Notification to Student"]
        S_Flash["Display Processing Confirmation Banner"]
    end

    A_Accept --> S_ValidateOwner
    A_Reject --> S_ValidateOwner
    S_ValidateOwner --> S_ProcessAccept
    S_ValidateOwner --> S_ProcessReject
    S_ProcessAccept --> S_NotifyStudent
    S_ProcessReject --> S_NotifyStudent
    S_NotifyStudent --> S_Flash
    S_Flash --> EndNode([Application Processed])
```

---

### UCD015: Accept Tenancy Agreement

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenContract["Open Contract Offer View (/rental-applications/{id}/contract)"]
        A_OpenContract --> A_ReviewTerms["Review Clauses, House Rules, Deposit, and 6/12-Month Schedule"]
        A_ReviewTerms --> A_Sign["Acknowledge Agreement Terms & Continuous Rent Policy"]
        A_Sign --> A_Submit["Click 'Accept Tenancy Agreement'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_LoadApp["Retrieve Application with Room & Property Details"]
        S_ValidateSig{"Terms Acknowledged?"}
        S_RecordSig["Record student_agreed_at Timestamp & Client IP"]
        S_UpdateStatus["Update application status = 'awaiting_deposit'"]
        S_Notify["Dispatch Agreement Accepted Notification to Landlord"]
        S_Redirect["Redirect Student to Deposit Payment Screen (UC026)"]
        S_Error["Display Incomplete Acknowledgment Alert"]
    end

    A_OpenContract --> S_LoadApp
    S_LoadApp --> A_ReviewTerms
    A_Submit --> S_ValidateSig
    S_ValidateSig -->|Valid| S_RecordSig
    S_ValidateSig -->|Missing| S_Error
    S_RecordSig --> S_UpdateStatus
    S_UpdateStatus --> S_Notify
    S_Notify --> S_Redirect
    S_Error --> A_Sign
    S_Redirect --> EndNode([Agreement Accepted])
```

---

### UCD016: Verify Deposit

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_AuditReceipt["Inspect Submitted Deposit Slip & Amount on Landlord Dashboard"]
        A_AuditReceipt --> A_AuditChoice{"Decision"}
        A_AuditChoice -->|Verify| A_ClickVerify["Click 'Verify Deposit'"]
        A_AuditChoice -->|Reject| A_ClickReject["Click 'Reject Deposit' with Feedback"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_LockProp["Acquire Pessimistic Lock on Parent Property"]
        S_EnrollTenant["Create room_tenants Record with term_months, start_date, and end_date"]
        S_DecVacancy["Decrement Room Vacancy Counter"]
        S_PreGenCycles["Pre-generate exactly 6 or 12 Monthly Billing Cycles in monthly_rent_records"]
        S_SyncProfile["Synchronize property_room_id onto Student Lifestyle Profile (Strict 3NF)"]
        S_ApproveApp["Update application status='approved', deposit_status='verified'"]
        S_RejectApp["Update deposit_status='rejected', Record Notes & Notify Student to Resubmit"]
        S_NotifyStudent["Dispatch Tenancy Activation Notice to Student"]
        S_Flash["Display Deposit Verified & Tenancy Activated Banner"]
    end

    A_ClickVerify --> S_LockProp
    S_LockProp --> S_EnrollTenant
    S_EnrollTenant --> S_DecVacancy
    S_DecVacancy --> S_PreGenCycles
    S_PreGenCycles --> S_SyncProfile
    S_SyncProfile --> S_ApproveApp
    S_ApproveApp --> S_NotifyStudent
    S_NotifyStudent --> S_Flash
    S_Flash --> EndActive([Tenancy Activated & Ledger Scheduled])
    A_ClickReject --> S_RejectApp
    S_RejectApp --> EndReject([Deposit Rejected & Re-upload Requested])
```

---

### UCD017: View Accommodation Details

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_NavAccom["Navigate to /student/accommodation"]
        A_View["Inspect Active Tenancy, Assigned Room, Housemates, Landlord Contact, House Rules"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Auth["Authenticate Active Student Session"]
        S_QueryTenancy["Query room_tenants joined with property_rooms, properties, and co-tenants"]
        S_Render["Render Active Accommodation Overview Page"]
    end

    A_NavAccom --> S_Auth
    S_Auth --> S_QueryTenancy
    S_QueryTenancy --> S_Render
    S_Render --> A_View
    A_View --> EndNode([Accommodation Details Inspected])
```

---

### UCD018: Submit Rent Receipt

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenLedger["Open Rent Payment Ledger View (/student/rent-payments)"]
        A_OpenLedger --> A_SelectCycle["Select Unpaid Billing Month from Pre-Generated Lease Schedule"]
        A_SelectCycle --> A_UploadSlip["Upload Bank Transfer Receipt Slip & Enter Transfer Notes"]
        A_UploadSlip --> A_SubmitSlip["Click 'Submit Rent Receipt'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ValidateSlip["Validate Image/PDF MIME Constraints & Billing Cycle Match"]
        S_StoreReceipt["Store Receipt Slip in Private Storage Disk"]
        S_UpdateRecord["Update monthly_rent_records status = 'pending', submitted_at = now()"]
        S_NotifyLandlord["Dispatch Rent Payment Submitted Notification to Landlord"]
        S_Confirm["Display Submission Confirmation Alert"]
    end

    A_SubmitSlip --> S_ValidateSlip
    S_ValidateSlip --> S_StoreReceipt
    S_StoreReceipt --> S_UpdateRecord
    S_UpdateRecord --> S_NotifyLandlord
    S_NotifyLandlord --> S_Confirm
    S_Confirm --> EndNode([Rent Receipt Submitted])
```

---

### UCD019: Manage Rent Ledger

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenLedger["Navigate to Rent Ledger on Landlord Dashboard"]
        A_OpenLedger --> A_ChooseAction{"Reconciliation Action"}
        A_ChooseAction -->|Verify Receipt| A_Verify["Inspect Uploaded Slip & Click 'Verify Payment'"]
        A_ChooseAction -->|Reject Receipt| A_Reject["Click 'Reject Receipt' and Provide Reason"]
        A_ChooseAction -->|Record Cash/Direct| A_RecordCash["Record External Payment & Mark Paid"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_AuthOwner["Verify Landlord Ownership of Tenancy Lease"]
        S_ProcessAction{"Action?"}
        S_MarkPaid["Update monthly_rent_records status = 'paid', verified_at = now()"]
        S_MarkReject["Update status = 'unpaid', Clear Receipt, Record Notes"]
        S_NotifyStudent["Dispatch Payment Status Notification to Student"]
        S_RenderLedger["Render Real-Time Balance, Arrears, and Payment History"]
    end

    A_Verify --> S_AuthOwner
    A_Reject --> S_AuthOwner
    A_RecordCash --> S_AuthOwner
    S_AuthOwner --> S_ProcessAction
    S_ProcessAction -->|Verify / Cash| S_MarkPaid
    S_ProcessAction -->|Reject| S_MarkReject
    S_MarkPaid --> S_NotifyStudent
    S_MarkReject --> S_NotifyStudent
    S_NotifyStudent --> S_RenderLedger
    S_RenderLedger --> EndNode([Rent Ledger Managed])
```

---

### UCD020: Set Lifestyle Preferences

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenSurvey["Open Lifestyle Profile Questionnaire"]
        A_OpenSurvey --> A_FillSurvey["Set Sleeping Routine, Cleanliness Level, Guest Policy, AC Usage, Study Habits"]
        A_FillSurvey --> A_SaveSurvey["Click 'Save Preferences'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Survey Form Input Constraints"]
        S_Upsert["Upsert lifestyle_profiles Record for Authenticated Student"]
        S_Flash["Display Preferences Saved Notification"]
    end

    A_SaveSurvey --> S_Validate
    S_Validate --> S_Upsert
    S_Upsert --> S_Flash
    S_Flash --> EndNode([Lifestyle Preferences Established])
```

---

### UCD021: Update Matching Priorities

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenWeights["Open Matching Priorities Adjustment Screen"]
        A_OpenWeights --> A_AdjustSliders["Adjust Importance Sliders (1 to 5) for Cleanliness, Smoking, Sleeping, Guests"]
        A_AdjustSliders --> A_SaveWeights["Click 'Update Priorities'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Weights (1 <= Weight <= 5)"]
        S_Update["Update Weight Columns in lifestyle_profiles Table"]
        S_Recalculate["Refresh Compatibility Matrix Caches"]
        S_Flash["Display Priorities Updated Confirmation"]
    end

    A_SaveWeights --> S_Validate
    S_Validate --> S_Update
    S_Update --> S_Recalculate
    S_Recalculate --> S_Flash
    S_Flash --> EndNode([Priorities Updated])
```

---

### UCD022: View Compatible Housemates

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenMatching["Navigate to /student/housemates"]
        A_OpenMatching --> A_ApplyFilter["Filter by Faculty, Course Code, Gender, Target Unit"]
        A_ApplyFilter --> A_Inspect["Inspect Ranked Match Profiles & Weighted Compatibility Scores"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckProfile{"Does Current Student Have a Completed Lifestyle Profile?"}
        S_Prompt["Redirect to Lifestyle Setup Questionnaire"]
        S_QueryPool["Query Candidate Profiles Matching Gender & Institution Scope"]
        S_ComputeScores["Execute Weighted Euclidean Matching Algorithm"]
        S_SortRank["Sort Candidates by Compatibility Percentage (Descending)"]
        S_Render["Render Ranked Compatible Housemate Cards"]
    end

    A_OpenMatching --> S_CheckProfile
    S_CheckProfile -->|No| S_Prompt
    S_CheckProfile -->|Yes| S_QueryPool
    A_ApplyFilter --> S_QueryPool
    S_QueryPool --> S_ComputeScores
    S_ComputeScores --> S_SortRank
    S_SortRank --> S_Render
    S_Render --> A_Inspect
    A_Inspect --> EndNode([Housemates Inspected])
```

---

### UCD023: Send Message

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_OpenChat["Open Conversation Thread with Counterpart"]
        A_OpenChat --> A_TypeMsg["Type Message Content"]
        A_TypeMsg --> A_Send["Click 'Send Message'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckAccess{"Verify Active Account & Participation Permissions"}
        S_ValMsg["Validate Message Text (Non-empty, Max 2000 chars)"]
        S_InsertMsg["Insert Record into messages Table with is_read = false"]
        S_UpdateConv["Update Conversation updated_at Timestamp"]
        S_DispatchNotif["Dispatch Real-Time Notification & Optional Channel Alert"]
        S_RenderChat["Append Message Bubble to Chat UI"]
    end

    A_Send --> S_CheckAccess
    S_CheckAccess -->|Allowed| S_ValMsg
    S_ValMsg --> S_InsertMsg
    S_InsertMsg --> S_UpdateConv
    S_UpdateConv --> S_DispatchNotif
    S_DispatchNotif --> S_RenderChat
    S_RenderChat --> EndNode([Message Delivered])
```

---

### UCD024: Manage Notifications

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_NavNotif["Click Notifications Bell / Navigate to /notifications"]
        A_NavNotif --> A_ChooseAction{"Select Notification Operation"}
        A_ChooseAction -->|Mark Single Read| A_ClickItem["Click Specific Notification Item"]
        A_ChooseAction -->|Mark All Read| A_ClickAll["Click 'Mark All as Read'"]
        A_ChooseAction -->|Configure Preferences| A_ConfigPrefs["Toggle Application / Rent / Message Alert Preferences"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Auth["Authenticate User Session"]
        S_PerformAction{"Operation?"}
        S_UpdateOne["Set read_at = now() for Selected Notification"]
        S_UpdateAll["Update read_at = now() for All Unread Notifications"]
        S_SavePrefs["Update notification_preferences JSON Column in users Table"]
        S_RenderList["Render Updated Notification Drawer & Counter Badge"]
    end

    A_ClickItem --> S_Auth
    A_ClickAll --> S_Auth
    A_ConfigPrefs --> S_Auth
    S_Auth --> S_PerformAction
    S_PerformAction -->|Single| S_UpdateOne
    S_PerformAction -->|All| S_UpdateAll
    S_PerformAction -->|Preferences| S_SavePrefs
    S_UpdateOne --> S_RenderList
    S_UpdateAll --> S_RenderList
    S_SavePrefs --> S_RenderList
    S_RenderList --> EndNode([Notifications Managed])
```

---

### UCD025: Send Verification Code

```mermaid
flowchart TD
    subgraph CallerSwimlane ["Invoking Process: UC001 Register Account"]
        C_Start([Invoke UC025]) --> C_ProvideEmail["Pass Landlord Recipient Email"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_GenOtp["Generate Cryptographically Secure 6-Digit Numeric OTP"]
        S_StoreOtp["Store OTP Record with 10-Minute Expiry in email_verification_codes"]
        S_RenderTemplate["Render UiTM Landlord Verification Email Template"]
        S_DispatchMail["Dispatch Email via Mail Transport (LandlordVerificationOtpNotification)"]
        S_ReturnControl["Return Execution Control to UC001"]
    end

    C_ProvideEmail --> S_GenOtp
    S_GenOtp --> S_StoreOtp
    S_StoreOtp --> S_RenderTemplate
    S_RenderTemplate --> S_DispatchMail
    S_DispatchMail --> S_ReturnControl
    S_ReturnControl --> EndNode([Verification Code Dispatched])
```

---

### UCD026: Submit Deposit Receipt

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenDepositView["Navigate to Tenancy Agreement -> Deposit Submission"]
        A_OpenDepositView --> A_InspectBank["Inspect Landlord Bank Details & Exact Required Deposit Amount"]
        A_InspectBank --> A_UploadSlip["Upload Bank Deposit Payment Transfer Slip (PDF/Image)"]
        A_UploadSlip --> A_SubmitDeposit["Click 'Submit Deposit Payment Receipt'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_VerifyState{"Is Tenancy Agreement in 'awaiting_deposit' Status?"}
        S_ValidateSlip["Validate Uploaded Slip File Format & Size (< 2MB)"]
        S_StoreSlip["Store Slip in Private Storage Disk"]
        S_UpdateApp["Update rental_applications deposit_status = 'submitted', deposit_slip_path"]
        S_NotifyLandlord["Dispatch Deposit Verification Request Alert to Landlord (UC016)"]
        S_Confirm["Display Submission Banner: 'Deposit submitted, pending landlord audit.'"]
    end

    A_SubmitDeposit --> S_VerifyState
    S_VerifyState -->|Yes| S_ValidateSlip
    S_ValidateSlip --> S_StoreSlip
    S_StoreSlip --> S_UpdateApp
    S_UpdateApp --> S_NotifyLandlord
    S_NotifyLandlord --> S_Confirm
    S_Confirm --> EndNode([Deposit Receipt Submitted])
```

---

# Section 2: Class Diagram (Domain Model & Controllers)

The Domain Class Diagram defines the core persistent domain entities, business logic methods, and relational associations of the system adhering strictly to **3NF Normalization Standards**:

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
        +int term_months
        +date start_date
        +date end_date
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

---

# Section 3: System Sequence Diagrams (SSD)

### SSD001: Register Account

```mermaid
sequenceDiagram
    autonumber
    actor User as Student / Landlord
    participant System as :System
    participant Mailer as :Mailer

    alt Student Google Registration
        User->>System: initiateGoogleAuth()
        System->>System: verifyInstitutionalDomain("@student.uitm.edu.my")
        System->>System: extractStudentIdAndGender()
        System->>System: createStudentUserRecord()
        System-->>User: redirectDirectory()
    else Landlord Credential Registration
        User->>System: submitLandlordRegistration(name, email, phone, password)
        System->>System: validateLandlordCredentials()
        System->>Mailer: sendVerificationOtp(email, otpCode)
        System-->>User: promptOtpVerificationScreen()
        User->>System: submitVerificationOtp(otpCode)
        System->>System: verifyOtpAndCreateLandlord()
        System-->>User: redirectLandlordOnboarding()
    end
```

---

### SSD002: View Profile

```mermaid
sequenceDiagram
    autonumber
    actor User as Authenticated User
    participant System as :System

    User->>System: viewProfile()
    System->>System: retrieveUserDetailsAndRole()
    System-->>User: renderProfileDetails(user, verificationStatus, roles)
```

---

### SSD003: Update Profile

```mermaid
sequenceDiagram
    autonumber
    actor User as Authenticated User
    participant System as :System

    User->>System: updateProfile(name, phone, password, avatarFile)
    System->>System: validateProfileInputs()
    System->>System: persistProfileUpdates()
    System-->>User: displaySuccessConfirmation("Profile updated successfully")
```

---

### SSD004: Verify Landlord Identity

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: submitEkyc(legalName, mykadNumber, mykadPhoto, liveSelfie)
    System->>System: validateBiometricAndOcrData()
    System->>System: updateIdentityStatus(verified=true, score)
    System-->>Landlord: displayVerificationConfirmation()
```

---

### SSD005: Create Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: submitListing(title, rent, address, lat, lng, furnishing, photos)
    System->>System: verifyLandlordIdentityStatus()
    System->>System: validateListingData()
    System->>System: storeListing(status="pending")
    System-->>Landlord: displaySubmissionConfirmation("Listing submitted for moderation")
```

---

### SSD006: View Listings

```mermaid
sequenceDiagram
    autonumber
    actor User as User
    participant System as :System

    User->>System: searchListings(filters: price, distance, gender, amenities)
    System->>System: queryActiveNonArchivedListings(filters)
    System-->>User: renderListingsCatalog(properties)
```

---

### SSD007: Update Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: updateListing(propertyId, rent, amenities, photos)
    System->>System: verifyOwnership(propertyId)
    System->>System: validateAndPersistUpdates()
    System-->>Landlord: displayConfirmation("Listing updated successfully")
```

---

### SSD008: Archive Listing

```mermaid
sequenceDiagram
    autonumber
    actor Actor as Landlord / URHP Admin
    participant System as :System

    alt Archive Listing
        Actor->>System: archiveListing(propertyId)
        System->>System: verifyOwnershipOrAdmin(propertyId)
        System->>System: setArchivedTimestamp(archived_at = now())
        System-->>Actor: displayConfirmation("Listing archived. Withdrawn from public directory.")
    else Restore Listing
        Actor->>System: restoreListing(propertyId)
        System->>System: verifyOwnershipOrAdmin(propertyId)
        System->>System: clearArchivedTimestamp(archived_at = null)
        System-->>Actor: displayConfirmation("Listing restored to active directory.")
    end
```

---

### SSD009: Resubmit Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: resubmitListing(propertyId, correctedData, newPhotos)
    System->>System: validateCorrections()
    System->>System: updateStatus(status="pending", rejection_reason=null)
    System-->>Landlord: displayConfirmation("Listing resubmitted for moderation")
```

---

### SSD010: Maintain Room Inventory

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Add Room
        Landlord->>System: addRoom(propertyId, roomName, capacity, isPrivate)
        System->>System: verifyOwnership(propertyId)
        System->>System: createRoomRecord()
        System-->>Landlord: renderUpdatedInventory()
    else Remove Occupant
        Landlord->>System: removeOccupant(roomTenantId)
        System->>System: verifyOwnership(propertyId)
        System->>System: deleteTenantRecordAndFreeSlot()
        System-->>Landlord: renderUpdatedInventory()
    end
```

---

### SSD011: Verify Listing

```mermaid
sequenceDiagram
    autonumber
    actor Admin as URHP Admin
    participant System as :System

    alt Approve
        Admin->>System: approveListing(propertyId)
        System->>System: updatePropertyStatus(status="approved")
        System-->>Admin: displayConfirmation("Listing approved and published")
    else Reject
        Admin->>System: rejectListing(propertyId, rejectionReason)
        System->>System: updatePropertyStatus(status="rejected", rejectionReason)
        System-->>Admin: displayConfirmation("Listing rejected and landlord notified")
    end
```

---

### SSD012: Manage Landlord Accounts

```mermaid
sequenceDiagram
    autonumber
    actor Admin as URHP Admin
    participant System as :System

    alt Suspend Landlord
        Admin->>System: suspendLandlord(landlordId, reason)
        System->>System: verifyAdminRole()
        System->>System: updateStatus(status="suspended", reason, suspended_at=now())
        System->>System: recordAuditLog(action="suspend", reason, clientIp)
        System-->>Admin: displayConfirmation("Landlord account suspended")
    else Reinstate Landlord
        Admin->>System: reinstateLandlord(landlordId)
        System->>System: verifyAdminRole()
        System->>System: updateStatus(status="active", reason=null, suspended_at=null)
        System->>System: recordAuditLog(action="reinstate", clientIp)
        System-->>Admin: displayConfirmation("Landlord account reinstated")
    end
```

---

### SSD013: Submit Tenancy Application

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitApplication(roomId, checkInDate, termMonths: 6 | 12, isPrivate, message)
    System->>System: validateApplicationInputs(checkInDate >= today, termMonths in [6, 12])
    System->>System: deriveCheckOutDate(checkInDate, termMonths)
    System->>System: createApplicationRecord(status="pending")
    System-->>Student: displayConfirmation("Application submitted with continuous holiday rent schedule")
```

---

### SSD014: Review Tenancy Application

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Offer Tenancy Terms
        Landlord->>System: offerAgreement(applicationId, houseRules, depositAmount)
        System->>System: updateApplicationStatus(status="approved", populateTerms)
        System-->>Landlord: displayConfirmation("Agreement offer sent to student")
    else Reject Application
        Landlord->>System: rejectApplication(applicationId, notes)
        System->>System: updateApplicationStatus(status="rejected")
        System-->>Landlord: displayConfirmation("Application rejected")
    end
```

---

### SSD015: Accept Tenancy Agreement

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: acceptTenancyAgreement(applicationId, acknowledgmentCheck=true)
    System->>System: recordStudentAgreed(timestamp=now(), clientIp)
    System->>System: updateStatus(status="awaiting_deposit")
    System-->>Student: redirectToDepositSubmissionScreen()
```

---

### SSD016: Verify Deposit

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Verify Deposit
        Landlord->>System: verifyDeposit(applicationId)
        System->>System: acquirePropertyLock()
        System->>System: createRoomTenant(termMonths, startDate, endDate)
        System->>System: decrementRoomVacancies()
        System->>System: preGenerateLeaseBillingCycles(6 or 12 MonthlyRentRecords)
        System->>System: syncLifestyleProfileLocation(property_room_id)
        System->>System: updateStatus(application="approved", deposit="verified")
        System-->>Landlord: displayConfirmation("Deposit verified. Tenancy activated and ledger scheduled.")
    else Reject Deposit
        Landlord->>System: rejectDeposit(applicationId, notes)
        System->>System: updateStatus(deposit="rejected", notes)
        System-->>Landlord: displayConfirmation("Deposit rejected. Student notified to resubmit.")
    end
```

---

### SSD017: View Accommodation Details

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: viewAccommodationDetails()
    System->>System: retrieveActiveTenancyDetails(user_id)
    System-->>Student: renderAccommodationOverview(property, room, housemates, rules)
```

---

### SSD018: Submit Rent Receipt

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitRentReceipt(billingMonth, receiptSlipFile, notes)
    System->>System: validateBillingCycleAndFile()
    System->>System: updateRentRecord(status="pending", slipPath, submitted_at=now())
    System-->>Student: displayConfirmation("Rent receipt submitted for verification")
```

---

### SSD019: Manage Rent Ledger

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Verify Rent Receipt
        Landlord->>System: verifyRentPayment(rentRecordId)
        System->>System: updateRecordStatus(status="paid", verified_at=now())
        System-->>Landlord: renderUpdatedLedger()
    else Reject Rent Receipt
        Landlord->>System: rejectRentPayment(rentRecordId, reason)
        System->>System: updateRecordStatus(status="unpaid", notes=reason)
        System-->>Landlord: renderUpdatedLedger()
    else Record Cash / Direct Payment
        Landlord->>System: recordDirectPayment(rentRecordId, method)
        System->>System: updateRecordStatus(status="paid", verified_at=now(), method)
        System-->>Landlord: renderUpdatedLedger()
    end
```

---

### SSD020: Set Lifestyle Preferences

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitLifestylePreferences(routine, cleanliness, smoking, guests, study, ac)
    System->>System: upsertLifestyleProfileRecord()
    System-->>Student: displayConfirmation("Lifestyle preferences saved")
```

---

### SSD021: Update Matching Priorities

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: updateMatchingPriorities(weights: sleeping, clean, smoking, guests, study)
    System->>System: persistPriorityWeights()
    System-->>Student: displayConfirmation("Priority weights updated")
```

---

### SSD022: View Compatible Housemates

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: viewCompatibleHousemates(filters)
    System->>System: checkStudentProfileCompleted()
    System->>System: calculateWeightedEuclideanCompatibilityScores()
    System-->>Student: renderRankedHousemateMatches(candidatesWithScores)
```

---

### SSD023: Send Message

```mermaid
sequenceDiagram
    autonumber
    actor Sender as Student / Landlord / Admin
    participant System as :System

    Sender->>System: sendMessage(receiverId, messageBody)
    System->>System: verifyAccessPermissions()
    System->>System: createMessageRecord(is_read=false)
    System-->>Sender: appendMessageToConversationView()
```

---

### SSD024: Manage Notifications

```mermaid
sequenceDiagram
    autonumber
    actor User as Authenticated User
    participant System as :System

    alt Mark Single Read
        User->>System: markNotificationRead(notificationId)
        System->>System: setReadAtTimestamp(now())
        System-->>User: renderUpdatedBadgeCounter()
    else Mark All Read
        User->>System: markAllNotificationsRead()
        System->>System: setAllUnreadToNow()
        System-->>User: renderUpdatedBadgeCounter()
    else Configure Preferences
        User->>System: updateNotificationPreferences(preferencesJson)
        System->>System: persistPreferencesInUserRecord()
        System-->>User: displayConfirmation("Preferences updated")
    end
```

---

### SSD025: Send Verification Code

```mermaid
sequenceDiagram
    autonumber
    participant Invoker as UC001 Register Account
    participant System as :System
    participant Mailer as :Mailer

    Invoker->>System: invokeSendVerificationCode(email)
    System->>System: generateSecure6DigitOtp()
    System->>System: storeOtpInEmailVerificationCodes(expiry=10mins)
    System->>Mailer: sendOtpEmailNotification(email, otpCode)
    System-->>Invoker: returnSuccess()
```

---

### SSD026: Submit Deposit Receipt

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitDepositReceipt(applicationId, depositSlipFile)
    System->>System: verifyAgreementAwaitingDeposit(applicationId)
    System->>System: validateAndStoreDepositSlip()
    System->>System: updateApplication(deposit_status="submitted", slipPath)
    System-->>Student: displayConfirmation("Deposit slip submitted. Awaiting landlord verification.")
```
"""
    with open('docs/diagrams_mermaid.md', 'w', encoding='utf-8') as f:
        f.write(content)
    print("Successfully updated docs/diagrams_mermaid.md!")

if __name__ == '__main__':
    generate_diagrams_mermaid()
