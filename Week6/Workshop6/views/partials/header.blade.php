<header class="border-b border-violet-100 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
        <a href="index.php" class="text-2xl font-extrabold text-brand">StudyNest</a>

        <nav class="flex flex-wrap items-center gap-1 sm:gap-2">
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="index.php">Home</a>
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="index.php#resources">Resources</a>
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="index.php#courses">Courses</a>
            <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="index.php#media">Media</a>

            @if ($isLoggedIn)
                <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="add.php">Add Resource</a>
                <span class="rounded-lg bg-violet-50 px-3 py-2 text-sm font-bold text-violet-900">{{ $username }}</span>
                <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="logout.php">Logout</a>
            @else
                <a class="rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-violet-50 hover:text-brand" href="login.php">Login</a>
                <a class="rounded-lg bg-brand px-3 py-2 text-sm font-bold text-white hover:bg-violet-700" href="register.php">Register</a>
            @endif
        </nav>
    </div>
</header>