@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Edit Employee</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg sm:px-10">
    <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
            
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Matricule</label>
                <div class="mt-2">
                    <input type="text" name="matricule" value="{{ old('matricule', $employee->matricule) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">CIN</label>
                <div class="mt-2">
                    <input type="text" name="cin" value="{{ old('cin', $employee->cin) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">First Name (Prénom)</label>
                <div class="mt-2">
                    <input type="text" name="prenom" value="{{ old('prenom', $employee->prenom ?? explode(' ', $employee->user->name ?? '')[0]) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Last Name (Nom)</label>
                <div class="mt-2">
                    <input type="text" name="nom" value="{{ old('nom', $employee->nom ?? explode(' ', $employee->user->name ?? '')[1] ?? '') }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Gender (Sexe)</label>
                <div class="mt-2">
                    <select name="sexe" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                        <option value="M" {{ old('sexe', $employee->sexe) == 'M' ? 'selected' : '' }}>Male</option>
                        <option value="F" {{ old('sexe', $employee->sexe) == 'F' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Phone (Téléphone)</label>
                <div class="mt-2">
                    <input type="text" name="telephone" value="{{ old('telephone', $employee->telephone) }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Date of Birth (Date Naissance)</label>
                <div class="mt-2">
                    <input type="date" name="date_naissance" value="{{ old('date_naissance', \Carbon\Carbon::parse($employee->date_naissance)->format('Y-m-d')) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>
            
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium leading-6 text-slate-900">Address (Adresse)</label>
                <div class="mt-2">
                    <input type="text" name="adresse" value="{{ old('adresse', $employee->adresse) }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Job Title (Poste)</label>
                <div class="mt-2">
                    <input type="text" name="poste" value="{{ old('poste', $employee->poste) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Level (Niveau)</label>
                <div class="mt-2">
                    <input type="text" name="niveau" value="{{ old('niveau', $employee->niveau) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Hire Date (Date Embauche)</label>
                <div class="mt-2">
                    <input type="date" name="date_embauche" value="{{ old('date_embauche', \Carbon\Carbon::parse($employee->date_embauche)->format('Y-m-d')) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium leading-6 text-slate-900">Salary (Salaire Actuel)</label>
                <div class="mt-2">
                    <input type="number" step="0.01" name="salaire_actuel" value="{{ old('salaire_actuel', $employee->salaire_actuel) }}" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium leading-6 text-slate-900">Status</label>
                <div class="mt-2">
                    <select name="statut" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                        <option value="actif" {{ old('statut', $employee->statut) == 'actif' ? 'selected' : '' }}>Active</option>
                        <option value="inactif" {{ old('statut', $employee->statut) == 'inactif' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspendu" {{ old('statut', $employee->statut) == 'suspendu' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium leading-6 text-slate-900">Department</label>
                <div class="mt-2">
                    <select name="departement_id" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                        @foreach(\App\Models\Departement::all() as $dept)
                            <option value="{{ $dept->id }}" {{ old('departement_id', $employee->departement_id) == $dept->id ? 'selected' : '' }}>{{ $dept->nom ?? $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-x-6">
            <a href="{{ route('employees.index') }}" class="text-sm font-semibold leading-6 text-slate-900 hover:text-slate-700">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Update Employee</button>
        </div>
    </form>
</div>
@endsection
