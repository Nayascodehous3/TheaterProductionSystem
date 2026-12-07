# StageSync
### Theater Production Management System
**Every production. Perfectly coordinated.**

## 1. Project Overview & Team

### Project Description

StageSync is a database-driven theater production management
system designed to simplify the organization and management
of theater productions through a centralized web application.

The system addresses the challenges of managing actors,
production records, rehearsals, performances, costumes,
and ticket sales across separate documents and manual
recordkeeping systems.

StageSync provides a centralized platform that improves
organization, accessibility, accuracy, and coordination
between theater personnel.

### Target Users

- Actors
- Directors and production staff
- Administrators

### Development Team

- Anaya Efferson
- Phillip Massey

**University:** Morgan State University
**Course:** COSC 459
**Semester:** Fall 2026

---

## 2. Setup & Installation

### Required Software

- MAMP
- Apache Web Server
- PHP 8.0 or newer (recommended)
- MySQL 8.0.16 or newer (recommended)
- phpMyAdmin
- Visual Studio Code
- Modern web browser
- Git (optional)

The versions listed are recommended compatibility versions.
Exact installed software versions should be verified locally.

### Installation Instructions

1. Install and launch MAMP.
2. Download or clone the project repository.
3. Place the TheaterProductionSystem folder inside:

   C:\MAMP\htdocs\

4. Start the Apache and MySQL servers in MAMP.
5. Open phpMyAdmin.
6. Create or select a database named:

   theater_production_system

7. Select the Import tab.
8. Choose theater_production_system.sql.
9. Import the SQL file into an empty database.
10. Verify that all eight tables and sample records exist.

### Database Configuration

Open db.php and configure the database connection to match
your local environment.

Default project development settings:

- Host: localhost
- Username: root
- Password: root
- Database: theater_production_system
- MySQL Port: 8889
- Apache Port: 8888

These credentials are intended for local development only.
Other installations may require different settings.

### Launching StageSync

Open the following URL in your browser:

http://localhost:8888/TheaterProductionSystem/index.php

---

## 3. Database Documentation

StageSync uses a relational MySQL database consisting of
eight related tables.

### Database Tables

| Table | Purpose | Primary Key | Foreign Keys |
|---|---|---|---|
| Production | Stores theater productions and poster images | production_id | None |
| Actor | Stores actor information | actor_id | None |
| UserAccount | Stores login credentials and account roles | user_id | actor_id |
| Role | Assigns actors to productions and characters | role_id | production_id, actor_id |
| Rehearsal | Stores rehearsal schedules | rehearsal_id | production_id |
| Performance | Stores performance schedules | performance_id | production_id |
| Costume | Stores costumes assigned to production roles | costume_id | production_id, role_id |
| TicketSale | Stores ticket transactions | ticket_sale_id | performance_id |

### Database Relationships

- One production can contain multiple roles.
- One actor can be assigned multiple roles.
- The Role table connects actors and productions through
  a many-to-many relationship.
- One production can have multiple rehearsals.
- One production can have multiple performances.
- One production can have multiple costumes.
- One role can have multiple costumes.
- One performance can have multiple ticket sales.
- A user account can optionally reference an actor.
- The account management interface prevents assigning
  the same actor to multiple user accounts.

### Entity Relationship Diagram

