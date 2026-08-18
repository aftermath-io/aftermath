@extends('layouts.superadmin', ['title' => 'Edit tenant'])

@section('content')
    <x-ui.page-header title="Edit tenant" description="Update tenant metadata and its domain." />

    <x-ui.card class="mt-8 max-w-2xl rounded-xl p-6">
        @include('superadmin.tenants.partials.form')
    </x-ui.card>
@endsection
