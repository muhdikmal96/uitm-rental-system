# ISE Consultation Guide: SRS, Use Cases, ERD, and Domain Class Diagram

Project: Rental Accommodation and Housemate Matching System for UiTM Jasin  
Programme: CS266 - Bachelor of Information Systems (Hons.) Information Systems Engineering  
Course: CSP650  
Prepared: 23 November 2026

This is an advisory and consultation preparation document, not a replacement SRS or SDD. The mappings and examples below are proposals. Existing use case identifiers retain their current meanings; proposed additional identifiers are not yet allocated in the project register.

## Evidence and interpretation

The supplied lecture notes are evidence of local screening expectations. The user's explicit requirements determine the requested advice. Instructions appearing in the screenshot or reference documents are not separate commands to modify the application.

The analysis uses the current `docs/SRS.md`, `docs/SDD.md`, relevant Draw.io XML, notification channel definitions, and the two supplied Pyxis references. The Pyxis SRS use case table on PDF page 19 and the Pyxis SDD domain and design class diagrams on PDF pages 16 and 17 were visually inspected. This is a targeted document review, not a complete code, database, or diagram-layout audit.

Three distinctions prevent incorrect claims during consultation:

1. **Local convention versus UML semantics.** Separate CRUD use cases, the two-to-three-word naming target, the actor-first/system-last presentation, and the selected exception policy are requirements for this submission. They are not universal UML laws.
2. **Template structure versus sample content.** Preserve the Pyxis specification fields and layout. Do not copy its employee-leave business rules or contradictory example identifiers into the rental system.
3. **Requirements versus implementation.** A requirement describes agreed behavior. Existing code provides conformance evidence; it does not automatically decide the correct business requirement.

The references contain specific conflicts worth raising with the coordinator:

- The screenshot calls References and Acknowledgment Section 1.6. The supplied Pyxis SRS uses Section 1.5 in its contents and body. Follow the user's requested 1.6 for the revision, but record the difference and confirm the current faculty numbering before final export. Do not claim that the supplied PDF already uses 1.6.
- The Pyxis SRS contents name UC001 as Employee Account Registration, while the body on PDF page 19 names UC001 Login. In this project, UC001 is registration. Copying the sample's login reference would create false traceability.
- The Pyxis SDD Figure 2.3 includes attributes such as `empID` and `leaveTypeID` in associated classes. Therefore, a blanket assertion that the supplied faculty sample prohibits every foreign-key-like attribute would be false. Explain conceptual associations clearly and confirm the coordinator's preferred attribute detail. Figure 2.4 separately introduces controllers, data access classes, and operations.

## 1. Use case naming and granularity

A useful name states an action and its business object. Put the actor in the Actors field, eligibility in Preconditions, and technologies in constraints or design details. Keep domain terms that distinguish the goal; removing all qualifiers can make names ambiguous.

For example, **Verify Landlord Identity** is already three words and distinguishes landlord verification from general authentication. Removing the biometric qualifier improves the name without changing the required identity checks. **Submit Rent Receipt** describes evidence of an external payment; **Pay Rent** would incorrectly suggest that the system transfers money.

### Proposed mapping of the existing 24 identifiers

