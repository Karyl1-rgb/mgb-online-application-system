@extends('layouts.app')

@section('title', 'Edit Position')

@section('content')
    <div class="max-w-3xl">
        <a class="text-sm font-medium text-indigo-700 hover:text-indigo-900 dark:text-indigo-300" href="{{ route('admin.positions.index') }}">← Back to positions</a>
        <h1 class="mt-3 text-3xl font-bold tracking-tight">Edit Position</h1>

        <form class="mt-6 space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900" action="{{ route('admin.positions.update', $position) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-sm font-medium" for="title">Position Title</label>
                <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950" id="title" type="text" name="title" value="{{ old('title', $position->title) }}" maxlength="255" required>
                @error('title') <p class="mt-1 text-sm text-red-700 dark:text-red-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="description">Description</label>
                <textarea class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950" id="description" name="description" rows="5">{{ old('description', $position->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-700 dark:text-red-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium" for="status">Status</label>
                <select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950" id="status" name="status" required>
                    <option value="Active" @selected(old('status', $position->status) === 'Active')>Active</option>
                    <option value="Inactive" @selected(old('status', $position->status) === 'Inactive')>Inactive</option>
                </select>
                @error('status') <p class="mt-1 text-sm text-red-700 dark:text-red-300">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700" type="submit">Update Position</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" href="{{ route('admin.positions.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
