@php($editing = isset($tenant))

<form method="POST" action="{{ $editing ? route('superadmin.tenants.update', $tenant) : route('superadmin.tenants.store') }}" class="space-y-6">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-ui.field label="Tenant name" for="tenant_name" error="tenant_name">
        <input id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name', $tenant->getAttribute('name') ?? null) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
    </x-ui.field>

    <x-ui.field label="Tenant domain" for="domain" error="domain">
        <input id="domain" name="domain" type="text" value="{{ old('domain', $domain ?? null) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
    </x-ui.field>

    @unless ($editing)
        <div class="border-t border-slate-200 pt-6">
            <h2 class="text-lg font-semibold">Initial tenant user</h2>
            <div class="mt-4 space-y-4">
                <x-ui.field label="Name" for="user_name" error="user_name">
                    <input id="user_name" name="user_name" type="text" value="{{ old('user_name') }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Email" for="user_email" error="user_email">
                    <input id="user_email" name="user_email" type="email" value="{{ old('user_email') }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Initial password" for="password" error="password">
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Confirm initial password" for="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>
            </div>
        </div>
    @endunless

    <div class="flex items-center gap-3">
        <x-ui.button type="submit">{{ $editing ? 'Save changes' : 'Create tenant' }}</x-ui.button>
        <x-ui.button :href="$editing ? route('superadmin.tenants.show', $tenant) : route('superadmin.tenants.index')" variant="secondary">Cancel</x-ui.button>
    </div>
</form>
