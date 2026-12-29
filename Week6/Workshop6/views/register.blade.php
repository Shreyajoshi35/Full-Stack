@extends('layout')
@section('title', 'Register | StudyNest')
@section('content')

<div class="mx-auto max-w-xl rounded-2xl bg-white p-5 shadow-sm ring-1 ring-violet-100 sm:p-8">
    <h2 class="text-3xl font-extrabold text-violet-950">Register</h2>

    @if ($error)
        <p class="mt-5 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">{{ $error }}</p>
    @endif

    <form method="post" class="mt-6 grid gap-5">
        <div>
            <label class="mb-2 block text-sm font-bold" for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ $username }}"
                placeholder="Username"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
            >
        </div>
        <div>
            <label class="mb-2 block text-sm font-bold" for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Password"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-brand focus:ring-2 focus:ring-violet-200"
            >
        </div>
        <button class="mt-2 rounded-lg bg-brand px-5 py-3 font-bold text-white shadow-sm transition hover:bg-violet-700" type="submit">Register</button>
    </form>
</div>

@endsection
