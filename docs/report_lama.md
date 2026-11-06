EXAMINER

TS. NOR AZLIN BINTI ROSLI

**UNIVERSITI TEKNOLOGI MARA**

**RENTAL RECOMMENDATION AND HOUSEMATE FINDER SYSTEM FOR NR STUDENTS UITM
JASIN**

**MUHAMMAD IKMAL BIN RUSSLI**

**BACHELOR OF INFORMATION SYSTEMS (Hons.) INFORMATION SYSTEMS
ENGINEERING**

**JUNE 2026\**

**Universiti Teknologi MARA**

**Rental Recommendation and Housemate Finder System for NR Students UiTM
Jasin**

**Muhammad Ikmal Bin Russli**

**Proposal submitted in fulfillment of the requirements for Bachelor of
Information Systems (Hons.) Information Systems Engineering**

**Faculty of Computer and Mathematical Sciences**

# SUPERVISOR APPROVAL

**RENTAL RECOMMENDATION AND HOUSEMATE FINDER SYSTEM FOR NR STUDENTS UITM
JASIN**

By

**MUHAMMAD IKMAL BIN RUSSLI**

**2025121149**

This proposal was prepared under the supervision of the project
supervisor, En. Mohd Shukor bin Abd Rahman. It was submitted to the
Faculty of Computer and Mathematical Sciences and was accepted in
partial fulfillment of the requirements for the degree of Bachelor of
Information System (Hons.) Information System Engineering.

Approved by

........................................

EN. MOHD SHUKOR BIN ABD RAHMAN

Project Supervisor

Date: 18 JUNE 2026

# STUDENT DECLARATION

I certify that this thesis and the project to which it refers is the
product of my own work and that any idea or quotation from the work of
other people, published or otherwise are fully acknowledged in
accordance with the standard referring practices of the discipline.

\...\...\...\...\...\...\...\...\...\...\...\...\...\...\...\...\...\.....

MUHAMMAD IKMAL BIN RUSSLI

2025121149

JUNE 18, 2026

# TABLE OF CONTENTS {#table-of-contents .TOC-Heading}

**CONTENT PAGE**

