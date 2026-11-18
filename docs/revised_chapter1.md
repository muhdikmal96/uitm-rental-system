# CHAPTER 1: INTRODUCTION

## 1.1 Background of Study

Universiti Teknologi MARA (UiTM) Cawangan Melaka Kampus Jasin is home to a substantial student population enrolled in diploma and bachelor degree programs across computer science, mathematical sciences, and information technology. Due to finite on-campus residential college (*kolej kediaman*) capacity, university policy restricts on-campus accommodation primarily to first-year students, student leaders, and exceptional scholarship recipients. Consequently, a large proportion of senior students must transition into off-campus living as Non-Resident (NR) students, sourcing private rental housing in residential neighborhoods surrounding the Jasin campus, such as Taman Seri Jasin, Taman Maju, Bandar Jasin Bestari, and Taman Merbau.

Currently, the process of finding rental houses and housemates is informal, unstructured, and fragmented. According to preliminary stakeholder interviews conducted with the leadership of *Jawatankuasa Perwakilan Non-Resident* (JPNR) UiTM Jasin and officers from *Unit Residensi & Hospitaliti Pelajar* (URHP, formerly known as UPNR), student housing discovery relies almost entirely on ad-hoc communication channels, notably unmoderated Telegram channels, WhatsApp broadcast groups, and casual social media postings. In these chat groups, landlords and outgoing student tenants post unstructured textual messages containing basic descriptions, prices, and phone numbers. 

This informal mechanism introduces severe operational deficiencies. Prospective student tenants must manually scroll through hundreds of disjointed chat messages, many of which are obsolete, misleading, or buried under ongoing chatter. The absence of a centralized repository deprives students of systematic search tools to filter properties by monthly budget, campus proximity, or furnishing condition. More critically, informal chat groups offer zero institutional verification, exposing students to rental scams, ghost listings, and unvetted property managers.

Compounding this challenge is the struggle to secure compatible housemates. Living in shared student housing requires domestic harmony; however, students currently rely on random room vacancies or word-of-mouth arrangements without prior assessment of lifestyle habits, hygiene standards, sleeping patterns, or study routines. When students with incompatible living habits share quarters, interpersonal frictions inevitably arise, producing domestic distress and negatively impacting academic concentration.

The conventional, inefficient workflow currently endured by UiTM Jasin students is represented in Figure 1.1.

```
[INSERT FIGURE 1.1: Current Business Process Flow - Retain from original Word Document]
```

*Figure 1.1: Current business process flow of finding rental housing and housemates for UiTM Jasin students.*

As illustrated in Figure 1.1, the current manual process involves landlords posting rental advertisements in unmoderated Telegram chat streams. Students manually scan through historical and ongoing messages to identify potential vacancies. Once prospective houses are found, students must independently compile and compare rental rates, locations, and amenities. When a listing appears suitable, students contact the landlord via external messaging applications to inquire whether slots remain open. Simultaneously, students needing housemates post separate room vacancy notices into the same chat groups, awaiting responses from unknown peers. If an agreement is reached informally, tenancy begins; if conflicts or vacancies persist, the cycle repeats. 

