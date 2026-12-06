Theater Production System
1. Project Overview & Team
Project name: Theater Production System
Course: COSC 459 – Fall 2026
Team members:
Phillip Massey
Anaya Efferson
Project overview
The Theater Production System is a web-based application designed to organize information for theater productions in one place. Theater groups need to keep track of productions, actors, assigned roles, rehearsals, performances, costumes, and ticket sales. Managing this information separately can make it difficult to keep records organized and up to date.
The system is designed to provide a central database and interface for theater staff and actors.
Intended users
Actor: Can view information related to their assigned roles and schedules.
Director: Can oversee productions, roles, and rehearsal/performance planning.
Production Staff: Can manage production details, schedules, and costume information.
Administrator: Can manage user accounts and oversee system information, including productions and ticket sales.
The database defines these four account roles. Role-specific page permissions and complete workflows are still part of the remaining implementation work.
2. Setup & Installation
Required software
Software
Version / configuration
MAMP
MAMP for macOS; the exact installed version should be checked on the computer running the project
PHP
PHP version bundled with the installed MAMP version; verify in MAMP or with php -v
MySQL
MySQL 8.0.16 or later is the target for the supplied SQL script
Web browser
A current browser such as Chrome, Firefox, or Safari
Code editor
Visual Studio Code or another text editor



Place the project files
Start MAMP.
Open the MAMP document root, normally /Applications/MAMP/htdocs/.
Place the project folder inside htdocs. The folder should be named TheaterProductionSystem.
Start the MAMP servers.
Open the site at:
http://localhost:8888/TheaterProductionSystem/
If the folder has a different name or MAMP is configured to use different ports, update the URL and database settings accordingly.
Import the SQL database
Open phpMyAdmin from the MAMP start page.
Select the Import tab.
Choose the project's SQL file: massey_phillip_milestone2_part2.sql.
Run the import and confirm that the theater_production_system database and its eight tables appear.
Important: The supplied SQL script contains DROP DATABASE IF EXISTS theater_production_system; before recreating the database. Importing it will delete and rebuild an existing database with that name, including its current records. Back up any data you need before importing. Do not rerun this setup script against a database containing registrations you want to keep.
Configure the database connection
The PHP connection file is db.php. Configure it to match the local MAMP MySQL settings. The project's previously used local settings are:
<?php
$host = "localhost";
$dbname = "theater_production_system";
$username = "root";
$password = "root";
$port = 8889;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
These are local MAMP example credentials, not production credentials. If the MySQL username or password on the computer is different, update db.php. Keep database credentials out of any public repository.
3. Database Documentation
The database is named theater_production_system and uses InnoDB tables. The design contains eight tables.
Tables, keys, and purpose
Table
Primary key
Foreign keys
Purpose
Production
production_id
None
Stores each theater production's name, description, and poster image path.
UserAccount
user_id
actor_id → Actor.actor_id (nullable)
Stores account names, email, password hash, account role, and creation date. Staff and administrator accounts do not need an actor record.
Actor
actor_id
None
Stores actor contact information and an optional headshot image path.
Role
role_id
production_id → Production.production_id; actor_id → Actor.actor_id
Connects an actor to a role in a production. A production cannot have duplicate role names.
Rehearsal
rehearsal_id
production_id → Production.production_id
Stores rehearsal date, start and end times, and location for a production.
Performance
performance_id
production_id → Production.production_id
Stores scheduled performance dates, times, and locations.
Costume
costume_id
production_id → Production.production_id; (role_id, production_id) → (Role.role_id, Role.production_id)
Stores costume names, descriptions, and image paths for roles in a production.
TicketSale
ticket_sale_id
performance_id → Performance.performance_id
Stores ticket price, quantity sold, and sale date for a performance.

