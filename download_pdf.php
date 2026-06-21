<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_SESSION['student_id']) || !isset($_GET['sem'])) {
    header("Location: index.php");
    exit();
}

$sem = $_GET['sem'];
$studentId = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT * FROM Results WHERE StudentID = ? AND Semester = ? LIMIT 1");
$stmt->bind_param("ss", $studentId, $sem);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Result not found.");
}
$data = $res->fetch_assoc();

// Generate HTML Content
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8fafc; }
        .summary { margin-top: 20px; font-size: 18px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Maharaja Agrasen Institute of Technology</div>
        <h2>University Result - Semester ' . htmlspecialchars($sem) . '</h2>
    </div>
    
    <p><strong>Name:</strong> ' . htmlspecialchars($data['Name']) . '</p>
    <p><strong>Student ID:</strong> ' . htmlspecialchars($data['StudentID']) . '</p>
    <p><strong>Class:</strong> ' . htmlspecialchars($data['Class']) . '</p>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Marks Obtained</th>
                <th>Max Marks</th>
            </tr>
        </thead>
        <tbody>
        <tbody>';
            $subjects = getSubjectsForSemester($sem);
            for ($i = 1; $i <= 5; $i++) {
                $subKey = 'Sub' . $i;
                $html .= '<tr><td>' . htmlspecialchars($subjects[$i-1]) . '</td><td>' . htmlspecialchars($data[$subKey]) . '</td><td>100</td></tr>';
            }
        $html .= '</tbody>
    </table>

    <div class="summary">
        Total Marks: ' . htmlspecialchars($data['TotalMarks']) . ' / 500 <br>
        Percentage: ' . htmlspecialchars($data['Percentage']) . '%
    </div>
</body>
</html>';

$options = new Options();
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output the generated PDF to Browser
$filename = "Result_Sem{$sem}_{$studentId}.pdf";
$dompdf->stream($filename, ["Attachment" => true]);
?>
