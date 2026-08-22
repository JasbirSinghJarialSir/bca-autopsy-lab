# BCA Digital Forensics Practical using Autopsy

[![PHP 8.0+](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=flat&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat&logo=mysql&logoColor=white)](https://mysql.com)
[![Autopsy 4.3.0](https://img.shields.io/badge/Autopsy-4.3.0%2B-0284c7?style=flat)](https://www.autopsy.com)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

An interactive, high-impact educational tutorial website and mini-LMS designed specifically for **BCA (Bachelor of Computer Applications)** students. The platform guides students with basic networking and operating systems knowledge from foundational concepts to hands-on evidence acquisition, artifact analysis, investigation, and formal forensic reporting using **Autopsy 4.3.0**.

---

## 1. Pedagogical Learning Model
Every learning session adheres strictly to the 7-step pedagogical sequence:

$$\text{Learn Concept} \longrightarrow \text{Why It Matters} \longrightarrow \text{Networks Bridge} \longrightarrow \text{Guided Demo} \longrightarrow \text{Hands-On Practice} \longrightarrow \text{Investigator Challenge} \longrightarrow \text{Quiz \& Reflect}$$

---

## 2. Key Features

* **Complete 9-Module Curriculum**:
  * **Module 0**: Getting Ready with Digital Forensics & Autopsy 4.3.0 Setup
  * **Module 1**: Forensic Foundations (Volatility, Chain of Custody, SHA-256 Hashing)
  * **Module 2**: Autopsy Basics (Cases, Data Sources, Ingest Modules)
  * **Module 3**: File System Forensics (MFT, Metadata, Deleted Files, Extension Mismatches)
  * **Module 4**: Web & Browser Forensics (URLs, History, Cache, IP Correlation)
  * **Module 5**: Keyword Search & Regular Expressions (Solr Indexing, Regex for Emails/IPs)
  * **Module 6**: Timeline Analysis (Chronological Event Reconstruction, MACB Timestamps)
  * **Module 7**: Capstone Investigation (*The Suspicious Download* with Evidence Table)
  * **Module 8**: Forensic Reporting (Structure, Methodology, Printable Output)
* **10 Structured Hands-on Practicals**: Complete lab guides with Aims, Outcomes, Theory, Step-by-Step Procedures, Precautions, and Collapsible Viva Voce Q&A.
* **Interactive Observation Worksheets**: Editable student lab worksheets supporting Draft Auto-Saving (AJAX), Submission, and Browser PDF Printing.
* **"From Computer Networks to Digital Forensics" Portal**: Dedicated comparison cards connecting Wireshark (packets in transit) to Autopsy (artifacts at rest).
* **Interactive Micro-Tools**: Live client-side cryptographic SHA-256 / SHA-1 hash calculator demonstrating the Avalanche Effect in real time.
* **Interactive Quiz Engine**: Session quizzes + 20-Question Comprehensive Final Assessment Exam with score breakdowns, pass/fail indicators, and targeted revision recommendations.
* **Student LMS Dashboard**: Visual progress rings, Chart.js quiz performance graphs, learning streak counter, and 6 academic milestone badges.
* **Full Faculty Admin Panel**: Secure CRUD for Modules, Sessions, Practicals, Question Bank, Student Progress Tracking, Worksheet Grading, and Glossary.
* **Dual Theme Engine**: High-contrast Light Mode and Cyber-Laboratory Dark Mode with `localStorage` memory.
* **Searchable Forensic Glossary**: 28+ categorized forensic definitions with interactive category filters.

---

## 3. Technology Stack

* **Backend**: PHP 8.0+ (PDO with prepared statements, session hardening, CSRF tokens)
* **Database**: MySQL / MariaDB (`bca_autopsy_lab`)
* **Frontend**: HTML5, CSS3 (Custom Cyber-Lab Theme Variables), Bootstrap 5.3, Font Awesome 6
* **Analytics**: Chart.js for student performance trends
* **Environment**: Local XAMPP (`C:\xampp\htdocs\bca-autopsy-lab\`)

---

## 4. XAMPP Local Installation Guide

### Step 1: Clone / Copy to XAMPP Directory
Place this repository in your XAMPP `htdocs` folder:
```
C:\xampp\htdocs\bca-autopsy-lab\
```

### Step 2: Start Apache & MySQL
1. Launch **XAMPP Control Panel**.
2. Start both the **Apache** and **MySQL** modules.

### Step 3: Import the Database
Open **phpMyAdmin** (`http://localhost/phpmyadmin/`) or run via command line:
```bash
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\bca-autopsy-lab\database\database.sql"
```
This automatically creates the `bca_autopsy_lab` database with all 9 modules, 20 sessions, 10 practicals, 60 quiz questions, 28 glossary terms, and seed accounts.

### Step 4: Launch the Platform
Open your web browser and navigate to:
```
http://localhost/bca-autopsy-lab/
```

---

## 5. Default Demonstration Credentials

| Role | Email Address | Default Password | Access Portal |
| :--- | :--- | :--- | :--- |
| **Faculty Administrator** | `admin@bcalab.edu` | `Admin@12345` | `/admin/index.php` |
| **BCA Student** | `student@bcalab.edu` | `Student@12345` | `/student/dashboard.php` |

*(Quick fill buttons are also available on the Login page for rapid demonstration).*

---

## 6. Directory Structure

```
bca-autopsy-lab/
├── admin/                     # Faculty Admin CRUD & Worksheet Review
├── assets/
│   ├── css/                   # Custom styles (style.css, printable.css)
│   ├── js/                    # Main, Quiz, and Worksheet scripts
│   └── images/autopsy/        # Autopsy interface screenshots & placeholders
├── config/                    # database.php (PDO), app.php (settings)
├── database/                  # database.sql (Complete schema & seed data)
├── includes/                  # Header, Navbar, Sidebar, Footer, Auth, Functions
├── modules/                   # Roadmap (index.php) and Tutorial Viewer (session.php)
├── practicals/                # 10 Labs (index.php, view.php, worksheet.php)
├── quiz/                      # Quiz player (take.php), Results, Final Assessment
├── student/                   # Dashboard, Profile, Submissions, Report Generator
├── training-data/             # Synthetic evidence files and faculty guide
├── index.php                  # Landing homepage
├── login.php / register.php   # Authentication & CSRF
├── glossary.php               # Searchable dictionary
├── network-forensics.php      # Networks to Forensics bridge
├── ethics.php                 # Forensics Code of Conduct
├── search.php                 # Global search
├── README.md                  # This documentation
└── SECURITY.md                # Security architecture
```

---

## 7. Faculty Customization Guide

* **Adding Autopsy Screenshots**: Faculty can drop PNG/JPEG captures into `assets/images/autopsy/` replacing the default SVG placeholders without changing page code.
* **Adding Forensic Images**: Place authorized `.raw` or `.dd` disk images in `training-data/` (Refer to `training-data/README.md`).
* **Configuring Passing Mark & Details**: Navigate to **Admin Panel &rarr; System Settings** to modify passing score percentages, faculty names, and prerequisite locking rules.

---

## 8. Academic Attribution
* **Faculty Lead**: **Mr. Jasbir Singh**, HoD, Computer Science
* **Institution**: Department of Computer Applications
* *Designed for academic learning and practical exposure in Digital Forensics.*
