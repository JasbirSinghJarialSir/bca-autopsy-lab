# PROJECT PLAN: BCA Digital Forensics Practical using Autopsy

## 1. Project Overview
* **Application Title**: BCA Digital Forensics Practical using Autopsy
* **Short Title / Branding**: BCA Digital Forensics Lab
* **Subtitle**: Learn Digital Investigation with Autopsy | From Computer Networks to Digital Forensics
* **Target Learners**: BCA Undergraduates with foundation in Computer Networks & OS
* **Faculty Lead**: Mr. Jasbir Singh, HoD, Computer Science
* **Platform Architecture**: PHP 8+ (PDO), MySQL/MariaDB, HTML5, CSS3, Vanilla JS, Bootstrap 5, Font Awesome, Chart.js
* **Local Workspace**: `C:\xampp\htdocs\bca-autopsy-lab\` (`http://localhost/bca-autopsy-lab/`)
* **Database Name**: `bca_autopsy_lab`

---

## 2. Directory Structure
```
c:\xampp\htdocs\bca-autopsy-lab\
│
├── config/
│   ├── database.php            # PDO connection & error handling
│   └── app.php                 # App name, faculty constants, settings
│
├── includes/
│   ├── header.php              # Meta, styles, theme init
│   ├── footer.php              # Global footer & scripts
│   ├── navbar.php              # Top navigation bar
│   ├── sidebar.php             # Learning sidebar with progress
│   ├── auth.php                # Authentication & authorization guards
│   ├── functions.php           # Sanitization, CSRF, badges, progress logic
│   └── alerts.php              # Notification toasts & alerts
│
├── assets/
│   ├── css/
│   │   ├── style.css           # Modern Cyber-Forensics design system (Dark & Light)
│   │   └── printable.css       # Printable report & worksheet styles
│   ├── js/
│   │   ├── main.js             # Theme toggle, search, tooltips, interactive widgets
│   │   ├── quiz.js             # Interactive quiz engine
│   │   └── worksheet.js        # Autosave & worksheet submission
│   └── images/
│       └── autopsy/            # Autopsy interface screenshots & placeholders
│
├── modules/
│   ├── index.php               # Course Roadmap
│   └── session.php             # Comprehensive session viewer (9-step pedagogy)
│
├── practicals/
│   ├── index.php               # 10 Practical Labs list & completion status
│   ├── view.php                # Practical guide & viva accordion
│   └── worksheet.php           # Practical observation worksheet
│
├── quiz/
│   ├── index.php               # Quiz directory by module
│   ├── take.php                # Interactive quiz interface
│   ├── final-assessment.php    # Comprehensive 20-question capstone exam
│   └── result.php              # Quiz analysis, score & revision advisor
│
├── student/
│   ├── dashboard.php           # Student dashboard with analytics & badges
│   ├── profile.php             # Account settings & password update
│   ├── submissions.php         # Student's submitted worksheets
│   └── report.php              # Practical Report Generator
│
├── admin/
│   ├── index.php               # Admin overview & statistics
│   ├── modules.php             # Module management
│   ├── sessions.php            # Session content editor
│   ├── practicals.php          # Practical lab editor
│   ├── questions.php           # Quiz question bank manager
│   ├── students.php            # Student roster & progress tracker
│   ├── worksheet-review.php    # Student worksheet review & grading
│   ├── glossary.php            # Glossary editor
│   └── settings.php            # System configuration
│
├── database/
│   └── database.sql            # Normalized schema + pre-seeded data
│
├── training-data/
│   ├── README.md               # Evidence dataset instructions
│   └── sample_evidence_log.txt # Synthetic safe evidence samples
│
├── index.php                   # Landing Page
├── login.php                   # Authentication
├── register.php                # Student Registration
├── logout.php                  # Logout handler
├── dashboard.php               # Smart router to student/admin dashboard
├── glossary.php                # Searchable digital forensics glossary
├── network-forensics.php       # Networks to Forensics bridge page
├── ethics.php                  # Ethics and legal compliance notice
├── search.php                  # Global search handler
├── PROJECT_PLAN.md             # This document
├── README.md                   # Full documentation & setup guide
├── SECURITY.md                 # Security guidelines
└── .gitignore                  # Git exclusions
```

---

