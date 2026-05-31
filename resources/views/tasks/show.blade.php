@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Task: {{ $task->title }}</h1>
    <a href="{{ route('tasks.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white shadow sm:rounded-lg px-4 py-6">
        <dl class="space-y-4">
            <div><dt class="text-sm font-medium text-slate-500">Assigned To</dt><dd class="text-base text-slate-900">{{ $task->employee->first_name }} {{ $task->employee->last_name }}</dd></div>
            <div><dt class="text-sm font-medium text-slate-500">Due Date</dt><dd class="text-base text-slate-900">{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</dd></div>
            <div><dt class="text-sm font-medium text-slate-500">Description</dt><dd class="text-base text-slate-900 whitespace-pre-wrap">{{ $task->description }}</dd></div>
        </dl>

        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
        <div class="mt-6 pt-6 border-t border-slate-100">
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                @csrf @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Delete Task entirely</button>
            </form>
        </div>
        @endif
    </div>

    <!-- Update Progress widget -->
    <div class="bg-slate-50 shadow sm:rounded-lg px-4 py-6 border border-slate-200">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Track Progress</h3>
        
        <div class="mb-6">
            <div class="flex justify-between mb-1">
                <span class="text-sm font-medium text-brand-700">Completion</span>
                <span class="text-sm font-medium text-brand-700">{{ $task->progress }}%</span>
            </div>
            <div class="w-full bg-slate-300 rounded-full h-4">
                <div class="bg-brand-600 h-4 rounded-full" style="width: {{ $task->progress }}%"></div>
            </div>
        </div>

        <form action="{{ route('tasks.progress', $task) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-slate-900">Update Status</label>
                <select name="status" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                    <option value="pending" {{ $task->status === 'pending' ? 'selected':'' }}>Pending</option>
                    <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected':'' }}>In Progress</option>
                    <option value="completed" {{ $task->status === 'completed' ? 'selected':'' }}>Completed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-900">Update Progress (%)</label>
                <input type="number" name="progress" min="0" max="100" value="{{ $task->progress }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
            </div>
            <button type="submit" class="w-full rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Save Progress</button>
        </form>
    </div>
</div>
@endsection
