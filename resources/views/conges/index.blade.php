@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Demandes de Congés</h1>
        <p class="mt-2 text-sm text-slate-700">Historique complet des demandes de congés et absences.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('conges.create') }}" class="block rounded-md bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Nouvelle Demande</a>
    </div>
</div>

<div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
    <table class="min-w-full divide-y divide-slate-300">
        <thead class="bg-slate-50">
            <tr>
                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Employé</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Type</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Période</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Jours</th>
                <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Statut</th>
                <th class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($conges as $conge)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900">
                    {{ $conge->employee->prenom }} {{ $conge->employee->nom }}
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 capitalize">
                    {{ str_replace('_', ' ', $conge->type_conge) }}
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                    {{ $conge->date_debut->format('d/m/Y') }} au {{ $conge->date_fin->format('d/m/Y') }}
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                    {{ $conge->nombre_jours }} j
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-sm">
                    @if($conge->statut === 'approved')
                        <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Accepté</span>
                    @elseif($conge->statut === 'rejected')
                        <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Refusé</span>
                    @else
                        <span class="inline-flex rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-600/20">En attente</span>
                    @endif
                </td>
                <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium pr-6">
                    <a href="{{ route('conges.show', $conge) }}" class="text-brand-600 hover:text-brand-900">Détails</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $conges->links() }}</div>
@endsection
