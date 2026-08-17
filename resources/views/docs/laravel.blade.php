@extends('layouts.main', ['title' => 'Laravel integration | '.config('app.name')])

@section('content')
    <article class="mx-auto max-w-3xl py-12">
        <nav class="text-sm font-medium">
            <a href="{{ route('docs.index') }}" class="text-slate-600 hover:text-slate-950">Documentation</a>
            <span class="px-2 text-slate-400">/</span>
            <span class="text-slate-900">Laravel</span>
        </nav>

        <header class="mt-8 border-b border-slate-200 pb-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Integration</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight">Aftermath for Laravel</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">Capture unhandled Laravel exceptions and application logs in Aftermath.</p>
        </header>

        <div class="mt-10 space-y-10">
            <section>
                <h2 class="text-2xl font-semibold">Requirements</h2>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-slate-600">
                    <li>PHP 8.2 or later</li>
                    <li>Laravel 11, 12, or 13</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Installation</h2>
                <p class="mt-4 text-slate-600">Install the package with Composer. Laravel discovers its service provider automatically.</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>composer require aftermath/aftermath-laravel</code></pre>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Configuration</h2>
                <p class="mt-4 text-slate-600">Publish the configuration file, then set the DSN from your Aftermath project in your environment file.</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>php artisan vendor:publish --provider="Aftermath\AftermathServiceProvider" --tag=config</code></pre>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>AFTERMATH_DSN=your-project-dsn
AFTERMATH_ENVIRONMENT=production
AFTERMATH_ENABLED=true</code></pre>
                <p class="mt-4 text-slate-600">The application environment is used by default. Set <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">AFTERMATH_ENVIRONMENT</code> to override it, or use <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">AFTERMATH_ENABLED</code> to disable event reporting.</p>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Exception reporting</h2>
                <p class="mt-4 text-slate-600">Register Aftermath in <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">bootstrap/app.php</code> so it participates in Laravel's exception reporting pipeline.</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>@verbatim
use Aftermath\Aftermath;
use Illuminate\Foundation\Configuration\Exceptions;

->withExceptions(function (Exceptions $exceptions): void {
    Aftermath::handles($exceptions);
})
@endverbatim</code></pre>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Logging</h2>
                <p class="mt-4 text-slate-600">The package registers an <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">aftermath</code> logging channel. Send entries to it to capture them in Aftermath.</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>@verbatim
use Illuminate\Support\Facades\Log;

Log::channel('aftermath')->error('Payment processing failed', [
    'order_id' => $order->id,
]);
@endverbatim</code></pre>
                <p class="mt-4 text-slate-600">Enable logging by adding it to the log stack.</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>LOG_STACK=single,aftermath</code></pre>
                <p class="mt-4 text-slate-600">EYou can disable it or change the level by setting the .env settings:</p>
                <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100"><code>AFTERMATH_LOGGING_ENABLED=true
AFTERMATH_LOGGING_LEVEL=warning</code></pre>
                <p class="mt-4 text-slate-600">When no logging level is set, the package uses <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">LOG_LEVEL</code>, or <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">debug</code>.</p>
            </section>
        </div>
    </article>
@endsection
