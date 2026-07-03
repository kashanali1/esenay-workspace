<x-app-layout>
@php

$pageTitle = 'Dashboard';

$pageDescription = 'Welcome back! Here is your workspace overview.';

@endphp
<div class="space-y-8">

    <!-- Hero Section -->

    <div>

        <h1 class="text-3xl font-bold text-gray-900">

            Good Morning, {{ Auth::user()->name }} 👋

        </h1>

        <p class="mt-2 text-gray-500">

            Welcome back! Here's what's happening with your projects today.

        </p>

    </div>

    <!-- Stats -->

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <p class="text-gray-500 text-sm">

                Total Projects

            </p>

            <h2 class="text-4xl font-bold mt-3">

                12

            </h2>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <p class="text-gray-500 text-sm">

                Active Projects

            </p>

            <h2 class="text-4xl font-bold text-green-600 mt-3">

                8

            </h2>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <p class="text-gray-500 text-sm">

                Waiting Client

            </p>

            <h2 class="text-4xl font-bold text-yellow-500 mt-3">

                3

            </h2>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <p class="text-gray-500 text-sm">

                Completed

            </p>

            <h2 class="text-4xl font-bold text-blue-600 mt-3">

                25

            </h2>

        </div>

    </div>

    <!-- Workspace -->

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Today's Focus -->

        <div class="xl:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <h2 class="text-xl font-semibold">

                Today's Focus

            </h2>

            <div class="mt-6 space-y-4">

                <div class="flex items-center justify-between border rounded-xl p-4">

                    <span>

                        Finish Shopify Homepage

                    </span>

                    <span class="text-blue-600 font-medium">

                        High Priority

                    </span>

                </div>

                <div class="flex items-center justify-between border rounded-xl p-4">

                    <span>

                        Upload Client Images

                    </span>

                    <span class="text-yellow-500 font-medium">

                        Waiting Client

                    </span>

                </div>

                <div class="flex items-center justify-between border rounded-xl p-4">

                    <span>

                        Test Checkout

                    </span>

                    <span class="text-green-600 font-medium">

                        Ready

                    </span>

                </div>

            </div>

        </div>

        <!-- Quick Actions -->

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <h2 class="text-xl font-semibold">

                Quick Actions

            </h2>

            <div class="mt-6 space-y-4">

                <button class="w-full rounded-xl bg-blue-600 text-white py-3 hover:bg-blue-700 transition">

                    + New Project

                </button>

                <button class="w-full rounded-xl border py-3 hover:bg-gray-100 transition">

                    View Projects

                </button>

                <button class="w-full rounded-xl border py-3 hover:bg-gray-100 transition">

                    My Tasks

                </button>

            </div>

        </div>

    </div>

</div>

</x-app-layout>