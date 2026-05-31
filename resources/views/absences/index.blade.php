@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Absences</h1>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('absences.create') }}" class="block rounded-md bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Record Absence</a>
    </div>
</div>

<div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
    <table class="min-w-full divide-y divide-slate-300">
        <thead class="bg-slate-50">
            <tr>
                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Employee</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Date</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Status</th>
                <th class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($absences as $absence)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900">{{ $absence->employee->first_name }} {{ $absence->employee->last_name }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $absence->date }}</td>
                <td class="whitespace-nowrap px-3 py-4 text-sm">
                    @if($absence->is_justified)
                        <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Justified</span>
                    @else
                        <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Unjustified</span>
                    @endif
                </td>
                <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium pr-6">
                    <a href="{{ route('absences.show', $absence) }}" class="text-brand-600 hover:text-brand-900 mr-3">View</a>
                    <a href="{{ route('absences.edit', $absence) }}" class="text-brand-600 hover:text-brand-900 mr-3">Edit</a>
                    <form action="{{ route('absences.destroy', $absence) }}" method="POST" class="inline" onsubmit="return confirm('Delete?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Del</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $absences->links() }}</div>
@endsection
