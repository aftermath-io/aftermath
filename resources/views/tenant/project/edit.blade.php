@extends('layouts.main', ['title' => 'Edit '.$project->name])

@section('content')
    <div class="max-w-2xl">
        <x-ui.page-header title="Edit project" description="Update this project's details." />

        <x-ui.card class="mt-8 p-6">
        <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('tenant.project.partials.form', ['project' => $project])
        </form>
        </x-ui.card>
    </div>
@endsection
