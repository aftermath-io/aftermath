@extends('layouts.main', ['title' => 'Microsoft Teams notifications | '.config('app.name')])

@section('content')
    <article class="mx-auto max-w-3xl py-12">
        <nav class="text-sm font-medium">
            <a href="{{ route('docs.index') }}" class="text-slate-600 hover:text-slate-950">Documentation</a>
            <span class="px-2 text-slate-400">/</span>
            <span class="text-slate-900">Microsoft Teams notifications</span>
        </nav>

        <header class="mt-8 border-b border-slate-200 pb-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-accent">Notifications</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight">Set up Microsoft Teams notifications</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">Send Aftermath exception and issue alerts to a Teams channel with a webhook workflow.</p>
        </header>

        <div class="mt-10 space-y-10">
            <section>
                <h2 class="text-2xl font-semibold">1. Create a Teams webhook workflow</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-slate-600">
                    <li>Open the target channel in Microsoft Teams and select <strong>Workflows</strong>.</li>
                    <li>Create the template named <strong>Post to a channel when a webhook request is received</strong>.</li>
                    <li>Select the Team and channel that should receive Aftermath alerts, then create the workflow.</li>
                    <li>Copy the generated HTTP POST URL. Treat it as a secret because anyone with it can post to the workflow.</li>
                </ol>
                <p class="mt-4 text-slate-600">Aftermath accepts Teams workflow URLs hosted on <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">*.logic.azure.com</code> and legacy incoming-webhook URLs hosted on <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">*.webhook.office.com</code>.</p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">2. Add the destination in Aftermath</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-slate-600">
                    <li>Open the project that should send alerts and select <strong>Configure notifications</strong>.</li>
                    <li>Select the project, choose <strong>Microsoft Teams</strong>, give the destination a recognizable channel name, and paste the webhook URL.</li>
                    <li>Choose whether the channel receives every exception event, newly created issues, or both, then save the destination.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Alert behavior</h2>
                <p class="mt-4 text-slate-600">An exception event alert is sent for every captured exception. A new issue alert is sent only for the first event in an Issue; later matching exceptions update that Issue without another new-issue alert.</p>
            </section>
        </div>
    </article>
@endsection
