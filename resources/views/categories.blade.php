@extends('layouts.app2')

@section('title', $categorie->nom_categorie)

@section('content')

<style>
    /* ===== GLOBAL ===== */
body {
    font-family: 'Poppins', sans-serif;
}

/* ===== HERO ===== */
.hero-cat {
    padding: 120px 0 80px;
    background: linear-gradient(135deg, #f5f7fa, #e4eff5);
}

.hero-container {
    width: 85%;
    margin: auto;
}

.hero-flex {
    display: flex;
    gap: 60px;
    align-items: center;
    flex-wrap: wrap;
}

.hero-text {
    flex: 1;
}

.hero-text h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero-text p {
    color: #555;
    font-size: 17px;
    line-height: 1.7;
    max-width: 500px;
}

.hero-img {
    flex: 1;
    position: relative;
}

.hero-img img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

/* ===== VILLES ===== */
.city-section {
    margin: 80px auto;
    text-align: center;
}

.city-section h2 {
    font-size: 28px;
    font-weight: 600;
}

.city-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
    margin-top: 40px;
}

.city-card {
    padding: 18px 20px;
    border-radius: 12px;
    background: #fff;
    text-decoration: none;
    color: #333;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    font-weight: 500;
}

.city-card span {
    transition: 0.3s;
}

.city-card:hover {
    background: #2d8fa3;
    color: white;
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.city-card:hover span {
    transform: translateX(5px);
}

/* ===== BOUTON LOCALISATION ===== */
.location-btn {
    margin-top: 40px;
    padding: 14px 28px;
    border: none;
    background: linear-gradient(135deg,#2d8fa3,#00c6c6);
    color: white;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.location-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* ===== SOUS CATEGORIES ===== */
.sub-section {
    margin: 80px auto;
}

.sub-section h2 {
    margin-bottom: 30px;
    font-weight: 600;
}

.sub-card {
    padding: 20px;
    border-radius: 12px;
    background: #f8f9fb;
    text-decoration: none;
    color: #333;
    display: flex;
    justify-content: space-between;
    transition: 0.3s;
}

.sub-card:hover {
    background: #2d8fa3;
    color: white;
    transform: scale(1.03);
}

/* ===== RESPONSIVE ===== */
@media(max-width: 768px){
    .hero-text h1 {
        font-size: 32px;
    }

    .hero-flex {
        flex-direction: column;
    }
}
</style>

{{-- HERO --}}
<section class="hero-cat">
    <div class="hero-container">

        <div class="hero-flex">

            <div class="hero-text">
                <h1>
                    {{ $categorie->nom_categorie }} près de chez vous
                </h1>

                <p>
                    Trouvez et réservez les meilleurs services de
                    {{ strtolower($categorie->nom_categorie) }}.
                    Comparez les prix, consultez les avis et prenez
                    rendez-vous en ligne facilement.
                </p>
            </div>

            <div class="hero-img">
                <img src="{{ asset('images/categories/'.$categorie->nom_categorie.'.jpg') }}"
                        alt="{{ $categorie->nom_categorie }}">
            </div>

        </div>

    </div>
</section>

{{-- VILLES --}}
<section class="city-section container">

    <h2>{{ $categorie->nom_categorie }} - autour de vous</h2>

    <div class="city-grid">
        @foreach($pays as $pay)
            <a href="{{ route('shops',$categorie->nom_categorie) }}" class="city-card">
                {{ $categorie->nom_categorie }} à {{ $pay->nom_pays }}
                <span>→</span>
            </a>
        @endforeach
    </div>

    <button class="location-btn">Utiliser ma position</button>

</section>

{{-- SOUS CATEGORIES --}}
@if($categorie->children->count())
<section class="container" style="margin:60px auto;">
    <h2>Sous-catégories</h2>

    <div class="city-grid">
        @foreach($categorie->children as $sub)
            <a href="#" class="city-card">
                {{ $sub->nom_categorie }}
                <span>→</span>
            </a>
        @endforeach
    </div>
</section>
@endif

@endsection
