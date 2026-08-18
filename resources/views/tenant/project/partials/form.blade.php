<x-ui.field label="Name" for="name" error="name">
    <input id="name" name="name" type="text" value="{{ old('name', $project->name ?? '') }}" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
</x-ui.field>

<div>
    <label for="description" class="block text-sm font-medium">Description <span class="font-normal text-slate-500">(optional)</span></label>
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">{{ old('description', $project->description ?? '') }}</textarea>
    @if ($errors->has('description'))
        <p class="mt-1 text-sm text-red-600">{{ $errors->first('description') }}</p>
    @endif
</div>

<div class="flex items-center gap-4">
    <x-ui.button type="submit">Save project</x-ui.button>
    <a href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Cancel</a>
</div>
