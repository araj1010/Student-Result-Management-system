<?php
require_once 'config.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['sem'])) {
    header("Location: dashboard.php");
    exit();
}

$sem = $_GET['sem'];
$studentId = $_SESSION['student_id'];

// Fetch the specific result
$stmt = $conn->prepare("SELECT * FROM Results WHERE StudentID = ? AND Semester = ? LIMIT 1");
$stmt->bind_param("ss", $studentId, $sem);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Result not found.");
}
$resultData = $res->fetch_assoc();

include 'header.php';
?>

<div class="glass-card wide">
    <div class="result-header">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Result - Semester <?= htmlspecialchars($sem) ?></h1>
            <p style="margin: 0; color: var(--text-muted);"><?= htmlspecialchars($resultData['Name']) ?> (<?= htmlspecialchars($resultData['StudentID']) ?>)</p>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 2rem; font-weight: 700; color: var(--success);"><?= htmlspecialchars($resultData['Percentage']) ?>%</div>
            <p style="margin: 0; color: var(--text-muted);">Total Marks: <?= htmlspecialchars($resultData['TotalMarks']) ?>/500</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject Name</th>
                <th>Marks Obtained</th>
                <th>Max Marks</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $subjects = getSubjectsForSemester($sem);
            for ($i = 1; $i <= 5; $i++): 
                $subKey = 'Sub' . $i;
            ?>
            <tr>
                <td><?= htmlspecialchars($subjects[$i-1]) ?></td>
                <td><?= htmlspecialchars($resultData[$subKey]) ?></td>
                <td>100</td>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <div class="actions">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        <a href="download_pdf.php?sem=<?= urlencode($sem) ?>" class="btn">Download Result as PDF</a>
    </div>
</div>

<?php include 'footer.php'; ?>
