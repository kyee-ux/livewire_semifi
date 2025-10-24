<table class="w-full border border-gray-300">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-3 py-2">ID</th>
            <th class="border px-3 py-2">Title</th>
            <th class="border px-3 py-2">Content</th>
            <th class="border px-3 py-2">Author</th>
            <th class="border px-3 py-2">Options</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
            @include('livewire.posts.table-row', ['post' => $post])
        @endforeach
    </tbody>
</table>
