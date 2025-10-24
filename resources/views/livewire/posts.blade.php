<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Posts CRUD</h1>

    {{-- Flash message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-3">
            {{ session('message') }}
        </div>
    @endif

    {{-- Create button --}}
    <button wire:click="create"
        class="bg-blue-500 text-white px-4 py-2 rounded mb-4 hover:bg-blue-600">+ Create Post</button>

    {{-- Modal --}}
    @if($isOpen)
        <div class="bg-gray-100 p-4 rounded mb-4 border border-gray-300">
            <input type="text" wire:model="title" placeholder="Title" class="border p-2 rounded w-full mb-2">
            <textarea wire:model="content" placeholder="Content" class="border p-2 rounded w-full mb-2"></textarea>
            <input type="text" wire:model="author" placeholder="Author" class="border p-2 rounded w-full mb-2">

            <button wire:click="store" class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
            <button wire:click="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
        </div>
    @endif

    {{-- Table --}}
    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Title</th>
                <th class="border px-4 py-2">Content</th>
                <th class="border px-4 py-2">Author</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <tr>
                    <td class="border px-4 py-2">{{ $post->id }}</td>
                    <td class="border px-4 py-2">{{ $post->title }}</td>
                    <td class="border px-4 py-2">{{ $post->content }}</td>
                    <td class="border px-4 py-2">{{ $post->author }}</td>
                    <td class="border px-4 py-2">
                        <button wire:click="edit({{ $post->id }})"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</button>
                        <button wire:click="delete({{ $post->id }})"
                            class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
