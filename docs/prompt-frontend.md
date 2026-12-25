# Full Website Implementation — Portal Politeknik Cipta Teknologi

## Project Identity
- Developer: Gloria Ester Silaban
- NIM: C030325011
- Class: TI-3B
- Project Number: 2
- Institution: Politeknik Cipta Teknologi
- Special Modules: Mitra Industri and Lowongan Magang

## 1. Workspace Instructions

Read and follow:
- AGENTS.md
- docs/PRD.md
- docs/prompt-desain.md
- All exported Google Stitch designs inside design/
- Existing Laravel project files

Laravel is already installed and the local MySQL database is configured.

Do not reinstall Laravel, overwrite the existing .env file, delete existing documentation, or modify original Stitch design files.

Use the exported screen.png and code.html files as the primary visual references.

## 2. Technology Stack

Use:
- Laravel 13.
- Blade Template Engine.
- Tailwind CSS.
- Alpine.js.
- Vite.
- MySQL for local development.
- PostgreSQL compatibility for future Supabase deployment.

Do not introduce React, Vue, or other unnecessary frameworks.

## 3. Design Implementation

Maintain the approved design system:
- Primary: #A6192E.
- Secondary: #590D19.
- Accent: #C8102E.
- Background: #F5F6F8.
- Surface: #FFFFFF.
- Heading font: Plus Jakarta Sans.
- Body font: Inter.

Follow the exported Stitch designs as closely as possible.

Requirements:
- Formal, professional, and elegant academic appearance.
- Responsive desktop layout at 1366px.
- Responsive mobile layout at 360px.
- Reusable Blade layouts and components.
- Consistent navigation and footer.
- Dark maroon administrator sidebar.
- Corporate red primary buttons.
- Lucide-style icons.
- Realistic campus and industrial images.
- No navy blue.
- No horizontal page overflow.
- Bahasa Indonesia for all user-facing content.

Use the same responsive Blade views for desktop and mobile layouts.

## 4. Public Website

Implement all public pages:
- Beranda.
- Profil Institusi.
- Sambutan Direktur.
- Visi dan Misi.
- Program Studi.
- Detail Program Studi.
- Mitra Industri.
- Lowongan Magang.
- Detail Lowongan Magang.
- Berita.
- Detail Berita.
- Pengumuman.
- Fasilitas.
- Kontak.

The homepage must display dynamic database content, including institutional information, study programs, industry partners, recent internship vacancies, news, announcements, and facilities.

Implement functional navigation, search, filtering, pagination, and detail pages where applicable.

## 5. Database Implementation

Create the required migrations, models, relationships, factories, and seeders according to PRD.md.

Required institutional entities include:
- users
- institution_profiles
- director_messages
- vision_missions
- study_programs
- news
- announcements
- facilities
- partners
- internships

Review the existing migrations before creating additional migrations. Avoid duplicate tables.

### Partners Table
Include:
- id
- name
- logo
- industry
- location
- description
- website
- timestamps

### Internships Table
Include:
- id
- partner_id
- title
- description
- requirements
- location
- duration
- deadline
- status
- application_url
- timestamps

Implement a one-to-many relationship:
- Partner has many internships.
- Internship belongs to a partner.

Use database structures and queries compatible with MySQL and PostgreSQL.

Create realistic fictional demonstration data using seeders.

## 6. Industry Partners Module

Implement:
- Public industry partners listing.
- Company search.
- Industry category filtering.
- Company logo display.
- Company name and description.
- Industry category.
- Location.
- Company website link.
- Pagination.

Implement complete administrator CRUD:
- List partners.
- Add partner.
- Edit partner.
- Delete partner.
- Upload and replace company logos.
- Form validation.
- Delete confirmation.
- Success and error notifications.

Prevent accidental deletion of partners that still have related internship vacancies.

## 7. Internship Vacancies Module

Implement:
- Public internship vacancy listing.
- Search functionality.
- Company filter.
- Location filter.
- Status filter.
- Internship detail page.
- Company information.
- Internship requirements.
- Application deadline.
- Application URL.
- Available and closed status badges.
- Related internship vacancies.

Automatically prevent applications through the website interface when vacancies are closed or the deadline has passed.

