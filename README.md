# Theater Production System

## Project Information

- University: Morgan State University
- Course: COSC 459
- Developers: Anaya Efferson and Phillip Massey

## Project Overview

The Theater Production System is a web-based application designed to centralize theater production management, cast assignments, rehearsal scheduling, performances, costumes, ticket sales and user account administration.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- MAMP
- phpMyAdmin

## System Features

- User registration and authentication
- Password hashing and verification
- Session-based authentication
- Role-based access control
- Production management
- Actor and cast assignment management
- Rehearsal and performance scheduling
- Costume management
- Ticket sales and revenue tracking
- User account administration
- Database-driven dashboards and images
- Input validation and business rule enforcement

## Database Tables

1. Production
2. Actor
3. Role
4. Rehearsal
5. Performance
6. Costume
7. TicketSale
8. UserAccount

## Installation Instructions

1. Install MAMP or another compatible PHP and MySQL environment.
2. Start Apache and MySQL.
3. Extract the TheaterProductionSystem folder into the web server's document root.
4. Open phpMyAdmin.
5. Create a database named theater_production_system if it does not already exist.
6. Import theater_production_system.sql into the database.
7. Update db.php if your MySQL credentials or port differ from the provided configuration.
8. Open the application in your browser.

Default MAMP application URL:

http://localhost:8888/TheaterProductionSystem/index.php

## Demonstration Accounts

| Account Type | Email | Password |
|---|---|---|
| Administrator | admin@example.com | Theater2026! |
| Director | director@example.com | Theater2026! |
| Actor | jordan@example.com | Theater2026! |

These accounts are provided for local demonstration and grading purposes only.

## User Permissions

**Actors:** View assigned productions, roles, rehearsals, performances and costumes.

**Directors:** Manage productions, actors, roles, rehearsals, performances and costumes.

**Administrators:** Access production management, ticket sales and user account administration.

## Security

The application implements password hashing, prepared SQL statements, session-based authentication, role-based authorization, CSRF protection and server-side input validation.