| ID | Current title | Recommended title | Scope qualification |
| --- | --- | --- | --- |
| UC001 | Register User Account | Register Account | Google registration remains an alternative course; account creation is the shared goal. |
| UC002 | View Profile | View Profile | Retain. |
| UC003 | Update Profile | Update Profile | Retain. |
| UC004 | Verify Landlord Identity (Biometric e-KYC) | Verify Landlord Identity | Put biometrics and manual verification in the flow and design constraints. |
| UC005 | Create Rental Listing | Create Listing | Retain the separate create goal. |
| UC006 | View Rental Listings | View Listings | Search and filtering can be steps or alternatives within browsing. |
| UC007 | Update Rental Listing | Update Listing | Retain the separate update goal. |
| UC008 | Delete Rental Listing | Delete Listing | Specify whether removal means deletion, archival, or withdrawal. |
| UC009 | Resubmit Rejected Listing | Resubmit Listing | Rejected status belongs in Preconditions. |
| UC010 | Manage Room Inventory & Vacancies | Maintain Room Inventory | Temporary umbrella label only; decomposition is recommended below. |
| UC011 | Verify Rental Listing | Verify Listing | Approval and rejection are outcomes of the review. |
| UC012 | Audit Landlord Directory | View Landlord Directory | Current normal flow is primarily inspection; use Audit Landlords only if an audit decision or finding is actually recorded. |
| UC013 | Submit Room Tenancy Application | Submit Tenancy Application | The selected room and dates belong in the flow. |
| UC014 | Review Tenancy Application | Review Tenancy Application | Retain. |
| UC015 | Sign Digital Tenancy Agreement | Accept Tenancy Agreement | Recommended for recording acceptance of terms. Use Sign Tenancy Agreement only if signing is an agreed, supported requirement. |
| UC016 | Manage Tenancy Deposit | Verify Deposit | This names only the landlord goal; retain the student's separate Submit Deposit Receipt goal when splitting. |
| UC017 | View Active Accommodation Details | View Accommodation Details | Active tenancy belongs in Preconditions or the selection rule. |
| UC018 | Submit Monthly Rent Payment Slip | Submit Rent Receipt | Billing month and external payment reference belong in the specification. |
| UC019 | Manage Monthly Rent Payment Ledger | Verify Rent Payment | This names the current verification flow; add View Rent Ledger if ledger viewing is an independently initiated goal. |
| UC020 | Set Lifestyle Preferences | Set Lifestyle Preferences | Retain. |
| UC021 | Update Lifestyle Priority Weights | Update Matching Priorities | Describe criterion weights and their permitted values in the specification. |
| UC022 | View Compatible Housemates | View Compatible Housemates | Retain. |
| UC023 | Send In-App Message | Send Message | The channel belongs in the description. |
| UC024 | Manage In-App Notifications | View Notifications | Reading is the main goal; retain Mark Notifications Read if independently initiated. |

These are not instructions to replace titles blindly. UC010, UC016, UC019, and UC024 require scope review, because changing a broad title to a narrow one can silently discard behavior.

### Preserve CRUD separation without inventing CRUD features

Keep Create Listing, View Listings, Update Listing, and Delete Listing separate, as requested. CRUD separation does not mean that every domain object must receive four use cases. For example, deleting historical payment evidence may be outside the permitted business process.

| Existing group | Candidate separate goals | Decision to document |
| --- | --- | --- |
| UC010 room inventory | Create Room, View Rooms, Update Room, Delete Room, Assign Tenant, Remove Tenant | Which actions can the landlord initiate independently? Automatic vacancy calculation is a system responsibility, not an extra actor goal. |
| UC016 deposit workflow | Submit Deposit Receipt; Verify Deposit | Different actors, different triggers, and different postconditions justify separation. Submission ends with Pending Verification; verification can activate tenancy. |
| UC019 rent ledger | View Rent Ledger; Verify Rent Payment; Record Rent Payment if supported | Inspecting a ledger, checking a receipt, and recording an external payment are different goals. Do not invent the third if absent. |
| UC024 notifications | View Notifications; Mark Notifications Read; Update Notification Preferences if supported | Automatically marking an opened notification as read can remain a step. An independent Mark All as Read action may warrant separate specification. |

Do not preserve the number 24 at the expense of correct analysis. New goals and included supporting use cases may increase the count. Keep UC001-UC024 stable where their meanings remain unchanged. For splits, record the old-to-new mapping explicitly and allocate unused three-digit identifiers centrally. Do not silently repurpose an ID or adopt the screenshot's suffix examples when the project standard requires UC001-style identifiers.

## 2. Automated email, include, and extend

### Relationship meaning and arrow direction

| Relationship | Meaning | Direction | Documentation requirement |
| --- | --- | --- | --- |
| Actor association | An external role participates in a use case. | Usually a plain solid line. | Name the actual human or external service role. |
| `<<include>>` | The calling behavior invokes required supporting behavior at a defined point. | Dashed dependency from the calling use case to the included use case, with an open arrowhead at the included case. | State the invocation point and identify the included case in Includes. |
| `<<extend>>` | Conditional additional behavior augments a base use case that has meaning without the extension. | Dashed dependency from the extending use case to the base use case. | Name the condition and extension point in the base. |

Automatic execution alone does not decide the relationship. An automatically sent email that the user can disable is conditional. A compulsory verification email is mandatory. Likewise, include does not indicate chronological order between independent goals: Submit Application does not include Review Application merely because review happens later.

Mandatory supporting behavior can also be written inline under general UML practice. Here, the lecturer explicitly requests extraction of compulsory email dispatch as an include, so use that local convention consistently. Reuse is a benefit of include, not a requirement that two different parents must invoke it.