Relationships
One Production can have many Roles, Rehearsals, and Performances.
One Actor can be assigned to multiple Roles.
One Actor can be linked to a UserAccount. The account's actor_id can be empty for non-actor users.
One Role can have costume records associated with it.
One Performance can have multiple TicketSale records.
Each Costume references a role and production. The composite foreign key ensures that the costume's production matches the production of the referenced role.
ER diagram
The following Mermaid ER diagram documents the database relationships. It can be viewed in Markdown tools that support Mermaid diagrams.
How image paths are stored
Image columns store a relative file path as text, not the image itself. The schema includes:
Production.poster_image
Actor.headshot_image
Costume.costume_image
Example values from the SQL sample data include images/posters/raisin_sun.jpg, images/actors/jordan_reed.jpg, and images/costumes/walter_work_suit.jpg.
The corresponding image files must be placed in matching folders under the project directory for those paths to load in the browser. The database script includes example path values; those sample values do not prove that every corresponding image file is included in the project.
4. Features Implemented & Not Implemented
Implemented / tested
The website interface has been created using HTML, CSS, and JavaScript.
The MySQL database has been created with eight related tables.
The PHP database connection has been configured for the local MAMP environment.
The registration form has been connected to PHP and MySQL. When a user registers, their account information is saved in the UserAccount table.
Registration was tested by confirming that newly registered users appear in the database.
The productions.php endpoint has been tested and displays production records from the database.
A PHP route for adding production records has also been developed.
Not yet implemented or not fully verified
Complete login behavior, including checking credentials and maintaining a logged-in session.
Role-based access so each account type sees and uses only the appropriate features.
Complete interface-to-database workflows for actors, roles, rehearsals, performances, costumes, and ticket sales.
Full create, read, update, and delete (CRUD) operations for all system records.
Confirmation that all image files are present and display correctly from their stored relative paths.
Complete end-to-end testing of all user workflows.
User roles
The database's account_role field supports:
Role
Intended responsibility
Current status
Actor
View assigned roles and schedules
Role is defined in the database; complete role-specific access is not finished.
Director
Oversee productions, roles, and schedules
Role is defined in the database; complete role-specific access is not finished.
Production Staff
Manage production details, schedules, and costumes
Role is defined in the database; complete role-specific access is not finished.
Administrator
Manage accounts and oversee productions and ticket sales
Role is defined in the database; complete role-specific access is not finished.

Test login accounts
No working test login credentials have been confirmed for the current website. Registration and database storage have been tested, but the complete login workflow is still being finished. Do not use the sample password-hash values in the SQL seed data as login passwords; they are demonstration values, not confirmed working credentials.
Before final submission, add one verified test account for each role below after login is implemented:
Role
Test email
Test password
Actor
Add a verified account
Add its verified password
Director
Add a verified account
Add its verified password
Production Staff
Add a verified account
Add its verified password
Administrator
Add a verified account
Add its verified password

Do not put real personal passwords in this README. Use dedicated test accounts.
5. Known Bugs & Limitations
The login process is not yet confirmed as fully functional.
Role names are stored in the database, but role-based authorization and separate role dashboards are not yet complete.
Not every database table is connected to a finished user-interface workflow.
Image columns store file paths only. The matching image files must exist in the project folders for images to display.
The project currently runs in a local MAMP environment. A production hosting environment and deployment configuration have not been documented.
The SQL setup script rebuilds the database from scratch. Importing it again will erase existing records in the database with the same name.
6. File Structure
The main files used by the project are organized as follows. Confirm the final folder contents before submission and remove any entries below that are not present in the delivered project.
TheaterProductionSystem/
├── index.html
├── style.css
├── script.js
├── db.php
├── signup.php
├── login.php                 # Login endpoint/page, if included in final folder
├── productions.php
├── add_production.php        # Production insert endpoint, if included
├── images/
│   ├── posters/
│   ├── actors/
│   └── costumes/
└── massey_phillip_milestone2_part2.sql
Main file descriptions
index.html — Main website interface and page structure.
style.css — Styling and layout for the website.
script.js — Client-side JavaScript used for interface interactions.
db.php — Creates the PHP connection to the MySQL database.
signup.php — Processes registration information and inserts new accounts into UserAccount.
login.php — Intended for account login; include this file only if it is part of the final project.
productions.php — Retrieves and displays production records.
add_production.php — PHP endpoint for adding production records; include this file only if it is part of the final project.
images/ — Holds image assets referenced by relative paths in the database.
massey_phillip_milestone2_part2.sql — SQL setup script containing the database and table definitions, sample records, and SQL queries.
If the SQL file is kept outside the website folder, document its actual location here.
7. Credits & AI Use
Tools and technologies
MAMP — Local Apache, PHP, and MySQL development environment.
MySQL — Relational database.
PHP — Server-side database connection and form processing.
HTML, CSS, and JavaScript — Website interface and client-side behavior.
Visual Studio Code — Code editing.
AI assistance
OpenAI ChatGPT was used as an assistance tool during development for explanations, troubleshooting, PHP/MySQL connection guidance, code review and debugging support, and help organizing project documentation. The project team is responsible for reviewing, testing, and understanding the submitted code.
External code, images, templates, and tutorials
Add the names and URLs of any outside tutorials, code examples, templates, fonts, icons, or image sources used in the final project. If none were used, state: “No outside code, templates, or image assets were used.” Only use that statement if it is accurate for the submitted project.

Before submitting: Confirm the exact MAMP and PHP versions, verify the final file list, add working test credentials for each role after login is complete, and list the actual sources for any external images or code. The ER diagram above is included directly in this README.


