-- ===================================================================
-- DATABASE INITIALIZATION SCRIPT FOR BCA DIGITAL FORENSICS LAB
-- Database Name: bca_autopsy_lab
-- ===================================================================

CREATE DATABASE IF NOT EXISTS `bca_autopsy_lab` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bca_autopsy_lab`;

-- -------------------------------------------------------------------
-- 1. Users Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `roll_no` VARCHAR(50) DEFAULT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `class_semester` VARCHAR(50) DEFAULT 'BCA 4th Sem',
    `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    `avatar` VARCHAR(100) DEFAULT 'default-avatar.png',
    `last_login` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 2. Modules Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `modules` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `module_number` INT NOT NULL UNIQUE,
    `title` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT NOT NULL,
    `icon` VARCHAR(50) DEFAULT 'fa-shield-halved',
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 3. Sessions Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `module_id` INT NOT NULL,
    `session_code` VARCHAR(20) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(150) NOT NULL,
    `reading_time_mins` INT DEFAULT 15,
    `concept_text` LONGTEXT NOT NULL,
    `why_it_matters` TEXT NOT NULL,
    `network_connection` TEXT DEFAULT NULL,
    `guided_demo` LONGTEXT NOT NULL,
    `hands_on_practice` LONGTEXT NOT NULL,
    `observation_guide` TEXT NOT NULL,
    `investigator_challenge` TEXT NOT NULL,
    `reflection_question` TEXT NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE CASCADE,
    INDEX `idx_module_id` (`module_id`),
    INDEX `idx_session_code` (`session_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 4. Session Progress Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `session_progress` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `session_id` INT NOT NULL,
    `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
    `reflection_answer` TEXT DEFAULT NULL,
    `completed_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_session` (`user_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 5. Practicals Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `practicals` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `practical_number` INT NOT NULL UNIQUE,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(150) NOT NULL UNIQUE,
    `aim` TEXT NOT NULL,
    `learning_outcomes` TEXT NOT NULL,
    `prerequisites` TEXT NOT NULL,
    `software_required` VARCHAR(255) NOT NULL DEFAULT 'Autopsy 4.3.0, Windows 10/11',
    `dataset_required` VARCHAR(255) NOT NULL DEFAULT 'Synthetic Training Image (lab_evidence_01.raw)',
    `background_theory` LONGTEXT NOT NULL,
    `procedure_steps` LONGTEXT NOT NULL,
    `expected_observations` TEXT NOT NULL,
    `precautions` TEXT NOT NULL,
    `viva_questions` JSON DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 6. Practical Submissions / Worksheet Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `practical_submissions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `practical_id` INT NOT NULL,
    `case_name` VARCHAR(150) DEFAULT NULL,
    `evidence_source` VARCHAR(150) DEFAULT NULL,
    `autopsy_version` VARCHAR(50) DEFAULT '4.3.0',
    `observation_1` TEXT DEFAULT NULL,
    `observation_2` TEXT DEFAULT NULL,
    `evidence_found` TEXT DEFAULT NULL,
    `timestamp_record` VARCHAR(100) DEFAULT NULL,
    `screenshot_ref` VARCHAR(255) DEFAULT NULL,
    `conclusion` TEXT DEFAULT NULL,
    `status` ENUM('draft', 'submitted', 'evaluated') NOT NULL DEFAULT 'draft',
    `grade` VARCHAR(10) DEFAULT NULL,
    `faculty_remarks` TEXT DEFAULT NULL,
    `submitted_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`practical_id`) REFERENCES `practicals`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_practical` (`user_id`, `practical_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 7. Quizzes Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quizzes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `module_id` INT DEFAULT NULL,
    `session_id` INT DEFAULT NULL,
    `quiz_type` ENUM('session', 'module', 'final') NOT NULL DEFAULT 'session',
    `pass_percentage` INT NOT NULL DEFAULT 60,
    `time_limit_mins` INT DEFAULT 10,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 8. Quiz Questions Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quiz_questions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `quiz_id` INT NOT NULL,
    `question_text` TEXT NOT NULL,
    `question_type` ENUM('mcq', 'true_false') NOT NULL DEFAULT 'mcq',
    `explanation` TEXT NOT NULL,
    `revision_session_id` INT DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`revision_session_id`) REFERENCES `sessions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 9. Quiz Options Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quiz_options` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `question_id` INT NOT NULL,
    `option_text` TEXT NOT NULL,
    `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 10. Quiz Attempts Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quiz_attempts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `quiz_id` INT NOT NULL,
    `score` INT NOT NULL,
    `total_questions` INT NOT NULL,
    `percentage` DECIMAL(5,2) NOT NULL,
    `is_passed` TINYINT(1) NOT NULL,
    `answers_data` JSON DEFAULT NULL,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_quiz` (`user_id`, `quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 11. Glossary Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `glossary` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `term` VARCHAR(100) NOT NULL UNIQUE,
    `category` VARCHAR(50) NOT NULL DEFAULT 'General',
    `short_definition` TEXT NOT NULL,
    `detailed_explanation` LONGTEXT NOT NULL,
    `related_module_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`related_module_id`) REFERENCES `modules`(`id`) ON DELETE SET NULL,
    INDEX `idx_term` (`term`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 12. Badges Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `badges` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `badge_key` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `icon` VARCHAR(50) NOT NULL,
    `color` VARCHAR(20) NOT NULL DEFAULT 'primary',
    `criteria` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 13. User Badges Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `user_badges` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `badge_id` INT NOT NULL,
    `earned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`badge_id`) REFERENCES `badges`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_badge` (`user_id`, `badge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 14. Settings Table
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(50) PRIMARY KEY,
    `setting_value` TEXT NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------
-- 15. User Activities Log
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `activity_type` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_activity` (`user_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================================================
-- SEED DATA
-- ===================================================================

-- Initial Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'BCA Digital Forensics Lab'),
('site_subtitle', 'Learn Digital Investigation with Autopsy'),
('faculty_name', 'Mr. Jasbir Singh'),
('faculty_designation', 'HoD, Computer Science'),
('faculty_institution', 'Department of Computer Applications'),
('pass_percentage', '60'),
('enforce_prerequisites', '0'),
('allow_registration', '1'),
('autopsy_recommended_version', 'Autopsy 4.3.0');

-- Badges
INSERT INTO `badges` (`badge_key`, `name`, `description`, `icon`, `color`, `criteria`) VALUES
('digital_evidence_beginner', 'Digital Evidence Beginner', 'Completed Module 0 and Module 1 on Forensic Foundations.', 'fa-fingerprint', 'cyan', 'Complete Sessions 0.1 to 1.3'),
('autopsy_explorer', 'Autopsy Explorer', 'Successfully learned Autopsy setup, case creation, and data source loading.', 'fa-compass', 'info', 'Complete Module 2 Sessions'),
('artifact_investigator', 'Artifact Investigator', 'Mastered file systems, metadata, and web browser artifact investigation.', 'fa-magnifying-glass-arrow-right', 'warning', 'Complete Modules 3 & 4'),
('keyword_detective', 'Keyword Detective', 'Demonstrated proficiency in keyword indexing and regex string forensic searching.', 'fa-key', 'success', 'Complete Module 5 Sessions'),
('timeline_analyst', 'Timeline Analyst', 'Reconstructed chronological events distinguishing fact from inference.', 'fa-clock-rotate-left', 'purple', 'Complete Module 6 Timeline'),
('forensic_investigator', 'Forensic Investigator', 'Finished Capstone Investigation, submitted 10 practicals, and cleared Final Assessment.', 'fa-user-shield', 'danger', 'Score >=60% in Final Assessment');

-- Default Users (Password: Admin@12345 and Student@12345)
INSERT INTO `users` (`id`, `name`, `roll_no`, `email`, `password_hash`, `class_semester`, `role`) VALUES
(1, 'Faculty Administrator', 'ADMIN-001', 'admin@bcalab.edu', '$2y$10$M8fcJm6SWe4Zc.O9HxQFYubSCkq/Yjn8rRmtu/IF1maxSe5tyPDDO', 'Faculty / HoD', 'admin'),
(2, 'Demo BCA Student', 'BCA-2024-001', 'student@bcalab.edu', '$2y$10$yHH1jC7wZ3rn03zYg7yFXO9nuAOooAjrCAYi/Pvi5Q3Cvfwhuskqu', 'BCA 4th Semester', 'student');

-- ===================================================================
-- SEED MODULES (0 to 8)
-- ===================================================================
INSERT INTO `modules` (`id`, `module_number`, `title`, `slug`, `description`, `icon`, `sort_order`, `is_published`) VALUES
(1, 0, 'Module 0 — Getting Ready', 'module-0-getting-ready', 'Introduction to Digital Forensics, Sleuth Kit architecture, and installing Autopsy 4.3.0.', 'fa-rocket', 0, 1),
(2, 1, 'Module 1 — Forensic Foundations', 'module-1-forensic-foundations', 'Digital evidence types, Volatility, Chain of Custody, and Cryptographic Hash Integrity verification.', 'fa-scale-balanced', 1, 1),
(3, 2, 'Module 2 — Autopsy Basics', 'module-2-autopsy-basics', 'Creating forensic cases, understanding data sources, and leveraging Ingest Modules for automated analysis.', 'fa-folder-open', 2, 1),
(4, 3, 'Module 3 — File System Forensics', 'module-3-file-system-forensics', 'Examining metadata, timestamps (MACB), unallocated space, deleted file recovery, and file signature mismatches.', 'fa-file-invoice', 3, 1),
(5, 4, 'Module 4 — Web & Browser Forensics', 'module-4-web-browser-forensics', 'Connecting Computer Networks to Forensics: URLs, browser history, cache, cookies, downloads, and IP correlation.', 'fa-globe', 4, 1),
(6, 5, 'Module 5 — Keyword Search', 'module-5-keyword-search', 'Indexed keyword search, regular expression pattern matching (Regex), candidate validation, and false positive reduction.', 'fa-magnifying-glass', 5, 1),
(7, 6, 'Module 6 — Timeline Analysis', 'module-6-timeline-analysis', 'Chronological event reconstruction, correlating file activity with browser events, and distinguishing observation from conclusion.', 'fa-timeline', 6, 1),
(8, 7, 'Module 7 — Complete Investigation Lab', 'module-7-complete-investigation-lab', 'Capstone forensic case: The Suspicious Download. Hands-on evidence extraction, correlation, and evidence table generation.', 'fa-user-secret', 7, 1),
(9, 8, 'Module 8 — Forensic Reporting', 'module-8-forensic-reporting', 'Standard forensic report structure, documenting evidence without bias, limitation notes, and generating audit-ready reports.', 'fa-file-lines', 8, 1);

-- ===================================================================
-- SEED SESSIONS
-- ===================================================================

-- Session 0.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(1, 1, '0.1', 'Introduction to Digital Forensics', 'session-0-1-intro-to-digital-forensics', 15,
'Digital Forensics is the scientific, legal, and systematic process of identifying, preserving, extracting, analyzing, and documenting digital evidence from electronic devices so that findings can be presented effectively in legal or disciplinary proceedings.\n\n### Core Pillars:\n1. **Digital Evidence**: Any probative information stored or transmitted in binary format (hard drives, flash drives, emails, browser logs, smartphone storage).\n2. **Forensic Soundness**: The principle that digital evidence must remain unmodified during acquisition and analysis.\n3. **Investigation vs General IT**: Unlike general IT administration or repair, forensic investigation requires strict legal compliance, non-destructive methodologies, cryptographic verification, and unbroken chain of custody.\n\n### Digital Forensics vs Cyber Security vs Network Forensics:\n* **Cyber Security**: Focuses on proactive defense, real-time intrusion prevention, firewall rules, and system hardening to prevent breaches.\n* **Digital Forensics**: Focuses on post-incident investigation, analyzing static/historical storage artifacts left on endpoints to answer *Who, What, When, Where, and How*.\n* **Network Forensics**: Specializes in capturing and analyzing live network traffic (packets, NetFlow) in transit across switches and routers.',
'In real-world cybercrime investigations, unauthorized data breaches, or intellectual property theft, raw technical claims are useless without scientifically validated evidence. If an investigator modifies a suspect system during inspection, any recovered proof may be declared inadmissible in court. Digital forensics ensures that facts speak through verifiable artifacts.',
'**Networks Connection**: When a cyber attack occurs over a network, the attacker communicates via IP packets (Network domain). However, once those packets reach the target computer, the operating system saves files, logs connections, and updates browser history on disk (Digital Forensics domain). Forensics allows you to examine the endpoint footprint of network transactions.',
'### Guided Demonstration: Identifying Evidence Sources\n1. Consider a modern workstation.\n2. Potential forensic sources include:\n   * Internal SSD/HDD (Operating system, application data, deleted files)\n   * Removable USB drives (External data transfer)\n   * RAM / Volatile Memory (Running processes, plaintext passwords, open network sockets)\n   * Web Browser storage (IndexedDB, SQLite history, cookies, cached images)\n   * Event Logs (Security logs, Logon/Logoff timestamps, USB insertion records)',
'**Activity**: List 5 distinct digital evidence sources in your college computer lab. For each source, identify whether it stores volatile data (lost on power-off) or non-volatile data (persisted on disk).',
'Record your identified devices in a structured table. Note whether physical access or logical network extraction is required to preserve them.',
'**Challenge Scenario**: An attacker claims they never used Lab PC-04 to download an unauthorized tool. What three local forensic artifacts would you inspect to verify whether that PC was active during the incident timeframe?',
'Why must a digital forensics investigator always prioritize evidence integrity over rapid informal inspection?',
1, 1);

-- Session 0.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(2, 1, '0.2', 'Introduction to Autopsy and The Sleuth Kit', 'session-0-2-intro-to-autopsy', 18,
'Autopsy is a premier open-source digital forensics platform and graphical user interface (GUI) built on top of **The Sleuth Kit (TSK)**. It is utilized by law enforcement, military, and corporate incident response teams worldwide to investigate hard drives, smart phones, and forensic disk images.\n\n### The Autopsy Investigation Architecture:\n```\nRaw Evidence / Disk Image (.raw, .e01)\n         ↓\nAutopsy Case Repository\n         ↓\nData Source Added\n         ↓\nIngest Analysis Modules (Hash Lookup, Web Artifacts, Keywords)\n         ↓\nExtracted Artifacts & Indexed Metadata\n         ↓\nExaminer Interactive Investigation\n         ↓\nCorrelated Findings & Timelines\n         ↓\nAudit-Ready Forensic Report\n```\n\n### Key Capabilities:\n* **Multi-Format Support**: Reads raw DD (`.raw`, `.dd`), EnCase E01 (`.e01`), VHD, VMDK, and live unallocated space.\n* **Automated Ingest Modules**: Background pipelines that parse browser history, calculate file hashes, extract embedded archives, and flag suspicious indicators.\n* **Keyword Search & Indexing**: Powered by Apache Solr for instant regex, credit card, email, and keyword queries.\n* **Timeline Visualization**: Graphical representation of file MACB timestamps and user activity.\n* **Reporting**: Comprehensive HTML and Excel report generation.',
'Manual raw disk inspection using hex editors on multi-gigabyte disks is slow and error-prone. Autopsy automates repetitive parsing (like reading NTFS Master File Tables, SQLite databases, and registry hives) so examiners can focus on high-level correlation and hypothesis testing.',
'**Networks Connection**: Autopsy extracts endpoint artifacts created by network activity—such as parsed DNS cache, web history SQLite databases, downloaded network attachments, and mapped remote shares.',
'### Tour of the Autopsy UI:\n1. **Tree Viewer (Left)**: Displays Data Sources, Views (File Types, Deleted Files, Size), Results (Extracted Artifacts, Keyword Hits), and Reports.\n2. **Result Viewer (Top Right)**: Displays tabular list of files or artifacts matching the selected node.\n3. **Content Viewer (Bottom Right)**: Displays raw details of the selected item in Hex, Text, Application, Metadata, and Hash format.',
'**Hands-On**: Review the 3 primary UI panels of Autopsy. Draw or mentally map where you would click to find: (A) Deleted Files, (B) Web Browser History, and (C) File Hex View.',
'Observe how Autopsy organizes unstructured disk sectors into structured categories such as File Types by Extension vs File Types by MIME Signature.',
'**Challenge**: If an investigator adds a 32GB disk image to Autopsy, why does Autopsy allow the investigator to begin browsing files immediately while Ingest Modules continue running in the background?',
'What is the fundamental difference between The Sleuth Kit (command-line engine) and Autopsy (GUI framework)?',
2, 1);

-- Session 0.3
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(3, 1, '0.3', 'Installing Autopsy 4.3.0', 'session-0-3-installing-autopsy', 15,
'In academic labs and faculty training programs (FDP), **Autopsy 4.3.0** (or modern 4.x releases) is the standard workhorse for 64-bit Windows environments.\n\n### System Requirements:\n* **Operating System**: Windows 10 / 11 (64-bit recommended) or Linux with Java runtime\n* **RAM**: Minimum 8 GB (16 GB recommended for large Solr keyword indexing)\n* **Storage**: 10 GB free space for case databases and cache\n* **Java Runtime**: Bundled 64-bit JRE included with standard installer\n\n### Official Download & Safety:\n* Always download Autopsy from the official repository: `https://www.autopsy.com/download/` or Sleuth Kit GitHub.\n* Never download modified installers from untrusted third-party portals.\n* Verify the installer SHA-256 hash prior to execution.',
'A forensic workstation must be stable and verified. Installing proper 64-bit architecture guarantees memory availability when indexing large forensic cases with millions of files.',
'**Networks Connection**: When installing Autopsy, ensure your firewall permits local inter-process communication between the Autopsy core engine and the embedded Solr keyword search indexing service (listening on localhost).',
'### Step-by-Step Installation Guide:\n1. **Run Installer**: Execute `autopsy-4.3.0-64bit.msi` as Administrator.\n2. **Destination Folder**: Accept default path `C:\\Program Files\\Autopsy-4.3.0\\`.\n3. **Component Selection**: Ensure The Sleuth Kit engine and Solr modules are enabled.\n4. **First Launch**: Open Autopsy from Desktop shortcut. Verify the startup splash screen and check for the Welcome dialog.\n5. **Initial Test**: Confirm Java environment initialized without memory allocation errors.',
'**Hands-On Activity**: Verify whether Java 64-bit is functioning on your system. Confirm your local drive has at least 5 GB of free space dedicated for forensic case output.',
'Record the exact version number, installation directory, and system architecture (64-bit vs 32-bit) in your lab notebook.',
'**Challenge**: If Autopsy fails to index keywords during case analysis, which internal dependency service should you check first?',
'Why is it critical to verify the SHA-256 hash of forensic software installers before deploying them on investigation workstations?',
3, 1);

-- Session 1.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(4, 2, '1.1', 'Digital Evidence and Volatility', 'session-1-1-digital-evidence', 15,
'Digital evidence is latent, fragile, and easily altered. Evidence is categorized based on its persistence:\n\n### 1. Volatile Evidence:\nInformation that is lost when power is disconnected from the device. According to RFC 3227 (Order of Volatility), volatile evidence must be acquired first.\n* **Examples**: Registers, cache memory, RAM contents, running processes, active network connections, open TCP/UDP sockets, logged-on users.\n\n### 2. Non-Volatile Evidence:\nInformation that remains intact even after power loss.\n* **Examples**: Hard drives, solid-state drives, optical media, USB flash drives, backup tapes, cloud object storage.\n\n### Order of Volatility (RFC 3227):\n1. Registers, cache\n2. Routing tables, ARP cache, process table, kernel statistics, RAM\n3. Temporary file systems / swap space\n4. Disk / non-volatile storage\n5. Remote logging and network monitoring data\n6. Physical configuration and network topology',
'If an investigator immediately unplugs a computer running active ransomware or malware, all volatile memory (such as decryption keys in RAM, active C2 network connections) is permanently lost. Understanding volatility dictates proper live triage vs dead-box acquisition.',
'**Networks Connection**: ARP tables (`arp -a`), active TCP sessions (`netstat -ano`), and DNS client resolver caches (`ipconfig /displaydns`) reside in volatile RAM. They reflect live network communications that vanish on reboot.',
'### Demonstration: Inspecting Volatile vs Non-Volatile Artifacts\n1. Run `netstat -ano` in command prompt — notice active remote IP connections in volatile memory.\n2. Run `tasklist` — see active processes.\n3. Contrast this with `C:\\Windows\\System32\\winevt\\Logs\\Security.evtx` stored non-volatilely on disk.',
'**Hands-On**: Classify a list of 6 items (RAM, USB Thumbdrive, ARP Cache, External HDD, CPU Cache, Browser SQLite Database) into Volatile vs Non-Volatile.',
'Note how volatile memory requires live response tools (e.g. FTK Imager Lite / WinPmem) before powering down, whereas non-volatile storage can be imaged offline with hardware write-blockers.',
'**Challenge**: A suspect laptop is found powered on with a running encryption tool. Why must an investigator capture RAM before pulling the power cord?',
'What single piece of volatile network evidence would reveal which remote IP address a running malware process was actively communicating with?',
1, 1);

-- Session 1.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(5, 2, '1.2', 'Chain of Custody and Evidence Handling', 'session-1-2-chain-of-custody', 18,
'**Chain of Custody (CoC)** is the meticulous, chronological written documentation that records the receipt, custody, control, transfer, analysis, and disposition of physical and electronic evidence.\n\n### Essential Chain of Custody Fields:\n* **Case Number & Item Unique ID**\n* **Description of Item** (Make, Model, Serial Number, Physical condition)\n* **Source / Location Seized** (Exact desk, room, owner)\n* **Date & Time of Seizure**\n* **Seizing Officer / Investigator Name & Badge**\n* **Transfer Log**: Date, Time, Released By, Received By, Purpose of Transfer (e.g., Transfer to secure evidence locker, Transfer to lab for imaging)\n* **Cryptographic Hashes** (Acquisition MD5/SHA-256)\n\n### The Golden Rule of Forensics:\n> **Never examine the original evidence directly.** Always create a bit-stream forensic image, verify its hash against the original source, and perform all investigations on the verified forensic copy.',
'If an investigator fails to document who had physical access to a hard drive for even one hour, opposing counsel in court can argue that evidence was tampered with or planted. A broken chain of custody makes even the most conclusive evidence legally inadmissible.',
'**Networks Connection**: Network packet captures (PCAP files) and firewall syslog archives transferred across servers must also maintain digital chain of custody using timestamped cryptographic checksums and transfer receipts.',
'### Interactive Chain of Custody Flow:\n1. **Seizure**: PC sealed with tamper-evident tape on 12-Oct-2026 10:00 by Officer A.\n2. **Evidence Room**: Logged into Evidence Locker #4 at 11:30 by Custodian B.\n3. **Forensic Lab**: Checked out to Forensic Examiner C at 14:00 for bit-stream imaging.\n4. **Verification**: Forensic image hash matches source device hash.\n5. **Return**: Original device returned to secure vault at 16:30.',
'**Hands-On**: Fill out a sample Digital Evidence Chain of Custody form for a seized SanDisk 32GB USB Flash Drive (Serial: SDCZ48-032G-U46).',
'Observe how every signature and timestamp bridges the physical reality with legal accountability.',
'**Challenge**: An examiner claims a suspect USB drive contained illegal files, but the log shows the drive was left unattended on an open lab desk overnight. How does this impact the investigation?',
'What is the consequence of failing to obtain a signature when transferring physical evidence between two lab technicians?',
2, 1);

-- Session 1.3
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(6, 2, '1.3', 'Hashing and Evidence Integrity', 'session-1-3-hashing-and-integrity', 20,
'A **Cryptographic Hash Function** is a mathematical algorithm that transforms an arbitrary block of binary data into a fixed-size bit string (hash value). In digital forensics, hashing provides mathematical proof of **data integrity**.\n\n### Properties of Cryptographic Hash Functions:\n1. **Deterministic**: The same input always produces the exact same hash value.\n2. **Fixed Output Length**: MD5 produces 128 bits (32 hex characters); SHA-1 produces 160 bits (40 hex chars); SHA-256 produces 256 bits (64 hex chars).\n3. **Pre-image Resistance (One-Way)**: Infeasible to regenerate original data from its hash.\n4. **Avalanche Effect**: Changing even a single bit in the input radically alters the entire resulting hash value.\n5. **Collision Resistance**: Extremely difficult to find two distinct inputs that generate the same hash.\n\n### Forensic Hashing Workflow:\n```\nOriginal Hard Drive ──(Compute Hash)──> SHA-256: e3b0c44298fc1c14...\n        │ (Bit-stream Image)\n        ▼\nForensic Image File ──(Compute Hash)──> SHA-256: e3b0c44298fc1c14...\n                                                 ▲ MATCH! (Evidence Soundness Proven)\n```',
'If a suspect argues that the police modified a file on their computer after seizure, the investigator presents the initial acquisition hash and shows that the forensic image hash is mathematically identical. This proves zero bytes were added, removed, or altered.',
'**Networks Connection**: Hashing is used in network protocols (IPSec, SSL/TLS, TCP checksums) to verify that packets have not been corrupted or spoofed in transit.',
'### Step-by-Step Hashing Demonstration:\n1. Using PowerShell on Windows: `Get-FileHash -Algorithm SHA256 filename.txt`\n2. Open `filename.txt`, add a single period `.` at the end, and save.\n3. Run `Get-FileHash -Algorithm SHA256 filename.txt` again.\n4. Observe the complete change across all 64 hexadecimal characters.',
'**Hands-On**: Use the interactive hash tool or PowerShell to compute MD5 and SHA-256 hashes of sample text. Verify the Avalanche Effect firsthand.',
'Record the before and after hashes. Notice that file length and character positions do not predict the hash format.',
'**Challenge**: If an investigator accidentally boots a suspect computer from its internal drive instead of a forensic boot USB, why does the disk hash change immediately?',
'Why is SHA-256 preferred over MD5 for modern digital forensics evidence verification?',
3, 1);

-- Session 2.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(7, 3, '2.1', 'Creating Your First Case in Autopsy', 'session-2-1-creating-first-case', 15,
'Every investigation in Autopsy begins by creating an **Autopsy Case**. A case stores the metadata, extracted database tables, keyword indexes, cached thumbnails, and investigator notes in a dedicated directory.\n\n### Key Case Parameters:\n1. **Case Name**: Unique identifier for the investigation (e.g., `CASE-2026-LAB01`).\n2. **Base Directory**: Storage location on the forensic workstation (never store case files on the suspect evidence drive!).\n3. **Case Type**:\n   * **Single-user**: Standard for standalone lab workstations.\n   * **Multi-user**: Utilizes PostgreSQL and Solr server for collaborative multi-examiner labs.\n4. **Case Number & Examiner Details**: Name, Phone, Email, and Notes for the official forensic report header.\n\n### Autopsy Directory Structure:\n* `CASE_NAME.aut`: Main configuration XML file.\n* `autopsy.db`: SQLite database holding extracted artifacts, tags, and file metadata.\n* `KeywordSearch/`: Apache Solr core containing text index.',
'Organizing investigations into standardized cases ensures that all findings, tags, and examiner notes are safely indexed and can be exported as legal reports without risk of mixing artifacts from different investigations.',
'**Networks Connection**: In enterprise forensics, multi-user Autopsy cases coordinate across network shares (SMB/NFS) and connect to centralized network database servers (PostgreSQL).',
'### Step-by-Step Case Creation:\n1. Launch Autopsy.\n2. Click **Create New Case** on the welcome dialog.\n3. Enter **Case Name**: `BCA_Practical_Case_01`.\n4. Set **Base Directory**: `C:\\ForensicCases\\`.\n5. Select **Single-user** and click Next.\n6. Enter **Case Number**: `2026-BCA-01` and Examiner Name: `Student Examiner`.\n7. Click **Finish**.',
'**Hands-On**: Create a new test case in Autopsy named `Lab_Case_Test` and verify that the `autopsy.db` SQLite database is generated in your case directory.',
'Observe the generated folder on your hard drive and identify the `.aut` and `.db` files.',
'**Common Mistake**: Setting the case output directory directly on a read-only forensic drive or USB drive with insufficient free space.',
'Why should the case base directory always be placed on a fast, dedicated examiner storage drive rather than on the evidence drive?',
1, 1);

-- Session 2.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(8, 3, '2.2', 'Adding a Data Source to Autopsy', 'session-2-2-adding-data-source', 18,
'A **Data Source** is the target evidence container analyzed by Autopsy. Autopsy supports multiple data source types:\n\n### Types of Data Sources:\n1. **Disk Image or VM File**: Bit-stream copies of physical disks (`.raw`, `.dd`, `.img`, `.e01`, `.vmdk`, `.vhd`). This is the preferred forensic format because it contains both allocated and unallocated sectors.\n2. **Local Disk**: Direct physical device (e.g. `\\\\.\\PhysicalDrive1`). Requires hardware write-blocker to prevent OS write contamination.\n3. **Logical Files and Folders**: Specific folders extracted from a system (does not contain unallocated space or deleted files outside those folders).\n4. **Unallocated Space Image Files**: Raw carved unallocated fragments.\n5. **Autopsy Case Export (VSP)**: Exported data source package.\n\n### Original Evidence vs Forensic Copy:\n* **Original Evidence**: The physical suspect drive. Must be write-protected and stored in an evidence safe.\n* **Forensic Copy (Disk Image)**: Exact sector-by-sector copy. Allows safe, repeatable analysis.',
'Adding a raw disk image allows Autopsy to parse partition tables (MBR/GPT), file systems (FAT32, NTFS, EXT4), and recover deleted file entries stored in hidden file system structures.',
'**Networks Connection**: Forensic images can be acquired over a secure network (remote acquisition via SSH/Netcat or enterprise EDR agents) and loaded directly into Autopsy as raw data sources.',
'### Step-by-Step Guide to Adding a Disk Image:\n1. In your open Autopsy case, click **Add Data Source** (blue cylinder icon).\n2. Select **Disk Image or VM File** and click Next.\n3. Browse and select your synthetic training image (e.g. `training-data/lab_evidence_01.raw`).\n4. Set Timezone (e.g., `UTC` or local `Asia/Kolkata`).\n5. Select Sector Size (`Auto Detect` or 512 bytes).\n6. Click Next to reach the Ingest Modules selection screen.',
'**Hands-On**: Load the provided sample raw disk image into your Autopsy case and verify that the partition tree expands in the left sidebar.',
'Observe how Autopsy automatically recognizes the file system type (NTFS / FAT) without needing manual mounting in Windows.',
'**Challenge**: If an examiner is given a folder of copied files instead of a raw disk image, what forensic artifacts (like deleted files and unallocated space) will be missing?',
'Why must the time zone of the suspect system be noted accurately when configuring a data source in Autopsy?',
2, 1);

-- Session 2.3
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(9, 3, '2.3', 'Understanding Ingest Modules', 'session-2-3-understanding-ingest-modules', 20,
'**Ingest Modules** are specialized analysis plugins in Autopsy that process data source contents in the background to automatically discover evidence artifacts.\n\n### Core Ingest Modules Overview:\n\n| Ingest Module | Purpose | Forensic Value |\n| :--- | :--- | :--- |\n| **Recent Activity** | Extracts browser history, cookies, bookmarks, downloads, and OS recent files. | Reconstructs user actions and web browsing history. |\n| **Hash Lookup** | Matches files against known databases (NSRL for known benign; custom sets for contraband). | Filters out thousands of known OS files and flags known malicious files instantly. |\n| **File Type Identification** | Determines file MIME type based on internal binary file signatures (Magic Bytes). | Detects files renamed with false extensions to evade detection. |\n| **Keyword Search** | Indexes text strings and allows regex searches (email, credit cards, IPs). | Finds critical names, keywords, and account numbers across all sectors. |\n| **Extension Mismatch Detector** | Flags files whose extension does not match their internal signature. | Finds hidden executables disguised as `.jpg` or `.txt`. |\n| **Embedded File Extractor** | Unpacks ZIP, RAR, GZ, and DOCX archives to analyze hidden sub-files. | Extracts compressed malware and hidden documents. |\n| **Data Source Integrity** | Computes MD5 and SHA-256 hashes of the data source during ingest. | Verifies image integrity before and after analysis. |',
'Ingest modules transform millions of raw sectors into categorized, searchable intelligence within minutes, eliminating manual disk carving for common artifact types.',
'**Networks Connection**: The Recent Activity and Web Artifacts ingest modules automatically parse SQLite databases created by Google Chrome, Mozilla Firefox, and Edge, mapping web URLs to local network timestamps.',
'### Step-by-Step Configuration:\n1. On the Ingest Modules screen, review the list of available modules.\n2. Select: Recent Activity, File Type Identification, Extension Mismatch Detector, and Keyword Search.\n3. Configure Keyword Search to include standard phone numbers and email regex.\n4. Click **Next** to start the background analysis pipeline.\n5. Monitor progress in the bottom-right progress bar.',
'**Hands-On**: Enable the Recent Activity and File Type Identification modules on your sample image and verify that the "Extracted Content" node appears in the Results tree.',
'Observe how artifacts appear dynamically in the Tree Viewer as Ingest Modules finish processing.',
'**Challenge**: If you are investigating a copyright infringement case involving proprietary source code keywords, which ingest module settings should you customize?',
'Why is running Hash Lookup against the NIST National Software Reference Library (NSRL) useful in reducing the volume of files an investigator must manually review?',
3, 1);

-- Session 3.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(10, 4, '3.1', 'Files and Metadata Investigation', 'session-3-1-files-and-metadata', 18,
'Every file on a storage device consists of two distinct components: **Content Data** (the actual bytes) and **Metadata** (data describing the file).\n\n### Key Metadata Attributes:\n* **File Name & Extension**\n* **File Size** (Actual bytes vs Size on Disk / Clusters allocated)\n* **File Path / Directory Structure**\n* **File Attributes** (Read-Only, Hidden, System, Archive)\n* **User / Owner SID / Permissions**\n* **Timestamps (MACB)**:\n  * **M** - Modified: When the file content was last changed.\n  * **A** - Accessed: When the file was last opened or read.\n  * **C** - Changed (MFT / Inode change): When metadata or permissions were modified.\n  * **B** - Born / Created: When the file was first created on this volume.\n\n### NTFS Master File Table (MFT):\nIn NTFS, all file metadata is stored in records inside the `$MFT`. Each record contains standard information attributes (`$STANDARD_INFORMATION`) and file name attributes (`$FILE_NAME`), both carrying independent timestamp sets.',
'Metadata often tells the story of an incident. Even if an attacker deletes the contents of a confidential document, the file creation timestamp, owner account SID, and last-accessed records remain preserved in file system structures.',
'**Networks Connection**: When a file is downloaded over a network via SMB or a web browser, modern Windows systems apply an alternate data stream (ADS) named `Zone.Identifier` (Mark of the Web) marking the file as originating from the Internet Zone (ZoneId=3).',
'### Step-by-Step Metadata Inspection in Autopsy:\n1. Expand **Data Sources** &rarr; select a folder (e.g., `Users\\Suspect\\Documents`).\n2. Select a target document in the Result Viewer.\n3. In the bottom Content Viewer, click the **Metadata** tab.\n4. Inspect the Created, Modified, and Accessed timestamps.\n5. Check the File ID, MD5 hash, and Allocated Status.',
'**Hands-On**: Locate a document file in the sample data source. Record its full path, file size in bytes, Created timestamp, and Modified timestamp.',
'Observe whether the Created time is later than the Modified time (which often happens when a file is copied from an external network drive onto a new local drive).',
'**Challenge**: If a file has a Created timestamp of 10:00 AM but a Modified timestamp of 08:30 AM on the same day, what physical or logical event likely occurred?',
'Why must an investigator never open a suspect file using normal desktop software (like MS Word or Notepad) on a live evidence drive?',
1, 1);

-- Session 3.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(11, 4, '3.2', 'Deleted File Investigation', 'session-3-2-deleted-file-investigation', 20,
'A critical concept for digital forensics beginners is understanding what actually happens when a user "deletes" a file.\n\n### Allocated vs Unallocated Space:\n* **Allocated Space**: Sectors currently designated by the file system as belonging to an active, valid file.\n* **Unallocated Space**: Sectors that the operating system marks as available for writing new data. The previous data remains physically present in these sectors until overwritten by new files.\n\n### What Deletion Does in File Systems:\n1. In **FAT / FAT32**: The first byte of the directory entry filename is replaced with hex `0xE5` (marking it deleted), and the cluster chain in the FAT table is cleared.\n2. In **NTFS**: The `$MFT` record for the file has its "in-use" flag toggled from `1` (active) to `0` (available for reuse). The file data clusters remain untouched on the disk until another write operation occurs.\n\n### Realistic Recovery Rules (Accuracy Principle):\n> **Caution**: Deleted files are **NOT guaranteed to be recoverable**. If the operating system or user writes new files, the unallocated clusters may be partially or completely overwritten. Furthermore, SSD drives with TRIM commands active may erase unallocated blocks permanently.',
'Suspects frequently delete incriminating documents, logs, or chat histories before apprehension. Understanding unallocated space and MFT status enables forensic investigators to carve and recover critical evidence.',
'**Networks Connection**: When malware downloads a payload from a command-and-control server and immediately deletes it from disk to evade antivirus scans, the payload binary frequently remains intact in unallocated space.',
'### Step-by-Step Deleted File Analysis in Autopsy:\n1. In the Tree Viewer, navigate to **Views** &rarr; **Deleted Files**.\n2. Autopsy displays two subcategories:\n   * **File System**: Deleted files whose directory records or MFT entries are still identifiable (shows original filename and path with an `X` icon).\n   * **All**: Includes carved unallocated fragments.\n3. Click on a deleted file (indicated by a red X mark).\n4. View its contents in the **Text** or **Hex** viewer to verify readability.',
'**Hands-On**: Locate a deleted image or text file in the training data source. Record its original name, size, deletion status, and whether its contents are intact.',
'Observe how Autopsy displays the file with a red `X` badge next to the filename.',
'**Challenge**: A suspect deletes a 5MB database file, and immediately downloads a 10GB game to the same drive. Is the database file likely to be fully recoverable? Explain why.',
'Why is it scientifically inaccurate to promise a client or court that all deleted files on a suspect hard drive can be restored?',
2, 1);

-- Session 3.3
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(12, 4, '3.3', 'File Signatures and Extension Mismatches', 'session-3-3-file-signatures-and-mismatches', 18,
'Operating systems like Windows rely heavily on the file extension (`.docx`, `.jpg`, `.exe`) to decide which application opens a file. However, in digital forensics, **the extension is merely a label that can be easily forged**.\n\n### Magic Bytes / File Signatures:\nThe true identity of a file is defined by its **File Signature (Magic Bytes)**—a unique sequence of hex bytes placed at the very beginning of the file header.\n\n### Common File Signatures:\n* **JPEG Image**: `FF D8 FF` (Starts with `FF D8 FF E0` or `FF D8 FF E1`)\n* **PNG Image**: `89 50 4E 47 0D 0A 1A 0A` (Hex: `.PNG....`)\n* **PDF Document**: `25 50 44 46` (ASCII: `%PDF`)\n* **ZIP Archive / DOCX / XLSX**: `50 4B 03 04` (ASCII: `PK..`)\n* **Windows Executable (EXE/DLL)**: `4D 5A` (ASCII: `MZ`)\n* **GIF Image**: `47 49 46 38` (ASCII: `GIF8`)\n\n### Extension Mismatch Detection:\nWhen a user renames `malware.exe` to `family_photo.jpg`, the file extension is `.jpg`, but the magic bytes remain `4D 5A` (`MZ`). Autopsy flags this discrepancy as an **Extension Mismatch**.',
'Malicious actors and rogue insiders frequently rename confidential archives, hacking tools, or proprietary code to benign extensions (`.log`, `.tmp`, `.jpg`) to evade basic keyword filters and casual scrutiny.',
'**Networks Connection**: Web proxies and email gateways inspect MIME headers and magic bytes to prevent users from downloading disguised executable binaries over HTTP/HTTPS.',
'### Step-by-Step Mismatch Investigation in Autopsy:\n1. In the Tree Viewer, navigate to **Results** &rarr; **Extracted Content** &rarr; **Extension Mismatch Detected**.\n2. Click on the flagged items.\n3. Observe the columns: File Name, Extension, Actual Type (MIME type determined by magic bytes).\n4. In the Content Viewer, click **Hex** to confirm the first few bytes (e.g. `4D 5A` for an executable).',
'**Hands-On**: In your sample case, locate the file flagged with an extension mismatch. Identify its nominal extension, its actual binary signature, and what program created it.',
'Record the discrepancy in an Observation Table with Nominal Extension vs Detected Magic Bytes.',
'**Investigator Challenge**: A suspect stored a file named `invoice_2026.pdf`. When opening the Hex view, the first bytes are `50 4B 03 04`. What kind of file is this in reality, and why would an attacker use a PDF extension?',
'Why does the File Type Identification ingest module analyze magic bytes rather than trusting the operating system file extension?',
3, 1);

-- Session 4.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(13, 5, '4.1', 'Web Browser Artifacts and Network Mapping', 'session-4-1-browser-artifacts', 20,
'Web browsers are the primary window through which users interact with computer networks. Every web interaction leaves persistent physical footprints on the client endpoint.\n\n### Primary Web Browser Artifacts:\n1. **Browser History**: Chronological records of visited URLs, page titles, visit counts, and visit timestamps.\n2. **Cookies**: Small state tokens stored by websites (session tokens, login tracking, user preferences).\n3. **Browser Cache**: Local copies of downloaded web images, JavaScript, stylesheets, and HTML pages stored in SQLite/binary files.\n4. **Download History**: Records of files downloaded over the network, target save paths, source URLs, and file sizes.\n5. **Bookmarks / Form Autofill**: User-saved bookmarks and typed form inputs (emails, search terms).\n\n### Computer Networks to Forensic Artifacts Mapping:\n\n| Computer Network Concept | Digital Forensic Storage Artifact | Location / Structure |\n| :--- | :--- | :--- |\n| **URL / HTTP Request** | Browser History & Typed URLs | SQLite DB (`History` in Chrome, `places.sqlite` in Firefox) |\n| **DNS Domain Resolution** | Web History Hostname & OS DNS Cache | `History` / Windows DNS cache |\n| **HTTP Download File** | Download History Table | Chrome `downloads` table / Firefox `moz_annos` |\n| **Stateful Session / Token** | Cookie Store | `Cookies` SQLite DB |\n| **Web Assets (Images/JS)** | Browser Cache Directory | `Cache\\Cache_Data` binary blobs |\n| **Network Timestamp** | UTC Timestamps in Epoch format | Microseconds since Jan 1, 1601 (Windows) or Jan 1, 1970 (Unix) |',
'In cybercrime cases (phishing, data exfiltration, unauthorized downloads), browser artifacts establish user intent, timeline of access, and source domains visited prior to malware infection.',
'**Networks Connection**: While a network administrator uses Wireshark or firewall logs to see live HTTP/HTTPS traffic, the digital forensics investigator extracts the persisted browser history on the endpoint even months after the network session ended.',
'### Step-by-Step Browser Artifact Analysis in Autopsy:\n1. In the Tree Viewer, expand **Results** &rarr; **Extracted Content**.\n2. Click on **Web History**.\n3. Sort by **Date Accessed**.\n4. View URL, Page Title, Program Name (Chrome/Firefox/Edge), and Visit Count.\n5. Click on **Web Downloads** to correlate visited sites with downloaded files.',
'**Hands-On**: Locate the Web History table in your sample data source. Identify the earliest visited URL and the most frequently visited domain.',
'Observe how Autopsy converts internal browser timestamps (like Chrome WebKit microseconds) into human-readable local/UTC date-time strings.',
'**Challenge**: If a user clears their browser history from the browser settings menu, what traces might still remain in unallocated space or the browser cache directory?',
'How does correlating Web History with Web Downloads help prove whether a downloaded malicious file was actively requested by the user?',
1, 1);

-- Session 4.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(14, 5, '4.2', 'URL and Domain Investigation', 'session-4-2-url-and-domain-investigation', 18,
'Investigating web traffic on an endpoint requires structured URL and domain analysis.\n\n### Anatomy of a Forensic URL Artifact:\n```\nhttps://portal.bank-security-update.test:8080/login/auth.php?user=admin&token=98af2\n│       │                                │    │              │\nProtocol Subdomain + Domain              Port Script Path    Query Parameters (GET Data)\n```\n\n### Forensic Questions to Answer:\n1. **What was the exact full URL?** (Distinguish legitimate domains from typosquatting / phishing domains).\n2. **What timestamp was the URL accessed?** (Correlate with system login logs).\n3. **Did the visit result in a file download?**\n4. **Was the URL typed directly or referred from another page?**\n5. **Are there query parameters containing sensitive transmitted data?**',
'Attackers frequently use misleading domain names (e.g. `micros0ft-update.test`). Deconstructing URL strings from browser SQLite databases allows investigators to confirm phishing vectors and command-and-control communication.',
'**Networks Connection**: Domains in URLs connect directly to DNS queries. Cross-referencing a domain in browser history with network firewall logs provides end-to-end confirmation of client-server interaction.',
'### Step-by-Step Scenario Analysis in Autopsy:\n1. Filter **Web History** using the search filter for `.test` or `.xyz` domains.\n2. Identify candidate suspicious URLs.\n3. Note the exact timestamp (e.g. `2026-08-15 09:14:22 UTC`).\n4. Switch to **Web Downloads** and search for files downloaded at or shortly after `09:14:22 UTC`.\n5. Locate the downloaded file under **Data Sources** to verify its size and hash.',
'**Hands-On**: In the simulated case, find the suspicious URL visited by the user. Document the domain, the full URL path, the time of visit, and the name of the file downloaded from that URL.',
'Populate your findings in a URL Evidence Table including Date, Browser, Full URL, and Associated Download.',
'**Challenge**: A user visited `http://secure-fileshare.test/download.php?id=payroll2026.zip`. What evidence would you search for to confirm whether `payroll2026.zip` was successfully written to the local disk?',
'Why is inspecting the full URL query string more valuable in an investigation than looking at the root domain alone?',
2, 1);

-- Session 4.3
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(15, 5, '4.3', 'IP Address Search and Endpoint vs Network Correlation', 'session-4-3-ip-address-search', 20,
'A frequent point of confusion for BCA students is the difference between **Packet Capture Analysis** (Network Forensics) and **Storage Artifact Analysis** (Endpoint Forensics).\n\n### Autopsy vs Wireshark:\n* **Wireshark**: A network packet sniffer that captures raw frames traveling across physical/wireless interfaces in real-time. It sees IP headers, TCP handshakes, and packet payloads in transit.\n* **Autopsy**: An endpoint storage analysis tool. It does not sniff live packets. Instead, it discovers IP address strings that were **written to disk** inside log files, configuration files, browser cache, email headers, registry hives, and memory dumps.\n\n### Where IP Addresses Appear on Storage:\n1. **Web Server & Application Logs** (`access.log`, Apache, Nginx)\n2. **Operating System Logs** (Windows Event Logs Event ID 4624 - Remote Logon Source IP)\n3. **Network Configuration Files** (Static IP settings, DHCP lease history in registry)\n4. **Browser Cache & Web Sockets**\n5. **Cached Email Headers** (`Received: from [192.0.2.45]...`)\n\n### Forensic Interpretation Rule (Accuracy):\n> **Caution**: Finding an IP address string inside a file on a hard drive is an **Observation**, not automatic proof of direct communication. The IP might be an example in a documentation text, a proxy IP, or a spoofed header. An investigator must correlate the IP with timestamps and application context.',
'Connecting network artifacts (IP addresses and ports) with endpoint storage artifacts (user accounts and executed processes) is the essence of modern multi-layered cyber incident investigation.',
'**Networks Connection**: IP addresses follow IPv4 (dotted decimal `192.168.1.1`) and IPv6 formats. Investigators search for external public IP strings to identify external Command-and-Control servers.',
'### Step-by-Step IP Search in Autopsy:\n1. Click **Keyword Search** in the top right toolbar.\n2. Select **Regular Expression** search.\n3. Enter an IPv4 pattern: `\\b(?:\\d{1,3}\\.){3}\\d{1,3}\\b`\n4. Execute search across all indexed files and unallocated sectors.\n5. Review the Results tree under **Keyword Hits** &rarr; **IP Addresses**.\n6. For each hit, inspect the surrounding context in the Text Viewer to understand *why* the IP appears.',
'**Hands-On**: Execute an IP address regex search on your case. Identify at least one private IP address (e.g. `192.168.x.x` or `10.x.x.x`) and one public IP address. Note the file name where each IP was discovered.',
'Record the IP address, the source file name, and whether the context represents an active connection log or static text.',
'**Investigator Challenge**: You discover the IP `203.0.113.88` inside a downloaded text document, and also in a Windows Security Event Log (Logon Event 4624). Which of these two findings stronger supports that network communication occurred?',
'Why does discovering an IP address string in a text document differ evidentially from finding it in an OS network connection log?',
3, 1);

-- Session 5.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(16, 6, '5.1', 'Basic Keyword Search in Forensics', 'session-5-1-basic-keyword-search', 15,
'When examining a storage drive with hundreds of thousands of files, manual browsing is impossible. **Keyword Search** enables investigators to locate critical strings across allocated files, unallocated clusters, and file metadata.\n\n### How Autopsy Keyword Search Operates:\n1. **Apache Solr Text Extraction**: During ingest, the Keyword Search module extracts ASCII and Unicode UTF-8/UTF-16 text from documents, PDFs, databases, emails, and raw sectors.\n2. **Indexed Search (Instant)**: Queries against the pre-built index return results in fractions of a second.\n3. **Exact vs Substring vs Match All Words**:\n   * *Exact Match*: Finds the exact whole word (e.g., `confidential`).\n   * *Substring*: Finds occurrences inside larger strings (e.g., `secret` matches `topsecret_project`).\n\n### The Keyword Investigation Workflow:\n```\nCase Objectives ──> Formulate Keywords ──> Execute Search ──> Filter Candidate Hits ──> Context Validation ──> Evidence Correlation\n```',
'In financial fraud, intellectual property theft, or cyber espionage, specific names, project code words, account numbers, and email handles lead directly to relevant evidence.',
'**Networks Connection**: Keywords often include network identifiers such as domain names (`malicious-domain.test`), MAC addresses, proxy server strings, and FTP credentials.',
'### Step-by-Step Keyword Search Demonstration:\n1. In Autopsy, locate the **Keyword Search** bar in the top-right toolbar.\n2. Select **Exact Match** or **Substring**.\n3. Enter target term (e.g. `passwords`, `confidential`, or suspect username `jdoe`).\n4. Press Search.\n5. Click on the results in the Result Viewer.\n6. In the bottom Content Viewer, observe the search term highlighted in yellow across the file text.',
'**Hands-On**: Search for the keyword `confidential` in your sample data source. Record how many files contain hits and identify the file with the most relevant context.',
'Observe how Autopsy highlights matching terms in the Text viewer.',
'**Investigator Challenge**: A keyword search for `password` returns 1,200 hits, mostly inside operating system library files. How can you refine your search strategy to find actual user passwords?',
'Why must an investigator validate the context surrounding a keyword hit rather than assuming every match is relevant evidence?',
1, 1);

-- Session 5.2
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(17, 6, '5.2', 'Regular Expressions in Forensic Investigations', 'session-5-2-regular-expressions', 18,
'A **Regular Expression (Regex)** is a specialized syntax used to match character patterns rather than fixed literal strings. In digital forensics, regex is essential for discovering structured data whose exact values are unknown in advance.\n\n### Essential Forensic Regex Patterns:\n* **Email Addresses**:\n  `[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,6}`\n* **IPv4 Addresses**:\n  `\\b(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\b`\n* **Credit Card Numbers (16-digits)**:\n  `\\b(?:\\d{4}[ -]?){3}\\d{4}\\b`\n* **Phone Numbers**:\n  `\\b\\+?\\d{1,3}[- ]?\\d{3}[- ]?\\d{3}[- ]?\\d{4}\\b`\n* **Date Formats (YYYY-MM-DD)**:\n  `\\b\\d{4}-\\d{2}-\\d{2}\\b`\n\n### Managing False Positives:\nRegex patterns can match benign random numbers or binary data fragments (e.g. software build versions matching credit card formats). Investigators must verify matches using checksums (such as the Luhn algorithm for credit cards) and contextual validation.',
'Regex allows an investigator to search an entire hard drive for all credit cards, emails, or IP addresses in a single query, uncovering hidden data exfiltration that manual inspection would miss.',
'**Networks Connection**: Regex allows instant extraction of email communication threads and URLs from raw unallocated memory dumps where formal email database headers have been deleted.',
'### Step-by-Step Regex Execution in Autopsy:\n1. Open Keyword Search.\n2. Check the **Regular Expression** radio button.\n3. Paste the email regex: `[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,6}`\n4. Click Search.\n5. In the Results tree, expand **Keyword Hits** &rarr; **Regular Expression Matches**.\n6. Review candidate emails and note the source files.',
'**Hands-On**: Execute the Email regex on your case. Identify at least two distinct email addresses found in the data source.',
'Record the matching pattern, the matched string, and the file location in your worksheet.',
'**Challenge**: Explain why the naive regex `\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}` produces false positives on version numbers like `999.999.999.999`, and how strict boundary checks solve this.',
'Why is it vital to avoid offensive exploitation tools or untested destructive scripts when conducting regex forensic analysis on evidence?',
2, 1);

-- Session 6.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(18, 7, '6.1', 'Timeline Analysis and Event Reconstruction', 'session-6-1-timeline-analysis', 20,
'**Timeline Analysis** is the process of synthesizing timestamped artifacts from multiple sources into a unified chronological sequence. It enables investigators to reconstruct the exact sequence of events during a security incident.\n\n### The Anatomy of an Event Sequence:\n```\n08:51:12 UTC ── User logged on to workstation (Windows Event ID 4624)\n09:02:45 UTC ── Web browser visited http://malicious-site.test/report.php\n09:05:18 UTC ── Downloaded payload.zip written to Downloads folder\n09:08:30 UTC ── Payload.zip extracted to C:\\Temp\\tools\\\n09:12:00 UTC ── Process malware.exe executed\n09:25:40 UTC ── File confidential_database.xlsx deleted\n09:28:10 UTC ── USB drive E: inserted and dismounted\n```\n\n### Observation vs Inference vs Conclusion:\n* **Observation (Fact)**: The objective technical finding recorded by the tool.\n  * *Example*: "File `payroll.xlsx` has a deletion flag with timestamp `2026-08-15 09:25:40 UTC`."\n* **Inference (Logical Deduction)**: A provisional deduction connecting facts.\n  * *Example*: "The user operating the machine at 09:25 likely initiated the deletion command."\n* **Conclusion (Final Finding)**: The validated, comprehensive explanation supported by multiple independent, correlated artifacts.\n  * *Example*: "Based on correlated logon logs, browser downloads, execution traces, and USB insertion records, unauthorized data exfiltration occurred between 09:00 and 09:30 UTC."',
'Isolated artifacts are easy to challenge. However, when an investigator aligns web visits, file creations, process executions, and deletions into an unbroken timeline, the progression of events becomes mathematically and chronologically undeniable.',
'**Networks Connection**: Aligning endpoint timeline timestamps with network firewall logs and DHCP lease assignments requires converting all timestamps to a single reference standard (UTC) to compensate for local timezone offsets.',
'### Step-by-Step Timeline Exploration in Autopsy:\n1. Click the **Timeline** icon in the main Autopsy toolbar.\n2. Select the analysis mode: **Counts** (bar chart by day/hour) or **Details** (granular event list).\n3. Filter by event type: Web Activity, File System MACB, and Ingest Events.\n4. Zoom into the specific incident window (e.g. 09:00 - 10:00 UTC).\n5. Trace the sequential progression of events.',
'**Hands-On**: In your sample case, open the Timeline tool and reconstruct the 5 major chronological events that occurred on the suspect machine.',
'Record your 5-event sequence with exact UTC timestamps, event types, and associated file/URL names.',
'**Challenge**: An attacker changes the local Windows clock back by 3 hours before creating a file. What secondary forensic artifacts (such as MFT sequence numbers, external network logs, or journal records) would expose this time stomping?',
'Why must an investigator always specify the timezone (e.g. UTC vs IST) when presenting timeline evidence in a formal forensic report?',
1, 1);

-- Session 7.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(19, 8, '7.1', 'Capstone Investigation: The Suspicious Download', 'session-7-1-capstone-case', 25,
'### Case Background:\nA workstation in the corporate finance department (`WORKSTATION-04`) is suspected of being used to download unauthorized confidential files and access a forbidden website on **15-August-2026** between 09:00 and 10:30 UTC.\n\n### Investigation Objectives:\n1. Identify the user profile active during the incident.\n2. Extract browser history artifacts and locate the suspicious domain and URL.\n3. Determine the exact timestamp and filename of the downloaded item.\n4. Locate the downloaded file on disk and verify its cryptographic SHA-256 hash.\n5. Inspect file metadata to check if the file was executed, renamed, or moved.\n6. Investigate whether any files were deleted or hidden in unallocated space.\n7. Correlate all findings into a unified Evidence Table.\n8. Formulate an objective, unbiased forensic conclusion.\n\n### The Evidence Table Matrix:\n\n| Evidence ID | Artifact Type | Source Location | Exact Timestamp (UTC) | Observation (Fact) | Interpretation / Relevance |\n| :--- | :--- | :--- | :--- | :--- | :--- |\n| **EVD-01** | OS Logon Log | `Security.evtx` Event 4624 | 2026-08-15 08:52:10 | User `finance_intern` logged on | Confirms active user session |\n| **EVD-02** | Web History | Chrome `History` SQLite | 2026-08-15 09:12:34 | Visited `http://cloud-leak.test/dl` | Access to unauthorized external portal |\n| **EVD-03** | Web Download | Chrome `downloads` table | 2026-08-15 09:14:02 | Downloaded `confidential_salaries.zip` | Confirms file downloaded to local disk |\n| **EVD-04** | File System | `$MFT` Record 14208 | 2026-08-15 09:28:45 | File marked with deleted flag `0xE5` | Attempted destruction of evidence |',
'This capstone synthesizes all skills acquired across Modules 0 through 6 into a complete, professional digital investigation workflow.',
'**Networks Connection**: Connects web browser transactions (HTTP GET requests) to disk-level MFT records, hash calculations, and timeline event reconstruction.',
'### Step-by-Step Investigation Workflow:\n1. Open case `BCA_Capstone_Suspicious_Download`.\n2. Run full Ingest Modules.\n3. Check Web Artifacts for candidate URLs.\n4. Trace file creation under `Users\\finance_intern\\Downloads`.\n5. Check Deleted Files for removed traces.\n6. Compute SHA-256 hash of recovered files.\n7. Complete the Capstone Observation Worksheet.',
'**Hands-On**: Complete the comprehensive investigation in Autopsy. Populate all 6 rows of the Evidence Table with exact timestamps and hashes.',
'Verify that your observations state only technical facts without premature speculation of guilt.',
'**Capstone Challenge**: The suspect claims: "A popup ad automatically downloaded that file without my knowledge." What specific browser and file system artifacts can you cite to evaluate whether the download was intentional or automatic?',
'What is the fundamental difference between stating "The user is guilty of data theft" vs "Evidence shows user account X downloaded file Y at timestamp Z and initiated a deletion command at timestamp W"?',
1, 1);

-- Session 8.1
INSERT INTO `sessions` (`id`, `module_id`, `session_code`, `title`, `slug`, `reading_time_mins`, `concept_text`, `why_it_matters`, `network_connection`, `guided_demo`, `hands_on_practice`, `observation_guide`, `investigator_challenge`, `reflection_question`, `sort_order`, `is_published`) VALUES
(20, 9, '8.1', 'Writing the Digital Forensics Investigation Report', 'session-8-1-forensic-reporting', 20,
'The **Forensic Investigation Report** is the final, definitive deliverable of any digital investigation. It translates complex binary and technical findings into clear, objective, and legally sound documentation for judges, management, and audit teams.\n\n### Mandatory Sections of a Professional Forensic Report:\n1. **Executive Summary**: High-level overview of the mandate, critical findings, and conclusion in non-technical language.\n2. **Case & Investigator Information**: Case number, requesting authority, lead examiner, date of report.\n3. **Evidence Examined**: Hardware make/model, serial numbers, capacity, acquisition method, and SHA-256 hashes.\n4. **Forensic Tools & Environment**: Software versions used (e.g. Autopsy 4.3.0, OS version, hardware write-blocker model).\n5. **Investigation Methodology**: Step-by-step procedure followed (ingest modules, keyword search, timeline reconstruction).\n6. **Detailed Findings & Evidence Tables**: Itemized artifacts with exact timestamps, paths, and observations.\n7. **Timeline of Events**: Chronological reconstruction of key actions.\n8. **Limitations & Uncertainties**: Technical constraints encountered (e.g., overwritten unallocated clusters, encrypted containers).\n9. **Conclusion**: Objective summary strictly supported by the evidence.\n10. **Examiner Certification & Signature**.\n\n### Principles of Forensic Writing:\n* Be objective, impartial, and concise.\n* Avoid emotional, biased, or speculative language.\n* Maintain strict separation between observed facts and examiner interpretations.',
'No matter how brilliant an investigator’s technical analysis is, if the written report is confusing, biased, or lacks hash verification details, the case will collapse under cross-examination.',
'**Networks Connection**: Forensic reports correlate network infrastructure data (source IP, gateway logs, DNS resolutions) with physical endpoint file system records.',
'### Step-by-Step Report Generation in Autopsy:\n1. In Autopsy, click **Generate Report** (icon in top toolbar).\n2. Select **HTML Report** (or Excel / Text).\n3. Choose which artifact categories to include (Web History, Downloads, Deleted Files, Keyword Hits).\n4. Select **All Results** or **Tagged Results**.\n5. Click **Finish**.\n6. Autopsy compiles the report into the `Reports/` subfolder in your case directory.\n7. Open the generated `index.html` in your web browser to review the printable report.',
'**Hands-On**: Generate an official HTML practical report for your capstone case. Use our online printable report generator to compile your worksheet into a standardized BCA Forensic Practical Report.',
'Verify that your report includes evidence hashes, case metadata, and student roll number.',
'**Challenge**: An examiner writes in their report: "The suspect definitely stole the files because he is untrustworthy." Rewrite this statement to make it professional, objective, and legally sound.',
'Why is it essential to explicitly document the limitations of your investigation in the final forensic report?',
1, 1);

-- ===================================================================
-- SEED 10 PRACTICAL LABS
-- ===================================================================
INSERT INTO `practicals` (`id`, `practical_number`, `title`, `slug`, `aim`, `learning_outcomes`, `prerequisites`, `software_required`, `dataset_required`, `background_theory`, `procedure_steps`, `expected_observations`, `precautions`, `viva_questions`, `sort_order`, `is_published`) VALUES
(1, 1, 'Installation and Familiarisation with Autopsy', 'practical-1-installation-familiarisation',
'To install, configure, and become familiar with the user interface and core components of Autopsy Digital Forensics platform.',
'Students will be able to: (1) Verify system requirements for Autopsy, (2) Install Autopsy 4.3.0, (3) Identify the 3 primary panels of the Autopsy UI, (4) Understand the role of The Sleuth Kit engine.',
'Basic knowledge of Windows OS, file directories, and administrative permissions.',
'Autopsy 4.3.0 (64-bit), Windows 10/11 64-bit, Java JRE 64-bit',
'Not required for initial setup.',
'Autopsy is an open-source graphical digital forensics tool that runs as a GUI on top of The Sleuth Kit (TSK). It provides automated analysis pipelines (Ingest Modules), indexed text searching (Solr), and modular reporting.',
'1. Run Autopsy 4.3.0 installer with administrative privileges.\n2. Complete setup wizard with default paths.\n3. Launch Autopsy from Desktop shortcut.\n4. Observe the Welcome Splash screen and identify: Tree Viewer (Left), Result Viewer (Top Right), and Content Viewer (Bottom Right).\n5. Open Tools &rarr; Options to inspect Plugins and Ingest Module configuration.\n6. Record the installed version and Solr indexing status.',
'Autopsy launches cleanly showing the 3-panel interface with Tree Viewer on the left, Result Viewer on the top right, and Content Viewer on the bottom right.',
'Ensure 64-bit installer is used on 64-bit OS to avoid memory allocation failures.',
'[{"q": "What is the relationship between Autopsy and The Sleuth Kit?", "a": "The Sleuth Kit (TSK) is the underlying command-line digital forensics library and file system analysis engine, while Autopsy provides the graphical user interface, automated ingest pipelines, and database management."}, {"q": "What are the three primary viewing panels in the Autopsy interface?", "a": "1. Tree Viewer (left panel for navigation), 2. Result Viewer (top right panel for item lists), and 3. Content Viewer (bottom right panel for detailed hex, text, and metadata analysis)."}, {"q": "Why is Java 64-bit required for Autopsy?", "a": "Autopsy uses Apache Solr for keyword indexing which requires large continuous RAM allocation. 32-bit Java restricts memory to under 2-4GB, causing crashes on large disk images."}]',
1, 1),

(2, 2, 'Creating a Digital Forensics Case and Examiner Profile', 'practical-2-creating-a-case',
'To create a structured digital forensics case in Autopsy with examiner details, case numbers, and secure directory paths.',
'Students will be able to: (1) Initialize a single-user Autopsy case, (2) Configure base case directories, (3) Document examiner metadata, (4) Inspect the generated SQLite case database and .aut configuration file.',
'Completion of Practical 1.',
'Autopsy 4.3.0',
'Dedicated case storage directory (e.g. C:\\ForensicCases\\)',
'Case management ensures forensic reproducibility. Every action, tag, bookmark, and extracted artifact is stored in an underlying SQLite database (`autopsy.db`) within the case folder.',
'1. Launch Autopsy.\n2. Click "Create New Case".\n3. Set Case Name: `BCA_Practical_02_Case`.\n4. Set Base Directory: `C:\\ForensicCases\\`.\n5. Select Case Type: Single-user.\n6. Enter Case Number: `2026-BCA-P02`.\n7. Enter Examiner Name, Phone, and Email.\n8. Click Finish and verify directory creation in Windows Explorer.',
'A dedicated folder `C:\\ForensicCases\\BCA_Practical_02_Case` is created containing `BCA_Practical_02_Case.aut` and `autopsy.db`.',
'Never store case files on the suspect evidence storage drive.',
'[{"q": "What file extension is used for the Autopsy main case configuration file?", "a": "The `.aut` file extension."}, {"q": "Which database engine does single-user Autopsy use to store extracted artifacts?", "a": "SQLite (`autopsy.db`)."}, {"q": "Why is it important to record examiner details during case creation?", "a": "Examiner details are automatically embedded into all exported forensic reports, establishing professional accountability and chain of custody."}]',
2, 1),

(3, 3, 'Adding and Analysing a Forensic Data Source', 'practical-3-adding-data-source',
'To add a raw disk image as a data source in Autopsy and configure automated ingest modules.',
'Students will be able to: (1) Differentiate between raw disk images and logical files, (2) Load a .raw / .dd / .e01 image, (3) Select appropriate ingest modules, (4) Monitor ingest progress.',
'Completion of Practical 2.',
'Autopsy 4.3.0',
'Synthetic raw disk image (`training-data/lab_evidence_01.raw`)',
'A bit-stream forensic image is a sector-by-sector copy of physical storage. Ingest modules parse the image in the background without altering the original evidence file.',
'1. In your open case, click "Add Data Source".\n2. Choose "Disk Image or VM File".\n3. Browse and select `lab_evidence_01.raw`.\n4. Set Time Zone to UTC.\n5. In Ingest Modules, enable Recent Activity, File Type Identification, and Keyword Search.\n6. Click Next & Finish.\n7. Monitor the bottom-right progress bar as Ingest Modules complete.',
'The Data Sources node in the Tree Viewer expands to reveal partitions, file systems, and the Extracted Content tree.',
'Always verify that data source integrity hashing is enabled during ingest.',
'[{"q": "What is the golden rule regarding original evidence versus forensic copies?", "a": "Never analyze original evidence directly; always make a bit-stream forensic image, verify its cryptographic hash, and perform analysis on the copy."}, {"q": "Name three common forensic image file formats.", "a": "1. Raw / DD (`.raw`, `.dd`, `.img`), 2. Expert Witness / EnCase (`.e01`), 3. Advanced Forensic Format (`.aff`)."}, {"q": "What is the purpose of Ingest Modules in Autopsy?", "a": "Ingest modules run automated background analysis tasks such as parsing browser history, computing hashes, identifying file signatures, and indexing keywords."}]',
3, 1),

(4, 4, 'Examining File System Metadata and Timestamps (MACB)', 'practical-4-examining-metadata',
'To extract, interpret, and document file system metadata and MACB timestamps from a forensic image.',
'Students will be able to: (1) Navigate the directory tree of an image, (2) Inspect file properties, (3) Differentiate Modified, Accessed, Changed, and Created (MACB) timestamps, (4) Detect timestamp anomalies.',
'Completion of Practical 3.',
'Autopsy 4.3.0',
'Loaded forensic data source.',
'File systems (such as NTFS and FAT) maintain metadata records. NTFS stores timestamps in the `$MFT` record for `$STANDARD_INFORMATION` and `$FILE_NAME`.',
'1. Expand Data Source &rarr; navigate to `vol_vol2` &rarr; `Users` &rarr; `TargetUser` &rarr; `Documents`.\n2. Select target file (e.g. `report.docx`).\n3. In Content Viewer, click "Metadata" tab.\n4. Record File Size, File System ID, and MACB Timestamps.\n5. Compare Created time vs Modified time to check for file copy anomalies.',
'Detailed metadata including exact file size in bytes, allocated cluster status, and UTC timestamps are displayed.',
'Do not confuse file modification (content change) with file access (read/open).',
'[{"q": "What does the acronym MACB stand for in digital forensics?", "a": "Modified (content changed), Accessed (file read), Changed (MFT/metadata changed), Born/Created (file created on volume)."}, {"q": "Where does NTFS store file metadata?", "a": "In the Master File Table (`$MFT`)."}, {"q": "If a file shows Created Time after Modified Time, what does this indicate?", "a": "It typically indicates that a pre-existing file was copied to a new volume on the Created date, retaining its original older Modification timestamp."}]',
4, 1),

(5, 5, 'Locating and Analysing Deleted Files in Unallocated Space', 'practical-5-locating-deleted-files',
'To locate, inspect, and attempt recovery of deleted files from unallocated file system space.',
'Students will be able to: (1) Access the Deleted Files view in Autopsy, (2) Understand allocated vs unallocated space, (3) Distinguish file system deleted records from carved fragments, (4) Extract deleted files safely.',
'Completion of Practical 3.',
'Autopsy 4.3.0',
'Loaded forensic data source with deleted items.',
'When a file is deleted, its cluster allocations are marked available in the file system table, but the actual data bytes remain in unallocated space until overwritten.',
'1. In Tree Viewer, expand "Views" &rarr; "Deleted Files" &rarr; "File System".\n2. Observe the list of files marked with a red "X" icon.\n3. Select a deleted file and inspect its contents in the Text/Hex viewer.\n4. Right-click the file &rarr; select "Extract File(s)".\n5. Save the extracted file to `C:\\ForensicCases\\Extracted\\` and verify its integrity.',
'Deleted files with intact MFT records display their original filenames, sizes, and partial/full content in the Hex viewer.',
'Remember that deleted files in unallocated space are not guaranteed to be fully recoverable if overwritten.',
'[{"q": "What is the difference between allocated and unallocated space?", "a": "Allocated space is actively assigned to existing files by the file system. Unallocated space is marked as available for new data, but may still contain remnants of previously deleted files."}, {"q": "How does NTFS flag a deleted file?", "a": "It toggles the in-use flag in the file\'s `$MFT` record from 1 to 0 and clears the allocation bitmap for those clusters."}, {"q": "Why can\'t deleted files always be recovered?", "a": "If new data is written to those unallocated clusters, the original contents are partially or completely overwritten."}]',
5, 1),

(6, 6, 'Investigating Web Browser Artifacts (History, Cookies, Downloads)', 'practical-6-investigating-browser-artifacts',
'To extract, analyze, and correlate web browser history, cache, cookies, and download records from an endpoint data source.',
'Students will be able to: (1) Navigate Autopsy Extracted Content for Web Artifacts, (2) Map browser history to network requests, (3) Analyze download source URLs, (4) Reconstruct web sessions.',
'Completion of Practical 3.',
'Autopsy 4.3.0',
'Loaded forensic data source with web activity.',
'Web browsers (Chrome, Firefox, Edge) store historical data in SQLite databases (such as `History`, `Cookies`, `Web Data`). Autopsy Recent Activity module parses these databases automatically.',
'1. Expand Results &rarr; Extracted Content &rarr; Web History.\n2. Sort entries by Date Accessed.\n3. Note suspicious domain visits and full URL parameters.\n4. Expand Results &rarr; Extracted Content &rarr; Web Downloads.\n5. Cross-reference download timestamps with web history URLs to identify the exact origin of downloaded files.',
'Complete chronological log of visited URLs, page titles, visit counts, and associated downloaded files with source URLs and target paths.',
'Always verify whether timestamps are recorded in UTC or local system time.',
'[{"q": "In what format do modern browsers like Google Chrome store history and cookies?", "a": "In SQLite database files located within the user\'s AppData profile directory."}, {"q": "What information does the Web Downloads artifact provide?", "a": "Source URL, destination file path on disk, download start/end timestamps, and file size in bytes."}, {"q": "How do browser artifacts connect with Computer Networks concepts?", "a": "Browser artifacts represent the persistent local storage of network transactions (HTTP GET requests, DNS hostnames, downloaded packets, session cookies)."}]',
6, 1),

(7, 7, 'Searching URLs, Domains, Email Addresses, and IP Address Strings', 'practical-7-searching-network-strings',
'To search and identify network-related artifacts (URLs, domains, email addresses, and IP strings) within a forensic data source.',
'Students will be able to: (1) Use Keyword Search to find network identifiers, (2) Distinguish between packet-level and disk-level IP artifacts, (3) Filter candidate network strings, (4) Correlate IPs with log files.',
'Completion of Practical 3.',
'Autopsy 4.3.0',
'Loaded forensic data source.',
'IP addresses and URLs appear on disk in server logs, browser cache, configuration files, and email headers. Searching for them helps establish external communications.',
'1. Open Keyword Search toolbar.\n2. Select "Exact Match" &rarr; search for suspect domain `cloud-leak.test`.\n3. Select "Regular Expression" &rarr; search for IPv4 pattern: `\\b(?:\\d{1,3}\\.){3}\\d{1,3}\\b`\n4. Review Keyword Hits in Tree Viewer.\n5. Inspect the file context of each hit (e.g. log file vs document text).',
'Autopsy highlights network string occurrences across all allocated and unallocated sectors with file paths and offsets.',
'An IP address found in a file is an observation; always evaluate context before concluding communication occurred.',
'[{"q": "Does Autopsy capture live network packets like Wireshark?", "a": "No. Autopsy analyzes static storage artifacts left on disks, while Wireshark captures live network packets in transit."}, {"q": "Where might an IP address string appear inside an endpoint disk image?", "a": "In web server logs, Windows Event Logs (Event ID 4624), browser cache, email headers, configuration files, and unallocated memory dumps."}, {"q": "What is the risk of treating an IP address in a document as proof of a cyber connection?", "a": "The IP may be an example in a tutorial, a proxy, or spoofed; it requires correlation with firewall or system authentication logs to prove actual transmission."}]',
7, 1),

(8, 8, 'Performing Exact and Regular Expression Keyword Searches', 'practical-8-keyword-and-regex-searches',
'To perform advanced keyword and regular expression (Regex) searches for structured data such as emails, credit cards, and confidential terms.',
'Students will be able to: (1) Formulate regex queries for forensic investigation, (2) Execute batch keyword searches, (3) Analyze candidate hits in Solr index, (4) Filter false positives.',
'Completion of Practical 3.',
'Autopsy 4.3.0',
'Loaded forensic data source.',
'Solr keyword indexing parses all readable text in a forensic image. Regular expressions allow pattern matching for unknown specific values.',
'1. Open Keyword Search.\n2. Select Regular Expression.\n3. Execute Email Regex: `[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,6}`\n4. Execute Credit Card Regex: `\\b(?:\\d{4}[ -]?){3}\\d{4}\\b`\n5. Open Results &rarr; Keyword Hits &rarr; review matches.\n6. Export relevant hits to a CSV list.',
'Identified emails, card patterns, and confidential keywords highlighted in yellow in the Content Viewer.',
'Validate candidate regex hits with contextual analysis to eliminate false positives.',
'[{"q": "What search engine powers keyword searching and indexing in Autopsy?", "a": "Apache Solr."}, {"q": "What is a Regular Expression in digital forensics?", "a": "A specialized string pattern syntax used to search and match structured data formats (such as emails, IP addresses, and phone numbers) without knowing the exact literal value in advance."}, {"q": "How can an investigator filter out false positives from regex hits?", "a": "By inspecting the surrounding text context and applying algorithmic verification rules (such as the Luhn algorithm for credit card numbers)."}]',
8, 1),

(9, 9, 'Event Reconstruction using Forensic Timeline Analysis', 'practical-9-timeline-analysis',
'To synthesize timestamped forensic artifacts into a chronological timeline and reconstruct the progression of a security incident.',
'Students will be able to: (1) Open and configure the Autopsy Timeline tool, (2) Filter events by time range and event type, (3) Distinguish facts, inferences, and conclusions, (4) Build an incident chronology.',
'Completion of Practicals 4 and 6.',
'Autopsy 4.3.0',
'Loaded forensic data source with multi-event incident.',
'Timeline analysis correlates file MACB timestamps, web visits, logons, and USB attachments into an unbroken chronological sequence.',
'1. Click Timeline icon in top toolbar.\n2. Select "Details" mode.\n3. Set time filter to incident date (e.g. 15-August-2026).\n4. Trace events sequentially: User Login &rarr; Browser Search &rarr; File Download &rarr; File Execution &rarr; File Deletion.\n5. Document the 5-event sequence in chronological order.',
'A graphical histogram and granular list of chronological events showing user actions and system changes.',
'Always ensure all timestamps are converted to a single standard timezone (UTC).',
'[{"q": "What is the primary objective of Timeline Analysis in digital forensics?", "a": "To reconstruct the exact chronological sequence of events during an incident by correlating timestamps from file systems, browser history, event logs, and applications."}, {"q": "What is the difference between an Observation and a Conclusion?", "a": "An Observation is an objective technical fact (e.g., File X deleted at 09:25 UTC); a Conclusion is a reasoned final finding supported by multiple correlated observations."}, {"q": "Why is timezone standardization essential in timeline reconstruction?", "a": "Because evidence may be collected from servers and endpoints operating in different local time zones; converting everything to UTC prevents sequencing errors."}]',
9, 1),

(10, 10, 'Preparing a Comprehensive Digital Forensics Investigation Report', 'practical-10-forensic-reporting',
'To generate, review, and compile an official, professional digital forensics practical report using Autopsy and the lab reporting generator.',
'Students will be able to: (1) Use Autopsy Report Generator to create HTML/Excel reports, (2) Complete an Evidence Table with hashes and timestamps, (3) Write objective findings and limitations, (4) Produce an academic practical report.',
'Completion of Practicals 1 through 9.',
'Autopsy 4.3.0, Lab Report Generator',
'Completed case investigation data.',
'A forensic report is the official legal document summarizing evidence, methodology, verified hashes, detailed findings, and objective conclusions.',
'1. In Autopsy, click "Generate Report".\n2. Select "HTML Report" &rarr; include Web Artifacts, Deleted Files, and Tagged Items.\n3. Review generated HTML report in `Reports/`.\n4. Open the BCA Lab Online Worksheet for Practical 10.\n5. Enter Case Name, Evidence Hash, Evidence Table findings, and Conclusion.\n6. Click "Generate Practical Report" and review the printable format.',
'A standardized, professional, printer-friendly Forensic Investigation Practical Report ready for faculty evaluation.',
'Ensure all statements are impartial, objective, and backed by verifiable cryptographic hashes and timestamps.',
'[{"q": "What are the core sections of a standard digital forensics report?", "a": "1. Executive Summary, 2. Case & Investigator Details, 3. Evidence Examined (with hashes), 4. Tools Used, 5. Methodology, 6. Itemized Findings & Timeline, 7. Limitations, 8. Conclusion, 9. Examiner Signature."}, {"q": "Why must evidence hashes be included in the forensic report?", "a": "To prove evidence integrity and demonstrate that the analyzed disk image was identical to the original seized device."}, {"q": "Why is it important to include an \'Investigation Limitations\' section?", "a": "To transparently document technical constraints (such as overwritten sectors, anti-forensics tools, or encrypted volumes) so findings are not misconstrued."}]',
10, 1);

-- ===================================================================
-- SEED QUIZZES AND QUESTIONS
-- ===================================================================

-- Quiz 1: Module 0 Quiz
INSERT INTO `quizzes` (`id`, `title`, `slug`, `module_id`, `session_id`, `quiz_type`, `pass_percentage`, `time_limit_mins`, `is_published`) VALUES
(1, 'Module 0 Quiz — Getting Ready with Autopsy', 'quiz-module-0', 1, NULL, 'module', 60, 10, 1),
(2, 'Module 1 Quiz — Forensic Foundations', 'quiz-module-1', 2, NULL, 'module', 60, 10, 1),
(3, 'Module 2 Quiz — Autopsy Basics & Ingest', 'quiz-module-2', 3, NULL, 'module', 60, 10, 1),
(4, 'Module 3 Quiz — File Systems & Metadata', 'quiz-module-3', 4, NULL, 'module', 60, 10, 1),
(5, 'Module 4 Quiz — Web & Browser Forensics', 'quiz-module-4', 5, NULL, 'module', 60, 10, 1),
(6, 'Module 5 Quiz — Keyword & Regex Search', 'quiz-module-5', 6, NULL, 'module', 60, 10, 1),
(7, 'Module 6 Quiz — Timeline Analysis', 'quiz-module-6', 7, NULL, 'module', 60, 10, 1),
(8, 'Module 7 & 8 Quiz — Investigation & Reporting', 'quiz-module-7-8', 8, NULL, 'module', 60, 10, 1),
(9, 'Comprehensive Final Assessment Exam', 'final-assessment-exam', NULL, NULL, 'final', 60, 25, 1);

-- Questions for Quiz 1 (Module 0)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(1, 1, 'Which software serves as the underlying command-line file system analysis engine for Autopsy?', 'mcq', 'The Sleuth Kit (TSK) is the core underlying library and CLI engine that Autopsy wraps with a graphical user interface.', 2, 1),
(2, 1, 'Which of the following best describes the primary goal of Digital Forensics?', 'mcq', 'Digital Forensics focuses on scientifically identifying, preserving, analyzing, and documenting digital evidence for legal or disciplinary inquiries.', 1, 2),
(3, 1, 'Which tool is more appropriate for capturing and analyzing live network packets in real-time across a switch?', 'mcq', 'Wireshark is designed for real-time network packet capture and protocol analysis, whereas Autopsy analyzes static storage and endpoint artifacts.', 1, 3),
(4, 1, 'True or False: Autopsy requires you to wait until all background Ingest Modules finish completely before you can browse any files in the Tree Viewer.', 'true_false', 'False. Autopsy allows examiners to immediately browse files and directory trees while Ingest Modules run concurrently in the background.', 2, 4),
(5, 1, 'What is the standard architecture required for installing Autopsy 4.3.0 on modern Windows workstations to support large keyword indexing?', 'mcq', 'Autopsy requires a 64-bit architecture and 64-bit Java runtime to allocate sufficient memory for Apache Solr indexing.', 3, 5);

-- Options for Quiz 1
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(1, 'The Sleuth Kit (TSK)', 1),
(1, 'Wireshark Engine', 0),
(1, 'Nmap Scripting Engine', 0),
(1, 'Metasploit Framework', 0),

(2, 'Proactively configuring firewall rules to prevent incoming DDoS attacks', 0),
(2, 'Scientifically preserving, extracting, analyzing, and presenting digital evidence for legal proceedings', 1),
(2, 'Repairing physically damaged hard drive magnetic platters', 0),
(2, 'Writing web applications using PHP and MySQL', 0),

(3, 'Autopsy', 0),
(3, 'Wireshark', 1),
(3, 'phpMyAdmin', 0),
(3, 'Apache HTTP Server', 0),

(4, 'True', 0),
(4, 'False', 1),

(5, '64-bit Windows with 64-bit Java Runtime', 1),
(5, '16-bit MS-DOS subsystem', 0),
(5, '32-bit Java Applet plugin', 0),
(5, 'Node.js standalone server only', 0);

-- Questions for Quiz 2 (Module 1: Foundations)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(6, 2, 'According to RFC 3227 (Order of Volatility), which evidence source should be acquired FIRST during a live incident response?', 'mcq', 'Volatile evidence like CPU registers, cache, and RAM is lost immediately upon power-off and must be captured before non-volatile hard drives.', 4, 1),
(7, 2, 'What happens to the SHA-256 cryptographic hash of a 100GB disk image if a single bit is altered?', 'mcq', 'Due to the avalanche effect in cryptographic hash functions, altering even one bit produces a completely different hash output across all 64 hexadecimal characters.', 6, 2),
(8, 2, 'Why is Chain of Custody documentation legally indispensable in a digital forensic investigation?', 'mcq', 'Chain of Custody proves unbroken custody, control, and integrity, demonstrating to the court that evidence was not tampered with, altered, or substituted.', 5, 3),
(9, 2, 'What is the Golden Rule of digital forensics when handling original suspect storage media?', 'mcq', 'Never perform analysis directly on the original evidence media; always create a bit-stream forensic image, verify hashes, and examine the copy.', 5, 4),
(10, 2, 'Which hash algorithm produces a 256-bit (64 hexadecimal characters) output length?', 'mcq', 'SHA-256 generates a 256-bit hash digest, whereas MD5 generates 128 bits (32 hex) and SHA-1 generates 160 bits (40 hex).', 6, 5);

-- Options for Quiz 2
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(6, 'Volatile RAM and active network connections', 1),
(6, 'Internal magnetic hard disk drives', 0),
(6, 'Archival backup magnetic tapes', 0),
(6, 'Optical DVD-ROM discs', 0),

(7, 'The hash remains unchanged because the file size is the same', 0),
(7, 'The hash value changes completely across all characters due to the avalanche effect', 1),
(7, 'Only the final two characters of the hash change', 0),
(7, 'The hash doubles in character length', 0),

(8, 'It speeds up the CPU processing speed of Autopsy', 0),
(8, 'It establishes that evidence was securely handled, unaltered, and accountable from seizure to court', 1),
(8, 'It allows unauthorized third parties to modify the case records', 0),
(8, 'It replaces the need for computing cryptographic hashes', 0),

(9, 'Boot the suspect operating system directly to test user passwords', 0),
(9, 'Work on a verified bit-stream forensic copy rather than the original evidence', 1),
(9, 'Format the drive to FAT32 before extracting files', 0),
(9, 'Delete unnecessary operating system files to save space', 0),

(10, 'MD5', 0),
(10, 'SHA-1', 0),
(10, 'SHA-256', 1),
(10, 'CRC32', 0);

-- Questions for Quiz 3 (Module 2: Autopsy Basics)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(11, 3, 'Which Ingest Module in Autopsy compares file hashes against databases of known benign and known contraband files?', 'mcq', 'Hash Lookup compares file hashes against sets like the NIST NSRL to ignore benign OS files or flag contraband.', 9, 1),
(12, 3, 'What is the primary difference between a "Disk Image" and a "Logical Files and Folders" data source in Autopsy?', 'mcq', 'A disk image contains all physical sectors including unallocated space and deleted file remnants, whereas logical files only contain active allocated files in the selected folders.', 8, 2),
(13, 3, 'Why should an investigator avoid creating the Autopsy Case directory on the suspect evidence storage drive?', 'mcq', 'Writing case data to the evidence drive violates forensic soundness by modifying the original evidence.', 7, 3),
(14, 3, 'Which Autopsy ingest module is responsible for detecting files that have been renamed to disguise their true file type (e.g. an EXE renamed to JPG)?', 'mcq', 'The Extension Mismatch Detector checks if the file extension corresponds with the MIME type identified by magic bytes.', 9, 4),
(15, 3, 'In single-user Autopsy cases, what database engine stores all extracted artifacts and metadata?', 'mcq', 'Autopsy stores single-user case data in an embedded SQLite database named `autopsy.db`.', 7, 5);

-- Options for Quiz 3
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(11, 'Hash Lookup', 1),
(11, 'Keyword Search', 0),
(11, 'Recent Activity', 0),
(11, 'Embedded File Extractor', 0),

(12, 'A Disk Image includes unallocated space and deleted sectors; Logical Files only include active selected files', 1),
(12, 'Logical files can only be read on Linux systems', 0),
(12, 'Disk images do not support NTFS file systems', 0),
(12, 'There is no technical difference between them', 0),

(13, 'Because the suspect drive would be modified, destroying evidence integrity', 1),
(13, 'Because Autopsy cannot create folders on external drives', 0),
(13, 'Because SQLite databases only work on Drive C:', 0),
(13, 'Because the suspect might remotely delete the case files', 0),

(14, 'Extension Mismatch Detector', 1),
(14, 'File Size Normalizer', 0),
(14, 'Recent Activity Module', 0),
(14, 'Email Parser', 0),

(15, 'SQLite', 1),
(15, 'Oracle Database 19c', 0),
(15, 'MongoDB', 0),
(15, 'Microsoft Access', 0);

-- Questions for Quiz 4 (Module 3: File Systems & Metadata)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(16, 4, 'What does the magic byte sequence "4D 5A" (ASCII "MZ") at offset 0 signify in digital forensics?', 'mcq', '4D 5A (MZ) is the signature for Windows executable binaries (EXE/DLL), named after Mark Zbikowski.', 12, 1),
(17, 4, 'What is the technical definition of "Unallocated Space" in a file system?', 'mcq', 'Unallocated space refers to disk clusters not currently assigned to active files, which may still hold remnants of deleted files until overwritten.', 11, 2),
(18, 4, 'Which NTFS file system structure holds the metadata records for every file and folder on the volume?', 'mcq', 'The Master File Table (`$MFT`) stores attributes, timestamps, and cluster run pointers for all files in NTFS.', 10, 3),
(19, 4, 'True or False: Deleting a file in Windows permanently and immediately zeroes out all bytes on a magnetic hard disk drive.', 'true_false', 'False. Deletion merely marks directory entries as available; the actual data bytes remain in unallocated space until overwritten.', 11, 4),
(20, 4, 'Which timestamp attribute in MACB represents the moment a file was first created on the current volume?', 'mcq', 'B (Born / Created) represents the file creation timestamp.', 10, 5);

-- Options for Quiz 4
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(16, 'Windows Executable file (EXE/DLL)', 1),
(16, 'JPEG Image file', 0),
(16, 'PDF Document', 0),
(16, 'ZIP Compressed Archive', 0),

(17, 'Storage clusters marked available for new data, which may contain deleted data until overwritten', 1),
(17, 'A defective sector that can never be read by any software', 0),
(17, 'The partition table header created by BIOS', 0),
(17, 'RAM memory reserved exclusively for the Windows kernel', 0),

(18, 'Master File Table ($MFT)', 1),
(18, 'File Allocation Table (FAT)', 0),
(18, 'Superblock', 0),
(18, 'Registry SAM Hive', 0),

(19, 'True', 0),
(19, 'False', 1),

(20, 'B (Born / Created)', 1),
(20, 'M (Modified)', 0),
(20, 'A (Accessed)', 0),
(20, 'C (Changed)', 0);

-- Questions for Quiz 5 (Module 4: Web & Browser)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(21, 5, 'Which browser artifact provides direct evidence of files transferred from remote web servers to the local workstation?', 'mcq', 'Web Downloads records URL sources, destination file paths, file sizes, and download timestamps.', 13, 1),
(22, 5, 'How does Autopsy acquire web browser history from an endpoint data source?', 'mcq', 'Autopsy parses the SQLite database files (like Chrome History and Firefox places.sqlite) stored in user profile folders.', 13, 2),
(23, 5, 'True or False: Finding an IP address string inside a downloaded text document proves conclusively that the suspect established a network connection to that IP.', 'true_false', 'False. An IP in text is an observation; it requires correlation with firewall logs, proxy logs, or OS authentication event logs to prove communication.', 15, 3),
(24, 5, 'In URL anatomy, what part follows the "?" character (e.g. `http://example.test/search.php?q=forensics&page=1`)?', 'mcq', 'The Query String carries GET parameters containing user-submitted form data or search terms.', 14, 4),
(25, 5, 'What is the primary difference between network packet analysis (Wireshark) and endpoint forensics (Autopsy)?', 'mcq', 'Wireshark analyzes live packets traveling across network wires; Autopsy analyzes historical static artifacts left on local disks.', 15, 5);

-- Options for Quiz 5
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(21, 'Web Downloads History', 1),
(21, 'Browser Bookmarks', 0),
(21, 'Desktop Wallpaper Settings', 0),
(21, 'Printer Spooler Files', 0),

(22, 'By parsing browser SQLite database files found in user application data directories', 1),
(22, 'By intercepting live HTTP packets with a virtual network card', 0),
(22, 'By contacting the Google and Mozilla web servers over the internet', 0),
(22, 'By running brute-force dictionary attacks against browser passwords', 0),

(23, 'True', 0),
(23, 'False', 1),

(24, 'Query String (GET Parameters)', 1),
(24, 'Root Domain', 0),
(24, 'Subdomain Prefix', 0),
(24, 'MAC Address', 0),

(25, 'Wireshark inspects data in transit; Autopsy inspects data at rest on endpoints', 1),
(25, 'Wireshark recovers deleted hard drive files; Autopsy captures live WiFi packets', 0),
(25, 'There is no difference; they are identical tools', 0),
(25, 'Autopsy only runs on routers; Wireshark only runs on Android phones', 0);

-- Questions for Quiz 6 (Module 5: Keyword & Regex)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(26, 6, 'Which regular expression pattern matches standard email addresses in forensic text searches?', 'mcq', '`[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,6}` matches alphanumeric usernames, the @ symbol, domains, and standard TLDs.', 17, 1),
(27, 6, 'What is the main advantage of indexed keyword searching over sequential raw hex grepping?', 'mcq', 'Indexed search queries return results almost instantaneously across millions of files because words are pre-indexed during ingest.', 16, 2),
(28, 6, 'What is a "False Positive" in regular expression forensic searching?', 'mcq', 'A false positive occurs when a search pattern matches non-relevant or benign data (such as binary compiler bytes resembling a credit card format).', 17, 3),
(29, 6, 'What should an investigator do immediately after discovering a candidate keyword hit in Autopsy?', 'mcq', 'Examine the surrounding text context and file metadata to determine whether the hit is authentic and relevant.', 16, 4),
(30, 6, 'True or False: Autopsy Keyword Search can search text within unallocated space sectors.', 'true_false', 'True. When configured, Solr indexes extracted text strings from both allocated files and unallocated disk clusters.', 16, 5);

-- Options for Quiz 6
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(26, '[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,6}', 1),
(26, '\\d{3}-\\d{2}-\\d{4}', 0),
(26, 'https?://[a-z]+', 0),
(26, '\\b(?:\\d{1,3}\\.){3}\\d{1,3}\\b', 0),

(27, 'Indexed search provides near-instant results by querying a pre-compiled Solr index', 1),
(27, 'Indexed search permanently deletes unnecessary files', 0),
(27, 'Indexed search only searches file extensions', 0),
(27, 'Indexed search bypasses disk encryption automatically', 0),

(28, 'A search hit that matches the regex syntax but is irrelevant or benign in context', 1),
(28, 'A file that was permanently corrupted by a virus', 0),
(28, 'A case where Autopsy fails to launch', 0),
(28, 'A correct identification of a suspect file', 0),

(29, 'Validate the surrounding context in the Content Viewer before recording findings', 1),
(29, 'Immediately report the file as criminal evidence without reading it', 0),
(29, 'Delete the matching file from the suspect drive', 0),
(29, 'Restart the operating system', 0),

(30, 'True', 1),
(30, 'False', 0);

-- Questions for Quiz 7 (Module 6: Timeline Analysis)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(31, 7, 'What is the primary purpose of Timeline Analysis in digital forensics?', 'mcq', 'Timeline analysis reconstructs the chronological progression of events by correlating timestamped artifacts across file systems, browser history, and logs.', 18, 1),
(32, 7, 'Which of the following is an example of an objective Observation (Fact) rather than an Inference?', 'mcq', 'Stating the exact timestamp and file status recorded by the file system is an objective observation; claims of motive or guilt are inferences.', 18, 2),
(33, 7, 'Why is converting all timestamps to UTC standard time essential when correlating multi-device evidence?', 'mcq', 'Standardizing on UTC prevents sequencing errors caused by varying local timezones and daylight saving offsets across different servers and endpoints.', 18, 3),
(34, 7, 'What term describes an attacker intentionally modifying file timestamps to confuse forensic timeline analysis?', 'mcq', 'Timestomping is an anti-forensic technique where file MACB timestamps are deliberately altered.', 18, 4),
(35, 7, 'Which Autopsy view provides both a graphical histogram and an event list for chronological analysis?', 'mcq', 'The Timeline tool in Autopsy provides Counts mode (histogram) and Details mode (event list).', 18, 5);

-- Options for Quiz 7
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(31, 'To establish the chronological sequence of user actions and system events during an incident', 1),
(31, 'To measure how many hours the examiner spent working on the case', 0),
(31, 'To accelerate the download speed of network files', 0),
(31, 'To format the disk partition table', 0),

(32, 'File "database.zip" was marked with a deletion flag at 09:25:40 UTC in the MFT', 1),
(32, 'The user maliciously destroyed company records out of anger', 0),
(32, 'The suspect is guilty of cyber espionage', 0),
(32, 'The computer was hacked by an international syndicate', 0),

(33, 'It standardizes events across different time zones to prevent chronological errors', 1),
(33, 'It encrypts all timestamps to prevent unauthorized viewing', 0),
(33, 'It is required by the Windows operating system license', 0),
(33, 'It reduces the size of the forensic image on disk', 0),

(34, 'Timestomping', 1),
(34, 'Disk Carving', 0),
(34, 'Packet Sniffing', 0),
(34, 'Memory Dumping', 0),

(35, 'Timeline Viewer', 1),
(35, 'Hex Editor', 0),
(35, 'File Type Normalizer', 0),
(35, 'NSRL Lookup Engine', 0);

-- Questions for Quiz 8 (Module 7 & 8: Capstone & Reporting)
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(36, 8, 'Which section of a forensic investigation report provides a high-level, non-technical overview for decision makers?', 'mcq', 'The Executive Summary provides non-technical leadership with an overview of the scope, key findings, and conclusion.', 20, 1),
(37, 8, 'Why must an investigator explicitly state the "Limitations" in their forensic report?', 'mcq', 'Documenting limitations (such as encrypted data or overwritten sectors) maintains scientific integrity and prevents misinterpretation of findings.', 20, 2),
(38, 8, 'In the capstone case "The Suspicious Download", which artifact proves whether a downloaded file reached the local hard drive?', 'mcq', 'Web Downloads records coupled with the MFT file creation entry prove the file was written to disk.', 19, 3),
(39, 8, 'What is the proper professional tone for a digital forensics investigation report?', 'mcq', 'Reports must be objective, factual, impartial, and strictly grounded in verifiable evidence.', 20, 4),
(40, 8, 'True or False: An examiner can legally state that a suspect is guilty of a crime based solely on a single browser history URL.', 'true_false', 'False. Forensic conclusions must be objective, backed by multiple correlated artifacts, and avoid legal determinations of guilt which are reserved for the court.', 20, 5);

-- Options for Quiz 8
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(36, 'Executive Summary', 1),
(36, 'Hex Dump Appendix', 0),
(36, 'Database Schema Index', 0),
(36, 'Compiler Debug Log', 0),

(37, 'To maintain transparency and clearly outline technical boundaries or inaccessible evidence', 1),
(37, 'To apologize for not solving the case quickly', 0),
(37, 'To reduce the billable hours for the investigation', 0),
(37, 'To avoid signing the legal affidavit', 0),

(38, 'Web Downloads table combined with MFT file creation records', 1),
(38, 'Browser Bookmarks folder', 0),
(38, 'Network router exterior serial number', 0),
(38, 'CPU fan speed sensor log', 0),

(39, 'Objective, impartial, precise, and supported by verifiable evidence', 1),
(39, 'Emotional, dramatic, and speculative', 0),
(39, 'Vague and informal like a casual blog post', 0),
(39, 'Aggressive and accusatory toward the suspect', 0),

(40, 'True', 0),
(40, 'False', 1);

-- Questions for Quiz 9 (Final Assessment Exam - 20 Comprehensive Questions)
-- We insert 20 high-yield questions for the capstone final exam
INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `explanation`, `revision_session_id`, `sort_order`) VALUES
(41, 9, 'Which RFC establishes the official Order of Volatility for digital evidence acquisition?', 'mcq', 'RFC 3227 defines the order of volatility from registers and RAM down to disk and archival media.', 4, 1),
(42, 9, 'What is the primary purpose of computing a cryptographic hash of a seized hard drive during acquisition?', 'mcq', 'To mathematically verify data integrity and prove the evidence was not altered during analysis.', 6, 2),
(43, 9, 'Which file signature (magic bytes) indicates a standard PDF document?', 'mcq', '`25 50 44 46` corresponds to ASCII `%PDF`.', 12, 3),
(44, 9, 'What happens in NTFS when a user deletes a file without emptying the recycle bin or wiping?', 'mcq', 'The MFT record in-use flag is toggled to 0 and clusters are marked unallocated, but file contents remain until overwritten.', 11, 4),
(45, 9, 'Which tool should be used to inspect network packets in transit across an Ethernet interface?', 'mcq', 'Wireshark is the standard tool for capturing and analyzing packet traffic in transit.', 1, 5),
(46, 9, 'In Autopsy, what role does Apache Solr fulfill?', 'mcq', 'Apache Solr powers the high-speed indexed Keyword Search engine.', 2, 6),
(47, 9, 'Which of the following represents volatile memory?', 'mcq', 'System RAM and CPU cache lose all data when power is removed.', 4, 7),
(48, 9, 'If an image has a hash mismatch between acquisition and post-investigation, what does it signify?', 'mcq', 'A hash mismatch proves the evidence was modified, compromising forensic integrity and legal admissibility.', 6, 8),
(49, 9, 'What artifact stores the history of websites visited in Google Chrome?', 'mcq', 'Chrome stores web browsing history in an SQLite database file named `History`.', 13, 9),
(50, 9, 'Which regex pattern correctly matches IPv4 addresses in forensic text analysis?', 'mcq', '`\\b(?:\\d{1,3}\\.){3}\\d{1,3}\\b` matches 4 sets of 1 to 3 digits separated by dots.', 15, 10),
(51, 9, 'What is the primary function of the Extension Mismatch Ingest Module in Autopsy?', 'mcq', 'It identifies files whose file extension does not match their internal magic byte signature.', 9, 11),
(52, 9, 'Why is Chain of Custody critical when seizing electronic devices from a crime scene?', 'mcq', 'It provides unbroken legal documentation of who handled, transferred, and analyzed evidence.', 5, 12),
(53, 9, 'What does the \'M\' timestamp represent in the MACB timestamp model?', 'mcq', 'Modified represents the last time the file\'s content was altered.', 10, 13),
(54, 9, 'What is the first step when creating a new investigation in Autopsy?', 'mcq', 'Launch Autopsy and create a New Case specifying case name, directory, and examiner details.', 7, 14),
(55, 9, 'Which of the following is an objective observation rather than an inference?', 'mcq', 'Stating that a file named `payload.exe` exists in `C:\\Temp` with SHA-256 hash `X` is an objective fact.', 18, 15),
(56, 9, 'Can deleted files always be recovered from unallocated space?', 'mcq', 'No; if new data is written to those clusters or TRIM is executed on SSDs, deleted data becomes unrecoverable.', 11, 16),
(57, 9, 'What information does the Mark of the Web (Zone.Identifier ADS) provide in Windows?', 'mcq', 'It records that a file was downloaded from the Internet Zone (ZoneId=3).', 10, 17),
(58, 9, 'Which Autopsy tool allows investigators to view chronological histograms and event sequences?', 'mcq', 'The Timeline tool displays chronological counts and granular event lists.', 18, 18),
(59, 9, 'Why should an investigator avoid running active offensive exploit scripts during a forensic analysis?', 'mcq', 'Forensic investigations must be non-destructive, ethical, and preserve evidence integrity without causing damage.', 17, 19),
(60, 9, 'What is the final deliverable presented to courts and stakeholders summarizing an investigation?', 'mcq', 'The Formal Forensic Investigation Report.', 20, 20);

