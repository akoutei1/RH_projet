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
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">
            {{ auth()->user()->employee ? \App\Models\Task::where('employe_id', auth()->user()->employee->id)->where('status', '!=', 'completed')->count() : 0 }}
        </dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-yellow-500">
        <dt class="truncate text-sm font-medium text-slate-500">My Leave Requests (Pending)</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">
            {{ auth()->user()->employee ? \App\Models\Conge::where('employe_id', auth()->user()->employee->id)->where('statut', 'pending')->count() : 0 }}
        </dd>
    </div>
</div>
@endsection
