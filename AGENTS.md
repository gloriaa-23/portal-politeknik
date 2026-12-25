# AGENTS.md

## 1. Project Identity
- Project Name: Portal Politeknik Cipta Teknologi
- Developer: Gloria Ester Silaban
- NIM: C030325011
- Class: TI-3B
- Study Program: D3 Teknik Informatika
- Project Number: 2
- Special Modules: Industry Partners and Internship Vacancies

## 2. Project Objective
Build a formal, professional, responsive, and user-centered polytechnic institution website that provides institutional information, industry partnerships, and internship opportunities.

## 3. Source of Truth
Always read and follow these files before making any changes:
- docs/PRD.md
- docs/prompt-desain.md
- docs/prompt-frontend.md
- design/

The PRD is the primary reference for project requirements. The exported Google Stitch designs are the primary reference for visual implementation.

## 4. Technology Stack
- Laravel 13
- Blade Template Engine
- Tailwind CSS
- Alpine.js
- MySQL for local development
- PostgreSQL Supabase for production
- Vercel for deployment
- Git and GitHub

## 5. Design Guidelines

### Color Palette
- Primary: #A6192E (Corporate Red)
- Secondary: #590D19 (Dark Maroon)
- Accent: #C8102E (Crimson Red)
- Background: #F5F6F8 (Light Gray)
- Surface: #FFFFFF (White)

### Typography
- Heading: Plus Jakarta Sans
- Body: Inter

### Visual Style
- Formal, elegant, and professional academic design.
- Corporate red as the main institutional identity.
- Dark maroon for footer, admin sidebar, and headings.
- White as the dominant page background.
- Light gray for alternative content sections.
- Clean and modern layout.
- Consistent spacing and typography.
- Subtle border radius and shadows.
- Realistic campus and industrial photography.
- Clear visual hierarchy.
- Avoid navy blue, gradients, and excessive animations.
- Use Lucide Icons consistently.
- Use Bahasa Indonesia for all user-facing content.

### Responsive Design
- Desktop viewport: 1366px.
- Mobile viewport: 360px.
- Use responsive grids and layouts.
- Use hamburger navigation on mobile.
- Prevent horizontal overflow.

### Color Palette
- Primary: #A6192E (Corporate Red)
- Secondary: #14283F (Dark Navy)
- Accent: #C8102E (Crimson Red)
- Background: #F5F6F8 (Light Gray)
- Surface: #FFFFFF (White)

### Typography
- Heading: Plus Jakarta Sans
- Body: Inter

### Visual Style
- Formal and professional academic design.
- Clean and modern layout.
- Consistent spacing and typography.
- Subtle border radius and shadows.
- Realistic campus and industrial photography.
- Clear visual hierarchy.
- Avoid gradients and excessive animations.
- Use Lucide Icons consistently.
- Use Bahasa Indonesia for all user-facing content.

### Responsive Design
- Desktop viewport: 1366px.
- Mobile viewport: 360px.
- Use responsive grids and layouts.
- Use hamburger navigation on mobile.
- Prevent horizontal overflow.

## 6. Public Pages
- Beranda
- Profil Institusi
- Program Studi
- Detail Program Studi
- Berita
- Detail Berita
- Pengumuman
- Fasilitas
- Mitra Industri
- Lowongan Magang
- Detail Lowongan Magang
- Kontak

All public pages must be accessible without authentication.

## 7. Special Modules

### Industry Partners
- Display company logos and names.
- Display industry categories and locations.
- Display partnership descriptions.
- Provide company website links.
- Implement search functionality.

### Internship Vacancies
- Display internship titles and company names.
- Display internship locations and durations.
- Display descriptions and requirements.
- Display application deadlines.
- Display vacancy status.
- Implement search and filtering.
- Provide external application links.

## 8. Administrator Features
- Admin login and logout.
- Dashboard with data summaries.
- Manage institution profiles.
- CRUD study programs.
- CRUD news.
- CRUD announcements.
- CRUD facilities.
- CRUD industry partners.
- CRUD internship vacancies.
- Form validation and error messages.
- Delete confirmation dialogs.

## 9. Database Guidelines
- Use Laravel migrations.
- Use Eloquent ORM.
- Define primary keys and foreign keys.
- Use seeders for demonstration data.
- Maintain compatibility with MySQL and PostgreSQL.
- Define a One-to-Many relationship between partners and internships.
- Avoid hardcoded database credentials.

## 10. Coding Guidelines
- Use reusable Blade layouts and components.
- Separate application logic from presentation.
- Use lowercase HTML tags.
- Use clear and descriptive variable names.
- Use consistent naming conventions.
- Avoid unnecessary code duplication.
- Use Tailwind CSS for styling.
- Use Alpine.js for lightweight interactions.
- Keep code readable and easy to explain.
- Do not add unnecessary dependencies.

## 11. Security Rules
- Never upload .env files to GitHub.
- Never expose API keys or passwords.
- Use Laravel authentication and authorization.
- Restrict admin routes to authorized administrators.
- Use CSRF protection.
- Validate all form inputs on the server.
- Hash user passwords.
- Store sensitive configuration in environment variables.

## 12. Development Workflow
1. Read and analyze the PRD.
2. Inspect the existing project workspace.
3. Inspect the exported Google Stitch designs.
4. Identify required pages and components.
5. Plan the implementation.
6. Build reusable layouts and components.
7. Implement public pages.
8. Implement database migrations and models.
9. Implement admin authentication and CRUD.
10. Test all features.
11. Fix discovered errors.
12. Prepare deployment.

## 13. Testing Requirements
- Test all public routes.
- Test admin authentication and authorization.
- Test all CRUD operations.
- Test search and filter functionality.
- Test form validation.
- Test responsive layouts at 360px and 1366px.
- Test MySQL and PostgreSQL compatibility.
- Verify that no sensitive information is committed.

## 14. AI Agent Rules
- Read existing files before modifying them.
- Do not modify unrelated files.
- Do not change the approved design without permission.
- Explain important implementation decisions.
- Report errors and their solutions.
- Do not claim that a feature works without testing it.
- Document actual implementation and testing results.
- Ask for clarification when requirements conflict.
- Help the developer understand the generated code.

## 15. Definition of Done
The project is considered complete when:
- All PRD requirements are implemented.
- Public pages match the approved Stitch designs.
- Industry partners and internship modules work correctly.
- Admin authentication and CRUD work correctly.
- Desktop and mobile layouts are responsive.
- Database connections work locally and online.
- The website is successfully deployed to Vercel.
- Project documentation is complete.