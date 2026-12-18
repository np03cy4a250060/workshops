
<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Algebra Basics",
        "description" => "Equations, expressions and factorising with worked examples.",
        "image" => "maths.jpg",
        "alt" => "Notebook with algebra equations and a calculator",
        "category" => [
            "Subject" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Science Essentials",
        "description" => "Physics, chemistry and biology explained simply.",
        "image" => "science.jpg",
        "alt" => "Science lab table with test tubes and a microscope",
        "category" => [
            "Subject" => "Science",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Intro to Programming",
        "description" => "Learn how computers work and write your first program.",
        "image" => "computing.jpg",
        "alt" => "Laptop screen showing lines of programming code",
        "category" => [
            "Subject" => "Computing",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Geometry and Statistics",
        "description" => "Shapes, angles, averages and reading data.",
        "image" => "maths.jpg",
        "alt" => "Notebook with algebra equations and a calculator",
        "category" => [
            "Subject" => "Mathematics",
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Chemistry in Practice",
        "description" => "Reactions, the periodic table and simple experiments.",
        "image" => "science.jpg",
        "alt" => "Science lab table with test tubes and a microscope",
        "category" => [
            "Subject" => "Science",
            "Level" => "Intermediate",
            "Length" => "4 weeks"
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
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>StudyHub – Student Learning Resource Platform</title>

    <link rel="stylesheet" href="index.css">
</head>

<body>

<header class="site-header">

    <a class="brand" href="#top">StudyHub</a>

    <nav aria-label="Main navigation">
        <ul class="nav-list">
            <li><a href="#subjects">Subjects</a></li>
            <li><a href="#media">Watch &amp; Listen</a></li>
            <li><a href="#library">Library</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

</header>

<main id="top" class="layout">

    <div class="content">

        <!-- Hero Section -->
        <section class="hero">

            <div class="hero-text">

                <h1>Learn anything, one subject at a time.</h1>

                <p>
                    Free notes, video lessons and podcasts for students.
                    Pick a subject and start learning.
                </p>

                <div class="btn-group">

                    <a class="btn btn-primary" href="#subjects">
                        Browse subjects
                    </a>

                    <a class="btn btn-outline" href="#library">
                        Open library
                    </a>

                </div>

            </div>

            <figure>

                <img
                    src="hero.jpg"
                    alt="Students studying together at a table with books and laptops"
                >

                <figcaption>
                    Studying together makes hard topics easier.
                </figcaption>

            </figure>

        </section>

        <!-- Subjects Section -->
        <section id="subjects">

            <h2>Subjects</h2>

            <div class="card-grid">

                <article class="card">

                    <img
                        src="maths.jpg"
                        alt="Notebook with algebra equations and a calculator"
                    >

                    <h3>Mathematics</h3>

                    <p>
                        Algebra, geometry and statistics with worked examples.
                    </p>

                </article>

                <article class="card">

                    <img
                        src="science.jpg"
                        alt="Science lab table with test tubes and a microscope"
                    >

                    <h3>Science</h3>

                    <p>
                        Physics, chemistry and biology explained simply.
                    </p>

                </article>

                <article class="card">

                    <img
                        src="computing.jpg"
                        alt="Laptop screen showing lines of programming code"
                    >

                    <h3>Computing</h3>

                    <p>
                        Learn how computers work and write your first program.
                    </p>

                </article>

            </div>

        </section>

        <!-- Watch and Listen Section -->
        <section id="media">

            <h2>Watch and listen</h2>

            <div class="media-row">

                <article class="media-box">

                    <h3>Video: Solving equations</h3>

                    <iframe
                        src="https://www.youtube.com/embed/VidnbCEOGdg"
                        title="Solving equations video lesson"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>

                    <p>
                        A short walkthrough of solving a linear equation.
                    </p>

                </article>

                <article class="media-box">

                    <h3>Podcast: Smart study habits</h3>

                    <audio controls preload="none">

                        <source
                            src="media/podcast.mp3"
                            type="audio/mpeg"
                        >

                        Your browser does not support the audio element.

                    </audio>

                    <p>
                        Tips for planning revision and staying focused.
                    </p>

                </article>

            </div>

        </section>

        <!-- Study Library Section -->
        <section id="library">

            <h2>Study library</h2>

            <div class="resource-grid">

                <article class="resource">

                    <h3>Useful websites</h3>

                    <ul>

                        <li>
                            <a
                                href="https://www.khanacademy.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Khan Academy
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://www.bbc.co.uk/bitesize"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                BBC Bitesize
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://www.w3schools.com/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                W3Schools
                            </a>
                        </li>

                    </ul>

                </article>

                <article class="resource">

                    <h3>Past papers and quizzes</h3>

                    <p>
                        Practise with previous exam papers and short quizzes.
                        Every answer comes with a clear explanation.
                    </p>

                </article>

            </div>

        </section>

        <!-- Featured Courses Section -->
        <section id="courses">

            <h2>Featured courses</h2>

            <div class="card-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        <img
                            src="<?php echo htmlspecialchars($course['image']); ?>"
                            alt="<?php echo htmlspecialchars($course['alt']); ?>"
                        >

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <p>
                            <strong>Subject:</strong>
                            <?php echo htmlspecialchars($course['category']['Subject']); ?>
                        </p>

                        <p>
                            <strong>Level:</strong>
                            <?php echo htmlspecialchars($course['category']['Level']); ?>
                        </p>

                        <p>
                            <strong>Length:</strong>
                            <?php echo htmlspecialchars($course['category']['Length']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Beginner Courses -->
        <section id="beginner-courses">

            <h2>Beginner courses</h2>

            <ul>

                <?php foreach ($beginnerCourses as $course): ?>

                    <li>
                        <?php echo htmlspecialchars($course['title']); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>

        <!-- Course Summaries -->
        <section id="course-summaries">

            <h2>Course summaries</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?php echo htmlspecialchars($summary); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

            <p>
                <strong>Total course duration:</strong>
                <?php echo htmlspecialchars((string) $totalWeeks); ?> weeks
            </p>

        </section>

    </div>

    <!-- Sidebar -->
    <aside class="sidebar" aria-label="Announcements and tips">

        <section>

            <h2>Announcements</h2>

            <ul>

                <li><strong>1 Dec:</strong> Maths revision workshop</li>

                <li><strong>5 Dec:</strong> Science quiz opens</li>

                <li><strong>10 Dec:</strong> Essay clinic</li>

            </ul>

        </section>

        <section>

            <h2>Study tip</h2>

            <p>
                Study for 25 minutes, then rest for 5.
                Short breaks help you remember more.
            </p>

        </section>

    </aside>

</main>

<!-- Footer -->
<footer id="contact" class="site-footer">

    <section>

        <h2>StudyHub</h2>

        <p>A free learning space for students.</p>

    </section>

    <section>

        <h2>Contact</h2>

        <p>help@studyhub.example</p>

        <p>Kathmandu, Nepal</p>

    </section>

    <p class="copy">
        &copy; 2026 StudyHub
    </p>

</footer>

</body>
</html>
