<?php
require_once 'config.php';

if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studentId = trim($_POST['student_id']);
    
    // Simple authentication: Check if student exists in Results table
    $stmt = $conn->prepare("SELECT Name, Class FROM Results WHERE StudentID = ? LIMIT 1");
    $stmt->bind_param("s", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['student_id'] = $studentId;
        $_SESSION['student_name'] = $row['Name'];
        $_SESSION['student_class'] = $row['Class'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Student ID not found in records.";
    }
}

include 'header.php';
?>

<div class="glass-card">
    <h1 class="title">Student Portal</h1>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="student_id">Enrollment / Student ID</label>
            <input type="text" id="student_id" name="student_id" required placeholder="Enter your Student ID">
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>

<?php include 'footer.php'; ?>
