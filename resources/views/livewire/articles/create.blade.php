<div>
    <h1 class="mb-4">Crea articolo</h1>

    <form wire:submit.prevent="store">

        <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text" wire:model="title" class="form-control">

            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Autore</label>
            <input type="text" wire:model="author" class="form-control">

            @error('author')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Contenuto</label>
            <textarea wire:model="body" class="form-control" rows="5"></textarea>

            @error('body')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Immagine</label>
            <input type="file" wire:model="image" class="form-control">

            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            @if ($image)
                <div class="mt-3">
                    <img src="{{ $image->temporaryUrl() }}" width="200" class="img-thumbnail">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-success">
            Salva articolo
        </button>

        <a href="{{ route('articles.index') }}" class="btn btn-secondary">
            Annulla
        </a>
    </form>
</div>
