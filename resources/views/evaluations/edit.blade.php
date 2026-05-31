@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Edit Evaluation</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('evaluations.update', $evaluation) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="text-sm text-slate-600 mb-6 border-b pb-4">
            Employee: <span class="font-bold text-slate-900">{{ $evaluation->employee->first_name }} {{ $evaluation->employee->last_name }}</span><br>
            Period: <span class="font-bold text-slate-900">{{ $evaluation->period }}</span>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Score (0-100)</label>
            <input type="number" name="score" min="0" max="100" value="{{ old('score', $evaluation->score) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Feedback / Comments</label>
            <textarea name="comments" rows="5" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('comments', $evaluation->comments) }}</textarea>
        </div>

        <div class="flex justify-end gap-x-6">
            <a href="{{ route('evaluations.show', $evaluation) }}" class="text-sm font-semibold text-slate-900 py-2">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow hover:bg-brand-500">Update</button>
        </div>
    </form>
</div>
@endsection
