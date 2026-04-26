<div> <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow p-4">
                <h2 class="mb-4 text-center">Modifica Articolo</h2>

                <form wire:submit.prevent="update">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titolo</label>
                        <input type="text" class="form-control" wire:model="title">
                        @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Testo dell'articolo</label>
                        <textarea class="form-control" rows="5" wire:model="body"></textarea>
                        @error('body') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3 text-center">
                        @if($article->image)
                            <p>Immagine attuale:</p>
                            <img src="{{ Storage::url($article->image) }}" class="img-thumbnail mb-2" style="height: 150px;">
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Sostituisci Immagine (opzionale)</label>
                        <input type="file" class="form-control" wire:model="image">
                        @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-dark px-5">AGGIORNA ARTICOLO</button>
                        <a href="/" wire:navigate class="btn btn-link text-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>