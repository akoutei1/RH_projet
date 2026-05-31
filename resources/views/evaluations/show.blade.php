@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Evaluation Details</h1>
    <a href="{{ route('evaluations.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
</div>

<div class="bg-white shadow sm:rounded-lg max-w-3xl">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg font-medium leading-6 text-slate-900 border-b pb-3 mb-4">Period: {{ $evaluation->period }}</h3>
        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Employee</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $evaluation->employee->first_name }} {{ $evaluation->employee->last_name }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Evaluator</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $evaluation->evaluator->name }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Score</dt>
                <dd class="mt-1 text-2xl font-bold text-brand-600">{{ $evaluation->score }} / 100</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Feedback / Comments</dt>
                <dd class="mt-1 text-sm text-slate-900 whitespace-pre-wrap">{{ $evaluation->comments ?? 'No comments provided.' }}</dd>
            </div>
        </dl>
    </div>
    <div class="bg-slate-50 px-4 py-4 sm:px-6 flex justify-end">
        <a href="{{ route('evaluations.edit', $evaluation) }}" class="rounded-md bg-white border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Edit Record</a>
        <form action="{{ route('evaluations.destroy', $evaluation) }}" method="POST" class="ml-3" onsubmit="return confirm('Delete this evaluation?');">
            @csrf @method('DELETE')
            <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Delete</button>
        </form>
    </div>
</div>
@endsection
