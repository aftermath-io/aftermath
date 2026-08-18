@extends('layouts.superadmin', ['title' => 'Create tenant user'])

@section('content')
    <x-ui.page-header title="Create tenant user" :description="'Add a user to '.$tenant->getAttribute('name').'.'" />

    <x-ui.card class="mt-8 max-w-xl rounded-xl p-6">
        @include('superadmin.users.partials.form')
    </x-ui.card>
@endsection
