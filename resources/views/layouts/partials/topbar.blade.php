<header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">

    <div>

        <h2 class="text-3xl font-bold text-slate-900">

    {{ $pageTitle ?? 'Dashboard' }}

</h2>

<p class="text-slate-500">

    Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 17 ? 'Afternoon' : 'Evening') }},
    {{ Auth::user()->name }}

</p>

    </div>

    <div class="flex items-center gap-6">

        <input
            type="text"
            placeholder="Search projects, employees or tasks..."
            class="w-96 rounded-xl border border-slate-200 px-5 py-3 focus:ring-2 focus:ring-blue-500">

        <div class="text-right">

    <p class="text-sm text-slate-500">

        {{ now()->format('l') }}

    </p>

    <p class="font-semibold">

        {{ now()->format('d M Y') }}

    </p>

</div>
            
        <button class="text-2xl">

            🔔

        </button>

        <div class="flex items-center gap-3">

            <div class="w-11 h-11 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <p class="font-semibold">

                    {{ Auth::user()->name }}

                </p>

                <p class="text-sm text-slate-500">

                    Developer

                </p>

            </div>

        </div>

    </div>

</header>