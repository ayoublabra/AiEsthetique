<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Accueil')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('images/logo_ai.ico') }}" />
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
</head>
<body>
<style>/* HEADER */
.header {
    width: 100%;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    padding: 12px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    transition: all 0.3s ease;
}

/* CONTAINER */
.container {
    width: 92%;
    margin: auto;
}

/* NAV */
.nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* LOGO */
.logo img {
    height: 40px;
}

/* SEARCH BAR (LIGHT VERSION) */
.search-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    padding: 6px;
    border-radius: 30px;
    flex: 1;
    max-width: 600px;
    margin: 0 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border: 1px solid #eee;
}

.search-bar input {
    border: none;
    outline: none;
    background: transparent;
    color: #333;
    padding: 10px;
    flex: 1;
    font-size: 14px;
}

.search-bar input::placeholder {
    color: #999;
}

/* ACTIONS */
.actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.actions a {
    color: #333;
    text-decoration: none;
    font-weight: 500;
}

/* BUTTON */
.btn-primary {
    background: #000;
    color: #fff;
    padding: 8px 14px;
    border-radius: 20px;
}

/* CATEGORIES BAR */
.categories-bar {
    width: 100%;
    background: #fff;
    border-top: 1px solid #eee;
    transition: all 0.3s ease;
}

.categories-bar.sticky {
    position: sticky;
    top: 70px;
    z-index: 999;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.categories {
    display: flex;
    justify-content: center;
    gap: 25px;
    padding: 12px 0;
}

.categories a {
    color: #555;
    text-decoration: none;
    font-size: 14px;
    position: relative;
}

.categories a:hover {
    color: #000;
}

.categories a.active {
    color: #000;
}

.categories a.active::after {
    content: "";
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 100%;
    height: 2px;
    background: #000;
}

/* SCROLL EFFECT */
.header.sticky {
    background: rgba(255,255,255,0.95);
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    padding: 10px 0;
}
</style>
<!-- HEADER -->

<header class="header">
    <div class="container nav">

        <!-- LOGO -->
        <div class="logo">
            <img src="{{ asset('images/logo_ai.png') }}" alt="logo">
        </div>

        <!-- SEARCH -->
        <div class="search-bar">
            <input type="text" placeholder="Recherche de prestations ou salons">
            <input type="text" placeholder="Où ?">
            <input type="text" placeholder="Quand ?">
        </div>

        <!-- ACTIONS -->
        <div class="actions">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Se connecter</a>
                <a href="{{ route('register') }}" class="btn-primary">S'inscrire</a>
            @endauth
        </div>

    </div>

</header>
    @if(request()->routeIs('categories') || request()->routeIs('shops'))
        <div class="categories-bar">
            <div class="container categories">
                @foreach ($categories as $cat)
                    <a href="{{ route('categories', $cat->nom_categorie) }}"
                    class="{{ request()->route('id') == $cat->nom_categorie ? 'active' : '' }}">
                        {{ $cat->nom_categorie }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

<!-- CONTENT -->
    <main>
        @yield('content')
    </main>
    @include('layouts.footer2')

</body>
</html>
<script>
    window.addEventListener('scroll', function () {
    const header = document.querySelector('.header');
    const catBar = document.querySelector('.categories-bar');

    if (window.scrollY > 80) {
        header.classList.add('sticky');
        if(catBar) catBar.classList.add('sticky');
    } else {
        header.classList.remove('sticky');
        if(catBar) catBar.classList.remove('sticky');
    }
});
</script>

