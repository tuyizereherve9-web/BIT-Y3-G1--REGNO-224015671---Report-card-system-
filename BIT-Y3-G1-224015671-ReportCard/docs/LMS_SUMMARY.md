# LMS submission summary

**Repository:** https://github.com/<your-username>/BIT-Y3-G1-224015671-ReportCard  (collaborator added: bemmy2005)

**Project:** School Report Card System. Teachers enter students' marks and parents view report cards online.

**Summary (about 120 words):**
The system is written in vanilla PHP with an MVC structure (front controller, controllers, models, views), MySQL with PDO prepared statements, and HTML5, CSS3 and JavaScript without frameworks. The database has four tables (users, students, subjects, marks) with primary and foreign keys in 3NF. There are three roles: the admin has full CRUD on all four entities, teachers enter marks and change their own marks, and parents see the report cards of their own children only. A JSON API (`api/students`, `api/grade`) provides live student search and a live grade preview with fetch(). Security includes htmlspecialchars, CSRF tokens, server-side validation, password_hash/password_verify, and session protection. The repository contains schema.sql, seed.sql, a README, a test plan with 31 passed test cases, and a demo video.
