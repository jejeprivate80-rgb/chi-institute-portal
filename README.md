# بوابة معهد القاهرة العالي — CHI Student Portal

Laravel 10 + MySQL student portal for **معهد القاهرة العالي للهندسة وعلوم الحاسب والإدارة**
(Cairo Higher Institute for Engineering, Computer Science and Management).

Front end: HTML, CSS, JavaScript (Blade templates, no build step). Back end: PHP / Laravel 10. Database: MySQL.

## Live site

- Portal: https://joaidan.byethost31.com/chi
- The older PHP demo stays at https://joaidan.byethost31.com

## What it does

**Departments** — علوم حاسب (4 years), هندسة (5 years, fifth year is the graduation project only), إدارة (4 years).
Five courses per academic year in each department, 61 courses in total, with prerequisites (فشل Web 1 يمنع Web 2).

**Student IDs** — one configurable function, `App\Support\StudentId`, driven by `config/student_id.php`.
Working scheme: `YYYY + DD + NNN` (9 digits), e.g. first Computer Science student `202603001`,
first Engineering student `202604001`, first Business student `202605001`.
`YYYY` follows the academic year (year 1 = 2026, year 2 = 2025, year 3 = 2024, year 4 = 2023, year 5 = 2022).
Switch `scheme` in `config/student_id.php` to `compact` (7 digits) or `block` (department blocks) if the institute changes the rule.

**Roles** — student, doctor, teaching assistant, admin. Everyone has a username.
- Admin: approve nomination cards (بطاقة الترشيح), add/edit/suspend accounts of any role, assign doctors and assistants to courses.
- Doctor: only his own courses; adds students from the institute to his courses; uploads sheet PDFs; grades submissions; takes attendance.
- Assistant: only his own courses; attendance and submissions.
- Student: register courses (max 16 credit hours), prerequisites enforced, passed courses cannot be retaken; sees sheets, uploads PDF solutions; attendance table with PDF export; transcript with GPA.

**New student flow** — applicant submits the nomination card → admin approves → account is created with a generated
username and student ID → the student sets their own password through a one-time setup link.

## Seed data

`php artisan db:seed` creates ~1000 students, 6 doctors (two per department, including
**د. فاروق السيد عبد الرحمن** teaching هندسة البرمجيات CS340), 6 teaching assistants, 2 admins,
61 courses, ~13k enrollments, 61 sheets and attendance records.

## Install

```bash
composer install
cp .env.example .env      # then set DB_* and APP_KEY
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Shared hosting without SSH: upload, then open `/install?token=<INSTALL_TOKEN>` and press the button.
`INSTALL_TOKEN` is read from `.env`.

### Demo password

Every seeded account starts with the password in the `DEMO_PASSWORD` environment variable
(see `.env.example`). It is not stored in the repository. Change it before real use.

Seeded logins:
- admin: `nevine.elsharkawy`
- doctor: `farouk.abdelrahman`
- assistant: `ahmed.sherif`
- student: any seeded student ID, e.g. `s202603001`

## Design

Glassmorphism, Apple-like surfaces, RTL Arabic, self-hosted Tajawal/Almarai fonts.
Custom input dissolve effect, skeleton loaders, reveal-on-scroll animations, morphing dropdown,
error-state shake, cross-document view transitions and link prerendering, persistent top navigation per role.
Attendance and transcript export through a print stylesheet (Save as PDF).
