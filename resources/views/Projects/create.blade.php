<x-app-layout>

<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                Create New Project
            </h1>

            <p class="text-gray-500 mt-2">
                Add a new client project to your workspace.
            </p>

        </div>

        <a href="{{ route('projects.index') }}"
           class="px-5 py-3 rounded-xl border hover:bg-gray-100">

            ← Back

        </a>

    </div>

    <form
        action="{{ route('projects.store') }}"
        method="POST"
        class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">

        @csrf

        <div class="grid grid-cols-2 gap-6">

    <div>

        <label class="block text-sm font-medium mb-2">
            Project Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            class="w-full rounded-xl border-gray-300">

        @error('name')

            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>

        @enderror

    </div>

    <div>

        <label class="block text-sm font-medium mb-2">
            Client Name
        </label>

        <input
            type="text"
            name="client_name"
            value="{{ old('client_name') }}"
            class="w-full rounded-xl border-gray-300">

        @error('client_name')

            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>

        @enderror

        <div class="grid grid-cols-2 gap-6 mt-6">

    <div>

        <label class="block text-sm font-medium mb-2">
            Platform
        </label>

        <select
            name="platform"
            class="w-full rounded-xl border-gray-300">

            <option value="">Select Platform</option>
            <option value="Shopify">Shopify</option>
            <option value="WordPress">WordPress</option>
            <option value="Webflow">Webflow</option>
            <option value="Custom Laravel">Custom Laravel</option>

        </select>

        @error('platform')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label class="block text-sm font-medium mb-2">
            Status
        </label>

        <select
            name="status"
            class="w-full rounded-xl border-gray-300">

            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Active">Active</option>
            <option value="Completed">Completed</option>

        </select>

        @error('status')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>

</div>

<div class="grid grid-cols-2 gap-6 mt-6">

    <div>

        <label class="block text-sm font-medium mb-2">
            Priority
        </label>

        <select
            name="priority"
            class="w-full rounded-xl border-gray-300">

            <option value="">Select Priority</option>
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>

        </select>

        @error('priority')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label class="block text-sm font-medium mb-2">
            Deadline
        </label>

        <input
            type="date"
            name="deadline"
            class="w-full rounded-xl border-gray-300">

        @error('deadline')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>

</div>

<div class="mt-6">

    <label class="block text-sm font-medium mb-2">
        Description
    </label>

    <textarea
        name="description"
        rows="5"
        class="w-full rounded-xl border-gray-300"></textarea>

    @error('description')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror

</div>

<div class="flex justify-end gap-4 mt-8">

    <a href="{{ route('projects.index') }}"
       class="px-6 py-3 rounded-xl border">

        Cancel

    </a>

    <button
        type="submit"
        class="px-6 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">

        Save Project

    </button>

</div>

</form>

</div>

</x-app-layout>

    </div>

</div>