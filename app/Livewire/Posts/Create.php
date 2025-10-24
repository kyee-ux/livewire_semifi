<?php
namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Create extends Component
{
    public $title, $content, $author;

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required|min:5',
        'author' => 'nullable|string|max:255'
    ];

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author ?? 'Anonymous'
        ]);

        $this->dispatch('postCreated');
        $this->reset(['title', 'content', 'author']);
        session()->flash('success', 'Post created successfully!');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
