<div align="center">

# 🏠 UiTM Rental Accommodation & Housemate Matching System

**A Web-Based Off-Campus Housing & Housemate Compatibility Platform for UiTM Melaka (Kampus Jasin)**

Find verified student rentals, rank compatible housemates, verify landlords with e-KYC, and manage digital tenancy agreements in one centralized platform.

<h3>
  <a href="https://nrstay.app" target="_blank">🌐 Live Production App: https://nrstay.app</a>
</h3>

<p>
  <img src="https://img.shields.io/badge/Live_Demo-nrstay.app-0D9488?style=flat-square&logo=googlecloud&logoColor=white" alt="Live Demo" />
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/Neon-PostgreSQL-00E599?style=flat-square&logo=postgresql&logoColor=black" alt="Neon PostgreSQL" />
  <img src="https://img.shields.io/badge/Google_Cloud_Run-Deployed-4285F4?style=flat-square&logo=googlecloud&logoColor=white" alt="Google Cloud Run" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/Python-e--KYC_Service-3776AB?style=flat-square&logo=python&logoColor=white" alt="Python e-KYC" />
  <img src="https://img.shields.io/badge/Docker-Containerized-2496ED?style=flat-square&logo=docker&logoColor=white" alt="Docker" />
</p>

</div>

---

## 📖 Overview

Off-campus students at **Universiti Teknologi MARA (UiTM) Cawangan Melaka, Kampus Jasin** traditionally rely on scattered WhatsApp groups and unverified social posts to search for rooms. This platform replaces informal guesswork with a structured three-role workflow for **Students**, **Landlords**, and **URHP Admins**.

> **Status:** The web application is completed and deployed 24/7 at **[nrstay.app](https://nrstay.app)** (Google Cloud Run + Neon PostgreSQL). Final academic thesis and formal documentation are currently being finalized ahead of the Viva presentation (**2–3 February 2027**).

---

## ✨ Key Features by Role

| Role | Capabilities |
| :--- | :--- |
| **🎓 Student** | Browse & filter verified listings by distance, price, and vacancies · Set lifestyle preferences & priority weights for bilateral housemate matching · In-app messaging · Apply for rooms, sign digital tenancy agreements (PDF), submit deposit receipts, and file confidential landlord reports |
| **🏢 Landlord** | Onboarding with **Python e-KYC** (MyKad + selfie face verification) · Submit property listings with utility bill verification & photo/video media · Manage room-level inventory & occupancy · Issue/revise rental offers, verify deposit receipts, and conclude tenancies |
| **🛡️ URHP Admin** | Review manual e-KYC requests & utility bill listing submissions · Moderate landlord accounts (suspend/reinstate with audit trail) · Investigate student complaints · Generate & export governance reports (**PDF / CSV / Excel**) |

---

## 🏗️ System Architecture

```mermaid
flowchart LR
    U["Students / Landlords / Admins"] --> FE["Blade · Tailwind CSS · Alpine.js"]
    FE --> BE["Google Cloud Run (Docker)<br/>Laravel 12 · PHP 8.2+"]
    BE --> DB[("Neon Serverless<br/>PostgreSQL")]
    BE --> S3[("AWS S3<br/>Media & Receipts")]
    BE --> PY["Python e-KYC Service<br/>(verify_face.py)"]
    BE --> MON["Sentry Monitoring"]
```

---

## 🛠️ Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend** | PHP 8.2+, Laravel 12, Laravel Breeze, Laravel Socialite (Google OAuth) |
| **Frontend** | Blade Templates, Tailwind CSS, Alpine.js, Vite |
| **Database** | Neon Serverless PostgreSQL |
| **Identity Verification** | Python (`ai_services/verify_face.py`) |
| **Cloud & Deployment** | Google Cloud Run, Docker, AWS S3 (Flysystem), Sentry |
| **Testing** | PHPUnit 11 (Feature & Security Regression Tests) |

---

## 📂 Project Structure

```text
uitm-rental-system/
├── ai_services/       # Python e-KYC face verification service
├── app/               # Controllers, Models, Services, Notifications
├── config/            # Application, S3, mail, and Sentry configuration
├── database/          # Migrations, seeders, and factories
├── resources/         # Blade views, Tailwind CSS, Alpine.js components
├── routes/            # Web & authentication routes
└── tests/             # PHPUnit feature and security tests
```

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+ & Composer
- Node.js 20+ & npm
- PostgreSQL 14+ (or Neon PostgreSQL)
- Python 3.10+ *(for e-KYC verification service)*

### Local Installation

```bash
# 1. Clone the repository
git clone https://github.com/muhdikmal96/uitm-rental-system.git
cd uitm-rental-system

# 2. Install backend & frontend dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run database migrations
php artisan migrate

# 5. Start development servers
php artisan serve
npm run dev
```

### Run Test Suite

```bash
php artisan test
```

---

## 👨‍💻 Author

**Muhammad Ikmal Bin Russli**  
Bachelor of Information Systems (Hons.) Information Systems Engineering (CS266)  
Universiti Teknologi MARA (UiTM) Cawangan Melaka, Kampus Jasin

- **Live App:** [nrstay.app](https://nrstay.app)
- **Email:** [muhdikmal0425@gmail.com](mailto:muhdikmal0425@gmail.com)
- **GitHub:** [@muhdikmal96](https://github.com/muhdikmal96)