### Application to this project

The inspected channel methods show:

- `LandlordVerificationOtpNotification::via()` returns mail unconditionally.
- `RoomApplicationNotification::via()` always includes the database notification channel and adds email only when the recipient's corresponding email preference permits it.
- `NewMessageReceivedNotification::via()` uses the same mandatory in-app/conditional-email distinction.

Thus, the current implementation does not support the blanket statement that every application or message event must send email. If the intended requirement is compulsory email, record that implementation gap. Do not merely draw an include arrow and claim the implementation conforms.

The following supporting IDs are illustrative reservations only; verify availability in the current register before allocation:

| Proposed case | Purpose | Relationship proposal |
| --- | --- | --- |
| UC025 Send Verification Code | Dispatch the registration code to the prospective landlord's supplied email address. | UC001 includes UC025 at the landlord registration dispatch step. |
| UC026 Send Notification | Create the required recipient notification for a specified business event. | A triggering case includes UC026 only where the notification is mandatory. |
| UC027 Send Email | Dispatch a notification through email. | If email is optional, UC027 extends UC026 at the email-delivery extension point, conditioned on recipient preferences. If email is mandatory for the defined case, model it as included behavior instead. |

Do not draw both include and extend for the same email behavior under the same conditions. A simpler alternative to a separate optional-email use case is an alternative course inside Send Notification; use separate extraction only if it improves the faculty model.

UC024 View Notifications is not the sending behavior. A student does not need to open the notification list for a tenancy notification to be created.

### Registration with two channels

UC001 has a landlord email path and a student Google alternative. The code-dispatch include is mandatory when the landlord path reaches its dispatch point; it is not an instruction to send a landlord OTP during Google registration. State the channel scope beside the relationship and in Section 3.2. An include dependency does not, by itself, explain which branch invokes it.

If the coordinator expects every diagram-level include to apply uniformly to all successful registration variants, show explicit registration specializations with actor-appropriate names, such as Register Landlord Account and Register Student Account, and attach the include to the landlord variant. Do not introduce that extra structure unless the branch-scoped relationship is unacceptable locally.

### Actors and the system boundary

Keep the rental system inside its own boundary. Do not invent an actor named System to trigger its own email use case. The triggering Student or Landlord remains the initiating actor of the parent interaction. An external Email Service may be shown as a supporting actor if that integration is within the diagram's intended detail. It belongs outside the boundary; SMTP libraries, queues, and internal notification classes do not become actors.

Included behavior does not require another human click. The parent invokes it. The external email provider is not the business initiator merely because it participates in dispatch.

### Worked Section 3.2 example: parent registration

The following preserves the Pyxis two-table structure and requested Actor Action/System Response columns. Authorship, approval dates, priority, and frequency below are explicit illustrative values to be confirmed for the final SRS; they are not claims of stakeholder approval.

| Use Case ID | UC001 | | |
| --- | --- | --- | --- |
| Use Case Name | Register Account | | |
| Created By | Project author | Last Updated By | Project author |
| Date Created | To be confirmed | Date Last Updated | To be confirmed |

| Field | Specification / Actor Action | System Response |
| --- | --- | --- |
| Actors | Landlord; Student in Alternative Course A1; Email Service as supporting actor. | |
| Description | Creates an account for an eligible user. The normal course covers landlord registration. | |
| Preconditions | The actor is unauthenticated. The registration function is available. | |
| Postconditions | Success: a verified account exists and an authenticated session is established. Rejected input does not create an account. | |
| Priority | High, proposed. | |
| Frequency of Use | Once per new account, with retries where necessary. | |
| Normal Course of Events | **Actor Action** | **System Response** |
| | 1. Requests registration. | 1.1 Displays the available registration channels. |
| | 2. Selects landlord registration. | 2.1 Displays the required registration fields. |
| | 3. Enters and submits registration details. | 3.1 Validates the details and email uniqueness. 3.2 Generates an expiring verification code. 3.3 Invokes UC025 Send Verification Code. 3.4 Displays the verification-code entry form. |
| | 4. Retrieves the emailed code and submits it. | 4.1 Validates the code and its expiry. 4.2 Creates the verified account. 4.3 Establishes the session and displays registration confirmation. |
| Alternative Courses | A1, branching at step 2: Student selects institutional Google registration. The system obtains the identity result, checks the agreed institutional eligibility rules, completes any required profile confirmation, creates the eligible account, and displays confirmation. This path does not invoke landlord OTP dispatch. | |
| Exception Courses | E3.1: Email already registered. Reject the submission, explain the conflict, and return to registration entry without creating a duplicate account. E4.1: Incorrect code. Keep registration pending and permit another attempt within the allowed policy. E4.2: Expired code. Reject that code and offer a replacement-code request. | |
| Includes | UC025 Send Verification Code, at step 3.3 of the landlord normal course. | |
| Notes / Issues | Preserve the existing student-channel conformance issues until the requirements and implementation agree. Code length, expiry, resend limits, and attempt limits must have explicit agreed values. | |

