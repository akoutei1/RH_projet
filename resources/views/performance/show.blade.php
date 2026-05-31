@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Performance Breakdown: {{ $employee->first_name }} {{ $employee->last_name }}</h1>
    <a href="{{ route('performance.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white px-4 py-5 shadow sm:rounded-lg text-center border-t-4 border-brand-500">
        <dt class="text-sm font-medium text-slate-500 truncate mt-2">Overall Score ({{ $period }})</dt>
        <dd class="mt-3 text-5xl font-bold tracking-tight text-slate-900">{{ number_format($scoreDetails['final_score'], 2) }}</dd>
    </div>
    <div class="bg-white px-4 py-5 shadow sm:rounded-lg text-center border-t-4 border-blue-500">
        <dt class="text-sm font-medium text-slate-500 truncate mt-2">Evaluation Average</dt>
        <dd class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">{{ number_format($scoreDetails['eval_score'], 2) }}</dd>
    </div>
    <div class="bg-white px-4 py-5 shadow sm:rounded-lg text-center border-t-4 border-green-500">
        <dt class="text-sm font-medium text-slate-500 truncate mt-2">Tasks Completed</dt>
        <dd class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">{{ $scoreDetails['tasks_completed'] }}</dd>
    </div>
</div>

<div class="mt-8 bg-slate-50 p-6 rounded-lg shadow ring-1 ring-slate-900/5 max-w-3xl">
    <h3 class="text-lg font-medium text-slate-900 mb-2">Calculation Formula utilized:</h3>
    <p class="text-sm text-slate-600 mb-4"><code>Final Score = (Evaluations * 0.70) + (Tasks * 5 [capped at 30])</code></p>
    <p class="text-sm italic text-slate-500">Note: This is automatically calculated based on system algorithms defined in the business logic layer.</p>
</div>
@endsection
