<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Article $article;

    public $title;
    public $author;
    public $body;
    public $image;
    public $oldImage;

    public function mount(Article $article)
    {
        $this->article = $article;

        $this->title = $article->title;
        $this->author = $article->author;
        $this->body = $article->body;
        $this->oldImage = $article->image;
    }

    protected function rules()
    {
        return [
            'title' => 'required|min:3|max:255',
            'author' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function update()
    {
        $this->validate();

        $imagePath = $this->oldImage;

        if ($this->image) {
            if ($this->oldImage) {
                Storage::disk('public')->delete($this->oldImage);
            }

            $imagePath = $this->image->store('articles', 'public');
        }

        $this->article->update([
            'title' => $this->title,
            'author' => $this->author,
            'body' => $this->body,
            'image' => $imagePath,
        ]);

        session()->flash('message', 'Articolo aggiornato correttamente.');

        return redirect()->route('articles.index');
    }

    public function removeImage()
    {
        if ($this->oldImage) {
            Storage::disk('public')->delete($this->oldImage);

            $this->article->update([
                'image' => null,
            ]);

            $this->oldImage = null;
        }
    }

    public function render()
    {
        return view('livewire.articles.edit');
    }
}
