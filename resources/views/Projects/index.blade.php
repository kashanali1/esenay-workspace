<x-app-layout>

<div class="space-y-8">

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold">

                Projects

            </h1>

            <p class="text-gray-500 mt-2">

                Manage all company projects.

            </p>

        </div>

        <a href="{{ route('projects.create') }}">

<x-ui.buttons.primary>

+ New Project

</x-ui.buttons.primary>

</a>

    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">

        <div class="flex flex-col lg:flex-row gap-4 mb-6">

            <input
                type="text"
                placeholder="Search projects..."
                class="border rounded-xl px-4 py-3 w-full lg:w-96">

            <select class="border rounded-xl px-4 py-3">

                <option>Status</option>

            </select>

            <select class="border rounded-xl px-4 py-3">

                <option>Platform</option>

            </select>

        </div>

        <div class="text-center py-24">

            <h2 class="text-2xl font-bold">

                No Projects Yet

            </h2>

            <p class="text-gray-500 mt-2">

                Create your first project to get started.

            </p>

            <a
                href="{{ route('projects.create') }}"
                class="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded-xl">

                + Create Project

            </a>

        </div>

    </div>

</div>

</x-app-layout>