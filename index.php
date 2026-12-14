<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

$flash = get_flash();
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM students
         WHERE reg_number LIKE ? OR full_name LIKE ? OR trade LIKE ?
         ORDER BY created_at DESC, id DESC"
    );
    $term = '%' . $search . '%';
    $stmt->execute([$term, $term, $term]);
    $students = $stmt->fetchAll();
} else {
    $stmt = $conn->query("SELECT * FROM students ORDER BY created_at DESC, id DESC");
    $students = $stmt->fetchAll();
}

$totalStudents = (int)$conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CSAMZ TSS Student Management System">
    <title>Student Management | CSAMZ TSS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="index.php">
            <span class="brand-mark">C</span>
            <span><strong>CSAMZ</strong><small>STUDENT SYSTEM</small></span>
        </a>

        <div class="sidebar-label">WORKSPACE</div>
        <nav class="side-nav" aria-label="Main navigation">
            <a class="nav-link active" href="index.php"><span class="nav-icon">▦</span> Dashboard</a>
            <a class="nav-link" href="#register"><span class="nav-icon">＋</span> Register student</a>
            <a class="nav-link" href="#student-records"><span class="nav-icon">▤</span> Student records</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="school-avatar">SA</div>
            <div><strong>School Administration</strong><small>CSAMZ TSS</small></div>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <div class="eyebrow">COLLEGIO SANTO ANTONIO MARIA ZACCARIA TSS</div>
                <h1>Student Management</h1>
                <p class="muted">Manage student information in one simple workspace.</p>
            </div>
            <div class="topbar-tag"><span class="status-dot"></span> Administration portal</div>
        </header>

        <section class="hero">
            <div class="hero-content">
                <span class="hero-kicker">CSAMZ TSS · DIGITAL RECORDS</span>
                <h2>Welcome to your student workspace.</h2>
                <p>Register, find and maintain student records efficiently.</p>
                <a class="hero-button" href="#register">＋ Register a student</a>
            </div>
            <div class="hero-decoration" aria-hidden="true">
                <div class="hero-circle circle-one"></div>
                <div class="hero-circle circle-two"></div>
                <div class="hero-card">
                    <span class="hero-card-icon">▤</span>
                    <strong>Student records</strong>
                    <small>Organized in one place</small>
                </div>
            </div>
        </section>

        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>" role="alert">
                <span class="alert-symbol"><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon pink">♙</div>
                <div><span class="stat-label">Total registered students</span><strong class="stat-number"><?= $totalStudents ?></strong><span class="stat-note">All records in the database</span></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon purple">⌕</div>
                <div><span class="stat-label">Search records</span><strong class="stat-number">Quick</strong><span class="stat-note">Find by name, number or trade</span></div>
            </article>
        </section>

        <section class="panel" id="register">
            <div class="panel-heading">
                <div>
                    <span class="section-kicker">NEW RECORD</span>
                    <h2>Register a student</h2>
                    <p class="muted">Enter the student's details in the form below.</p>
                </div>
                <span class="step-pill">01 / REGISTRATION</span>
            </div>

            <form action="create.php" method="POST" class="student-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="reg_number">Registration number <span>*</span></label>
                        <input type="text" id="reg_number" name="reg_number" maxlength="20"
                               placeholder="e.g. CSAMZ-2026-01" required>
                    </div>
                    <div class="form-group">
                        <label for="full_name">Student full name <span>*</span></label>
                        <input type="text" id="full_name" name="full_name" maxlength="100"
                               placeholder="Enter full name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email address <span>*</span></label>
                        <input type="email" id="email" name="email" maxlength="100"
                               placeholder="student@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="trade">Trade / Department <span>*</span></label>
                        <select id="trade" name="trade" required>
                            <option value="">Choose a trade</option>
                            <option>Software Development</option>
                            <option>Networking</option>
                            <option>Accounting</option>
                            <option>Computer System and Architecture</option>
                            <option>Building Construction</option>
                            <option>Plumbing Technology</option>
                            <option>Wood Technology</option>
                        </select>
                    </div>
                </div>
                <div class="form-footer">
                    <span class="required-note"><span>*</span> Required fields</span>
                    <button type="reset" class="button button-light">Clear form</button>
                    <button type="submit" class="button button-primary">Save student <span>→</span></button>
                </div>
            </form>
        </section>

        <section class="panel records-panel" id="student-records">
            <div class="panel-heading records-heading">
                <div>
                    <span class="section-kicker">DATABASE</span>
                    <h2>Student records</h2>
                    <p class="muted">Browse and manage registered students.</p>
                </div>
                <span class="count-pill"><?= count($students) ?> shown</span>
            </div>

            <form action="index.php" method="GET" class="search-form">
                <div class="search-input-wrap">
                    <span class="search-icon">⌕</span>
                    <input type="search" name="search" value="<?= e($search) ?>"
                           placeholder="Search registration number, student name or trade..."
                           aria-label="Search students">
                </div>
                <button type="submit" class="button button-dark">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="button button-light" href="index.php">Clear</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>STUDENT</th>
                        <th>REGISTRATION NO.</th>
                        <th>TRADE</th>
                        <th>DATE REGISTERED</th>
                        <th>ACTIONS</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($students): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td class="id-cell">#<?= e($student['id']) ?></td>
                                <td>
                                    <div class="student-cell">
                                        <span class="student-avatar"><?= e(strtoupper(substr($student['full_name'], 0, 1))) ?></span>
                                        <span><strong><?= e($student['full_name']) ?></strong><small><?= e($student['email']) ?></small></span>
                                    </div>
                                </td>
                                <td><span class="reg-code"><?= e($student['reg_number']) ?></span></td>
                                <td><?= e($student['trade']) ?></td>
                                <td><?= e(date('d M Y', strtotime($student['created_at']))) ?></td>
                                <td class="actions-cell">
                                    <a class="action-link edit-link" href="edit.php?id=<?= (int)$student['id'] ?>">Edit</a>
                                    <form action="delete.php" method="POST" class="inline-form"
                                          onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                                        <button type="submit" class="action-link delete-link">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="empty-state">
                            <span class="empty-icon">▤</span>
                            <strong><?= $search !== '' ? 'No matching students found' : 'No students registered yet' ?></strong>
                            <small><?= $search !== '' ? 'Try another name, registration number or trade.' : 'Use the registration form above to add the first student.' ?></small>
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-foot">
                <span>Showing <?= count($students) ?> record(s)</span>
                <span>Sorted by newest registration first</span>
            </div>
        </section>

        <footer class="page-footer">© <?= date('Y') ?> CSAMZ TSS · Student Management System</footer>
    </main>
</div>
</body>
</html>
