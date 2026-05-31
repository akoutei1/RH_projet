@extends('layouts.guest')

@section('header', 'Set New Password')

@section('content')
<form class="space-y-6" action="{{ route('password.store') }}" method="POST">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div>
        <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Email address</label>
        <div class="mt-2">
            <input id="email" name="email" type="email" required value="{{ old('email', $request->email) }}" readonly class="block w-full rounded-md border-0 py-1.5 bg-slate-50 text-slate-500 shadow-sm ring-1 ring-inset ring-slate-300 sm:text-sm sm:leading-6">
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium leading-6 text-slate-900">New Password</label>
        <div class="mt-2">
            <input id="password" name="password" type="password" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>
    </div>
    
    <div>
        <label for="password_confirmation" class="block text-sm font-medium leading-6 text-slate-900">Confirm Password</label>
        <div class="mt-2">
            <input id="password_confirmation" name="password_confirmation" type="password" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>
    </div>

    <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-brand-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-brand-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Reset Password
        </button>
    </div>
</form>
@endsection
