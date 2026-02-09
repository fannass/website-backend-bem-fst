<?php

namespace App\Livewire\Bem\Posts;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Traits\LivewireAlertPlus;
use Illuminate\Support\Str;

class PostEdit extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $postId;
    public $title;
    public $content;
    public $excerpt;
    public $featured_image;
    public $existing_image;
    public $category;
    public $status;
    public $published_at;
    public $meta_title;
    public $meta_description;
    public $canonical_url;

    protected $rules = [
        'title' => 'required|min:5',
        'content' => 'required',
        'category' => 'required|in:news,event',
        'status' => 'required|in:draft,published',
    ];

    public function mount($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->excerpt = $post->excerpt;
        $this->existing_image = $post->featured_image;
        $this->category = $post->category;
        $this->status = $post->status;
        $this->published_at = $post->published_at?->format('Y-m-d\TH:i');
        $this->meta_title = $post->meta_title;
        $this->meta_description = $post->meta_description;
        $this->canonical_url = $post->canonical_url;
    }

    public function update()
    {
        $this->validate();

        $post = Post::findOrFail($this->postId);

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'category' => $this->category,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'canonical_url' => $this->canonical_url,
        ];

        if ($this->featured_image) {
            $data['featured_image'] = $this->featured_image->store('posts', 'public');
        }

        $post->update($data);

        $this->alert('success', 'Post berhasil diupdate!');
        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.bem.posts.post-edit');
    }
}
