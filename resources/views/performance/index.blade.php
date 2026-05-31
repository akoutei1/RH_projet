@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Company Performance Reports</h1>
</div>

<div class="bg-white p-4 shadow sm:rounded-lg mb-6 max-w-xl">
    <form method="GET" action="{{ route('performance.index') }}" class="flex items-end gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-slate-900">Period (YYYY-MM)</label>
            <input type="month" name="period" value="{{ $period }}" class="mt-1 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
        </div>
        <button type="submit" class="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700">Generate Report</button>
    </form>
</div>

<div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
    <table class="min-w-full divide-y divide-slate-300">
        <thead class="bg-emerald-50">
            <tr>
                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Rank</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Employee</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Final Score</th>
                <th class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($reports as $index => $rep)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-bold text-slate-500">#{{ $index + 1 }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-slate-900">{{ $rep->employee->first_name }} {{ $rep->employee->last_name }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm font-bold {{ $rep->score > 80 ? 'text-green-600' : 'text-brand-600' }}">{{ number_format($rep->score, 2) }}</td>
                <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium pr-6">
                    <a href="{{ route('performance.show', ['employee' => $rep->employee, 'period' => $period]) }}" class="text-brand-600 hover:text-brand-900">View Breakdown</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="p-4 text-center text-sm text-slate-500">No performance records for this period. Run score generation logic or ensure evaluations/tasks exist.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reports->appends(request()->query())->links() }}</div>
@endsection
