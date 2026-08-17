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

    <section class="mt-8 max-w-2xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="font-semibold">Data source name</h2>
        <p class="mt-1 text-sm text-slate-600">Use this DSN when configuring your event sender.</p>
        <code class="mt-4 block overflow-x-auto rounded-md bg-slate-950 px-4 py-3 text-sm text-slate-100">{{ $project->dsn }}</code>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        @foreach (['Exception events' => $exceptionEvents, 'Log events' => $logEvents] as $heading => $events)
            <section>
                <h2 class="text-lg font-semibold">{{ $heading }}</h2>

                <div class="mt-4 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
                    @forelse ($events as $event)
                        <article class="border-b border-slate-200 px-6 py-4 last:border-0">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-medium">{{ $event->name }}</p>
                                    <p class="font-medium">{{ $event->occurred_at }}</p>
                                    @if ($event->environment)
                                        <p class="mt-1 text-sm text-slate-600">{{ $event->environment }}</p>
                                    @endif
                                </div>
                            </div>
                            <!-- <pre class="mt-4 overflow-x-auto rounded-md bg-slate-950 p-3 text-xs text-slate-100">{{ json_encode($event->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre> -->
                        </article>
                    @empty
                        <p class="px-6 py-8 text-sm text-slate-600">No {{ strtolower($heading) }} received yet.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="mt-8" onsubmit="return confirm('Delete this project and all of its events?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm font-medium text-red-700 hover:text-red-900">Delete project</button>
    </form>
@endsection
