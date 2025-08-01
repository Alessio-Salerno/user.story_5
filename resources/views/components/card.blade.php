<div class="card mx-auto card-w shadow text-center mb-3">
    <img src="https://picsum.photos/200" class="card-img-top" alt="Immagine dell'articolo {{ $article->title }}">
    
    <div class="card-body">
        <h5 class="card-title">{{ $article->title }}</h5>
        <h6 class="card-subtitle text-body-secondary">
            € {{ number_format($article->price, 2, ',', '.') }}
        </h6>

        <div class="d-flex justify-content-evenly align-items-center mt-5">
            <a href="{{ route('article.show', $article) }}" class="btn btn-primary">Dettaglio</a>

            @if ($article->category)
                <a href="{{ route('bycategory', ['category' => $article->category]) }}" class="btn btn-outline-info">
                    {{ $article->category->name }}
                </a>
            @else
                <span class="btn btn-outline-secondary disabled">Nessuna categoria</span>
            @endif
        </div>
    </div>
</div>
