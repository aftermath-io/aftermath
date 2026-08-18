@extends('layouts.main', ['title' => 'Projects'])

@section('content')
    <x-ui.page-header title="Projects" description="Manage the applications that send events to Aftermath.">
        <x-slot:actions>
            <x-ui.button :href="route('projects.create')">New project</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="mt-8 overflow-hidden">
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
    </x-ui.card>

    @if ($projects->hasPages())
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
