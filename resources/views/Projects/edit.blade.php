<x-app-layout>

@php
$pageTitle = 'Edit Project';
@endphp


<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-2xl border p-8">

        <h1 class="text-2xl font-bold mb-8">
            Edit Project
        </h1>


        <form 
            method="POST"
            action="{{ route('projects.update',$project) }}"
            class="space-y-6">

            @csrf

            @method('PUT')


            <div>

                <label>
                    Project Name
                </label>

                <input
                    name="name"
                    value="{{ old('name',$project->name) }}"
                    class="w-full rounded-xl border-gray-300">

            </div>


            <div>

                <label>
                    Client Name
                </label>

                <input
                    name="client_name"
                    value="{{ old('client_name',$project->client_name) }}"
                    class="w-full rounded-xl border-gray-300">

            </div>


            <div>

                <label>
                    Platform
                </label>

                <select
                    name="platform"
                    class="w-full rounded-xl border-gray-300">

                    <option selected>
                        {{ $project->platform }}
                    </option>

                    <option>Shopify</option>
                    <option>WordPress</option>
                    <option>Laravel</option>

                </select>

            </div>


            <div class="grid grid-cols-2 gap-6">


                <div>

                    <label>Status</label>

                    <select 
                    name="status"
                    class="w-full rounded-xl border-gray-300">

                        <option selected>
                            {{ $project->status }}
                        </option>

                        <option>Pending</option>
                        <option>Active</option>
                        <option>Completed</option>

                    </select>

                </div>



                <div>

                    <label>Priority</label>

                    <select 
                    name="priority"
                    class="w-full rounded-xl border-gray-300">

                        <option selected>
                            {{ $project->priority }}
                        </option>

                        <option>Low</option>
                        <option>Medium</option>
                        <option>High</option>

                    </select>

                </div>


            </div>



            <div>

                <label>
                    Deadline
                </label>

                <input
                    type="date"
                    name="deadline"
                    value="{{ old('deadline',$project->deadline) }}"
                    class="w-full rounded-xl border-gray-300">

            </div>


            <div>

                <label>
                    Description
                </label>

                <textarea
                    name="description"
                    class="w-full rounded-xl border-gray-300">{{ old('description',$project->description) }}</textarea>

            </div>


            <button
                class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700">

                Update Project

            </button>


        </form>

    </div>

</div>


</x-app-layout>