<tr>
    <td class="border px-3 py-2 text-center">{{ $post->id }}</td>
    <td class="border px-3 py-2">{{ $post->title }}</td>
    <td class="border px-3 py-2">{{ Str::limit($post->content, 50) }}</td>
    <td class="border px-3 py-2">{{ $post->author }}</td>
    <td class="border px-3 py-2 text-center">
        <button class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>
        <button class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
    </td>
</tr>
