<?php
// config.php
session_start();

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'test123';
$dbName = 'ResultManagement';

$conn = new mysqli($dbHost, $dbUser, $dbPass);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Ensure database exists
$conn->query("CREATE DATABASE IF NOT EXISTS $dbName");
$conn->select_db($dbName);

// Create Results table if not exists
$tableQuery = "CREATE TABLE IF NOT EXISTS Results (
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
)";

if (!$conn->query($tableQuery)) {
    die("Error creating table: " . $conn->error);
}

function getSubjectsForSemester($sem) {
    if ($sem == 5) {
        return ['Operating Systems', 'DAA', 'Computer Networks', 'Software Engineering', 'Compiler Design'];
    }
    // Default or Semester 4
    return ['Web Technology', 'DBMS', 'Operating Systems', 'Python', 'Java'];
}
?>