```mermaid
erDiagram
    PRODUCTION ||--o{ ROLE : contains
    ACTOR ||--o{ ROLE : performs
    PRODUCTION ||--o{ REHEARSAL : schedules
    PRODUCTION ||--o{ PERFORMANCE : presents
    PRODUCTION ||--o{ COSTUME : contains
    ROLE ||--o{ COSTUME : requires
    PERFORMANCE ||--o{ TICKETSALE : generates
    ACTOR o|--o{ USERACCOUNT : associated_with

    PRODUCTION {
        int production_id PK
        varchar production_name
        text description
        varchar poster_image
    }

    ACTOR {
        int actor_id PK
        varchar first_name
        varchar last_name
        varchar email
        varchar phone
        varchar headshot_image
    }

    USERACCOUNT {
        int user_id PK
        int actor_id FK
        varchar first_name
        varchar last_name
        varchar email
        varchar password_hash
        enum account_role
        timestamp created_at
    }

    ROLE {
        int role_id PK
        int production_id FK
        int actor_id FK
        varchar role_name
        text description
    }

    REHEARSAL {
        int rehearsal_id PK
        int production_id FK
        date rehearsal_date
        time start_time
        time end_time
        varchar location
    }

    PERFORMANCE {
        int performance_id PK
        int production_id FK
        date performance_date
        time performance_time
        varchar location
    }

    COSTUME {
        int costume_id PK
        int production_id FK
        int role_id FK
        varchar costume_name
        text description
        varchar costume_image
    }

    TICKETSALE {
        int ticket_sale_id PK
        int performance_id FK
        decimal ticket_price
        int quantity_sold
        date sale_date
    }
```

### Image Storage

Images are stored in the project's images folder.
Image paths are stored in database columns rather than
being permanently hardcoded into dashboard elements.

Image-related database columns include:

- Production.poster_image
- Actor.headshot_image
- Costume.costume_image

Example database value:

    images/theater.jpg

PHP queries retrieve image paths from the database and
display the corresponding images when available.

### Business Rules

- Each production has a unique primary key.
- Each actor has a unique primary key and email address.
- Each user account must have a unique email address.
- Roles must reference existing actors and productions.
- Rehearsals must reference existing productions.
- Rehearsal end times must occur after start times.
- Performances must reference existing productions.
- Costumes must reference valid production roles.
- A costume's role must belong to the selected production.
- Ticket sales must reference existing performances.
- Ticket quantities must be greater than zero.
- Ticket prices cannot be negative.
- Records with dependent foreign key references cannot
  be deleted when doing so would violate database integrity.

---

## 4. Features Implemented & Not Implemented

### Feature 1: User Registration and Authentication

Users can register, log in, and log out of the system.

Passwords are stored using PHP password_hash() and
verified using password_verify().

Sessions protect restricted pages, and role-based access
controls determine which features users can access.

### Feature 2: Production Management

Authorized users can:

- Create productions.
- View existing productions.
- Update production information.
- Delete eligible production records.
- Associate productions with poster images.

### Feature 3: Actor and Role Management

Authorized users can:

- Add actor records.
- View actor information.
- Edit actor records.
- Delete eligible actor records.
- Assign actors to production roles.
- Manage existing role assignments.

### Feature 4: Rehearsal and Performance Scheduling

Authorized users can:

- Create rehearsal schedules.
- Create performance schedules.
- View scheduled events.
- Update dates, times, and locations.
- Delete eligible scheduled events.

The system validates rehearsal start and end times.

### Feature 5: Costume Management

Authorized users can:

- Create costume records.
- Assign costumes to production roles.
- View costume information.
- Update costume details.
- Delete costume records.

### Feature 6: Ticket Sales Management

Administrators can:

- Record ticket sales.
- View ticket transactions.
- Update ticket prices and quantities.
- Delete ticket sale records.
- View calculated ticket revenue.

### Additional Feature: User Account Management

Administrators can create, view, update, and delete
eligible user accounts.

Administrators can also assign account roles and
associate actor accounts with actor records.

### Dashboard

The dashboard retrieves information from the MySQL
database after successful authentication.

Dashboard content depends on the user's assigned role.

Actors can view their assigned productions, roles,
rehearsals, performances, and costumes.

Directors and administrators can access authorized
management features.

### User Roles

| Role | Permissions |
|---|---|
| Actor | View assigned productions, roles, schedules, and costumes |
| Director | Manage productions, actors, roles, rehearsals, performances, and costumes |
| Administrator | Manage production records, user accounts, and ticket sales |

### Demonstration Login Accounts

The following accounts are intended for local
demonstration and grading purposes only.

| Role | Email | Password |
|---|---|---|
| Actor | jordan@example.com | Theater2026! |
| Director | director@example.com | Theater2026! |
| Administrator | admin@example.com | Theater2026! |

