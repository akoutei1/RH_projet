@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Edit Absence Record</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('absences.update', $absence) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium leading-6 text-slate-500">Employee</label>
            <div class="mt-2 text-slate-900 font-semibold">{{ $absence->employee->first_name }} {{ $absence->employee->last_name }}</div>
        </div>

        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Date</label>
            <input type="date" name="date" value="{{ old('date', $absence->date) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>

        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Reason / Notes</label>
            <textarea name="reason" rows="3" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm sm:leading-6">{{ old('reason', $absence->reason) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-x-6">
            <a href="{{ route('absences.index') }}" class="text-sm font-semibold leading-6 text-slate-900">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Update</button>
        </div>
    </form>
</div>
@endsection
