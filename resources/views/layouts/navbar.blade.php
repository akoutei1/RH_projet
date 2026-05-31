<header class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-slate-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
    <!-- Mobile sidebar toggle -->
    <button type="button" class="-m-2.5 p-2.5 text-slate-700 lg:hidden" @click="sidebarOpen = true">
        <span class="sr-only">Open sidebar</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
        <div class="flex flex-1 items-center">
            <h1 class="text-lg font-semibold text-slate-800">Hello, {{ auth()->user()->name }}</h1>
        </div>
        <div class="flex items-center gap-x-4 lg:gap-x-6">
            
            <!-- Quick Clock In / Clock Out Actions -->
            @if(auth()->user()->employee)
                @php
                    $todayAttendance = auth()->user()->employee->attendances()
                        ->whereDate('date', \Carbon\Carbon::today())
                        ->first();
                @endphp

                @if(!$todayAttendance || !$todayAttendance->heure_arrivee)
                    <form action="{{ route('attendance.clock_in') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs sm:text-sm rounded-md bg-green-600 px-3 py-1.5 font-semibold text-white shadow-sm hover:bg-green-500 flex items-center gap-1.5">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                            Clock In
                        </button>
                    </form>
                @elseif(!$todayAttendance->heure_sortie)
                    <form action="{{ route('attendance.clock_out') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs sm:text-sm rounded-md bg-red-600 px-3 py-1.5 font-semibold text-white shadow-sm hover:bg-red-500 flex items-center gap-1.5">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            Clock Out
                        </button>
                    </form>
                @else
                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">
                        Work Finished
                    </span>
                @endif
            @endif

             <!-- Notification dropdown -->
             <div class="relative" x-data="{ notifOpen: false }">
                <button type="button" @click="notifOpen = !notifOpen" @click.away="notifOpen = false" class="-m-2.5 p-2.5 text-slate-400 hover:text-slate-500 relative">
                    <span class="sr-only">View notifications</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    
                    @php
                        // Assuming standard Laravel database notifications or custom equivalent accessible via relationship
                        $unreadCount = auth()->user()->unreadNotifications->count() ?? 0;
                    @endphp
                    
                    @if($unreadCount > 0)
                        <span class="absolute top-1 right-2 inline-flex items-center rounded-full bg-red-600 px-1.5 py-0.5 text-xs font-medium text-white">{{ $unreadCount }}</span>
                    @endif
                </button>
                
                <div x-show="notifOpen" style="display: none;" class="absolute right-0 z-10 mt-2.5 w-80 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-slate-900/5 focus:outline-none">
                    <div class="px-3 py-2 border-b border-slate-100 font-semibold text-sm flex justify-between items-center">
                        <span>Notifications</span>
                        @if($unreadCount > 0 && Route::has('notifications.markAllRead'))
                            <form action="{{ route('notifications.markAllRead') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-brand-600 hover:text-brand-800">Mark all as read</button>
                            </form>
                        @endif
                    </div>
                    <div class="max-h-64 overflow-y-auto">
                        @forelse(auth()->user()->unreadNotifications ?? [] as $notification)
                            <div class="px-3 py-3 border-b border-slate-50 hover:bg-slate-50 text-sm flex flex-col gap-1">
                                <span class="font-medium text-slate-800">{{ $notification->title ?? 'Alert' }}</span>
                                <span class="text-slate-500 text-xs">{{ $notification->message ?? 'You have a new notification.' }}</span>
                                <span class="text-slate-400 text-[10px]">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="px-3 py-4 text-sm text-slate-500 text-center">No new notifications</div>
                        @endforelse
                    </div>
                    <a href="{{ Route::has('notifications.index') ? route('notifications.index') : '#' }}" class="block px-3 py-2 text-sm leading-6 text-slate-900 hover:bg-slate-50 text-center text-blue-600 border-t border-slate-100">View All History</a>
                </div>
            </div>

            <!-- Separator -->
            <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-slate-200" aria-hidden="true"></div>

            <!-- Profile dropdown -->
            <div class="relative" x-data="{ profileOpen: false }">
                <button type="button" @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="-m-1.5 flex items-center p-1.5" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                    <span class="sr-only">Open user menu</span>
                    <img class="h-8 w-8 rounded-full bg-slate-50" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=1e3a8a&background=dbeafe" alt="">
                    <span class="hidden lg:flex lg:items-center">
                        <span class="ml-4 text-sm font-semibold leading-6 text-slate-900" aria-hidden="true">{{ auth()->user()->name }}</span>
                        <svg class="ml-2 h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </button>

                <div x-show="profileOpen" style="display: none;" class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-slate-900/5 focus:outline-none" role="menu" aria-orientation="vertical" tabindex="-1">
                    <a href="{{ route('profile') }}" class="block px-3 py-1 text-sm leading-6 text-slate-900 hover:bg-slate-50">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-1 text-sm leading-6 text-slate-900 hover:bg-slate-50">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
