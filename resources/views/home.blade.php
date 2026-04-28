@extends('layouts.app2')

@section('title', 'Accueil')

@section('content')
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
}

/* HEADER */
.header {
    background: #111;
    color: #fff;
    padding: 15px 0;
}

.container {
    width: 90%;
    margin: auto;
}

.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 22px;
    font-weight: bold;
}

.search-bar {
    display: flex;
    gap: 10px;
}

.search-bar input {
    padding: 8px;
    border-radius: 5px;
    border: none;
}

.actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn {
    background: #00a8a8;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
}

/* HERO */
.hero {
    position: relative;
    height: 90vh;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #fff;
}

/* VIDEO */
.hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: translate(-50%, -50%);
    z-index: 1;
}

/* OVERLAY */
.overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: 2;
}

/* CONTENT */
.hero-content {
    position: relative;
    z-index: 3;
}

.hero-content h1 {
    font-size: 40px;
}

.hero-search input {
    margin-top: 20px;
    padding: 12px;
    width: 300px;
    border-radius: 8px;
    border: none;
}

/* CATEGORIES BAS HERO */
.hero-categories {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 3;

    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    backdrop-filter: blur(5px);

}

/* TEXTE */
.hero-categories span {
    position: relative;
    color: #fff;
    cursor: pointer;
    font-size: 16px;
    padding-bottom: 5px;
    transition: 0.3s;
}

/* UNDERLINE ANIMATION */
.hero-categories span::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 2px;
    background: #00a8a8;
    transition: width 0.3s ease;
}

.hero-categories span:hover::after {
    width: 100%;
}

.hero-categories span:hover {
    color: #00a8a8;
}

/* CARDS */
.cards {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.card {
    width: 250px;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card img {
    width: 100%;
}

.card-body {
    padding: 10px;
}

/* ANIMATION TEXTE */
#text {
    display: inline-block;
    animation: fade 0.8s ease;
}
.hero-categories a {
    text-decoration: none; /* enlève le soulignement */
    color: inherit; /* garde la couleur du texte */
}
.more-btn {
    cursor: pointer;
    font-size: 20px;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    transition: 0.3s;
}

.more-btn:hover {
    background: #00a8a8;
}

/* menu caché */
.hidden-categories {
    position: absolute;
    bottom: 60px;
    right: 0;
    background: white;
    color: black;
    padding: 15px;
    border-radius: 10px;
    display: none;
    flex-direction: column;
    gap: 10px;
    min-width: 200px;
}

.hidden-categories a span {
    color: black;
}

.hidden-categories a span:hover {
    color: #00a8a8;
}
.carousel-wrapper {
    position: relative;
    width: calc((250px * 5) + (20px * 4));
    margin: 40px auto;
}

.viewport {
    overflow: hidden;
}
.carousel-track {
    display: flex;
    gap: 20px;
    transition: transform 0.5s ease;
}

.card {
    min-width: 250px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card img {
    width: 100%;
}

.card-body {
    padding: 10px;
}

/* BUTTONS */
.nav-btn {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: none;
    background: white;
    cursor: pointer;
    font-size: 22px;
    z-index: 5;
}

.left { left: 0; }
.right { right: 0; }

.nav-btn:hover {
    background: #00a8a8;
    color: white;
}
.nav-btn.disabled {
    opacity: 0.3;
    pointer-events: none;
    cursor: default;
}
.dual-section {
    display: flex;
    gap: 20px;
    margin: 60px auto;
}

.dual-card {
    flex: 1;
    border-radius: 20px;
    padding: 40px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 400px;
}

/* couleurs */
.dual-card.left {
    background: #cfe8e8;
}

.dual-card.right {
    background: #f2f2f2;
}

.dual-content small {
    color: #555;
}

.dual-content h2 {
    margin: 15px 0;
    font-size: 24px;
}

.dual-content p {
    color: #555;
    margin-bottom: 20px;
}

/* input + bouton */
.phone-form {
    display: flex;
    gap: 10px;
}

.phone-form input {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    border: none;
}

.phone-form button {
    background: #00a8a8;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
}

.dark-btn {
    background: #222;
    color: white;
    border: none;
    padding: 12px 18px;
    border-radius: 8px;
    cursor: pointer;
}

/* images téléphone */
.dual-card img {
    width: 220px;
    position: absolute;
    bottom: 0;
    right: 20px;
}

/* ANIMATION */
@keyframes fade {
    from { opacity: 0; transform: translateY(10px);}
    to { opacity: 1; transform: translateY(0);}
}

#text {
    display: inline-block;
    animation: fade 0.8s ease;
}
.cities-section {
    margin: 80px auto;
    text-align: center;
}

.cities-section h2 {
    font-size: 32px;
    margin-bottom: 40px;
    color: #333;
}

.cities-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    text-align: left;
}