## 3. Database Schema Overview
- `users` (id, name, roll_no, email, password_hash, class_semester, role, created_at, last_login)
- `modules` (id, module_number, title, slug, description, icon, sort_order, is_published)
- `sessions` (id, module_id, session_code, title, slug, concept_text, why_it_matters, network_connection, guided_demo, hands_on_practice, observation_guide, investigator_challenge, reflection_question, reading_time_mins, sort_order, is_published)
- `session_progress` (id, user_id, session_id, is_completed, reflection_answer, completed_at)
- `practicals` (id, practical_number, title, aim, learning_outcomes, prerequisites, software_required, dataset_required, background_theory, procedure_steps, expected_observations, precautions, viva_questions)
- `practical_submissions` (id, user_id, practical_id, case_name, evidence_source, autopsy_version, observation_1, observation_2, evidence_found, timestamp_record, screenshot_ref, conclusion, status, faculty_remarks, updated_at)
- `quizzes` (id, title, module_id, session_id, quiz_type, pass_percentage, is_published)
- `quiz_questions` (id, quiz_id, question_text, question_type, explanation, revision_session_id)
- `quiz_options` (id, question_id, option_text, is_correct)
- `quiz_attempts` (id, user_id, quiz_id, score, total_questions, percentage, is_passed, attempted_at)
- `glossary` (id, term, category, short_definition, detailed_explanation, related_module_id)
- `badges` & `user_badges` (badge definitions & student unlocks)
- `settings` (setting_key, setting_value)

---

## 4. Development Sitemap
- **Public & Learner Area**:
  - `/` -> Landing Page (Hero, Learning Path, Stats, Feature Showcase)
  - `/login.php`, `/register.php`, `/logout.php`
  - `/dashboard.php` -> Smart redirect to Student Dashboard or Admin
  - `/student/dashboard.php` -> Progress cards, Charts, Badges, Next recommended session
  - `/modules/index.php` -> All modules overview
  - `/modules/session.php?id=X` -> Interactive Session tutorial
  - `/practicals/index.php` -> 10 Practical Labs list
  - `/practicals/view.php?id=X` -> Step-by-step practical guide & viva
  - `/practicals/worksheet.php?id=X` -> Editable observation worksheet
  - `/quiz/index.php` -> Quiz hub
  - `/quiz/take.php?id=X` -> Session/Module quiz engine
  - `/quiz/final-assessment.php` -> Capstone 20-question exam
  - `/quiz/result.php?id=X` -> Quiz report & remediation
  - `/network-forensics.php` -> From Computer Networks to Digital Forensics
  - `/glossary.php` -> Searchable glossary
  - `/ethics.php` -> Forensics Code of Conduct & Legal Ethics
  - `/search.php` -> Global search for topics, sessions, terms
  - `/student/report.php` -> Practical report generator
- **Admin Area**:
  - `/admin/index.php` -> Analytics & summary
  - `/admin/modules.php`, `/admin/sessions.php` -> Content management
  - `/admin/practicals.php` -> Practical labs editor
  - `/admin/questions.php` -> Question bank CRUD
  - `/admin/students.php` -> Student progress & roster
  - `/admin/worksheet-review.php` -> Worksheet review & grading
  - `/admin/glossary.php` -> Glossary manager
  - `/admin/settings.php` -> System settings

---

## 5. Development Phases
- **Phase 1**: Core Database & App Foundation (DB schema, config, auth, layouts, design system)
- **Phase 2**: Landing Page, Public Portals (Network-to-Forensics, Glossary, Ethics, Search)
- **Phase 3**: Learning Modules & Interactive Session Engine (9-part sequence, completion tracking)
- **Phase 4**: Practical Labs & Student Observation Worksheets (10 Labs, Viva accordions, draft autosave)
- **Phase 5**: Quiz Engine & Final Capstone Assessment (Score calculation, feedback, revision links)
- **Phase 6**: Student Dashboard (Analytics, Chart.js, Badges, Printable Report Generator)
- **Phase 7**: Admin Panel (CRUD for modules, sessions, practicals, quiz bank, student grading, settings)
- **Phase 8**: Content Seeding & Forensic Accuracy Verification (All 9 Modules, 19+ Sessions, 10 Practicals, 45+ Questions, 25+ Glossary terms)
- **Phase 9**: Testing, Security Verification & Browser QA
- **Phase 10**: Documentation & GitHub Readiness (README, SECURITY, .gitignore)
