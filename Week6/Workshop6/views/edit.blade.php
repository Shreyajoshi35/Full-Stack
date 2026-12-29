@extends('layout')
@section('title', 'Edit Resource | StudyNest')
@section('content')

<div class="mx-auto max-w-3xl rounded-2xl bg-white p-5 shadow-sm ring-1 ring-violet-100 sm:p-8">
    <h2 class="text-3xl font-extrabold text-violet-950">Edit Resource</h2>

    @if ($errors)
        <ul class="mt-5 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            @foreach ($errors as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="post" enctype="multipart/form-data" class="mt-6 grid gap-5">
        <div>
            <label class="mb-2 block text-sm font-bold" for="title">Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ $title }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold" for="course_id">Course ID</label>
            <input
                type="number"
                id="course_id"
                name="course_id"
                min="1"
                value="{{ $courseId }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
            >
            @if ($courseImageExists)
                <img class="mt-3 h-36 w-full rounded-lg object-cover sm:w-64" src="uploads/{{ rawurlencode(basename($courseImage)) }}" alt="Current course image">
            @endif
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold" for="type_id">Type ID</label>
            <input
                type="number"
                id="type_id"
                name="type_id"
                min="1"
                value="{{ $typeId }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold" for="description">Description</label>
            <textarea id="description" name="description" class="min-h-32 w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200">{{ $description }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold" for="course_image">Replace course image (JPG, PNG or WEBP; max 2 MB)</label>
            <p class="mb-2 text-sm text-slate-500">This updates the image for the selected course wherever it appears.</p>
            <input id="course_image" name="course_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-violet-100 file:px-4 file:py-3 file:font-bold file:text-violet-800">
        </div>

        <div class="mt-2 flex flex-wrap gap-3">
            <button class="rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-sm transition hover:bg-violet-700" type="submit">Update Resource</button>
            <a class="rounded-lg border border-slate-300 px-5 py-3 font-bold text-slate-700 hover:bg-slate-50" href="index.php">Cancel</a>
        </div>
    </form>
</div>

@endsection
