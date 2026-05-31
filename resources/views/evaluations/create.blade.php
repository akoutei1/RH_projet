@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Nouvelle Évaluation pour {{ $employee->prenom }} {{ $employee->nom }}</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('evaluations.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="employe_id" value="{{ $employee->id }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-900">Période (Mois-Année)</label>
                <input type="month" name="periode" value="{{ old('periode', date('Y-m')) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Score Global (0-100)</label>
                <input type="number" name="score_global" min="0" max="100" value="{{ old('score_global') }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-900">Communication (0-10)</label>
                <input type="number" name="note_communication" min="0" max="10" step="0.5" value="{{ old('note_communication') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Compétence Technique (0-10)</label>
                <input type="number" name="note_competence" min="0" max="10" step="0.5" value="{{ old('note_competence') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Commentaires & Feedback</label>
            <textarea name="commentaire" rows="5" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('commentaire') }}</textarea>
        </div>

        <div class="flex justify-end gap-x-6">
            <a href="{{ route('employees.show', $employee) }}" class="text-sm font-semibold text-slate-900 py-2">Annuler</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow hover:bg-brand-500">Enregistrer l'évaluation</button>
        </div>
    </form>
</div>
@endsection
