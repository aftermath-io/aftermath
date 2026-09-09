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
                        <div><dt class="inline font-medium text-slate-900">E-Mail:</dt> <dd class="inline">{{ str_replace(['@', '.'], [' [at] ', ' [dot] '], config('legal.email')) }}</dd></div>
                    @endif
                </dl>
                @if (filled(config('legal.email')))
                    <form action="{{ route('legal-contact.store') }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        <p class="leading-7 text-slate-600">Senden Sie uns über dieses Formular eine Nachricht.</p>

                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <x-ui.field label="Name" for="name" error="name">
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-accent focus:ring-accent">
                        </x-ui.field>

                        <x-ui.field label="E-Mail-Adresse" for="email" error="email">
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-accent focus:ring-accent">
                        </x-ui.field>

                        <x-ui.field label="Nachricht" for="message" error="message">
                            <textarea id="message" name="message" rows="6" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-accent focus:ring-accent">{{ old('message') }}</textarea>
                        </x-ui.field>

                        <x-ui.button type="submit">Nachricht senden</x-ui.button>
                    </form>
                @endif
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
