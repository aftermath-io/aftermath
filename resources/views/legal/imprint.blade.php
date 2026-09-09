@extends('layouts.main', ['title' => 'Impressum | '.config('app.name')])

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12 sm:py-20">
        <a href="{{ url('/') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">{{ config('app.name') }}</a>

        <article class="mt-8">
            <h1 class="text-4xl font-semibold tracking-tight">Impressum</h1>

            <section class="mt-10">
                <h2 class="text-xl font-semibold">Angaben gemäß § 5 DDG</h2>
                <address class="mt-3 not-italic leading-7 text-slate-600">
                    @if (filled(config('legal.operator')))
                        {{ config('legal.operator') }}<br>
                    @endif
                    @if (filled(config('legal.street')))
                        {{ config('legal.street') }}<br>
                    @endif
                    @if (filled(config('legal.postal_code')) || filled(config('legal.city')))
                        {{ trim(config('legal.postal_code').' '.config('legal.city')) }}<br>
                    @endif
                    @if (filled(config('legal.country')))
                        {{ config('legal.country') }}
                    @endif
                </address>
            </section>

            @if (filled(config('legal.representative')))
                <section class="mt-8">
                    <h2 class="text-xl font-semibold">Vertreten durch</h2>
                    <p class="mt-3 leading-7 text-slate-600">{{ config('legal.representative') }}</p>
                </section>
            @endif

            <section class="mt-8">
                <h2 class="text-xl font-semibold">Kontakt</h2>
                <dl class="mt-3 space-y-1 leading-7 text-slate-600">
                    @if (filled(config('legal.phone')))
                        <div><dt class="inline font-medium text-slate-900">Telefon:</dt> <dd class="inline">{{ config('legal.phone') }}</dd></div>
                    @endif
                    @if (filled(config('legal.email')))
                        <div><dt class="inline font-medium text-slate-900">E-Mail:</dt> <dd class="inline"><a href="mailto:{{ config('legal.email') }}" class="text-accent hover:underline">{{ config('legal.email') }}</a></dd></div>
                    @endif
                </dl>
            </section>

            @if (filled(config('legal.register_court')) || filled(config('legal.register_number')))
                <section class="mt-8">
                    <h2 class="text-xl font-semibold">Registereintrag</h2>
                    <p class="mt-3 leading-7 text-slate-600">
                        @if (filled(config('legal.register_court')))
                            Registergericht: {{ config('legal.register_court') }}<br>
                        @endif
                        @if (filled(config('legal.register_number')))
                            Registernummer: {{ config('legal.register_number') }}
                        @endif
                    </p>
                </section>
            @endif

            @if (filled(config('legal.vat_id')))
                <section class="mt-8">
                    <h2 class="text-xl font-semibold">Umsatzsteuer-ID</h2>
                    <p class="mt-3 leading-7 text-slate-600">Umsatzsteuer-Identifikationsnummer gemäß § 27a Umsatzsteuergesetz: {{ config('legal.vat_id') }}</p>
                </section>
            @endif
        </article>

        <x-legal-footer />
    </main>
@endsection