To overcome these structural limitations, there is an urgent necessity for a centralized, institutionally governed web platform. The proposed **Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`)** resolves these challenges by providing verified property catalogs, formal landlord proof-of-ownership vetting by URHP, structured room-level tenancy applications, and algorithmically driven housemate compatibility matching.

---

## 1.2 Problem Statement

The absence of an integrated, university-governed housing platform creates widespread administrative, financial, and personal challenges for UiTM Jasin non-resident students. To empirically substantiate these issues, a preliminary diagnostic questionnaire was administered to 33 Non-Resident students residing off-campus in Jasin. The empirical findings validate three critical problem dimensions:

```
+---------------------------------------------------------------------------------------------------+
|                                  CORE PROBLEM STATEMENT DIMENSIONS                                |
+------------------------------------+----------------------------------+---------------------------+
| 1. Unstructured & Decentralized    | 2. Inefficient Housing Selection | 3. Interpersonal Lifestyle|
|    Rental Information              |    & Unstructured Room Booking   |    Conflicts & Incompatible|
| - Scattered chat group data        | - 90.9% find selection difficult |    Housemates             |
| - 87.9% report unorganized info    | - 75.8% overwhelmed by options   | - 78.8% lifestyle mismatch|
| - 84.9% miss vital listings        | - Lack of room-level vacancies   | - Sleep & smoking clashes |
| - Zero landlord ownership vetting  | - No fair rent-share breakdown   | - Lack of compatibility   |
+------------------------------------+----------------------------------+---------------------------+
```

### 1.2.1 Problem 1: Unstructured and Decentralized Rental Information

Rental listings for UiTM Jasin students are currently scattered across disparate WhatsApp and Telegram chat groups without standardized formatting or centralized indexing. Important advertisements rapidly get buried under conversational traffic, causing severe information decay and forcing students to repeatedly ask for basic details.

```
[INSERT FIGURE 1.2: Problems faced when searching for rental house information - Retain from original Word Document]
```

*Figure 1.2: Problems faced when searching for rental house information.*

As evidenced by the survey findings in Figure 1.2, among the **33 respondents**:
* **87.9%** reported that existing rental information is unorganized and scattered.
* **72.7%** indicated that rental listings lack sufficient property details (e.g., exact addresses, furnishing status, room breakdowns).
* **69.7%** experienced severe difficulty retrieving past rental advertisements from chat histories.

```
[INSERT FIGURE 1.3: Frequency of missing important rental information in chat groups - Retain from original Word Document]
```

*Figure 1.3: Frequency of missing important rental information in chat groups.*

Furthermore, as highlighted in Figure 1.3, **84.9% of respondents** affirmed that they **frequently or very frequently miss critical rental notices** shared in chat groups due to message overload. 

In addition to information dispersion, current channels lack institutional governance. Anyone can post an advertisement, creating vulnerabilities to fraudulent listings, inaccurate rental rates, and unverified landlords. University administrative bodies like URHP possess zero visibility over private student accommodations, preventing them from auditing housing safety or assisting students during disputes.

### 1.2.2 Problem 2: Inefficient Rental Evaluation and Unstructured Room Booking

Under the existing paradigm, students lack analytical filtering tools to evaluate prospective houses against their budgetary and logistical requirements. Comparing properties across Jasin requires manual note-taking, which is inefficient and error-prone.

```
[INSERT FIGURE 1.4: Difficulty level in selecting suitable rental houses - Retain from original Word Document]
```

*Figure 1.4: Difficulty level in selecting suitable rental houses.*

Survey results depicted in Figure 1.4 demonstrate that **54.5% of respondents found choosing a suitable rental house very difficult**, while **36.4% found it difficult**. Cumulatively, **90.9% of non-resident students struggle to select housing** aligned with their budget, campus proximity, and household preferences. Additionally, Figure 1.2 confirms that **75.8% of students feel overwhelmed** by excessive, unstructured rental options.

Beyond high-level house discovery, existing mechanisms fail to address room-level inventory management. Rental houses are composed of multiple bedrooms (master, standard, single, shared), yet listings rarely specify exact room capacities, current occupants, or private room availability. Students cannot submit formal tenancy applications with defined check-in dates, and landlords lack structured dashboards to approve tenants, resulting in double-booking and haphazard tenant allocation. Furthermore, students lack transparent calculations of individual rent shares when bedrooms have unequal occupancies.

### 1.2.3 Problem 3: Interpersonal Lifestyle Conflicts and Incompatible Housemate Selection

Sharing a private rental home requires compatible lifestyle habits among co-tenants. However, non-resident students currently find housemates through random roommate appeals on Telegram or convenience pairings with acquaintances.

```
[INSERT FIGURE 1.5: Difficulty in finding compatible housemates based on lifestyle preferences - Retain from original Word Document]
```

*Figure 1.5: Difficulty in finding compatible housemates based on lifestyle preferences.*

As shown in Figure 1.5, **78.8% of surveyed students reported that finding compatible housemates based on lifestyle preferences is very difficult**. Without a dedicated matchmaking platform, students cannot evaluate prospective co-tenants' daily routines prior to signing leases.

```
[INSERT FIGURE 1.6: Problems faced when searching for suitable housemates - Retain from original Word Document]
```

*Figure 1.6: Problems faced when searching for suitable housemates.*

The survey results in Figure 1.6 detail the specific lifestyle friction points encountered by students:
* **75.8%** identified **sleeping schedule conflicts** (e.g., night owls rooming with early risers) as a severe issue.
* **69.7%** reported difficulties finding **trustworthy and responsible housemates**.
* **66.7%** experienced friction regarding **smoking and vaping habits** in shared living spaces.
* **63.6%** encountered severe conflicts regarding **cleanliness standards and hygiene maintenance**.

These domestic conflicts degrade students' mental well-being, disrupt study environments, and frequently lead to premature lease abandonments. A structured system is necessary to quantify lifestyle compatibility while strictly upholding institutional gender boundaries.

---

## 1.3 Proposed Solutions

To definitively resolve these three empirical challenges, the **Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`)** provides a secure, web-based platform tailored for the UiTM Jasin community. Developed using the Laravel 11 MVC framework, Tailwind CSS, Alpine.js, and MySQL, the platform introduces four interconnected solution modules:

```
+----------------------------------------------------------------------------------------------------+
|                                    PROPOSED SYSTEM SOLUTION MODULES                                |
+---------------------------------+----------------------------------+-------------------------------+
| 1. Centralized & Verified       | 2. Structured Room Inventory     | 3. Multi-Criteria Directory   |
|    Rental Directory with URHP   |    & Tenancy Application         |    & Dynamic Gender Locking   |
| - Landlord self-service listing | - Auto-generation of bedrooms    | - Search budget, distance, km |
| - Mandatory utility bill upload | - Private vs shared occupancy    | - Strict gender isolation     |
| - URHP administrative approval  | - Landlord approval workflow     | - Dynamic lock on first tenant|
| - Reasoned rejection via chat   | - Transparent rent-share formula | - Alpine.js media modal       |
+---------------------------------+----------------------------------+-------------------------------+
                                  | 4. Weighted Lifestyle Housemate Matching Engine                  |
                                  | - 8 behavioral dimensions with student-defined priority weights   |
                                  | - Normalized Weighted Scoring Model (0 - 100%)                   |
                                  | - Integrated contextual in-app chat with floating reference cards |
                                  +------------------------------------------------------------------+
```

### 1.3.1 Centralized and Verified Rental Platform with URHP Governance
Directly addressing **Problem 1**, the system provides a centralized repository replacing informal chat groups. Authorized landlords register property listings through a structured self-service form, supplying titles, addresses, rental fees, campus distances, GPS coordinates, furnishing conditions, photo galleries, and video walkthroughs.

To eliminate ghost listings and rental fraud, the system integrates an **URHP Administrative Verification Pipeline**. Landlords must upload an official proof-of-ownership document (e.g., a recent Tenaga Nasional Berhad (TNB) electricity bill or Syabas water bill). URHP administrative officers inspect these documents on a dedicated audit dashboard (`/upnr/verification`). Listings are published to the student directory only upon explicit administrative approval. If a listing is rejected, the administrator must provide a written justification, which the system automatically dispatches to the landlord's in-app chat inbox, enabling prompt listing update and document resubmission (`UC007 / UC009`).

### 1.3.2 Structured Room Inventory and Tenancy Application Workflow
Directly addressing **Problem 2**, the system extends beyond generic property listings by implementing a discrete bedroom inventory model (`PropertyRoom` and `RoomTenant`). Landlords can auto-generate room breakdowns matching house specifications (e.g., Master Bedroom, Bedroom 2) or define custom rooms with designated capacities (1 to 6 occupants).

Students submit formal **Room Tenancy Applications (`UC013`)** specifying desired rooms, check-in/out dates, and occupancy types (private or shared). Landlords review incoming applications on their dashboard and approve or reject them with a single click. Approval automatically places the student into the room tenancy ledger, updates private room locks, and dispatches a congratulations notice via in-app chat. Furthermore, the **Student Accommodation Portal (`UC017`)** calculates dynamic rent shares for active residents:
$$\text{Rent Per Share} = \frac{\text{Property Monthly Rent}}{\sum \text{Occupied Shares}}$$
$$\text{Student Monthly Due} = \text{Individual Shares} \times \text{Rent Per Share}$$
This guarantees transparent, fair financial breakdowns among co-tenants.

### 1.3.3 Multi-Criteria Directory Filtering and Gender-Constrained Recommendation
The student directory incorporates multi-attribute filtering, allowing students to filter properties by keyword, maximum monthly budget per occupant, distance from campus (km), and furnishing condition, with sorting options for proximity, lowest price, and available vacancies.

Crucially, the system enforces **Strict Institutional Gender Isolation** and **Dynamic Tenant Locking**:
1. Male and female students only see listings conforming to their gender.
2. When an unassigned property marked as `Any / Mixed` receives its first approved tenant, the system dynamically locks the entire house to that tenant's gender. Opposite-gender students are automatically blocked from viewing or applying for the remaining rooms.