The parent generates the code; the included case dispatches it. This separates responsibilities without duplicating code generation in both specifications. If the resend flow generates a new code, it invokes the same dispatch behavior after generation.

### Worked Section 3.2 example: included dispatch

| Use Case ID | UC025, proposed and not yet allocated | | |
| --- | --- | --- | --- |
| Use Case Name | Send Verification Code | | |
| Created By | Project author | Last Updated By | Project author |
| Date Created | To be confirmed | Date Last Updated | To be confirmed |

| Field | Specification / Actor Action | System Response |
| --- | --- | --- |
| Actors | Landlord, indirectly through UC001; Email Service, supporting. | |
| Description | Dispatches a generated verification code to the registration email address and returns control to UC001. | |
| Preconditions | UC001 has validated the registration details and generated a current code with an expiry. A recipient email address is available. | |
| Postconditions | Success: the dispatch request is accepted by the email service. The account remains pending verification. This does not prove that the recipient has received, read, or used the code. | |
| Priority | High, proposed. | |
| Frequency of Use | Each eligible landlord registration attempt and permitted resend. | |
| Normal Course of Events | **Actor Action** | **System Response** |
| | 1. Landlord submits registration details in UC001, step 3. This is the inherited trigger, not a repeated action. | 1.1 Receives the invocation from UC001, step 3.3. 1.2 Prepares the code email with expiry guidance. 1.3 Requests dispatch through the Email Service. 1.4 Records the accepted dispatch outcome and returns control to UC001. |
| Alternative Courses | A1: A permitted resend supplies a replacement code and rejoins step 1.2. | |
| Exception Courses | None additionally specified here. Duplicate email and invalid/expired user-entered codes belong to UC001, where those validations occur. Any dispatch-specific business restriction must be specified where it is actually enforced. | |
| Includes | Not applicable. | |
| Notes / Issues | Email-service availability, delivery delay, retry, and delivery monitoring belong to reliability/interface requirements and design handling. Do not promise successful dispatch when the service has not accepted it. | |

The inherited actor action preserves the lecturer's presentation convention without fabricating an extra Send Email button. In general UML semantics, supporting included behavior may start with the parent invocation; actor-first is not an independent user-trigger requirement for every subflow.

### Preconditions, alternatives, and exceptions

- For a protected case: "The actor is authenticated and authorized to update the selected listing. The listing exists, resulting from UC005 Create Listing." Registration via UC001 can establish account existence; it does not establish a current authenticated session indefinitely.
- Preconditions describe states. Citing an earlier UC is traceability to how a state can arise, not a command to execute that UC again whenever the current case starts.
- Do not invent a Login ID. If authentication has no standalone use case in the agreed project scope, state the authenticated-session precondition directly and cite the security requirement where available. Registration itself must not require login.
- Follow the lecturer's restriction to business/application exceptions: duplicate email, invalid verification code, prohibited listing transition, duplicate active application, or insufficient available room capacity.
- Every exception should identify its triggering step, condition, system response, resulting state, and recovery or termination. `E1.2` is a local numbering convention, not a universal UML rule.
- Infrastructure failures still require design handling and non-functional requirements. Their exclusion from Section 3.2 does not justify ignoring failures or showing false success.
- An empty search result can be a successful query with zero matches. A landlord's rejection can be successful completion of Review Application. Decide whether the actor's goal is completed, rather than labeling every undesirable outcome an exception.
- If active tenancy is an entry precondition, "no active tenancy" is normally an entry guard or separate access outcome. Do not describe it as an unexplained failure halfway through a flow that assumes tenancy exists.

## 3. ERD versus Domain Class Diagram

