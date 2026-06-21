-- database.sql
-- Create Database
CREATE DATABASE IF NOT EXISTS ResultManagement;
USE ResultManagement;

-- Drop table so we can recreate it with generic columns during development
DROP TABLE IF EXISTS Results;

-- Create Results Table
CREATE TABLE IF NOT EXISTS Results (
    ResultID INT AUTO_INCREMENT PRIMARY KEY,
    StudentID VARCHAR(50) NOT NULL,
    Name VARCHAR(100) NOT NULL,
    Semester INT NOT NULL,
    Sub1 INT,
    Sub2 INT,
    Sub3 INT,
    Sub4 INT,
    Sub5 INT,
    TotalMarks INT,
    Percentage DECIMAL(5,2),
    Class VARCHAR(50) NOT NULL,
    UNIQUE KEY student_sem (StudentID, Semester)
);
