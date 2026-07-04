<aside class="w-72 bg-white border-r border-slate-200 flex flex-col">

    <!-- Logo -->

    <div class="h-20 flex items-center px-8 border-b">

        <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-xl">

            E

        </div>

        <div class="ml-4">

            <h1 class="font-bold text-xl">

                Esenay Workspace

            </h1>

            <p class="text-sm text-slate-500">

                Plan. Build. Deliver.

            </p>

        </div>

    </div>

    <!-- Navigation -->

    <nav class="flex-1 px-6 py-8">

        <p class="text-xs uppercase tracking-wider text-slate-400 mb-4">

            Main Menu

        </p>

        <div class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 border-l-4
{{ request()->routeIs('dashboard')
    ? 'bg-blue-50 border-blue-600 text-blue-600 font-semibold'
    : 'border-transparent text-slate-600 hover:bg-slate-100 hover:border-slate-300'
}}">

                <x-heroicon-o-home class="w-5 h-5"/>

<span>Dashboard</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 border-l-4
{{ request()->routeIs('projects.*')
    ? 'bg-blue-50 border-blue-600 text-blue-600 font-semibold'
    : 'border-transparent text-slate-600 hover:bg-slate-100 hover:border-slate-300'
}}">

                <x-heroicon-o-folder class="w-5 h-5"/>

<span>Projects</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100">

                <x-heroicon-o-users class="w-5 h-5"/>

<span>Employees</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100">

                <x-heroicon-o-check-circle class="w-5 h-5"/>

<span>Tasks</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100">

                <x-heroicon-o-chart-bar class="w-5 h-5"/>

<span>Reports</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100">

                <x-heroicon-o-bell class="w-5 h-5"/>

<span>Notifications</span>

            </a>

        </div>

    </nav>

    <!-- User -->

    <div class="border-t p-6 space-y-4">

    <div class="flex items-center">

        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">

            {{ strtoupper(substr(Auth::user()->name,0,1)) }}

        </div>

        <div class="ml-3">

            <p class="font-semibold">

                {{ Auth::user()->name }}

            </p>

            <p class="text-sm text-slate-500">

                Administrator

            </p>

        </div>

    </div>

    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button
            class="w-full rounded-xl border border-red-200 text-red-600 py-3 hover:bg-red-50 transition">

            Logout

        </button>

    </form>

</div>

</aside>