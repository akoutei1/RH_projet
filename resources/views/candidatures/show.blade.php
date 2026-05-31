@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Candidature Review</h1>
    <a href="{{ route('candidatures.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white shadow sm:rounded-lg px-6 py-6 border-t-4 border-slate-900">
            <h3 class="font-bold text-lg text-slate-900 border-b pb-2 mb-4">Candidate Information</h3>
            <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                <div><dt class="text-sm font-medium text-slate-500">Name</dt><dd class="text-slate-900 mb-2">{{ $candidature->candidat->first_name }} {{ $candidature->candidat->last_name }}</dd></div>
                <div><dt class="text-sm font-medium text-slate-500">Email</dt><dd class="text-slate-900 mb-2">{{ $candidature->candidat->email }}</dd></div>
                <div><dt class="text-sm font-medium text-slate-500">Phone</dt><dd class="text-slate-900 mb-2">{{ $candidature->candidat->phone }}</dd></div>
                <div><dt class="text-sm font-medium text-slate-500">Applied Role</dt><dd class="text-brand-600 font-semibold">{{ $candidature->offre->title }}</dd></div>
            </dl>
            
            <div class="mt-6 border-t pt-4">
                <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" class="inline-flex items-center rounded-md bg-white border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">View Resume (CV) Document</a>
            </div>
        </div>

        @if($candidature->cover_letter)
        <div class="bg-white shadow sm:rounded-lg px-6 py-6">
            <h3 class="font-bold text-lg text-slate-900 border-b pb-2 mb-4">Cover Letter</h3>
            <p class="whitespace-pre-wrap text-sm text-slate-700 leading-relaxed">{{ $candidature->cover_letter }}</p>
        </div>
        @endif
    </div>

    <!-- Actions Box -->
    <div class="bg-slate-50 shadow sm:rounded-lg px-6 py-6 border border-slate-200 h-fit">
        <h3 class="font-bold text-lg text-slate-900 mb-4">Update Status</h3>
        
        <form action="{{ route('candidatures.status', $candidature) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-slate-900">Current Status</label>
                <select name="status" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">
                    <option value="pending" {{ $candidature->status == 'pending' ? 'selected':'' }}>Pending review</option>
                    <option value="screening" {{ $candidature->status == 'screening' ? 'selected':'' }}>Screening</option>
                    <option value="interview" {{ $candidature->status == 'interview' ? 'selected':'' }}>Interviewing</option>
                    <option value="accepted" {{ $candidature->status == 'accepted' ? 'selected':'' }}>Offer Accepted</option>
                    <option value="rejected" {{ $candidature->status == 'rejected' ? 'selected':'' }}>Rejected</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-900">Internal Feedback Notes</label>
                <textarea name="feedback" rows="3" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 sm:text-sm">{{ $candidature->feedback }}</textarea>
            </div>
            
            <button type="submit" class="w-full rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-700">Update Profile</button>
        </form>
    </div>
</div>
@endsection
