NAYEM RESTAURANT PROJECT — MVC INTEGRATED BUILD
================================================

PROJECT ROOT
------------
Extract the project folder inside C:\xampp\htdocs\. You may name the folder orm or keep it inside another folder (for example C:\xampp\htdocs\p2\orm). The session cookie and login redirects detect the project subfolder automatically.

The original group database connection file is preserved at:
Model/Database.php
The original group database SQL is preserved at:
restaurant_management.sql

The rest of the previous group demo UI files were not carried into this Nayem-focused integration, as requested. Your Restaurant_Final source files are organized in the group's MVC folder layout.

MVC LAYOUT
----------
Model/       Database.php (group original), nayem_authentication.php,
             nayem_contact.php, nayem_customer.php
Controller/  nayem_validate.php, nayem_loginValidation.php,
             nayem_contactValidation.php, nayem_check_id.php,
             nayem_search.php, nayem_update.php, nayem_delete.php,
             nayem_logout.php
view/        nayem_index.html, nayem_menu.html, nayem_cart.html,
             nayem_contact.php, nayem_contact_login.php,
             nayem_contact_form.php, nayem_register.php,
             nayem_dashboard.php, nayem_update.php, nayem_success.php,
             shared header/footer
assets/      Nayem CSS and JavaScript files
Uploads/     user-uploaded photos

DATABASE SETUP (DO NOT DROP YOUR EXISTING DATABASE)
---------------------------------------------------
1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin
3. Select/create database: restaurant_management
4. Import restaurant_management.sql ONLY if the group's tables have not already been imported.
   Do not import it again if your group tables and data are already present.
5. Select restaurant_management and import nayem_module_tables.sql.
   It creates nayem_people and nayem_contact_messages if missing and seeds/resets
   the local demo admin password to the credential below. It does not drop tables.

LOCAL DEMO ADMIN
----------------
Username: admin
Password: Admin@123
Use this account on the User Manage link or the admin login URL to open the Customer Management dashboard.
New registrations are created with role 'customer'.

RUN
---
Open: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)
Registration: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_register.php
Customer Login: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_contact.php
Admin / User Management Login: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_admin_login.php
Contact form (after login): http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_contact_form.php
Home: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_index.html
Menu: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_menu.html
Cart: http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/)view/nayem_cart.html

IMPORTANT
---------
- Do not open PHP files with file:// or by double-clicking. Use http://localhost/orm/ (or replace /orm/ with your actual folder path, e.g. /p2/orm/).
- The session cookie path is detected automatically, so the project can run from /orm or /p2/orm.
- The module requires PHP mysqli enabled in XAMPP.
- This environment does not have the mysqli PHP extension or your local MySQL server,
  so database runtime tests could not be executed here. All PHP files were lint-checked.
- The group's Model/Database.php and restaurant_management.sql are byte-for-byte preserved.
- Your original database.sql is transformed into the separate add-on schema nayem_module_tables.sql.

GIT BRANCH SUBMISSION
---------------------
git checkout -b nayemur
git status
Stage only your Nayem files and the add-on SQL; do not push to main.
git add auth.php index.php nayem_module_tables.sql README_NAYEM_SETUP.txt Model/nayem_*.php Controller/nayem_*.php view/nayem_* assets/nayem_* Uploads
 git commit -m "Integrate Nayem restaurant module in MVC structure"
git push -u origin nayemur
