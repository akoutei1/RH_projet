@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Task Management</h1>
    </div>
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('tasks.create') }}" class="block rounded-md bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Assign Task</a>
    </div>
    @endif
</div>

<!-- Filters -->
<div class="bg-white p-4 shadow sm:rounded-lg mb-6 max-w-3xl">
    <form method="GET" action="{{ route('tasks.index') }}" class="flex items-end gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-900">Status</label>
            <select name="status" class="mt-1 block rounded-md border-0 py-1.5 text-slate-900 ring-1 ring-inset ring-slate-300 sm:text-sm">
                <option value="">All</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
            </select>
        </div>
        <button type="submit" class="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($tasks as $task)
    <div class="bg-white rounded-lg shadow border border-slate-200 flex flex-col justify-between">
        <div class="p-5">
            <div class="flex justify-between items-start">
                <h3 class="text-lg font-bold text-slate-900 truncate">{{ $task->title }}</h3>
                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $task->status === 'completed' ? 'bg-green-100 text-green-800' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }} capitalize">{{ mb_strimwidth($task->status, 0, 15, "..") }}</span>
            </div>
            <p class="mt-2 text-sm text-slate-500 line-clamp-2">{{ $task->description }}</p>
            <div class="mt-4">
                <div class="w-full bg-slate-200 rounded-full h-2.5">
                    <div class="bg-brand-600 h-2.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                </div>
                <p class="text-xs text-right mt-1 text-slate-500">{{ $task->progress }}%</p>
            </div>
        </div>
        <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 flex text-sm justify-between items-center rounded-b-lg">
            <span class="text-slate-500">Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d') }}</span>
            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-brand-600 hover:text-brand-900">View Details</a>
        </div>
    </div>
    @empty
    <div class="col-span-full py-8 text-center text-slate-500 bg-white shadow rounded-lg border border-slate-200">
        No tasks found matching criteria.
    </div>
    @endforelse
</div>
<div class="mt-6 align-middle">{{ $tasks->appends(request()->query())->links() }}</div>
@endsection
