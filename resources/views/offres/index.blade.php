@extends('layouts.app')

@section('content')
<div class="sm:flex sm:items-center mb-8">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold leading-6 text-slate-900">Job Offers</h1>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('offres.create') }}" class="block rounded-md bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-brand-500">Create New Offer</a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($offres as $offre)
    <div class="bg-white rounded-lg shadow border border-slate-200 flex flex-col justify-between">
        <div class="p-5 relative">
            @if($offre->is_active)
            <span class="absolute top-4 right-4 inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Active</span>
            @else
            <span class="absolute top-4 right-4 inline-flex items-center rounded-full bg-slate-50 px-2.5 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">Closed</span>
            @endif
            
            <h3 class="text-lg font-bold text-slate-900 pr-16">{{ $offre->title }}</h3>
            <p class="mt-1 text-sm font-medium text-brand-600">{{ $offre->departement->name ?? 'N/A' }} &bull; {{ ucfirst($offre->type) }}</p>
            <p class="mt-3 text-sm text-slate-500 line-clamp-3">{{ $offre->description }}</p>
        </div>
        <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 flex justify-between items-center rounded-b-lg text-sm">
            <span class="text-slate-500 flex items-center">
                <svg class="mr-1.5 h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" />
                </svg>
                {{ $offre->location }}
            </span>
            <div class="flex gap-2">
                <a href="{{ route('offres.edit', $offre) }}" class="text-slate-600 hover:text-slate-900 font-medium">Edit</a>
                <a href="{{ route('offres.show', $offre) }}" class="text-brand-600 hover:text-brand-900 font-medium ml-2">View</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-8 text-center text-slate-500 bg-white shadow rounded-lg border border-slate-200">
        No job offers created yet.
    </div>
    @endforelse
</div>
<div class="mt-6 align-middle">{{ $offres->links() }}</div>
@endsection
