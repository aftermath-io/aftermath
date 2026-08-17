@extends('layouts.main', ['title' => 'Projects'])

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Projects</h1>
            <p class="mt-1 text-sm text-slate-600">Manage the applications that send events to Aftermath.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">New project</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="block border-b border-slate-200 px-6 py-4 last:border-0 hover:bg-slate-50">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-medium">{{ $project->name }}</h2>
                        @if ($project->description)
                            <p class="mt-1 text-sm text-slate-600">{{ $project->description }}</p>
                        @endif
                    </div>
                    <span class="text-sm text-slate-500">View</span>
                </div>
            </a>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="font-medium">No projects yet.</p>
                <p class="mt-1 text-sm text-slate-600">Create a project to start receiving events.</p>
            </div>
        @endforelse
    </div>

    @if ($projects->hasPages())
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
