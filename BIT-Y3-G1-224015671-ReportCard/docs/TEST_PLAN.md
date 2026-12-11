# Test Plan and Test Results

**Project:** BIT-Y3-G1-224015671-ReportCard  
**Tested on:** 11 December 2026, PHP 8.3 and MariaDB (XAMPP-compatible), Chromium browser  
**Method:** TC01 to TC26 were run against the running site with HTTP requests (clean import of `schema.sql` + `seed.sql` before each full run, run twice). TC27 to TC31 were run in a real browser and have screenshots in `docs/evidence/`.

To repeat any test by hand: import `schema.sql` and `seed.sql`, open the site, and follow the steps column. Test accounts are in the README.

| ID | Type | Steps | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| TC01 | Happy | Open Register, enter username `newparent`, email `np@example.com`, password `secret1` twice, submit | Account is created with role parent; password stored as a bcrypt hash | account created, role=parent, password stored as bcrypt hash | PASS |
| TC02 | Failure | Register again with the same username | Error "That username is already taken." | duplicate username rejected | PASS |
| TC03 | Failure | Register with email `bad-email`, password `123`, confirmation `456` | Errors for email, password length and mismatching confirmation; no account created | invalid email, short password and mismatch all rejected by the server | PASS |
| TC04 | Happy | Login as `admin` / `Admin@123` | Redirected to the dashboard, "Welcome, admin" | redirected to dashboard ([screenshot](evidence/02_admin_dashboard.png)) | PASS |
| TC05 | Failure | Login with a wrong password, then with an unknown username | Same generic error "Invalid username or password." and no session | generic error shown, no login | PASS |
| TC06 | Security | POST the login form without the `csrf` field | HTTP 400, request refused | HTTP 400, request refused | PASS |
| TC07 | Happy | Admin > Students > Add: `224015010`, `Test Student`, `BIT Year 3` | Success message, student appears in the list | student created and listed | PASS |
| TC08 | Failure | Add a student with an existing reg. number; then with empty/invalid fields | Errors "already exists" / "required"; nothing saved | duplicate and empty/invalid fields rejected | PASS |
| TC09 | Happy | Edit the new student: change name and class | Changes saved in the database | update saved in database | PASS |
| TC10 | Happy + Failure | Create subject `TST`; create another with code `TST`; edit it; delete it | Create works, duplicate code rejected, edit and delete work | create, duplicate code rejected, update, delete all work | PASS |
| TC11 | Happy | Admin > Users: create teacher, edit username, delete | Teacher created, updated and deleted | teacher account created, edited, deleted | PASS |
| TC12 | Failure | Delete the teacher `Emmanuel` who already entered marks | Refused with a clear message; foreign key protects the data | foreign key protects teacher who entered marks | PASS |
| TC13 | Happy | Teacher enters 85 for a student, subject SEN, Term 1 | Mark saved, grade A calculated automatically | mark 85 saved with grade A ([screenshot](evidence/06_marks_list_crud.png)) | PASS |
| TC14 | Failure | Teacher enters 150, -5, `abc` and an empty value | Each is rejected by the server; nothing saved | 150, -5, abc and empty all rejected, nothing saved | PASS |
| TC15 | Failure | Teacher enters the same student + subject + term again | Rejected: "A mark ... already exists" | duplicate student+subject+term refused | PASS |
| TC16 | Happy | Teacher edits own mark from 85 to 45 | Mark updated and grade recalculated to E | edit 85 -> 45 gives grade E | PASS |
| TC17 | Security | Another teacher opens edit and posts delete for a mark they did not enter | HTTP 403; mark still exists | another teacher gets 403 on edit and delete | PASS |
| TC18 | Happy | Teacher deletes own mark | Mark removed | own mark deleted | PASS |
| TC19 | Happy | Parent `Patrick` opens the report card of Herve TUYIZERE, Term 1 | Name, reg. number, class, 3 subjects, total 225/300, average 75.0%, grade B | name, marks, total 225/300, average 75.0%, grade B shown ([screenshot](evidence/07_parent_report_card.png)) | PASS |
| TC20 | Security | Parent changes the URL to another student (`student=2`) | HTTP 403, report not shown | HTTP 403 for a child that is not theirs ([screenshot](evidence/08_parent_403_other_student.png)) | PASS |
| TC21 | Security | Parent/teacher open admin pages; guest opens the dashboard | 403 for wrong role; guest redirected to login | parent/teacher blocked from admin pages; guest redirected to login | PASS |
| TC22 | Happy + Security | Call `api/students&q=herve` as admin; as parent; as guest | JSON list; parent sees only own child; guest gets 401 | JSON search works; parent sees only own child; guest gets 401 | PASS |
| TC23 | Happy + Failure | Call `api/grade` with 85, 39 and 200 | A, F and {"valid": false} | 85->A, 39->F, 200 invalid | PASS |
| TC24 | Security | Create a student named `<script>alert(1)</script>` | Shown as harmless text (escaped with htmlspecialchars) | script text shown as harmless text | PASS |
| TC25 | Security | Login as `admin' OR '1'='1`; search `' OR '1'='1` and `x'; DROP TABLE users;--` | Treated as plain text; no login; tables intact | injection strings treated as plain text; tables intact | PASS |
| TC26 | Security | Open logout with GET; then logout with POST + token | GET refused (405); POST logs out | GET refused (405), POST logs out | PASS |
| TC27 | Happy (browser) | Login page: click Login with empty fields | JavaScript shows "Username is required." and "Password is required." without sending the form | As expected ([screenshot](evidence/01_login_client_validation.png)) | PASS |
| TC28 | Happy (browser) | Students page: type `herve` in the search box | Table updates through fetch() and the JSON API; "1 student(s) found." | As expected ([screenshot](evidence/03_live_search_json_api.png)) | PASS |
| TC29 | Happy (browser) | Enter mark form: type 85 in Marks | "→ Grade A" appears next to the label (fetch to api/grade) | As expected ([screenshot](evidence/04_grade_preview_fetch.png)) | PASS |
| TC30 | Failure (browser) | Enter mark form: type 150 and submit | JavaScript error "Marks must be a number from 0 to 100." and the form is not sent | As expected ([screenshot](evidence/05_marks_validation_error.png)) | PASS |
| TC31 | Happy (browser) | Open the site at 390 px width and press the menu button | Responsive layout: menu collapses and opens with the button | As expected ([screenshot](evidence/09_mobile_responsive_menu.png)) | PASS |

**Summary:** 31 test cases, 31 passed, 0 failed.

## Evidence screenshots

**Login Client Validation**

![01_login_client_validation](evidence/01_login_client_validation.png)

**Admin Dashboard**

![02_admin_dashboard](evidence/02_admin_dashboard.png)

**Live Search Json Api**

![03_live_search_json_api](evidence/03_live_search_json_api.png)

**Grade Preview Fetch**

![04_grade_preview_fetch](evidence/04_grade_preview_fetch.png)

**Marks Validation Error**

![05_marks_validation_error](evidence/05_marks_validation_error.png)

**Marks List Crud**

![06_marks_list_crud](evidence/06_marks_list_crud.png)

**Parent Report Card**

![07_parent_report_card](evidence/07_parent_report_card.png)

**Parent 403 Other Student**

![08_parent_403_other_student](evidence/08_parent_403_other_student.png)

**Mobile Responsive Menu**

![09_mobile_responsive_menu](evidence/09_mobile_responsive_menu.png)
