@extends('layouts.app')

@section('content')
<div class="md:flex md:items-center md:justify-between mb-8">
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-slate-900 sm:truncate sm:text-3xl sm:tracking-tight">Employé: {{ $employee->prenom }} {{ $employee->nom }}</h2>
    </div>
    <div class="mt-4 flex md:ml-4 md:mt-0 gap-3">
        @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('manager') && auth()->user()->employee && $employee->departement_id === auth()->user()->employee->departement_id))
            <a href="{{ route('evaluations.create', $employee) }}" class="inline-flex items-center rounded-md bg-amber-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-700">Évaluer</a>
        @endif
        <a href="{{ route('employees.edit', $employee) }}" class="inline-flex items-center rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">Modifier</a>
    </div>
</div>

<div class="overflow-hidden bg-white shadow sm:rounded-lg mb-8">
    <div class="px-4 py-6 sm:px-6">
        <h3 class="text-base font-semibold leading-7 text-slate-900">Informations Personnelles</h3>
    </div>
    <div class="border-t border-slate-100 px-4 py-6 sm:px-6">
        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Nom complet</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->prenom }} {{ $employee->nom }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Matricule</dt>
                <dd class="mt-1 text-sm text-slate-900 font-mono">{{ $employee->matricule }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Email (Compte)</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->user->email ?? 'N/A' }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Rôle Système</dt>
                <dd class="mt-1 text-sm text-slate-900">
                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                        {{ ucfirst($employee->user->role->name ?? 'N/A') }}
                    </span>
                </dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Téléphone</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->telephone ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Département</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->departement->nom ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Poste</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->poste ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Date d'embauche</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $employee->date_embauche }}</dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-slate-500">Salaire Actuel</dt>
                <dd class="mt-1 text-sm text-slate-900 font-semibold text-green-600">{{ number_format($employee->salaire_actuel, 2) }} MAD</dd>
            </div>
        </dl>
    </div>
</div>

<!-- Tabs for related details (Salaries, Leaves, Evaluations) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Leaves -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Recent Leaves (Congés)</h3>
        <ul class="text-sm space-y-4">
            @forelse($details['leaves'] ?? [] as $leave)
                <li class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium text-slate-900">{{ $leave->type }}</p>
                        <p class="text-xs text-slate-500">{{ $leave->start_date }} to {{ $leave->end_date }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ $leave->status === 'approved' ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-yellow-50 text-yellow-700 ring-1 ring-inset ring-yellow-600/20' }}">
                        {{ ucfirst($leave->status) }}
                    </span>
                </li>
            @empty
                <li class="text-sm text-slate-400">No leaves found.</li>
            @endforelse
        </ul>
    </div>

    <!-- Evaluations -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Recent Evaluations</h3>
        <ul class="text-sm space-y-4">
            @forelse($details['evaluations'] ?? [] as $eval)
                <li class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium text-slate-900">Period: {{ $eval->period }}</p>
                        <p class="text-xs text-slate-500">By Manager ID: {{ $eval->manager_id }}</p>
                    </div>
                    <span class="text-lg font-bold text-brand-600">{{ $eval->score }}/100</span>
                </li>
            @empty
                <li class="text-sm text-slate-400">No evaluations found.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Department History -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Department History (Parcours)</h3>
        <ul class="text-sm space-y-4">
            @forelse($details['departements'] ?? [] as $hist)
                <li class="border-l-2 border-brand-500 pl-4 py-1">
                    <p class="font-medium text-slate-900">{{ $hist->departement->nom ?? 'Unknown' }}</p>
                    <p class="text-xs text-slate-500">From {{ $hist->date_debut }} {{ $hist->date_fin ? 'to '.$hist->date_fin : '(Present)' }}</p>
                </li>
            @empty
                <li class="text-sm text-slate-400">No department history found.</li>
            @endforelse
        </ul>
    </div>

    <!-- Status History -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Status History (États)</h3>
        <ul class="text-sm space-y-4">
            @forelse($details['etats'] ?? [] as $etat)
                <li class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium text-slate-900">{{ ucfirst($etat->statut) }}</p>
                        <p class="text-xs text-slate-500">Since {{ $etat->date_changement }}</p>
                    </div>
                    <p class="text-xs text-slate-400 italic">"{{ $etat->raison }}"</p>
                </li>
            @empty
                <li class="text-sm text-slate-400">No status history found.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Promotions -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Promotions History</h3>
        <ul class="text-sm space-y-4 mb-6">
            @forelse($details['promotions'] ?? [] as $promo)
                <li class="border-b pb-2">
                    <div class="flex justify-between">
                        <p class="font-medium text-slate-900">{{ $promo->nouveau_poste }}</p>
                        <span class="text-xs text-slate-500">{{ $promo->date_promotion }}</span>
                    </div>
                    <p class="text-xs text-slate-500">From {{ $promo->ancien_poste }}</p>
                </li>
            @empty
                <li class="text-sm text-slate-400">No promotions recorded.</li>
            @endforelse
        </ul>

        <div class="mt-6 border-t pt-6 bg-slate-50 p-4 rounded-lg">
            <h4 class="text-sm font-semibold text-slate-900 mb-4">Promouvoir (Nouvelle Promotion)</h4>
            <form action="{{ route('employees.promote', $employee) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" name="nouveau_poste" placeholder="Nouveau Poste" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                    <input type="text" name="nouveau_niveau" placeholder="Nouveau Niveau (ex: Senior)" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                    <input type="number" step="0.01" name="nouveau_salaire" placeholder="Nouveau Salaire (MAD)" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                    <select name="nouveau_departement_id" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                        @foreach(\App\Models\Departement::all() as $dept)
                            <option value="{{ $dept->id }}" {{ $employee->departement_id == $dept->id ? 'selected' : '' }}>
                                {{ $dept->nom ?? $dept->name }} {{ $employee->departement_id == $dept->id ? '(Actuel)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Enregistrer la Promotion & Mutation</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Benefits -->
    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4 text-slate-900">Benefits & Mutual (Avantages)</h3>
        <ul class="text-sm space-y-4 mb-6">
            @forelse($details['benefices'] ?? [] as $ben)
                <li class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium text-slate-900">{{ $ben->nom }}</p>
                        <p class="text-xs text-slate-500">{{ $ben->type_benefice }} - Depuis {{ $ben->date_debut }}</p>
                    </div>
                    <p class="font-semibold text-slate-900">{{ number_format($ben->montant_mensuel, 2) }} MAD</p>
                </li>
            @empty
                <li class="text-sm text-slate-400">No benefits found.</li>
            @endforelse
        </ul>

        <div class="mt-6 border-t pt-6">
            <h4 class="text-sm font-semibold text-slate-900 mb-4">Ajouter un Avantage (Benefit)</h4>
            <form action="{{ route('employees.benefits.add', $employee) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                <input type="text" name="nom" placeholder="Nom (ex: Mutuelle AXA)" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                <input type="text" name="type_benefice" placeholder="Type (ex: Assurance)" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                <input type="number" step="0.01" name="montant_mensuel" placeholder="Montant mensuel (MAD)" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                <input type="date" name="date_debut" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
                <div class="sm:col-span-2 lg:col-span-4">
                    <button type="submit" class="w-full rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Ajouter l'avantage</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
