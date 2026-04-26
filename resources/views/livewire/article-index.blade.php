<div> <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>I miei Articoli</h1>
        @if (session()->has('message'))
            <div class="alert alert-success m-0">{{ session('message') }}</div>
        @endif
    </div>

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($article->image)
                        <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=Nessuna+Immagine" class="card-img-top" alt="Placeholder">
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($article->body, 100) }}</p>
                        
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ route('article.edit', $article) }}" class="btn btn-outline-primary btn-sm" wire:navigate>Modifica</a>
                            <button wire:click="delete({{ $article->id }})" wire:confirm="Sei sicuro di voler eliminare questo articolo?" class="btn btn-outline-danger btn-sm">Elimina</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="lead">Non ci sono ancora articoli. Creane uno dalla Navbar!</p>
            </div>
        @endforelse
    </div>
</div>