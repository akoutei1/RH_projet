@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Historique des Présences (Attendance)</h1>
        <p class="mt-2 text-sm text-slate-700">Consultez les heures d'arrivée et de départ de vos collaborateurs.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('attendance.retards') }}" class="block rounded-md bg-yellow-500 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-yellow-400">Voir les retardataires</a>
    </div>
</div>

<div class="bg-white p-4 shadow sm:rounded-lg mb-6">
    <form method="GET" action="{{ route('attendance.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Du (Date Début)</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="mt-1 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium leading-6 text-slate-900">Au (Date Fin)</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="mt-1 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm">
        </div>
        <div>
            <button type="submit" class="w-full rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">Filtrer</button>
        </div>
    </form>
</div>

<div class="mt-4 flow-root">
    <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
                <table class="min-w-full divide-y divide-slate-300">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900">Date</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Employé</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Arrivée (In)</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Départ (Out)</th>
                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($attendances as $att)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($att->date)->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-slate-900">
                                {{ $att->employee->prenom }} {{ $att->employee->nom }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-mono text-slate-600">
                                {{ $att->heure_arrivee ?? '--:--' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-mono text-slate-600">
                                {{ $att->heure_sortie ?? '--:--' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                @if($att->statut === 'present')
                                    <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Présent</span>
                                @elseif($att->statut === 'late')
                                    <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Retard</span>
                                @else
                                    <span class="inline-flex rounded-md bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/20">{{ $att->statut }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    {{ $attendances->appends(request()->query())->links() }}
</div>
@endsection
