@extends('layouts.main', ['title' => 'Datenschutzerklärung | '.config('app.name')])

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12 sm:py-20">
        <a href="{{ url('/') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">{{ config('app.name') }}</a>

        <article class="mt-8 space-y-10">
            <div>
                <h1 class="text-4xl font-semibold tracking-tight">Datenschutzerklärung</h1>
                <p class="mt-4 leading-7 text-slate-600">Diese Erklärung informiert über die Verarbeitung personenbezogener Daten bei der Nutzung von {{ config('app.name') }}.</p>
            </div>

            <section>
                <h2 class="text-xl font-semibold">1. Verantwortlicher</h2>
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
                        {{ config('legal.country') }}<br>
                    @endif
                    @if (filled(config('legal.email')))
                        E-Mail: <a href="mailto:{{ config('legal.email') }}" class="text-accent hover:underline">{{ config('legal.email') }}</a>
                    @endif
                </address>
            </section>

            <section>
                <h2 class="text-xl font-semibold">2. Bereitstellung der Website und Server-Logfiles</h2>
                <p class="mt-3 leading-7 text-slate-600">Beim Aufruf dieser Website verarbeitet der Server technisch erforderliche Daten, insbesondere IP-Adresse, Datum und Uhrzeit des Abrufs, angeforderte Adresse, übertragene Datenmenge, Referrer-URL, Browsertyp und Betriebssystem. Die Verarbeitung erfolgt zur technischen Bereitstellung, Sicherheit und Stabilität der Website auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO. Logdaten werden gelöscht, sobald sie für diese Zwecke nicht mehr erforderlich sind.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">3. Nutzerkonto und Nutzung des Dienstes</h2>
                <p class="mt-3 leading-7 text-slate-600">Bei der Einrichtung und Nutzung eines Nutzerkontos verarbeiten wir die hierfür erforderlichen Angaben, insbesondere Name, E-Mail-Adresse und Zugangsdaten. Soweit Sie den Dienst im Rahmen eines Vertrags nutzen, erfolgt die Verarbeitung zur Durchführung des Vertrags gemäß Art. 6 Abs. 1 lit. b DSGVO. Die Daten werden gespeichert, solange das Nutzerkonto besteht und gesetzliche Aufbewahrungspflichten dies erfordern.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">4. Von Ihnen übermittelte Ereignisdaten</h2>
                <p class="mt-3 leading-7 text-slate-600">{{ config('app.name') }} verarbeitet die zur Fehlerüberwachung übermittelten Ereignis-, Protokoll- und Diagnosedaten. Bitte übermitteln Sie keine personenbezogenen Daten, soweit dies nicht erforderlich ist. Soweit Sie Daten Dritter übermitteln, sind Sie dafür verantwortlich, dass eine Rechtsgrundlage besteht. Sofern wir diese Daten ausschließlich in Ihrem Auftrag verarbeiten, erfolgt dies als Auftragsverarbeiter gemäß Art. 28 DSGVO.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">5. Cookies und Sitzungen</h2>
                <p class="mt-3 leading-7 text-slate-600">Wir verwenden technisch notwendige Cookies, um die Anmeldung und die sichere Nutzung des Dienstes zu ermöglichen. Diese Cookies werden auf Grundlage von § 25 Abs. 2 Nr. 2 TDDDG sowie Art. 6 Abs. 1 lit. b und lit. f DSGVO verarbeitet. Sie können Cookies in Ihrem Browser löschen oder blockieren; dadurch können Funktionen des Dienstes eingeschränkt sein.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">6. Empfänger</h2>
                <p class="mt-3 leading-7 text-slate-600">Zugriff auf personenbezogene Daten erhalten nur Personen und Dienstleister, die ihn zur Bereitstellung und zum Betrieb des Dienstes benötigen. Soweit Dienstleister Daten in unserem Auftrag verarbeiten, werden sie als Auftragsverarbeiter eingesetzt.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">7. Ihre Rechte</h2>
                <p class="mt-3 leading-7 text-slate-600">Sie haben nach Maßgabe der gesetzlichen Voraussetzungen das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch gegen Verarbeitungen auf Grundlage berechtigter Interessen. Erteilte Einwilligungen können Sie jederzeit mit Wirkung für die Zukunft widerrufen. Außerdem haben Sie das Recht, sich bei einer Datenschutzaufsichtsbehörde zu beschweren.</p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">8. Kontakt zum Datenschutz</h2>
                <p class="mt-3 leading-7 text-slate-600">
                    Für Fragen zum Datenschutz wenden Sie sich bitte an
                    @if (filled(config('legal.email')))
                        <a href="mailto:{{ config('legal.email') }}" class="text-accent hover:underline">{{ config('legal.email') }}</a>.
                    @else
                        die im Impressum genannten Kontaktdaten.
                    @endif
                </p>
            </section>
        </article>

        <x-legal-footer />
    </main>
@endsection
