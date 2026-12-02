<?php
// Function 1: Format the duration
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Function 2: Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Function 3: Get course summaries
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Function 4: Calculate total study weeks
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

// Course data
$featuredCourses = [
    [
        "title" => "Introduction to Web Development",
        "description" => "Learn the foundations of HTML and CSS and start building your own websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800",
        "alt" => "Laptop displaying a web development workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Study Skills & Time Management",
        "description" => "Develop effective study habits and learn how to manage your time.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800",
        "alt" => "Notebook and pen on a desk",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Introduction to Programming",
        "description" => "Explore programming concepts and develop your problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

// Call the reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest | Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyNest</h1>

    <nav>
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#courses">Courses</a>
        <a href="#media">Media</a>
    </nav>
</header>

<main>

    <!-- Home Section -->
    <section id="home">
        <h2>Learn smarter. Grow further.</h2>

        <p>
            Welcome to StudyNest, your student learning hub.
            Explore useful resources, develop new skills, and
            make your learning journey easier.
        </p>

        <figure>
            <img
                src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1000"
                alt="Student studying at a desk"
            >
            <figcaption>
                Your journey towards smarter learning starts here.
            </figcaption>
        </figure>
    </section>

    <!-- Resources Section -->
    <section id="resources">
        <h2>Learning Resources</h2>

        <div class="resource-container">

            <article class="resource">
                <h3>Study Notes</h3>
                <p>
                    Access organised notes to understand important
                    topics and revise effectively.
                </p>
            </article>

            <article class="resource">
                <h3>Learning Guides</h3>
                <p>
                    Follow simple guides that help you develop
                    knowledge and practical skills.
                </p>
            </article>

            <article class="resource">
                <h3>Video Lessons</h3>
                <p>
                    Learn through videos and visual explanations
                    at your own pace.
                </p>
            </article>

        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses">
        <h2>Featured Learning Paths</h2>

        <div class="course-container">

            <?php foreach ($featuredCourses as $course): ?>
                <article class="course">
                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <span>
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>

                    <p>
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>
                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- Sidebar -->
    <aside>
        <h2>Study Tip</h2>
        <p>
            Take regular breaks while studying to stay focused
            and improve your productivity.
        </p>

        <h2>Notice Board</h2>
        <p>
            Keep checking StudyNest for new learning resources
            and updates.
        </p>
    </aside>

    <!-- Beginner Courses -->
    <section id="beginner-courses">
        <h2>Beginner Courses</h2>

        <div class="course-container">

            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course">
                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <span>
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>

                    <p>
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>
                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- Course Summary -->
    <section id="course-summary">
        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>

        <p>
            Total study time:
            <?= formatDuration($totalWeeks) ?>
        </p>
    </section>

    <!-- Media Section -->
    <section id="media">
        <h2>Learning Media</h2>

        <h3>Video Lesson</h3>

        <video controls width="400">
            <source
                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                type="video/mp4"
            >
            Your browser does not support the video element.
        </video>

        <h3>Audio Lesson</h3>

        <audio controls>
            <source src="audio/audio.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
    </section>

</main>

<footer>
    <p>&copy; 2026 StudyNest. All rights reserved.</p>
</footer>

</body>
</html>
