@extends('layouts.superadmin', ['title' => 'Edit tenant user'])

@section('content')
    <x-ui.page-header title="Edit tenant user" :description="$tenant->getAttribute('name')" />

    <x-ui.card class="mt-8 max-w-xl rounded-xl p-6">
        @include('superadmin.users.partials.form')
    </x-ui.card>
@endsection
