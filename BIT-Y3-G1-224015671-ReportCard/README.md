# BIT-Y3-G1-224015671-ReportCard

**School Report Card System**: teachers enter marks and parents view report cards online.



 Student  Herve TUYIZERE 
 Registration number 224015671 
 Class  BIT Year 3 (Group 1) 
 Stack  Vanilla PHP 7.4+/8 (MVC), MySQL/MariaDB with PDO, HTML5, CSS3, JavaScript (no frameworks) 

## 1. Features

 Role : What they can do 

 **Admin** Full CRUD on **students**, **subjects**, **users** (teachers and parents) and **marks**; link a student to a parent account 
 **Teacher**  Enter marks (grade is calculated automatically), edit/delete **their own** marks, see students and all marks 
 **Parent**  Register an account, see the report card (3 terms, total, average, grade, remark) of **their own children only**, print it 

Other features: live student search and live grade preview (Fetch + JSON API), client-side and server-side validation, responsive layout (phone, tablet, desktop), print-friendly report card, session timeout after 30 minutes.

## 2. Setup (XAMPP)

1. Copy this folder into `htdocs` (Windows: `C:\xampp\htdocs\`, Linux: `/opt/lampp/htdocs/`). The folder name can stay `BIT-Y3-G1-224015671-ReportCard`.
2. Start **Apache** and **MySQL** in XAMPP (Linux: `sudo /opt/lampp/lampp start`).
3. Create the database: open http://localhost/phpmyadmin, go to **Import**, and import
   `database/schema.sql` first, then `database/seed.sql`.
   (Or in a terminal: `mysql -u root < database/schema.sql` then `mysql -u root < database/seed.sql`.)
4. Open **http://localhost/BIT-Y3-G1-224015671-ReportCard/**

### Database credentials (`app/config/config.php`)

 Setting  Value 

 Host  `localhost` 
 Database  `bit_report_card_db` (created by `schema.sql`) 
 User  `root` 
 Password  *(empty, the XAMPP default)* 

If your MySQL has a password, change `DB_PASS` in `app/config/config.php`.
`schema.sql` only touches the database `bit_report_card_db`, so it does not affect your other databases.

### Test accounts (from `seed.sql`)

 Role / Username / Password /

 Admin  `admin` / `Admin@123` 
 Teacher  `Emmanuel` / `Teacher@123` 
 Parent  `Patrick` / `Parent@123` (his child is Herve TUYIZERE, 224015671) 

## 3. Project structure (MVC)

```
index.php                 front controller / router (index.php?r=controller/action)
app/
  config/config.php       database settings
  core/                   Database (PDO), Auth (sessions), Csrf, Validator, Grade, Controller, helpers
  models/                 UserModel, StudentModel, SubjectModel, MarkModel   (all SQL, prepared statements)
  controllers/            Auth, Dashboard, Student, Subject, User, Mark, Report, Api
  views/                  layout (header/footer), auth, dashboard, students, subjects, users, marks, report, errors
public/
  css/style.css           responsive CSS3 (flexbox, grid, media queries)
  js/app.js               menu toggle, delete confirmation
  js/validate.js          client-side form validation
  js/live-search.js       live search with fetch() and the JSON API
  js/grade-preview.js     live grade preview with fetch()
database/schema.sql       tables, keys, constraints
database/seed.sql         sample data
docs/TEST_PLAN.md         31 test cases with results
docs/evidence/            screenshots
```

How a request flows: `index.php` reads `?r=students/edit` > creates `StudentController` > calls `edit()` > the controller asks the **model** (`StudentModel`) for data > passes it to a **view** (`views/students/form.php`) inside the common header and footer.
`app/` and `database/` have an `.htaccess` that blocks direct access from the browser.

## 4. Database design

```mermaid
erDiagram
    users ||--o{ students : "parent_id (optional)"
    users ||--o{ marks : "teacher_id"
    students ||--o{ marks : "student_id"
    subjects ||--o{ marks : "subject_id"
    users { int user_id PK
            varchar username UK
            varchar email UK
            varchar password_hash
            enum role }
    students { int student_id PK
               varchar reg_number UK
               varchar full_name
               varchar class_name
               int parent_id FK }
    subjects { int subject_id PK
               varchar name
               varchar code UK }
    marks { int mark_id PK
            int student_id FK
            int subject_id FK
            enum term
            decimal marks_obtained
            char grade
            int teacher_id FK }
```

- **4 entities** with primary keys and foreign keys. `marks` has a unique key on (student, subject, term), so a student cannot have two marks for the same subject in the same term.
- **Delete rules:** deleting a student or subject deletes its marks (`CASCADE`); a teacher who entered marks cannot be deleted (`RESTRICT`); deleting a parent account only unlinks the student (`SET NULL`).
- **3NF:** every table has a single-column primary key, columns are atomic, and names of students, subjects and teachers are stored once and reached through foreign keys. `grade` is derived from `marks_obtained`; it is kept because the project specification lists it, and it is always produced by one function (`Grade::fromMarks()`).
- **Addition to the base specification:** `students.parent_id` (optional foreign key to `users`) links a student to a parent account, so a parent can only see their own child.

## 5. Routes

All routes are `index.php?r=<route>`. Data-changing routes accept **POST only** with a CSRF token.

| Route | Method | Who | Purpose |
|---|---|---|---|
| `auth/login`, `auth/register` | GET, POST | guest | Login, parent registration |
| `auth/logout` | POST | logged in | Logout |
| `dashboard/index` | GET | all | Dashboard with counts |
| `students/index` | GET | admin, teacher | List and search students |
| `students/create`, `students/store` | GET, POST | admin | Add student |
| `students/edit`, `students/update` | GET, POST | admin | Edit student |
| `students/delete` | POST | admin | Delete student |
| `subjects/index`, `create`, `store`, `edit`, `update`, `delete` | GET/POST | admin | Subject CRUD |
| `users/index`, `create`, `store`, `edit`, `update`, `delete` | GET/POST | admin | User CRUD (teachers, parents) |
| `marks/index` | GET | admin, teacher | List and filter marks |
| `marks/create`, `marks/store` | GET, POST | admin, teacher | Enter a mark |
| `marks/edit`, `marks/update`, `marks/delete` | GET/POST | admin, teacher (own marks) | Change a mark |
| `report/index` | GET | all (parent: own children only) | Report card (`student`, `term`) |
| `api/students` | GET | logged in | JSON live search |
| `api/grade` | GET | logged in | JSON grade preview |

### JSON API

```
GET index.php?r=api/students&q=herve
{"count":1,"students":[{"student_id":1,"reg_number":"224015671","full_name":"Herve TUYIZERE","class_name":"BIT Year 3","parent_name":"Patrick"}]}

GET index.php?r=api/grade&marks=85
{"valid":true,"marks":85,"grade":"A"}
```
A parent only receives their own children. Without a session the API returns HTTP 401.

## 6. Security

| Risk | Protection |
|---|---|
| XSS | Every output goes through `htmlspecialchars()` (helper `e()`); JavaScript uses `textContent` |
| CSRF | Random token in the session, hidden field in every form, checked on every POST (`Csrf::verify()`) |
| SQL injection | PDO real prepared statements everywhere (`ATTR_EMULATE_PREPARES = false`); column names are whitelisted |
| Passwords | `password_hash()` and `password_verify()` |
| Sessions | `session_regenerate_id()` at login and logout, HttpOnly + SameSite cookie, 30-minute inactivity timeout |
| Validation | Server-side checks in `Validator` for every form (client-side JavaScript only adds faster feedback) |
| Access control | Role checks on every controller action; teachers change only their own marks; parents see only their own children |
| Error handling | Database errors are written to the server log, users see a generic page |

## 7. Testing

`docs/TEST_PLAN.md` lists **31 test cases** (happy paths, failure paths and security tests) with steps, expected and actual results, and screenshots. All 31 passed on the test date.

![Parent report card](docs/evidence/07_parent_report_card.png)
![Live search](docs/evidence/03_live_search_json_api.png)

## 8. Rubric checklist

 Criterion / Where 

 Database design (4 entities, PK/FK, 3NF) | `database/schema.sql`, section 4 
 PHP server-side logic + prepared statements | `app/models`, `app/controllers` 
 Front-end (HTML/CSS/JS, responsive, validation) | `app/views`, `public/css`, `public/js` 
 Async feature (Fetch/JSON API) | `ApiController`, `live-search.js`, `grade-preview.js` 
 Security (XSS, CSRF, validation, session) | section 6 
 CRUD for all 4 entities | users, students, subjects, marks: create, read, update, delete (admin) 
 Documentation, GitHub, demo, tests | this README, `docs/TEST_PLAN.md`, repository, demo video 

## 9. Limitations and future work

Class rankings, teacher comments, assigning teachers to the subjects and classes they teach, pagination for long lists, and sending report cards by email.

## 10. Submit to GitHub

```bash
cd BIT-Y3-G1-224015671-ReportCard
git init
git add .
git commit -m "School Report Card System"
git branch -M main
git remote add origin https://github.com/<your-username>/BIT-Y3-G1-224015671-ReportCard.git
git push -u origin main
```
Then on GitHub: **Settings > Collaborators > Add people > `bemmy2005`**. Submit the repository URL and the summary (`docs/LMS_SUMMARY.md`) on the LMS.
