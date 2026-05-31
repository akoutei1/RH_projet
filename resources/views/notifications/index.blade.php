@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <h1 class="text-2xl font-semibold leading-6 text-slate-900">Notifications History</h1>
    @if(auth()->user()->unreadNotifications->count() > 0)
    <form action="{{ route('notifications.markAllRead') }}" method="POST">
        @csrf
        <button type="submit" class="text-sm rounded-md bg-brand-600 px-3 py-2 font-medium text-white shadow-sm hover:bg-brand-500">Mark all as read</button>
    </form>
    @endif
</div>

<div class="bg-white shadow sm:rounded-md overflow-hidden">
    <ul role="list" class="divide-y divide-slate-200">
        @forelse(auth()->user()->notifications()->latest()->paginate(20) as $notification)
        <li class="px-6 py-4 {{ $notification->is_read ? 'bg-white' : 'bg-blue-50' }}">
            <div class="flex items-center justify-between">
                <div class="flex flex-col">
                    <p class="text-sm font-bold text-slate-900">{{ $notification->title }}</p>
                    <p class="text-sm text-slate-600 mt-1">{{ $notification->message }}</p>
                    <p class="text-xs text-slate-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @if(!$notification->is_read)
                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">New</span>
                @endif
            </div>
        </li>
        @empty
        <li class="px-6 py-12 text-center text-slate-500">
            You have no notifications yet.
        </li>
        @endforelse
    </ul>
</div>

<div class="mt-6">
    {{ auth()->user()->notifications()->latest()->paginate(20)->links() }}
</div>
@endsection
