<form method="POST" action="{{ isset($user) ? route('superadmin.tenants.users.update', [$tenant, $user]) : route('superadmin.tenants.users.store', $tenant) }}" class="space-y-6">
    @csrf
    @isset($user)
        @method('PUT')
    @endisset

    <x-ui.field label="Name" for="name" error="name">
        <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? null) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
    </x-ui.field>

    <x-ui.field label="Email" for="email" error="email">
        <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? null) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
    </x-ui.field>

    @unless (isset($user))
        <x-ui.field label="Initial password" for="password" error="password">
            <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
        </x-ui.field>

        <x-ui.field label="Confirm initial password" for="password_confirmation">
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
        </x-ui.field>
    @endunless

    <div class="flex items-center gap-3">
        <x-ui.button type="submit">{{ isset($user) ? 'Save changes' : 'Create user' }}</x-ui.button>
        <x-ui.button :href="route('superadmin.tenants.show', $tenant)" variant="secondary">Cancel</x-ui.button>
    </div>
</form>
