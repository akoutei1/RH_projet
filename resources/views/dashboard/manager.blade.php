@extends('layouts.app')

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6">
    <h3 class="text-2xl font-bold leading-6 text-slate-900">Manager Dashboard</h3>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-8">
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-brand-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Size</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['team_size'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-green-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Pending Tasks</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['pending_tasks'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-yellow-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Pending Leaves</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['pending_leaves'] ?? 0 }}</dd>
    </div>
</div>

<div class="bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-slate-200">
        <h3 class="text-base font-semibold leading-6 text-slate-900">Recent Tasks in Department</h3>
    </div>
    <ul role="list" class="divide-y divide-slate-100">
        @forelse($stats['recent_tasks'] ?? [] as $task)
        <li class="flex justify-between py-4 px-6">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900">{{ $task->title }}</p>
                <p class="text-xs text-slate-500">Assigned to: {{ $task->employee->first_name ?? 'N/A' }}</p>
            </div>
            <div class="flex items-center">
                <span class="inline-flex rounded-md px-2 py-1 text-xs font-medium bg-slate-100 text-slate-800 capitalize">{{ $task->status }}</span>
            </div>
        </li>
        @empty
        <li class="py-4 text-center text-sm text-slate-500">No active tasks.</li>
        @endforelse
    </ul>
</div>
@endsection
