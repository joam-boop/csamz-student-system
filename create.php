<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

verify_csrf();
$student = student_input();
$error = validate_student($student);

if ($error !== null) {
    set_flash('error', $error);
    redirect('index.php#register');
}

try {
    $stmt = $conn->prepare(
        'INSERT INTO students (reg_number, full_name, email, trade) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $student['reg_number'],
        $student['full_name'],
        $student['email'],
        $student['trade']
    ]);

    set_flash('success', 'Student registered successfully.');
    redirect('index.php#student-records');
} catch (PDOException $exception) {
    if (is_duplicate_error($exception)) {
        // Identify which unique field is already in use.
        $checkReg = $conn->prepare('SELECT id FROM students WHERE reg_number = ?');
        $checkReg->execute([$student['reg_number']]);
        if ($checkReg->fetch()) {
            set_flash('error', 'That registration number already exists. Please use another one.');
        } else {
            set_flash('error', 'That email address is already registered. Please use another one.');
        }
    } else {
        set_flash('error', 'Unable to register the student. Please try again.');
    }
    redirect('index.php#register');
}
