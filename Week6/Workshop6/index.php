<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

// Function 1: Format duration
function formatDuration($weeks)
{
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

// Function 2: Get courses by level
function getCoursesByLevel($courses, $level)
{
    $beginnerCourses = [];

    foreach ($courses as $course) {
        if (($course["level"] ?? "") == $level) {
            $beginnerCourses[] = $course;
        }
    }

    return $beginnerCourses;
}

// Function 3: Get course summaries
function getCourseSummaries($courses)
{
    $summaries = [];

    foreach ($courses as $course) {
        $title = $course["title"];
        $weeks = (int) ($course["length_weeks"] ?? 0);

        $summaries[] = $title . " (" . formatDuration($weeks) . ")";
    }

    return $summaries;
}

// Function 4: Calculate total study weeks
function getTotalWeeks($courses)
{
    $totalWeeks = 0;

    foreach ($courses as $course) {
        $weeks = (int) ($course["length_weeks"] ?? 0);
        $totalWeeks = $totalWeeks + $weeks;
    }

    return $totalWeeks;
}

// Get courses from database
$stmt = $pdo->prepare(
    "SELECT r.resource_id, r.title, r.description,
            c.image, c.alt_text,
            l.level_name AS level,
            c.duration_weeks AS length_weeks
     FROM resources AS r
     LEFT JOIN courses AS c ON c.course_id = r.course_id
     LEFT JOIN levels AS l ON l.level_id = c.level_id
     ORDER BY r.resource_id DESC"
);

$stmt->execute();
$rows = $stmt->fetchAll();

// Prepare course information
$beginnerCourses = getCoursesByLevel($rows, "Beginner");

$courseSummaries = getCourseSummaries($rows);

$totalWeeks = getTotalWeeks($rows);

// Check uploaded images
foreach ($rows as &$row) {
    $row['image_exists'] = !empty($row['image']) &&
        is_file(__DIR__ . '/uploads/' . basename($row['image']));
}
unset($row);

// Display the Blade page
echo $blade->run('home', [
    'rows' => $rows,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks
]);

?>
