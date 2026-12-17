@extends('layouts.app')

@section('title', $position->title)

@section('content')
    <div class="max-w-3xl">
        <a class="text-sm font-medium text-indigo-700 hover:text-indigo-900 dark:text-indigo-300" href="{{ route('admin.positions.index') }}">← Back to positions</a>
        <div class="mt-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-indigo-700 dark:text-indigo-300">Position details</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $position->title }}</h1>
                </div>
                <span @class(['w-fit rounded-full px-3 py-1 text-xs font-semibold', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' => $position->status === 'Active', 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' => $position->status === 'Inactive'])>
                    {{ $position->status }}
                </span>
            </div>

            <div class="mt-7 border-t border-slate-200 pt-6 dark:border-slate-800">
                <h2 class="text-sm font-semibold">Description</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600 dark:text-slate-300">{{ $position->description ?: 'No description provided.' }}</p>
            </div>

            <div class="mt-7 flex flex-wrap gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
                <a class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700" href="{{ route('admin.positions.edit', $position) }}">Edit Position</a>
                <a class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" href="{{ route('admin.positions.index') }}">Back to list</a>
            </div>
        </div>
    </div>
@endsection
