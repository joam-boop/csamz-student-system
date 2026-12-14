<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('error', 'Please select a valid student record.');
    redirect('index.php');
}

$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student record was not found.');
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | CSAMZ TSS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="form-page">
<div class="form-page-shell">
    <a href="index.php" class="back-link">← Back to dashboard</a>
    <section class="panel standalone-panel">
        <div class="panel-heading">
            <div>
                <span class="section-kicker">UPDATE RECORD #<?= (int)$student['id'] ?></span>
                <h2>Edit student details</h2>
                <p class="muted">Make the required changes and save the record.</p>
            </div>
            <span class="step-pill">EDIT STUDENT</span>
        </div>
        <form action="update.php" method="POST" class="student-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label for="reg_number">Registration number <span>*</span></label>
                    <input id="reg_number" name="reg_number" maxlength="20" required value="<?= e($student['reg_number']) ?>">
                </div>
                <div class="form-group">
                    <label for="full_name">Student full name <span>*</span></label>
                    <input id="full_name" name="full_name" maxlength="100" required value="<?= e($student['full_name']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email address <span>*</span></label>
                    <input type="email" id="email" name="email" maxlength="100" required value="<?= e($student['email']) ?>">
                </div>
                <div class="form-group">
                    <label for="trade">Trade / Department <span>*</span></label>
                    <input id="trade" name="trade" maxlength="100" required value="<?= e($student['trade']) ?>">
                </div>
            </div>
            <div class="form-footer">
                <a href="index.php" class="button button-light">Cancel</a>
                <button type="submit" class="button button-primary">Save changes <span>→</span></button>
            </div>
        </form>
    </section>
</div>
</body>
</html>
