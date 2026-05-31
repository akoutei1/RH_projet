@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Late Employees Today</h1>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('attendance.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Back to History</a>
    </div>
</div>

<div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
    <table class="min-w-full divide-y divide-slate-300">
        <thead class="bg-yellow-50">
            <tr>
                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Employee</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Time In</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($lateRecords as $record)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900">{{ $record->employee->first_name }} {{ $record->employee->last_name }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-red-600 font-bold">{{ $record->time_in }}</td>
            </tr>
            @empty
            <tr><td colspan="2" class="p-4 text-center text-sm text-slate-500">No late employees today.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
