<header class="h-20 bg-white border-b border-gray-200 px-8 flex items-center justify-between">

    <!-- Left -->

    <div class="flex items-center gap-6">

        <!-- Mobile Menu -->

        <button class="lg:hidden text-gray-600">

            ☰

        </button>

        <div>

            <h1 class="text-2xl font-bold text-gray-900">

                Dashboard

            </h1>

            <p class="text-sm text-gray-500">

                Welcome back 👋

            </p>

        </div>

    </div>

    <!-- Right -->

    <div class="flex items-center gap-6">

        <!-- Search -->

        <div class="hidden md:block">

            <input
                type="text"
                placeholder="Search projects..."
                class="w-80 rounded-xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        <!-- Notification -->

        <button
            class="w-11 h-11 rounded-xl hover:bg-gray-100 transition">

            🔔

        </button>

        <!-- Date -->

        <div class="text-sm text-gray-500">

            {{ now()->format('d M Y') }}

        </div>

        <!-- User -->

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div class="hidden lg:block">

                <div class="font-semibold">

                    {{ Auth::user()->name }}

                </div>

                <div class="text-xs text-gray-500">

                    Developer

                </div>

            </div>

        </div>

    </div>

</header>