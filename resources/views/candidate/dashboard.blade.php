@extends('layouts.app') <!-- Candidate could use a different layout depending on context -->

@section('content')
<div class="pb-5 border-b border-slate-200 mb-6 flex items-center justify-between">
    <h3 class="text-2xl font-bold leading-6 text-slate-900">Candidate Dashboard</h3>
</div>

<div class="bg-white shadow sm:rounded-lg p-6 max-w-3xl">
    <h4 class="font-semibold text-lg text-slate-900 mb-2">Welcome to the Recruitment Portal</h4>
    <p class="text-slate-600 mb-6">Here you can track your submitted job applications and view active job offers.</p>
    
    <!-- Available Offers Button -->
    <a href="{{ route('offres.index') }}" class="inline-flex rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">View Active Job Offers</a>
</div>
@endsection
