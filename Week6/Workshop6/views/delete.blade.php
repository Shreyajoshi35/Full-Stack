@extends('layout')
@section('title', 'Delete Resource | StudyNest')
@section('content')

<div class="mx-auto max-w-xl rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-violet-100 sm:p-8">
    @if ($error)
        <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $error }}</p>
    @endif

    <h2 class="text-2xl font-extrabold text-violet-950">Delete Resource</h2>
    <p class="mt-4 text-slate-600">
        Are you sure you want to delete <strong>{{ $record['title'] }}</strong>?
    </p>

    <form method="post" class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
        <a class="rounded-lg border border-slate-300 px-5 py-3 font-bold text-slate-700 hover:bg-slate-50" href="index.php">Cancel</a>
        <button class="rounded-lg bg-red-600 px-5 py-3 font-bold text-white hover:bg-red-700" type="submit">Yes, delete</button>
    </form>
</div>

@endsection
