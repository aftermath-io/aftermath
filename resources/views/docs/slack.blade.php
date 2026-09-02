@extends('layouts.main', ['title' => 'Slack notifications | '.config('app.name')])

@section('content')
    <article class="mx-auto max-w-3xl py-12">
        <nav class="text-sm font-medium">
            <a href="{{ route('docs.index') }}" class="text-slate-600 hover:text-slate-950">Documentation</a>
            <span class="px-2 text-slate-400">/</span>
            <span class="text-slate-900">Slack notifications</span>
        </nav>

        <header class="mt-8 border-b border-slate-200 pb-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-accent">Notifications</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight">Set up Slack notifications</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">Send Aftermath exception and issue alerts to a Slack channel with an incoming webhook.</p>
        </header>

        <div class="mt-10 space-y-10">
            <section>
                <h2 class="text-2xl font-semibold">1. Create a Slack incoming webhook</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-slate-600">
                    <li>Open the <a href="https://api.slack.com/apps" class="font-medium text-accent hover:text-accent/80">Slack API app management page</a> and create an app for your workspace.</li>
                    <li>In the app settings, select <strong>Incoming Webhooks</strong> and activate incoming webhooks.</li>
                    <li>Select <strong>Add New Webhook to Workspace</strong>, choose the channel that should receive Aftermath alerts, and allow access.</li>
                    <li>Copy the generated webhook URL. Treat it as a secret because anyone with it can post to the selected channel.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">2. Add the destination in Aftermath</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-slate-600">
                    <li>Open the project that should send alerts and select <strong>Configure notifications</strong>.</li>
                    <li>Select the project, choose <strong>Slack</strong>, give the destination a recognizable channel name, and paste the webhook URL.</li>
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
