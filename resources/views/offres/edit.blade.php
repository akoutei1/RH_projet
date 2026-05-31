@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Edit Job Offer: {{ $offre->title }}</h1>
</div>

<div class="bg-white px-4 py-8 shadow sm:rounded-lg max-w-4xl mx-auto">
    <form action="{{ route('offres.update', $offre) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-900">Job Title</label>
                <input type="text" name="title" value="{{ old('title', $offre->title) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-900">Department</label>
                <select name="departement_id" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    @foreach(\App\Models\Departement::all() as $dept)
                        <option value="{{ $dept->id }}" {{ old('departement_id', $offre->departement_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-900">Location</label>
                <input type="text" name="location" value="{{ old('location', $offre->location) }}" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-900">Employment Type</label>
                <select name="type" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="full-time" {{ old('type', $offre->type)=='full-time'?'selected':'' }}>Full-time</option>
                    <option value="part-time" {{ old('type', $offre->type)=='part-time'?'selected':'' }}>Part-time</option>
                    <option value="contract" {{ old('type', $offre->type)=='contract'?'selected':'' }}>Contract</option>
                    <option value="internship" {{ old('type', $offre->type)=='internship'?'selected':'' }}>Internship</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Job Description</label>
            <textarea name="description" rows="5" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('description', $offre->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-900">Requirements / Qualifications</label>
            <textarea name="requirements" rows="5" required class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ old('requirements', $offre->requirements) }}</textarea>
        </div>

        <!-- Checkbox with hidden fallback -->
        <input type="hidden" name="is_active" value="0">
        <div class="relative flex items-start">
            <div class="flex h-6 items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $offre->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
            </div>
            <div class="ml-3 text-sm leading-6">
                <label class="font-medium text-slate-900">Active Offer</label>
                <p class="text-slate-500">Uncheck to hide this offer from candidates.</p>
            </div>
        </div>

        <div class="flex justify-end gap-x-6">
            <a href="{{ route('offres.index') }}" class="text-sm font-semibold text-slate-900 py-2">Cancel</a>
            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow hover:bg-brand-500">Update Offer</button>
        </div>
    </form>
</div>
@endsection
