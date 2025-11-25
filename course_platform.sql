DROP DATABASE IF EXISTS CoursePlatform; 
CREATE DATABASE CoursePlatform;
USE CoursePlatform;

CREATE TABLE Students (
    StudentID INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL
);


CREATE TABLE Instructors (
    InstructorID INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL
);


CREATE TABLE Courses (
    CourseID INT PRIMARY KEY AUTO_INCREMENT,
    Title VARCHAR(150) NOT NULL,
    Description TEXT,
    StartDate DATE,
    EndDate DATE
);


CREATE TABLE Instructors_Courses (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    InstructorID INT NULL,
    CourseID INT NOT NULL,
    UNIQUE KEY (InstructorID, CourseID),
    FOREIGN KEY (InstructorID) REFERENCES Instructors(InstructorID) ON DELETE SET NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID) ON DELETE CASCADE
);


CREATE TABLE Students_Courses (
    StudentID INT NOT NULL,
    CourseID INT NOT NULL,
    EnrollmentDate DATE DEFAULT CURRENT_DATE,
    PRIMARY KEY (StudentID, CourseID),
    FOREIGN KEY (StudentID) REFERENCES Students(StudentID) ON DELETE CASCADE,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID) ON DELETE CASCADE
);

INSERT INTO Students (Name, Email) VALUES
('Susan Williams', 'susan.williams@example.com'),
('Lisa Smith', 'lisa.smith@example.com'),
('William Thomas', 'william.thomas@example.com'),
('Daniel Anderson', 'daniel.anderson@example.com'),
('Nancy Jones', 'nancy.jones@example.com'),
('Lisa Moore', 'lisa.moore@example.com'),
('Susan Smith', 'susan.smith@example.com'),
('Sarah Lopez', 'sarah.lopez@example.com'),
('Lisa Williams', 'lisa.williams@example.com'),
('Sarah Smith', 'sarah.smith@example.com'),
('Christopher Taylor', 'christopher.taylor@example.com'),
('William Brown', 'william.brown@example.com'),
('Christopher Hernandez', 'christopher.hernandez@example.com'),
('Lilly Moore', 'lilly.moore@example.com'),
('Christopher Jones', 'christopher.jones@example.com'),
('Daniel Williams', 'daniel.williams@example.com'),
('David Thomas', 'david.thomas@example.com'),
('William Jones', 'william.jones@example.com'),
('Sarah Anderson', 'sarah.anderson@example.com'),
('Jessica Jackson', 'jessica.jackson@example.com'),
('Linda Thomas', 'linda.thomas@example.com'),
('Nancy Williams', 'nancy.williams@example.com'),
('James Martinez', 'james.martinez@example.com'),
('Daniel Wilson', 'daniel.wilson@example.com'),
('Robert Smith', 'robert.smith@example.com'),
('Karen Jones', 'karen.jones@example.com'),
('Michael Taylor', 'michael.taylor@example.com'),
('James Jackson', 'james.jackson@example.com'),
('Nancy Martin', 'nancy.martin@example.com'),
('Michael Rodriguez', 'michael.rodriguez@example.com');

INSERT INTO Instructors (Name, Email) VALUES
('David Brown', 'david.brown@example.com'),
('Thomas Thomas', 'thomas.thomas@example.com'),
('Matthew Thomas', 'matthew.thomas@example.com'),
('Susan Thomas', 'susan.thomas@example.com'),
('Laura Jones', 'laura.jones@example.com');

INSERT INTO Courses (Title, Description, StartDate, EndDate) VALUES
('Introduction to Programming', 'Description for Introduction to Programming', '2025-01-10', '2025-05-10'),
('Data Structures and Algorithms', 'Description for Data Structures and Algorithms', '2025-01-10', '2025-05-10'),
('Database Systems', 'Description for Database Systems', '2025-01-10', '2025-05-10'),
('Web Development Basics', 'Description for Web Development Basics', '2025-01-10', '2025-05-10'),
('Machine Learning Fundamentals', 'Description for Machine Learning Fundamentals', '2025-01-10', '2025-05-10'),
('Cybersecurity Principles', 'Description for Cybersecurity Principles', '2025-01-10', '2025-05-10'),
('Cloud Computing Essentials', 'Description for Cloud Computing Essentials', '2025-01-10', '2025-05-10'),
('Software Engineering Practices', 'Description for Software Engineering Practices', '2025-01-10', '2025-05-10');