Implement complete administrator CRUD:
- List internship vacancies.
- Add internship vacancy.
- Edit internship vacancy.
- Delete internship vacancy.
- Select partner company.
- Manage application deadline.
- Manage vacancy status.
- Form validation.
- Delete confirmation.
- Success and error notifications.

## 8. Administrator Authentication

Implement secure administrator authentication using Laravel authentication and sessions.

Requirements:
- Login page.
- Logout functionality.
- Password hashing.
- Session regeneration after login.
- CSRF protection.
- Login validation.
- Administrator authorization middleware.
- Protected administrator routes.
- Redirect unauthenticated users to the login page.

Create a development administrator account using a database seeder.

Use environment variables for administrator credentials. Do not hardcode production passwords or expose secrets.

## 9. Administrator Dashboard

Implement:
- Dashboard statistics.
- Total industry partners.
- Total internship vacancies.
- Total study programs.
- Total news.
- Total announcements.
- Recent internship vacancies.
- Quick action buttons.

Administrator navigation:
- Dashboard.
- Profil Institusi.
- Program Studi.
- Mitra Industri.
- Lowongan Magang.
- Berita.
- Pengumuman.
- Fasilitas.
- Keluar.

Implement content management functionality for institutional profiles, director messages, vision and mission, study programs, news, announcements, and facilities.

## 10. Laravel Architecture

Use:
- Models and Eloquent relationships.
- Controllers.
- Resource controllers where appropriate.
- Form Request validation.
- Named routes.
- Route groups.
- Authentication and authorization middleware.
- Blade layouts.
- Reusable Blade components.
- Laravel pagination.
- Flash messages.
- Laravel Storage for uploaded images.

Organize public and administrator views separately.

Do not place database queries directly inside Blade templates.

## 11. Security and Validation

Implement:
- Server-side input validation.
- CSRF protection.
- Secure password hashing.
- File upload validation.
- Image type and size restrictions.
- Authorization checks.
- Safe external URL validation.
- Protection against SQL injection.
- Escaped user-generated content.
- Secure delete operations.

Never expose database passwords, API keys, or other secrets.

## 12. Responsive and Interactive Features

Use Alpine.js for:
- Mobile navigation.
- Administrator sidebar.
- Dropdown menus.
- Password visibility.
- Delete confirmation dialogs.
- Image previews.
- Interactive notifications.

Use Tailwind CSS for responsive layouts.

Ensure all navigation links, forms, buttons, search fields, and filters work correctly.

## 13. Implementation Workflow

Implement the project in this order:

1. Analyze existing files and requirements.
2. Prepare migrations and models.
3. Create relationships and seeders.
4. Implement authentication and authorization.
5. Implement routes and controllers.
6. Create reusable Blade layouts.
7. Implement public pages.
8. Implement administrator dashboard.
9. Implement all CRUD functionality.
10. Implement responsive design and Alpine.js interactions.
11. Configure image storage.
12. Run migrations and seeders.
13. Build frontend assets.
14. Test the application.
15. Fix discovered errors.

Do not use migrate:fresh, drop databases, or delete existing data without explicit approval.

## 14. Verification

Run appropriate verification commands:
- php artisan migrate:status
- php artisan route:list
- php artisan test
- npm run build

Verify:
- Public pages load correctly.
- Administrator authentication works.
- Unauthorized access is rejected.
- Partner CRUD works.
- Internship CRUD works.
- Search and filters work.
- Image uploads work.
- Database relationships work.
- Desktop and mobile layouts are responsive.

Do not claim that a test passed unless it was actually executed successfully.

## 15. Documentation

Update docs/prompt-log.md with:
- Implementation activities.
- Files created and modified.
- Database tables.
- Routes.
- Implemented features.
- Actual test results.
- Errors encountered.
- Applied fixes.
- Remaining issues.

Create or update README.md with installation instructions, environment configuration, database setup, development commands, and administrator account setup instructions.

Do not include actual passwords or API keys.

## Final Instructions

Implement the actual functional website, not just a static mockup or implementation plan.

Work systematically until the required public and administrator features are implemented.

Preserve the approved Stitch visual design and existing project documentation.

Report the final implementation results in Bahasa Indonesia, including completed features, verification results, and any remaining issues.

Begin implementation now.