-- Options for Final Exam
INSERT INTO `quiz_options` (`question_id`, `option_text`, `is_correct`) VALUES
(41, 'RFC 3227', 1), (41, 'RFC 1918', 0), (41, 'RFC 2616', 0), (41, 'RFC 791', 0),
(42, 'To mathematically prove evidence integrity and detect any alteration', 1), (42, 'To compress the image file size by 50%', 0), (42, 'To decrypt password-protected folders', 0), (42, 'To install device drivers', 0),
(43, '25 50 44 46 (%PDF)', 1), (43, 'FF D8 FF E0 (JPEG)', 0), (43, '4D 5A (MZ/EXE)', 0), (43, '50 4B 03 04 (ZIP)', 0),
(44, 'The MFT record in-use flag is toggled to 0 and clusters are marked unallocated', 1), (44, 'The physical disk sectors are magnetically erased with zeroes', 0), (44, 'The hard drive partition is formatted automatically', 0), (44, 'The file is uploaded to the cloud backup', 0),
(45, 'Wireshark', 1), (45, 'Autopsy', 0), (45, 'FTK Imager', 0), (45, 'Notepad++', 0),
(46, 'It powers the indexed text Keyword Search engine', 1), (46, 'It renders 3D graphics for game files', 0), (46, 'It manages user login authentication', 0), (46, 'It converts raw disks to virtual machines', 0),
(47, 'System RAM and CPU Cache', 1), (47, 'SATA Hard Disk Drive', 0), (47, 'USB Flash Drive', 0), (47, 'Blu-ray Disc', 0),
(48, 'The evidence was altered, compromising integrity and admissibility', 1), (48, 'The disk speed increased', 0), (48, 'The analysis was successful and verified', 0), (48, 'The computer clock was synchronized', 0),
(49, 'History (SQLite Database)', 1), (49, 'bookmarks.html', 0), (49, 'config.sys', 0), (49, 'boot.ini', 0),
(50, '\\b(?:\\d{1,3}\\.){3}\\d{1,3}\\b', 1), (50, '[A-Z]{3}-[0-9]{3}', 0), (50, '\\$[0-9]+\\.[0-9]{2}', 0), (50, 'https?://.*', 0),
(51, 'Detects files whose extension does not match their binary magic bytes signature', 1), (51, 'Automatically deletes mismatching files', 0), (51, 'Translates files between French and English', 0), (51, 'Increases network bandwidth', 0),
(52, 'It legally documents who possessed, handled, and analyzed evidence at every stage', 1), (52, 'It allows police to bypass warrant requirements', 0), (52, 'It unlocks encrypted BIOS passwords', 0), (52, 'It replaces the need for forensic software', 0),
(53, 'Modified (time content was last changed)', 1), (53, 'Manufactured date of hard drive', 0), (53, 'Moved to new folder', 0), (53, 'Master boot record updated', 0),
(54, 'Select "New Case" and configure case name, directory, and investigator info', 1), (54, 'Format the workstation drive C:', 0), (54, 'Send an email to the suspect', 0), (54, 'Install Apache web server', 0),
(55, 'File "sample.exe" is located in C:\\Temp with SHA-256 hash e3b0c44...', 1), (55, 'The user is definitely guilty of criminal espionage', 0), (55, 'The suspect intended to damage company servers', 0), (55, 'The suspect is lying about his whereabouts', 0),
(56, 'No, deleted files may be partially or completely overwritten by new data', 1), (56, 'Yes, deleted files are 100% permanently recoverable at all times', 0), (56, 'Only on Linux systems, never on Windows', 0), (56, 'Only if the file is smaller than 1 kilobyte', 0),
(57, 'It identifies that the file was downloaded from an external Internet zone', 1), (57, 'It contains the suspect\'s credit card PIN', 0), (57, 'It records the temperature of the hard drive', 0), (57, 'It disables Windows Defender antivirus', 0),
(58, 'Timeline Tool', 1), (58, 'Hex Viewer', 0), (58, 'Registry SAM Parser', 0), (58, 'Ingest Configuration', 0),
(59, 'Forensics must be non-destructive, lawful, and maintain evidence integrity', 1), (59, 'Exploit tools cost too much money', 0), (59, 'Windows cannot run python scripts', 0), (59, 'Exploits are only for network engineers', 0),
(60, 'Forensic Investigation Report', 1), (60, 'Raw MySQL database dump', 0), (60, 'Network cable schematic', 0), (60, 'Operating system license key', 0);

