# Security Architecture & Policies

## 1. Core Security Controls
The **BCA Digital Forensics Lab** educational platform incorporates modern security best practices:

* **Prepared SQL Statements (PDO)**: 100% of database interactions execute through parameterized PDO prepared queries to eliminate SQL Injection vulnerabilities.
* **XSS Prevention (Output Escaping)**: All dynamic outputs are strictly escaped using `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')` via the global `e()` utility function.
* **CSRF Token Verification**: All state-changing POST requests (logins, registrations, reflections, worksheet submissions, admin edits) mandate cryptographically secure anti-CSRF token verification (`verify_csrf()`).
* **Cryptographic Password Hashing**: Passwords are saved exclusively as one-way secure hashes using PHP's native `password_hash($pass, PASSWORD_DEFAULT)` and verified via `password_verify()`. No plaintext passwords exist in the database.
* **Session Hardening**: Sessions enforce `httponly`, `samesite=Lax`, and undergo session identifier regeneration (`session_regenerate_id(true)`) upon authentication.
* **Role-Based Access Control (RBAC)**: Role guards (`require_login()`, `require_admin()`) restrict faculty administration endpoints.

---

## 2. Digital Forensics Ethics & Legal Boundaries
As an educational platform for undergraduate cyber-security education, the following rules are enforced:

1. **Non-Destructive Methodologies**: Students are instructed to analyze forensic bit-stream copies rather than live original media.
2. **Synthetic Datasets Only**: All practical exercises utilize synthetic, legally authorized training datasets.
3. **No Offensive Exploits**: The curriculum explicitly avoids weaponized exploitation scripts, credential dumping, or anti-forensic evidence destruction.

---

## 3. Reporting Vulnerabilities
If you discover a security flaw or unexpected bug, please report it to the department administrator or faculty lead:

* **Faculty Lead**: Mr. Jasbir Singh, HoD, Computer Science
* **Institution**: Department of Computer Applications
