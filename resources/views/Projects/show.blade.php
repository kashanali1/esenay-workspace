<x-app-layout>

<div class="max-w-5xl mx-auto space-y-8">

    <div class="flex items-center justify-between">

        <div>

            <a
                href="{{ route('projects.index') }}"
                class="text-blue-600 hover:underline">

                ← Back to Projects

            </a>

            <h1 class="mt-3 text-4xl font-bold">

                {{ $project->name }}

            </h1>

            <p class="text-gray-500 mt-2">

                Project Details

            </p>

        </div>

        <a
            href="{{ route('projects.edit', $project) }}"
            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

            Edit Project

        </a>

    </div>

    <div class="grid grid-cols-2 gap-6">

        <div class="bg-white rounded-2xl p-6 border">

            <h3 class="text-sm text-gray-500">Client</h3>

            <p class="text-xl font-semibold mt-2">

                {{ $project->client_name }}

            </p>

        </div>

        <div class="bg-white rounded-2xl p-6 border">

            <h3 class="text-sm text-gray-500">Platform</h3>

            <p class="text-xl font-semibold mt-2">

                {{ $project->platform }}

            </p>

        </div>

        <div class="bg-white rounded-2xl p-6 border">

            <h3 class="text-sm text-gray-500">Status</h3>

            <div class="mt-3">

                <x-ui.badges.status-badge
                    :status="$project->status"/>

            </div>

        </div>

        <div class="bg-white rounded-2xl p-6 border">

            <h3 class="text-sm text-gray-500">Priority</h3>

            <div class="mt-3">

                <x-ui.badges.priority-badge
                    :priority="$project->priority"/>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-2xl p-6 border">

        <h3 class="text-lg font-semibold">

            Description

        </h3>

        <p class="mt-4 text-gray-600">

            {{ $project->description ?: 'No description available.' }}

        </p>

    </div>

</div>

</x-app-layout>