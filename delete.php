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

$stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    set_flash('success', 'Student record deleted successfully.');
} else {
    set_flash('error', 'Student record was not found or has already been deleted.');
}

redirect('index.php#student-records');
