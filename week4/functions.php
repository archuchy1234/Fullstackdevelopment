
<?php

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDuration($weeks) {
    return (int) $weeks . ' weeks';
}

function getCoursesByLevel($courses, $level) {
    return array_values(array_filter($courses, function ($course) use ($level) {
        return $course['CourseLevel'] === $level;
    }));
}

function getCourseSummaries($courses) {
    $summaries = [];

    foreach ($courses as $course) {
        $summaries[] = $course['CourseName'] . ' - ' .
            formatDuration($course['CourseDuration']);
    }

    return $summaries;
}

function getTotalWeeks($courses) {
    return array_sum(array_column($courses, 'CourseDuration'));
}

function courseImage($filename) {
    if (empty($filename)) {
        return '';
    }

    return 'uploads/' . rawurlencode(basename($filename));
}

function validateCourse($title, $description, $level, $duration) {
    $errors = [];

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if (mb_strlen($description) > 5000) {
        $errors[] = 'Description is too long.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Select a valid course level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false ||
        (int) $duration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    return $errors;
}

function uploadCourseImage($file, &$errors) {
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return [null, null];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return [null, null];
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid uploaded file.';
        return [null, null];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return [null, null];
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $path = __DIR__ . '/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        $errors[] = 'The image could not be saved.';
        return [null, null];
    }

    return [$filename, $path];
}

function deleteCourseImage($filename) {
    if (empty($filename)) {
        return;
    }

    $path = __DIR__ . '/uploads/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}