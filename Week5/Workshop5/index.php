<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

// Function 1: Format the duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

// Function 2: Get courses by level
function getCoursesByLevel($courses, $level) {
    $beginnerCourses = [];

    foreach ($courses as $course) {
        if (($course["level"] ?? "") == $level) {
            $beginnerCourses[] = $course;
        }
    }

    return $beginnerCourses;
}

// Function 3: Get course summaries
function getCourseSummaries($courses) {
    $summaries = [];

    foreach ($courses as $course) {
        $title = $course["title"];
        $weeks = (int) ($course["length_weeks"] ?? 0);

        $summary = $title . " (" . formatDuration($weeks) . ")";
        $summaries[] = $summary;
    }

    return $summaries;
}

// Function 4: Calculate total study weeks
function getTotalWeeks($courses) {
    $totalWeeks = 0;

    foreach ($courses as $course) {
        $weeks = (int) ($course["length_weeks"] ?? 0);
        $totalWeeks = $totalWeeks + $weeks;
    }

    return $totalWeeks;
}

$stmt = $pdo->prepare(
    'SELECT r.resource_id, r.title, r.description, c.image, c.alt_text,
            l.level_name AS level, c.duration_weeks AS length_weeks
     FROM resources AS r
     LEFT JOIN courses AS c ON c.course_id = r.course_id
     LEFT JOIN levels AS l ON l.level_id = c.level_id
     ORDER BY r.resource_id DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($rows, "Beginner");
$courseSummaries = getCourseSummaries($rows);
$totalWeeks = getTotalWeeks($rows);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest | Student Learning Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#292343',
                        brand: '#7652c8',
                        lavender: '#f5f3ff'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-lavender text-ink antialiased">

<header class="sticky top-0 z-50 border-b border-violet-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-4 sm:px-8 md:flex-row">
        <h1 class="text-2xl font-extrabold tracking-tight text-brand">StudyNest</h1>
        <nav class="flex flex-wrap justify-center gap-2 text-sm font-semibold">
            <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="#home">Home</a>
            <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="#resources">Resources</a>
            <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="#courses">Courses</a>
            <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="#media">Media</a>
            <a class="rounded-lg bg-brand px-4 py-2 text-white shadow-sm transition hover:bg-violet-700" href="add.php">Add Resource</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="login.php">Login</a>
                <a class="rounded-lg px-3 py-2 text-slate-700 hover:bg-violet-50 hover:text-brand" href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:py-12">

    <!-- Home Section -->
    <section id="home" class="grid items-center gap-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-violet-100 md:grid-cols-2 md:p-10 lg:p-14">
        <div>
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-brand">Student learning hub</p>
        <h2 class="text-4xl font-extrabold leading-tight text-violet-950 sm:text-5xl">Learn smarter. Grow further.</h2>
        <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">
            Welcome to StudyNest, your student learning hub.
            Explore useful resources, develop new skills, and
            make your learning journey easier.
        </p>
        <a class="mt-7 inline-flex rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-violet-700" href="#courses">Explore courses</a>
        </div>
        <figure class="overflow-hidden rounded-2xl">
            <img
                src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1000"
                alt="Student studying at a desk"
                class="h-72 w-full object-cover sm:h-96"
            >
            <figcaption class="bg-violet-50 px-4 py-3 text-center text-sm text-slate-600">
                Your journey towards smarter learning starts here.
            </figcaption>
        </figure>
    </section>

    <!-- Resources Section -->
    <section id="resources" class="py-12">
        <div class="mb-6">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-brand">Explore</p>
            <h2 class="mt-2 text-3xl font-extrabold text-violet-950">Learning Resources</h2>
        </div>
        <div class="resource-container grid gap-5 md:grid-cols-3">
            <article class="resource rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-violet-950">Study Notes</h3>
                <p class="mt-3 leading-7 text-slate-600">
                    Access organised notes to understand important
                    topics and revise effectively.
                </p>
            </article>
            <article class="resource rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-violet-950">Learning Guides</h3>
                <p class="mt-3 leading-7 text-slate-600">
                    Follow simple guides that help you develop
                    knowledge and practical skills.
                </p>
            </article>
            <article class="resource rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-violet-950">Video Lessons</h3>
                <p class="mt-3 leading-7 text-slate-600">
                    Learn through videos and visual explanations
                    at your own pace.
                </p>
            </article>

        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-12">
        <div class="mb-6">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-brand">Catalog</p>
            <h2 class="mt-2 text-3xl font-extrabold text-violet-950">Featured Learning Paths</h2>
        </div>

        <div class="course-container resource-grid grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php if (!$rows): ?>
                <p class="rounded-xl border border-violet-100 bg-white p-6 text-slate-600">No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $row): ?>
                <article class="course card flex h-full flex-col overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm">
                    <?php if (!empty($row["image"]) && is_file(__DIR__ . '/uploads/' . basename($row["image"]))): ?>
                        <img
                            src="uploads/<?= rawurlencode(basename($row["image"])) ?>"
                            alt="<?= htmlspecialchars($row["alt_text"] ?? "") ?>"
                            class="h-48 w-full object-cover"
                        >
                    <?php endif; ?>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="text-xl font-bold text-violet-950"><?= htmlspecialchars($row["title"]) ?></h3>
                        <p class="mt-3 flex-1 leading-7 text-slate-600"><?= htmlspecialchars($row["description"] ?? "") ?></p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-bold text-violet-800"><?= htmlspecialchars($row["level"] ?? "") ?></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700"><?= htmlspecialchars(formatDuration((int) ($row["length_weeks"] ?? 0))) ?></span>
                        </div>
                        <div class="card-actions mt-5 flex gap-2 border-t border-violet-100 pt-4">
                            <a class="rounded-lg border border-violet-200 px-3 py-2 text-sm font-bold text-violet-700 hover:bg-violet-50" href="edit.php?id=<?= (int) $row['resource_id'] ?>">Edit</a>
                            <a class="rounded-lg border border-red-200 px-3 py-2 text-sm font-bold text-red-600 hover:bg-red-50" href="delete.php?id=<?= (int) $row['resource_id'] ?>">Delete</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Sidebar -->
    <aside class="grid gap-5 md:grid-cols-2">
        <div class="rounded-2xl bg-violet-950 p-6 text-white">
        <h2 class="text-xl font-bold">Study Tip</h2>
        <p class="mt-3 leading-7 text-violet-100">
            Take regular breaks while studying to stay focused
            and improve your productivity.
        </p>
        </div>
        <div class="rounded-2xl border border-violet-100 bg-white p-6">
        <h2 class="text-xl font-bold text-violet-950">Notice Board</h2>
        <p class="mt-3 leading-7 text-slate-600">
            Keep checking StudyNest for new learning resources
            and updates.
        </p>
        </div>
    </aside>

    <!-- Beginner Courses -->
    <section id="beginner-courses" class="py-12">
        <h2 class="mb-6 text-3xl font-extrabold text-violet-950">Beginner Courses</h2>

        <div class="course-container grid gap-5 md:grid-cols-2">
            <?php if (!$beginnerCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                    <h3 class="text-xl font-bold text-violet-950"><?= htmlspecialchars($course["title"]) ?></h3>
                    <p class="mt-3 text-slate-600"><?= htmlspecialchars($course["description"] ?? "") ?></p>
                    <div class="mt-4 flex gap-2">
                        <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-bold text-violet-800"><?= htmlspecialchars($course["level"] ?? "") ?></span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700"><?= htmlspecialchars(formatDuration((int) ($course["length_weeks"] ?? 0))) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Course Summary -->
    <section id="course-summary" class="py-12">
        <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
        <h2 class="text-3xl font-extrabold text-violet-950">Course at a Glance</h2>

        <ul class="mt-5 grid gap-2 text-slate-600 sm:grid-cols-2">
            <?php foreach ($courseSummaries as $summary): ?>
                <li class="rounded-lg bg-violet-50 px-4 py-3"><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>

        <p class="mt-5 font-bold text-brand">
            Total study time:
            <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
        </p>
        </div>
    </section>

    <!-- Media Section -->
    <section id="media" class="py-12">
        <h2 class="mb-6 text-3xl font-extrabold text-violet-950">Learning Media</h2>
        <div class="grid gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-violet-100 bg-white p-5">
        <h3 class="mb-4 text-xl font-bold text-violet-950">Video Lesson</h3>
        <video controls class="aspect-video w-full rounded-xl bg-slate-900">
            <source
                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                type="video/mp4"
            >
            Your browser does not support the video element.
        </video>
        </div>
        <div class="rounded-2xl border border-violet-100 bg-white p-5">
        <h3 class="mb-4 text-xl font-bold text-violet-950">Audio Lesson</h3>
        <audio controls class="w-full">
           <source src="horse.ogg" type="audio/ogg">
           <source src="horse.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
        </div>
        </div>
    </section>

</main>

<footer class="bg-violet-950 px-5 py-8 text-center text-violet-100">
    <p>&copy; <?= date('Y') ?> StudyNest. All rights reserved.</p>
</footer>

</body>
</html>