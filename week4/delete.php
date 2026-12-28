<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, CourseImage
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $del = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        deleteCourseImage($record['CourseImage']);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Courses - sunshine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="branding">
        <h1>sunshine</h1>
        <p>Your Gateway to Smart Learning</p>
    </div>
</header>

<main class="form-container">

    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= e($record['CourseName']) ?></strong>?
    </p>

    <form method="post">
        <button type="submit" class="delete-button">
            Yes, Delete
        </button>

        <a href="index.php">Cancel</a>
    </form>

</main>

</body>
</html>