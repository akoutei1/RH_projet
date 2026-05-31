@extends('layouts.app')

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6">
    <h3 class="text-2xl font-bold leading-6 text-slate-900">Manager Dashboard</h3>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-8">
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-brand-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Size</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">
            {{ auth()->user()->employee ? \App\Models\Employee::where('departement_id', auth()->user()->employee->departement_id)->count() : 0 }}
        </dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-green-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Pending Tasks</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">
            {{ auth()->user()->employee ? \App\Models\Task::where('manager_id', auth()->user()->employee->id)->where('status', '!=', 'completed')->count() : 0 }}
        </dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-yellow-500">
        <dt class="truncate text-sm font-medium text-slate-500">Team Pending Leaves</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">
            {{ auth()->user()->employee ? \App\Models\Conge::whereHas('employee', function($q){ $q->where('departement_id', auth()->user()->employee->departement_id); })->where('statut', 'pending')->count() : 0 }}
        </dd>
    </div>
</div>
@endsection
