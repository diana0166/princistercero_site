DYNAMIC PORTFOLIO WEBSITE — FINAL PROJECT
================================================

PROJECT CONTENTS
- index.php: Public portfolio website (content loads from MySQL)
- admin/: Login, dashboard, and separate content management modules
- includes/: Database connection and shared security/session helpers
- assets/style.css: Public website styling
- admin/admin_style.css: Responsive dashboard styling
- database.sql: Database schema, sample content, and administrator account

REQUIREMENTS
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.0+ with mysqli and mbstring extensions
- A modern web browser

INSTALLATION (XAMPP)
1. Extract the ZIP file into: C:\xampp\htdocs\FinalProject_BSIT-2D_Tercero
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Select the Import tab, choose database.sql from this folder, and click Import.
   The SQL creates and selects the portfolio_db database.
5. If your MySQL username/password is different from XAMPP defaults, edit
   includes/db.php (DB_HOST, DB_USER, DB_PASS, DB_NAME).
6. Open http://localhost/FinalProject_BSIT-2D_Tercero/
7. Admin login: http://localhost/FinalProject_BSIT-2D_Tercero/admin/login.php

ADMIN CREDENTIALS
Username: admin
Password: Admin@12345

SECURITY NOTES
- The admin password is stored as a password_hash() hash in database.sql.
- Login checks credentials using password_verify().
- Session ID is regenerated after successful login.
- All database writes use MySQLi prepared statements.
- Admin pages check the active session.
- Create/update/delete actions use POST and CSRF tokens.
- Logout destroys the session.

UI/UX UPGRADE (v2)
- Your profile photo is now part of the whole system:
  * Public hero: arch-shaped portrait that reveals with a zoom animation, spinning gold ring,
    floating info chips, and a 3D tilt that follows the mouse.
  * Navbar, contact section, footer and browser tab icon all use your photo.
  * Admin: photo in sidebar, top bar, login screen and dashboard welcome banner.
- Change the photo anytime: Admin > Personal Information > Choose photo (live preview, drag and drop,
  JPG/PNG/WebP up to 4 MB). Files are validated on the server, renamed randomly, and stored in /uploads
  (script execution is blocked there by uploads/.htaccess). Default photo: assets/img/profile.jpg.
- Public site: typing effect built from your own data, skill marquee, animated counters, skill category
  filter, light/dark theme toggle (remembers choice), cursor glow, project card tilt, pulsing "current"
  timeline entry, copy-email button, scroll progress bar, active nav highlight.
- Admin: profile-completeness ring on the dashboard, animated counters, scroll-reveal, live table search,
  custom delete dialog, dismissible alerts, responsive tables (stacked cards on mobile).
- Accessibility: visible keyboard focus, prefers-reduced-motion respected, responsive down to mobile.
- Database: a "photo" column was added to personal_info. If you already imported the old database.sql,
  you do NOT need to re-import: includes/db.php adds the column automatically.
- Requirements unchanged (XAMPP, PHP 8+, mysqli, mbstring). Fonts load from Google Fonts (needs internet).

UPGRADE (v3)
- "Admin" link moved from the footer into the header menu (beside About, Skills, Journey, Projects, Resume, Contact).
- Resume:
  * Admin > Resume (in the sidebar under WORKSPACE): upload a PDF (max 5 MB, validated by file signature).
  * Public site: "Resume" in the header menu and a Resume button in the hero download that PDF.
  * If no PDF is uploaded, resume.php shows a printable resume built from your database content
    (Print / Save as PDF button).
  * A "resume" column is added to personal_info automatically; no re-import needed.
- Background changed to buttery yellow (#FFF3B0) on the public site, admin area and login page.
  Dark mode is still available through the toggle, but the site no longer starts in dark mode automatically.

UPGRADE (v4)
- Resume rebuilt (resume.php): new header with formal photo, Professional Summary, Educational Background,
  Work Experience, Projects, Skills, Training & Certifications, Achievements, References, and a second page
  with pictures of all certificates. Use Print / Save as PDF. All content comes from the admin pages.
- Certifications: new Admin > Certifications page (add/edit/delete, upload a picture). The public site has a
  new Certificates section with a full-size viewer, and the resume lists them too.
- Services: new Admin > Services page and a Services section on the public site.
- Admin redesigned to match the Dashboard mock-up: white sidebar (About, Services, Experiences, Skills, Projects,
  Certifications, Resume, Dashboard, Log out) and a dashboard with colored cards and "Go" buttons.
- About page now also has phone, home address and a reference person (shown on the resume).
- database.sql now contains the content from the new resume. IMPORTANT: importing it RESETS the database.
  If you do not re-import, the new tables/columns are created automatically, but your old text stays.

UPGRADE (v5)
- Admin and dashboard use the brown/gold design (profile in the sidebar, owner card, colored-top cards).
- Public website shows ONE section at a time: clicking Skills shows only Skills, Certificates only Certificates, etc.
- Certificates are no longer part of the resume; they have their own section (and Admin > Certifications).

UPGRADE (v6)
- About page now has a picture beside the text, a longer description, a "Things I love" hobbies section
  (Watching K-Drama, Dancing, Spending Time with My Loved Ones) and a "My moments" photo gallery
  (9 pictures, click to enlarge, previous/next arrows and keyboard arrows).
- Admin > Hobbies and Admin > Gallery: add, edit, delete, upload pictures and set their order.
  The FIRST picture in the gallery order is the one shown beside the About text.
- New tables (hobbies, gallery) are created automatically; the old short About text is replaced by the new one
  automatically if you never edited it. Re-importing database.sql is optional (it resets everything).
- Bundled pictures are in assets/gallery/.

UPGRADE (v7)
- Admin > Projects: new "Project file" upload (PDF, ZIP, RAR, 7Z, Word, PowerPoint, Excel, TXT or image, up to 10 MB).
  The file can be replaced or removed when editing. The public Projects section shows a "Download file" link.
- Two columns (project_file, project_file_name) are added to the projects table automatically; no re-import needed.
- If a big upload fails on XAMPP, raise upload_max_filesize and post_max_size in php.ini.

CUSTOMIZATION
- Sign in to the admin dashboard.
- Update Personal Information, Skills, Experience/Education, and Projects.
- The public portfolio reflects database changes immediately.
- Replace hello@example.com with your actual contact email in Personal Information.

IMPORTANT
This is a starter final-project implementation based on the supplied 3-page project
instructions. Review the sample profile text, email, dates, and project descriptions
and replace them with your own accurate information before submission.