| Concern | Conceptual Domain Class Diagram | Logical relational ERD | Design Class Diagram |
| --- | --- | --- | --- |
| Main question | What business concepts exist and how are they related? | How will persistent facts be structured with integrity? | Which software classes collaborate to implement the behavior? |
| Typical elements | Student, Landlord, Property, Room, Application, Tenancy. | Relations, attributes, candidate/primary keys, foreign keys, associative entities. | Controllers, domain classes, interfaces, data access classes, operations. |
| Relationships | Associations, role names, multiplicities; justified generalization or composition. | Relationships implemented through keys and constraints. | Associations, dependencies, inheritance, and method collaborations. |
| Attributes | Meaningful domain facts such as move-in date and application status. | Stored attributes and their dependencies. Physical design adds DB-specific types and indexes. | Typed state, visibility, and operation signatures as appropriate. |
| Keys | Business identifiers may be meaningful; relational linkage is normally represented by associations. | PK/FK and uniqueness are essential at the logical relational level. | Persistence fields can be present where that is the class's responsibility. |
| Operations | Usually omitted in a conceptual analysis model; avoid controllers, SQL, ORM queries, getters, and setters. | No object methods. | Operations express responsibilities and design decisions. |
| M:N | Valid when the domain genuinely has many-to-many participation. | Resolve through an associative relation for relational implementation. | Represent with collections or an association object as appropriate. |
| Validation | Business rules, abstraction level, multiplicities, completeness. | Functional dependencies, normalization, referential and temporal constraints. | Responsibility allocation and consistency with interactions. |

An ERD can also be conceptual; the key/FK statements above concern the logical relational ERD usually used to justify the database. Similarly, a UML class diagram can model persistence. The mistake is presenting a persistence diagram as a conceptual domain analysis without explaining the abstraction.

### Domain concepts are not automatically database tables

A Student and a Landlord are distinct business roles even if one `users` table stores both. Conversely, one domain concept may require several tables for storage. A join table with no independent meaning does not automatically become a prominent domain class.

Do not automatically make Student and Landlord disjoint subclasses. Determine whether one person can hold both roles, whether the roles change over time, and whether inheritance accurately represents the rules. Actors identify interaction roles, not compulsory database entities.

Application and Tenancy should have distinct meanings: an application records a request and decision; a tenancy records an occupancy relationship. A rejected application is not an active tenancy. Whether those concepts map to separate tables is a design question, but their lifecycle distinction must be clear.

### Multiplicity: state the business rule in both directions

The following are candidate rules to validate, not assertions that all are implemented:

| Association | Business reading | Qualification |
| --- | --- | --- |
| Landlord to Property | One landlord may list zero or many properties; each property has one responsible landlord. | Confirm whether joint ownership or multiple managers are in scope. |
| Property to Room | Each room belongs to one property; a property contains zero or many rooms while being drafted. | A published property may require at least one room; state that lifecycle constraint separately. |
| Student to Application | Each application belongs to one student; a student may submit zero or many applications. | Multiple historical applications need not imply multiple simultaneous active applications. |
| Room to Application | Each application targets one room; a room may receive zero or many applications. | Application volume is not the same as occupancy capacity. |
| Student to Tenancy | Each tenancy has one student; a student may have multiple tenancy records over time if history is retained. | A separate rule can limit concurrent active tenancies to one. |
| Room to Tenancy | Each tenancy concerns one room; a room can have multiple tenancies over time or concurrently in a shared room. | Concurrent occupied shares must not exceed capacity. |

Read multiplicities from the opposite end: a `0..*` beside Application says how many applications can relate to one instance at the other end. Do not guess from screen layouts or database column nullability alone.

Composition means strong whole-part ownership and lifetime semantics. A foreign key with cascading deletion does not automatically prove conceptual composition. Retaining tenancy and payment evidence after listing withdrawal may conflict with indiscriminate composition/deletion.

### M:N and associative entities

Students and rooms can be related many-to-many across time. A Tenancy association object records facts about that relationship, such as start date, end date, occupancy share, and status. It is not merely a connector to make the diagram look normalized.

In a logical relational ERD, a possible relation is:

`Tenancy(tenancy_id PK, student_id FK, room_id FK, start_date, end_date, status)`

Its two parent relationships are 1:M: each tenancy references one student and one room; each student or room can have many tenancy rows. In the domain model, represent the same meaning with associations and domain attributes, without repeating `student_id` and `room_id` merely as relational linkage.

