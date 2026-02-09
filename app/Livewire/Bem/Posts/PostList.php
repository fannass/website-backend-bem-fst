<?php

namespace App\Livewire\Bem\Posts;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;
use App\Traits\LivewireAlertPlus;

class PostList extends Component
{
    use WithPagination, LivewireAlertPlus;

    public $per_page = 10;
    public $query = '';
    public $category = '';
    public $status = '';

    public function mount()
    {
        // Auto-detect category dari query parameter URL
        if (request()->has('category')) {
            $this->category = request()->get('category');
        }
    }

    public function render()
    {
        $posts = Post::query()
            ->when($this->query, function($q) {
                $q->where('title', 'LIKE', '%' . $this->query . '%')
                  ->orWhere('content', 'LIKE', '%' . $this->query . '%');
            })
            ->when($this->category, function($q) {
                $q->where('category', $this->category);
            })
            ->when($this->status, function($q) {
                $q->where('status', $this->status);
            })
            ->latest()
            ->paginate($this->per_page);

        return view('livewire.bem.posts.post-list', [
            'posts' => $posts
        ]);
    }

    public function delete($id)
    {
        $post = Post::find($id);
        if ($post) {
            $post->delete();
            $this->alert('success', 'Post berhasil dihapus!');
        }
    }
}
