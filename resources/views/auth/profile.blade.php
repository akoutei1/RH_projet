@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900 line-height-6">User Profile</h1>
        <p class="text-sm text-slate-600 mt-1">Manage your account settings and view your professional information.</p>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-md bg-green-50 p-4 ring-1 ring-inset ring-green-600/20">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4.01-5.52z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Profile Sidebar --}}
        <div class="space-y-6">
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="p-6 text-center">
                    <div class="inline-block h-24 w-24 rounded-full bg-slate-100 ring-4 ring-white relative overflow-hidden">
                        @if($user->employee && $user->employee->photo)
                            <img src="{{ asset('storage/' . $user->employee->photo) }}" alt="" class="h-full w-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full w-full bg-brand-50 text-brand-600 text-3xl font-bold uppercase">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <h2 class="mt-4 text-xl font-bold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-sm font-medium text-brand-600">{{ $user->role->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $user->email }}</p>
                </div>
                <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <div class="flex justify-between text-xs font-medium">
                        <span class="text-slate-500 uppercase tracking-wider">Account Active</span>
                        <span class="text-green-600">Yes</span>
                    </div>
                </div>
            </div>

            @if($user->employee)
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Job Information
                </h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs text-slate-500">Matricule</dt>
                        <dd class="text-sm font-medium text-slate-900">{{ $user->employee->matricule }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Department</dt>
                        <dd class="text-sm font-medium text-slate-900 text-brand-600">{{ $user->employee->departement->nom ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Position</dt>
                        <dd class="text-sm font-medium text-slate-900">{{ $user->employee->poste }}</dd>
                    </div>
                </dl>
            </div>
            @endif
        </div>

        {{-- Main Settings --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-slate-900">Personal Information</h3>
                    <div class="mt-2 max-w-xl text-sm text-slate-500">
                        <p>Change your public profile information like name and email address.</p>
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-4">
                                <label for="name" class="block text-sm font-medium leading-6 text-slate-900">Full Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Email Address</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="telephone" class="block text-sm font-medium leading-6 text-slate-900">Phone Number</label>
                                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $user->employee->telephone ?? '') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="date_naissance" class="block text-sm font-medium leading-6 text-slate-900">Date of Birth</label>
                                <input type="date" name="date_naissance" id="date_naissance" value="{{ old('date_naissance', $user->employee?->date_naissance?->format('Y-m-d') ?? '') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                            </div>

                            <div class="col-span-6">
                                <label for="adresse" class="block text-sm font-medium leading-6 text-slate-900">Physical Address</label>
                                <input type="text" name="adresse" id="adresse" value="{{ old('adresse', $user->employee->adresse ?? '') }}" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="sexe" class="block text-sm font-medium leading-6 text-slate-900">Gender</label>
                                <select name="sexe" id="sexe" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
                                    <option value="M" {{ (old('sexe', $user->employee->sexe ?? '') == 'M') ? 'selected' : '' }}>Masculin</option>
                                    <option value="F" {{ (old('sexe', $user->employee->sexe ?? '') == 'F') ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end border-t border-slate-100 pt-6">
                            <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-slate-900">Security</h3>
                    <div class="mt-2 max-w-xl text-sm text-slate-500">
                        <p>Change your account password to keep your profile secure.</p>
                    </div>
                    <form action="#" method="POST" class="mt-5 space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="current_password" class="block text-sm font-medium text-slate-900 line-height-6">Current Password</label>
                                <input type="password" name="current_password" id="current_password" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm">
                            </div>
                        </div>
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="new_password" class="block text-sm font-medium text-slate-900">New Password</label>
                                <input type="password" name="new_password" id="new_password" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm">
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label for="new_password_confirmation" class="block text-sm font-medium text-slate-900">Confirm Password</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="mt-2 block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm">
                            </div>
                        </div>

                        <div class="flex items-center justify-end border-t border-slate-100 pt-6">
                            <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($user->employee)
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-slate-900 mb-6">Professional Career</h3>
                    
                    {{-- Benefits Section --}}
                    @if($user->employee->benefices->count() > 0)
                    <div class="mb-8">
                        <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">My Active Benefits</h4>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach($user->employee->benefices as $ben)
                            <div class="relative flex items-center space-x-3 rounded-lg border border-slate-200 bg-white px-4 py-3 shadow-sm">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 rounded-full bg-green-50 flex items-center justify-center">
                                        <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-slate-900">{{ $ben->nom }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ number_format($ben->montant_mensuel, 2) }} MAD / mois</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mt-6 flow-root">
                        <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Milestones & History</h4>
                        <ul role="list" class="-mb-8">
                            @foreach($user->employee->promotionsHistory as $promo)
                            <li>
                                <div class="relative pb-8">
                                    <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-brand-50 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-slate-500">Promoted to <span class="font-medium text-slate-900">{{ $promo->nouveau_poste }}</span></p>
                                                <p class="text-xs text-slate-400 mt-0.5">Level: {{ $promo->nouveau_niveau }}</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-slate-500">
                                                <time>{{ $promo->date_promotion->format('M Y') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endforeach

                            @foreach($user->employee->departementsHistory as $deptHist)
                            <li>
                                <div class="relative pb-8">
                                    <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-50 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-slate-500">Joined <span class="font-medium text-slate-900">{{ $deptHist->departement->nom ?? 'New Dept' }}</span></p>
                                                <p class="text-xs text-slate-400 mt-0.5">{{ $deptHist->raison }}</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-slate-500">
                                                <time>{{ \Carbon\Carbon::parse($deptHist->date_debut)->format('M Y') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