.city-col {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.city-col a {
    text-decoration: none;
    color: #333;
    font-size: 16px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* petite flèche */
.city-col a span {
    color: #00a8a8;
    font-weight: bold;
}

/* hover */
.city-col a:hover {
    color: #00a8a8;
    transform: translateX(5px);
}

</style>

<section class="hero">

    <video autoplay muted loop playsinline class="hero-video">
        <source src="{{ asset('videos/barber.mp4') }}" type="video/mp4">
    </video>

    <div class="overlay"></div>

    <div class="hero-content">
        <h1><span id="text">Réservez facilement</span></h1>
        <p>Trouvez et réservez des professionnels de beauté et du bien être</p>

        <div class="hero-search">
            <input type="text" placeholder="Recherche de prestations ou salons">
        </div>
    </div>

    <!-- CATEGORIES -->
   <div class="hero-categories">

        {{-- 8 premières catégories --}}
        @foreach ($categories->take(7) as $categorie)
            <a href="{{ route('categories',urlencode($categorie->nom_categorie)) }}">
                <span>{{ $categorie->nom_categorie }}</span>
            </a>
        @endforeach

        {{-- Bouton PLUS --}}
        @if($categories->count() > 8)
            <span id="toggleBtn" class="more-btn">+</span>
        @endif

        {{-- Catégories cachées --}}
        <div id="hiddenCategories" class="hidden-categories">
            @foreach ($categories->slice(8) as $categorie)
                <a href=""{{ route('categories',urlencode($categorie->nom_categorie)) }}">
                    <span>{{ $categorie->nom_categorie }}</span>
                </a>
            @endforeach
        </div>

    </div>

</section>
<div class="container">
<!-- CAROUSEL -->
<section class="container">
    <h2>Recommended</h2>

    <div class="carousel-wrapper">

        <button type="button" class="nav-btn left" id="prevBtn">‹</button>

        <div class="viewport">
            <div class="carousel-track" id="carousel">

                @for ($i = 0; $i < 30; $i++)
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200">
                        <div class="card-body">
                            <h3>Nom du salon</h3>
                            <p>⭐⭐⭐⭐⭐ (4.9)</p>
                            <span>Marrakech</span>
                        </div>
                    </div>
                @endfor

            </div>
        </div>

        <button type="button" class="nav-btn right" id="nextBtn">›</button>

    </div>
</section>
<section class="dual-section container">

    <!-- CLIENT -->
    <div class="dual-card left">
        <div class="dual-content">
            <small>Application Booksy · iOS, Android</small>

            <h2>Vous cherchez un salon ou un institut ?</h2>

            <p>
                Trouvez votre prochain rendez-vous beauté sur Booksy
                et réservez instantanément où que vous soyez et quand
                vous le souhaitez !
            </p>

            <div class="phone-form">
                <input type="text" placeholder="+212 Votre numéro de téléphone">
                <button>TÉLÉCHARGER</button>
            </div>
        </div>

        <img src="{{ asset('images/logo_ai.png') }}" alt="">
    </div>

    <!-- PRO -->
    <div class="dual-card right">
        <div class="dual-content">
            <small>Application BooksyBiz · iOS, Android</small>

            <h2>Vous êtes un professionnel ?</h2>

            <p>
                Booksy vous aide à mieux gérer votre établissement.
                Réservation et paiement en ligne, outils marketing...
                Tout ça dans un seul et même logiciel.
            </p>

            <button class="dark-btn">Booster mon business</button>
        </div>

        <img src="{{ asset('images/logo_ai.png') }}" alt="">
    </div>

</section>
<section class="cities-section container">

    <h2>Trouvez votre professionnel Booksy par pays</h2>

    <div class="cities-grid">
        @foreach ($pays as $pay)
            <div class="city-col">
                <a href="#"><span>›</span> {{ $pay->nom_pays }}</a>
            </div>
        @endforeach
    </div>

</section>
</div>
<!-- HERO -->



<script>
const texts = [
    "Réservez facilement",
    "Gérez vos clients",
    "Boostez votre business",
    "Simple et rapide"
];

let i = 0;
const el = document.getElementById("text");

setInterval(() => {
    i = (i + 1) % texts.length;

    el.style.opacity = 0;

    setTimeout(() => {
        el.textContent = texts[i];
        el.style.opacity = 1;
        el.style.animation = "none";
        void el.offsetWidth;
        el.style.animation = "fade 0.8s ease";
    }, 400);

}, 3000);
const btn = document.getElementById("toggleBtn");
const menu = document.getElementById("hiddenCategories");

btn?.addEventListener("click", () => {
    if (menu.style.display === "flex") {
        menu.style.display = "none";
    } else {
        menu.style.display = "flex";
    }
});
    const carousel = document.getElementById("carousel");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");

    if (carousel && nextBtn && prevBtn) {

        const cardWidth = 270;
        const visibleCards = 5;

        let page = 0;

        const totalCards = carousel.children.length;
        const totalPages = Math.ceil(totalCards / visibleCards);

        function update() {
            carousel.style.transform =
                `translateX(-${page * visibleCards * cardWidth}px)`;

            // 🔥 Gestion des boutons
            if (page === 0) {
                prevBtn.classList.add("disabled");
            } else {
                prevBtn.classList.remove("disabled");
            }

            if (page === totalPages - 1) {
                nextBtn.classList.add("disabled");
            } else {
                nextBtn.classList.remove("disabled");
            }
        }

        nextBtn.addEventListener("click", () => {
            if (page < totalPages - 1) {
                page++;
                update();
            }
        });

        prevBtn.addEventListener("click", () => {
            if (page > 0) {
                page--;
                update();
            }
        });

        // 🔥 Initialisation (important)
        update();
    }
</script>

@endsection
