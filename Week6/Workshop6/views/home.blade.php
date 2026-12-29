@extends('layout')
@section('title', 'StudyNest | Student Learning Hub')
@section('content')

<!-- Home Section -->
<section id="home" class="grid items-center gap-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-violet-100 md:grid-cols-2 md:p-10 lg:p-14">
    <div>
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-brand">
            Student learning hub
        </p>

        <h2 class="text-4xl font-extrabold leading-tight text-violet-950 sm:text-5xl">
            Learn smarter. Grow further.
        </h2>

        <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">
            Welcome to StudyNest, your student learning hub.
            Explore useful resources, develop new skills, and
            make your learning journey easier.
        </p>

        <a href="#courses" class="mt-7 inline-flex rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-md hover:bg-violet-700">
            Explore courses
        </a>
    </div>

    <figure class="overflow-hidden rounded-2xl">
        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1000"
             alt="Student studying at a desk"
             class="h-72 w-full object-cover sm:h-96">

        <figcaption class="bg-violet-50 px-4 py-3 text-center text-sm text-slate-600">
            Your journey towards smarter learning starts here.
        </figcaption>
    </figure>
</section>

<!-- Resources Section -->
<section id="resources" class="py-12">
    <p class="text-sm font-bold uppercase tracking-[0.2em] text-brand">Explore</p>

    <h2 class="mt-2 text-3xl font-extrabold text-violet-950">
        Learning Resources
    </h2>

    <div class="mt-6 grid gap-5 md:grid-cols-3">
        <article class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
            <h3 class="text-xl font-bold text-violet-950">Study Notes</h3>
            <p class="mt-3 leading-7 text-slate-600">
                Access organised notes to understand important topics and revise effectively.
            </p>
        </article>

        <article class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
            <h3 class="text-xl font-bold text-violet-950">Learning Guides</h3>
            <p class="mt-3 leading-7 text-slate-600">
                Follow simple guides that help you develop knowledge and practical skills.
            </p>
        </article>

        <article class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
            <h3 class="text-xl font-bold text-violet-950">Video Lessons</h3>
            <p class="mt-3 leading-7 text-slate-600">
                Learn through videos and visual explanations at your own pace.
            </p>
        </article>
    </div>
</section>

<!-- Featured Courses -->
<section id="courses" class="py-12">
    <p class="text-sm font-bold uppercase tracking-[0.2em] text-brand">Catalog</p>

    <h2 class="mt-2 text-3xl font-extrabold text-violet-950">
        Featured Learning Paths
    </h2>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        @forelse($rows as $row)
            @include('partials.resource-card', ['resource' => $row])
        @empty
            <p class="rounded-xl border border-violet-100 bg-white p-6 text-slate-600">
                No resources available yet.
            </p>
        @endforelse

    </div>
</section>

<!-- Sidebar -->
<aside class="grid gap-5 md:grid-cols-2">
    <div class="rounded-2xl bg-violet-950 p-6 text-white">
        <h2 class="text-xl font-bold">Study Tip</h2>
        <p class="mt-3 leading-7 text-violet-100">
            Take regular breaks while studying to stay focused and improve your productivity.
        </p>
    </div>

    <div class="rounded-2xl border border-violet-100 bg-white p-6">
        <h2 class="text-xl font-bold text-violet-950">Notice Board</h2>
        <p class="mt-3 leading-7 text-slate-600">
            Keep checking StudyNest for new learning resources and updates.
        </p>
    </div>
</aside>

<!-- Beginner Courses -->
<section id="beginner-courses" class="py-12">
    <h2 class="mb-6 text-3xl font-extrabold text-violet-950">
        Beginner Courses
    </h2>

    <div class="grid gap-5 md:grid-cols-2">

        @forelse($beginnerCourses as $course)
            <article class="rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
                <h3 class="text-xl font-bold text-violet-950">
                    {{ $course['title'] }}
                </h3>

                <p class="mt-3 text-slate-600">
                    {{ $course['description'] ?? '' }}
                </p>

                <div class="mt-4 flex gap-2">
                    <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-bold text-violet-800">
                        {{ $course['level'] ?? '' }}
                    </span>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                        {{ formatDuration((int) ($course['length_weeks'] ?? 0)) }}
                    </span>
                </div>
            </article>
        @empty
            <p>No beginner courses available.</p>
        @endforelse

    </div>
</section>

<!-- Course Summary -->
<section id="course-summary" class="py-12">
    <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
        <h2 class="text-3xl font-extrabold text-violet-950">
            Course at a Glance
        </h2>

        <ul class="mt-5 grid gap-2 text-slate-600 sm:grid-cols-2">
            @foreach($courseSummaries as $summary)
                <li class="rounded-lg bg-violet-50 px-4 py-3">
                    {{ $summary }}
                </li>
            @endforeach
        </ul>

        <p class="mt-5 font-bold text-brand">
            Total study time: {{ formatDuration($totalWeeks) }}
        </p>
    </div>
</section>

<!-- Media Section -->
<section id="media" class="py-12">
    <h2 class="mb-6 text-3xl font-extrabold text-violet-950">
        Learning Media
    </h2>

    <div class="grid gap-5 lg:grid-cols-2">

        <div class="rounded-2xl border border-violet-100 bg-white p-5">
            <h3 class="mb-4 text-xl font-bold text-violet-950">Video Lesson</h3>

            <video controls class="aspect-video w-full rounded-xl bg-slate-900">
                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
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

@endsection
