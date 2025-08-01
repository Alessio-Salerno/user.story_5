<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('homepage') }}">Presto.it</a>

    <x-_local lang="it" />
    <x-_local lang="en" />
    <x-_local lang="es" />



    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">

        <!-- Home -->
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('homepage') }}">Home</a>
        </li>

        <!-- Categorie -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Categorie
          </a>
          <ul class="dropdown-menu">
            @foreach ($categories as $category)
              <li>
                <a class="dropdown-item text-capitalize" href="{{ route('bycategory', ['category' => $category]) }}">
                  {{ $category->name }}
                </a>
              </li>
              @if (!$loop->last)
                <hr class="dropdown-divider">
              @endif
            @endforeach
          </ul>
        </li>

        <!-- Zona Revisore (versione ottimizzata) -->
        @auth
          @if(Auth::user()->is_revisor)
            @php
              $pendingCount = App\Models\Article::where('is_accepted', null)->count();
            @endphp
            <li class="nav-item ms-2 position-relative">
              <a class="nav-link btn btn-outline-success btn-sm d-flex align-items-center" 
                 href="{{ route('revisor.index') }}"
                 style="min-width: 120px">
                <i class="bi bi-eye-fill me-1"></i> Revisore
                @if($pendingCount > 0)
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger ms-1">
                    {{ $pendingCount }}
                    <span class="visually-hidden">articoli da revisionare</span>
                  </span>
                @endif
              </a>
            </li>
          @endif
        @endauth

        <!-- Autenticazione -->
        @auth
          <li class="nav-item dropdown ms-2">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Ciao, {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu">
              @if(Auth::user()->is_revisor)
                <li>
                  <a class="dropdown-item" href="{{ route('revisor.index') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard revisore
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
              @endif
              <li>
                <a class="dropdown-item" href="{{ route('create.article') }}">
                  <i class="bi bi-plus-circle me-2"></i> Crea articolo
                </a>
              </li>
              <li>
                <a class="dropdown-item text-danger" href="#"
                   onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                  <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
                <form action="{{ route('logout') }}" method="POST" id="form-logout" class="d-none">
                  @csrf
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Ciao!
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
              <li><a class="dropdown-item" href="{{ route('register') }}">Registrati</a></li>
            </ul>
          </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>