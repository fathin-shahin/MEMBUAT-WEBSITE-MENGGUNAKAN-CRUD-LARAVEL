<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;

class Posts extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $title, $body, $post_id;
    public $search = '';
    public $inputSearch = '';
    public $isOpen = 0;

    public function render()
    {
        $query = Post::query();
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('body', 'like', "%{$this->search}%");
            });
        }

        $posts = $query->latest()->paginate(10);
        return view('livewire.posts', compact('posts'))->layout('layouts.app');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function performSearch()
    {
        $this->search = $this->inputSearch;
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->title = '';
        $this->body = '';
        $this->post_id = '';
    }

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        Post::updateOrCreate(
            ['id' => $this->post_id],
            [
                'title' => $this->title,
                'body' => $this->body,
                'user_id' => auth()->id()
            ]
        );

        session()->flash(
            'message',
            $this->post_id ? 'Post Updated Successfully.' : 'Post Created Successfully.'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->post_id = $id;
        $this->title = $post->title;
        $this->body = $post->body;

        $this->openModal();
    }

    public function delete($id)
    {
        Post::find($id)->delete();
        session()->flash('message', 'Post Deleted Successfully.');
    }
}
