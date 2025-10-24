<?php
namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Index extends Component
{
    public $posts;
    public $showCreate = false;

    protected $listeners = ['postCreated' => 'loadPosts'];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function newPost()
    {
        $this->showCreate = true;
    }

    public function closeCreate()
    {
        $this->showCreate = false;
    }

    public function render()
    {
        return view('livewire.posts.index');
    }
}