-- ===================================================================
-- SEED GLOSSARY (25+ TERMS)
-- ===================================================================
INSERT INTO `glossary` (`term`, `category`, `short_definition`, `detailed_explanation`, `related_module_id`) VALUES
('Artifact', 'Forensics', 'An item, remnant, or digital trace left on an electronic device resulting from user activity or OS operations.', 'In digital forensics, an artifact refers to any identifiable piece of data created by an operating system, software application, or user interaction (e.g. browser history records, registry entries, prefetch files, LNK shortcuts, and event logs). Artifacts provide evidence of historical actions.', 1),
('Autopsy', 'Tools', 'An open-source digital forensics platform and graphical interface for The Sleuth Kit.', 'Autopsy is a GUI-based forensic analysis framework used by law enforcement and corporate examiners. It automates data source ingest, artifact extraction, keyword indexing (Solr), timeline analysis, and reporting.', 1),
('Bit-stream Image', 'Acquisition', 'An exact, sector-by-sector physical copy of a storage device including all allocated and unallocated clusters.', 'Unlike a standard logical file copy which only copies active files, a bit-stream image (forensic image) clones every raw block on the storage media, capturing hidden partitions, slack space, and deleted file remnants.', 2),
('Case', 'Autopsy', 'A structured project repository in Autopsy containing extracted artifacts, databases, and examiner notes.', 'An Autopsy case holds all analysis artifacts, an SQLite database (`autopsy.db`), and Solr keyword search index cores for an investigation. It organizes data sources without altering the original evidence files.', 3),
('Chain of Custody', 'Legal / Ethics', 'A chronological written record documenting the seizure, custody, control, transfer, and analysis of evidence.', 'Chain of Custody (CoC) proves to a court of law that evidence was accounted for at every second, protected against tampering or unauthorized access, and maintained in a verifiable state from crime scene to courtroom.', 2),
('Data Source', 'Autopsy', 'The evidence container added to an Autopsy case for analysis (e.g. disk image, local disk, logical folder).', 'Data sources can be raw disk images (`.dd`, `.raw`), expert witness images (`.e01`), virtual machine disks (`.vmdk`), or logical folder extractions. Autopsy parses partitions and file systems within the data source.', 3),
('Digital Evidence', 'Forensics', 'Any probative information stored or transmitted in binary format that may be used in an investigation.', 'Digital evidence includes files, emails, chat messages, database records, network packet captures, memory dumps, and digital photos stored on computers, smartphones, cloud servers, or embedded IoT devices.', 2),
('Disk Carving', 'Forensics', 'The technique of extracting files from raw unallocated disk sectors based on file headers and footers without file system tables.', 'When file system directory structures or MFT entries are destroyed, file carving algorithms scan unallocated space for known magic bytes (like `FF D8 FF` for JPEG) and reconstruct the file until its end-of-file footer is reached.', 4),
('Disk Image', 'Acquisition', 'A single file or split files containing a complete bit-by-bit replica of a physical storage drive.', 'Standard formats include Raw/DD (`.raw`, `.dd`), Expert Witness Format (`.e01`), and Advanced Forensic Format (`.aff`). Forensic disk images preserve data integrity for offline analysis.', 3),
('Extension Mismatch', 'File Systems', 'A condition where a file\'s extension does not correspond to its internal binary file signature.', 'Occurs when a user or malware renames a file (e.g., changing `malware.exe` to `photo.jpg`) to bypass security filters or mislead human examiners. Autopsy detects mismatches during ingest.', 4),
('File Signature', 'File Systems', 'A unique sequence of magic bytes at the beginning of a file that identifies its true format.', 'Operating systems use extensions, but forensic tools use file signatures (Magic Bytes). For example, PDF files start with `%PDF` (`25 50 44 46`), and ZIP archives start with `PK..` (`50 4B 03 04`).', 4),
('Forensic Soundness', 'Legal / Ethics', 'The legal and scientific standard requiring that evidence collection and analysis do not alter the evidence.', 'Forensic soundness ensures that digital evidence remains authentic, verifiable via cryptographic hashes, and compliant with legal rules of evidence.', 2),
('Hash Function', 'Integrity', 'A deterministic mathematical algorithm that transforms arbitrary data into a fixed-length hexadecimal digest.', 'Common forensic hash algorithms include MD5 (128-bit), SHA-1 (160-bit), and SHA-256 (256-bit). If even a single bit in the evidence changes, the resulting hash changes completely (avalanche effect).', 2),
('Ingest Module', 'Autopsy', 'An automated background processing plugin in Autopsy that analyzes data sources for specific artifacts.', 'Examples include Recent Activity (browsers/OS), Hash Lookup (NSRL/contraband), File Type Identification (magic bytes), Keyword Search (Solr indexing), and Embedded File Extractor.', 3),
('IP Address', 'Networking', 'A numerical label assigned to devices connected to a computer network using the Internet Protocol.', 'In endpoint forensics, IP address strings appear in log files, registry hives, browser cache, and email headers, providing indicators of remote servers or local network interfaces involved in an incident.', 5),
('Keyword Search', 'Analysis', 'A forensic technique to search for specific strings, names, or regex patterns across all disk sectors.', 'Autopsy uses Apache Solr to index extracted text from documents, emails, metadata, and unallocated clusters, allowing instant indexed queries during investigation.', 6),
('MACB Timestamps', 'File Systems', 'The four core metadata timestamps: Modified, Accessed, Changed, and Born/Created.', 'In NTFS, Modified is when content changed; Accessed is when the file was read; Changed is when MFT metadata updated; Born is when the file was created on that volume.', 4),
('Master File Table (MFT)', 'File Systems', 'A specialized database file in NTFS that stores metadata records for all files and folders.', 'The `$MFT` contains attributes like `$STANDARD_INFORMATION` (MACB times, permissions) and `$DATA` (pointers to cluster runs or resident file data).', 4),
('Metadata', 'File Systems', 'Data that provides information about other data (e.g., file size, author, timestamps, permissions).', 'File system metadata is stored in structures like the MFT or Inode table, providing critical evidence of file history even if the content itself has been deleted.', 4),
('Order of Volatility', 'Acquisition', 'The sequence in which digital evidence should be collected based on how quickly it disappears.', 'Defined in RFC 3227: Registers/Cache &rarr; RAM/Active Network Connections &rarr; Temporary/Swap Files &rarr; Hard Disks &rarr; Network Logs &rarr; Archival Media.', 2),
('Regular Expression (Regex)', 'Analysis', 'A specialized syntax pattern used to match character combinations in forensic text searches.', 'Regex allows examiners to search for structured data whose exact values are unknown, such as email addresses, credit cards, IP addresses, and phone numbers.', 6),
('Slack Space', 'File Systems', 'The unused space between the end of a file and the end of the last allocated cluster.', 'If a 1,000-byte file is stored in a 4,096-byte cluster, the remaining 3,096 bytes are file slack space, which may contain leftover data from previously deleted files.', 4),
('The Sleuth Kit (TSK)', 'Tools', 'A collection of open-source C/C++ command-line digital forensic tools and library.', 'TSK provides file system and volume analysis algorithms (fls, ils, blkls, mactime) that form the foundational core under Autopsy\'s graphical user interface.', 1),
('Timeline Analysis', 'Analysis', 'The synthesis of timestamped events from multiple sources into a unified chronological sequence.', 'Timeline analysis helps investigators understand the exact order of events (e.g. login &rarr; browse URL &rarr; download payload &rarr; execute binary &rarr; delete file), exposing cause and effect.', 7),
('Unallocated Space', 'File Systems', 'Sectors on a storage drive that the file system marks as available for writing new data.', 'Unallocated space contains deleted file data and fragments until overwritten by new files. Forensic tools carve and index text in unallocated space to recover evidence.', 4),
('Volatile Evidence', 'Acquisition', 'Digital information that is lost when the computer loses electrical power (e.g. RAM, active connections).', 'Volatile evidence must be captured using live triage tools before shutting down a computer; otherwise, running processes, encryption keys, and active network connections are destroyed.', 2),
('Wireshark', 'Networking', 'A network packet sniffer and protocol analyzer for live and recorded network traffic.', 'Wireshark captures data packets in transit across network interfaces, contrasting with Autopsy which examines static storage artifacts at rest on endpoint disks.', 1),
('Write-Blocker', 'Hardware / Acquisition', 'A hardware or software tool that intercepts and prevents write commands to evidence media.', 'Hardware write-blockers connect between the evidence drive and the forensic workstation, guaranteeing that read operations cannot modify a single byte of the original evidence.', 2);
