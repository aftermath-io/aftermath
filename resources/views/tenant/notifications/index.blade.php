@extends('layouts.main', ['title' => $project->name.' notifications'])

@section('content')
    <x-ui.page-header title="Notification settings" description="Send exception event and new issue alerts for {{ $project->name }} to your Slack and Microsoft Teams channels.">
        <x-slot:actions>
            <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Back to project</a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="mt-8 p-6">
        <h2 class="font-semibold">Need a webhook?</h2>
        <p class="mt-1 text-sm text-slate-600">Follow the provider setup guide before adding a notification destination.</p>
        <div class="mt-4 flex gap-4 text-sm font-medium">
            <a href="{{ route('docs.slack') }}" class="text-accent hover:text-accent/80">Set up Slack</a>
            <a href="{{ route('docs.teams') }}" class="text-accent hover:text-accent/80">Set up Microsoft Teams</a>
        </div>
    </x-ui.card>

    <section class="mt-8">
        <h2 class="text-lg font-semibold">Configured destinations</h2>

        <div class="mt-4 space-y-4">
            @forelse ($integrations as $integration)
                <x-ui.card class="p-6">
                    <form method="POST" action="{{ route('projects.notifications.update', [$project, $integration]) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 md:grid-cols-2">
                            <x-ui.field label="Provider" for="provider-{{ $integration->id }}" error="provider">
                                <select id="provider-{{ $integration->id }}" name="provider" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                                    <option value="slack" @selected($integration->provider === 'slack')>Slack</option>
                                    <option value="teams" @selected($integration->provider === 'teams')>Microsoft Teams</option>
                                </select>
                            </x-ui.field>
                            <x-ui.field label="Channel name" for="name-{{ $integration->id }}" error="name">
                                <input id="name-{{ $integration->id }}" name="name" type="text" value="{{ old('name', $integration->name) }}" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                            </x-ui.field>
                        </div>

                        <x-ui.field class="mt-4" label="Replace webhook URL" for="webhook_url-{{ $integration->id }}" error="webhook_url">
                            <input id="webhook_url-{{ $integration->id }}" name="webhook_url" type="url" placeholder="Leave blank to keep the current webhook" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                        </x-ui.field>

                        <div class="mt-4 space-y-2 text-sm">
                            <label class="flex items-center gap-2"><input name="enabled" type="checkbox" value="1" @checked(old('enabled', $integration->enabled))> Enable this destination</label>
                            <label class="flex items-center gap-2"><input name="notify_on_exception_event" type="checkbox" value="1" @checked(old('notify_on_exception_event', $integration->notify_on_exception_event))> Notify for every exception event</label>
                            <label class="flex items-center gap-2"><input name="notify_on_new_issue" type="checkbox" value="1" @checked(old('notify_on_new_issue', $integration->notify_on_new_issue))> Notify when a new issue is created</label>
                        </div>

                        <div class="mt-5 flex items-center gap-4">
                            <x-ui.button type="submit">Save destination</x-ui.button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('projects.notifications.destroy', [$project, $integration]) }}" class="mt-4" onsubmit="return confirm('Disconnect this notification destination?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-medium text-red-700 hover:text-red-900">Disconnect</button>
                    </form>
                </x-ui.card>
            @empty
                <x-ui.card class="p-6 text-sm text-slate-600">No notification destinations configured yet.</x-ui.card>
            @endforelse
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-semibold">Add destination</h2>

        <x-ui.card class="mt-4 p-6">
            <form method="POST" action="{{ route('projects.notifications.store', $project) }}" class="space-y-4">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <x-ui.field label="Provider" for="provider" error="provider">
                        <select id="provider" name="provider" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                            <option value="slack" @selected(old('provider') === 'slack')>Slack</option>
                            <option value="teams" @selected(old('provider') === 'teams')>Microsoft Teams</option>
                        </select>
                    </x-ui.field>
                    <x-ui.field label="Channel name" for="name" error="name">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Production alerts" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                    </x-ui.field>
                </div>

                <x-ui.field label="Webhook URL" for="webhook_url" error="webhook_url">
                    <input id="webhook_url" name="webhook_url" type="url" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2"><input name="enabled" type="checkbox" value="1" @checked(old('enabled', true))> Enable this destination</label>
                    <label class="flex items-center gap-2"><input name="notify_on_exception_event" type="checkbox" value="1" @checked(old('notify_on_exception_event'))> Notify for every exception event</label>
                    <label class="flex items-center gap-2"><input name="notify_on_new_issue" type="checkbox" value="1" @checked(old('notify_on_new_issue', true))> Notify when a new issue is created</label>
                </div>

                <x-ui.button type="submit">Add destination</x-ui.button>
            </form>
        </x-ui.card>
    </section>
@endsection
