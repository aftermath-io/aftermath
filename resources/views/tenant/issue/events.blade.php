@extends('layouts.main', ['title' => $issue->title.' events'])

@section('content')
    <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="inline-flex rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        Back to {{ $issue->title }}
    </a>
    <h1 class="mt-2 text-2xl font-semibold">Exception events</h1>
    <p class="mt-1 text-slate-600">{{ $issue->title }}</p>

    <section class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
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
    </section>

    <div class="mt-6">{{ $events->links() }}</div>
@endsection
