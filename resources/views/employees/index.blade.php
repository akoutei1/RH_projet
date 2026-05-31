@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Employees</h1>
        <p class="mt-2 text-sm text-slate-700">A list of all employees including their name, department, phone, and status.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('employees.create') }}" class="block rounded-md bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-brand-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Add Employee</a>
    </div>
</div>

{{-- ===== PASSWORD BANNER (shows only right after employee creation) ===== --}}
@if(session('employee_password'))
<div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4 shadow-sm">
    <div class="flex items-start gap-3">
        <div class="mt-0.5 flex-shrink-0">
            <svg class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
            </svg>
        </div>
        <div class="flex-1">
            <h3 class="text-sm font-semibold text-amber-800">Identifiants du nouvel employé — À conserver !</h3>
            <p class="mt-1 text-sm text-amber-700">Ces informations ne seront affichées qu'une seule fois.</p>
            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-md bg-white border border-amber-200 px-3 py-2">
                    <p class="text-xs text-amber-600 font-medium">Email (Identifiant)</p>
                    <p class="font-mono text-sm font-bold text-slate-900 select-all">{{ session('employee_email') }}</p>
                </div>
                <div class="rounded-md bg-white border border-amber-200 px-3 py-2">
                    <p class="text-xs text-amber-600 font-medium">Mot de passe temporaire</p>
                    <p class="font-mono text-sm font-bold text-slate-900 select-all">{{ session('employee_password') }}</p>
                </div>
            </div>
            <p class="mt-2 text-xs text-amber-600">⚠️ Transmettez ces identifiants à l'employé de manière sécurisée. Il pourra changer son mot de passe après connexion.</p>
        </div>
    </div>
</div>
@endif

{{-- ===== FILTER BAR ===== --}}
<div class="bg-white shadow sm:rounded-lg p-4 mb-6">
    <form method="GET" action="{{ route('employees.index') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-4 items-end">
        
        {{-- Search --}}
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Recherche (Nom / Matricule)</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                   placeholder="ex: Dupont, EMP-001..."
                   class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
        </div>

        {{-- Department --}}
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Département</label>
            <select name="departement_id" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
                <option value="">Tous les départements</option>
                @foreach($departements as $dept)
                    <option value="{{ $dept->id }}" {{ ($filters['departement_id'] ?? '') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Statut</label>
            <select name="statut" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
                <option value="">Tous les statuts</option>
                <option value="actif"    {{ ($filters['statut'] ?? '') == 'actif'    ? 'selected' : '' }}>Actif</option>
                <option value="inactif"  {{ ($filters['statut'] ?? '') == 'inactif'  ? 'selected' : '' }}>Inactif</option>
                <option value="suspendu" {{ ($filters['statut'] ?? '') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
            </select>
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Rôle</label>
            <select name="role_id" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
                <option value="">Tous les rôles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ ($filters['role_id'] ?? '') == $role->id ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Buttons + Managers Toggle --}}
        <div class="flex flex-col gap-2">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">
                    Filtrer
                </button>
                @if(array_filter($filters))
                    <a href="{{ route('employees.index') }}" class="rounded-md bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-200">
                        Reset
                    </a>
                @endif
            </div>
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input type="checkbox" name="only_managers" value="1"
                       {{ !empty($filters['only_managers']) ? 'checked' : '' }}
                       onchange="this.form.submit()"
                       class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                <span class="text-xs font-medium text-slate-600">Managers actifs seulement</span>
            </label>
        </div>
    </form>

    {{-- Active filter count --}}
    @php $activeFilters = count(array_filter($filters)); @endphp
    @if($activeFilters > 0)
        <p class="mt-3 text-xs text-slate-500">
            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                {{ $activeFilters }} filtre(s) actif(s)
            </span>
            &mdash; {{ $employees->total() }} résultat(s) trouvé(s)
        </p>
    @endif
</div>

{{-- ===== TABLE ===== --}}
<div class="mt-4 flow-root">
    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
                <table class="min-w-full divide-y divide-slate-300">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900 sm:pl-6">Nom</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Département</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Téléphone</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Statut</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($employees as $emp)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900 sm:pl-6">
                                {{ $emp->prenom }} {{ $emp->nom }}
                                <p class="text-xs text-slate-400 font-normal">{{ $emp->matricule }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                {{ $emp->departement->nom ?? 'N/A' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $emp->telephone ?? '-' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                    {{ $emp->statut === 'actif' ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20' }}">
                                    {{ ucfirst($emp->statut) }}
                                </span>
                            </td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <a href="{{ route('employees.show', $emp) }}" class="text-brand-600 hover:text-brand-900 mr-3">Détails</a>
                                
                                {{-- Moved to show page or evaluations module as per user request --}}
                                {{-- @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('manager') && auth()->user()->employee && $emp->departement_id === auth()->user()->employee->departement_id))
                                    <a href="{{ route('evaluations.create', $emp) }}" class="text-amber-600 hover:text-amber-900 mr-3">Évaluer</a>
                                @endif --}}

                                <a href="{{ route('employees.edit', $emp) }}" class="text-brand-600 hover:text-brand-900 mr-3">Modifier</a>
                                
                                @if(auth()->user()->hasRole('admin'))
                                    <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet employé ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-slate-400">
                                @if(array_filter($filters))
                                    Aucun employé ne correspond aux filtres appliqués.
                                    <a href="{{ route('employees.index') }}" class="text-brand-600 hover:underline ml-1">Réinitialiser les filtres</a>
                                @else
                                    Aucun employé trouvé. <a href="{{ route('employees.create') }}" class="text-brand-600 hover:underline">Ajouter le premier employé</a>.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    {{ $employees->links() }}
</div>
@endsection
