<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8">

    <div>

        <h1 class="text-4xl font-bold text-slate-900">

            {{ $title }}

        </h1>

        <p class="text-slate-500 mt-2">

            {{ $description }}

        </p>

    </div>

    <div>

        {{ $actions ?? '' }}

    </div>

</div>