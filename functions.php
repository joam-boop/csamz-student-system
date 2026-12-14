<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    if (!$stored || !is_string($submitted) || !hash_equals($stored, $submitted)) {
        http_response_code(403);
        exit('Invalid request token. Please go back, refresh the page, and try again.');
    }
}

function student_input(): array
{
    return [
        'reg_number' => trim($_POST['reg_number'] ?? ''),
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'trade' => trim($_POST['trade'] ?? ''),
    ];
}

function validate_student(array $student): ?string
{
    foreach ($student as $value) {
        if ($value === '') {
            return 'Please fill in all required fields.';
        }
    }

    if (strlen($student['reg_number']) > 20) {
        return 'Registration number must not exceed 20 characters.';
    }

    if (strlen($student['full_name']) > 100) {
        return 'Full name must not exceed 100 characters.';
    }

    if (strlen($student['email']) > 100 || !filter_var($student['email'], FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address (maximum 100 characters).';
    }

    if (strlen($student['trade']) > 100) {
        return 'Trade must not exceed 100 characters.';
    }

    return null;
}

function is_duplicate_error(PDOException $exception): bool
{
    return $exception->getCode() === '23000';
}
