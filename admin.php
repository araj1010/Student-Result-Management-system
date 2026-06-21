<?php
require_once 'config.php';

// In a real system, there should be admin authentication here.
// For simplicity in this assignment, it's open or has a hardcoded passcode.

$message = '';
$error = '';

if (isset($_GET['success'])) {
    $message = "Results successfully uploaded and parsed into the database.";
}
if (isset($_GET['err'])) {
    $error = htmlspecialchars($_GET['err']);
}

include 'header.php';
?>

<div class="glass-card wide">
    <h1 class="title">Administrative Panel</h1>
    
    <p>Upload the official University Results PDF. Ensure the PDF contains tabular data with the following column structure:</p>
    <div style="background: rgba(0,0,0,0.3); padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; font-family: monospace; color: var(--text-muted);">
        StudentID | Name | Class | Semester | Subject 1 | Subject 2 | Subject 3 | Subject 4 | Subject 5
    </div>

    <?php if($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="upload.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="result_pdf">Select Result PDF</label>
            <input type="file" id="result_pdf" name="result_pdf" accept="application/pdf" required>
        </div>
        <button type="submit" class="btn">Upload and Process Results</button>
    </form>
</div>

<?php include 'footer.php'; ?>
