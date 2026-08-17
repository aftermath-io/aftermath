@extends('layouts.main', ['title' => 'New project'])

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-semibold">New project</h1>
        <p class="mt-1 text-sm text-slate-600">Set up a project to receive and organize events.</p>

        <form method="POST" action="{{ route('projects.store') }}" class="mt-8 space-y-6 rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @include('tenant.project.partials.form')
        </form>
    </div>
@endsection
