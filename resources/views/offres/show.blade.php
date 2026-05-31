@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $offre->title }}</h1>
        <p class="mt-1 text-sm font-medium text-brand-600">{{ $offre->departement->name ?? 'N/A' }} &bull; {{ $offre->location }} &bull; {{ ucfirst($offre->type) }}</p>
    </div>
    <div class="flex gap-4">
        <a href="{{ route('offres.edit', $offre) }}" class="rounded-md bg-white border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Edit Offer</a>
        <a href="{{ route('candidatures.create', $offre) }}" class="inline-flex items-center rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Simulate Apply</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white shadow sm:rounded-lg px-6 py-8">
            <h2 class="text-xl font-bold text-slate-900 mb-4 border-b pb-2">Description</h2>
            <div class="prose max-w-none text-slate-700 whitespace-pre-wrap">{{ $offre->description }}</div>
        </div>
        <div class="bg-white shadow sm:rounded-lg px-6 py-8">
            <h2 class="text-xl font-bold text-slate-900 mb-4 border-b pb-2">Requirements</h2>
            <div class="prose max-w-none text-slate-700 whitespace-pre-wrap">{{ $offre->requirements }}</div>
        </div>
    </div>
    
    <div>
        <div class="bg-slate-50 border border-slate-200 shadow-sm rounded-lg px-4 py-6">
            <h3 class="font-semibold text-slate-900 mb-4">Offer Status</h3>
            <div class="mb-4">
                @if($offre->is_active)
                <span class="inline-flex rounded-md bg-green-50 px-2.5 py-1 text-sm font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">Currently Active</span>
                @else
                <span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 text-sm font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/10">Currently Closed</span>
                @endif
            </div>
            
            <p class="text-sm font-medium text-slate-500">Candidatures Received: <span class="text-slate-900 font-bold ml-1">{{ $offre->candidatures()->count() }}</span></p>

            <form action="{{ route('offres.destroy', $offre) }}" method="POST" onsubmit="return confirm('Delete this job offer definitively?');" class="mt-8 border-t border-slate-200 pt-4">
                @csrf @method('DELETE')
                <button type="submit" class="w-full text-red-600 font-semibold hover:text-red-800 text-sm py-2">Delete Offer</button>
            </form>
        </div>
    </div>
</div>
@endsection
