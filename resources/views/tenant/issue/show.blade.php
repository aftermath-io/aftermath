@extends('layouts.main', ['title' => $issue->title])

@section('content')
    <a href="{{ route('projects.issues.index', $project) }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Back to issues</a>
    <div class="mt-2 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">{{ $issue->title }}</h1>
            <p class="mt-1 font-mono text-sm text-slate-600">{{ $issue->type }}</p>
        </div>
        <p class="shrink-0 text-sm text-slate-600">{{ $issue->events_count }} {{ Str::plural('event', $issue->events_count) }}</p>
    </div>

    <section class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <dl class="grid divide-y divide-slate-200 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">First seen</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $issue->first_seen_at }}</dd>
            </div>
            <div class="px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Last seen</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $issue->last_seen_at }}</dd>
            </div>
        </dl>
    </section>

    <section class="mt-8">
        <h2 class="text-lg font-semibold">Exception events</h2>

        <div class="mt-4 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
            @forelse ($events as $event)
                <article class="border-b border-slate-200 px-6 py-4 last:border-0">
                    <a href="{{ route('projects.exceptions.show', [$project, $event]) }}" class="block rounded-md -m-2 p-2 hover:bg-slate-50">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium">{{ data_get($event->payload, 'exception.values.0.message', $event->name) }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $event->environment ?? 'Unknown environment' }}</p>
                            </div>
                            <p class="shrink-0 text-sm text-slate-600">{{ $event->occurred_at }}</p>
                        </div>
                    </a>
                </article>
            @empty
                <p class="px-6 py-8 text-sm text-slate-600">No exception events received yet.</p>
            @endforelse
        </div>
    </section>

    <div class="mt-6">{{ $events->links() }}</div>
@endsection
