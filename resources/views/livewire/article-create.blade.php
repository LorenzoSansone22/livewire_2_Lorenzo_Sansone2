<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow p-4">
            <h2 class="mb-4 text-center">Crea un nuovo articolo</h2>

            <form wire:submit.prevent="store">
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

                <div class="mb-3">
                    <label class="form-label fw-bold">Immagine (opzionale)</label>
                    <input type="file" class="form-control" wire:model="image">
                    @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-dark px-5">SALVA ARTICOLO</button>
                </div>
            </form>
        </div>
    </div>
</div>