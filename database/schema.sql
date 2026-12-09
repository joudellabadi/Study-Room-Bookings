
CREATE DATABASE IF NOT EXISTS study_room_booking;

USE study_room_booking;

-- 1. Users table
CREATE TABLE IF NOT EXISTS Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    StudentID VARCHAR(30) NOT NULL UNIQUE,
    Email VARCHAR(100) NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Rooms table
CREATE TABLE IF NOT EXISTS Rooms (
    RoomID INT AUTO_INCREMENT PRIMARY KEY,
    RoomName VARCHAR(50) NOT NULL UNIQUE,
    Capacity INT NOT NULL CHECK (Capacity > 0),
    Location VARCHAR(100) NOT NULL,
    Equipment VARCHAR(255),
    Status VARCHAR(30) NOT NULL DEFAULT 'Available'
);

-- 3. Bookings table
CREATE TABLE IF NOT EXISTS Bookings (
    BookingID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    StudentName VARCHAR(100) NOT NULL,
    StudentID VARCHAR(30) NOT NULL,
    RoomID INT NOT NULL,
    BookingDate DATE NOT NULL,
    StartTime TIME NOT NULL,
    EndTime TIME NOT NULL,
    NumberOfStudents INT NOT NULL CHECK (NumberOfStudents > 0),
    Status VARCHAR(30) NOT NULL DEFAULT 'Confirmed',

    CHECK (EndTime > StartTime),

    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (RoomID) REFERENCES Rooms(RoomID)
);

-- Sample users 
-- Demo password for all users: Demo123!
-- Passwords are stored as hashes, not plain text.

INSERT INTO Users
(FullName, StudentID, Email, PasswordHash)
VALUES
('Student One', 'S10001', 'student1@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Two', 'S10002', 'student2@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Three', 'S10003', 'student3@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Four', 'S10004', 'student4@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Five', 'S10005', 'student5@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Six', 'S10006', 'student6@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Seven', 'S10007', 'student7@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Eight', 'S10008', 'student8@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Nine', 'S10009', 'student9@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS'),
('Student Ten', 'S10010', 'student10@example.com', '$2y$12$iBIgTGuMHjfoUQXBw0ad/OoBquKHTq/PVT9pjXz6ylURrK2o1MqBS');

-- Sample rooms
INSERT INTO Rooms
(RoomName, Capacity, Location, Equipment, Status)
VALUES
('A-101', 4, 'Library - 1st Floor', 'Display Screen, Whiteboard', 'Available'),
('A-102', 6, 'Library - 1st Floor', 'Smart Screen, Whiteboard, Wi-Fi', 'Available'),
('A-103', 4, 'Library - 1st Floor', 'Whiteboard, Power Outlets', 'Available'),
('B-201', 8, 'Building B - 2nd Floor', 'Projector, Whiteboard', 'Available'),
('B-202', 10, 'Building B - 2nd Floor', 'Display Screen, Sound System', 'Available'),
('B-203', 6, 'Building B - 2nd Floor', 'Smart Screen, Wi-Fi', 'Available'),
('C-301', 4, 'Building C - 3rd Floor', 'Whiteboard, Power Outlets', 'Available'),
('C-302', 8, 'Building C - 3rd Floor', 'Projector, Conference Table', 'Available'),
('D-101', 2, 'Building D - 1st Floor', 'Computer, Wi-Fi', 'Available'),
('D-102', 6, 'Building D - 1st Floor', 'Display Screen, Whiteboard', 'Available');

-- Sample bookings
INSERT INTO Bookings
(UserID, StudentName, StudentID, RoomID, BookingDate,
 StartTime, EndTime, NumberOfStudents, Status)
VALUES
(1, 'Student One', 'S10001', 1, '2026-12-15', '08:00:00', '09:00:00', 3, 'Confirmed'),
(2, 'Student Two', 'S10002', 2, '2026-12-15', '09:00:00', '10:00:00', 5, 'Confirmed'),
(3, 'Student Three', 'S10003', 3, '2026-12-15', '10:00:00', '11:00:00', 2, 'Pending'),
(4, 'Student Four', 'S10004', 4, '2026-12-16', '08:00:00', '10:00:00', 7, 'Confirmed'),
(5, 'Student Five', 'S10005', 5, '2026-12-16', '10:00:00', '11:00:00', 8, 'Confirmed'),
(6, 'Student Six', 'S10006', 6, '2026-12-16', '12:00:00', '13:00:00', 4, 'Pending'),
(7, 'Student Seven', 'S10007', 7, '2026-12-17', '09:00:00', '10:00:00', 3, 'Confirmed'),
(8, 'Student Eight', 'S10008', 8, '2026-12-17', '11:00:00', '12:00:00', 6, 'Confirmed'),
(9, 'Student Nine', 'S10009', 9, '2026-12-18', '08:00:00', '09:00:00', 2, 'Cancelled'),
(10, 'Student Ten', 'S10010', 10, '2026-12-18', '10:00:00', '11:00:00', 5, 'Confirmed');
