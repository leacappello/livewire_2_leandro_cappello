<div>
    <h1 class="mb-4">Modifica articolo</h1>

    <form wire:submit.prevent="update">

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

        @if ($oldImage)
            <div class="mb-3">
                <label class="form-label">Immagine attuale</label>
                <br>

                <img
                    src="{{ asset('storage/' . $oldImage) }}"
                    width="200"
                    class="img-thumbnail mb-2"
                >

                <br>

                <button
                    type="button"
                    wire:click="removeImage"
                    class="btn btn-outline-danger btn-sm"
                >
                    Elimina immagine
                </button>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Nuova immagine</label>
            <input type="file" wire:model="image" class="form-control">

            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            @if ($image)
                <div class="mt-3">
                    <p>Anteprima nuova immagine:</p>
                    <img src="{{ $image->temporaryUrl() }}" width="200" class="img-thumbnail">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-warning">
            Aggiorna articolo
        </button>

        <a href="{{ route('articles.index') }}" class="btn btn-secondary">
            Annulla
        </a>
    </form>
</div>