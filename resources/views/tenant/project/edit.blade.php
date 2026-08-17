@extends('layouts.main', ['title' => 'Edit '.$project->name])

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-semibold">Edit project</h1>
        <p class="mt-1 text-sm text-slate-600">Update this project's details.</p>

        <form method="POST" action="{{ route('projects.update', $project) }}" class="mt-8 space-y-6 rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @method('PUT')
            @include('tenant.project.partials.form', ['project' => $project])
        </form>
    </div>
@endsection
