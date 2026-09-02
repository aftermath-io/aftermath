@extends('layouts.main', ['title' => $project->name.' issues'])

@section('content')
    <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Back to {{ $project->name }}</a>
    <h1 class="mt-2 text-2xl font-semibold">Issues</h1>
    <p class="mt-2 text-slate-600">Grouped exceptions for {{ $project->name }}.</p>

    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($issues as $issue)
            <article class="border-b border-slate-200 px-6 py-4 last:border-0">
                <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="block rounded-md -m-2 p-2 hover:bg-slate-50">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-medium">{{ $issue->title }}</p>
                            <p class="mt-1 font-mono text-sm text-slate-600">{{ $issue->type }}</p>
                        </div>
                        <div class="shrink-0 text-right text-sm text-slate-600">
                            <p>{{ $issue->events_count }} {{ Str::plural('event', $issue->events_count) }}</p>
                            <p class="mt-1">Last seen {{ $issue->last_seen_at }}</p>
                        </div>
                    </div>
                </a>
            </article>
        @empty
            <p class="px-6 py-8 text-sm text-slate-600">No issues received yet.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $issues->links() }}</div>
@endsection