### 1.3.4 Algorithm-Driven Housemate Matching Board with Weighted Scoring Model
Directly addressing **Problem 3**, the system introduces an empirical matchmaking board (`/housemates`) governed by a **Weighted Scoring Model**. Students configure eight behavioral dimensions:
1. Sleeping Routine (*Early Bird* vs. *Night Owl*)
2. Cleanliness Level (*Strict Hygiene* vs. *Moderate*)
3. Smoking / Vaping Policy (*Strictly Non-Smoker* vs. *Smoker/Vaper*)
4. Study Environment (*Silent Study* vs. *Moderate / Music*)
5. Air-Conditioning Usage (*Shared Air-Cond User* vs. *Fan Only / Energy Saver*)
6. Guest Visitation Policy (*Same-Gender Guests Allowed* vs. *No Guests Permitted*)
7. Cooking Frequency (*Cooks Frequently* vs. *Light / Dines Out*)
8. Campus Commute (*Own Vehicle* vs. *Needs Carpool*)

Unlike static questionnaires, students assign individual **Priority Weights** ($p_i \in \{1, 2, 3\}$, representing Low, Medium, and High importance) to each dimension. The algorithm normalizes weights dynamically:
$$w_i = \frac{p_i}{\sum_{k=1}^{8} p_k}$$
The system calculates pairwise similarity ($\text{sim}_i \in \{0, 1\}$) against all candidate profiles of the same gender and computes an aggregate compatibility percentage:
$$\text{Compatibility Score} = \text{round}\left( \sum_{i=1}^{8} (w_i \times \text{sim}_i) \times 100 \right)$$
Candidates are ranked in descending order on the matching board. Detailed visual badges display specific matching and conflicting traits alongside target properties, and students can initiate instant inquiries through integrated contextual in-app chat.

---

## 1.4 Project Aim

