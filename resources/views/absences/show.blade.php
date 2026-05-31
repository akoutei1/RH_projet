@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Absence Details</h1>
    <a href="{{ route('absences.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white px-4 py-6 shadow sm:rounded-lg">
        <dl class="space-y-4 text-sm">
            <div><dt class="font-medium text-slate-500">Employee</dt><dd class="text-slate-900">{{ $absence->employee->first_name }} {{ $absence->employee->last_name }}</dd></div>
            <div><dt class="font-medium text-slate-500">Date</dt><dd class="text-slate-900">{{ $absence->date }}</dd></div>
            <div><dt class="font-medium text-slate-500">Notes / Reason</dt><dd class="text-slate-900 whitespace-pre-wrap">{{ $absence->reason }}</dd></div>
            <div>
                <dt class="font-medium text-slate-500 mb-1">Status</dt>
                <dd>
                    @if($absence->is_justified)
                        <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Justified</span>
                        @if($absence->justification_document)
                            <a href="{{ asset('storage/' . $absence->justification_document) }}" target="_blank" class="ml-2 text-brand-600 underline text-xs">View Document</a>
                        @endif
                    @else
                        <span class="inline-flex rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Unjustified</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    <!-- Validation Form -->
    <div class="bg-slate-50 px-4 py-6 shadow sm:rounded-lg border border-slate-200">
        <h3 class="font-semibold text-lg text-slate-900 mb-4">Validate / Justify Absence</h3>
        <form action="{{ route('absences.validate', $absence) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')
            
            <div>
                <label class="block text-sm font-medium text-slate-900">Status</label>
                <select name="is_justified" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="1" {{ $absence->is_justified ? 'selected' : '' }}>Justified</option>
                    <option value="0" {{ !$absence->is_justified ? 'selected' : '' }}>Unjustified</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Attachment (PDF/JPG)</label>
                <input type="file" name="justification_document" class="mt-2 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
            </div>

            <button type="submit" class="w-full rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">Update Validation</button>
        </form>
    </div>
</div>
@endsection
