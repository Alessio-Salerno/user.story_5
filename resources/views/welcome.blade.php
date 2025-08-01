<x-layout>

    {{-- Messaggio di errore --}}
    @if (session()->has('errorMessage'))
        <div class="alert alert-danger text-center shadow rounded w-50 mx-auto my-3">
            {{ session('errorMessage') }}
        </div>
    @endif

    {{-- Messaggio di successo --}}
    @if (session('message'))
        <div class="alert alert-success text-center shadow rounded w-50 mx-auto my-3">
            {{ session('message') }}
        </div>
    @endif

    <div class="contanier-fluid text-center bg-body-tertiary">
        <div class="row vh-100 justify-content-center align-items-center">
            <div class="col-12">
                <h1 class="display-4">Presto.it</h1>
                <div class="my-3">
                    @auth
                        <a class="btn btn-dark" href="{{ route('create.article') }}">Pubblica un articolo</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- ROW CARD -->
        <div class="container-fluid">
            <div class="row height-content justify-content-center align-items-center text-center">
                <div class="col-12">
                    <h1 class="display-1">{{ __('ui.allArticles') }}</h1>
                </div>
            </div>

            <div class="row height-content justify-content-center align-items-center py-5">
                @forelse ($articles as $article)
                    <div class="col-12 col-md-3">
                        <x-card :article="$article" />
                    </div>
                @empty
                    <div class="col-12">
                        <h3 class="text-center">
                            Non sono ancora stati creati articoli
                        </h3>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center">
                <div>
                    {{ $articles->links() }}
                </div>
            </div>
        </div>

        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="{{ route('article.index') }}">Tutti gli Articoli</a>
        </li>

    </div>

</x-layout>
