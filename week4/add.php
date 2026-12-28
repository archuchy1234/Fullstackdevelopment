
<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$errors = [];

$title = '';
$description = '';
$level = 'Beginner';
$duration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    $errors = validateCourse($title, $description, $level, $duration);

    $imageFile = null;
    $imagePath = null;

    if (!$errors) {

        [$imageFile, $imagePath] = uploadCourseImage(
            $_FILES['file'] ?? null,
            $errors
        );

        if (!$errors) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO Courses
                    (CourseTitle, Description, CourseLevel,
                     CourseDuration, CourseImage)
                     VALUES
                    (:title, :description, :level, :duration, :image)'
                );

                $stmt->execute([
                    'title' => $title,
                    'description' => $description,
                    'level' => $level,
                    'duration' => (int) $duration,
                    'image' => $imageFile
                ]);

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {
                if ($imagePath !== null && is_file($imagePath)) {
                    unlink($imagePath);
                }

                error_log($e->getMessage());
                $errors[] = 'The course could not be saved.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - sunshine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="branding">
        <h1>sunshine</h1>
        <p>Your Gateway to Smart Learning</p>
    </div>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="add.php">Add Course</a></li>
    </ul>
</nav>

<main class="form-container">

    <h2>Add Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Course Title</label>
        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            value="<?= e($title) ?>"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
        ><?= e($description) ?></textarea>

        <label for="level">Course Level</label>
        <select id="level" name="level">
            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>
                <option value="<?= e($option) ?>"
                    <?= $level === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="duration">Duration (Weeks)</label>
        <input
            type="number"
            id="duration"
            name="duration"
            min="1"
            step="1"
            value="<?= e($duration) ?>"
            required
        >

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Add Course</button>
        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>