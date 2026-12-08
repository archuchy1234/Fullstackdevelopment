<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, Flexbox, Grid, responsive design and website development.",
        "image" => "images/course1.png",
        "alt" => "Web Development Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Data Science",
        "description" => "Explore data analysis, visualization, statistics and machine learning concepts.",
        "image" => "images/course2.png",
        "alt" => "Data Science Course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],
    [
        "title" => "Academic Skills",
        "description" => "Develop communication, research, writing and presentation skills.",
        "image" => "images/course3.png",
        "alt" => "Academic Skills Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sunshine Learning Platform</title>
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
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#community">Community</a></li>
        <li><a href="#notes">Notes</a></li>
        <li><a href="#assignments">Assignments</a></li>
        <li><a href="#library">Library</a></li>
        <li><a href="#exam">Exams</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<section class="layout">

<main>

<section id="home" class="hero">
    <h2>Welcome to sunshine</h2>

    <p>
        sunshine is a student learning platform providing
        study materials, online resources, announcements,
        and academic support.
    </p>
</section>

<section id="courses">
    <h2>Featured Courses</h2>

    <div class="course-grid">

        <?php foreach($featuredCourses as $course): ?>

        <article class="card">

            <img src="<?= $course['image']; ?>" alt="<?= $course['alt']; ?>">

            <h3><?= $course['title']; ?></h3>

            <p><?= $course['description']; ?></p>

            <p>
                <strong>Level:</strong>
                <?= $course['category']['Level']; ?>
            </p>

            <p>
                <strong>Duration:</strong>
                <?= formatDuration($course['category']['Length']); ?>
            </p>

        </article>

        <?php endforeach; ?>

    </div>
</section>

<section id="beginner-courses">

    <h2>Beginner Courses</h2>

    <div class="course-grid">

        <?php foreach($beginnerCourses as $course): ?>

        <article class="card">

            <img src="<?= $course['image']; ?>" alt="<?= $course['alt']; ?>">

            <h3><?= $course['title']; ?></h3>

            <p><?= $course['description']; ?></p>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<section id="course-summary">

    <h2>Course At A Glance</h2>

    <ul>

        <?php foreach($courseSummaries as $summary): ?>

        <li><?= $summary; ?></li>

        <?php endforeach; ?>

    </ul>

</section>

<section id="total-study-time">

    <h2>Total Study Time</h2>

    <p>
        <strong><?= formatDuration($totalWeeks); ?></strong>
    </p>

</section>

<section id="resources">

    <h2>Learning Resources</h2>

    <article>
        <h3>Study Materials</h3>

        <ul>
            <li>Lecture Notes</li>
            <li>E-Books</li>
            <li>Research Articles</li>
            <li>Past Question Papers</li>
            <li>Tutorial Guides</li>
        </ul>
    </article>

</section>

<section id="community">

    <h2>Student Community</h2>

    <figure>
        <img src="images/students.png" alt="Students collaborating together">

        <figcaption>
            Students sharing ideas and collaborating on projects.
        </figcaption>
    </figure>

    <p>
        Connect with fellow students, participate in educational
        discussions, collaborate on projects, and share valuable
        learning resources with the BrightPath community.
    </p>

</section>

<section id="notes">

    <h2>Download Notes</h2>

    <ul>
        <li>HTML Fundamentals</li>
        <li>CSS Design Notes</li>
        <li>JavaScript Introduction</li>
        <li>Database Basics</li>
        <li>Research Methods</li>
    </ul>

</section>

<section id="assignments">

    <h2>Assignments</h2>

    <article>

        <h3>Current Tasks</h3>

        <ol>
            <li>Create Personal Portfolio Website</li>
            <li>Analyze Sample Dataset</li>
            <li>Prepare Presentation Slides</li>
            <li>Submit Research Report</li>
        </ol>

    </article>

</section>

<section id="library">

    <h2>Digital Library</h2>

    <ul>
        <li>E-Books Collection</li>
        <li>Research Journals</li>
        <li>Academic References</li>
        <li>Past Exam Papers</li>
    </ul>

</section>

<section id="exam">

    <h2>Exam Schedule</h2>

    <ul>
        <li>Web Development - 10 January</li>
        <li>Data Science - 12 January</li>
        <li>Academic Skills - 15 January</li>
    </ul>

</section>

<section id="announcements">

    <h2>Latest Announcements</h2>

    <article>
        <h3>HTML & CSS Workshop</h3>
        <p>Registration is now open for all students.</p>
    </article>

    <article>
        <h3>Library Update</h3>
        <p>New e-books and research journals have been added.</p>
    </article>

    <article>
        <h3>Career Guidance Seminar</h3>
        <p>Learn about internships and professional development opportunities.</p>
    </article>

</section>

</main>

<aside>

    <h2>Quick Links</h2>

    <ul>
        <li><a href="#notes">Download Notes</a></li>
        <li><a href="#assignments">Assignments</a></li>
        <li><a href="#community">Student Forum</a></li>
        <li><a href="#library">Library Access</a></li>
        <li><a href="#exam">Exam Schedule</a></li>
    </ul>

    <h2>Upcoming Events</h2>

    <ul>
        <li>HTML Workshop</li>
        <li>Research Seminar</li>
        <li>Programming Contest</li>
        <li>Career Guidance Session</li>
    </ul>

    <h2>Study Tips</h2>

    <ol>
        <li>Create a study timetable.</li>
        <li>Review notes daily.</li>
        <li>Practice consistently.</li>
        <li>Take short breaks.</li>
        <li>Ask questions whenever needed.</li>
    </ol>

</aside>

</section>

<footer id="contact">

    <h3>sunshine Learning Platform</h3>

    <p>Email: support@sunshine.com</p>

    <p>
        Follow Us:
        <a href="#">Facebook</a> |
        <a href="#">LinkedIn</a> |
        <a href="#">YouTube</a>
    </p>

    <p>&copy; 2026 sunshine. All Rights Reserved.</p>

</footer>

</body>
</html>