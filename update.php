<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid student record.');
    redirect('index.php');
}

$student = student_input();
$error = validate_student($student);

if ($error !== null) {
    set_flash('error', $error);
    redirect('edit.php?id=' . $id);
}

try {
    $stmt = $conn->prepare(
        'UPDATE students
         SET reg_number = ?, full_name = ?, email = ?, trade = ?
         WHERE id = ?'
    );
    $stmt->execute([
        $student['reg_number'],
        $student['full_name'],
        $student['email'],
        $student['trade'],
        $id
    ]);

    set_flash('success', 'Student details updated successfully.');
    redirect('index.php#student-records');
} catch (PDOException $exception) {
    if (is_duplicate_error($exception)) {
        $checkReg = $conn->prepare('SELECT id FROM students WHERE reg_number = ? AND id <> ?');
        $checkReg->execute([$student['reg_number'], $id]);
        if ($checkReg->fetch()) {
            set_flash('error', 'That registration number belongs to another student.');
        } else {
            set_flash('error', 'That email address belongs to another student.');
        }
    } else {
        set_flash('error', 'Unable to update the student. Please try again.');
    }
    redirect('edit.php?id=' . $id);
}
