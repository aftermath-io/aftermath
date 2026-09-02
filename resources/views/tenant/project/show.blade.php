@extends('layouts.main', ['title' => $project->name])

@section('content')
    <div class="flex items-start justify-between gap-6">
        <div>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Projects</a>
            <h1 class="mt-2 text-2xl font-semibold">{{ $project->name }}</h1>
            @if ($project->description)
                <p class="mt-2 max-w-2xl text-slate-600">{{ $project->description }}</p>
            @endif
        </div>

        <a href="{{ route('projects.edit', $project) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">Edit</a>
    </div>

    <section class="mt-8 rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="font-semibold">Data source name</h2>
        <p class="mt-1 text-sm text-slate-600">Use this DSN when configuring your event sender.</p>
        <code class="mt-4 block overflow-x-auto rounded-md bg-slate-950 px-4 py-3 text-sm text-slate-100">{{ $project->dsn }}</code>
        <p class="mt-4 text-sm text-slate-600">
            Need help with the setup?
            <a href="{{ route('docs.index') }}" class="font-medium text-accent hover:text-accent/80">Read the documentation.</a>
        </p>
    </section>

    <section class="mt-8 rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold">Notifications</h2>
                <p class="mt-1 text-sm text-slate-600">Send this project's exception and issue alerts to Slack or Microsoft Teams.</p>
            </div>
            <a href="{{ route('projects.notifications.index', $project) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">Configure notifications</a>
        </div>
    </section>

    <section class="mt-8 rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold">Traces</h2>
                <p class="mt-1 text-sm text-slate-600">Inspect request and job timing across the services in this project.</p>
            </div>
            <a href="{{ route('projects.traces.index', $project) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">View traces</a>
        </div>
    </section>

    <section class="mt-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold">Issues</h2>
                <p class="mt-1 text-sm text-slate-600">Similar exceptions are grouped into a single issue.</p>
            </div>
            <a href="{{ route('projects.issues.index', $project) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">View issues</a>
        </div>
    </section>

    <section class="mt-8">
        <h2 class="text-lg font-semibold">Log stream</h2>

        <div class="mt-4 overflow-hidden rounded-lg bg-slate-950 shadow-sm ring-1 ring-slate-800">
            @forelse ($logEvents as $event)
                @php($level = strtoupper(data_get($event->payload, 'level', 'log')))
                @php($message = data_get($event->payload, 'log.message', $event->name))
                <article class="border-b border-slate-800 px-5 font-mono text-xs leading-6 last:border-0">
                    <p class="whitespace-pre-wrap break-words text-slate-100">[{{ $event->occurred_at }}] {{ $event->environment ?? 'local' }}.{{ $level }}: {{ $message }}</p>
                </article>
            @empty
                <p class="px-5 py-8 text-sm text-slate-400">No log events received yet.</p>
            @endforelse
        </div>
    </section>

    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="mt-8" onsubmit="return confirm('Delete this project and all of its events?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm font-medium text-red-700 hover:text-red-900">Delete project</button>
    </form>
@endsection
