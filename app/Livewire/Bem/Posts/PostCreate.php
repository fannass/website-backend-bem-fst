<?php

namespace App\Livewire\Bem\Posts;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Traits\LivewireAlertPlus;
use Illuminate\Support\Str;

class PostCreate extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $title;
    public $content;
    public $excerpt;
    public $featured_image;
    public $category = 'news';
    public $status = 'draft';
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

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'category' => $this->category,
            'status' => $this->status,
            'published_at' => $this->published_at ?: now(),
            'meta_title' => $this->meta_title ?: $this->title,
            'meta_description' => $this->meta_description ?: Str::limit(strip_tags($this->content), 160),
            'canonical_url' => $this->canonical_url,
        ];

        if ($this->featured_image) {
            $data['featured_image'] = $this->featured_image->store('posts', 'public');
        }

        Post::create($data);

        $this->alert('success', 'Post berhasil dibuat!');
        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.bem.posts.post-create');
    }
}
