@extends('layouts.guest')

@section('header', 'Sign in to your account')

@section('content')
<form class="space-y-6" action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Email address</label>
        <div class="mt-2">
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium leading-6 text-slate-900">Password</label>
        <div class="mt-2">
            <input id="password" name="password" type="password" autocomplete="current-password" required class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
            <label for="remember" class="ml-3 block text-sm leading-6 text-slate-900">Remember me</label>
        </div>

        <div class="text-sm leading-6">
            <a href="{{ route('password.request') }}" class="font-semibold text-brand-600 hover:text-brand-500">Forgot password?</a>
        </div>
    </div>

    <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-brand-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-brand-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Sign in
        </button>
    </div>
</form>

<div class="mt-6 text-center text-sm">
    <p class="text-slate-600">Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-500">Register here</a></p>
</div>
@endsection
