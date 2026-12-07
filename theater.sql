CREATE DATABASE IF NOT EXISTS theater_production_system
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE theater_production_system;

-- 1. PRODUCTION TABLE

CREATE TABLE Production (
    production_id INT AUTO_INCREMENT PRIMARY KEY,
    production_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    poster_image VARCHAR(255)
);

-- 2. ACTOR TABLE

CREATE TABLE Actor (
    actor_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(25),
    headshot_image VARCHAR(255)
);

-- 3. USER ACCOUNT TABLE

CREATE TABLE UserAccount (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    actor_id INT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    account_role ENUM(
        'Actor',
        'Director',
        'Administrator'
    ) NOT NULL DEFAULT 'Actor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (actor_id)
        REFERENCES Actor(actor_id)
        ON DELETE SET NULL
);

-- 4. ROLE TABLE

CREATE TABLE `Role` (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    production_id INT NOT NULL,
    role_name VARCHAR(100) NOT NULL,
    description TEXT,
    actor_id INT NOT NULL,

    UNIQUE (role_id, production_id),

    FOREIGN KEY (production_id)
        REFERENCES Production(production_id),

    FOREIGN KEY (actor_id)
        REFERENCES Actor(actor_id)
);

-- 5. REHEARSAL TABLE

CREATE TABLE Rehearsal (
    rehearsal_id INT AUTO_INCREMENT PRIMARY KEY,
    production_id INT NOT NULL,
    rehearsal_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(150) NOT NULL,

    CHECK (end_time > start_time),

    FOREIGN KEY (production_id)
        REFERENCES Production(production_id)
);

-- 6. PERFORMANCE TABLE

CREATE TABLE Performance (
    performance_id INT AUTO_INCREMENT PRIMARY KEY,
    production_id INT NOT NULL,
    performance_date DATE NOT NULL,
    performance_time TIME NOT NULL,
    location VARCHAR(150) NOT NULL,

    FOREIGN KEY (production_id)
        REFERENCES Production(production_id)
);

-- 7. COSTUME TABLE

CREATE TABLE Costume (
    costume_id INT AUTO_INCREMENT PRIMARY KEY,
    production_id INT NOT NULL,
    role_id INT NOT NULL,
    costume_name VARCHAR(150) NOT NULL,
    description TEXT,
    costume_image VARCHAR(255),

    FOREIGN KEY (production_id)
        REFERENCES Production(production_id),

    FOREIGN KEY (role_id, production_id)
        REFERENCES `Role`(role_id, production_id)
);

-- 8. TICKET SALE TABLE

CREATE TABLE TicketSale (
    ticket_sale_id INT AUTO_INCREMENT PRIMARY KEY,
    performance_id INT NOT NULL,
    ticket_price DECIMAL(10,2) NOT NULL,
    quantity_sold INT NOT NULL,
    sale_date DATE NOT NULL,

    CHECK (ticket_price >= 0),
    CHECK (quantity_sold > 0),

    FOREIGN KEY (performance_id)
        REFERENCES Performance(performance_id)
);

-- SAMPLE PRODUCTION DATA

INSERT INTO Production
(production_name, description, poster_image)
VALUES
('Hamlet', 'A Shakespeare tragedy.', 'images/theater.jpg'),
('Romeo and Juliet', 'A romantic tragedy.', 'images/theater.jpg'),
('Macbeth', 'A story of ambition and power.', 'images/theater.jpg'),
('The Lion King', 'A musical adventure.', 'images/theater.jpg'),
('Wicked', 'A fantasy musical.', 'images/theater.jpg'),
('Chicago', 'A musical crime drama.', 'images/theater.jpg'),
('Annie', 'A family musical.', 'images/theater.jpg'),
('Dreamgirls', 'A musical about fame.', 'images/theater.jpg'),
('Hairspray', 'A musical comedy.', 'images/theater.jpg'),
('The Wiz', 'A magical musical adventure.', 'images/theater.jpg');

-- SAMPLE ACTOR DATA

