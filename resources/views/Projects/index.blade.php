@php

$pageTitle = 'Projects';

$pageDescription = 'Manage all client projects from one place.';

@endphp
<x-app-layout>
@if(session('success'))

<div class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-800 p-4">

    {{ session('success') }}

</div>

@endif
<div class="space-y-8">

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-slate-900">
    Projects Workspace
</h1>

            <p class="text-gray-500 mt-2">
    Manage Shopify, WordPress and client projects from one place.
</p>

        </div>

        <a
    href="{{ route('projects.create') }}"
    class="inline-flex items-center px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

    + New Project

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

        @if($projects->count())

<div class="overflow-hidden rounded-xl border border-gray-200">

    <table class="w-full">

        <thead class="bg-gray-50">

            <tr>

                <th class="text-left p-4">Project</th>
                <th class="text-left p-4">Client</th>
                <th class="text-left p-4">Platform</th>
                <th class="text-left p-4">Status</th>
                <th class="text-left p-4">Priority</th>
                <th class="text-left p-4">Actions</th>

            </tr>

        </thead>

        <tbody>

        @foreach($projects as $project)

            <tr class="border-t hover:bg-slate-50 transition duration-200">

                <td class="p-4 font-medium">
                    {{ $project->name }}
                </td>

                <td class="p-4">
                    {{ $project->client_name }}
                </td>

                <td class="p-4">
                    {{ $project->platform }}
                </td>

                <td class="p-4">
                    <x-ui.badges.status-badge
    :status="$project->status"
/>
                </td>

                <td class="p-4">
                    <x-ui.badges.priority-badge
    :priority="$project->priority"
/>
                </td>

                <td class="p-4">

    <div class="flex items-center gap-4">

        <a
    href="{{ route('projects.show', $project) }}"
    class="text-blue-600 hover:text-blue-800 font-medium">

    View

</a>

        <a
    href="{{ route('projects.edit', $project) }}"
    class="text-green-600 hover:text-green-800 font-medium">
            Edit
        </a>

        <form
    method="POST"
    action="{{ route('projects.destroy',$project) }}"
    onsubmit="return confirm('Are you sure you want to delete this project?')"
>

@csrf

@method('DELETE')


<button
    class="text-red-600 hover:text-red-800 font-medium"
>

Delete

</button>


</form>

    </div>

</td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $projects->links() }}

</div>

@else

<div class="text-center py-24">

    <h2 class="text-2xl font-bold">

        No Projects Yet

    </h2>

    <p class="text-gray-500 mt-2">

        Create your first project to get started.

    </p>

</div>

@endif

    </div>

</div>

</x-app-layout>