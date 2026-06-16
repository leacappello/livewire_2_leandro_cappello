<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tutti gli articoli</h1>

        <a href="{{ route('articles.create') }}" class="btn btn-primary">
            Crea articolo
        </a>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="row">
        @forelse ($articles as $article)
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if ($article->image)
                        <img
                            src="{{ asset('storage/' . $article->image) }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                            alt="{{ $article->title }}"
                        >
                    @endif

                    <div class="card-body">
                        <h5>{{ $article->title }}</h5>

                        <h6 class="text-muted">
                            {{ $article->author }}
                        </h6>

                        <p>
                            {{ Str::limit($article->body, 100) }}
                        </p>

                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">
                            Modifica
                        </a>

                        <button
                            wire:click="destroy({{ $article->id }})"
                            wire:confirm="Sei sicuro di voler eliminare questo articolo?"
                            class="btn btn-danger btn-sm"
                        >
                            Elimina
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">
                Nessun articolo presente.
            </div>
        @endforelse
    </div>
</div>
