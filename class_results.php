<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!isset($_SESSION['student_id']) || !isset($_GET['sem'])) {
    header("Location: index.php");
    exit();
}

$studentClass = $_SESSION['student_class'];
$sem = (int)$_GET['sem'];

// Fetch all results for this class and semester
$stmt = $conn->prepare("SELECT StudentID, Name, Semester, Sub1, Sub2, Sub3, Sub4, Sub5, TotalMarks, Percentage FROM Results WHERE Class = ? AND Semester = ? ORDER BY StudentID");
$stmt->bind_param("si", $studentClass, $sem);
$stmt->execute();
$res = $stmt->get_result();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Sem {$sem} Results");

// Header Formats
$sheet->setCellValue('A1', 'Student ID');
$sheet->setCellValue('B1', 'Name');
$sheet->setCellValue('C1', 'Semester');

$subjects = getSubjectsForSemester($sem);
$sheet->setCellValue('D1', $subjects[0]);
$sheet->setCellValue('E1', $subjects[1]);
$sheet->setCellValue('F1', $subjects[2]);
$sheet->setCellValue('G1', $subjects[3]);
$sheet->setCellValue('H1', $subjects[4]);

$sheet->setCellValue('I1', 'Total Marks');
$sheet->setCellValue('J1', 'Percentage(%)');

// Fetch rows
$rowNumber = 2;
while ($row = $res->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNumber, $row['StudentID']);
    $sheet->setCellValue('B' . $rowNumber, $row['Name']);
    $sheet->setCellValue('C' . $rowNumber, $row['Semester']);
    $sheet->setCellValue('D' . $rowNumber, $row['Sub1']);
    $sheet->setCellValue('E' . $rowNumber, $row['Sub2']);
    $sheet->setCellValue('F' . $rowNumber, $row['Sub3']);
    $sheet->setCellValue('G' . $rowNumber, $row['Sub4']);
    $sheet->setCellValue('H' . $rowNumber, $row['Sub5']);
    $sheet->setCellValue('I' . $rowNumber, $row['TotalMarks']);
    $sheet->setCellValue('J' . $rowNumber, $row['Percentage']);
    $rowNumber++;
}


// Auto size columns
foreach(range('A','J') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Make first row bold
$sheet->getStyle('A1:J1')->getFont()->setBold(true);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Class_Results_' . $studentClass . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
