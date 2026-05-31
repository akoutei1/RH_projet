@extends('layouts.app')

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6 flex items-center justify-between">
    <h3 class="text-2xl font-bold leading-6 text-slate-900">Admin Dashboard</h3>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-brand-500">
        <dt class="truncate text-sm font-medium text-slate-500">Total Employees</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ \App\Models\Employee::count() }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-green-500">
        <dt class="truncate text-sm font-medium text-slate-500">Active Tasks</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ \App\Models\Task::where('status', '!=', 'completed')->count() }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-yellow-500">
        <dt class="truncate text-sm font-medium text-slate-500">Pending Leaves</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ \App\Models\Conge::where('statut', 'pending')->count() }}</dd>
    </div>
    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6 border-t-4 border-purple-500">
        <dt class="truncate text-sm font-medium text-slate-500">Departments</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">{{ \App\Models\Departement::count() }}</dd>
    </div>
</div>
@endsection
