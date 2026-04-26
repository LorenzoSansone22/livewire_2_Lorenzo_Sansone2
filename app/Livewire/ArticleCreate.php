<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleCreate extends Component
{
    use WithFileUploads;

    public $title;
    public $body;
    public $image;

    protected $rules = [
        'title' => 'required|min:5',
        'body' => 'required|min:10',
        'image' => 'nullable|image|max:1024',
    ];

    public function store()
    {
        $this->validate();

        $path = null;
        if ($this->image) {
            $path = $this->image->store('articles', 'public');
        }

        Article::create([
            'title' => $this->title,
            'body' => $this->body,
            'image' => $path,
        ]);

        session()->flash('message', 'Articolo creato con successo!');
        return redirect()->to('/');
    }

    public function render()
    {
        return view('livewire.article-create')->layout('app');
    }
}