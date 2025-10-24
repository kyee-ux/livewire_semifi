<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Posts</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    <button wire:click="newPost"
        class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 mb-4">
        New Post +
    </button>

    @include('livewire.posts.table')

    @if ($showCreate)
        <div class="mt-5">
            @livewire('posts.create')
            <button wire:click="closeCreate"
                class="bg-gray-400 text-white px-3 py-2 rounded hover:bg-gray-500 mt-2">
                Cancel
            </button>
        </div>
    @endif
</div>
