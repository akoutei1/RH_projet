@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Department: {{ $departement->nom }}</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg mb-8">
    <p class="text-slate-600">{{ $departement->description ?? 'No description.' }}</p>
    <p class="mt-4 text-sm text-slate-500 font-medium">Headcount: {{ $details['employees_count'] ?? 0 }}</p>
</div>

<div class="bg-white shadow sm:rounded-lg p-6">
    <h3 class="text-lg font-semibold mb-4 text-slate-900">Employees in Department</h3>
    <ul class="divide-y divide-slate-100">
        @forelse($details['employees'] ?? [] as $emp)
        <li class="py-3 flex justify-between">
            <span class="text-sm font-medium text-slate-900">{{ $emp->prenom }} {{ $emp->nom }}</span>
            <a href="{{ route('employees.show', $emp) }}" class="text-sm text-brand-600 hover:text-brand-900">View</a>
        </li>
        @empty
        <li class="py-3 text-sm text-slate-500">No employees assigned here yet.</li>
        @endforelse
    </ul>
</div>
@endsection
