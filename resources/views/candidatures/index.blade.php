@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Candidatures List</h1>
    </div>
</div>

<div class="mt-4 flow-root">
    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
                <table class="min-w-full divide-y divide-slate-300">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Job Offer</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Candidate</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Phone</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Status</th>
                            <th class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($candidatures as $cand)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900">{{ $cand->offre->title }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $cand->candidat->first_name }} {{ $cand->candidat->last_name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $cand->candidat->phone }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-bold">
                                <span class="capitalize {{ $cand->status == 'accepted' ? 'text-green-600' : ($cand->status == 'rejected' ? 'text-red-600' : 'text-blue-600') }}">{{ $cand->status }}</span>
                            </td>
                            <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium pr-6">
                                <a href="{{ route('candidatures.show', $cand) }}" class="text-brand-600 hover:text-brand-900">Review</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">{{ $candidatures->links() }}</div>
@endsection
