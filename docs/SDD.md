# Appendix A – Requirement Models (Mermaid.js & PlantUML Specification)

## Complete Architectural and Behavioral Models for UiTM Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`)

This document contains the complete collection of UML and behavioral models required by the UiTM CS266 Faculty SRS Guidelines (Appendix A). All diagrams are specified in clean, standardized **PlantUML** and **Mermaid.js** syntax and are fully compatible with **Draw.io** (`Arrange` -> `Insert` -> `Advanced` -> `PlantUML` or `Mermaid`).

---

# Table of Contents
1. [Master Use Case Diagram (Draw.io Specifications)](#1-master-use-case-diagram-drawio-specifications)
   - [1.1 PlantUML Specification (Native Draw.io Format)](#11-plantuml-specification-native-drawio-format)
   - [1.2 Mermaid.js Specification (Native Draw.io Format)](#12-mermaidjs-specification-native-drawio-format)
2. [Section 1: Business Activity Diagrams (Swimlane Format: Actor vs System)](#section-1-business-activity-diagrams-swimlane-format)
   - [UCD001: User Account Registration](#ucd001-user-account-registration)
   - [UCD002: View Profile](#ucd002-view-profile)
   - [UCD003: Update Profile](#ucd003-update-profile)
   - [UCD004: Create Rental Listing](#ucd004-create-rental-listing)
   - [UCD005: View Rental Listings](#ucd005-view-rental-listings)
   - [UCD006: Update Rental Listing](#ucd006-update-rental-listing)
   - [UCD007: Delete Rental Listing](#ucd007-delete-rental-listing)
   - [UCD008: Resubmit Rejected Listing](#ucd008-resubmit-rejected-listing)
   - [UCD009: Add Room Details](#ucd009-add-room-details)
   - [UCD010: Update Room Status](#ucd010-update-room-status)
   - [UCD011: Verify Rental Listing](#ucd011-verify-rental-listing)
   - [UCD012: View Landlord Directory](#ucd012-view-landlord-directory)
   - [UCD013: Submit Room Tenancy Application](#ucd013-submit-room-tenancy-application)
   - [UCD014: Review Tenancy Application](#ucd014-review-tenancy-application)
   - [UCD015: View Active Accommodation Details](#ucd015-view-active-accommodation-details)
   - [UCD016: Set Lifestyle Preferences](#ucd016-set-lifestyle-preferences)
   - [UCD017: Update Lifestyle Priorities](#ucd017-update-lifestyle-priorities)
   - [UCD018: View Compatible Housemates Matching Board](#ucd018-view-compatible-housemates-matching-board)
   - [UCD019: Send In-App Message](#ucd019-send-in-app-message)
3. [Section 2: Class Diagram (Domain Model & Controllers)](#section-2-class-diagram-domain-model--controllers)
4. [Section 3: System Sequence Diagrams (SSD)](#section-3-system-sequence-diagrams-ssd)
   - [SSD001 through SSD019](#ssd001-user-account-registration)

---

# 1. Master Use Case Diagram (Draw.io Specifications)

## 1.1 PlantUML Specification (Native Draw.io Format)

To render in Draw.io:
1. Open Draw.io $\rightarrow$ Click **Arrange** $\rightarrow$ **Insert** $\rightarrow$ **Advanced** $\rightarrow$ **PlantUML...**
2. Paste the snippet below and click **Insert**.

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

# Section 1: Business Activity Diagrams (Swimlane Format)

### UCD001: User Account Registration

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord"]
        A_Start([Start]) --> A_OpenReg["Open Registration Form (/register)"]
        A_OpenReg --> A_SelectRole["Select Role (Student / Landlord)"]
        A_SelectRole --> A_FillForm["Enter Name, Email, Phone, Password"]
        A_FillForm --> A_CheckRole{"Role == Student?"}
        A_CheckRole -->|Yes| A_EnterID["Enter 10-Digit UiTM Student ID"]
        A_CheckRole -->|No| A_Submit["Submit Form"]
        A_EnterID --> A_Submit
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Render["Render Registration View"]
        S_Validate["Validate Syntax, Domain & Student ID Regex"]
        S_CheckDomain{"@student.uitm.edu.my?"}
        S_DetectGender["Parse Patronymics (BIN/BINTI) for Gender"]
        S_CreateUser["Insert Record into users Table"]
        S_Redirect["Redirect to Login with Success Banner"]
        S_Error["Display Validation Error"]
    end

    A_OpenReg --> S_Render
    A_Submit --> S_Validate
    S_Validate -->|Valid| S_CheckDomain
    S_Validate -->|Invalid| S_Error
    S_CheckDomain -->|Pass| S_DetectGender
    S_CheckDomain -->|Fail| S_Error
    S_Error --> A_FillForm
    S_DetectGender --> S_CreateUser
    S_CreateUser --> S_Redirect
    S_Redirect --> EndNode([Registration Complete])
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
        A_OpenEdit --> A_ModifyFields["Modify Name, Phone Number, or Password"]
        A_ModifyFields --> A_Save["Click 'Save Changes'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_Validate["Validate Contact Format & Password Hash"]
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

### UCD004: Create Rental Listing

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
        S_Validate["Validate Inputs & File Constraints (max 5MB doc/img, 25MB video)"]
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

### UCD005: View Rental Listings

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Student / Landlord / URHP Admin"]
        A_Start([Start]) --> A_OpenDir["Open Property Catalog / Directory"]
        A_OpenDir --> A_SetFilters["Input Search Filters: Budget, Distance, Furnishing"]
        A_SetFilters --> A_SubmitQuery["Execute Filter Query"]
        A_SubmitQuery --> A_Browse["Inspect Paginated Property Cards"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_ResolveRole["Determine User Role & Gender"]
        S_ApplyGenderScope["Apply forStudentGender: Filter Out Opposite-Gender & Locked Units"]
        S_ApplyFilters["Calculate (monthly_rent / capacity) <= budget & distance"]
        S_Paginate["Sort Results & Paginate (9 or 12 per page)"]
    end

    A_OpenDir --> S_ResolveRole
    A_SubmitQuery --> S_ApplyGenderScope
    S_ApplyGenderScope --> S_ApplyFilters
    S_ApplyFilters --> S_Paginate
    S_Paginate --> A_Browse
    A_Browse --> EndNode([Directory Explored])
```

---

### UCD006: Update Rental Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenEdit["Select 'Edit Listing' from Dashboard"]
        A_OpenEdit --> A_Modify["Update Monthly Rent, Furnishing, or Details"]
        A_Modify --> A_Save["Save Updates"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckOwner["Verify Property user_id == Auth::id"]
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

### UCD007: Delete Rental Listing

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
        S_DeleteRecords["Delete Property & Cascaded Room Records"]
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

### UCD008: Resubmit Rejected Listing

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_ReadFeedback["Inspect Rejection Feedback in Chat / Dashboard"]
        A_ReadFeedback --> A_OpenModal["Open 'Resubmit Document' Modal"]
        A_OpenModal --> A_AttachNew["Attach Validated Utility Bill"]
        A_AttachNew --> A_Submit["Submit Resubmission"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckStatus{"Is Property Status == 'rejected'?"}
        S_DeleteOld["Delete Defective Document from Storage"]
        S_SaveNew["Save New Utility Bill to verification_documents/"]
        S_ResetStatus["Update Property status = 'pending'"]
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

### UCD009: Add Room Details

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_OpenRoomMgr["Navigate to Room Management Section"]
        A_OpenRoomMgr --> A_ChooseAction{"Select Addition Method"}
        A_ChooseAction -->|Auto-Generate| A_ClickAuto["Click 'Auto-Generate Rooms'"]
        A_ChooseAction -->|Custom Room| A_EnterCustom["Enter Room Title & Capacity (1–6)"]
        A_EnterCustom --> A_SaveCustom["Save Custom Room"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_AutoCreate["Create Master Bedroom & Bedroom N (Capacity = 2)"]
        S_InsertCustom["Insert Custom PropertyRoom Record"]
        S_RenderRooms["Render Updated Room Structure"]
    end

    A_ClickAuto --> S_AutoCreate
    A_SaveCustom --> S_InsertCustom
    S_AutoCreate --> S_RenderRooms
    S_InsertCustom --> S_RenderRooms
    S_RenderRooms --> EndNode([Rooms Configured])
```

---

### UCD010: Update Room Status

```mermaid
flowchart TD
    subgraph ActorSwimlane ["Actor: Landlord"]
        A_Start([Start]) --> A_SelectRoom["Select Room on Dashboard"]
        A_SelectRoom --> A_ChooseOp{"Select Action"}
        A_ChooseOp -->|Assign Student| A_PickStudent["Choose Student, Toggle Private Flag & Submit"]
        A_ChooseOp -->|Checkout Tenant| A_ClickRemove["Click 'Remove Tenant'"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckCap{"Capacity Available & Not Conflicted?"}
        S_AssignTenant["Insert Record into room_tenants"]
        S_UpdatePrivate["If Private, Update PropertyRoom is_private = true"]
        S_DeleteTenant["Delete room_tenants Record"]
        S_ResetPrivate["If Room Empty, Reset is_private = false"]
        S_Error["Display Capacity Conflict Alert"]
        S_Flash["Flash Confirmation Notice"]
    end

    A_PickStudent --> S_CheckCap
    S_CheckCap -->|Yes| S_AssignTenant
    S_CheckCap -->|No| S_Error
    S_AssignTenant --> S_UpdatePrivate
    S_UpdatePrivate --> S_Flash
    A_ClickRemove --> S_DeleteTenant
    S_DeleteTenant --> S_ResetPrivate
    S_ResetPrivate --> S_Flash
    S_Flash --> EndNode([Room Status Updated])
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

### UCD012: View Landlord Directory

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
        A_Decision -->|Approve| A_ApproveApp["Click 'Approve Application'"]
        A_Decision -->|Reject| A_RejectApp["Click 'Reject Application' with Optional Notes"]
    end

    subgraph SystemSwimlane [":System (uitm-rental-system)"]
        S_CheckAssigned{"Is Student Already Assigned Elsewhere?"}
        S_CreateTenant["Insert Record into room_tenants Table"]
        S_LockRoom["If Private, Update PropertyRoom is_private = true"]
        S_UpdateAppStatus["Update RentalApplication status = 'approved'"]
        S_RejectAppStatus["Update RentalApplication status = 'rejected'"]
        S_NotifyStudent["Dispatch Acceptance / Rejection Notice via Chat"]
        S_Flash["Display Operation Confirmation Banner"]
        S_Error["Alert: Student is already assigned to an accommodation"]
    end

    A_ApproveApp --> S_CheckAssigned
    A_RejectApp --> S_RejectAppStatus
    S_CheckAssigned -->|No| S_CreateTenant
    S_CheckAssigned -->|Yes| S_Error
    S_Error --> A_OpenQueue
    S_CreateTenant --> S_LockRoom
    S_LockRoom --> S_UpdateAppStatus
    S_UpdateAppStatus --> S_NotifyStudent
    S_RejectAppStatus --> S_NotifyStudent
    S_NotifyStudent --> S_Flash
    S_Flash --> EndNode([Application Processed])
```

---

### UCD015: View Active Accommodation Details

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

### UCD016: Set Lifestyle Preferences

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

### UCD017: Update Lifestyle Priorities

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

### UCD018: View Compatible Housemates Matching Board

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

### UCD019: Send In-App Message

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
    User "1" --> "*" Property : owns
    User "1" --> "0..1" RoomTenant : occupies
    User "1" --> "0..1" LifestyleProfile : creates
    User "1" --> "*" RentalApplication : submits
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

### SSD001: User Account Registration

```mermaid
sequenceDiagram
    autonumber
    actor Guest as Student / Landlord
    participant System as :System

    Guest->>System: submitRegistration(name, email, role, phone, student_id, password)
    alt Student with Non-UiTM Email Domain
        System-->>Guest: displayError("Requires official @student.uitm.edu.my email")
    else Invalid Student ID (not 10 digits)
        System-->>Guest: displayError("UiTM Student ID must consist of 10 digits")
    else Duplicate Email Detected
        System-->>Guest: displayError("Email is already registered")
    else Valid Registration
        System->>System: detectGenderFromName(name)
        System->>System: insertUserRecord(hashedPassword, detectedGender)
        System-->>Guest: redirectWithSuccess("Registration successful. Please login.")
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

    User->>System: updateProfile(name, phone_number, newPassword)
    alt Valid Inputs & Unique Contact
        System->>System: updateUserRecord()
        System-->>User: displaySuccessAlert("Profile updated successfully")
    else Validation Error
        System-->>User: displayError("Invalid phone number or mismatch password")
    end
```

---

### SSD004: Create Rental Listing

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

### SSD005: View Rental Listings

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

### SSD006: Update Rental Listing

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    Landlord->>System: updateListing(property_id, newRent, newFurnishing)
    alt Landlord != Property Owner
        System-->>Landlord: abortUnauthorized(403)
    else Update Valid
        System->>System: updatePropertyRecord()
        System-->>Landlord: flashSuccess("Listing updated successfully")
    end
```

---

### SSD007: Delete Rental Listing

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

### SSD008: Resubmit Rejected Listing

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
        System->>System: updatePropertyStatus(status='pending')
        System-->>Landlord: flashSuccess("Listing re-submitted to URHP queue")
    end
```

---

### SSD009: Add Room Details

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
    end
```

---

### SSD010: Update Room Status

```mermaid
sequenceDiagram
    autonumber
    actor Landlord as Landlord
    participant System as :System

    alt Assign Student Tenant
        Landlord->>System: assignTenant(room_id, student_id, is_private)
        alt Room Reached Max Capacity
            System-->>Landlord: displayError("Room has reached maximum capacity")
        else Student Already Assigned Elsewhere
            System-->>Landlord: displayError("Student already assigned to an accommodation")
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

### SSD012: View Landlord Directory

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

    alt Approve Tenancy Application
        Landlord->>System: approveApplication(application_id)
        alt Student Already Assigned Elsewhere
            System-->>Landlord: displayError("Student already assigned to an accommodation")
        else Approval Valid
            System->>System: insertRoomTenant(student_id, room_id, share_count)
            opt is_private == true
                System->>System: updatePropertyRoom(is_private=true)
            end
            System->>System: updateRentalApplication(status='approved')
            System->>System: sendChatNotificationToStudent("Congratulations! Application approved.")
            System-->>Landlord: flashSuccess("Application approved and student allocated")
        end
    else Reject Tenancy Application
        Landlord->>System: rejectApplication(application_id, landlord_notes)
        System->>System: updateRentalApplication(status='rejected')
        System->>System: sendChatNotificationToStudent("Application rejected.")
        System-->>Landlord: flashSuccess("Application rejected")
    end
```

---

### SSD015: View Active Accommodation Details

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

### SSD016: Set Lifestyle Preferences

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

### SSD017: Update Lifestyle Priorities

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

### SSD018: View Compatible Housemates Matching Board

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

### SSD019: Send In-App Message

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
