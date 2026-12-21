<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT resource_id, title FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM resources WHERE resource_id = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource | StudyNest</title>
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

<main class="mx-auto max-w-xl px-5 py-12 sm:px-8">
    <div class="rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-violet-100 sm:p-8">
    <?php if ($error): ?>
        <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <h2 class="text-2xl font-extrabold text-violet-950">Delete Resource</h2>
    <p class="mt-4 text-slate-600">Are you sure you want to delete
        <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

    <form method="post" class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
        <a class="rounded-lg border border-slate-300 px-5 py-3 font-bold text-slate-700 hover:bg-slate-50" href="index.php">Cancel</a>
        <button class="rounded-lg bg-red-600 px-5 py-3 font-bold text-white hover:bg-red-700" type="submit">Yes, delete</button>
    </form>
    </div>
</main>

</body>
</html>