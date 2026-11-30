# 1.2 Problem Statement

Finding suitable off-campus accommodation involves more than choosing a house within a student's budget. Non-resident students at UiTM Jasin also need reliable rental information, clear room availability, and suitable housemates. When these matters are handled through separate messages and informal discussions, students may find it difficult to make a decision. This project focuses on three problems: scattered and unverified rental information, difficulty comparing and booking rooms, and differences in lifestyle between housemates.

### 1.2.1 Uncentralized and Unverified Rental Information

Rental information shared through messaging groups and social media is difficult to keep organised. Listings may use different formats or leave out details such as the monthly rent, address, available rooms, and house rules. Students have to search through several messages and contact landlords to obtain the missing information. Older advertisements can also be difficult to find as new messages appear, and students may not know whether a previously advertised house is still available.

Students also need to know whether a listing comes from a genuine landlord. An advertisement alone does not provide enough evidence to confirm the advertiser's connection to the property. Without a document review process, students may rely on information that has not been checked. A central platform with listing verification is therefore needed to make rental information easier to access and give students a clearer basis for trusting a listing.

### 1.2.2 Inefficient Rental Evaluation and Unstructured Room Booking

A house advertisement may state the total rent and number of bedrooms without showing which rooms are available or how many students can occupy each room. This makes it difficult for students to compare rental options and decide whether a room suits their needs. Students also need to know whether they will share a room or occupy it privately, as this affects both availability and their rental payment.

Room bookings become harder to track when applications, landlord approvals, and occupancy updates are handled through separate conversations. Students may be unsure whether their booking is confirmed, while landlords need to keep track of available spaces manually. Rental costs can also be misunderstood when the total house rent is shared among tenants and the number of occupants changes. Clear bedroom records, a structured approval process, and a consistent rent-sharing calculation are needed to help both parties manage these decisions.

### 1.2.3 Interpersonal Lifestyle Conflicts and Incompatible Housemates

An affordable room may still be unsuitable if the students living together have conflicting habits. Differences in sleep routine, cleanliness, smoking or vaping, study habit, air-conditioning use, guest policy, cooking, and commute can affect daily life in a shared house. For example, a student who needs a quiet place to study may find it difficult to live with someone who prefers a more active environment. If these expectations are not discussed early, disagreements may arise after the students move in.

Finding housemates through friends or group posts does not provide a clear way to compare these habits. Students may also have different priorities: cleanliness may matter most to one student, while another places greater importance on sleep routine. The selection process should consider these priorities and the institution's gender separation rules. Students therefore need a more organised way to find suitable housemates before agreeing to share accommodation.

# 1.3 Proposed Solutions

The Rental Accommodation and Housemate Matching System for UiTM Jasin addresses these problems through three main features. It provides verified rental listings, organised bedroom and tenancy records, and housemate matching based on lifestyle preferences. Each solution below addresses the problem with the same subsection number in Section 1.2.

### 1.3.1 Centralized and Verified Rental Platform with URHP Document Vetting

To address the first problem, URHP brings rental listings together in one platform. Landlords use a self-service form to create and update their listings. They provide details such as the monthly rent, location, number of rooms, furnishing, facilities, house rules, and property photos. Students can then view the information in a consistent format instead of searching through separate advertisements.

Before submitting a listing, the landlord must upload a recent TNB electricity bill or water bill that matches the property address. This mandatory document supports the landlord's proof-of-ownership claim and is reviewed by a URHP administrator. The listing remains pending until the administrator approves or rejects it. Approved listings appear in the student directory, while rejected listings include a reason so that the landlord can submit a replacement document for another review. This process gives students access to listings that have passed an administrative check.

### 1.3.2 Structured Discrete Room Inventory and Dynamic Rent Share Calculation

To address the second problem, URHP keeps a separate record for each bedroom. The `PropertyRoom` model records the bedroom name, capacity, and private-room setting. The `RoomTenant` model links each tenant to a bedroom and records their rental shares. Together, these records show which rooms have available spaces, which are full, and which are occupied privately. This helps students compare room options and landlords manage their vacancies.

Students apply for a specific room, and the landlord reviews the application through the platform. The process includes the tenancy agreement and deposit steps before the room assignment is finalised. The landlord's one-click tenancy approval action verifies the deposit and creates the `RoomTenant` record, subject to occupancy checks. Landlords can also assign registered students to rooms directly. Keeping these records in the system makes room assignments and vacancies easier to track.

The system calculates the rental cost using the total occupied shares in the property:

**Rent Per Share = Property Monthly Rent / Total Occupied Shares**

Each student's monthly rent is calculated by multiplying the rent per share by their `share_count`. A student sharing a room normally holds one share. A student occupying a room privately holds shares equal to that room's capacity. For example, occupying a two-person room privately counts as two shares. The calculation changes with the occupied shares, helping tenants understand how their share of the house rent is worked out.

### 1.3.3 Algorithm-Driven Housemate Recommendation Engine with Weighted Scoring Model and Strict Gender Isolation

To address the third problem, URHP recommends housemates by comparing student lifestyle profiles. Each profile covers eight lifestyle dimensions: sleep routine, cleanliness, smoking or vaping, study habit, air-conditioning use, guest policy, cooking, and commute. Students assign a priority weight from 1 to 3 to each dimension. A higher weight means that the dimension has a greater influence on the recommendation score.

The recommendation engine uses a normalized Weighted Scoring Model to calculate compatibility. It checks whether each dimension meets the matching rule, divides each priority weight by the total weight, and adds the weighted results. The final score is shown as a percentage from 0 to 100%. A higher score indicates a closer match based on the student's selected priorities. This gives students a clear starting point for comparing potential housemates, although the score does not guarantee that they will live together without disagreements.

The system also applies strict gender isolation to housemate recommendations using the student's recorded gender. A vacant property listed as "Any / Mixed" can initially be shown to students of either gender. Once the first approved tenant is assigned, the house is dynamically locked to that tenant's gender for accommodation visibility and room application checks. The "Any / Mixed" setting therefore allows either gender to establish the household; it does not mean that mixed-gender occupancy is the intended arrangement. These controls support the institution's gender separation rules alongside lifestyle matching.

| Problem Statement | Corresponding Implemented Solution | Main System Mechanism | Expected Improvement |
| --- | --- | --- | --- |
| Uncentralized and unverified rental information | Centralized and Verified Rental Platform with URHP Document Vetting | Landlord self-service listings, mandatory TNB or water bill, and URHP administrator approval or rejection | Rental information in one place, with documents reviewed before listing approval |
| Inefficient rental evaluation and unstructured room booking | Structured Discrete Room Inventory and Dynamic Rent Share Calculation | `PropertyRoom` bedroom records, `RoomTenant` occupancy records, landlord one-click tenancy approval, and the dynamic rent-share formula | Clearer room availability, easier booking management, and understandable rental shares |
| Interpersonal lifestyle conflicts and incompatible housemates | Algorithm-Driven Housemate Recommendation Engine with Weighted Scoring Model and Strict Gender Isolation | Eight lifestyle dimensions, priority weights from 1 to 3, normalized 0-100% compatibility scoring, and first-approved-tenant gender locking for "Any / Mixed" houses | Easier comparison of housemates based on lifestyle priorities and gender eligibility |
