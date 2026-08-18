@extends('layouts.superadmin', ['title' => 'Create tenant'])

@section('content')
    <x-ui.page-header title="Create tenant" description="Provision a tenant database, domain, and initial user." />

    <x-ui.card class="mt-8 max-w-2xl rounded-xl p-6">
        @include('superadmin.tenants.partials.form')
    </x-ui.card>
@endsection
