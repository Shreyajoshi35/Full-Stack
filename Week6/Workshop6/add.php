<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/image_upload.php';

$errors = [];
$title = '';
$courseId = '';
$typeId = '';
$description = '';
$courseImage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = trim($_POST['course_id'] ?? '');
    $typeId = trim($_POST['type_id'] ?? '');
    $description = trim($_POST['description'] ?? '');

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
                'INSERT INTO resources (course_id, type_id, title, description)
                 VALUES (:course_id, :type_id, :title, :description)'
            );
            $stmt->execute([
                'course_id'   => $validCourseId,
                'type_id'     => $validTypeId,
                'title'       => $title,
                'description' => $description !== '' ? $description : null,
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
            $errors[] = 'The resource could not be saved. Please try again.';
        }
    }
}
$courseImageExists = !empty($courseImage) && is_file(__DIR__ . '/uploads/' . basename($courseImage));

echo $blade->run('add', [
    'errors' => $errors,
    'title' => $title,
    'courseId' => $courseId,
    'typeId' => $typeId,
    'description' => $description,
    'courseImage' => $courseImage,
    'courseImageExists' => $courseImageExists,
]);