INSERT INTO Students_Courses (StudentID, CourseID, EnrollmentDate) VALUES
(1, 1, '2025-01-15'),
(2, 6, '2025-01-15'),
(2, 4, '2025-01-15'),
(2, 5, '2025-01-15'),
(3, 1, '2025-01-15'),
(3, 5, '2025-01-15'),
(3, 2, '2025-01-15'),
(3, 7, '2025-01-15'),
(4, 7, '2025-01-15'),
(5, 2, '2025-01-15'),
(5, 6, '2025-01-15'),
(6, 7, '2025-01-15'),
(6, 2, '2025-01-15'),
(6, 1, '2025-01-15'),
(6, 8, '2025-01-15'),
(7, 5, '2025-01-15'),
(8, 6, '2025-01-15'),
(9, 3, '2025-01-15'),
(10, 4, '2025-01-15'),
(11, 8, '2025-01-15'),
(11, 1, '2025-01-15'),
(12, 7, '2025-01-15'),
(12, 8, '2025-01-15'),
(13, 3, '2025-01-15'),
(13, 2, '2025-01-15'),
(13, 6, '2025-01-15'),
(13, 1, '2025-01-15'),
(14, 2, '2025-01-15'),
(14, 1, '2025-01-15'),
(14, 6, '2025-01-15'),
(14, 3, '2025-01-15'),
(15, 6, '2025-01-15'),
(15, 7, '2025-01-15'),
(15, 5, '2025-01-15'),
(15, 8, '2025-01-15'),
(16, 1, '2025-01-15'),
(16, 4, '2025-01-15'),
(16, 5, '2025-01-15'),
(16, 2, '2025-01-15'),
(17, 1, '2025-01-15'),
(17, 4, '2025-01-15'),
(18, 4, '2025-01-15'),
(18, 1, '2025-01-15'),
(19, 1, '2025-01-15'),
(19, 2, '2025-01-15'),
(19, 3, '2025-01-15'),
(19, 4, '2025-01-15'),
(20, 5, '2025-01-15'),
(20, 6, '2025-01-15'),
(20, 2, '2025-01-15'),
(20, 8, '2025-01-15'),
(21, 1, '2025-01-15'),
(21, 5, '2025-01-15'),
(21, 4, '2025-01-15'),
(22, 6, '2025-01-15'),
(22, 5, '2025-01-15'),
(23, 2, '2025-01-15'),
(24, 3, '2025-01-15'),
(24, 6, '2025-01-15'),
(24, 8, '2025-01-15'),
(25, 5, '2025-01-15'),
(25, 6, '2025-01-15'),
(25, 4, '2025-01-15'),
(25, 7, '2025-01-15'),
(26, 1, '2025-01-15'),
(26, 2, '2025-01-15'),
(27, 1, '2025-01-15'),
(28, 2, '2025-01-15'),
(28, 8, '2025-01-15'),
(28, 1, '2025-01-15'),
(29, 2, '2025-01-15'),
(29, 5, '2025-01-15'),
(29, 3, '2025-01-15'),
(30, 1, '2025-01-15'),
(30, 6, '2025-01-15'),
(30, 5, '2025-01-15');

INSERT INTO Instructors_Courses (InstructorID, CourseID) VALUES
(1, 5),
(1, 8),
(1, 3),
(1, 7),
(2, 2),
(2, 8),
(2, 4),
(3, 1),
(3, 6),
(3, 7),
(4, 3),
(4, 1),
(4, 6),
(4, 7),
(5, 2),
(5, 3),
(5, 7),
(5, 8);