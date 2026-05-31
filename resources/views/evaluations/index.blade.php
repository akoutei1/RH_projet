@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Evaluations History</h1>
    </div>
</div>

<div class="mt-4 flow-root">
    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
                <table class="min-w-full divide-y divide-slate-300">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Employee</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Evaluator</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Period</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Score</th>
                            <th class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($evaluations as $eval)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900">{{ $eval->employee->first_name }} {{ $eval->employee->last_name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $eval->evaluator->name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $eval->period }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-bold text-brand-600">{{ $eval->score }}/100</td>
                            <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium pr-6">
                                <a href="{{ route('evaluations.show', $eval) }}" class="text-brand-600 hover:text-brand-900 mr-3">View</a>
                                <a href="{{ route('evaluations.edit', $eval) }}" class="text-brand-600 hover:text-brand-900">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">{{ $evaluations->links() }}</div>
@endsection
