@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Submit Leave Request (Demande de Congé)</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('conges.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Leave Type (Type de Congé)</label>
            <select name="type_conge" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm sm:leading-6">
                <option value="annuel" {{ old('type_conge') == 'annuel' ? 'selected' : '' }}>Annual (Annuel)</option>
                <option value="maladie" {{ old('type_conge') == 'maladie' ? 'selected' : '' }}>Sick Leave (Maladie)</option>
                <option value="maternite" {{ old('type_conge') == 'maternite' ? 'selected' : '' }}>Maternity (Maternité)</option>
                <option value="sans_solde" {{ old('type_conge') == 'sans_solde' ? 'selected' : '' }}>Unpaid (Sans solde)</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Start Date (Date Début)</label>
                <input type="date" name="date_debut" value="{{ old('date_debut') }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">End Date (Date Fin)</label>
                <input type="date" name="date_fin" value="{{ old('date_fin') }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Days Requested (Nombre de jours)</label>
            <input type="number" min="1" name="nombre_jours" value="{{ old('nombre_jours', 1) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Reason / Notes (Motif)</label>
            <textarea name="motif" rows="3" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('motif') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-x-6">
            <a href="{{ route('conges.index') }}" class="text-sm font-semibold leading-6 text-slate-900">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Submit Request</button>
        </div>
    </form>
</div>
@endsection
