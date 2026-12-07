# StageSync

**Every production. Perfectly coordinated.**

## Project Overview

StageSync is a database-driven theater production management system designed to simplify behind-the-scenes theater operations through one centralized platform.

## Development Team

- Anaya Efferson
- Phillip Massey
- Morgan State University
- COSC 459

## Core Features

- Secure user registration and authentication
- Role-based dashboards
- Production management
- Actor and role management
- Rehearsal and performance scheduling
- Costume management
- Ticket sales management
- Administrative account management

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- MAMP
- phpMyAdmin
- Git and GitHub

## Database Structure

StageSync uses eight related database tables:

- Production
- Actor
- UserAccount
- Role
- Rehearsal
- Performance
- Costume
- TicketSale

## Security and Validation

- Password hashing and verification
- Session-based authentication
- Role-based access control
- Prepared SQL statements
- CSRF protection
- Server-side input validation
- Foreign key constraints

## Installation

1. Install and launch MAMP.
2. Place the TheaterProductionSystem folder inside the htdocs directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import theater_production_system.sql.
6. Configure db.php to match your local database credentials.
7. Open http://localhost:8888/TheaterProductionSystem/index.php.

## User Roles

**Actor:** View assigned productions, roles, costumes and schedules.

**Director:** Manage productions, actors, roles, rehearsals, performances and costumes.

**Administrator:** Manage production records, user accounts and ticket sales.

## Project Purpose

StageSync was developed to demonstrate relational database design, full-stack web development, secure authentication and CRUD functionality in a practical theater management application.