A permanent unique constraint on `(student_id, room_id)` would forbid the same student returning to the same room in a later period. Choose candidate keys and temporal constraints from actual rules. A surrogate `tenancy_id` does not itself prevent duplicate or overlapping active occupancy.

The current SDD states that tenancy removal deletes the record and historical-tenancy selection is not implemented. A historical-tenancy model is therefore a proposed requirement/design improvement, not a description of verified current behavior.

### Demonstrating 3NF with functional dependencies

Normalization is not demonstrated by drawing many boxes or adding an integer ID to every table.

Consider this hypothetical relation:

`Application(application_id, student_id, student_name, room_id, property_id, landlord_id, requested_date)`

Assume each application selects one room, each room belongs to one property, and each property has one responsible landlord. Then:

- `application_id` determines the application's student, room, and requested date.
- `student_id` determines the student's current name.
- `room_id` determines `property_id`.
- `property_id` determines `landlord_id`.

Storing those current names and property/landlord links repeatedly in Application creates transitive dependencies and update anomalies. Decompose into Student, Property, Room, and Application, retaining references to Student and Room in Application. This assumes the repeated facts describe the same current facts, not deliberately distinct historical snapshots.

| Normal form | What to demonstrate | Rental-system example |
| --- | --- | --- |
| 1NF | Values follow the chosen atomic domains; there are no repeating groups in the relational design. | Do not store comma-separated tenant identifiers or columns `tenant1`, `tenant2`, `tenant3`. |
| 2NF | Every non-prime attribute depends on the whole of every candidate key, not a proper subset. | In a tenancy-amenity relation keyed by `(tenancy_id, amenity_id)`, the amenity name depends on `amenity_id` alone and belongs in Amenity. |
| 3NF | For each nontrivial functional dependency, the determinant is a superkey or the dependent attribute is prime, meaning part of a candidate key. | Keeping current student name in Application violates this condition when student ID is not an application superkey and name is not prime. |

The familiar phrase "the key, the whole key, and nothing but the key" is a memory aid, not a complete proof. List all candidate keys and the actual business dependencies. Adding a surrogate key does not erase other dependencies.

JSON support does not prove normalization. A list of amenity identifiers inside JSON may be practical storage, but a strict relational model should normally show Amenity and PropertyAmenity with referential integrity. Conversely, several separately named lifestyle dimensions are not automatically a 1NF violation merely because their values share a type.

Historical agreed rent can legitimately differ from the property's current advertised rent. A tenancy's agreed rent is its own business fact, not automatically a redundant copy. State the temporal meaning before removing attributes as "denormalization."

Vacancy is often derived from room capacity and active occupied shares. If stored, document why, who updates it, and how contradictory values are prevented. Normalization alone does not prevent two students obtaining the last available place concurrently; that requires enforced allocation rules and transaction design.

### High-risk AI modeling mistakes

1. Copying ORM classes into the DCD, including query builders, database IDs, authentication fields, and framework notification metadata, while claiming a conceptual analysis model.
2. Claiming that all class diagrams prohibit FKs, ignoring the model level and the supplied Pyxis example.
3. Drawing an ERD with a direct unresolved M:N relationship while claiming it is ready for relational implementation; or resolving M:N with a connector that omits its relationship attributes and uniqueness rules.
4. Inventing multiplicities: one room can receive many applications, yet has limited simultaneous occupancy. Those are different constraints.
5. Treating inheritance as database foreign keys, or treating every association as composition.
6. Claiming 3NF because tests pass or transitive FKs were removed from a few tables, without checking the remaining relations and functional dependencies.
7. Equating account creation with login, acceptance with a legally validated signature, or receipt upload with actual payment processing.
8. Drawing include arrows for prerequisites or future workflow stages, reversing arrow direction, or showing optional email as compulsory.
9. Removing history or business snapshots during normalization without considering financial audit and lifecycle requirements.
10. Asserting that matching is accurate or fair without explaining eligibility filters, criterion meaning, weights, missing data, and validation evidence.

## 4. Physical consultation questions and defensible answers

These are likely lines of inquiry, not a prediction of the coordinator's exact questions. Use the answers only where the stated requirements and implementation are supported by evidence.

