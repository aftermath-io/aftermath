@extends('layouts.main', ['title' => config('app.name')])

@section('content')
    <div class="mx-auto max-w-2xl py-16 text-center">
        <h1 class="text-4xl font-semibold tracking-tight">{{ config('app.name') }}</h1>
        <p class="mt-4 text-lg text-slate-600">A multi-tenant application for managing and monitoring your projects.</p>
    </div>
@endsection
