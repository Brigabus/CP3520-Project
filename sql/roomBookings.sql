-- CP3520 TERM PROJECT - SQL
-- Justin Feehan

CREATE DATABASE CP3520_04;
USE CP3520_04;

-- Here we'll create a user that's able to access and use the database.
-- While this wouldn't be a good idea for an actual program, it's something I wanted to put in place
-- For running on other mySQL localhosts. It keeps me (and you) from needing to input our proper passwords in the
-- php conn connection. If you'd rather use your own user login for grading though, this section can be removed
-- and your login credentials can be added to login.php
CREATE USER 'cp3520_user'@'localhost' IDENTIFIED BY 'projectpass';
GRANT ALL PRIVILEGES ON CP3520_04.* TO 'cp3520_user'@'localhost';
FLUSH PRIVILEGES;

-- Create instructors table
-- NOTE: For a real program you'd want to run the passwords through a hash function to encrypt them
-- but for the sake of this project I'm going to leave them in plain text.
CREATE TABLE instructors (
	instructor_ID int AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(32),
    lastName VARCHAR(32),
    email VARCHAR(64),
	password VARCHAR(32)
    );

-- Create admins table
CREATE TABLE administrators (
	admin_ID int AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(32),
    lastName VARCHAR(32),
    email VARCHAR(64),
	password VARCHAR(32)
    );

-- Create technologies table
-- This was originally an ENUM in the rooms table, but making it into it's own table works better
CREATE TABLE technologies (
	tech_ID int AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(32)
    );

-- Create courses table
-- The requiredTech here references the same tech_ID as the room table's availableTech
-- This makes joining them easier in the future
CREATE TABLE courses (
	course_ID int PRIMARY KEY,
    name VARCHAR(64),
    credHours int,
    requiredTech int,
    instructor_ID int,
    FOREIGN KEY (requiredTech) REFERENCES technologies(tech_ID),
    FOREIGN KEY (instructor_ID) REFERENCES instructors(instructor_ID)
    );

-- Create rooms table
-- Note that the foreign key matches that of the courses table
CREATE TABLE rooms (
	room_ID int PRIMARY KEY,
    capacity int,
    location ENUM('Ridge Road', 'Marine Institute', 'Prince Phillip'),
    availableTech int,
    FOREIGN KEY (availableTech) REFERENCES technologies(tech_ID)
    );

-- Create bookings table
-- This table has to be created second-to-last, as it has the highest amount of foreign keys, which have to be created first
CREATE TABLE bookings (
	booking_ID int AUTO_INCREMENT PRIMARY KEY,
    status ENUM('pending', 'accepted', 'rejected', 'cancelled', 'complete'),
    startTime DATETIME,
    endTime DATETIME,
    course_ID int,
    instructor_ID int,
    room_ID int,
    FOREIGN KEY (course_ID) REFERENCES courses(course_ID),
    FOREIGN KEY (instructor_ID) REFERENCES instructors(instructor_ID),
    FOREIGN KEY (room_ID) REFERENCES rooms(room_ID),
    CONSTRAINT checkTime CHECK (endTime > startTime)
    );

-- Create bookingDecisions table
-- Similarly to bookings, this has to go last because of its reliance on foreign keys
-- bookingDecisions also uses a combination of keys for its primary key, ensuring only one decision per admin / booking
CREATE TABLE bookingDecision (
	decision_ID int AUTO_INCREMENT,
    booking_ID int,
    admin_ID int,
    creationTimestamp DATETIME,
    decisionTimestamp DATETIME,
    PRIMARY KEY(decision_ID, booking_ID, admin_ID),
    FOREIGN KEY (booking_ID) REFERENCES bookings(booking_ID),
    FOREIGN KEY (admin_ID) REFERENCES administrators(admin_ID)
    );

INSERT INTO instructors(firstName, lastName, email, password)
VALUES
('Homer', 'Simpson', 'HomerSimpson@springfield.com', 'homerpass'),
('Edna', 'Krabappel', 'EdnaKrabappel@springfield.com', 'ednapass'),
('Ned', 'Flanders', 'NedFlanders@springfield.com', 'nedpass'),
('Seymour', 'Skinner', 'SeymourSkinner@springfield.com', 'seymourpass'),
('Apu', 'Nahasapeemapetilon', 'ApuNahasapeemapetilon@springfield.com', 'apunahasapeemapetilonpass');

INSERT INTO administrators(firstName, lastName, email, password)
VALUES
('Gary', 'Chalmers', 'GaryChalmers@springfield.com', 'garypass'),
('Monty', 'Burns', 'MontyBurns@springfield.com', 'montypass'),
('Clancy', 'Wiggum', 'ClancyWiggum@springfield.com', 'clancypass'),
('Joseph', 'Quimby', 'JosephQuimby@springfield.com', 'josephpass'),
('Moe', 'Szyslak', 'MoeSzyslak@springfield.com', 'moepass');

INSERT INTO technologies(name)
VALUES
('Projector'),
('SmartBoard'),
('Computer Lab'),
('Chemistry Lab'),
('Robotics Lab');

INSERT INTO courses(course_ID, name, credHours, requiredTech, instructor_ID)
VALUES
(101, 'Chemistry', 3, 4, 2),
(102, 'Marketing', 2, 2, 5),
(103, 'Computer Science', 3, 3, 3),
(104, 'Robotics', 3, 5, 1),
(105, 'Mathematics', 2, 1, 3);

INSERT INTO rooms(room_ID, capacity, location, availableTech)
VALUES
(3301, 30, 'Marine Institute', 1),
(328, 30, 'Ridge Road', 3),
(2101, 40, 'Prince Phillip', 4),
(329, 30, 'Ridge Road', 5),
(3302, 100, 'Marine Institute', 2);

INSERT INTO bookings(status, startTime, endTime, course_ID, instructor_ID, room_ID)
VALUES
('pending',  '2025-12-08 09:00:00', '2025-12-08 11:00:00', 101, 2, 2101),
('accepted', '2025-12-09 10:00:00', '2025-12-09 12:00:00', 102, 5, 3302),
('pending',  '2025-12-10 13:00:00', '2025-12-10 15:00:00', 103, 3, 328),
('rejected', '2025-12-11 09:00:00', '2025-12-11 11:00:00', 104, 1, 329),
('complete', '2025-12-12 14:00:00', '2025-12-12 16:00:00', 105, 3, 3301);


