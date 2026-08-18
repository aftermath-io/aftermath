@extends('layouts.main', ['title' => 'New project'])

@section('content')
    <div class="max-w-2xl">
        <x-ui.page-header title="New project" description="Set up a project to receive and organize events." />

        <x-ui.card class="mt-8 p-6">
        <form method="POST" action="{{ route('projects.store') }}" class="space-y-6">
            @csrf
            @include('tenant.project.partials.form')
        </form>
        </x-ui.card>
    </div>
@endsection
