<article class="flex h-full flex-col overflow-hidden rounded-2xl border border-violet-100 bg-white shadow-sm">
    @if (!empty($resource['image_exists']))
        <img
            src="uploads/{{ rawurlencode(basename($resource['image'])) }}"
            alt="{{ $resource['alt_text'] ?? $resource['title'] }}"
            class="h-48 w-full object-cover"
        >
    @endif

    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-xl font-bold text-violet-950">{{ $resource['title'] }}</h3>
        <p class="mt-2 flex-1 leading-7 text-slate-600">{{ $resource['description'] ?? '' }}</p>

        <div class="mt-4 flex flex-wrap gap-2">
            @if (!empty($resource['level']))
                <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-bold text-violet-800">
                    {{ ucfirst($resource['level']) }}
                </span>
            @endif
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                {{ formatDuration((int) ($resource['length_weeks'] ?? 0)) }}
            </span>
        </div>

        <div class="mt-5 flex items-center gap-3 border-t border-violet-100 pt-4 text-sm font-bold">
            <a class="text-brand hover:text-violet-800" href="edit.php?id={{ $resource['resource_id'] }}">Edit</a>
            <a class="text-red-600 hover:text-red-800" href="delete.php?id={{ $resource['resource_id'] }}">Delete</a>
        </div>
    </div>
</article>