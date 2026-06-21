<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Smalot\PdfParser\Parser;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['result_pdf'])) {
    $file = $_FILES['result_pdf'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        header("Location: admin.php?err=File+upload+error");
        exit();
    }

    if ($file['type'] !== 'application/pdf') {
        header("Location: admin.php?err=Only+PDF+files+are+allowed");
        exit();
    }

    $parser = new Parser();
    try {
        $pdf = $parser->parseFile($file['tmp_name']);
        $text = $pdf->getText();
    } catch (Exception $e) {
        header("Location: admin.php?err=Error+parsing+PDF:+" . urlencode($e->getMessage()));
        exit();
    }

    // Process the text
    // We expect lines in format: StudentID | Name | Class | Semester | WebTech | DBMS | OS | Python | Java
    $lines = explode("\n", $text);
    $recordsAdded = 0;

    $stmt = $conn->prepare("INSERT INTO Results (StudentID, Name, Class, Semester, Sub1, Sub2, Sub3, Sub4, Sub5, TotalMarks, Percentage) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE Name=VALUES(Name), Sub1=VALUES(Sub1), Sub2=VALUES(Sub2), Sub3=VALUES(Sub3), Sub4=VALUES(Sub4), Sub5=VALUES(Sub5), TotalMarks=VALUES(TotalMarks), Percentage=VALUES(Percentage)");

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;

        // Split by pipeline separator
        $parts = explode("|", $line);
        if (count($parts) >= 9) {
            $studentId = trim($parts[0]);
            $name = trim($parts[1]);
            $class = trim($parts[2]);
            $sem = (int)trim($parts[3]);
            $web = (int)trim($parts[4]);
            $dbms = (int)trim($parts[5]);
            $os = (int)trim($parts[6]);
            $python = (int)trim($parts[7]);
            $java = (int)trim($parts[8]);

            // Simple validation to ensure it's data and not a header line
            if (!is_numeric($web)) continue;

            $total = $web + $dbms + $os + $python + $java;
            $percentage = $total / 5.0;

            $stmt->bind_param("ssiiiiiiiid", $studentId, $name, $class, $sem, $web, $dbms, $os, $python, $java, $total, $percentage);
            if ($stmt->execute()) {
                $recordsAdded++;
            }
        }
    }

    if ($recordsAdded > 0) {
        header("Location: admin.php?success=1");
    } else {
        header("Location: admin.php?err=No+valid+records+found+in+PDF");
    }
    exit();
} else {
    header("Location: admin.php");
    exit();
}
?>
