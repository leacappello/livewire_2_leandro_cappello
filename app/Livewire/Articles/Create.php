<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $title;
    public $author;
    public $body;
    public $image;

    protected function rules()
    {
        return [
            'title' => 'required|min:3|max:255',
            'author' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function store()
    {
        $this->validate();

        $imagePath = null;

        if ($this->image) {
            $imagePath = $this->image->store('articles', 'public');
        }

        Article::create([
            'title' => $this->title,
            'author' => $this->author,
            'body' => $this->body,
            'image' => $imagePath,
        ]);

        session()->flash('message', 'Articolo creato correttamente.');

        return redirect()->route('articles.index');
    }

    public function render()
    {
        return view('livewire.articles.create');
    }
}
