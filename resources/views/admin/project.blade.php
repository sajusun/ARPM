<x-admin-layout>
    <div class="max-w-xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6 text-center">Project Data</h2>
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4 rounded text-center">
                {{ session('success') }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.project.update',$project->id) }}">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-1">Project Name</label>
                <input type="text" value="{{ $project->name }}" name="name" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Title</label>
                <input name="title" value="{{ $project->title }}" class="w-full border p-2 rounded"/>
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Description</label>
                <textarea name="description" class="w-full border p-2 rounded">{{ $project->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Tags (comma-separated)</label>
                <input type="text" value="{{ $project->tags }}" name="tags" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Author Name</label>
                <input type="text" value="{{ $project->author }}" name="author" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Version</label>
                <input type="text" value="{{ $project->version }}" name="version" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Website URL</label>
                <input type="url" value="{{ $project->url }}" name="url" class="w-full border p-2 rounded">
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-admin-layout>
