<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleEdit extends Component
{
    use WithFileUploads;

    public Article $article;
    public $title;
    public $body;
    public $image;

    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->body = $article->body;
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|min:5',
            'body' => 'required|min:10',
            'image' => 'nullable|image|max:1024',
        ]);

        $path = $this->article->image;
        if ($this->image) {
            $path = $this->image->store('articles', 'public');
        }

        $this->article->update([
            'title' => $this->title,
            'body' => $this->body,
            'image' => $path,
        ]);

        session()->flash('message', 'Articolo aggiornato!');
        return redirect()->to('/');
    }

    public function render()
    {
        return view('livewire.article-edit')->layout('app');
    }
}