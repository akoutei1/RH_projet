@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Assign New Task</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-2xl mx-auto">
    <form action="{{ route('tasks.store') }}" method="POST" id="taskForm" class="space-y-6">
        @csrf
        
        {{-- Department Selection --}}
        <div>
            <label for="dept_filter" class="block text-sm font-medium text-slate-900">1. Select Department</label>
            <select id="dept_filter" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
                <option value="">Choose a department...</option>
                @foreach($departements as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- Selection Type --}}
        <div>
            <label class="block text-sm font-medium text-slate-900">2. Type of Recipient</label>
            <div class="mt-2 flex gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="person_type" value="employee" checked class="h-4 w-4 text-brand-600 focus:ring-brand-600">
                    <span class="text-sm text-slate-700">Employé</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="person_type" value="manager" class="h-4 w-4 text-brand-600 focus:ring-brand-600">
                    <span class="text-sm text-slate-700">Manageur</span>
                </label>
            </div>
        </div>

        {{-- Employee Selection (Filtered by Department & Type) --}}
        <div>
            <label for="employe_id" class="block text-sm font-medium text-slate-900">3. Assign to Person</label>
            <select name="employe_id" id="employe_id" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
                <option value="">Select department first...</option>
                @foreach($employees as $emp)
                    @php 
                        $isManager = str_contains(strtolower($emp->user->role->name ?? ''), 'manager') || str_contains(strtolower($emp->user->role->name ?? ''), 'admin');
                    @endphp
                    <option value="{{ $emp->id }}" 
                            data-dept="{{ $emp->departement_id }}" 
                            data-type="{{ $isManager ? 'manager' : 'employee' }}"
                            style="display: none;"
                            {{ old('employe_id') == $emp->id ? 'selected' : '' }}>
                        [{{ $emp->matricule }}] {{ $emp->prenom }} {{ $emp->nom }} — {{ $emp->poste }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Task Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="ex: Finalize Monthly Report" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Description / Instructions</label>
            <textarea name="description" rows="4" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Deadline (Date limite)</label>
            <input type="date" name="deadline" value="{{ old('deadline') }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600 sm:text-sm">
            @error('deadline') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end gap-x-6 border-t border-slate-100 pt-6">
            <a href="{{ route('tasks.index') }}" class="text-sm font-semibold text-slate-900">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-brand-500 transition-colors">
                Assign Task
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptSelect = document.getElementById('dept_filter');
        const typeRadios = document.querySelectorAll('input[name="person_type"]');
        const empSelect = document.getElementById('employe_id');
        const options = Array.from(empSelect.options);

        function updateFilter() {
            const selectedDept = deptSelect.value;
            const selectedType = document.querySelector('input[name="person_type"]:checked').value;
            
            // Clear current selection
            empSelect.value = "";
            
            if (!selectedDept) {
                empSelect.innerHTML = '<option value="">Select department first...</option>';
                return;
            }

            // Filter options by both Department AND Type
            const filteredOptions = options.filter(opt => {
                if (opt.value === "") return true;
                return opt.getAttribute('data-dept') === selectedDept && 
                       opt.getAttribute('data-type') === selectedType;
            });

            // Rebuild select
            empSelect.innerHTML = "";
            if (filteredOptions.length <= 1) { // only the placeholder
                const emptyOpt = document.createElement('option');
                emptyOpt.text = "No active " + selectedType + "s in this department";
                emptyOpt.value = "";
                empSelect.add(emptyOpt);
            } else {
                const placeholder = document.createElement('option');
                placeholder.text = "Select " + selectedType + "...";
                placeholder.value = "";
                empSelect.add(placeholder);
                
                filteredOptions.forEach(opt => {
                    if (opt.value !== "") {
                        opt.style.display = "block";
                        empSelect.add(opt);
                    }
                });
            }
        }

        deptSelect.addEventListener('change', updateFilter);
        typeRadios.forEach(radio => radio.addEventListener('change', updateFilter));

        // Trigger on load
        if (deptSelect.value) {
            updateFilter();
        }
    });
</script>
@endsection
