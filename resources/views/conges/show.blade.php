@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Détails de la demande de Congé</h1>
    <a href="{{ route('conges.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Retour à la liste</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white px-4 py-6 shadow sm:rounded-lg">
        <dl class="space-y-4 text-sm">
            <div><dt class="font-medium text-slate-500">Employé</dt><dd class="text-slate-900 text-lg">{{ $conge->employee->prenom }} {{ $conge->employee->nom }}</dd></div>
            <div><dt class="font-medium text-slate-500">Type de Congé</dt><dd class="text-slate-900 capitalize">{{ str_replace('_', ' ', $conge->type_conge) }}</dd></div>
            <div><dt class="font-medium text-slate-500">Période</dt><dd class="text-slate-900">Du {{ $conge->date_debut->format('d/m/Y') }} au {{ $conge->date_fin->format('d/m/Y') }} ({{ $conge->nombre_jours }} jours)</dd></div>
            <div><dt class="font-medium text-slate-500">Motif</dt><dd class="text-slate-900 whitespace-pre-wrap">{{ $conge->motif }}</dd></div>
            <div><dt class="font-medium text-slate-500">Statut Actuel</dt><dd class="mt-1">
                @if($conge->statut === 'approved')
                    <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Accepté</span>
                @elseif($conge->statut === 'rejected')
                    <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Refusé</span>
                @else
                    <span class="inline-flex rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-600/20">En attente</span>
                @endif
            </dd></div>
        </dl>
    </div>

    @if((auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager')) && ($conge->statut === 'pending'))
    <div class="bg-slate-50 px-4 py-6 shadow sm:rounded-lg border border-slate-200">
        <h3 class="font-semibold text-lg text-slate-900 mb-4">Décision Management</h3>
        <form action="{{ route('conges.status', $conge) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            
            <div class="flex gap-4">
                <button type="submit" name="status" value="approved" class="flex-1 rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">Approuver</button>
                <button type="submit" name="status" value="rejected" class="flex-1 rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Refuser</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
