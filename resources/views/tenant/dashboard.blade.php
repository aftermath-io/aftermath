@extends('layouts.main', ['title' => 'Dashboard'])

@section('content')
    <div class="rounded-lg bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-semibold">Welcome to {{ $tenantName }}</h1>
        <p class="mt-2 text-slate-600">Create and manage projects to start tracking incoming events.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('projects.index') }}" class="rounded-lg border border-slate-200 p-5 hover:bg-slate-50">
                <p class="text-sm font-medium text-slate-600">Projects</p>
                <p class="mt-2 text-3xl font-semibold">{{ $projectCount }}</p>
                <p class="mt-2 text-sm text-slate-600">View all projects</p>
            </a>

            <div class="rounded-lg border border-slate-200 p-5">
                <p class="text-sm font-medium text-slate-600">Events</p>
                <p class="mt-2 text-3xl font-semibold">{{ $eventCount }}</p>
                <p class="mt-2 text-sm text-slate-600">Events received across all projects</p>
            </div>
        </div>
    </div>
@endsection
