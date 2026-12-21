<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/image_upload.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    header('Location: index.php');
    exit;
}

$errors = [];
$title = $resource['title'];
$courseId = (string) $resource['course_id'];
$typeId = (string) $resource['type_id'];
$description = $resource['description'] ?? '';
$courseImageQuery = $pdo->prepare('SELECT image FROM courses WHERE course_id = :id');
$courseImageQuery->execute(['id' => $courseId]);
$courseImage = $courseImageQuery->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = trim($_POST['course_id'] ?? '');
    $typeId = trim($_POST['type_id'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseImage = null;

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    $validCourseId = filter_var($courseId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($validCourseId === false) {
        $errors[] = 'Course ID must be a positive whole number.';
    } else {
        $checkCourse = $pdo->prepare('SELECT image FROM courses WHERE course_id = :id');
        $checkCourse->execute(['id' => $validCourseId]);
        $course = $checkCourse->fetch();
        if (!$course) {
            $errors[] = 'Selected Course ID does not exist.';
        } else {
            $courseImage = $course['image'];
        }
    }

    $validTypeId = filter_var($typeId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($validTypeId === false) {
        $errors[] = 'Type ID must be a positive whole number.';
    } else {
        $checkType = $pdo->prepare('SELECT 1 FROM resource_types WHERE type_id = :id');
        $checkType->execute(['id' => $validTypeId]);
        if (!$checkType->fetch()) {
            $errors[] = 'Selected Type ID does not exist in resource types.';
        }
    }

    $uploadedImage = null;
    if (!$errors && isset($_FILES['course_image'])) {
        try {
            $uploadedImage = storeCourseImage($_FILES['course_image']);
        } catch (RuntimeException $error) {
            $errors[] = $error->getMessage();
        }
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                'UPDATE resources
                 SET course_id = :course_id,
                     type_id = :type_id,
                     title = :title,
                     description = :description
                 WHERE resource_id = :id'
            );
            $stmt->execute([
                'course_id'   => $validCourseId,
                'type_id'     => $validTypeId,
                'title'       => $title,
                'description' => $description !== '' ? $description : null,
                'id'          => $id,
            ]);

            if ($uploadedImage !== null) {
                $updateCourse = $pdo->prepare('UPDATE courses SET image = :image WHERE course_id = :id');
                $updateCourse->execute(['image' => $uploadedImage, 'id' => $validCourseId]);
            }

            $pdo->commit();
            header('Location: index.php');
            exit;
        } catch (PDOException $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($uploadedImage !== null && is_file(__DIR__ . '/uploads/' . $uploadedImage)) {
                unlink(__DIR__ . '/uploads/' . $uploadedImage);
            }
            error_log($error->getMessage());
            $errors[] = 'The resource could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource | StudyNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { ink: '#292343', brand: '#7652c8', lavender: '#f5f3ff' }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="min-h-screen bg-lavender text-ink antialiased">

<header class="border-b border-violet-100 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">
        <h1 class="text-2xl font-extrabold text-brand">StudyNest</h1>
        <nav class="flex items-center gap-1">
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="index.php">Back to List</a>
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-3xl px-5 py-8 sm:px-8 lg:py-12">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-violet-100 sm:p-8">
    <h2 class="text-3xl font-extrabold text-violet-950">Edit Resource</h2>

    <?php if ($errors): ?>
        <ul class="mt-5 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="mt-6 grid gap-5">
        <div><label class="mb-2 block text-sm font-bold" for="title">Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
        ></div>

        <div>
        <label class="mb-2 block text-sm font-bold" for="course_id">Course ID</label>
        <input
            type="number"
            id="course_id"
            name="course_id"
            min="1"
            value="<?= htmlspecialchars($courseId) ?>"
            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
        >
        <?php if ($courseImage && is_file(__DIR__ . '/uploads/' . basename($courseImage))): ?>
            <img class="mt-3 h-36 w-full rounded-lg object-cover sm:w-64" src="uploads/<?= rawurlencode(basename($courseImage)) ?>" alt="Current course image">
        <?php endif; ?>
        </div>

        <div><label class="mb-2 block text-sm font-bold" for="type_id">Type ID</label>
        <input
            type="number"
            id="type_id"
            name="type_id"
            min="1"
            value="<?= htmlspecialchars($typeId) ?>"
            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
        ></div>

        <div><label class="mb-2 block text-sm font-bold" for="description">Description</label>
        <textarea id="description" name="description" class="min-h-32 w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"><?= htmlspecialchars($description) ?></textarea></div>

        <div>
            <label class="mb-2 block text-sm font-bold" for="course_image">Replace course image (JPG, PNG or WEBP; max 2 MB)</label>
            <p class="mb-2 text-sm text-slate-500">This updates the image for the selected course wherever it appears.</p>
            <input id="course_image" name="course_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-violet-100 file:px-4 file:py-3 file:font-bold file:text-violet-800">
        </div>

        <button class="mt-2 rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-sm transition hover:bg-violet-700" type="submit">Update Resource</button>
    </form>
    </div>
</main>

</body>
</html>