[SUPERVISOR APPROVAL [i](#supervisor-approval)](#supervisor-approval)

[STUDENT DECLARATION [ii](#student-declaration)](#student-declaration)

[LIST OF FIGURES [vi](#list-of-figures)](#list-of-figures)

[LIST OF TABLES [vii](#list-of-tables)](#list-of-tables)

[LIST OF ABBREVIATIONS
[viii](#list-of-abbreviations)](#list-of-abbreviations)

[CHAPTER 1 INTRODUCTION [9](#introduction)](#introduction)

[1.1 Background of Study
[9](#background-of-study)](#background-of-study)

[1.2 Problem Statement [11](#problem-statement)](#problem-statement)

[1.2.1 Rental information is not centralised
[11](#rental-information-is-not-centralised)](#rental-information-is-not-centralised)

[1.2.2 Difficulty in selecting suitable rental houses
[13](#difficulty-in-selecting-suitable-rental-houses)](#difficulty-in-selecting-suitable-rental-houses)

[1.2.3 Difficulty in finding suitable housemates
[14](#difficulty-in-finding-suitable-housemates)](#difficulty-in-finding-suitable-housemates)

[1.3 Proposed Solutions [15](#proposed-solutions)](#proposed-solutions)

[1.3.1 Centralised Rental Platform
[16](#centralised-rental-platform)](#centralised-rental-platform)

[1.3.2 House Rental Recommendations
[16](#house-rental-recommendations)](#house-rental-recommendations)

[1.3.3 Housemate Finder Board
[17](#housemate-finder-board)](#housemate-finder-board)

[1.4 Project Aim [18](#project-aim)](#project-aim)

[1.5 Project Objectives [18](#project-objectives)](#project-objectives)

[1.6 Project Scopes [18](#project-scopes)](#project-scopes)

[1.7 Project Significances
[19](#project-significances)](#project-significances)

[1.7.1 Significance to Non-Resident (NR) Students
[19](#significance-to-non-resident-nr-students)](#significance-to-non-resident-nr-students)

[1.7.2 Significance to Landlords
[20](#significance-to-landlords)](#significance-to-landlords)

[1.7.3 Significance to UPNR (Unit Pengurusan Non-Resident)
[20](#significance-to-upnr-unit-pengurusan-non-resident)](#significance-to-upnr-unit-pengurusan-non-resident)

[1.8 Outline of the Proposal
[20](#outline-of-the-proposal)](#outline-of-the-proposal)

[1.9 Summary [21](#summary)](#summary)

[CHAPTER 2 LITERATURE REVIEW
[22](#literature-review)](#literature-review)

[2.1 Overview [22](#overview)](#overview)

[2.1.1 Centralised Rental Information
[23](#centralised-rental-information)](#centralised-rental-information)

[2.1.2 Housing Recommendations System
[23](#housing-recommendations-system)](#housing-recommendations-system)

[2.1.3 Housemate Finder Board
[24](#housemate-finder-board-1)](#housemate-finder-board-1)

[2.1.4 Information Verification and Rating System
[25](#information-verification-and-rating-system)](#information-verification-and-rating-system)

[2.2 System Methodology [25](#system-methodology)](#system-methodology)

[2.2.1 Waterfall Model [25](#waterfall-model)](#waterfall-model)

[2.2.2 Agile Model [27](#agile-model)](#agile-model)

[2.2.3 Spiral Model [28](#spiral-model)](#spiral-model)

[2.2.4 Comparison of System Methodologies
[29](#comparison-of-system-methodologies)](#comparison-of-system-methodologies)

[2.3 System Platform [31](#system-platform)](#system-platform)

[2.3.1 Web-Based System [32](#web-based-system)](#web-based-system)

[2.3.2 Mobile Application
[33](#mobile-application)](#mobile-application)

[2.3.3 System comparison [34](#system-comparison)](#system-comparison)

[2.4 Recommendation Algorithm
[36](#recommendation-algorithm)](#recommendation-algorithm)

[2.4.1 Content-Based Filtering
[36](#content-based-filtering)](#content-based-filtering)

[2.4.2 Ruled-Based Logic [37](#ruled-based-logic)](#ruled-based-logic)

[2.4.3 Weighted Scoring Model
[38](#weighted-scoring-model)](#weighted-scoring-model)

[2.4.4 Collaborative Filtering (CF)
[38](#collaborative-filtering-cf)](#collaborative-filtering-cf)

[2.4.5 Comparison [39](#comparison)](#comparison)

[2.5 Related Work [42](#related-work)](#related-work)

[2.5.1 Mudah.my [42](#mudah.my)](#mudah.my)

[2.5.2 iBilik [43](#ibilik)](#ibilik)

[2.5.3 SpeedHome [44](#speedhome)](#speedhome)

[2.5.4 Comparison of Existing Systems
[45](#comparison-of-existing-systems)](#comparison-of-existing-systems)

[2.6 Housemate Finder [46](#housemate-finder)](#housemate-finder)

[2.6.1 Lifestyle Preferences Factors
[47](#lifestyle-preferences-factors)](#lifestyle-preferences-factors)

[2.6.2 Compatibility Scoring Metrics
[47](#compatibility-scoring-metrics)](#compatibility-scoring-metrics)

[2.6.3 Gender Boundaries Constraint
[48](#gender-boundaries-constraint)](#gender-boundaries-constraint)

[2.6.4 Comparison of Housemate Finder Elements
[48](#comparison-of-housemate-finder-elements)](#comparison-of-housemate-finder-elements)

[2.7 Discussion [51](#discussion)](#discussion)

[2.8 Summary [53](#summary-1)](#summary-1)

[CHAPTER 3 METHODOLOGY [54](#methodology)](#methodology)

[3.1 Waterfall Methodology
[54](#waterfall-methodology)](#waterfall-methodology)

[3.2 Development Phases [55](#development-phases)](#development-phases)

[3.2.1 Phase 1: Requirement Gathering
[58](#phase-1-requirement-gathering)](#phase-1-requirement-gathering)

[3.2.2 Phase 2: Requirement Analysis
[58](#phase-2-requirement-analysis)](#phase-2-requirement-analysis)

[3.2.3 Phase 3: Design [60](#phase-3-design)](#phase-3-design)

[3.2.4 Phase 4: Implementation
[61](#phase-4-implementation)](#phase-4-implementation)

[3.3 Hardware and Software Requirements
[62](#hardware-and-software-requirements)](#hardware-and-software-requirements)

[3.4 Summary [64](#summary-2)](#summary-2)

[REFERENCES [65](#references)](#references)

[APPENDICES [68](#appendices)](#appendices)

[APPENDIX A: QUESTIONNAIRE RESULT
[69](#appendix-a-questionnaire-result)](#appendix-a-questionnaire-result)

[APPENDIX B: GANTT CHART
[75](#appendix-b-gantt-chart)](#appendix-b-gantt-chart)

# 

# LIST OF FIGURES

**FIGURE PAGE**

[**‎1.1** Current business process flow of finding rental housing and
housemates for UiTM Jasin students [10](#_Toc232670668)](#_Toc232670668)

[**‎1.2** Problems faced when searching for rental house information
[12](#_Toc232670669)](#_Toc232670669)

[**1.3** Frequency of missing important rental information in chat
groups [13](#_Toc232670670)](#_Toc232670670)

[**‎1.4** Difficulty level in selecting suitable rental houses
[14](#_Toc232670671)](#_Toc232670671)

[**‎1.5** Difficulty in finding compatible housemates based on lifestyle
preferences [15](#_Toc232670672)](#_Toc232670672)

[**‎1.6** Problems faced when searching for suitable housemates
[15](#_Toc232670673)](#_Toc232670673)

[**‎2.1** Literature overview for Rental Recommendation and Housemate
Finder System for NR Students UiTM Jasin
[22](#_Toc232670674)](#_Toc232670674)

[**‎2.2** The Waterfall Model Architecture
[26](#_Toc232670675)](#_Toc232670675)

[**2.3** The Agile Model Framework [27](#_Toc232670676)](#_Toc232670676)

[**‎2.4** The Spiral Model Framework
[28](#_Toc232670677)](#_Toc232670677)

[**‎3.1** Waterfall Methodology Architecture
[54](#_Toc232670678)](#_Toc232670678)

# LIST OF TABLES

**TABLE PAGE**

[**‎2.1** Comparison Table of System Methodologies
[29](#_Toc232670679)](#_Toc232670679)

[**‎2.2** Comparison Table of System Platform
[34](#_Toc232670680)](#_Toc232670680)

[**‎2.2** (Continued) [35](#_Toc232670681)](#_Toc232670681)

[**‎2.3** Comparison Table of Recommendation Algorithms
[40](#_Toc232670682)](#_Toc232670682)

[**‎2.3** (Continued) [41](#_Toc232670683)](#_Toc232670683)

[**‎2.4** Comparison Table of Related Work
[45](#_Toc232670684)](#_Toc232670684)

[**‎2.4** (Continued) [46](#_Toc232670685)](#_Toc232670685)

[**‎2.5** Comparison Table of Housemate Finder Elements
[49](#_Toc232670686)](#_Toc232670686)

[**‎2.5** (Continued) [50](#_Toc232670687)](#_Toc232670687)

[**‎3.1** Project Framework using SDLC Approach
[55](#_Toc232670688)](#_Toc232670688)

[**‎3.1** (Continued) [56](#_Toc232670689)](#_Toc232670689)

[**‎3.1** (Continued) [57](#_Toc232670690)](#_Toc232670690)

[**‎3.1** (Continued) [58](#_Toc232670691)](#_Toc232670691)

[**‎3.2** Software Specifications [62](#_Toc232670692)](#_Toc232670692)

[**‎3.3** Hardware Specifications [63](#_Toc232670693)](#_Toc232670693)

  -----------------------------------------------------------------------
  **CBF**                            Content-Based Filtering
  ---------------------------------- ------------------------------------
  **CF**                             Collaborative Filtering

  **DCD**                            Domain Class Diagram

  **ERD**                            Entity Relationship Diagram

  **HEP**                            Student Affairs Division

  **JPNR**                           Jawatankuasa Perwakilan Non-Resident

  **MVC**                            Model-View-Controller

  **NR**                             Non-Resident

  **SAW**                            Simple Additive Weighting

  **SDD**                            Software Design Diagram

  **SDLC**                           Software Development Life Cycle

  **SRS**                            Software Requirement Specification

  **SSD**                            System Sequence Diagram

  **UCD**                            Use Case Diagram

  **UiTM**                           Universiti Teknologi MARA

  **UPNR**                           Unit Pengurusan Non-Resident
  -----------------------------------------------------------------------

# LIST OF ABBREVIATIONS

#  INTRODUCTION

This project is entitled Rental Recommendation and Housemate Finder
System for Non-Resident Students UiTM Jasin. This chapter explains the
background of the study and the current situation faced by Non-Resident
Students UiTM. It also presents the problem statement, followed by the
project aim and objectives.

## Background of Study

> Non-resident (NR) students at UiTM Jasin who live outside the campus
> hostel need to find accommodation that suits their needs during their
> studies. According to a preliminary interview with the President of
> Jawatankuasa Perwakilan Non-Resident (JPNR) UiTM Jasin, the search for
> rental homes is mainly through informal networks like Telegram groups.
> Landlords usually post rental information such as price, location, and
> contact information straight into these chat groups. This means that
> students will need to scroll through hundreds of messages and then
> find the right ones to choose from. This is a very unstructured
> process, the information is disjointed, incomplete and can be lost in
> new conversations, making it difficult for students to assess and
> compare houses.\
> \
> Moreover, students also encounter a great deal of trouble in making
> decisions as there is no filtering or recommendation system to satisfy
> their budget, distance and facility needs. Students also have trouble
> locating compatible housemates, as well as a physical home. There
> isn\'t a particular place to connect students with comparable
> lifestyle preferences, and they have to rely on random group posts or
> word of mouth. The manual and inefficient rental and housemate
> searching process faced by the students is represented in Figure 1.1.\
> \
> As a result, students frequently find themselves in unsuitable housing
> or with housemates that do not suit their lifestyle. For this reason,
> there should be an appropriate system to provide all the rental
> information in one central area and to facilitate students to easily
> make better choices. This project aims to address this issue by
> creating the Rental Recommendation and Housemate Finder System for NR
> Students UiTM Jasin. System for NR Students UiTM Jasin.

![[]{#_Toc232670668 .anchor}**Figure ‎1.1** Current business process flow
of finding rental housing and housemates for UiTM Jasin
students](media/image1.png){width="2.5351257655293087in"
height="7.221911636045494in"}

> Figure 1.1 illustrates the current manual process of finding rental
> housing and housemates among NR students at UiTM Jasin. Landlords
> first post rental information in Telegram groups. Students then go
> through the messages manually to search for suitable rental options.
> After identifying potential houses, students compare aspects such as
> price, location and available facilities. When a house seems suitable,
> they contact the landlord through messaging applications. Students who
> need housemates also search for them separately through the same
> Telegram groups. This process is carried out manually, where students
> post or respond to available room vacancies. If a compatible housemate
> is found, communication continues. Otherwise, the search continues
> repeatedly. Overall, finding rental houses and suitable housemates
> through Telegram groups requires considerable effort because the
> process relies heavily on manual searching and scattered information.

##  Problem Statement

> At present, the rental housing search of non-resident students is not
> well organized and there is no proper system in place. This results in
> a few problems for students in their search for lodging. In order to
> gain a better understanding of these problems, a preliminary survey
> was sent out to NR students at UiTM Jasin to find out the problems
> they come across in looking for rental houses and suitable housemates.
> According to the survey, this creates three major issues --
> information about rentals is not centralized, students have trouble
> finding a house they want to rent, and they have trouble finding a
> housemate that is compatible with them. The following are descriptions
> of the problems identified:

### Rental information is not centralised

> Information about rentals for non-resident students is largely shared
> through WhatsApp and Telegram groups. The information, however, is not
> structured and is scattered. With the number of houses for rent
> rising, students are encountering problems in locating, comparing and
> tracking available houses to rent. Messages can also be lost, and
> important information may not be seen as it gets buried in chat
> conversations. As illustrated in Figure 1.2, from the 33 respondents,
> 87.9% said that rental information is not organized and 72.7%
> indicated that rental listings are often not detailed enough. In
> addition, 69.7% of the respondents said that they had problems finding
> previous rental posts. The results indicate that the existing rental
> information sharing methods are inefficient and not well centralized,
> thereby making it difficult for students to obtain reliable housing
> information. In addition, as stated in Figure 1.3, 84.9% of the
> respondents stated that they frequently or very frequently miss
> important rental information shared through chat groups. This means
> the current communication channels are not working well to manage
> rental information efficiently and create a risk of students missing
> suitable accommodation opportunities.

![[]{#_Toc232670669 .anchor}**Figure ‎1.2** Problems faced when searching
for rental house
information](media/image2.png){alt="Forms response chart. Question title: What problems do you usually face when searching for rental housing? (Select all that apply). Number of responses: 33 responses."
width="5.147997594050744in" height="2.755284339457568in"}

*\*

> ![Forms response chart. Question title: How often do you miss
> important rental information in chat groups? . Number of responses: 33
> responses.](media/image3.png){width="5.197916666666667in"
> height="2.3652340332458444in"}
>
> []{#_Toc232670670 .anchor}**Figure ‎1.3** Frequency of missing
> important rental information in chat groups

### Difficulty in selecting suitable rental houses

> There are no filters for students to choose appropriate rental houses
> and recommendation support. They have to go through many rental
> listings themselves and compare the price, distance, and available
> facilities. This process is time consuming and increases the risk of
> making unsuitable rental decisions.
>
> Based on the survey results presented in Figure 1.4, 54.5% of
> respondents stated that choosing a suitable rental house is very
> difficult, while 36.4% found it difficult. This implies that 90.9% of
> the respondents have difficulties finding rental houses that are
> suitable for their preferences and needs.
>
> Furthermore, Figure 1.2 shows that 75.8% of the respondents had
> experienced problems because they had too many rental options
> available. This indicates that students have difficulties evaluating
> and comparing rental listings, which are unstructured and not properly
> filtered.
>
> Hence, a system that can assist students in making better rental
> decisions is needed. These decisions should match their preferences
> and requirements.

![Forms response chart. Question title: How difficult is it for you to
choose a suitable house?. Number of responses: 33
responses.](media/image4.png){width="5.21875in" height="2.2125in"}

> []{#_Toc232670671 .anchor}**Figure ‎1.4** Difficulty level in selecting
> suitable rental houses

### Difficulty in finding suitable housemates

> Students encounter difficulties in finding a suitable housemate, who
> has similar lifestyle and social behaviour. There is no specific
> website for the students to post their house vacancies or to look for
> a house mate who is compatible with them. The majority of students use
> word of mouth or random posts in a chat group, which is inefficient
> and unreliable. This can lead to a delay in filling vacancies, and
> students might need to agree to unsuitable living arrangements.
>
> According to the survey of 33 respondents as stated in Figure 1.5,
> 78.8% said that it was very difficult to find a suitable lifestyle
> match with housemates. This suggested that there were difficulties in
> recognising when housemates have similar living patterns and
> preferences.
>
> Also, as detailed in Figure 1.6, 75.8% of the respondents said that
> sleeping schedule conflicts were a huge problem when choosing
> housemates and 69.7% of them said that they struggle to find
> trustworthy housemates. Other frequently reported problems are
> conflicts with smoking habits (66.7%) and preference for cleanliness
> (63.6%). Together, these findings indicate that lifestyle
> compatibility is crucial in the case of shared accommodation
> arrangements and emphasize the importance of a more structured system
> in matching housemates.

![[]{#_Toc232670672 .anchor}**Figure ‎1.5** Difficulty in finding
compatible housemates based on lifestyle
preferences](media/image5.png){alt="Forms response chart. Question title: How difficult is it to find compatible housemates based on lifestyle preferences?. Number of responses: 33 responses."
width="5.199945319335083in" height="2.667350174978128in"}

![](media/image6.png){alt="Forms response chart. Question title: What problems do you face when searching for housemates?  (Select all that apply). Number of responses: 33 responses."
width="5.358861548556431in" height="2.5505949256342957in"}

[]{#_Toc232670673 .anchor}**Figure ‎1.6** Problems faced when searching
for suitable housemates

## Proposed Solutions

> A web-based system is proposed as a complete and comprehensive
> solution to tackle the housing and housemate issues of the
> Non-resident (NR) students of UiTM Jasin. This system aims to address
> the unstructured search mechanisms in social media and chat platforms
> by providing a more structured, transparent, and secure platform.

### Centralised Rental Platform

> The first problem statement is the lack of a centralized and organized
> rental information system in nearby residential areas, and this aspect
> is proposed to be solved by the centralized rental platform. As there
> is no official platform in charge of the University, landlords are
> currently relying on informal means like social media and messaging
> apps such as WhatsApp and Telegram to place their properties for
> renting. The system is built using the Laravel web framework and MySQL
> database to create a single, web-based system that will systematically
> gather, store, and manage accommodation data. Authorized landlords can
> sign up accounts and provide the correct property details like monthly
> rentals, property furniture, appliances like washing machine and
> refrigerator, correct location and images of the property. This saves
> students the time and effort they would otherwise have to spend
> looking for information in long and unstructured advertisements in a
> chat-based applications.

### House Rental Recommendations

> This sub-topic is proposed to address the second problem statement in
> which students find great difficulty and confusion in choosing the
> appropriate rental houses because of information overload. As a
> result, the system is built from the ground up with an automated
> recommendation engine. The recommendation module is developed through
> the implementation of the Content-Based Filtering (CBF) algorithm and
> a Weighted Scoring Model technique.
>
> The engine operates dynamically as it analyses the specific personal
> preference data inputted by the student in the search process,
> including the maximum monthly rental budget and ideal traveling
> distance from the UiTM Jasin campus. The algorithm will then compare
> these individual user needs to the physical characteristics of the
> houses in the system database. Next, the system will produce a
> matching percentage score for every property and rank the rental
> properties from the most compatible to the least.
>
> For a newly developed web application, the CBF technique is very
> effective, as it can effectively solve the cold-start item problem and
> immediately introduce newly registered houses to the students with a
> reasonable and fair recommendation, even if they have not been rented
> by many people.

### Housemate Finder Board

> The Housemate Finder Board module is designed to address the third
> problem statement, which is the key challenge students encounter in
> finding a compatible housemate whose living habits are similar to
> theirs. Random selection of housemates or selection based on informal
> agreements without any background checking can be the source of
> lifestyle issues, emotional stress and personal arguments that can
> disrupt the students\' concentration in the university. This matching
> process is managed systematically by the proposed system, which is
> based on a structured combination of Rule-Based Logic and a Lifestyle
> Compatibility Scoring Setup.
>
> During the first phase of processing, Rule-Based Logic is employed to
> ensure that user privacy and security are not compromised by allowing
> users to be matched only with students of the same gender, and that
> gender boundaries are fully respected, with male students matched with
> male students, and female students with female students. After meeting
> the first criteria, the system is able to analyse the student
> lifestyle profile based on the online questionnaire. The behaviours
> that are key, such as sleeping habits, tolerance of shared space
> cleanliness, smoking or vaping behaviour, and guest policies are
> evaluated and a compatibility score is generated. The score is then
> displayed on the dashboard which helps NR students make informed
> choices in selecting suitable housemates for long-term living.

## Project Aim

> The project will create a Rental Recommendation and Housemate Finder
> System for NR students at UiTM Jasin to make it easier to find
> suitable housing and to enable the rental owners to better manage
> their rental properties.

## Project Objectives

> The objectives of this project are:

h)  To gather and analyse the requirements for a web-based Rental
    Recommendation and Housemate Finder System for NR Students UiTM
    Jasin.

i)  To design a web-based system of Rental Recommendation and Housemate
    Finder System for NR Student UiTM Jasin.

j)  To develop a web-based system of Rental Recommendation and Housemate
    Finder System for NR Student UiTM Jasin.

## Project Scopes

This project is about creating a rental recommendation and housemate
finding system for the students of UiTM Jasin who are interested in
renting houses or finding housemates. This project will be carried out
during the last 2 semesters of this final year, that is March 2026 -
August 2026 and October 2026 - February 2027, which includes
requirements gathering, system design, development and evaluation. The
study is restricted to the residential areas around the UiTM Jasin
campus, which is the common place for students to stay.

The major users of the system are the current non-resident students of
UiTM Jasin who are looking for units, and landlords who want to
advertise their rental properties. Students must register with their
official student email, followed by an automatic email containing a
verification link for identity verification. These target users are
selected for sampling to gather accurate and reliable data on the system
and user requirements via surveys.

The application will be built using standard web technologies such as
HTML, CSS, JavaScript for the front-end, PHP with the Laravel framework
for the back end, and MySQL for database management. For rental
recommendations, the system uses a content-based filtering model
together with weighted scoring. The Integrated Housemate Finder Board
applies rule-based logic based on users\' lifestyle preferences.

An admin verification feature is also included for UPNR (Unit Pengurusan
Non-Resident) administrators to check landlords\' utility bills before
approving listings. In addition, a house rating feature is provided to
help maintain data quality. Online payment transactions, legal
agreements, and complex property management functions are outside the
scope of this project.

## Project Significances

The significances of this project are described according to the
intended beneficiaries/users of this project:

### Significance to Non-Resident (NR) Students

- **Access to Centralised Rental Information and Decision Making:** The
  system acts as a platform where all rental information can be accessed
  at one place by the NR students without the hassle of going to
  different platforms like Telegram groups and social media.
  Furthermore, the rental recommendations will aid the students in
  choosing a rental property depending upon various preferences such as
  cost and proximity to the campus.

- **Easier Matching with Compatible Housemates:** The system\'s
  Housemate Finder Board helps the students find potential housemates
  that share similar lifestyles, which makes it easier for the students
  to decide on their housemates and can possibly avoid future problems.

### Significance to Landlords

- **Efficient Advertisement of Properties:** Through this system,
  landlords get a platform where they can advertise their properties
  targeting UiTM Jasin students, making it easier for them to attract
  their target tenants.

###  Significance to UPNR (Unit Pengurusan Non-Resident)

- **Managing Rental Information Easily:** The system assists manage the
  information related to rentals through landlord and rental listing
  verification. This helps provide students with more reliable rental
  information and reduces the risk of misleading or fraudulent
  advertisements.

## Outline of the Proposal

There are three chapters in this proposal which are:

Chapter 1:

This chapter discusses the background of the study, problem statement,
proposed solutions, project aim, objectives, scopes, and significances
of the project.

Chapter 2:

This chapter reviews existing literature related to rental
recommendation systems, housemate finder systems, software development
methodologies, recommendation algorithms, and existing rental platforms.
This chapter also compares different approaches and technologies to
justify the selection of the methods, platforms, and algorithms used in
the proposed system.

Chapter 3:

This chapter explains the methodology used for developing the system. It
includes the system development approach, tools, technique, and phases
involved in completing the project.

## Summary

This chapter discusses the background of the study and the current
issues faced by non-resident students in finding rental housing. The
problem statement, project aim, and objectives have also been presented.
In addition, the project and its significance to the students were
explained. Overall, this chapter provides an overview of the proposed
system and its purpose.

#  LITERATURE REVIEW

![[]{#_Toc232670674 .anchor}**Figure ‎2.1** Literature overview for
Rental Recommendation and Housemate Finder System for NR Students UiTM
Jasin](media/image7.png){width="5.724436789151356in"
height="3.7004615048118987in"}

## Overview

> This chapter is dedicated to giving a broad overview of the critical
> areas associated with the suggested topic. In particular, it is going
> to focus on the shift from the usage of decentralized systems of
> finding rental information to centralized approaches; necessity to
> create housing recommendation engines to help students make decisions,
> as well as the basics of the process of matching in the context of
> finding digital housemates. In addition, the importance of
> verification and ratings will be discussed.

### Centralised Rental Information

> Finding a rental property has always been a difficult task for
> university students. At present, many NR students at UiTM Jasin use
> decentralised methods to look for suitable housing options. They are
> often based on communication platforms like WhatsApp or Telegram,
> where landlords post the relevant information in public groups. Since
> the number of messages that appear within each day is extremely high,
> new announcements get quickly hidden under numerous chats.
>
> Relying on such methods increases searching costs and creates an
> information asymmetry problem for students (Mohd Mustafa Kamal, 2023).
> For that reason, the development of a centralised web-based system
> becomes particularly necessary. Centralization of data will allow
> storing such important information as price per month, location, and
> other features in one place, making the process much more transparent.
> Moreover, this method simplifies the selection process significantly
> (Vishnu & Nagappan, 2024).

### **Housing Recommendations** System

> The use of even a centralised platform might prove challenging for
> students due to the abundance of options. The problem occurs since
> they have to find a house which will comply with both their budget
> limitations and preferred distance from the university. In order to
> solve this difficulty, current rental platforms tend to provide
> recommendation engines. It can be suggested that Content-Based
> Filtering (CBF) should be used in this case. Such an approach helps to
> find rental properties that match the users\' requirements more
> accurately (Roy & Dutta, 2022).
>
> In addition, the content-based approach proves to be very appropriate
> for the development of new web applications. The main advantage of
> such filtering is that there is no need to collect large amounts of
> user data in advance. Thus, the cold-start problem can be solved
> successfully. Using this method together with a Weighted Scoring
> Model, the NR platform will allow its users to assign different
> weights to the selected criteria. It means that one can give higher
> weight to cheaper housing compared to distance from the university.

### Housemate Finder Board

> One issue that is commonly overlooked when it comes to student renting
> is how compatible housemates are. Incompatibility amongst roommates
> may cause them to experience unnecessary stress and misunderstandings
> on a daily basis. Normally, students search for their housemates
> through traditional notice boards or random social media groups. As a
> result, they end up having lifestyle conflicts as they just agree to
> rent without doing prior research about the other person\'s habits and
> backgrounds (Hoong et al., 2024). This shows how badly a digital
> housemate finder board is required to overcome this problem. A
> compatible housemate is just as important as the rental housing,
> especially because it helps students maintain their mental peace and
> academic concentration throughout their studies.
>
> A structured matching process will provide the opportunity to improve
> overall living harmony in a shared house by taking into account the
> students' normal daily routines, the amount of cleanliness that each
> student prefers to maintain, and each student's study habits. If
> students are able to closely match their daily routine, level of
> cleanliness, and study habits, they will easily be able to prevent any
> living friction between them (Zahran et al., 2024). In this project,
> we will apply A Rule-Based Logic method to the finder board that first
> filters by established strict requirements, including gender
> restrictions. Next, we will utilize the finder board to calculate a
> lifestyle compatibility score for all users. By completing these two
> processes, students will gain not only a place to stay, but also a
> place to stay with peers who will create a truly comfortable and
> supportive living environment.

### Information Verification and Rating System

> With the rapid growth of online rental platforms, the chance of
> students being scammed is increasing. Another common trick used by
> scammers is to advertise fake rental homes online and ask for rent
> payments for units that don\'t exist. As such, ensuring data quality
> and protecting users from fraud are very important for housing
> platforms (Vishnu & Nagappan, 2024).
>
> To prevent such cases among UiTM Jasin students, it is suggested that
> an Admin Verification Module be included in the system. To maintain
> data privacy, the system will assign staff from the Unit Pengurusan
> Non-Resident (UPNR) under HEP to serve as the official administrators
> instead of the student council (JPNR). UPNR will act as a strict
> gatekeeper.

## System Methodology

> A method of system development, also known as the methods to develop a
> system, is a standard method for planning, organizing, and managing
> the process of developing and implementing an information system. The
> proper method for developing an information system is a critical part
> of the systems development life cycle (SDLC) and serves as a reliable
> guide for developers to ensure that the project is completed on time,
> is within budget, and meets all of the user's expectations. In this
> section, three common methodologies are reviewed which are the
> Waterfall Model, the Agile Model, and the Spiral Model. A comparison
> is also made at the end of this section to choose the best and most
> practical approach for developing the proposed Rental Recommendation
> and Housemate Finder System.

### Waterfall Model

> Waterfall Model is a traditional and simple method of software
> development. Thesing et al. (2021) state that this methodology demands
> that all steps in a development phase need to be finished before the
> next phase. It is a linear and structured process and does not go back
> to previous phases. This means that, after the system requirements are
> determined and accepted, they are hard to modify during development.

![[]{#_Toc232670675 .anchor}**Figure ‎2.2** The Waterfall Model
Architecture](media/image8.png){alt="Waterfall Methodology. Waterfall Methodology | by Chathmini Jayathilaka | Medium"
width="5.134292432195975in" height="3.758386920384952in"}

> (Source:
> <https://medium.com/@chathmini96/waterfall-vs-agile-methodology-28001a9ca487>)
>
> The development process follows a logical flow like that of a
> waterfall as illustrated in Figure 2.2. It usually starts with
> requirements gathering, after which, the system is designed,
> implemented, tested, and deployed. One of the major benefits of this
> model is excellent documentation, making monitoring and management of
> the project easier. This model would work well for academic work where
> requirements are predetermined. The Waterfall approach is useful for a
> one-person team to maintain focus and organization without being
> overwhelmed by constant changes in the project\'s requirements within
> the limited time frame of a final year project (Thesing et al., 2021).

### Agile Model

> Unlike the strict rules of Waterfall, the Agile model is a much more
> flexible methodology. Kuhrmann et al. (2022) stated that Agile breaks
> the whole development project into smaller parts called "sprints".
> Instead of delivering the final system at the very end, Agile focuses
> on fast delivery by completing small features one by one. It allows
> developers to make changes at many times during the development
> process if the user requests it.

![[]{#_Toc232670676 .anchor}**Figure ‎2.3** The Agile Model
Framework](media/image9.png){alt="Agile Methodology. Agile Methodology | by Chathmini Jayathilaka | Medium"
width="5.14876968503937in" height="2.5373064304461943in"}

(Source:
<https://medium.com/@chathmini96/agile-methodology-30ec4cdf3fc>)

> As shown in Figure 2.3, the cycle of planning, coding, and testing is
> repeated constantly in every single sprint. This continuous cycle
> allows developers to get quick feedback from users and improve the
> system immediately. However, this model is not very suitable for a
> solo academic project. Agile requires a lot of teamwork, daily
> meetings, and continuous client communication. It is designed for
> large industry projects which are very difficult to follow when the
> system is developed by only one student with a limited timeframe
> (Kuhrmann et al., 2022).

### Spiral Model

> The Spiral model is a unique methodology that combines the
> step-by-step control of the Waterfall model with the repeating cycles
> of Agile. The main focus of this methodology is continuous risk
> analysis. It is designed to prevent software failure before it happens
> by identifying technical risks early in the project (Thesing et al.,
> 2021).

![[]{#_Toc232670677 .anchor}**Figure ‎2.4** The Spiral Model
Framework](media/image10.png){alt="Spiral Model: Phases, Advantages & Disadvantages"
width="5.160984251968504in" height="2.902982283464567in"}

(Source: <https://teachingagile.com/sdlc/models/spiral>)

> According to Figure 2.4, the development process is represented as a
> spiral rather than a sequence of activities, consisting of four main
> phases: planning, risk analysis, engineering, and evaluation. At each
> iteration around the spiral, a more complete version of the software
> is developed and tested. Although the Spiral model is very safe for
> building large and critical software such as banking systems, it
> requires a lot of time. This approach may be too complex and has a
> heavy focus on documentation of risk management, which might not be
> appropriate for a Web-based student project with limited development
> time.

### Comparison of System Methodologies

> The analysis reveals that each development methodology has its pros
> and cons. The best approach to the methodology will vary based on the
> project\'s type and needs. The Waterfall model was selected here
> because it fits well with the requirements of an academic project,
> which has stable requirements, a short development time and a high
> level of documentation requirements (Thesing et al., 2021).

  ------------------------------------------------------------------------
   **Characteristics**  **Waterfall**    **Agile**        **Spiral**
  --------------------- ---------------- ---------------- ----------------
    **Core Concept**    Sequential and   Iterative and    Risk-driven
                        linear           incremental      approach that
                        progression      approach         combines
                        where each phase focusing on      iterative
                        must be          continuous       development with
                        completed before client feedback  systematic risk
                        the next begins  and rapid        analysis
                        (Thesing et al., releases         (Thesing et al.,
                        2021).           (Kuhrmann et     2021).
                                         al., 2022).      

   **Main Advantages**  Highly           Highly flexible  Excellent for
                        structured, easy to requirement   large-scale
                        to manage, and   changes and      projects as it
                        emphasizes       delivers working identifies and
                        strong           software         mitigates
                        documentation    components       technical risks
                        which is ideal   quickly.         early (Thesing
                        for academic                      et al., 2021).
                        grading (Thesing                  
                        et al., 2021).                    
  ------------------------------------------------------------------------

  : []{#_Toc232670679 .anchor}**Table ‎2.1** Comparison Table of System
  Methodologies

**Table 2.1** (Continued)

  ------------------------------------------------------------------------
   **Characteristics**  **Waterfall**    **Agile**        **Spiral**
  --------------------- ---------------- ---------------- ----------------
    **Disadvantages**   Very rigid;      Requires         Highly complex,
                        difficult to     continuous       costly, and
                        accommodate      stakeholder      requires
                        changes once a   involvement and  expertise in
                        phase is         frequent         risk analysis
                        completed        collaboration    and management.
                        (Thesing et al., throughout the   
                        2021).           development      
                                         process, which   
                                         may be           
                                         challenging for  
                                         a single         
                                         developer        
                                         (Kuhrmann et     
                                         al., 2022).      

    **Suitability for   Highly suitable  Less suitable    Less suitable
    Proposed System**   because the      because the      because the
                        project          project is       proposed system
                        requirements are developed by a   is relatively
                        fixed, timeline  single student   small in scope
                        is strict, and   and does not     and does not
                        documentation is require frequent involve
                        prioritized      stakeholder      significant
                        (Thesing et al., collaboration or technical or
                        2021).           iterative        project risks.
                                         releases.        
  ------------------------------------------------------------------------

> The Waterfall model is a systematic and linear development of a system
> as shown in Table 2.1. This approach is especially appropriate when a
> project\'s requirements are well defined from the outset of the
> project, and each phase is finished before moving onto the next.
> Furthermore, the model\'s emphasis on documentation enables it to meet
> the academic needs of this project, in which written reports and
> supporting evidence play a significant part in the assessment process
> (Thesing et al., 2021).
>
> Agile offers more flexibility in the development of the system, but it
> requires continuous collaboration and feedback with stakeholders.
> These requirements may be hard to meet if an individual student
> conducts a final year project. Furthermore, the requirements of the
> proposed system are clearly defined, and do not require frequent
> changes during the development process.
>
> The Spiral model is a development methodology that integrates
> iterative development and risk management activities. The model is
> used mostly in projects with extensive needs and technical risks. With
> the scope of the proposed system being manageable and the use of
> proven technologies, it may not be beneficial to implement the Spiral
> model since it will require additional development effort with little
> gain.
>
> Based on these considerations, the Waterfall model was selected as the
> development methodology for the proposed system. Its clear development
> phases make the project easier to manage and document, which is
> important for a final year project. In addition, the model is suitable
> for a project with clearly defined requirements, a limited development
> timeline, and a single student developer.

## System Platform

> This section reviews the different types of technological platforms
> commonly used to develop an information system. Specifically, it
> discusses the characteristics of web-based systems, and mobile
> application. At the end of this section, a comparison is made to
> justify the best platform choice for the proposal Rental
> Recommendation and Housemate Finder System.

### Web-Based System

> Web-based applications are very popular among developers as they can
> be used on any device via a simple web browser without requiring the
> user to download special programs onto their device. The web platform
> gives a wider screen area when developing systems that conduct
> intensive admin workloads. Such systems would be very useful in
> educational and registration contexts as web-based applications
> created via modern PHP frameworks like Laravel provide a solid
> foundation to create a platform with expanding databases (Himmah &
> Laouar, 2025). This is due to the MVC architecture that Laravel
> employs, which helps to create a separation between databases and
> interfaces. This helps to maintain a smooth and efficient system
> management. Also, web-based applications created through Laravel
> typically achieve high user satisfaction levels as the web pages load
> fast and remain functional even when data is being entered (Pratama &
> Liu, 2026).
>
> In the context of property management systems, having a centralised
> web-based application helps to connect landlords and tenants in one
> place. The information about the available properties will stay within
> one database and will be easily manageable by administrators as well
> as allowing them to track information about users and prepare reports
> systematically (Kolan et al., 2025).
>
> However, web-based applications have certain drawbacks compared to
> mobile apps. First of all, they depend heavily on having an
> uninterrupted internet connection. Without a working internet
> connection, web-based applications cannot perform any actions or work
> offline (Yang et al., 2023). Besides, regular web browsers have no
> ability to access any native phone features. Therefore, the inability
> to use any interactive options such as background push notifications,
> offline cache, and native camera is the main drawback of the web-based
> app (Wadkar et al., 2026; Yang et al., 2023).

### Mobile Application

> Mobile applications are widely developed today because university
> students depend heavily on their smartphones for their daily routines.
> Developing software specifically for mobile operating system like
> Android or iOS allows the application to utilise the native hardware
> functions of the smartphone, such as sending direct push notifications
> and tracking real time locations via GPS. For example, digital
> platforms built specifically for the Android environment can
> successfully assist university students in finding nearby verified
> hostels and student facilities while they are walking around the
> campus area (Salokhe et al., 2026). This mobile method increases the
> speed of looking for house information on the go. Additionally,
> user-friendly mobile application interfaces can drastically reduce
> manual property searching time because the layout is fully optimised
> for touch inputs and rapid filtering (Wadkar et al.,2026).
> Additionally, mobile applications can be very useful for handling
> daily student activities, such as making secure digital rental
> bookings directly from a mobile device (Saputra et al., 2024).
>
> However, while these interactive features are useful, there are some
> drawbacks to developing a mobile application, especially in terms of
> high development cost and maintenance complexity. Software engineers
> are required to use cross-platform mobile frameworks such as Flutter
> to build applications for both platforms (Android and iOS) at the same
> time to overcome the high cost of developing two separate codes (Yang
> et al., 2023). Even with cross-platform tools, developers still face a
> strict and lengthy app store approval process before it can be
> released to students. Additionally, downloading and installing a large
> application consumes limited phone storage, which may lead students to
> uninstall it once they have successfully found a rental house.

### System comparison

> A comparison of the web-based and mobile application platforms is
> provided in the table below based on several evaluation criteria to
> determine what is most practical for this final year project.

  -----------------------------------------------------------------
      **Evaluation      **Web-Based System**  **Mobile
       Criteria**                             Application**
  --------------------- --------------------- ---------------------
      Accessibility     High. Accessible from High. Allows users to
                        any device with a web access the system
                        browser without       conveniently through
                        requiring software    mobile devices but
                        installation (Himmah  requires application
                        & Laouar, 2025).      installation (Salokhe
                                              et al., 2026).

   Cost of Development  Moderate. Can be      High. Requires
                        developed using       platform-specific
                        open-source web       development,
                        technologies and      extensive testing,
                        standard web hosting  and additional
                        services (Pratama &   deployment costs
                        Liu, 2026).           (Yang et al., 2023).
  -----------------------------------------------------------------

  : []{#_Toc232670680 .anchor}**Table ‎2.2** Comparison Table of System
  Platform

  -----------------------------------------------------------------
      **Evaluation      **Web-Based System**  **Mobile
       Criteria**                             Application**
  --------------------- --------------------- ---------------------
       Maintenance      Easy. Updates are     More complex. Updates
                        managed centrally on  must be distributed
                        the server and become through application
                        immediately available stores and installed
                        to users (Kolan et    by users (Yang et
                        al., 2025).           al., 2023).

     Suitability for    Suitable for          Suitable for student
     Proposed System    administrative tasks  users who require
                        such as managing      convenient access to
                        rental listings, user rental
                        information, and      recommendations and
                        system records.       housemate matching
                                              features (Wadkar et
                                              al., 2026).
  -----------------------------------------------------------------

  : []{#_Toc232670681 .anchor}**Table ‎2.2** (Continued)

> Table 2.2 shows the comparison results, from which it was decided that
> a Web-Based System will be used for the proposed Rental Recommendation
> and Housemate Finder System. A web-based platform is considered the
> most practical option because it enables students, landlords, and UPNR
> administrators to access the system through a web browser on various
> devices without requiring software installation. In addition, the
> larger interface provided by a web-based system is suitable for
> landlords to manage rental listings and for administrators to review
> and verify rental information. The use of the Laravel framework also
> helps support efficient system development and maintenance. Therefore,
> the web-based approach provides a cost-effective and manageable
> solution that is suitable for the scope and timeline of this project
> (Pratama & Liu, 2026).

## Recommendation Algorithm

> In modern rental platforms, relying on manual searching is no longer
> efficient because a large amount of information is available to users.
> To solve the problem of information overload, recommendation
> algorithms are commonly used to help users filter information and find
> suitable rental properties more effectively. Rental recommendation and
> housemate matching systems use recommendation algorithms to consider
> various factors like location, rental costs, and lifestyle choices
> when making recommendations (Andrianus & Wicaksana, 2024; Zope et al.,
> 2025). The proposed Rental Recommendation and Housemate Finder System
> contains two features which are rental recommendation and housemate
> matching in a single platform. Due to the different requirements of
> these functions, depending on only one recommendation algorithm may
> not provide the best results. Hence, this section compares and
> analyses four approaches of recommendations, namely Content-Based
> Filtering (CBF), Rule-Based Logic, Weighted Scoring Model, and
> Collaborative Filtering (CF) to identify the most appropriate approach
> to be implemented.

### Content-Based Filtering

> Content-Based Filtering (CBF) is a recommendation approach which
> suggests items based on the similarity between user preferences and
> content features. The features of items in rental management systems
> can include location, room type, facilities offered, and monthly
> rental prices (Shi & Jiang, 2023). User profiles are created based on
> the preferences entered by students, such as budget limits and
> preferred distance from campus. The algorithm then compares the user's
> preferences with the available rental listings and calculates the
> similarity score using methods such as Cosine Similarity to generate
> suitable recommendations (Farooq et al., 2025).
>
> One of the main advantages of CBF is its ability to provide
> personalised recommendations. The algorithm directly matches the
> characteristics of a rental property with the user's requirements
> without depending on ratings or reviews from other users (Megala et
> al., 2025). Useful for students with special needs such as a limited
> budget or specific facilities. Moreover, CBF can overcome the
> cold-start problem of new rental houses since new homes can be
> recommended based on their features even if there are no reviews or
> ratings.
>
> While CBF has many benefits, there are also some drawbacks. A frequent
> problem is 'over-specialisation', the system recommends properties
> that are very similar to what the user is already interested in. This
> can lead to the same suggestions being shown over and over again to
> users and may prevent them from seeing other options that may also be
> suitable. This can also decrease the diversity of suggestions and stop
> users from discovering new rentals that they might also be interested
> in.

### Ruled-Based Logic 

> The approach that relies on a set of rules or conditions to filter
> information and make decisions is called Rule-Based Logic. This
> approach uses "if-then" logic to check whether a property or user
> profile satisfies some conditions. In a housemate matching system,
> Rule-Based Logic can be applied to determine the users to be matched
> based on important criteria, such as gender preference, smoking
> preference, sleeping schedule, etc., before the matching is done.
>
> The primary benefit of Rule-Based Logic is its potential to avoid a
> huge amount of incompatibility problems amongst housemates.
> Eliminating profiles that do not satisfy the desired criteria can help
> minimize the risk of conflicts between users, as only profiles that
> satisfy the necessary compatibility criteria will be taken into
> account in the matching process (de Campos et al., 2024; Zope et al.,
> 2025). Another benefit is that it is also simple and quick as it does
> not involve complicated calculations and lots of data.
>
> But Rule-Based Logic is limiting as it only follows pre-defined rules.
> It does not have any capabilities to evaluate compatibility or soft
> preferences. The system might filter out a lot of profiles if the
> filtering rules are set very strict and eventually return no results.
> This can diminish the recommendation process as users might receive a
> small number of recommendations, especially when the filtering
> criteria are too strict (de Campos et al., 2024).

### Weighted Scoring Model

> Weighted Scoring Model (WSM), particularly the Simple Additive
> Weighting (SAW) method, is a decision-making technique used to
> evaluate and rank alternatives based on multiple criteria. The
> technique starts with the normalization of the values of each
> criterion so that they are on the same scale. In the process, the
> benefit criteria are handled differently from the cost criteria,
> depending on their importance (Andrianus & Wicaksana, 2024). The
> normalised values are then multiplied by their assigned weights to
> find the final score.
>
> The SAW method has a number of advantages, one of which is its
> flexibility. The students may have different values for each criterion
> based on their preference. For instance, a student might have the
> price at which their rental is available as their top priority, and
> another might prioritise the location or facilities of the rental
> unit. The flexibility of this system enables it to provide more
> personalized recommendations (Sufandi et al., 2025; Wahidin & Sari,
> 2024).

### Collaborative Filtering (CF)

> One of the most popular recommendation techniques in commercial
> systems is Collaborative Filtering (CF). CF is different from
> Content-Based Filtering because it doesn\'t examine the
> characteristics of a property being rented. Instead, it makes
> suggestions based on users\' actions, ratings and interactions
> gathered from many users. The general notion is that users who showed
> interest in similar items in the past will be interested in similar
> items in the future (Garg et al., 2024).
>
> The major benefit of CF is its capacity to uncover hidden patterns of
> user behaviour and to give more varied suggestions. This system can
> suggest properties that the users might not have actively looked for
> but might be of interest. This method is particularly helpful in
> bigger platforms where there is a considerable level of user
> interaction and feedback (Ifada & Rahman, 2024).
>
> But the cold-start problem and data sparsity are significant problems
> in CF. The algorithm relies on past user information, so it is not
> very effective if there is not much user data available, or many
> ratings and interactions. For instance, if a rental property has been
> just uploaded, it might not be recommended as it doesn\'t have enough
> user feedback. This restriction is problematic for systems that are
> just starting up with a small number of users, such as the proposed
> system for the students in UiTM Jasin (Garg et al., 2024).

### Comparison

> Table 2.3 shows the comparison of four recommendation approaches based
> on their working mechanisms, advantages, limitations and suitability
> for the proposed system.

+--------------+-----------------+----------------------------+---------------+-----------------+
| **Evaluation | **Content-Based | **Rule-Based Logic**       | **Weighted    | **Collaborative |
| Aspect**     | Filtering       |                            | Scoring Model | Filtering       |
|              | (CBF)**         |                            | (SAW)**       | (CF)**          |
+:============:+=================+==========+=================+===============+=================+
| **Core       | Matches user    | Uses predefined if-then    | Calculates    | Generates       |
| mechanism**  | preferences     | rules to filter profiles   | final scores  | recommendations |
|              | with rental     | and properties based on    | by assigning  | based on        |
|              | property        | specific requirements (de  | weights to    | ratings,        |
|              | features using  | Campos et al., 2024).      | multiple      | interactions,   |
|              | similarity      |                            | criteria and  | and behaviour   |
|              | calculations    |                            | ranking       | of similar      |
|              | (Farooq et al., |                            | alternatives  | users (Garg et  |
|              | 2025).          |                            | (Andrianus &  | al., 2024).     |
|              |                 |                            | Wicaksana,    |                 |
|              |                 |                            | 2024).        |                 |
+--------------+-----------------+----------+-----------------+---------------+-----------------+
| **Main       | Provides highly            | Prevents major  | Highly        | Provides        |
| Advantage**  | personalised               | incompatibility | flexible      | diverse         |
|              | recommendations without    | issues          | computational | recommendations |
|              | relying on any active user | instantly while | logic that    | and can         |
|              | interaction history        | producing rapid | allows users  | efficiently     |
|              | (Farooq et al., 2025).     | data filtering  | to prioritise | discover hidden |
|              |                            | results (de     | attributes    | user            |
|              |                            | Campos et al.,  | dynamically   | preferences     |
|              |                            | 2024).          | (Andrianus &  | (Garg et al.,   |
|              |                            |                 | Wicaksana,    | 2024).          |
|              |                            |                 | 2024).        |                 |
+--------------+----------------------------+-----------------+---------------+-----------------+

: []{#_Toc232670682 .anchor}**Table ‎2.3** Comparison Table of
Recommendation Algorithms

  ----------------------------------------------------------------------------------
   **Evaluation   **Content-Based   **Rule-Based   **Weighted      **Collaborative
     Aspect**     Filtering (CBF)** Logic**        Scoring Model   Filtering (CF)**
                                                   (SAW)**         
  --------------- ----------------- -------------- --------------- -----------------
    **Technical   Limits            Very rigid.    Accuracy of the Faces cold-start
   Limitation**   recommendation    Setting rules  final ranking   problems and data
                  variety by        too strictly   depends         sparsity due to a
                  focusing too      can easily     entirely on how heavy reliance on
                  narrowly on       result in zero well the        historical data
                  similar items     matches (de    weights are     (Garg et al.,
                  (Farooq et al.,   Campos et al., initially       2024).
                  2025).            2024).         assigned        
                                                   (Andrianus &    
                                                   Wicaksana,      
                                                   2024).          

   **Suitability  Highly suitable   Highly         Excellent       Not suitable for
      for the     for recommending  suitable as    framework for   this system
     Proposed     specific rental   the initial    calculating     because a new
     System**     properties based  strict         exact,          system lacks the
                  on direct student filtering      transparent     large volume of
                  preferences.      stage for user lifestyle       user interaction
                                    gender and     compatibility   data required.
                                    boundary       scores on the   
                                    constraints.   finder board.   
  ----------------------------------------------------------------------------------

  : []{#_Toc232670683 .anchor}**Table ‎2.3** (Continued)

> Based on the comparison, Collaborative Filtering (CF) is not selected
> for the proposed system because it relies heavily on historical user
> data and is affected by the cold-start problem. Since the proposed
> system is newly developed, there will be limited user interactions and
> ratings available during the early stages.
>
> The proposed Rental Recommendation and Housemate Finder System will
> adopt a hybrid approach using Content-Based Filtering (CBF),
> Rule-Based Logic and the Weighted Scoring Model. CBF will be used to
> recommend rental properties based on students' preferences and
> property features. The system first uses Rule-Based Logic to filter
> out those profiles which do not meet the key requirements. Then, the
> Weighted Scoring Model is applied to evaluate lifestyle compatibility
> and to compute compatibility scores. This is expected to improve the
> accuracy of the recommendation and assisting the UiTM Jasin students
> to get the proper matches.

## Related Work

> In this section, the existing rental websites in Malaysia, such as
> Mudah.my, iBilik and Speedhome are analysed. Despite being widely used
> by renters, these platforms still have some features that are missing
> and can be helpful for university students to find a house or a
> suitable housemate.

### Mudah.my

> Mudah.my is among the most frequently used online marketplaces in
> Malaysia where people can purchase, sell and advertise goods and
> services (including rental properties). The website has a massive
> database of properties across the country. As a general marketplace,
> however, it is not specifically geared toward a certain user group.
> Because of this broad scope, the system only offers very basic search
> filters, such as price range and geographical location (Rohatgi,
> 2026). It does not allow users to filter properties based on student
> needs, such as how close or far it is to the university campus or
> whether the house lets student tenants into the house.
>
> Moreover, Mudah.my is an open marketplace that anyone can register and
> post rental listings without requiring much verification. This allows
> scam postings to use fake or stolen property pictures, and to charge
> unreasonable prices for rent.
>
> Abdullah Thani et al. (2025) found that numerous university students
> have been victim to monetary losses due to the acceptance of a housing
> advertisement that they did not verify. In many instances, the
> "landlord" goes missing after the deposit is paid and never gets back
> into contact with the tenant. The incidents indicate that the platform
> may be vulnerable to fraudulent listings. To resolve this, the
> proposed system has an Admin Verification module which verifies the
> landlords and rental properties before any listing is made available
> to students of UPNR.

### iBilik

> While Mudah.my has a variety of property listings, iBilik focuses on
> room rental listings, creating a more structured and manageable
> system. It gives a more user-friendly interface for those searching
> for single or shared rooms for rent. Even with this emphasis, iBilik
> still doesn\'t have a sound mechanism in place to find a compatible
> housemate for users. On this platform, anyone who wants to rent a room
> just looks at the pictures of the physical space, and the price for
> renting the room. No information is provided about the lifestyle of
> the existing tenants.
>
> Having a compatible housemate is very important for university
> students to maintain their mental health and concentration in
> learning. Someone who randomly rents a room on iBilik may find himself
> living with individuals who have vastly different lifestyles. This
> often results in inter-personal conflict, like debates over
> cleanliness, smoking or bedtime schedules (Sonkavade et al., 2024).
> iBilik does not consider "housemate finder" algorithms, so the
> compatibility aspect of renting is not considered.
>
> Apart from the lack of compatibility features, the search on iBilik is
> far from centralised and manual. Students will need to click on the
> ads, copy the phone number, and then contact the owner through
> WhatsApp to see if the room is still available. This is because many
> room advertisements are still active even after they have been rented
> out because the owners do not update the listing. This is a very
> inefficient process and wastes time spent by students in searching,
> which suggests the necessity of a more automated recommendation
> system.

### SpeedHome

> For university students who may be on a tight budget, one of the
> useful features of Speedhome is that they offer properties for rent
> with a zero deposit. It also provides a formal approach to rental
> contracts via digital documentation between landlords and tenants.
> Despite these benefits, Speedhome is a general rental service and is
> not tailored to the needs of university students (Sonkavade et al.,
> 2024).
>
> One huge disadvantage of Speedhome is that it doesn\'t have a feature
> to find housemates. Thus, students who rent a whole unit will still
> have to use external applications to find housemates and share the
> rent. Once they have a property, they might even use websites like
> WhatsApp, Facebook groups or Telegram to discover more tenants.
>
> Multiple applications for managing accommodation arrangements can be
> time-consuming and inconvenient (Sonkavade et al., 2024). Students
> generally have to arrange their own housemates without help from
> system. This fragmented process is addressed by the proposed system,
> which combines house searching and housemate matching into a single
> centralised system that allows students to find suitable housing while
> also finding potential housemates who are compatible with them.

### Comparison of Existing Systems

> The following table compares the existing rental platforms with the
> proposed system:

  ------------------------------------------------------------------------------
   **Evaluation  **Mudah.my**   **iBilik**     **Speedhome**   **Proposed System
    Criteria**                                                 (Rental
                                                               Recommendation &
                                                               Housemate Finder
                                                               for UiTM Jasin)**
  -------------- -------------- -------------- --------------- -----------------
     **Target    General public General public General public  Specifically
      User**     mass market.   looking for    (Zero deposit   targeted for UiTM
                                rooms.         focus).         Jasin
                                                               Non-Resident (NR)
                                                               students.

     **Search    Manual search  Manual search  Basic manual    Automated
     Method**    with basic     and contacting search          recommendation
                 price and      owners         interface.      using
                 location       directly.                      Content-Based
                 filters.                                      Filtering based
                                                               on student
                                                               criteria.

    Security &   Very low.      Standard       Good for        High security.
   Verification  Anyone can     verification   landlords but   All landlords and
                 post high risk but still      focuses more on properties must
                 of scammers.   relies on user financial       be verified by
                                caution.       checks.         UPNR
                                                               Administrator
                                                               before
                                                               publishing.
  ------------------------------------------------------------------------------

  : []{#_Toc232670684 .anchor}**Table ‎2.4** Comparison Table of Related
  Work

  --------------------------------------------------------------------------------
   **Evaluation  **Mudah.my**   **iBilik**   **Speedhome**   **Proposed System
    Criteria**                                               (Rental
                                                             Recommendation &
                                                             Housemate Finder for
                                                             UiTM Jasin)**
  -------------- -------------- ------------ --------------- ---------------------
    Housemate    Not available. Not          Not available.  Available. Matches
  Finder Feature                available.   Requires        students using
                                Just basic   students to use Rule-Based and
                                room         other social    Weighted Scoring
                                renting.     media.          Models based on
                                                             lifestyle.

  --------------------------------------------------------------------------------

  : []{#_Toc232670685 .anchor}**Table ‎2.4** (Continued)

> As seen in Table 2.4, the current commercial platforms have
> significant drawbacks in terms of providing services to university
> students. They all depend on exhausting manual search methods and
> don\'t have a specific section to connect with a suitable housemate.
> The proposed system solves these issues by combining a house rental
> engine and a housemate finder into one single, centralised web-based
> system. Moreover, the proposed system offers a much safer environment
> as it has a module to verify the admin of the website which is managed
> by the university (UPNR) directly protecting the students from fake
> listings and scammers that are widely present on Mudah.my or iBilik.

## Housemate Finder

> It has become a problem for the students of the university to find a
> suitable housemate. With the price of rentals on the rise, many
> students opt for shared housing to help save money. But if the wrong
> housemate is chosen, however, there can be conflicts, stress, and a
> bad experience overall that can impact grades. To solve this problem,
> housemate finding systems are created to find compatible housemates
> based on their requirements and preferences (Coricelli, 2022). They
> are often designed to match people by filling out questionnaires and
> matching techniques, which help to mitigate potential conflicts and
> enhance the living experience (Coricelli, 2022). Thus, the following
> are three crucial factors needed in a system for finding housemates,
> namely Lifestyle Preference Factors, Compatibility Scoring Metrics and
> Gender Boundaries Constraints.

### Lifestyle Preferences Factors

> The lifestyle preference factors are crucial in the creation of a
> housemate finder platform. Students who live off campus may have
> different habits and backgrounds. This requires them to share living
> spaces and to live independently of each other (Mohd Mustafa Kamal,
> 2023). It has been found that in shared accommodation conflicts often
> arise over cleanliness, sleeping routines, study areas,
> visitors/guests etc. (Ronald et al., 2024).
>
> A great benefit of gathering lifestyle preferences at registration is
> that the personal habits can be converted into structured and
> searchable information. This way, students can find roommates with the
> same schedule and needs. Lifestyle compatibility matching helps to
> minimize stress, misunderstandings, and a better living environment
> (Hoong et al., 2024).
>
> However, using only self-reported lifestyle preferences can lead to
> certain challenges. There are students who may not give the correct
> information when registering, either on purpose or not. For instance,
> a student could say he/she is very tidy and quiet when he/she is not.
> Furthermore, using only similar habits may limit matching
> opportunities and limit the likelihood of matching students with
> different but compatible personalities (Ronald et al. 2024).

### Compatibility Scoring Metrics

> Therefore, to enhance the matching performance, compatibility scoring
> metrics are generally included in the modern housemate recommendation
> system. These approaches are based on user-provided data to determine
> compatibility scores. Recommendation systems can assess user profiles
> and preferences and report on compatibility in percentages (Zahran et
> al., 2024).
>
> One of the benefits of compatibility scoring is that it provides
> students with easy-to-understand, objective results. The scores
> created based on lifestyle factors enable students to find the right
> roommate in a more effective way, which saves them the time and effort
> of manually searching for a match.
>
> However, there are some limitations. The cold-start problem could be
> encountered when insufficient information about the new users is
> available (Zahran et al., 2024). In addition, if the scoring model is
> not well designed, less relevant factors could have an undue impact on
> the overall compatibility rating.

### Gender Boundaries Constraint

> Gender boundaries in student housing are related to the separation of
> male and female students in housing to provide privacy, comfort and
> meet cultural and religious requirements. Hasan et al. (2023)
> highlighted that privacy is an important aspect in student housing,
> especially in Islamic student housing. The study goes on to describe
> privacy as having a physical and social component, both of which help
> to create a safe and comfortable environment.
>
> However, the implementation of gender restrictions in a matching
> system can reduce user options when selecting housemates. As users are
> only allowed to match with others of the same gender, the matching
> pool becomes limited. This may influence matching accuracy,
> particularly when there is an uneven distribution of users across
> genders. Hence, gender boundaries are necessary for privacy and
> security, but they may restrict flexibility in matching.

### Comparison of Housemate Finder Elements

> Table 2.5 shows the comparison of the three main components of the
> housemate finder module based on their concept, advantage, limitation
> and suitability to the proposed system.

***\***

  ---------------------------------------------------------------
   **Evaluation  **Lifestyle    **Compatibility   **Gender
     Aspect**    Preference     Scoring Metrics** Boundaries
                 Factors**                        Constraint**
  -------------- -------------- ----------------- ---------------
  Core Concepts  Collects       Users' numerical  Limits
                 information    calculations to   housemate
                 about daily    determine the     matching to
                 habits,        compatibility     users of the
                 cleanliness    level between     same gender to
                 preferences,   users and display maintain
                 study          a matching        privacy,
                 routines, and  percentage        safety, and
                 personal       (Zahran et al.,   compliance with
                 lifestyle      2024).            cultural or
                 factors during                   religious
                 registration                     requirements.
                 (Ronald et                       (Hasan et al.,
                 al., 2024).                      2023)

  Main Advantage Allows         Provides          Improves
                 students to    objective results privacy,
                 find           and helps users   safety, and
                 housemates     quickly identify  user comfort
                 with similar   the most          while
                 lifestyles and compatible        supporting
                 reduces the    housemate.        university
                 risk of daily                    housing
                 conflicts.                       policies and
                                                  Islamic living
                                                  principles
                                                  (Hasan et al.,
                                                  2023).
  ---------------------------------------------------------------

  : []{#_Toc232670686 .anchor}**Table ‎2.5** Comparison Table of
  Housemate Finder Elements

  ----------------------------------------------------------------
   **Evaluation  **Lifestyle      **Compatibility   **Gender
     Aspect**    Preference       Scoring Metrics** Boundaries
                 Factors**                          Constraint**
  -------------- ---------------- ----------------- --------------
    Technical    Depends on       May face          Reduces the
    Limitation   accurate user    cold-start issues number of
                 input and may be when evaluating   available
                 affected by      newly registered  matches,
                 self-reporting   users with        especially
                 bias (Ronald et  limited           when the user
                 al., 2024).      information       population is
                                  (Zahran et al.,   unevenly
                                  2024).            distributed
                                                    between
                                                    genders.

   Suitability   Essential for    Suitable for      Essential as
     for the     collecting user  calculating       the first
     Proposed    preferences and  compatibility     filtering
      System     lifestyle        scores and        layer to
                 information for  ranking potential ensure privacy
                 housemate        housemates.       and prevent
                 matching.                          invalid
                                                    matches.
  ----------------------------------------------------------------

  : []{#_Toc232670687 .anchor}**Table ‎2.5** (Continued)

> Each of the three is a vital part of the Housemate Finder Board and
> has a part to play in the matching process. Lifestyle Preference
> Factors are gathered at the registration process to determine user
> habits and preferences. Compatibility Scoring Metrics are percent
> scores to determine the percentage of compatibility and to rank
> potential housemates by similarity. Gender Boundaries Constraints act
> as the main filtering mechanism to ensure privacy and to meet cultural
> and religious requirements (Hasan et al., 2023).
>
> The proposed system enables students to find suitable housemates
> through a safer, more reliable, and more efficient platform by
> integrating these three elements. It enhances the matching accuracy
> and maintains users\' privacy and comfort.

## Discussion

> The literature review on the domains, methodologies, platforms,
> algorithms, and existing systems provides valuable insights for the
> development of the proposed Rental Recommendation and Housemate Finder
> System. Students are still searching for rentals on platforms like
> WhatsApp and Telegram, according to findings. These platforms,
> however, have unstructured data that makes it difficult to compare and
> boosts the risk of rental scams. Rental services such as Mudah.my,
> iBilik and Speedhome are helpful services for renting but cater to the
> public in general and not for university students. They don\'t have
> student-specific verification systems like official university email
> verification or administration monitoring to enhance listing
> trustworthiness. Also, the majority of these sites only offer property
> searches and do not have any housemate matching functionality. Hence,
> a special system has to be developed to integrate rental
> recommendation and housemate matching for UiTM Jasin students.
>
> The available software development methodologies have been reviewed
> and it was decided that the Waterfall model should be used for this
> project. It offers a systematic and stepwise development process
> appropriate for systems with known requirements. Since the project
> goals and requirements are clearly determined in the initial phase, it
> helps to provide a structured and organized development process. It
> involves less frequent involvement of stakeholders than the Agile and
> Spiral models and so is easier to manage for a single developer.
> Furthermore, it has a good documentation focus, making it highly
> applicable in Final Year Project development.
>
> The platform comparison shows that web-based platform is the most
> appropriate platform for this project. The system is more accessible
> and convenient for students to use as they can access the system using
> a web browser on different devices without needing to install
> additional software. While mobile apps have some benefits, they also
> demand more effort from developers, testers and maintainers when it
> comes to various operating systems. So, it is concluded that the
> web-based platform developed with Laravel is the most feasible
> solution to accomplish the project goals in the stipulated time.
>
> The results of the literature review justify the use of the hybrid
> recommendation system of Content Based Filtering (CBF), Rule-Based
> Logic, and a Weighted Scoring Model (SAW). Collaborative Filtering
> (CF) is not included since it has the cold-start problem and it is
> very dependent on past interactions between users. The proposed system
> is new, and initially has limited user data, which is not suitable for
> CF. Therefore, Content-Based Filtering is more suitable for
> recommendations in rentals as it directly takes into account
> student\'s preferences such as budget, location, facilities, and
> property attributes.
>
> The reliability of the recommendations in the housemate matching
> module is dependent on the accuracy of the user input. Gender
> Boundaries Constraints is used as a Rule Based filter to preserve
> privacy, security and meet university cultural needs (Hasan et al.,
> 2023). The Weighted Scoring Model is applied to the filtering step to
> evaluate the Lifestyle Preference Factors (e.g., cleanliness habits,
> sleeping habits, smoking preferences) in order to compute the user\'s
> compatibility. It is a clear, efficient and does not require
> complicated machine learning models.
>
> The findings of the literature review also support the relevance of
> the proposed system in overcoming the problems of accommodation for
> non-resident students at UiTM Jasin by providing integrated features,
> such as rental recommendations, matching the housemates, and
> verification features.

## Summary

> This chapter gives an overview of the development of the Rental
> Recommendation and Housemate Finder System. It includes fundamental
> concepts including rental searching, systems of recommendations,
> housemate matching and the problems students encounter with finding
> housing. The chapter also explains the importance of user
> verification, admin monitoring, and compatibility checking in
> developing a secure housing platform.
>
> A comparison between Waterfall, Agile and Spiral methodologies was
> conducted, and Waterfall methodology was selected as it is more
> structured and works well for a Final Year Project as the requirement
> is fixed and the project has a shorter time period. In addition, a
> web-based system was chosen as it is more accessible and easier to
> implement than mobile applications.
>
> For recommendation methods, a hybrid approach is used which combines
> Content-Based Filtering, Rule-Based Logic, and Weighted Scoring Model.
> This is chosen because Collaborative Filtering is not suitable due to
> lack of user data at early stage. The hybrid method can give better
> and more suitable recommendations for students.
>
> From existing systems, there is still no platform that fully combines
> rental recommendation and housemate matching for university students.
> Most systems only focus on property rental, not compatibility between
> users.
>
> Overall, this chapter helps to give a clear idea for the system design
> and development. The information from this review will be used in the
> next chapter for implementation.

#  METHODOLOGY

The methodology used in developing the Rental Recommendation and
Housemate Finder system for NR Students UiTM Jasin will be explained in
this chapter. This chapter explains the methodology used for the system
development, the stages involved, and the tasks that will be carried out
in each stage to ensure the project can be completed properly.

## Waterfall Methodology

> The Waterfall Methodology will be used as the main approach to develop
> the proposed system as shown in Figure 3.1. It is divided into four
> phases: Requirements Gathering, Requirements Analysis, Design, and
> Implementation.

![](media/image11.jpeg){width="5.355790682414698in"
height="3.2597222222222224in"}

[]{#_Toc232670678 .anchor}**Figure ‎3.1** Waterfall Methodology
Architecture

> The Waterfall model requires each phase to be fully completed and
> documented before moving to the next phase. This makes the development
> process more structured and easier to follow. The maintenance phase is
> not included in this scope due to the limited time of a final year
> project. The Waterfall methodology is chosen because it is structured
> and suitable for an academic project with fixed requirements and a
> short development time.

## Development Phases

> Each phase in the Waterfall model consists of specific activities,
> deliverables, and objectives that guide the overall development
> process. The completion of one phase is required before moving to the
> next phase. This structured approach helps ensure that the project is
> developed systematically and according to the planned requirements.

+--------------+-------------------+-------------------+-------------------+
| **PHASE**    | **ACTIVITIES**    | **DELIVERABLES**  | **OBJECTIVES**    |
+:=============+===================+===================+===================+
| Requirements | a.  Create        | a.  Set of        | To gather and     |
| Gathering    |     questionnaire |     structured    | analyse           |
|              |     through       |     questions for | requirements of   |
|              |     Google Forms  |     the students  | Rental            |
|              |     for the NR    |     of UiTM Jasin | Recommendation    |
|              |     students of   |                   | and Housemate     |
|              |     UiTM Jasin    |                   | Finder System for |
|              |                   |                   | NR students UiTM  |
|              |                   |                   | Jasin.            |
|              |                   +-------------------+                   |
|              |                   | b\. Gain          |                   |
|              |                   | information in    |                   |
|              |                   | making the        |                   |
|              |                   | problem           |                   |
|              |                   | statement,        |                   |
|              |                   | project           |                   |
|              |                   | objective, and    |                   |
|              |                   | project scope     |                   |
+--------------+-------------------+-------------------+                   |
| Requirements | a.  Analyse the   | a.  Analysed      |                   |
| Analysis     |     gathered      |     requirements  |                   |
|              |     requirements  |     from the      |                   |
|              |     from the      |     questionnaire |                   |
|              |     questionnaire |                   |                   |
|              |     session       |                   |                   |
+--------------+-------------------+-------------------+-------------------+

: []{#_Toc232670688 .anchor}**Table ‎3.1** Project Framework using SDLC
Approach

+-----------+------------------+--------------------+-----------------------+
| **PHASE** | **ACTIVITIES**   | **DELIVERABLES**   | **OBJECTIVES**        |
+:==========+==================+====================+=======================+
|           | b.  Create the   | b\. Requirements   |                       |
|           |     required     | diagram using      |                       |
|           |     requirements | draw.io:           |                       |
|           |     schematic    |                    |                       |
|           |                  | i)  Use Case       |                       |
|           |                  | Diagram (UCD)      |                       |
|           |                  |                    |                       |
|           |                  | ii\) Activity      |                       |
|           |                  | Diagram            |                       |
|           |                  |                    |                       |
|           |                  | iii\) Entity       |                       |
|           |                  | Relationship       |                       |
|           |                  | Diagram (ERD)      |                       |
|           |                  |                    |                       |
|           |                  | iv\) Domain Class  |                       |
|           |                  | Diagram (DCD)      |                       |
|           +------------------+--------------------+                       |
|           | c\. Document the | c\. Software       |                       |
|           | analysed         | Requirement        |                       |
|           | requirements     | Specification      |                       |
|           |                  | (SRS)              |                       |
+-----------+------------------+--------------------+-----------------------+
| Design    | a.  Design the   | a.  Storyboard for | To design Rental      |
|           |     user         |     the system     | Recommendation and    |
|           |     interface    |     workflow       | Housemate Finder      |
|           |     storyboard   |                    | System for NR         |
|           |                  |                    | students UiTM Jasin.  |
+-----------+------------------+--------------------+-----------------------+

: []{#_Toc232670689 .anchor}**Table ‎3.1** (Continued)

+----------------+----------------+------------------+------------------+
| **PHASE**      | **ACTIVITIES** | **DELIVERABLES** | **OBJECTIVES**   |
+:===============+================+==================+==================+
|                | b.  Construct  | b\. Design       |                  |
|                |     system     | diagram using    |                  |
|                |     design     | draw.io:         |                  |
|                |     diagram    |                  |                  |
|                |                | i\) System       |                  |
|                |                | Sequence Diagram |                  |
|                |                | (SSD)            |                  |
|                |                |                  |                  |
|                |                | ii\) Package     |                  |
|                |                | Diagram          |                  |
|                |                |                  |                  |
|                |                | iii\) Domain     |                  |
|                |                | Class Diagram    |                  |
|                |                | (DCD)            |                  |
|                |                |                  |                  |
|                |                | iv\) Design      |                  |
|                |                | Class Diagram    |                  |
|                +----------------+------------------+                  |
|                | c.  Document   | c\. Software     |                  |
|                |     the system | Design Diagram   |                  |
|                |     design     | (SDD)            |                  |
+----------------+----------------+------------------+------------------+
| Implementation | a.  Develop    | a.  Create       | To develop       |
|                |     the        |     database     | Rental           |
|                |     database   |     using MySQL  | Recommendation   |
|                |                |                  | and Housemate    |
|                |                |                  | Finder System    |
|                |                |                  | for NR students  |
|                |                |                  | UiTM Jasin.      |
+----------------+----------------+------------------+------------------+

: []{#_Toc232670690 .anchor}**Table ‎3.1** (Continued)

+--+------------------+--------------------------------------------------+--+
|  | b.  Develop the  | b\. Rental Recommendation and Housemate Finder   |  |
|  |     system       | System for NR Students UiTM Jasin using Laravel  |  |
|  |                  | (PHP) Framework.                                 |  |
+:=+==================+==================================================+==+

: []{#_Toc232670691 .anchor}**Table ‎3.1** (Continued)

### Phase 1: Requirement Gathering

> The first phase focuses on collecting and understanding the
> requirements of the proposed system. The main objective of this phase
> is to gather information related to the Rental Recommendation and
> Housemate Finder System for non-resident (NR) students at UiTM Jasin.
> The information collected is used to identify the existing problems,
> define the project objectives, and determine the scope of the proposed
> system.

a)  Developing a Google form Questionnaire for NR Students at UiTM Jasin

> A questionnaire was developed using Google Forms and distributed to
> non-resident students at UiTM Jasin. The questionnaire included
> questions about students\' experiences of renting, their preferences
> for renting, budget constraints, distance from campus, and
> difficulties in finding a rental home.
>
> The feedback received was very useful in understanding the real-life
> housing problems of students. The results are presented to support the
> problem statement, to justify the project goals, and to define the
> important features of the proposed system. Furthermore, the
> information gathered is useful as a reference in the requirements
> analysis phase.

### Phase 2: Requirement Analysis

> The second phase focuses on analysing the information collected during
> the requirements gathering phase. The goal of this phase is to
> recognize and determine the functional and non-functional requirements
> of the proposed system. The requirements analysed give a clear idea of
> the features and technical requirements of the system to be developed.

a)  Identifying the requirements in the questionnaire

> The answers received to the questionnaire were analysed to find out
> the needs and expectations of non-resident students. The analysis was
> used to identify the system requirements such as the rental
> recommendation module, housemate finder module, student verification
> process, and administrator management functions.
>
> The analysis also enabled the identification of non-functional
> requirements like system performance, usability, security and
> accessibility. These requirements will be used as guidelines to design
> and develop the proposed system.

b)  Using Draw.io to create Requirement Diagram

> To visualise the system requirements and better understand the
> proposed system, several diagrams were created using Draw.io. Use Case
> Diagram (UCD): Represents the system\'s interactions with its users
> such as students, landlords, and administrators. The Activity Diagram
> illustrates the primary processes and user activities in the system,
> and the Entity Relationship Diagram (ERD) depicts the structure of the
> database and the relationships between entities. These diagrams are
> used to create a clear visual reference of the system requirements and
> support in the next stages of design and development.

c)  Creating the Analysed Requirements Document

> A Software Requirements Specification (SRS) document was prepared that
> contained all the requirements and supporting diagrams identified. The
> SRS document is used as the primary document throughout the
> development process as it contains a detailed description of the
> system requirements, and the functionalities expected from the system.

### Phase 3: Design

> The design phase is concerned with the conversion of the system
> requirements into a detailed system blueprint. The aim of this step is
> to draw out the structure, interface, and architecture of the proposed
> Rental Recommendation and Housemate Finder System before its
> implementation.

a)  Creating the UI Storyboard

> The user interface design and flow of the proposed system was
> described and illustrated using a storyboard. Important pages like the
> home page, rental listings page, housemate finder page, user profile
> page and administrator dashboard are sketched in the storyboard. The
> storyboard enables visualizing the user experience and guarantees that
> the interface design is user-friendly, well-organized and easy to
> navigate.

b)  Creating System Design Diagrams with Draw.io

> Draw.io was used to create several design diagrams to depict the
> technical structure of the proposed system. These diagrams give a
> detailed picture of how the parts of the system work together and can
> help in the implementation process.
>
> The diagram developed includes:

i)  System Sequence Diagram (SSD) -- illustrates the sequence of
    interactions between users and the system.

ii) Package Diagram -- shows the organisation of the system modules and
    software components.

iii) Domain Class Diagram (DCD) - represents the conceptual structure of
     the system.

iv) Design Class Diagram -- provides detailed information about classes,
    attributes, methods, and relationships used during implementation.

> These diagrams help ensure that the system design is well structured
> and aligned with the identified requirements.

c)  Documenting System Design

> All the design output and design diagrams were recorded in a Software
> Design Document (SDD). The SDD is used as a reference when
> implementing and gives detailed information on the overall system
> design.

### Phase 4: Implementation

> The implementation phase includes the transformation of the system
> design into a fully functional web application. The objective of this
> phase is to develop the Rental Recommendation and Housemate Finder
> System based on the requirements and design Specifications developed
> during the previous phases.

a)  Developing the Database

> XAMPP was used to create the relational database with MySQL. The
> database was created to store all the system Information, such as user
> accounts, rental listings, property information, lifestyle
> preferences, compatibility scores and administrator records. A
> well-structured database is important to ensure efficient data
> storage, retrieval, and management during the operation of the system.

b)  Developing the System

> The framework used for the backend of the proposed system is the
> Laravel framework and HTML, CSS, and JavaScript were used for the
> interface of the system. Laravel was chosen due to its
> Model-View-Controller (MVC) architecture, which aids in structuring
> the application and makes it easier to maintain. Development of rental
> recommendation features, housemate matching functions, student
> verification modules, and administrator management tools were all part
> of the implementation process. The Content-Based Filtering (CBF)
> approach was adopted to develop the rental recommendation system
> according to the student\'s preferences and the Weighted Scoring Model
> (SAW) was adopted to calculate the compatibility score for the
> matching of housemates. The entire system is integrated into a
> web-based platform which is able to fulfil the needs of the
> non-resident students in UiTM Jasin\'s housing sector.

## Hardware and Software Requirements

> There are specific tools and hardware that will be needed to ensure
> that the system is developed without any technical lagging. Table 3.2
> and Table 3.3 below provide detailed specifications of the software
> and hardware that the developer used.

  -----------------------------------------------------------------------
             **Software**             **Specification**
  ----------------------------------- -----------------------------------
    Integrated Development Platform   Visual Studio Code

         Web Server & Database        XAMPP (Apache & MySQL)

         Programming Framework        Laravel (PHP)

             Design Tools             Draw.io

             Documentation            Microsoft Word

              Web Browser             Google Chrome
  -----------------------------------------------------------------------

  : []{#_Toc232670692 .anchor}**Table ‎3.2** Software Specifications

> From Table 3.2, it is observed that the system can be effectively
> built and deployed using certain set of software tools. Visual studio
> Code is selected as the main system platform for writing, editing and
> organizing the application code. XAMPP is used to run the local Apache
> server and to manage the MySQL relational database smoothly for the
> web server and database. The main programming framework used is
> Laravel (PHP) to provide a secure and scalable system. Also, Draw.io
> is the main design tool for creating all system architecture diagrams
> in the planning phase and Microsoft Word is used for all formal
> documentation needs. Last but not least, the system\'s interface and
> responsiveness are fully tested using standard web browsers such as
> Google Chrome.

+--------------+----------------------------------------------------------+
| **Hardware** | **Description**                                          |
+:============:+==========================================================+
| Laptop       | Brand: HP                                                |
|              |                                                          |
|              | Processor: AMD Ryzen 7 8845HS w/ Radeon 780M             |
|              |                                                          |
|              | Ram: 16 GB                                               |
|              |                                                          |
|              | OS: Windows 11                                           |
+--------------+----------------------------------------------------------+
| Smartphone   | Brand: Apple                                             |
|              |                                                          |
|              | Model: iPhone 12                                         |
+--------------+----------------------------------------------------------+

: []{#_Toc232670693 .anchor}**Table ‎3.3** Hardware Specifications

> From Table 3.3, the use of a laptop will be the primary development
> station, which is a significant part of the implementation of the
> proposed system. The AMD Ryzen 7 processor and 16 GB RAM provide
> sufficient processing power for application development, database
> operations, system testing and documentation simultaneously. The
> windows 11 operating system is compatible with all the necessary
> development tools such as Visual Studio Code, MySQL, and Laravel
> framework, providing a stable environment.
>
> The smartphone will be employed as an extra gadget during development,
> particularly as a means of communication and coordination. It enables
> the developer to get feedback, communicate effectively with the
> supervisor and get updates on the project throughout the development
> stages.

## Summary

> To conclude, this chapter discussed the methodology used in developing
> the Rental Recommendation and Housemate Finder System. The waterfall
> model was chosen as the software development methodology due to its
> sequential and structured nature, which is appropriate for a Final
> Year Project that has well-defined requirements and a predetermined
> development schedule. The methodology involves four phases which are
> Requirement Gathering, Requirement Analysis, Design and
> Implementation. The activities, objectives and deliverables of each
> phase of the development process were also discussed in this chapter.
> Furthermore, the software and hardware necessities for the project
> were also determined and explained, such as the Laravel framework and
> MySQL database administration system.
>
> The development process can be done systematically and organised
> following the selected methodology. This will allow the proposed
> system to be documented, developed based on requirements identified
> and be able to meet the intended objectives for non-resident students
> at UiTM Jasin.

# REFERENCES

Abdullah Thani, A. K., Zulkifli, N. A., Ramalan, N. N., Suaibon, N. F.
A., & Abdul Rahman, I. M. (2025). RentEase. In *Second Proceeding:
Innovation Tournament -- Assessment and Future Strategic Directions*
(pp. 91--95). <https://doi.org/10.5281/zenodo.14933930>

Andrianus, & Wicaksana, A. (2024). Boarding house decision support
system with simple additive weighting. *Journal of System and Management
Sciences*, 14(2), 90--99. <https://doi.org/10.33168/JSMS.2024.0206>

Coricelli, F. (2022). The co-\'s of co-living: How the advertisement of
living is taking over housing realities. *Urban Planning*, 7(1).
<https://doi.org/10.17645/up.v7i1.4805>

de Campos, L. M., Fernández-Luna, J. M., & Huete, J. F. (2024). An
explainable content-based approach for recommender systems: A case study
in journal recommendation for paper submission. *User Modeling and
User-Adapted Interaction*, 34, 1431--1465.
<https://doi.org/10.1007/s11257-024-09400-6>

Farooq, A., Hussain, I., Iman, H., Kiran, N., Kajla, N. I., & Jamil, M.
A. (2025). RoomMate: An AI optimized space rental system. *Journal of
Statistics, Computing and Interdisciplinary Research*, 7(1), 51--65.
<https://doi.org/10.52700/scir.v7i1.183>

Garg, R., Kumar, A., & Srivastava, S. (2024). RE-RecSys: An End-to-End
system for recommending properties in Real-Estate domain. *arXiv
preprint arXiv:2404.16553*.

Hasan, M. I., Aminuddin, A. M. R., Mohidin, H. H. B., & Pramesti, P. U.
(2023). The establishment of acoustical privacy in female Islamic
student housing. *MAJ - Malaysia Architectural Journal*, 5(3).
<https://majournal.my/index.php/maj/article/view/183>

Himmah, F., & Laouar, M. S. (2025). Development of a web-based student
registration system using Laravel framework. *JOKI: Journal of Computing
and Informatics*, 2(2), 28--35. <https://doi.org/10.65678/joki.v2i2.218>

Hoong, C. K., Noor, M. Z. M., & Ma\'rof, A. A. (2024). Examining the
role of community living arrangements in reducing loneliness among young
adults in Malaysia. *International Journal of Academic Research in
Business and Social Sciences*, 14(12).
<https://doi.org/10.6007/ijarbss/v14-i12/24015>

Ifada, N., & Rahman, A. (2024). Performance of Known Ratings-Based
Multi-Criteria Recommender System for Housing Selection. *Journal of
Information Technology*, 10(2), 45-56.

Kolan, H., Mungi, K., Somayajula, L., Achanta, H., Edulakanti, V., &
Haryanto. (2025). User-friendly interface and comprehensive features for
hostel management. *International Journal of Advances in Artificial
Intelligence and Machine Learning*, 2(3), 187--198.
<https://doi.org/10.58723/ijaaiml.v2i3.456>

Kuhrmann, M., Tell, P., Hebig, P., Klünder, J., Münch, J., Linssen, O.,
\... & MacMacKin, C. (2022). What makes agile software development
agile. *IEEE Transactions on Software Engineering*, 48(9), 3523--3539.
<https://doi.org/10.1109/TSE.2021.3099532>

Megala, P., Darshan, R. B., Vedha Kavya Shri, P., Haribabu, T., & Surrya
Bhaarathi, S. A. (2025). Home Hive: A smart solution for home rentals
and PG hostel discovery. *International Journal on Science and
Technology (IJSAT)*, 16(3), 1--9.
<https://doi.org/10.71097/IJSAT.v16.i3.8191>

Mohd Mustafa Kamal, N. A. (2023). Off-campus student housing
preferences: A case study in Selangor. *Universiti Teknologi MARA*.
<https://ir.uitm.edu.my/id/eprint/88707>

Pratama, A., & Liu, W. Z. (2026). Development and user satisfaction
analysis of a web-based training information system using Laravel and
RUP: Case study at the CEdEC Department, JGU. *Journal of Information
Systems and Technology*, 2(1), 31--43.
<https://doi.org/10.64845/jistech.v1i2>

Rohatgi, U. (2026). FindMySpace: ML expert system for housing and
roommate search. *SSRN Electronic Journal*.

Ronald, R., Schijf, P., & Donovan, K. (2024). The institutionalization
of shared rental housing and commercial co-living. *Housing Studies*,
39(9). <https://doi.org/10.1080/02673037.2023.2176830>

Roy, D., & Dutta, M. (2022). A systematic review and research
perspective on recommender systems. *Journal of Big Data*, 9(1), 59.
<https://doi.org/10.1186/s40537-022-00592-5>

Salokhe, S., Patil, R., Patil, A., Patil, A., & Jadhav, A. (2026).
Edustay: Digital platform for student housing and nearby facilities.
*International Journal of Scientific Research and Engineering
Development*, 9(1), 778--784.
<https://ijsred.com/volume9/issue1/paper-details/IJSRED-V9I1P102.html>

Saputra, M. U., Jannah, N. R., Jonathan, K. I., Setiawan, R., Ambarwati,
S., & Fitari, T. (2024). My boarding house start-up plan. *JAMBE: Jurnal
Akuntansi Manajemen Bisnis dan Ekonomi*, 1(3), 39--54.
<https://jambe.ubb.ac.id/index.php/jambe/article/view/86>

Shi, X., & Jiang, Y. (2023). Research on house rental recommendation
algorithm based on deep learning. In S. Kadry et al. (Eds.), *BDEIM
2022, AEBMR 233* (pp. 604--613).
<https://doi.org/10.2991/978-94-6463-124-1_70>

Sonkavade, V., Yadav, S., & Chauhan, H. (2024). ROOM & MATES: A web
application for room and roommate search. *EasyChair Preprint No.
12547*.

Sufandi, U. U., Putri, M. A., Junianto, M. B. S., & Minrohayati. (2025).
Comparison of the SAW (Simple Additive Weighting), AHP (Analytic
Hierarchy Process) and Weighted Product (WP) methods in catering vendor
selection. *MATICS: Jurnal Ilmu Komputer dan Teknologi Informasi*,
17(1), 19--30. <https://doi.org/10.18860/mat.v17i1.31854>

Thesing, T., Feldmann, C., & Burchardt, M. (2021). Agile versus
waterfall project management: Decision model for selecting the
appropriate approach to a project. *Procedia Computer Science*, 181,
746--756. <https://doi.org/10.1016/j.procs.2021.01.227>

Vishnu, S. S. H., & Nagappan, G. (2024). The Homie -- An application for
tenants and owners. *2024 IEEE International Conference on
Interdisciplinary Approaches in Technology and Management for Social
Innovation (IATMSI)*, 1--6.
<https://doi.org/10.1109/IATMSI60426.2024.10503060>

Wadkar, K., Nikam, S., Said, S., & Shinde, K. (2026). StayEasy: An
Android-based smart rental accommodation system. *IRE Journals*, 9(9).
<https://doi.org/10.64388/IREV9I9-1714932>

Wahidin, A. J., & Nabila Sari, M. (2024). Implementation of the Simple
Multi-Attribute Rating Technique for Determining Home Ownership Loan
Housing. *International Journal of Mechanical Computational and
Manufacturing Research*, 13(2), 42--49.
<https://doi.org/10.35335/computational.v13i2.174>

Yang, C. J., Joseph, M. H., & Salleh, M. A. (2023). Propchan: A mobile
application for property management. *Journal of Applied Technology and
Innovation*, 7(2). <https://doi.org/10.65136/jati.v7i1.123>

Zahran, K., Amir, A., Elbanhawy, M., Ghanem, I., El-Ghamry, A., Fouad,
K. M., & Moawad, I. F. (2024). Autoencoder-enhanced roommate
recommendation system. *2024 6th Novel Intelligent and Leading Emerging
Sciences Conference (NILES)*, 367--372.
<https://doi.org/10.1109/NILES63360.2024.10753185>

Zope, S., Bhosle, A., Singh, P., Patel, S., & Yadav, A. (2025).
StayMate: Smart roommate solutions. *International Journal of Advanced
Research in Science, Communication and Technology*, 5(9), 201--211.
<https://doi.org/10.48175/IJARSCT-27028>

# APPENDICES

## APPENDIX A: QUESTIONNAIRE RESULT

![Forms response chart. Question title: Are you a Non-Resident (NR)
student?. Number of responses: 33
responses.](media/image12.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: How do you usually search for
rental housing? . Number of responses: 33
responses.](media/image13.png){width="5.708333333333333in"
height="2.7131944444444445in"}

Current Issues

![Forms response chart. Question title: How difficult is it for you to
find rental housing information? . Number of responses: 33
responses.](media/image14.png){width="5.708333333333333in"
height="2.7131944444444445in"}

![Forms response chart. Question title: What problems do you usually
face when searching for rental housing? (Select all that apply). Number
of responses: 33
responses.](media/image15.png){width="5.708333333333333in"
height="2.7131944444444445in"}

System Justification

![Forms response chart. Question title: How difficult is it for you to
choose a suitable house?. Number of responses: 33
responses.](media/image16.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: Do you face difficulty in
finding a suitable roommate? . Number of responses: 33
responses.](media/image17.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: How difficult is it to find
compatible housemates based on lifestyle preferences?. Number of
responses: 33 responses.](media/image18.png){width="5.708333333333333in"
height="2.7131944444444445in"}

![Forms response chart. Question title: What problems do you face when
searching for housemates?  (Select all that apply). Number of responses:
33 responses.](media/image19.png){width="5.708333333333333in"
height="2.7131944444444445in"}

![Forms response chart. Question title: Would a compatibility matching
feature help you find suitable housemates?  . Number of responses: 33
responses.](media/image20.png){width="5.708333333333333in"
height="2.7131944444444445in"}

![Forms response chart. Question title: How useful would a centralized
rental system be for NR students? . Number of responses: 33
responses.](media/image21.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: How useful would a
recommendation feature (based on budget, distance, etc.) be? . Number of
responses: 33 responses.](media/image22.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: How useful would a roommate
listing feature be? . Number of responses: 33
responses.](media/image23.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: Would you use such a system if
it is developed? . Number of responses: 33
responses.](media/image24.png){width="5.708333333333333in"
height="2.402083333333333in"}

![Forms response chart. Question title: (Optional) What features would
you like to see in the system? . Number of responses: 9
responses.](media/image25.png){width="5.708333333333333in"
height="2.7131944444444445in"}

## APPENDIX B: GANTT CHART

![](media/image26.png){width="5.970148731408574in"
height="4.761783683289589in"}

![Forms response chart. Question title: How often do you miss important
rental information in chat groups? . Number of responses: 33
responses.](media/image3.png){width="8.284774715660543in"
height="3.769864391951006in"}
