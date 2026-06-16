<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Index extends Component
{
    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        session()->flash('message', 'Articolo eliminato correttamente.');
    }

    public function render()
    {
        return view('livewire.articles.index', [
            'articles' => Article::latest()->get(),
        ]);
    }
}
