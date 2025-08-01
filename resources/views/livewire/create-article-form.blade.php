<div class="bg-body-tertiary shadow rounded p-5 mb-5">
    @if(session()->has('success'))
        <div class="alert alert-success text-center mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="store">
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input 
                type="text" 
                class="form-control @error('title') is-invalid @enderror" 
                id="title" 
                wire:model.defer="title"
            >
            @error('title')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea 
                id="description" 
                rows="5" 
                class="form-control @error('description') is-invalid @enderror" 
                wire:model.defer="description"
            ></textarea>
            @error('description')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prezzo</label>
            <input 
                type="number" 
                class="form-control @error('price') is-invalid @enderror" 
                id="price" 
                wire:model.defer="price" 
                step="0.01" 
                min="0"
            >
            @error('price')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Categoria</label>
            <select 
                id="category" 
                wire:model.defer="category_id" 
                class="form-control @error('category_id') is-invalid @enderror">
                <option value="" selected disabled>Scegli una categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ ucfirst($category->name) }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 small text-danger">{{ $message }}</p>
                
            @enderror
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Crea</button>
        </div>
    </form>
</div>
