<div class="border rounded p-4 bg-gray-50">
    <h3 class="text-lg font-bold mb-3">Create Component</h3>

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label class="block font-medium">Title:</label>
            <input type="text" wire:model="title" class="border p-2 w-full rounded">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-medium">Content:</label>
            <textarea wire:model="content" class="border p-2 w-full rounded"></textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-medium">Author (optional):</label>
            <input type="text" wire:model="author" class="border p-2 w-full rounded">
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" wire:click="$parent.closeCreate"
                class="bg-gray-400 text-white px-3 py-2 rounded hover:bg-gray-500">Cancel</button>
            <button type="submit"
                class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">Submit</button>
        </div>
    </form>
</div>
