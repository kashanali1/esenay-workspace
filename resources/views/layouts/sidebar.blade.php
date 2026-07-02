<aside class="hidden lg:flex lg:w-72 bg-white border-r border-gray-200 flex-col">

    <!-- Logo -->
    <div class="h-20 flex items-center px-8 border-b border-gray-100">

        <div class="flex items-center space-x-3">

            <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg">
                E
            </div>

            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Esenay Workspace
                </h2>

                <p class="text-xs text-gray-500">
                    Plan. Build. Deliver.
                </p>
            </div>

        </div>

    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-5 py-8">

        <p class="text-xs uppercase tracking-wider text-gray-400 mb-4">
            Main Menu
        </p>

        <div class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-50 text-blue-700 font-medium transition">

                <span>🏠</span>

                <span>Dashboard</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>📁</span>

                <span>Projects</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>✅</span>

                <span>Completed Projects</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>📋</span>

                <span>Tasks</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>👥</span>

                <span>Employees</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>📊</span>

                <span>Reports</span>

            </a>

            <a href="{{ route('projects.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

                <span>🔔</span>

                <span>Notifications</span>

            </a>

        </div>

    </nav>

    <!-- Quick Action -->

    <div class="px-5">

        <button
            class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-3 font-medium transition">

            + New Project

        </button>

    </div>

    <!-- Footer -->

    <div class="p-5 mt-6 border-t border-gray-100">

        <a href="{{ route('projects.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

            ⚙️

            <span>Settings</span>

        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition">

            👤

            <span>Profile</span>

        </a>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                class="w-full mt-2 text-left flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-50 hover:text-red-600 transition">

                🚪

                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>