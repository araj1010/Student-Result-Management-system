<?php
require_once 'config.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$studentId = $_SESSION['student_id'];
$studentName = $_SESSION['student_name'];
$studentClass = $_SESSION['student_class'];

// Fetch available semesters for this student
$stmt = $conn->prepare("SELECT Semester FROM Results WHERE StudentID = ? ORDER BY Semester DESC");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$result = $stmt->get_result();

$semesters = [];
while ($row = $result->fetch_assoc()) {
    $semesters[] = $row['Semester'];
}

include 'header.php';
?>

<div class="glass-card wide">
    <h1 class="title">Welcome, <?= htmlspecialchars($studentName) ?>!</h1>
    
    <div style="margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
        <p style="color: var(--text-muted);">
            <strong>Student ID:</strong> <?= htmlspecialchars($studentId) ?> <br>
            <strong>Class:</strong> <span class="badge"><?= htmlspecialchars($studentClass) ?></span>
        </p>
    </div>

    <h2>Your Results</h2>
    
    <?php if(empty($semesters)): ?>
        <div class="alert alert-error">No results found in the database.</div>
    <?php else: ?>
        <p>Select a semester below to view your performance:</p>
        <div class="grid-2">
            <?php foreach($semesters as $sem): ?>
                <div class="glass-card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; max-width: 100%;">
                    <h3 style="margin: 0;">Semester <?= htmlspecialchars($sem) ?></h3>
                    <div style="display: flex; gap: 1rem;">
                        <a href="result.php?sem=<?= urlencode($sem) ?>" class="btn" style="width: auto;">View Result</a>
                        <a href="class_results.php?sem=<?= urlencode($sem) ?>" class="btn btn-secondary" style="width: auto;">Class Excel</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Class Resources removed in favor of semester buttons -->

</div>

<?php include 'footer.php'; ?>
