<div x-show="sidebarOpen" style="display: none;" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-slate-900/80"></div>
    <div class="fixed inset-0 flex">
        <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" @click.away="sidebarOpen = false" class="relative mr-16 flex w-full max-w-xs flex-1">
            <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-6 pb-4 ring-1 ring-white/10">
                <div class="flex h-16 shrink-0 items-center pt-4">
                    <span class="text-2xl font-bold text-white tracking-widest">HR<span class="text-brand-500">SYS</span></span>
                </div>
                <nav class="flex flex-1 flex-col">
                    <!-- Mobile Navigation Links Placeholder -->
                    @include('layouts._navigation')
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Static sidebar for desktop -->
<div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-64 lg:flex-col">
    <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-6 pb-4">
        <div class="flex h-16 shrink-0 items-center pt-8 pb-4 border-b border-slate-700/50">
             <span class="text-3xl font-bold text-white tracking-widest">HR<span class="text-brand-500">SYS</span></span>
        </div>
        <nav class="flex flex-1 flex-col">
            @include('layouts._navigation')
        </nav>
    </div>
</div>
