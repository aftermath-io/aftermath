@extends('layouts.main', ['title' => 'Notifications'])

@section('content')
    <x-ui.page-header title="Notifications" description="Review notification destinations across all of your projects." />

    <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($integrations as $integration)
            <article class="border-b border-slate-200 px-6 py-4 last:border-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-medium">{{ $integration->name }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $integration->project->name }} · {{ $integration->provider === 'teams' ? 'Microsoft Teams' : 'Slack' }}</p>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $integration->notify_on_exception_event ? 'Every exception event' : '' }}{{ $integration->notify_on_exception_event && $integration->notify_on_new_issue ? ' · ' : '' }}{{ $integration->notify_on_new_issue ? 'New issues' : '' }}
                        </p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm {{ $integration->enabled ? 'text-emerald-700' : 'text-slate-500' }}">{{ $integration->enabled ? 'Enabled' : 'Disabled' }}</p>
                        <a href="{{ route('projects.notifications.index', $integration->project) }}" class="mt-2 inline-block text-sm font-medium text-accent hover:text-accent/80">Configure project</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="px-6 py-8 text-sm text-slate-600">No notification destinations configured yet. Open a project to add one.</p>
        @endforelse
    </div>
@endsection