These accounts must be included in the final SQL export
for the demonstration credentials to work.

### Features Not Implemented

All six proposed core feature areas have been implemented
in the project code. Final end-to-end testing is required
to confirm that every operation works correctly.

Potential future enhancements include:

- Online payment processing
- Automated email notifications
- Password recovery through email
- Interactive calendar integration
- Direct image uploads
- Advanced reporting and analytics
- Production deployment to a public web server

These enhancements are outside the current core
project implementation.

---

## 5. Known Bugs & Limitations

- StageSync is configured for a local MAMP environment.
- Database credentials and port numbers may require
  modification on another computer.
- Newly registered actor accounts must be associated
  with an actor record to display assigned productions.
- Records referenced by other database tables cannot
  be deleted until dependent records are resolved.
- Images must exist in the project's images folder
  and have valid database paths.
- The application records ticket sales but does not
  process real financial transactions.
- The application does not currently provide automated
  password recovery.
- A database import issue was reported on another team
  member's environment. The exact cause is pending
  investigation.
- Final cross-environment and end-to-end testing
  remains necessary.

---

## 6. File Structure

```text
TheaterProductionSystem/
|
|-- images/
|   |-- theater.jpg
|
|-- auth.php
|-- dashboard.php
|-- db.php
|-- index.php
|-- login.php
|-- logout.php
|-- manage.php
|-- manage_actors.php
|-- manage_productions.php
|-- manage_records.php
|-- manage_users.php
|-- productions.php
|-- signup.php
|-- script.js
|-- style.css
|-- theater_production_system.sql
|-- README.md
```

### File Descriptions

| File | Purpose |
|---|---|
| index.php | Public homepage, login and registration interface |
| db.php | MySQL database connection configuration |
| auth.php | Session authentication, permissions, and CSRF protection |
| login.php | Validates credentials and creates authenticated sessions |
| signup.php | Registers new users and hashes passwords |
| logout.php | Terminates authenticated sessions |
| dashboard.php | Displays database-driven user-specific information |
| manage.php | Navigation hub for management features |
| manage_productions.php | Production CRUD operations |
| manage_actors.php | Actor CRUD operations |
| manage_records.php | Role, rehearsal, performance, costume, and ticket CRUD operations |
| manage_users.php | Administrative user account management |
| productions.php | Authenticated production data endpoint |
| script.js | Frontend interaction and authentication feedback |
| style.css | StageSync styling and responsive layouts |
| theater_production_system.sql | Database structure and exported sample data |
| README.md | Project documentation and installation instructions |
| images/ | Website and database-referenced images |

---

## 7. Credits & AI Use

### Development Team

StageSync was developed by Anaya Efferson and
Phillip Massey as a final project for COSC 459
at Morgan State University.

### Technologies and Tools

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Apache
- MAMP
- phpMyAdmin
- Visual Studio Code
- Git
- GitHub
- Figma

### Technical References

Relevant technical documentation:

- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/
- MDN Web Docs: https://developer.mozilla.org/
- MAMP: https://www.mamp.info/
- GitHub Documentation: https://docs.github.com/
- Mermaid Documentation: https://mermaid.js.org/

### Images and External Resources

The project includes a theater image stored in the
images directory.

The original image source and applicable license must
be confirmed and credited before final submission.

Any additional external code, templates, tutorials,
or images used by either team member should also
be documented here.

### Artificial Intelligence Disclosure

OpenAI ChatGPT was used as an AI-assisted development
and learning tool throughout the project.

AI assistance included:

- Frontend development guidance
- PHP and MySQL integration
- Code generation and debugging
- Authentication and session management
- CRUD implementation
- Input validation and security improvements
- Database documentation
- README development
- Presentation preparation
- StageSync branding and naming

The development team is responsible for reviewing,
integrating, testing, and understanding the submitted
code and documentation.

---

## Project Repository

https://github.com/Nayascodehous3/TheaterProductionSystem

---

**StageSync — Every production. Perfectly coordinated.**
