@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Enregistrer une Absence</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('absences.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Employé</label>
            <select name="employe_id" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm sm:leading-6">
                <option value="">Sélectionner un employé</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ old('employe_id') == $emp->id ? 'selected' : '' }}>{{ $emp->prenom }} {{ $emp->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Type d'absence</label>
                <select name="type" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="injustifiée">Injustifiée</option>
                    <option value="préparée">Préparée / Prévue</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Date</label>
                <input type="date" name="date_debut" value="{{ old('date_debut', date('Y-m-d')) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Notes / Justification initiale</label>
            <textarea name="justification" rows="3" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('justification') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-x-6">
            <a href="{{ route('absences.index') }}" class="text-sm font-semibold leading-6 text-slate-900">Annuler</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
