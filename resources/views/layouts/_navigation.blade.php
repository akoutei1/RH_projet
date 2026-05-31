<ul role="list" class="flex flex-1 flex-col gap-y-7">
    <li>
        <ul role="list" class="-mx-2 space-y-1">
            <li>
                <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Dashboard
                </a>
            </li>
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))
            <li>
                <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') && !request()->has('my_team') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Employees
                </a>
            </li>
            <li>
                <a href="{{ route('departements.index') }}" class="{{ request()->routeIs('departements.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Departments
                </a>
            </li>
            @endif

            @if(auth()->user()->hasRole('manager'))
            <li>
                <a href="{{ route('employees.index', ['departement_id' => auth()->user()->employee?->departement_id, 'my_team' => 1]) }}" class="{{ request()->has('my_team') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold text-amber-500">
                    My Team
                </a>
            </li>
            @endif

            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
            <li>
                <a href="{{ route('absences.index') }}" class="{{ request()->routeIs('absences.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Absences
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('conges.index') }}" class="{{ request()->routeIs('conges.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Leave Requests (Conges)
                </a>
            </li>
            
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager') || auth()->user()->hasRole('employee'))
            <li>
                <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Tasks
                </a>
            </li>
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
            <li>
                <a href="{{ route('evaluations.index') }}" class="{{ request()->routeIs('evaluations.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Evaluations
                </a>
            </li>
            <li>
                <a href="{{ route('performance.index') }}" class="{{ request()->routeIs('performance.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Performance Reports
                </a>
            </li>
            @endif
            @endif
            
            @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('offres.index') }}" class="{{ request()->routeIs('offres.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Recruitment Offers
                </a>
            </li>
            <li>
                <a href="{{ route('candidatures.index') }}" class="{{ request()->routeIs('candidatures.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                    Candidatures
                </a>
            </li>
            @endif
        </ul>
    </li>
</ul>