| Likely question | Defensible answer and evidence to show |
| --- | --- |
| What problem does this system solve, and who confirmed it? | Explain the accommodation-information and housemate-compatibility problems separately. Show actual student responses and landlord/housing-office input with dates and findings. Do not invent interview participants or claim stakeholder validation from a template. |
| Why did you separate CRUD use cases? | "Each is an independently initiated goal with different permissions, input, postconditions, and tests. I kept the decomposition required for this submission." Point to Create, View, Update, and Delete Listing. |
| Why is this use case called Accept Tenancy Agreement? | "The goal is recording acceptance of terms. The title does not imply a legally certified signature or payment transfer." If actual signing is required, explain the precise mechanism and evidence rather than promising legal enforceability. |
| Why is login absent from this normal flow? | "This protected flow begins with an authenticated, authorized actor. Authentication is an entry condition; repeating login here would obscure the business goal." Show the precondition and access-control requirement. |
| Why does the precondition cite UC005 instead of UC001? | "UC005 establishes that this listing exists. UC001 establishes account registration, not listing existence or a permanent logged-in session." Explain each cited state-producing use case. |
| Why is Google registration an alternative? | "It achieves account registration through a different channel and rejoins the defined success outcome after channel-specific validation." Show where it branches and rejoins; identify its different OTP requirements. |
| Why is email included? | "At this defined point the requirement makes dispatch compulsory. The parent invokes the supporting case and resumes after it returns." Point to the arrow direction, exact flow step, Includes field, and email postcondition. |
| Can users disable that email? | "OTP dispatch is mandatory in the landlord path. Other inspected notifications have preference-controlled email. Those conditional channels must not be represented as unconditional email requirements unless the product requirement is changed." |
| Why is Send Notification different from View Notifications? | "Creation happens when a business event occurs. Viewing happens when a user requests their notification list. The second is not needed for the first to complete." |
| Why is this an exception? | "This condition blocks the specified success path. The response preserves the stated data guarantees and either returns to a defined step or terminates." Give duplicate registration as an example. |
| Why is there no internet-failure exception? | "The selected Section 3.2 convention covers business/application failures. Availability, retries, and honest failure reporting remain in non-functional and interface/design requirements." |
| What distinguishes your ERD and DCD? | "The DCD explains business concepts and associations. The logical ERD explains storage dependencies, keys, and integrity. The design class diagram adds software responsibilities." Trace Application through all three. |
| Why is student ID present in one diagram but absent in another? | "A real institutional student number can be a domain identifier. A database link to the Student row is represented conceptually by an association. I distinguish those two meanings explicitly." |
| Why did you remove foreign keys when Pyxis shows IDs? | "The sample includes persistence-like attributes. My conceptual model uses associations to avoid duplicating relational linkage; the ERD retains the required FKs. I have documented the convention difference for confirmation." |
| What does this multiplicity mean? | Read the association in both directions, using one concrete student, room, and application. Then state the separate concurrent-occupancy limit. |
| Why do you need Tenancy when Application already exists? | "Application records a request and its outcome. Tenancy records the occupancy relationship. Rejection, expiry, acceptance, and occupancy are different states and facts." Show the agreed state transitions and storage mapping. |
| Prove this table is in 3NF. | Identify candidate keys, list functional dependencies, and explain the decomposition and anomalies avoided. Do not answer "because every table has an ID" or "because the tests passed." |
| Can the same student rent the same room twice? | State the agreed historical policy. If allowed, show two distinct tenancy periods and explain why a permanent unique student-room pair would be wrong. If history is not implemented, acknowledge that limitation. |
| What prevents two approvals for the last vacancy? | State the capacity invariant and show the actual transactional enforcement if implemented. A diagram or client-side vacancy check alone is insufficient evidence. |
| How does housemate matching work? | Explain eligibility filtering first, then criterion comparison and weighted ranking. For a proposed normalized model, score = 100 times the sum of weight times similarity, divided by total weight, with similarities from 0 to 1. Show a worked example, tie behavior, and validation against the actual algorithm. |
| Are compatibility scores symmetric? | "Not necessarily. If each student supplies their own priorities, A's score for B can differ from B's score for A." Explain the intended interpretation instead of claiming mutual compatibility automatically. |
| Are your gender restrictions official UiTM policy? | Show the actual approved policy or stakeholder requirement. Without that evidence, identify it as a proposed project rule. Name-based gender inference must not be presented as infallible. |
| How do you prove consistency? | Trace one requirement through its UC ID/name, actor flow, postcondition, domain association, ERD constraint, design interaction, and test or observed behavior. Record discrepancies openly. |

