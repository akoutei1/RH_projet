@extends('layouts.guest')

@section('header', 'Reset your password')

@section('content')
<div class="mb-4 text-sm text-slate-600 text-center">
    Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
</div>

<form class="space-y-6" action="{{ route('password.email') }}" method="POST">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium leading-6 text-slate-900">Email address</label>
        <div class="mt-2">
            <input id="email" name="email" type="email" required value="{{ old('email') }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-brand-600 sm:text-sm sm:leading-6">
        </div>
    </div>

    <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-slate-800 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-slate-700">
            Email Password Reset Link
        </button>
    </div>
</form>

<div class="mt-6 text-center text-sm">
    <a href="{{ route('login') }}" class="font-medium text-slate-600 hover:text-slate-900">Return to login</a>
</div>
@endsection
