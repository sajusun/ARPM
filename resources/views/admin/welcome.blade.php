
<x-guest-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Project Details</h2>

            <div class="bg-white p-4 rounded shadow mb-4">
                <h3 class="text-lg font-bold">{{ $project->name }} <span class="text-sm text-gray-500">v{{ $project->version }}</span></h3>
                <p class="mt-2 text-gray-600">{{ $project->title }}</p>
                <p class="mt-2 text-gray-600">{{ $project->description }}</p>
                <p class="text-sm mt-2 text-gray-500">Tags: {{ $project->tags }}</p>
                <p class="text-sm text-gray-500">Author: {{ $project->author }}</p>
                <a href="{{ $project->url }}" class="text-indigo-600 text-sm hover:underline">Visit Website</a>
            </div>

    </div>
</x-guest-layout>