For a worked matching example, two criteria with similarities 1.0 and 0.5 and weights 3 and 1 give 87.5%. Changing the viewer's weights to 1 and 3 gives 62.5%. This demonstrates why weights affect ranking; it does not validate the production algorithm or prove successful housemate outcomes.

Bring a small consultation pack: the current UC register; one complete registration specification; one tenancy application specification; the system use case diagram; the DCD and ERD on separate pages; one normalization example with dependencies; and a short discrepancy list. Be ready to explain one complete scenario using a real-looking but fictional student and room. Use business language first, then point to the modeling notation.

## 5. Verified issues to resolve before claiming readiness

The following findings concern the inspected source artifacts. Generated DOCX/PDF outputs were not compared against their current Markdown sources and may differ.

| Priority | Evidence | Required correction |
| --- | --- | --- |
| High | `docs/SRS.md:124` excludes legally binding contract generation/signature validation; UC015 at `docs/SRS.md:841` describes signing and `docs/SRS.md:861` claims a legally binding institutional record. | Define the supported acceptance/signature scope consistently. Remove unsupported legal guarantees. Renaming alone is insufficient. |
| High | UC001 dispatches OTP email in its normal course but `docs/SRS.md:524` says Includes is Not Applicable. | Extract the mandatory dispatch behavior under the lecturer's convention, reference its ID in the flow and Includes field, and add the diagram relationship. |
| High | `docs/SDD.md:138` explicitly ties the domain diagram to PostgreSQL/Eloquent attributes; its diagram includes `Builder` at line 196 and framework notification metadata at line 314. The Draw.io domain source also contains relational linkage attributes. | Separate conceptual business associations from the persistence/design model. Record the Pyxis attribute-detail ambiguity; do not declare that IDs are universally prohibited. |
| High | `docs/SDD.md:393` acknowledges an unnormalized dependency boundary in lifestyle profiles. | Do not claim the entire database is in 3NF. Verify the actual field meanings and dependencies, then propose a decomposition or explicitly document the design tradeoff. |
| Medium | Notification channel methods make application and message emails conditional. | Distinguish compulsory notifications, compulsory OTP email, and preference-controlled email. Reconcile any intended compulsory-email requirement with implementation. |
| Medium | `docs/SRS.md:1374`, its contents, and its document overview retain the group log. | Remove the group-log appendix and all references for this individual FYP. Do not replace it with an invented faculty appendix. |
| Medium | References are currently Section 1.5, while the user's lecture guidance requires 1.6. | Apply the requested revision consistently and record the source discrepancy for coordinator confirmation. |
| Medium | UC010 and UC016 combine independently initiated goals; UC019 and UC024 also need granularity review. | Split where justified and update traceability. Do not keep 24 cases as an arbitrary ceiling. |
| Medium | UC001 identifies registration in the current project. | Never cite it as a standalone login use case. Use accurate precondition state wording and valid IDs. |

The current acknowledgment already identifies housing-related stakeholder organizations rather than a supervisor. Retain only claims supported by actual participation records. Also align programme wording with the user's stated Bachelor of Information Systems qualification; some project context text still calls it Computer Science.

Readiness assessment: **revision required for the inspected issues**. No claim is made that every use case, ERD dependency, implementation rule, or rendered diagram has been fully audited.

## Reference locations

- `docs/SRS (PYXIS).pdf`: PDF page 10, References and Acknowledgments; PDF page 19, use case table; PDF page 2 versus page 19, UC001 naming discrepancy.
- `docs/SDD (PYXIS).pdf`: PDF page 16, Figure 2.3 Domain Class Diagram; PDF page 17, Figure 2.4 Design Class Diagram.
- `docs/references_md/08_LECTURE_PRESENTATION.md`: lecture extract distinguishes analysis deliverables, including DCD, from design deliverables, including ERD.
- `docs/SRS.md`, `docs/SDD.md`, `docs/diagrams/uitm_use_case.drawio`, `docs/diagrams/domain_class_diagram.drawio`: current project documentation inspected for this advisory.
- `app/Notifications/LandlordVerificationOtpNotification.php`, `app/Notifications/RoomApplicationNotification.php`, `app/Notifications/NewMessageReceivedNotification.php`: inspected channel behavior only, not a complete delivery audit.
- User-supplied Notepad++ screenshot and explicit request: current consultation preferences and local screening guidance.
