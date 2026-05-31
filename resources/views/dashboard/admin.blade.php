@extends('layouts.app')

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6 flex items-center justify-between">
    <h3 class="text-2xl font-bold leading-6 text-slate-900">Admin Dashboard</h3>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-brand-500">
        <dt class="truncate text-sm font-medium text-slate-500">Total Employees</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['total_employees'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-green-500">
        <dt class="truncate text-sm font-medium text-slate-500">Active Tasks</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['active_tasks'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-yellow-500">
        <dt class="truncate text-sm font-medium text-slate-500">Pending Leaves</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['pending_leaves'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-purple-500">
        <dt class="truncate text-sm font-medium text-slate-500">Departments</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['total_departments'] ?? 0 }}</dd>
    </div>
</div>

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <!-- Recent Leaves -->
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-slate-200">
            <h3 class="text-base font-semibold leading-6 text-slate-900">Recent Leave Requests</h3>
        </div>
        <ul role="list" class="divide-y divide-slate-100">
            @forelse($stats['recent_leaves'] ?? [] as $leave)
            <li class="flex items-center justify-between gap-x-6 py-4 px-4 sm:px-6">
                <div class="min-w-0">
                    <p class="text-sm font-semibold leading-6 text-slate-900">{{ $leave->employee->first_name }} {{ $leave->employee->last_name }}</p>
                    <p class="mt-1 truncate text-xs leading-5 text-slate-500">Type: <span class="capitalize">{{ $leave->type }}</span></p>
                </div>
                <div class="flex flex-none items-center gap-x-4">
                    <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20 capitalize">{{ $leave->status }}</span>
                </div>
            </li>
            @empty
            <li class="py-4 px-4 text-sm text-slate-500 text-center">No recent leaves.</li>
            @endforelse
        </ul>
    </div>

    <!-- Chart Placeholder -->
    <div class="bg-white shadow sm:rounded-lg p-6 flex flex-col justify-center items-center h-64 border border-dashed border-slate-300">
        <svg class="w-12 h-12 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
        <span class="text-sm font-semibold text-slate-400">Headcount Growth Chart (Placeholder)</span>
    </div>
</div>
@endsection