INSERT INTO Actor
(first_name, last_name, email, phone)
VALUES
('Jordan', 'Smith', 'jordan@example.com', '555-0101'),
('Taylor', 'Brown', 'taylor@example.com', '555-0102'),
('Morgan', 'Davis', 'morgan@example.com', '555-0103'),
('Alex', 'Wilson', 'alex@example.com', '555-0104'),
('Jamie', 'Johnson', 'jamie@example.com', '555-0105'),
('Casey', 'Williams', 'casey@example.com', '555-0106'),
('Riley', 'Jones', 'riley@example.com', '555-0107'),
('Avery', 'Thomas', 'avery@example.com', '555-0108'),
('Cameron', 'White', 'cameron@example.com', '555-0109'),
('Sydney', 'Harris', 'sydney@example.com', '555-0110');

-- SAMPLE ROLE DATA

INSERT INTO `Role`
(production_id, role_name, description, actor_id)
VALUES
(1, 'Hamlet', 'Lead character', 1),
(2, 'Juliet', 'Lead character', 2),
(3, 'Macbeth', 'Lead character', 3),
(4, 'Simba', 'Lead character', 4),
(5, 'Elphaba', 'Lead character', 5),
(6, 'Roxie', 'Lead character', 6),
(7, 'Annie', 'Lead character', 7),
(8, 'Effie', 'Lead character', 8),
(9, 'Tracy', 'Lead character', 9),
(10, 'Dorothy', 'Lead character', 10);

-- SAMPLE REHEARSAL DATA

INSERT INTO Rehearsal
(production_id, rehearsal_date, start_time, end_time, location)
VALUES
(1, '2026-12-10', '10:00', '12:00', 'Studio A'),
(2, '2026-12-11', '11:00', '13:00', 'Studio B'),
(3, '2026-12-12', '12:00', '14:00', 'Studio A'),
(4, '2026-12-13', '13:00', '15:00', 'Main Stage'),
(5, '2026-12-14', '14:00', '16:00', 'Studio B'),
(6, '2026-12-15', '15:00', '17:00', 'Studio A'),
(7, '2026-12-16', '10:00', '12:00', 'Main Stage'),
(8, '2026-12-17', '11:00', '13:00', 'Studio B'),
(9, '2026-12-18', '12:00', '14:00', 'Studio A'),
(10, '2026-12-19', '13:00', '15:00', 'Main Stage');

-- SAMPLE PERFORMANCE DATA

INSERT INTO Performance
(production_id, performance_date, performance_time, location)
VALUES
(1, '2027-01-10', '19:00', 'Main Theater'),
(2, '2027-01-11', '19:00', 'Main Theater'),
(3, '2027-01-12', '19:00', 'Main Theater'),
(4, '2027-01-13', '18:00', 'Main Theater'),
(5, '2027-01-14', '19:00', 'Main Theater'),
(6, '2027-01-15', '20:00', 'Main Theater'),
(7, '2027-01-16', '15:00', 'Main Theater'),
(8, '2027-01-17', '19:00', 'Main Theater'),
(9, '2027-01-18', '18:00', 'Main Theater'),
(10, '2027-01-19', '19:00', 'Main Theater');

-- SAMPLE COSTUME DATA

INSERT INTO Costume
(production_id, role_id, costume_name, description)
VALUES
(1, 1, 'Royal Outfit', 'Traditional royal clothing'),
(2, 2, 'Juliet Dress', 'Renaissance dress'),
(3, 3, 'Royal Armor', 'Medieval costume'),
(4, 4, 'Lion Costume', 'Animal-inspired costume'),
(5, 5, 'Witch Costume', 'Black fantasy dress'),
(6, 6, 'Jazz Dress', '1920s inspired dress'),
(7, 7, 'Red Dress', 'Classic red costume'),
(8, 8, 'Stage Gown', 'Performance gown'),
(9, 9, 'Retro Dress', '1960s inspired outfit'),
(10, 10, 'Dorothy Outfit', 'Fantasy adventure costume');

-- SAMPLE TICKET SALES

INSERT INTO TicketSale
(performance_id, ticket_price, quantity_sold, sale_date)
VALUES
(1, 25.00, 50, '2026-12-01'),
(2, 30.00, 45, '2026-12-01'),
(3, 25.00, 35, '2026-12-02'),
(4, 40.00, 80, '2026-12-02'),
(5, 45.00, 90, '2026-12-03'),
(6, 35.00, 60, '2026-12-03'),
(7, 20.00, 55, '2026-12-04'),
(8, 40.00, 75, '2026-12-04'),
(9, 30.00, 65, '2026-12-05'),
(10, 35.00, 70, '2026-12-05');

-- VERIFY TABLES

SHOW TABLES;