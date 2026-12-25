<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$levelStmt = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
$levels = $levelStmt->fetchAll();
$validLevelIds = array_column($levels, 'LevelID');

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, DurationWeeks, LevelID, CourseImage
     FROM Course
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$courseName = $record['CourseName'];
$description = $record['Description'];
$durationWeeks = (string) $record['DurationWeeks'];
$levelId = (int) $record['LevelID'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = trim($_POST['duration_weeks'] ?? '');
    $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);
    $weeksInt = filter_var($durationWeeks, FILTER_VALIDATE_INT);

    if ($courseName === '' || mb_strlen($courseName) > 100) {
        $errors[] = 'Course name is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }
    if ($weeksInt === false || $weeksInt < 1) {
        $errors[] = 'Duration in weeks must be a positive whole number.';
    }
    if ($levelId === false || !in_array($levelId, $validLevelIds, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    $maxSize = 2 * 1024 * 1024; 
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                SET CourseName = :name,
                    Description = :desc,
                    DurationWeeks = :weeks,
                    LevelID = :level_id,
                    CourseImage = COALESCE(:image, CourseImage)
                WHERE CourseID = :id'
            );
            $stmt->execute([
                'name' => $courseName,
                'desc' => $description,
                'weeks' => $weeksInt,
                'level_id' => $levelId,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course | Study Space</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <header>
            <h1>Study Space</h1>
            <nav aria-label="main navigation">
                <ul>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>
        <h1>Edit Course</h1>
        <?php if ($errors): ?>
            <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <label for="course_name">Course Name</label>
            <input type="text" id="course_name" name="course_name" value="<?= htmlspecialchars($courseName) ?>">

            <label for="description">Description</label>
            <input type="text" id="description" name="description" value="<?= htmlspecialchars($description) ?>">

            <label for="duration_weeks">Duration (weeks)</label>
            <input type="number" id="duration_weeks" name="duration_weeks" min="1" step="1" value="<?= htmlspecialchars($durationWeeks) ?>">

            <label for="level_id">Level</label>
            <select id="level_id" name="level_id">
                <option value="">Select level</option>
                <?php foreach ($levels as $lvl): ?>
                    <option value="<?= (int) $lvl['LevelID'] ?>" <?= ((int) $levelId === (int) $lvl['LevelID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lvl['LevelName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="file">Image</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <button type="submit">Save changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>