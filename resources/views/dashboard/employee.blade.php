@extends('layouts.app')

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold leading-6 text-slate-900">Employee Dashboard</h3>
        <p class="mt-1 text-sm text-slate-500">Welcome to your portal.</p>
    </div>
    <div>
        <form method="POST" action="{{ route('attendance.clock_out') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md font-medium text-sm hover:bg-red-600 shadow-sm">Clock Out</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 mb-8">
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-blue-500">
        <dt class="truncate text-sm font-medium text-slate-500">My Pending Tasks</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['my_tasks'] ?? 0 }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-green-500">
        <dt class="truncate text-sm font-medium text-slate-500">Approved Leaves</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ $stats['approved_leaves'] ?? 0 }}</dd>
    </div>
</div>

<div class="bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-slate-200">
        <h3 class="text-base font-semibold leading-6 text-slate-900">My Recent Tasks</h3>
    </div>
    <ul role="list" class="divide-y divide-slate-100">
        @forelse($stats['recent_tasks'] ?? [] as $task)
        <li class="flex justify-between py-4 px-6">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900">{{ $task->title }}</p>
                <p class="text-xs text-slate-500">Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</p>
            </div>
            <div class="flex items-center">
                <span class="inline-flex rounded-md px-2 py-1 text-xs font-medium bg-blue-50 text-blue-800 capitalize">{{ $task->status }}</span>
            </div>
        </li>
        @empty
        <li class="py-4 text-center text-sm text-slate-500">No tasks assigned.</li>
        @endforelse
    </ul>
</div>
@endsection
