# Appendix A – Requirement Models (Mermaid.js & PlantUML Specification)

## Complete Architectural and Behavioral Models for UiTM Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`)

This document contains the complete collection of UML and behavioral models required by the UiTM CS266 Faculty SRS Guidelines (Appendix A). All diagrams are specified in clean, standardized **PlantUML** and **Mermaid.js** syntax and are fully compatible with **Draw.io** (`Arrange` -> `Insert` -> `Advanced` -> `PlantUML` or `Mermaid`).

---

# Table of Contents
1. [Master Use Case Diagram (Draw.io Specifications)](#1-master-use-case-diagram-drawio-specifications)
   - [1.1 PlantUML Specification (Native Draw.io Format)](#11-plantuml-specification-native-drawio-format)
   - [1.2 Mermaid.js Specification (Native Draw.io Format)](#12-mermaidjs-specification-native-drawio-format)
2. [Section 1: Business Activity Diagrams (Swimlane Format: Actor vs System)](#section-1-business-activity-diagrams-swimlane-format)
   - [UCD001: Register User Account](#ucd001-register-user-account)
   - [UCD002: View Profile](#ucd002-view-profile)
   - [UCD003: Update Profile](#ucd003-update-profile)
   - [UCD004: Verify Landlord Identity (Biometric e-KYC)](#ucd004-verify-landlord-identity-biometric-e-kyc)
   - [UCD005: Create Rental Listing](#ucd005-create-rental-listing)
   - [UCD006: View Rental Listings](#ucd006-view-rental-listings)
   - [UCD007: Update Rental Listing](#ucd007-update-rental-listing)
   - [UCD008: Delete Rental Listing](#ucd008-delete-rental-listing)
   - [UCD009: Resubmit Rejected Listing](#ucd009-resubmit-rejected-listing)
   - [UCD010: Manage Room Inventory & Vacancies](#ucd010-manage-room-inventory--vacancies)
   - [UCD011: Verify Rental Listing](#ucd011-verify-rental-listing)
   - [UCD012: Audit Landlord Directory](#ucd012-audit-landlord-directory)
   - [UCD013: Submit Room Tenancy Application](#ucd013-submit-room-tenancy-application)
   - [UCD014: Review Tenancy Application](#ucd014-review-tenancy-application)
   - [UCD015: Sign Digital Tenancy Agreement](#ucd015-sign-digital-tenancy-agreement)
   - [UCD016: Manage Tenancy Deposit](#ucd016-manage-tenancy-deposit)
   - [UCD017: View Active Accommodation Details](#ucd017-view-active-accommodation-details)
   - [UCD018: Submit Monthly Rent Payment Slip](#ucd018-submit-monthly-rent-payment-slip)
   - [UCD019: Manage Monthly Rent Payment Ledger](#ucd019-manage-monthly-rent-payment-ledger)
   - [UCD020: Set Lifestyle Preferences](#ucd020-set-lifestyle-preferences)
   - [UCD021: Update Lifestyle Priority Weights](#ucd021-update-lifestyle-priority-weights)
   - [UCD022: View Compatible Housemates](#ucd022-view-compatible-housemates)
   - [UCD023: Send In-App Message](#ucd023-send-in-app-message)
   - [UCD024: Manage In-App Notifications](#ucd024-manage-in-app-notifications)
3. [Section 2: Class Diagram (Domain Model & Controllers)](#section-2-class-diagram-domain-model--controllers)
4. [Section 3: System Sequence Diagrams (SSD)](#section-3-system-sequence-diagrams-ssd)
   - [SSD001 through SSD024](#ssd001-register-user-account)

---

# 1. Master Use Case Diagram (Draw.io Specifications)

## 1.1 PlantUML Specification (Native Draw.io Format)

To render in Draw.io:
1. Open Draw.io $\rightarrow$ Click **Arrange** $\rightarrow$ **Insert** $\rightarrow$ **Advanced** $\rightarrow$ **PlantUML...**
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

---

## 1.2 Mermaid.js Specification (Native Draw.io Format)

To render in Draw.io:
1. Open Draw.io $\rightarrow$ Click **Arrange** $\rightarrow$ **Insert** $\rightarrow$ **Advanced** $\rightarrow$ **Mermaid...**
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

---

# Section 1: Business Activity Diagrams (Swimlane Format)

### UCD001: Register User Account

> **Specification vs Implementation Conformance Note (UC001):**
> 1. **Intended SRS Requirement (docs/SRS.md:521-523):** Student registration is strictly restricted to `@student.uitm.edu.my` domains (rejecting non-institutional Google accounts per Exception E1), and extracts a strictly validated 10-digit Student ID.
> 2. **Current Implemented Behavior (GoogleAuthController.php:44-108):** The shared Google OAuth callback (`routes/auth.php:15-20`) does not reject personal Google accounts; it assigns `@student.uitm.edu.my` to role `student` and other Google domains to role `landlord` (redirecting to `/landlord/complete-profile`). Student ID extraction uses `preg_match('/\d+/', ...)` (first digit sequence without 10-digit length enforcement). When patronymic gender classification yields no gender, the student is redirected to `/student/gender-selection` (`student.gender.select`) before proceeding to the directory.
> 3. **Status:** This architectural conformance gap remains OPEN pending a future product decision on whether to implement a dedicated student SSO callback / domain rejection check or adjust the SRS requirement.

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord"]
        A_Start([Start]) --> A_OpenReg["Open Registration Page (/register)"]
        A_OpenReg --> A_SelectChannel{"Select Channel"}
        A_SelectChannel -->|Landlord Form| A_FillLandlord["Enter Name, Email, Phone, Password"]
        A_FillLandlord --> A_SubmitLandlord["Submit Landlord Registration Form"]
        A_SelectChannel -->|Student SSO| A_ClickGoogle["Click 'Sign in with Google'"]
        A_EnterOtp["Enter 6-Digit OTP from Email"] --> A_SubmitOtp["Submit OTP Code"]
        A_ResendOtp["Click 'Resend Code'"]
        A_SelectGender["Select Gender (Male / Female)"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Render["Render Registration Options"]
        S_Validate["Validate Syntax, Complexity & Check Email Uniqueness"]
        S_ValPass{"Valid Inputs?"}
        S_ValError["Display Validation / Duplicate Error"]
        S_GenOtp["Generate 6-Digit OTP & Store in Session (Expires in 15m; No DB Insert)"]
        S_SendEmail["Dispatch Verification Email with OTP"]
        S_PromptOtp["Render OTP Verification Form"]
        S_VerifyOtp{"OTP Evaluation"}
        S_OtpInvalid["Display 'Invalid verification code' Alert"]
        S_OtpExpired["Display 'Code expired' with Resend Option"]
        S_CreateLandlord["Insert Landlord into users Table (email_verified_at=now)"]
        S_RedirectLandlord["Authenticate Session & Redirect to /landlord/dashboard"]
        S_AuthGoogle["Authenticate Google OAuth Token"]
        S_RoleCheck{"Email Domain?"}
        S_ExtractStudent["Extract Digits as Student ID & Detect Gender (BIN/BINTI)"]
        S_CreateStudent["Insert/Update Verified Student in users Table"]
        S_GenderCheck{"Gender Detected?"}
        S_PromptGender["Redirect to /student/gender-selection"]
        S_SaveGender["Save Selected Gender to User Record"]
        S_RedirectStudent["Authenticate Session & Redirect to /student/directory"]
        S_LandlordFallback["Assign Role 'landlord' & Redirect to /landlord/complete-profile (Shared Callback Gap)"]
    end

    A_OpenReg --> S_Render
    S_Render --> A_SelectChannel

    A_SubmitLandlord --> S_Validate
    S_Validate --> S_ValPass
    S_ValPass -->|Invalid| S_ValError
    S_ValError --> A_FillLandlord
    S_ValPass -->|Valid| S_GenOtp
    S_GenOtp --> S_SendEmail
    S_SendEmail --> S_PromptOtp
    S_PromptOtp --> A_EnterOtp

    A_SubmitOtp --> S_VerifyOtp
    S_VerifyOtp -->|Invalid Code| S_OtpInvalid
    S_OtpInvalid --> A_EnterOtp
    S_VerifyOtp -->|Expired Code| S_OtpExpired
    S_OtpExpired --> A_ResendOtp
    A_ResendOtp --> S_GenOtp
    S_VerifyOtp -->|Valid & Active| S_CreateLandlord
    S_CreateLandlord --> S_RedirectLandlord
    S_RedirectLandlord --> EndNodeLandlord([Landlord Onboarded])

    A_ClickGoogle --> S_AuthGoogle
    S_AuthGoogle --> S_RoleCheck
    S_RoleCheck -->|@student.uitm.edu.my| S_ExtractStudent
    S_ExtractStudent --> S_CreateStudent
    S_CreateStudent --> S_GenderCheck
    S_GenderCheck -->|Yes| S_RedirectStudent
    S_GenderCheck -->|No| S_PromptGender
    S_PromptGender --> A_SelectGender
    A_SelectGender --> S_SaveGender
    S_SaveGender --> S_RedirectStudent
    S_RedirectStudent --> EndNodeStudent([Student Onboarded])

    S_RoleCheck -->|Personal Google Domain| S_LandlordFallback
    S_LandlordFallback --> EndNodeLandlordOnboarding([Landlord Onboarding Flow])
```

---

### UCD002: View Profile

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_ClickProfile["Click Profile Icon"]
        A_ClickProfile --> A_ViewDetails["Review Personal Information"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Fetch["Query users Table for Authenticated User"]
        S_Render["Render Profile Screen with Attributes"]
    end

    A_ClickProfile --> S_Fetch
    S_Fetch --> S_Render
    S_Render --> A_ViewDetails
    A_ViewDetails --> EndNode([Profile Viewed])
```

---

### UCD003: Update Profile

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_OpenEdit["Navigate to Edit Profile Screen"]
        A_OpenEdit --> A_ModifyFields["Modify Name, Phone Number, Avatar, or Password"]
        A_ModifyFields --> A_Save["Click 'Save Changes'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Contact Format and File Constraints"]
        S_Update["Update User Attributes in users Table"]
        S_Flash["Display Success Flash Alert"]
        S_Error["Display Validation Error"]
    end

    A_Save --> S_Validate
    S_Validate -->|Valid| S_Update
    S_Validate -->|Invalid| S_Error
    S_Error --> A_ModifyFields
    S_Update --> S_Flash
    S_Flash --> EndNode([Profile Updated])
```

---

### UCD004: Verify Landlord Identity (Biometric e-KYC)

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenEKyc["Navigate to Identity Verification (/landlord/verification)"]
        A_OpenEKyc --> A_UploadDoc["Upload Government-Issued MyKad Image"]
        A_UploadDoc --> A_CaptureSelfie["Capture Live Webcam Selfie Snapshot"]
        A_CaptureSelfie --> A_Submit["Submit for Biometric Verification"]
        A_Submit --> A_CheckOutcome{"Verification Passed?"}
        A_CheckOutcome -->|No| A_Manual["Request Manual Review by URHP Admin"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Image Formats and File Sizes (max 5MB)"]
        S_Compare["Execute Automated Facial Feature Comparison"]
        S_ScorePass{"Similarity Score >= 80% Threshold?"}
        S_Verified["Update is_identity_verified=true, method='biometric'"]
        S_ManualQueue["Set verification_status='pending_manual_review' for Admin Audit"]
        S_Success["Grant Verified Landlord Badge and Listing Privileges"]
        S_Error["Display Face Mismatch Alert"]
    end

    A_Submit --> S_Validate
    S_Validate --> S_Compare
    S_Compare --> S_ScorePass
    S_ScorePass -->|Yes| S_Verified
    S_Verified --> S_Success
    S_ScorePass -->|No| S_Error
    S_Error --> A_CheckOutcome
    A_Manual --> S_ManualQueue
    S_ManualQueue --> EndNodeManual([Queued for Manual Admin Review])
    S_Success --> EndNode([Identity Verified])
```

---

### UCD005: Create Rental Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenForm["Open Property Submission Form"]
        A_OpenForm --> A_EnterMeta["Enter Title, Address, Rent, Distance, Rooms, Furnishing"]
        A_EnterMeta --> A_UploadProof["Upload Proof of Ownership (Utility Bill PDF/Img)"]
        A_UploadProof --> A_UploadMedia["Upload Photos (1-10) and Video Tour"]
        A_UploadMedia --> A_Submit["Submit Property Listing"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Inputs and File Constraints (max 5MB doc/img, 25MB video)"]
        S_SaveFiles["Store Files: verification_documents/, properties/images/"]
        S_InsertProp["Insert Property Record (status = 'pending')"]
        S_Notify["Display Alert: Listing Queued for URHP Review"]
        S_Error["Return File / Validation Errors"]
    end

    A_Submit --> S_Validate
    S_Validate -->|Valid| S_SaveFiles
    S_Validate -->|Invalid| S_Error
    S_Error --> A_EnterMeta
    S_SaveFiles --> S_InsertProp
    S_InsertProp --> S_Notify
    S_Notify --> EndNode([Listing Submitted])
```

---

### UCD006: View Rental Listings

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_OpenDir["Open Property Catalog / Directory"]
        A_OpenDir --> A_SetFilters["Input Search Filters: Budget, Distance, Furnishing"]
        A_SetFilters --> A_SubmitQuery["Execute Filter Query"]
        A_SubmitQuery --> A_Browse["Inspect Paginated Property Cards"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ResolveRole["Determine User Role and Gender"]
        S_ApplyGenderScope["Apply forStudentGender: Filter Out Opposite-Gender and Locked Units"]
        S_ApplyFilters["Calculate (monthly_rent / capacity) <= budget and distance"]
        S_Paginate["Sort Results and Paginate (9 or 12 per page)"]
    end

    A_OpenDir --> S_ResolveRole
    A_SubmitQuery --> S_ApplyGenderScope
    S_ApplyGenderScope --> S_ApplyFilters
    S_ApplyFilters --> S_Paginate
    S_Paginate --> A_Browse
    A_Browse --> EndNode([Directory Explored])
```

---

### UCD007: Update Rental Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenEdit["Select 'Edit Listing' from Dashboard"]
        A_OpenEdit --> A_Modify["Update Monthly Rent, Furnishing, Photos, or House Rules"]
        A_Modify --> A_Save["Save Updates"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckOwner["Verify Property user_id == Auth::id or Admin Role"]
        S_Validate["Validate Modified Attributes"]
        S_Update["Update Record in properties Table"]
        S_Success["Flash Success Notification"]
    end

    A_OpenEdit --> S_CheckOwner
    A_Save --> S_Validate
    S_Validate --> S_Update
    S_Update --> S_Success
    S_Success --> EndNode([Listing Updated])
```

---

### UCD008: Delete Rental Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord / URHP Admin"]
        A_Start([Start]) --> A_SelectDelete["Click 'Delete Listing'"]
        A_SelectDelete --> A_Confirm["Confirm Deletion Dialog"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckAuth["Verify Landlord Ownership or Admin Role"]
        S_CheckOccupants{"Are Active Tenants Present in room_tenants?"}
        S_Block["Alert: Cannot delete property with active student tenants"]
        S_DeleteFiles["Delete Associated Media Files from Disk"]
        S_DeleteRecords["Delete Property and Cascaded Room Records"]
        S_Flash["Display Confirmation Banner"]
    end

    A_Confirm --> S_CheckAuth
    S_CheckAuth --> S_CheckOccupants
    S_CheckOccupants -->|Yes| S_Block
    S_CheckOccupants -->|No| S_DeleteFiles
    S_DeleteFiles --> S_DeleteRecords
    S_DeleteRecords --> S_Flash
    S_Block --> EndNode([Deletion Cancelled])
    S_Flash --> EndNode([Listing Deleted])
```

---

### UCD009: Resubmit Rejected Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_ReadFeedback["Inspect Rejection Feedback in Chat / Dashboard"]
        A_ReadFeedback --> A_OpenModal["Open 'Resubmit Document' Modal"]
        A_OpenModal --> A_AttachNew["Attach Validated Proof-of-Ownership Document"]
        A_AttachNew --> A_Submit["Submit Resubmission"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckStatus{"Is Property Status == 'rejected'?"}
        S_DeleteOld["Delete Defective Document from Storage"]
        S_SaveNew["Save New Utility Bill to verification_documents/"]
        S_ResetStatus["Update Property status = 'pending', clear rejection_reason"]
        S_Flash["Display Alert: Returned to URHP Verification Queue"]
    end

    A_OpenModal --> S_CheckStatus
    A_Submit --> S_DeleteOld
    S_DeleteOld --> S_SaveNew
    S_SaveNew --> S_ResetStatus
    S_ResetStatus --> S_Flash
    S_Flash --> EndNode([Resubmission Queued])
```

---

### UCD010: Manage Room Inventory & Vacancies

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenRoomMgr["Navigate to Room Management Section"]
        A_OpenRoomMgr --> A_ChooseOp{"Select Action"}
        A_ChooseOp -->|Auto-Generate| A_ClickAuto["Click 'Auto-Generate Rooms'"]
        A_ChooseOp -->|Custom Room| A_EnterCustom["Enter Room Title & Capacity (1–6)"]
        A_EnterCustom --> A_SaveCustom["Save Custom Room"]
        A_ChooseOp -->|Assign Tenant| A_PickStudent["Choose Student, Toggle Private Flag & Submit"]
        A_ChooseOp -->|Checkout Tenant| A_ClickRemove["Click 'Remove Tenant'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_AutoCreate["Create Bedrooms Based on Property room_count (Capacity=2)"]
        S_InsertCustom["Insert Custom PropertyRoom Record"]
        S_CheckCap{"Capacity Available in Target Property?"}
        S_AssignTenant["Insert Record into room_tenants"]
        S_UpdatePrivate["If Private, Update PropertyRoom is_private=true"]
        S_DeleteTenant["Delete room_tenants Record"]
        S_ResetPrivate["If Room Empty, Reset is_private=false"]
        S_Error["Display Capacity or Property Conflict Alert"]
        S_Flash["Flash Confirmation Notice"]
    end

    A_ClickAuto --> S_AutoCreate
    A_SaveCustom --> S_InsertCustom
    S_AutoCreate --> S_Flash
    S_InsertCustom --> S_Flash
    A_PickStudent --> S_CheckCap
    S_CheckCap -->|Pass| S_AssignTenant
    S_CheckCap -->|Conflict| S_Error
    S_AssignTenant --> S_UpdatePrivate
    S_UpdatePrivate --> S_Flash
    A_ClickRemove --> S_DeleteTenant
    S_DeleteTenant --> S_ResetPrivate
    S_ResetPrivate --> S_Flash
    S_Flash --> EndNode([Room Inventory Updated])
    S_Error --> EndNode
```

---

### UCD011: Verify Rental Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: URHP Admin"]
        A_Start([Start]) --> A_OpenPipeline["Open Verification Pipeline (/upnr/verification)"]
        A_OpenPipeline --> A_AuditDoc["Click Utility Bill Link to Audit Ownership"]
        A_AuditDoc --> A_Decision{"Verification Decision"}
        A_Decision -->|Approve| A_ClickApprove["Click 'Approve Listing'"]
        A_Decision -->|Reject| A_EnterReason["Enter Rejection Reason in Modal & Confirm"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ServeDoc["Serve Verification File Stream from Secure Storage"]
        S_Approve["Update Property status = 'verified' (Goes Live)"]
        S_Reject["Update Property status = 'rejected' & Record Reason"]
        S_SendChat["Auto-Create Formal Notification in Landlord Chat Thread"]
        S_Flash["Display Admin Confirmation Notice"]
    end

    A_AuditDoc --> S_ServeDoc
    A_ClickApprove --> S_Approve
    A_EnterReason --> S_Reject
    S_Approve --> S_Flash
    S_Reject --> S_SendChat
    S_SendChat --> S_Flash
    S_Flash --> EndNode([Listing Verified])
```

---

### UCD012: Audit Landlord Directory

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: URHP Admin"]
        A_Start([Start]) --> A_OpenDirectory["Navigate to /upnr/landlords"]
        A_OpenDirectory --> A_Search["Search by Name, Email, or Contact Number"]
        A_Search --> A_Inspect["Inspect Landlord Portfolios and Units Count"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Query["Query users Table (role = 'landlord') with withCount('properties')"]
        S_Render["Render Paginated Landlord Registry Table"]
    end

    A_OpenDirectory --> S_Query
    A_Search --> S_Query
    S_Query --> S_Render
    S_Render --> A_Inspect
    A_Inspect --> EndNode([Directory Inspected])
```

---

### UCD013: Submit Room Tenancy Application

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenModal["Open Property Detail Modal from Directory"]
        A_OpenModal --> A_SelectRoom["Select Available Room from Inventory List"]
        A_SelectRoom --> A_EnterDates["Set Check-In & Check-Out Dates"]
        A_EnterDates --> A_TogglePrivate["Check Private Room Box (Optional)"]
        A_TogglePrivate --> A_SubmitApp["Submit Tenancy Application"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ValidateDates["Validate Dates: check_in >= today, check_out > check_in"]
        S_ValidateGender["Check Student Gender Against Property Policy"]
        S_CheckDup{"Existing Pending Application?"}
        S_InsertApp["Insert RentalApplication Record (status = 'pending')"]
        S_SendContext["Auto-Send Contextual Inquiry Card into Landlord Chat"]
        S_Flash["Display Application Confirmation Banner"]
        S_Error["Display Validation / Gender Error"]
    end

    A_SubmitApp --> S_ValidateDates
    S_ValidateDates --> S_ValidateGender
    S_ValidateGender -->|Pass| S_CheckDup
    S_ValidateGender -->|Fail| S_Error
    S_CheckDup -->|No| S_InsertApp
    S_CheckDup -->|Yes| S_Error
    S_Error --> A_OpenModal
    S_InsertApp --> S_SendContext
    S_SendContext --> S_Flash
    S_Flash --> EndNode([Application Submitted])
```

---

### UCD014: Review Tenancy Application

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenQueue["Inspect Pending Tenancy Applications Queue"]
        A_OpenQueue --> A_ReviewApplicant["Inspect Student Details, Room, Dates, and Type"]
        A_ReviewApplicant --> A_Decision{"Landlord Decision"}
        A_Decision -->|Offer Contract| A_ApproveApp["Click 'Offer Contract'"]
        A_Decision -->|Reject| A_RejectApp["Click 'Reject Application' with Optional Notes"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckAssigned{"Is Student Already Assigned Elsewhere?"}
        S_OfferContract["Update RentalApplication status = 'contract_offered'"]
        S_RejectAppStatus["Update RentalApplication status = 'rejected'"]
        S_NotifyStudent["Dispatch Contract Offer Notice via Chat & Notification"]
        S_Flash["Display Operation Confirmation Banner"]
        S_Error["Alert: Student is already assigned to an accommodation"]
    end

    A_ApproveApp --> S_CheckAssigned
    A_RejectApp --> S_RejectAppStatus
    S_CheckAssigned -->|No| S_OfferContract
    S_CheckAssigned -->|Yes| S_Error
    S_Error --> A_OpenQueue
    S_OfferContract --> S_NotifyStudent
    S_RejectAppStatus --> S_NotifyStudent
    S_NotifyStudent --> S_Flash
    S_Flash --> EndNode([Application Processed])
```

---

### UCD015: Sign Digital Tenancy Agreement

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenContract["Open Contract Offer View (/rental-applications/{id}/contract)"]
        A_OpenContract --> A_ReviewTerms["Review Clauses, House Rules & Deposit Requirements"]
        A_ReviewTerms --> A_Sign["Type Legal Signature Name & Check Acknowledgment"]
        A_Sign --> A_Submit["Click 'Sign and Accept Agreement'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_LoadApp["Retrieve Application with Room & Property Details"]
        S_ValidateSig{"Signature Name & Checkbox Provided?"}
        S_RecordSig["Record student_signature_name, agreed_at Timestamp & Client IP"]
        S_UpdateStatus["Update application status = 'awaiting_deposit'"]
        S_Notify["Dispatch Notification to Landlord"]
        S_Redirect["Redirect to Deposit Payment Section"]
        S_Error["Display Incomplete Signature Alert"]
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
    S_Redirect --> EndNode([Agreement Signed])
```

---

### UCD016: Manage Tenancy Deposit

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord"]
        A_Start([Start]) --> A_Branch{"Actor Role?"}
        A_Branch -->|Student| A_UploadReceipt["Upload Deposit Transfer Receipt (/pay-deposit)"]
        A_UploadReceipt --> A_SubmitReceipt["Submit Deposit Slip"]
        A_Branch -->|Landlord| A_AuditReceipt["Inspect Deposit Slip on Dashboard"]
        A_AuditReceipt --> A_AuditChoice{"Decision"}
        A_AuditChoice -->|Verify| A_ClickVerify["Click 'Verify Deposit'"]
        A_AuditChoice -->|Reject| A_ClickReject["Click 'Reject Deposit' with Reason"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_SaveReceipt["Store Receipt & Update deposit_status='submitted'"]
        S_LockProp["Acquire Pessimistic Lock on Parent Property"]
        S_CheckAssigned{"Student Already Residing Elsewhere?"}
        S_EnrollTenant["Create room_tenants Record & Update LifestyleProfile Location"]
        S_ApproveApp["Update application status='approved', deposit_status='verified'"]
        S_RejectApp["Update deposit_status='rejected', Record Notes & Notify Student"]
        S_Error["Display Tenancy Conflict Alert"]
        S_NotifyStudent["Dispatch Tenancy Activation Notice to Student"]
    end

    A_SubmitReceipt --> S_SaveReceipt
    S_SaveReceipt --> EndReceipt([Deposit Submitted])
    A_ClickVerify --> S_LockProp
    S_LockProp --> S_CheckAssigned
    S_CheckAssigned -->|No| S_EnrollTenant
    S_CheckAssigned -->|Yes| S_Error
    S_EnrollTenant --> S_ApproveApp
    S_ApproveApp --> S_NotifyStudent
    S_NotifyStudent --> EndActive([Tenancy Activated])
    A_ClickReject --> S_RejectApp
    S_RejectApp --> EndReject([Deposit Rejected & Re-upload Requested])
    S_Error --> EndReject
```

---

### UCD017: View Active Accommodation Details

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenPortal["Navigate to /my-accommodation"]
        A_OpenPortal --> A_ReviewRoom["Review Room Allocation & Landlord Contact Info"]
        A_ReviewRoom --> A_ReviewHousemates["Inspect Co-Tenants List & Room Occupancies"]
        A_ReviewHousemates --> A_ReviewFinancials["Inspect Rent Per Share & Monthly Due Breakdown"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Query["Query room_tenants for Authenticated User ID"]
        S_CheckTenancy{"Active Tenancy Exists?"}
        S_CalculateShares["Calculate Rent Per Share: monthly_rent / total_shares"]
        S_RenderFull["Render Comprehensive Tenancy Portal"]
        S_RenderEmpty["Render Vacant Prompt: Browse Directory to Apply"]
    end

    A_OpenPortal --> S_Query
    S_Query --> S_CheckTenancy
    S_CheckTenancy -->|Yes| S_CalculateShares
    S_CheckTenancy -->|No| S_RenderEmpty
    S_CalculateShares --> S_RenderFull
    S_RenderFull --> EndNode([Tenancy Details Inspected])
    S_RenderEmpty --> EndNode
```

---

### UCD018: Submit Monthly Rent Payment Slip

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenRent["Open Rent Ledger Portal (/student/my-accommodation)"]
        A_OpenRent --> A_SelectMonth["Select Billing Month (YYYY-MM) & Amount"]
        A_SelectMonth --> A_UploadSlip["Upload Bank Transfer Payment Receipt Slip"]
        A_UploadSlip --> A_SubmitSlip["Submit Monthly Rent Slip"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ValidateSlip["Validate Slip File (PDF, JPEG, PNG max 5MB)"]
        S_CheckPaid{"Month Already Paid?"}
        S_SaveRecord["Upsert monthly_rent_records (status='pending', payment_slip)"]
        S_NotifyLandlord["Dispatch In-App Notification to Landlord"]
        S_SuccessNotice["Display Success: Rent Slip Submitted"]
        S_DuplicateAlert["Display Error: Payment for Month Already Verified"]
    end

    A_SubmitSlip --> S_ValidateSlip
    S_ValidateSlip --> S_CheckPaid
    S_CheckPaid -->|No| S_SaveRecord
    S_CheckPaid -->|Yes| S_DuplicateAlert
    S_SaveRecord --> S_NotifyLandlord
    S_NotifyLandlord --> S_SuccessNotice
    S_SuccessNotice --> EndNode([Rent Slip Submitted])
    S_DuplicateAlert --> EndNode
```

---

### UCD019: Manage Monthly Rent Payment Ledger

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenLedger["Open Rent Ledger (/landlord/properties/{id}/rent-ledger)"]
        A_OpenLedger --> A_FilterMonth["Filter by Billing Month & Tenant"]
        A_FilterMonth --> A_InspectRecord["Inspect Tenant Payment Slip"]
        A_InspectRecord --> A_Decision{"Action"}
        A_Decision -->|Verify| A_ClickVerify["Click 'Verify Payment'"]
        A_Decision -->|Manual Paid| A_ManualPaid["Mark Paid Directly (Cash/Offline)"]
        A_Decision -->|Reject| A_ClickReject["Reject Slip with Reason Note"]
        A_Decision -->|Revert| A_Revert["Revert Status to Unpaid"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_RetrieveRecords["Query monthly_rent_records for Property Tenants"]
        S_UpdatePaid["Update status='paid', paid_at=now()"]
        S_UpdateReject["Update status='unpaid', rejection_notes"]
        S_RevertUnpaid["Update status='unpaid', paid_at=null"]
        S_NotifyTenant["Dispatch Notification to Respective Tenant"]
        S_FlashMsg["Flash Ledger Updated Notice"]
    end

    A_OpenLedger --> S_RetrieveRecords
    A_ClickVerify --> S_UpdatePaid
    A_ManualPaid --> S_UpdatePaid
    A_ClickReject --> S_UpdateReject
    A_Revert --> S_RevertUnpaid
    S_UpdatePaid --> S_NotifyTenant
    S_UpdateReject --> S_NotifyTenant
    S_RevertUnpaid --> S_FlashMsg
    S_NotifyTenant --> S_FlashMsg
    S_FlashMsg --> EndNode([Rent Ledger Updated])
```

---

### UCD020: Set Lifestyle Preferences

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenMatchBoard["Navigate to /housemates"]
        A_OpenMatchBoard --> A_OpenModal["Click 'Edit Matching Profile'"]
        A_OpenModal --> A_EnterHabits["Select 8 Lifestyle Habits: Sleep, Clean, Smoke, Study, AC, Guest, Cook, Commute"]
        A_EnterHabits --> A_Save["Save Profile"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Enumerations"]
        S_SaveProfile["Execute updateOrCreate on lifestyle_profiles"]
        S_Flash["Display Success Alert: Matching Profile Updated"]
    end

    A_Save --> S_Validate
    S_Validate --> S_SaveProfile
    S_SaveProfile --> S_Flash
    S_Flash --> EndNode([Preferences Stored])
```

---

### UCD021: Update Lifestyle Priority Weights

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenPriorities["Open Priority Weights Configuration"]
        A_OpenPriorities --> A_AdjustSliders["Set Weights (1=Low, 2=Medium, 3=High) for 8 Dimensions"]
        A_AdjustSliders --> A_SaveWeights["Click 'Update Priorities'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Integer Range (1, 2, or 3)"]
        S_UpdateCols["Update weight_* Columns in lifestyle_profiles"]
        S_Recompute["Re-Rank Candidate Collection Dynamically"]
        S_Flash["Display Confirmation Notification"]
    end

    A_SaveWeights --> S_Validate
    S_Validate --> S_UpdateCols
    S_UpdateCols --> S_Recompute
    S_Recompute --> S_Flash
    S_Flash --> EndNode([Priorities Updated])
```

---

### UCD022: View Compatible Housemates

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student"]
        A_Start([Start]) --> A_OpenBoard["Navigate to /housemates"]
        A_OpenBoard --> A_InspectRanks["Review Ranked Candidates Sorted by Match %"]
        A_InspectRanks --> A_InspectBreakdown["Review Match / Conflict Badges Across 8 Dimensions"]
        A_InspectBreakdown --> A_ViewUnit["Click 'View Target Unit' to Inspect Chosen Accommodation"]
        A_InspectBreakdown --> A_InitiateChat["Click 'Chat with Candidate' to Inquire"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_FetchSelf["Fetch Student Lifestyle Profile & Weights"]
        S_QueryCandidates["Query Candidates: where gender == student gender (Strict Isolation)"]
        S_NormalizeWeights["Normalize Weights: w_i = p_i / sum(p_1 .. p_8)"]
        S_ComputeScore["Compute Compatibility Score = sum(w_i * sim_i) * 100"]
        S_SortDesc["Sort Candidates in Descending Order of Compatibility"]
        S_RenderBoard["Render Matching Board Cards with Compatibility Badges"]
    end

    A_OpenBoard --> S_FetchSelf
    S_FetchSelf --> S_QueryCandidates
    S_QueryCandidates --> S_NormalizeWeights
    S_NormalizeWeights --> S_ComputeScore
    S_ComputeScore --> S_SortDesc
    S_SortDesc --> S_RenderBoard
    S_RenderBoard --> A_InspectRanks
    A_InitiateChat --> EndNode([Inquiry Initiated])
```

---

### UCD023: Send In-App Message

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_ClickChat["Click 'Chat' from Listing, Housemate Card, or Inbox"]
        A_ClickChat --> A_InspectContext["Review Floating Context Card in Chat Header"]
        A_InspectContext --> A_TypeMessage["Type Message Text"]
        A_TypeMessage --> A_Send["Click 'Send'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_FindOrCreate["Find Existing Conversation or Create New Record"]
        S_ResolveCard["Resolve inquiry_type and ref_id to Render Context Banner"]
        S_SaveMessage["Insert Record into messages Table (user_id, body, is_read=0)"]
        S_TouchConv["Update Conversation updated_at Timestamp"]
        S_AppendThread["Append Message to Real-Time View & Mark Read"]
    end

    A_ClickChat --> S_FindOrCreate
    S_FindOrCreate --> S_ResolveCard
    S_ResolveCard --> A_InspectContext
    A_Send --> S_SaveMessage
    S_SaveMessage --> S_TouchConv
    S_TouchConv --> S_AppendThread
    S_AppendThread --> EndNode([Message Delivered])
```

---

### UCD024: Manage In-App Notifications

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_ClickBell["Click Notification Bell in Header"]
        A_ClickBell --> A_ViewList["Browse Unread Alerts Dropdown"]
        A_ViewList --> A_Choice{"Action"}
        A_Choice -->|Select Alert| A_ClickAlert["Click Specific Notification"]
        A_Choice -->|Mark All| A_MarkAll["Click 'Mark All as Read'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_FetchAlerts["Query Database notifications for User (read_at IS NULL)"]
        S_RenderDropdown["Render Alert Summaries & Counter Badge"]
        S_MarkOne["Update Selected Notification read_at = now()"]
        S_MarkAllRecs["Update All Unread notifications read_at = now()"]
        S_DecrementBadge["Decrement Unread Badge Counter"]
        S_ResetBadge["Reset Badge Counter to Zero"]
        S_Navigate["Navigate to Related Entity (Contract, Deposit, Message)"]
    end

    A_ClickBell --> S_FetchAlerts
    S_FetchAlerts --> S_RenderDropdown
    S_RenderDropdown --> A_ViewList
    A_ClickAlert --> S_MarkOne
    S_MarkOne --> S_DecrementBadge
    S_DecrementBadge --> S_Navigate
    A_MarkAll --> S_MarkAllRecs
    S_MarkAllRecs --> S_ResetBadge
    S_Navigate --> EndNode([Notification Handled])
    S_ResetBadge --> EndNode
```

---

# Section 2: Class Diagram (Domain Model & Controllers)

```mermaid
classDiagram
    %% Domain Models
    class User {
        +int id
        +string name
        +string email
        +string role
        +string gender
        +string phone_number
        +string student_id
        +properties() HasMany
        +roomTenant() HasOne
    }

    class Property {
        +int id
        +int user_id
        +string title
        +string address
        +decimal monthly_rent
        +decimal distance_km
        +string gender_preference
        +string verification_document
        +string status
        +string rejection_reason
        +landlord() BelongsTo
        +rooms() HasMany
        +allTenants() HasMany
        +rentalApplications() HasMany
        +scopeForStudentGender(query, gender)
        +getEffectiveGenderPreferenceAttribute() string
        +isLockedByTenants() bool
    }

    class PropertyRoom {
        +int id
        +int property_id
        +string room_name
        +int capacity
        +bool is_private
        +property() BelongsTo
        +tenants() HasMany
        +getVacanciesCountAttribute() int
    }

    class RoomTenant {
        +int id
        +int property_room_id
        +int property_id
        +int user_id
        +int share_count
        +datetime joined_at
        +room() BelongsTo
        +property() BelongsTo
        +student() BelongsTo
    }

    class RentalApplication {
        +int id
        +int property_id
        +int room_id
        +int student_id
        +int landlord_id
        +date check_in_date
        +date check_out_date
        +bool is_private
        +string status
        +string landlord_notes
        +property() BelongsTo
        +room() BelongsTo
        +student() BelongsTo
        +landlord() BelongsTo
    }

    class LifestyleProfile {
        +int id
        +int user_id
        +string gender
        +string sleeping_routine
        +string cleanliness_level
        +string smoking_vaping
        +int weight_sleeping
        +int weight_cleanliness
        +user() BelongsTo
    }

    class Conversation {
        +int id
        +int sender_id
        +int receiver_id
        +messages() HasMany
    }

    class Message {
        +int id
        +int conversation_id
        +int user_id
        +string body
        +bool is_read
    }

    %% Controllers
    class RegisteredUserController {
        +create() View
        +store(Request) RedirectResponse
    }

    class ProfileController {
        +edit() View
        +update(Request) RedirectResponse
    }

    class PropertyController {
        +index() View
        +store(Request) RedirectResponse
        +directory(Request) View
        +adminIndex() View
        +approve(id) RedirectResponse
        +reject(Request, id) RedirectResponse
        +adminLandlords(Request) View
        +resubmit(Request, id) RedirectResponse
    }

    class RoomManagementController {
        +autoGenerateRooms(Property) RedirectResponse
        +storeRoom(Request, Property) RedirectResponse
        +assignTenant(Request, PropertyRoom) RedirectResponse
        +removeTenant(RoomTenant) RedirectResponse
    }

    class RentalApplicationController {
        +store(Request) RedirectResponse
        +approve(id) RedirectResponse
        +reject(Request, id) RedirectResponse
    }

    class LifestyleProfileController {
        +index() View
        +store(Request) RedirectResponse
    }

    class StudentAccommodationController {
        +index() View
    }

    class ChatController {
        +index(Request, id) View
        +startOrOpen(Request, receiverId) RedirectResponse
        +sendMessage(Request, id) RedirectResponse
    }

    %% Associations
    User "1" --> "0..*" Property : owns
    User "1" --> "0..*" RoomTenant : occupies
    User "1" --> "0..*" LifestyleProfile : creates
    User "1" --> "0..*" RentalApplication : submits
    Property "1" *-- "*" PropertyRoom : contains
    Property "1" --> "*" RoomTenant : houses
    Property "1" --> "*" RentalApplication : receives
    PropertyRoom "1" *-- "*" RoomTenant : accommodates
    Conversation "1" *-- "*" Message : contains
    User "1" --> "*" Conversation : participates

    PropertyController ..> Property : manages
    RoomManagementController ..> PropertyRoom : configures
    RentalApplicationController ..> RentalApplication : processes
    LifestyleProfileController ..> LifestyleProfile : evaluates
    StudentAccommodationController ..> RoomTenant : calculates
    ChatController ..> Conversation : manages
```

---

# Section 3: System Sequence Diagrams (SSD)

### SSD001: Register User Account

> **Specification vs Implementation Conformance Note (UC001):**
> 1. **Intended SRS Requirement (docs/SRS.md:521-523):** Student registration is strictly restricted to `@student.uitm.edu.my` domains (rejecting non-institutional Google accounts per Exception E1), and extracts a strictly validated 10-digit Student ID.
> 2. **Current Implemented Behavior (GoogleAuthController.php:44-108):** The shared Google OAuth callback (`routes/auth.php:15-20`) does not reject personal Google accounts; it assigns `@student.uitm.edu.my` to role `student` and other Google domains to role `landlord` (redirecting to `/landlord/complete-profile`). Student ID extraction uses `preg_match('/\d+/', ...)` (first digit sequence without 10-digit length enforcement). When patronymic gender classification yields no gender, the student is redirected to `/student/gender-selection` (`student.gender.select`) before proceeding to the directory.
> 3. **Status:** This architectural conformance gap remains OPEN pending a future product decision on whether to implement a dedicated student SSO callback / domain rejection check or adjust the SRS requirement.

```mermaid
sequenceDiagram
    autonumber
    actor Guest as Student / Landlord
    participant System as :System

    Guest->>System: openRegistrationPage()
    System-->>Guest: displayRegistrationOptions()

    alt Landlord Registration (Email & OTP Flow)
        Guest->>System: submitLandlordDetails(name, email, phone, password)
        alt Syntax or Duplicate Email Error
            System-->>Guest: displayError("Email already registered or invalid input format")
        else Valid Registration Details
            System->>System: generateOtpAndStoreInSession(otpCode, expires_in=15m)
            System->>System: dispatchVerificationEmail(email, otpCode)
            System-->>Guest: renderOtpVerificationScreen()
            loop OTP Verification & Resend Handling
                alt Enter Invalid OTP Code
                    Guest->>System: submitOtpCode(invalidCode)
                    System-->>Guest: displayError("Invalid verification code. Please check email or click resend.")
                else OTP Code Expired
                    Guest->>System: requestOtpResend()
                    System->>System: generateNewOtpAndStoreInSession(expires_in=15m)
                    System->>System: dispatchVerificationEmail(email, newOtpCode)
                    System-->>Guest: renderOtpVerificationScreen(notice="New code dispatched")
                else Enter Valid OTP Code
                    Guest->>System: submitOtpCode(validCode)
                    System->>System: insertUserRecord(role="landlord", email_verified_at=now())
                    System->>System: authenticateSession()
                    System-->>Guest: redirectWithSuccess("/landlord/dashboard")
                end
            end
        end
    else Student Registration (Google SSO Flow)
        Guest->>System: signInWithGoogle(oauthToken)
        System->>System: authenticateOAuthToken()
        alt Non-Institutional Email (Current Implementation Gap)
            Note over System,Guest: SRS UC001 (E1) requires rejecting non-@student.uitm.edu.my domains.<br/>Current GoogleAuthController assigns non-student domains to Landlord.
            System->>System: assignRole("landlord")
            System-->>Guest: redirectWithNotice("/landlord/complete-profile")
        else Institutional Student Email (@student.uitm.edu.my)
            Note over System: Student ID: SRS specifies 10-digit ID; controller extracts /\d+/ without length check.
            System->>System: extractDigitsAsStudentId()
            System->>System: detectGenderFromName(BIN / BINTI)
            System->>System: createOrUpdateStudent(role="student", email_verified_at=now())
            System->>System: authenticateSession()
            alt Gender Detected from Patronymic
                System-->>Guest: redirectWithSuccess("/student/directory")
            else Gender Undetected (Missing Patronymic)
                System-->>Guest: redirectWithNotice("/student/gender-selection")
                Guest->>System: selectGender(gender="male" | "female")
                System->>System: updateStudentGender(gender)
                System-->>Guest: redirectWithSuccess("/student/directory")
            end
        end
    end
```

---

### SSD002: View Profile

```mermaid
sequenceDiagram
    autonumber
    actor User as Authenticated User
    participant System as :System

    User->>System: requestProfileView()
    System->>System: fetchUserRecord(Auth::id)
    System-->>User: renderProfileScreen(name, email, role, phone, student_id)
```

---

### SSD003: Update Profile

```mermaid
sequenceDiagram
    autonumber
    actor User as Authenticated User
    participant System as :System

    User->>System: updateProfile(name, phone_number, avatar, newPassword)
    alt Valid Inputs & Unique Contact
        System->>System: updateUserRecord()
        System-->>User: displaySuccessAlert("Profile updated successfully")
    else Validation Error
        System-->>User: displayError("Invalid phone number or unsupported avatar file")
    end
```

---

### SSD004: Verify Landlord Identity (Biometric e-KYC)

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: submitBiometricVerification(mykad_image, selfie_snapshot)
    System->>System: validateImageFiles(maxSize=5MB)
    System->>System: calculateFacialSimilarity(mykad_image, selfie_snapshot)
    alt Similarity Score >= 80% (Pass)
        System->>System: updateIdentityStatus(verified=true, method="biometric")
        System-->>Landlord: renderSuccess("Biometric identity verified successfully. Verified badge granted.")
    else Similarity Score < 80% (Fail)
        System-->>Landlord: displayError("Facial similarity did not meet threshold. Retake selfie or request manual review.")
        opt Landlord Requests Manual Review
            Landlord->>System: requestManualReview()
            System->>System: queueForAdminReview(status="pending_manual_review")
            System-->>Landlord: displayNotice("Verification queued for URHP Admin review.")
        end
    end
```

---

### SSD005: Create Rental Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: submitRentalListing(title, address, rent, distance, rooms, docFile, photos, video)
    alt Missing Utility Bill or Photos
        System-->>Landlord: displayError("Proof of ownership & photos are required")
    else Files Exceed Permissible Size
        System-->>Landlord: displayError("Document exceeds 5MB or video exceeds 25MB")
    else Form Valid
        System->>System: storeUtilityBill("verification_documents/")
        System->>System: storePhotos("properties/images/")
        System->>System: insertPropertyRecord(status='pending')
        System-->>Landlord: redirectWithNotice("Listing queued for URHP review")
    end
```

---

### SSD006: View Rental Listings

```mermaid
sequenceDiagram
    autonumber
    actor User as Student / Landlord / Admin
    participant System as :System

    User->>System: requestRentalCatalog(keyword, budget, distance, sortOption)
    System->>System: applyRoleAndGenderQueryScopes()
    System->>System: applyBudgetFormula((monthly_rent / capacity) <= budget)
    System->>System: paginateResults()
    System-->>User: renderPaginatedListingCards(properties)
```

---

### SSD007: Update Rental Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: updateListing(property_id, newRent, newFurnishing, photos, rules)
    alt Landlord != Property Owner and Not Admin
        System-->>Landlord: abortUnauthorized(403)
    else Update Valid
        System->>System: updatePropertyRecord()
        System-->>Landlord: flashSuccess("Listing updated successfully")
    end
```

---

### SSD008: Delete Rental Listing

```mermaid
sequenceDiagram
    autonumber
    actor User as Landlord / Admin
    participant System as :System

    User->>System: deleteListing(property_id)
    alt Active Tenants Exist in room_tenants
        System-->>User: displayError("Cannot delete property with active student tenants")
    else No Active Tenants
        System->>System: deleteMediaFilesFromDisk()
        System->>System: deletePropertyAndRooms()
        System-->>User: flashSuccess("Property listing deleted successfully")
    end
```

---

### SSD009: Resubmit Rejected Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: resubmitListing(property_id, newUtilityBillFile)
    alt Landlord != Property Owner
        System-->>Landlord: abortUnauthorized(403)
    else File Format Invalid
        System-->>Landlord: displayError("Must be PDF, JPG, or PNG document")
    else Valid Resubmission
        System->>System: deleteOldFileFromDisk()
        System->>System: storeNewFile()
        System->>System: updatePropertyStatus(status='pending', rejection_reason=null)
        System-->>Landlord: flashSuccess("Listing re-submitted to URHP queue")
    end
```

---

### SSD010: Manage Room Inventory & Vacancies

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Auto-Generate Standard Rooms
        Landlord->>System: autoGenerateRooms(property_id)
        System->>System: createBedroomsBasedOnRoomCount(capacity=2)
        System-->>Landlord: flashSuccess("Rooms generated successfully")
    else Add Custom Room
        Landlord->>System: addCustomRoom(property_id, room_name, capacity)
        System->>System: insertPropertyRoomRecord()
        System-->>Landlord: flashSuccess("Custom room added successfully")
    else Assign Student Tenant
        Landlord->>System: assignTenant(room_id, student_id, is_private)
        alt Room Reached Max Capacity
            System-->>Landlord: displayError("Room has reached maximum capacity")
        else Student Already Assigned in Same Property
            System-->>Landlord: displayError("Student already assigned to room in this property")
        else Valid Assignment
            System->>System: insertRoomTenant(share_count)
            opt is_private == true
                System->>System: updatePropertyRoom(is_private=true)
            end
            System-->>Landlord: flashSuccess("Student assigned successfully")
        end
    else Remove / Checkout Tenant
        Landlord->>System: removeTenant(tenant_id)
        System->>System: deleteRoomTenantRecord()
        opt Room Occupants == 0
            System->>System: resetPropertyRoom(is_private=false)
        end
        System-->>Landlord: flashSuccess("Student removed from tenancy")
    end
```

---

### SSD011: Verify Rental Listing

```mermaid
sequenceDiagram
    autonumber
    actor Admin as URHP Admin
    participant System as :System

    Admin->>System: openVerificationPipeline()
    System-->>Admin: renderPendingListingsWithUtilityBills()

    alt Approve Property
        Admin->>System: approveProperty(property_id)
        System->>System: updatePropertyStatus('verified')
        System-->>Admin: flashSuccess("Property approved and is now LIVE!")
    else Reject Property
        Admin->>System: rejectProperty(property_id, rejection_reason)
        System->>System: updatePropertyStatus('rejected', rejection_reason)
        System->>System: autoCreateChatMessageInLandlordThread(noticeBody)
        System-->>Admin: flashSuccess("Property rejected and reason sent to landlord chat")
    end
```

---

### SSD012: Audit Landlord Directory

```mermaid
sequenceDiagram
    autonumber
    actor Admin as URHP Admin
    participant System as :System

    Admin->>System: requestLandlordRegistry(searchKeyword)
    System->>System: queryLandlordsWithPropertyCounts()
    System-->>Admin: renderLandlordTable(landlords)
```

---

### SSD013: Submit Room Tenancy Application

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitRoomApplication(room_id, check_in, check_out, is_private, message)
    alt Gender Policy Violation
        System-->>Student: displayError("Unauthorized: Accommodation restricted by gender policy")
    else Duplicate Application
        System-->>Student: displayError("You already have a pending application for this room")
    else Dates Invalid (check_in < today or check_out <= check_in)
        System-->>Student: displayError("Invalid check-in / check-out dates")
    else Application Valid
        System->>System: insertRentalApplication(status='pending')
        System->>System: dispatchContextualMessageToLandlordChat(propertyCard)
        System-->>Student: displaySuccess("Application submitted to landlord successfully")
    end
```

---

### SSD014: Review Tenancy Application

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: inspectPendingApplications()
    System-->>Landlord: renderPendingApplications(applications)

    alt Offer Contract
        Landlord->>System: offerContract(application_id)
        alt Student Already Assigned Elsewhere
            System-->>Landlord: displayError("Student already assigned to an accommodation")
        else Offer Valid
            System->>System: updateRentalApplication(status='contract_offered')
            System->>System: sendChatNotificationToStudent("Tenancy contract offered. Please review and sign.")
            System-->>Landlord: flashSuccess("Contract offered to student")
        end
    else Reject Tenancy Application
        Landlord->>System: rejectApplication(application_id, landlord_notes)
        System->>System: updateRentalApplication(status='rejected')
        System->>System: sendChatNotificationToStudent("Application rejected.")
        System-->>Landlord: flashSuccess("Application rejected")
    end
```

---

### SSD015: Sign Digital Tenancy Agreement

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: requestContractView(application_id)
    System->>System: fetchApplicationWithTerms(application_id)
    System-->>Student: renderContractForm(property, room, terms, house_rules, deposit_amount)
    Student->>System: signAgreement(application_id, signature_name, agree_checkbox)
    alt Missing Signature or Acknowledgment
        System-->>Student: displayError("Please provide legal name signature and accept agreement.")
    else Valid Signature
        System->>System: saveDigitalSignature(signature_name, timestamp, ip_address)
        System->>System: updateApplicationStatus("awaiting_deposit")
        System->>System: dispatchNotificationToLandlord()
        System-->>Student: redirectWithSuccess("Agreement signed successfully. Please upload deposit slip.")
    end
```

---

### SSD016: Manage Tenancy Deposit

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    actor Landlord as Landlord
    participant System as :System

    Student->>System: submitDepositReceipt(application_id, receipt_file)
    System->>System: storeReceiptFile(receipt_file)
    System->>System: updateDepositStatus("submitted")
    System-->>Student: flashSuccess("Deposit receipt submitted. Awaiting landlord verification.")

    Landlord->>System: auditDepositSlip(application_id)
    alt Verify Deposit
        Landlord->>System: verifyDeposit(application_id)
        System->>System: acquirePessimisticLock(property_id)
        alt Student Already Actively Assigned Globally
            System-->>Landlord: displayError("This student is already actively assigned to an accommodation.")
        else Valid Tenancy Activation
            System->>System: insertRoomTenant(share_count)
            System->>System: updateLifestyleProfileLocation(property_id, room_id)
            System->>System: updateApplication(status="approved", deposit_status="verified")
            System->>System: notifyStudentTenancyActive()
            System-->>Landlord: flashSuccess("Deposit verified! Student assigned to room.")
        end
    else Reject Deposit
        Landlord->>System: rejectDeposit(application_id, rejection_reason)
        System->>System: updateDepositStatus("rejected", rejection_reason)
        System->>System: notifyStudentDepositRejected(rejection_reason)
        System-->>Landlord: flashNotice("Deposit rejected. Student requested to re-upload.")
    end
```

---

### SSD017: View Active Accommodation Details

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: requestMyAccommodation()
    System->>System: queryRoomTenant(student_id)
    alt Active Tenancy Found
        System->>System: calculateTotalSharesAndRentPerShare()
        System->>System: eagerLoadPropertyLandlordAndHousemates()
        System-->>Student: renderAccommodationView(property, room, housemates, financials)
    else No Active Tenancy
        System-->>Student: renderVacantPrompt("You are not currently assigned to any room")
    end
```

---

### SSD018: Submit Monthly Rent Payment Slip

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitRentSlip(billing_month, amount, payment_slip_file)
    System->>System: validateReceiptFile(maxSize=5MB)
    System->>System: checkExistingRentRecord(room_tenant_id, billing_month)
    alt Month Already Marked Paid
        System-->>Student: displayError("Payment for this billing month is already verified.")
    else Valid Submission
        System->>System: storeReceiptFile(payment_slip_file)
        System->>System: upsertMonthlyRentRecord(status="pending")
        System->>System: dispatchNotificationToLandlord()
        System-->>Student: flashSuccess("Monthly rent slip submitted successfully. Awaiting verification.")
    end
```

---

### SSD019: Manage Monthly Rent Payment Ledger

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: requestRentLedger(property_id, billing_month)
    System->>System: fetchMonthlyRentRecords(property_id, billing_month)
    System-->>Landlord: renderLedgerTable(tenants, amounts, slips, statuses)

    alt Verify Submitted Slip
        Landlord->>System: verifyRentPayment(record_id)
        System->>System: updateRentRecord(status="paid", paid_at=now())
        System->>System: notifyTenantPaymentVerified()
        System-->>Landlord: flashSuccess("Payment verified successfully.")
    else Mark Paid Manually
        Landlord->>System: markManualPaid(room_tenant_id, billing_month, amount, method)
        System->>System: upsertRentRecord(status="paid", method=method)
        System-->>Landlord: flashSuccess("Tenant marked as paid.")
    else Reject Invalid Slip
        Landlord->>System: rejectRentSlip(record_id, reason)
        System->>System: updateRentRecord(status="unpaid", rejection_reason=reason)
        System->>System: notifyTenantSlipRejected(reason)
        System-->>Landlord: flashNotice("Payment slip rejected.")
    end
```

---

### SSD020: Set Lifestyle Preferences

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: submitLifestyleHabits(8Dimensions)
    System->>System: validateEnumerations()
    System->>System: updateOrCreateLifestyleProfile(Auth::id)
    System-->>Student: flashSuccess("Lifestyle preferences stored successfully")
```

---

### SSD021: Update Lifestyle Priority Weights

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: updatePriorityWeights(weight_1 .. weight_8)
    alt Invalid Priority Weight (!in [1,2,3])
        System-->>Student: displayError("Priority weights must be 1, 2, or 3")
    else Weights Valid
        System->>System: updateWeightColumnsInLifestyleProfiles()
        System-->>Student: flashSuccess("Priority weights updated successfully")
    end
```

---

### SSD022: View Compatible Housemates

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student
    participant System as :System

    Student->>System: requestMatchingBoard()
    System->>System: getAuthenticatedStudentProfile()
    alt Profile Incomplete
        System-->>Student: renderPrompt("Please complete profile first")
    else Profile Complete
        System->>System: queryCandidates(where gender == student_gender)
        System->>System: normalizeWeights(w_i = p_i / sum_p)
        loop For Each Candidate
            System->>System: computePairwiseSimilarity(sim_1 .. sim_8)
            System->>System: calculateScore = sum(w_i * sim_i) * 100
        end
        System->>System: sortCandidatesDescendingByScore()
        System-->>Student: renderRankedMatchBoard(candidates, matchBadges)
    end
```

---

### SSD023: Send In-App Message

```mermaid
sequenceDiagram
    autonumber
    actor Sender as Student / Landlord / Admin
    participant System as :System
    actor Receiver as Recipient User

    Sender->>System: openChat(receiver_id, inquiry_type, ref_id)
    System->>System: findOrCreateConversation(sender_id, receiver_id)
    opt inquiry_type Provided (property or housemate)
        System->>System: resolveContextMetadata()
    end
    System-->>Sender: renderChatInterface(thread, floatingContextCard)

    Sender->>System: sendMessage(conversation_id, messageText)
    System->>System: insertMessageRecord(body=messageText, is_read=false)
    System->>System: touchConversationTimestamp()
    System-->>Receiver: deliverMessageToRecipientInbox()
    System-->>Sender: appendMessageToThread()
```

---

### SSD024: Manage In-App Notifications

```mermaid
sequenceDiagram
    autonumber
    actor User as Student / Landlord / Admin
    participant System as :System

    User->>System: clickNotificationBell()
    System->>System: fetchUnreadNotifications(Auth::id)
    System-->>User: renderNotificationDropdown(notifications, unread_count)

    alt Select Specific Notification
        User->>System: openNotification(notification_id)
        System->>System: markAsRead(notification_id)
        System-->>User: redirectToTargetRoute(action_url)
    else Mark All as Read
        User->>System: markAllNotificationsAsRead()
        System->>System: updateAllUnreadToRead(Auth::id)
        System-->>User: refreshBadge(unread_count=0)
    end
```
