PHP CRUD APPLICATION - EMPLOYEE MANAGEMENT

Features
- Create employee
- Read/view all employees
- Update employee
- Delete employee
- MySQL database connection using PDO
- Basic input validation and responsive CSS

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8+
- Web browser

INSTALLATION (XAMPP)
1. Extract the php_crud_application folder.
2. Copy it into: C:\xampp\htdocs\
3. Open XAMPP Control Panel and start Apache and MySQL.
4. Open phpMyAdmin: http://localhost/phpmyadmin
5. Select Import, choose database.sql from this project, and click Import.
   Alternatively, open the SQL tab and run the contents of database.sql.
6. Check config/db.php. Default XAMPP settings are:
   username = root
   password = blank
   If your MySQL password is different, update it there.
7. Open this URL:
   http://localhost/php_crud_application/

PROJECT FILES
index.php       - List/read employees
create.php      - Add employee
edit.php        - Update employee
delete.php      - Delete employee
config/db.php   - MySQL connection
database.sql    - Database and table setup
assets/style.css- Page styling

IMPORTANT
This is a beginner learning project. Before using it in production, add authentication,
authorization, CSRF protection, stronger validation, and duplicate-email handling.
