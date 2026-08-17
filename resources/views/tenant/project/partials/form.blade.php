<div>
    <label for="name" class="block text-sm font-medium">Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $project->name ?? '') }}" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium">Description <span class="font-normal text-slate-500">(optional)</span></label>
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center gap-4">
    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Save project</button>
    <a href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">Cancel</a>
</div>
