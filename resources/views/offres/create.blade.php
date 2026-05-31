@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Create Job Offer</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-4xl mx-auto">
    <form action="{{ route('offres.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-900">Job Title</label>
                <input type="text" name="titre" value="{{ old('titre') }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Department</label>
                <select name="departement_id" id="departement_id" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="">Select Department</option>
                    @foreach($departements as $dept)
                        <option value="{{ $dept->id }}" {{ old('departement_id') == $dept->id ? 'selected' : '' }}>{{ $dept->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Manager Responsible</label>
                <select name="manager_id" id="manager_id" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="">Select Manager</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" 
                                data-dept="{{ $manager->departement_id }}"
                                {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                            {{ $manager->prenom }} {{ $manager->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Minimum Salary</label>
                <input type="number" step="0.01" name="salaire_min" value="{{ old('salaire_min') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Maximum Salary</label>
                <input type="number" step="0.01" name="salaire_max" value="{{ old('salaire_max') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Status</label>
                <select name="statut" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="open" {{ old('statut') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ old('statut') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Job Description</label>
            <textarea name="description" rows="5" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="flex justify-end gap-x-6">
            <a href="{{ route('offres.index') }}" class="text-sm font-semibold text-slate-900 py-2">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow hover:bg-brand-500">Create Offer</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptSelect = document.getElementById('departement_id');
        const managerSelect = document.getElementById('manager_id');
        const managerOptions = Array.from(managerSelect.options);

        function filterManagers() {
            const selectedDeptId = deptSelect.value;
            
            // Clear and rebuild
            managerSelect.innerHTML = '';
            
            if (!selectedDeptId) {
                const placeholder = document.createElement('option');
                placeholder.text = "Select Department First";
                placeholder.value = "";
                managerSelect.add(placeholder);
                return;
            }

            // Filter options
            const filtered = managerOptions.filter(opt => {
                // Keep placeholder or matching dept
                return opt.value === "" || opt.getAttribute('data-dept') === selectedDeptId;
            });

            if (filtered.length <= 1 && filtered[0].value === "") {
                const noneOpt = document.createElement('option');
                noneOpt.text = "No managers in this department";
                noneOpt.value = "";
                managerSelect.add(noneOpt);
            } else {
                filtered.forEach(opt => {
                    // Clone the option to re-add it
                    const newOpt = opt.cloneNode(true);
                    managerSelect.add(newOpt);
                });
            }
        }

        deptSelect.addEventListener('change', filterManagers);

        // Run once on load
        if (deptSelect.value) {
            filterManagers();
            // Try to restore manager selection if old input exists
            const oldManagerId = "{{ old('manager_id') }}";
            if (oldManagerId) {
                managerSelect.value = oldManagerId;
            }
        }
    });
</script>
@endsection
