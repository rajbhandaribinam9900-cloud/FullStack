<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseName, CourseImage FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Course | Study Space</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
            <h1>Study Space</h1>
            <nav aria-label="main navigation">
                <ul>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>
    <main>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseName']) ?></strong>?</p>
        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>