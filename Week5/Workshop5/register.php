<?php
require 'session_config.php';
require 'connect.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;

            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | StudyNest</title>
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
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="login.php">Login</a>
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="register.php">Register</a>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-3xl px-5 py-8 sm:px-8 lg:py-12">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-violet-100 sm:p-8">
    <h2 class="text-3xl font-extrabold text-violet-950">Register</h2>

    <?php if ($error): ?>
        <p class="mt-5 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="mt-6 grid gap-5">
        <div>
            <label class="mb-2 block text-sm font-bold" for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200">
        </div>
        <div>
            <label class="mb-2 block text-sm font-bold" for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200">
        </div>
        <button class="mt-2 rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-sm transition hover:bg-violet-700" type="submit">Register</button>
    </form>
    </div>
</main>

</body>
</html>
