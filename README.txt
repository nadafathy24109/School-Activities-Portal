CAMPUSCONNECT — SCHOOL ACTIVITIES PORTAL
========================================

TECHNOLOGIES
- PHP (PDO)
- MySQL
- HTML5 / CSS3
- Bootstrap 5.3
- Bootstrap Icons

PROJECT SETUP (XAMPP)
1. Copy the folder "G3_Project_School_Activities_Portal" into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import and select:
   database.sql
5. If your MySQL username/password is different, edit config.php.
   Default XAMPP settings are username=root and an empty password.
6. Open:
   http://localhost/G3_Project_School_Activities_Portal/

ADMIN ACCESS
Open the dashboard directly at:
http://localhost/G3_Project_School_Activities_Portal/admin/

No administrator login or logout is used in this classroom version.

IMPORTANT SECURITY NOTE
The admin area is intentionally open without authentication for local classroom demonstration only. Anyone who can access the site can add, edit or delete content. Do not publish this version on a public server.

FEATURES INCLUDED
PUBLIC WEBSITE
- Responsive Bootstrap navigation and footer
- Homepage displays published posts from MySQL
- Activity cards with category, date, title and excerpt
- Activity details page
- At least four categories and four sample posts
- Activities listing with search and category filter
- About page

ADMINISTRATION
- Direct admin dashboard access (no login/logout)
- Dashboard with four statistic cards
- Add, list, edit and delete activities (full CRUD)
- Draft/published status
- Add, list, edit and delete categories (full CRUD)
- Delete confirmation
- Form validation and success/error messages

DATABASE
- categories table
- posts table
- posts.category_id is a foreign key to categories.id

NOTES
- Optional activity image field accepts a public image URL or a path under
  assets/images/. Image upload is not required by the supplied project guide.
- The site uses Bootstrap and Google Fonts CDN links, so an internet
  connection is needed for those external assets. The layout remains usable
  with the local CSS if the CDN is unavailable, but Bootstrap styling/icons
  may not load.