The aim of this project is to develop and evaluate a web-based **Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`) for Non-Resident Students at UiTM Cawangan Melaka Kampus Jasin**, establishing a centralized, institutionally governed platform that provides verified property listings, structured room inventory management, URHP administrative ownership vetting, and algorithmically driven housemate compatibility matching.

---

## 1.5 Project Objectives

To achieve this project aim, the following specific objectives are established:

1. **To gather and analyze the requirements** for an off-campus rental discovery, room booking, and housemate recommendation system for UiTM Jasin non-resident students, landlords, and URHP administration through empirical surveys and stakeholder interviews.
2. **To design the software architecture, database schema, and algorithmic workflows** of the system, incorporating the Weighted Scoring Model for lifestyle compatibility matching, Content-Based Filtering for property discovery, institutional gender isolation rules, and URHP document verification pipelines.
3. **To develop the web-based system** using the Laravel 11 MVC framework, MySQL relational database, Tailwind CSS, Alpine.js, and Google OAuth Single Sign-On, integrating landlord self-service, room tenancy workflows, administrative audit consoles, and real-time contextual in-app messaging.
4. **To test and evaluate the functionality, usability, and algorithmic accuracy** of the developed platform with target non-resident students, landlords, and URHP university housing administrators.

---

## 1.6 Project Scopes

The operational and technical boundaries of this project are defined across four domains:

### 1.6.1 Operational and Geographic Scope
* The physical scope is focused on residential neighborhoods surrounding **UiTM Cawangan Melaka Kampus Jasin** within a 15-kilometer radius, encompassing standard student housing zones such as Taman Seri Jasin, Taman Maju, Bandar Jasin Bestari, Taman Merbau, and Bemban.
* The temporal development scope spans two consecutive academic semesters: **Semester March 2026 – August 2026** (Requirement Gathering, Architectural Design, and Core Module Prototyping) and **Semester October 2026 – February 2027** (System Refinement, Algorithmic Tuning, Comprehensive Evaluation, and Final Documentation).

### 1.6.2 User and Target Audience Scope
The platform serves three authenticated user classes:
1. **UiTM Jasin Non-Resident Students:** Must authenticate via official institutional Google accounts (`@student.uitm.edu.my`) and provide validated 10-digit UiTM Student IDs.
2. **Property Landlords & Managers:** Private residential property owners offering housing to UiTM students, required to provide verified contact details and utility bills.
3. **URHP Administrators:** Authorized officers from *Unit Residensi & Hospitaliti Pelajar* responsible for auditing utility bills, approving listings, and monitoring non-resident student housing distribution.

### 1.6.3 Technical and Algorithmic Scope
* **Back-End Architecture:** PHP 8.2 with Laravel 11 implementing the Model-View-Controller (MVC) pattern, Eloquent ORM, and Role-Based Access Control (RBAC).
* **Front-End Interface:** Responsive blade views styled with Tailwind CSS and enhanced with Alpine.js for interactive modals, media galleries, and dynamic form toggles.
* **Database Management:** MySQL 8.0 relational schema normalized to 3NF, enforcing foreign key cascades, spatial coordinate indexing, and JSON attributes.
* **Algorithmic Engine:**
  * Multi-criteria Content-Based Filtering with dynamic room-level budget evaluations for property discovery.
  * Weighted Scoring Model with dynamic weight normalization across eight lifestyle behavioral dimensions for housemate matching.
  * Automated gender isolation scopes with runtime Dynamic Tenant Locking on shared properties.
* **Communication Subsystem:** Native in-app messaging supporting floating contextual badges for rental listings, room tenancy applications, and URHP administrative audit notices.

### 1.6.4 System Limitations and Out-of-Scope Elements
* **Financial Payment Gateways:** The system does not process direct digital banking, credit card checkouts, or rental deposits (deposit payment states are tracked administratively without handling monetary funds).
* **Legal Tenancy Contracts:** The system does not generate legally binding digital tenancy agreements or provide cryptographic e-signatures.
* **Physical On-Site Inspections:** URHP verification is restricted to digital authentication of ownership documents (utility bills); on-site structural inspections remain the private responsibility of tenants and landlords.

---

## 1.7 Project Significance

The implementation of the `uitm-rental-system` delivers substantial practical, social, and administrative benefits to all core stakeholders:

### 1.7.1 Significance to Non-Resident (NR) Students
* **Centralized & Vetted Accommodations:** Eliminates the burden of combing through noisy Telegram streams. Guarantees that every listing has been audited and approved by URHP, drastically reducing the risk of rental scams.
* **Transparent Room Inventory & Financials:** Provides clear visibility into room-level capacities, vacancy statuses, and mathematical rent-share breakdowns, eliminating financial ambiguity.
* **Compatible Living Arrangements:** The Weighted Scoring Model empowers students to select housemates with compatible sleep, hygiene, study, and social routines, fostering domestic stability and academic success.

### 1.7.2 Significance to Landlords
* **Targeted Institutional Market:** Provides landlords with direct access to enrolled, verified UiTM Jasin students, significantly reducing vacancy durations.
* **Structured Property & Room Management:** Landlords gain intuitive self-service tools to partition properties into bedrooms, manage tenant allocations, and process tenancy applications systematically.
* **Transparent Verification & Feedback:** The URHP audit pipeline provides landlords with clear feedback via in-app chat if documentation is defective, facilitating straightforward resubmission.

### 1.7.3 Significance to URHP (*Unit Residensi & Hospitaliti Pelajar*)
* **Institutional Governance & Scam Prevention:** Equips university housing officers with centralized administrative consoles to audit landlord utility bills, safeguarding students from unverified off-campus housing.
* **Off-Campus Student Visibility:** Provides real-time analytical dashboards tracking student residential distribution across Jasin, bolstering the university's capacity for non-resident welfare and emergency response.

---

## 1.8 Outline of the Proposal

This final year project documentation is organized into three principal chapters:

* **Chapter 1: Introduction:** Establishes the study background, empirical problem statement derived from the 33-respondent survey, proposed four-pillar solution architecture, project aim, research objectives, four-fold operational scopes, and stakeholder significance.
* **Chapter 2: Literature Review:** Conducts a comprehensive analysis of existing rental platforms, comparative software development methodologies (Waterfall vs. Agile vs. Spiral), recommendation algorithms (Content-Based Filtering vs. Collaborative Filtering vs. Weighted Scoring Models), and peer-reviewed housemate compatibility systems.
* **Chapter 3: Methodology:** Formulates the adapted Waterfall development lifecycle, detailing requirements gathering techniques, UML system design models, database normalization, implementation technology stacks, and verification testing strategies.

---

## 1.9 Summary

Chapter 1 established the academic foundation and operational motivation for developing the Rental Accommodation and Housemate Recommendation System (`uitm-rental-system`) for Non-Resident Students at UiTM Cawangan Melaka Kampus Jasin. The empirical survey of 33 NR students validated that off-campus housing discovery is hindered by scattered information (87.9%), lack of detailed property data (72.7%), missed notices (84.9%), high house selection difficulty (90.9%), and acute lifestyle compatibility mismatches (78.8%). 

To overcome these deficiencies, a centralized web architecture is introduced comprising landlord self-service listings, URHP utility bill verification, room-level tenancy applications, dynamic gender locking, and an eight-dimension Weighted Scoring Model for housemate matching. Guided by four concrete project objectives and clearly demarcated operational scopes, the system delivers verified, secure, and harmonious off-campus living for UiTM Jasin students. The subsequent chapter conducts an in-depth literature review of related technological and algorithmic approaches.
