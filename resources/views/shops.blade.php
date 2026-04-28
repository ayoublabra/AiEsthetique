@extends('layouts.app2')

@section('title', 'Les salons du ' . ($categorie->nom_categorie ?? 'toutes les catégories'))

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

body {
    font-family: 'Inter', sans-serif;
    background: #f7f7f7;
}

/* CONTAINER */
.custom-container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

/* TITLE */
h1 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 25px;
}

/* =========================
   CATEGORIES
========================= */
.categories-bar {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 15px;
}

.category-chip {
    background: #eee;
    border: none;
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.category-chip:hover {
    background: #ddd;
}

.category-chip.active {
    background: #111;
    color: white;
}

/* =========================
   SHOP CARD
========================= */
.shop-card {
    display: flex;
    gap: 20px;
    padding: 20px;
    border-radius: 16px;
    background: white;
    margin-bottom: 20px;
    transition: 0.3s;
}

.shop-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* IMAGE */
.shop-img {
    position: relative;
}

.shop-img img {
    width: 250px;
    height: 170px;
    object-fit: cover;
    border-radius: 14px;
}

/* RATING */
.shop-rating {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #111;
    color: white;
    padding: 6px 10px;
    border-radius: 10px;
    font-size: 13px;
    text-align: center;
}

.shop-rating strong {
    display: block;
    font-size: 16px;
}

/* CONTENT */
.shop-content {
    flex: 1;
}

/* TITLE */
.shop-title {
    font-size: 20px;
    font-weight: 600;
}

.shop-link {
    text-decoration: none;
    color: #111;
    transition: 0.2s;
}

.shop-link:hover {
    color: #2d8fa3;
}

/* ADDRESS */
.shop-adresse {
    font-size: 14px;
    color: #888;
    margin-bottom: 10px;
}

/* =========================
   PRESTATIONS
========================= */
.prestation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-top: 1px solid #f0f0f0;
}

.prestation-name {
    font-weight: 500;
}

/* RIGHT */
.prestation-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* PRICE */
.old-price {
    text-decoration: line-through;
    color: #bbb;
    font-size: 13px;
}

.new-price {
    font-weight: 600;
    color: #111;
}

/* BUTTON */
.reserve-btn {
    background: linear-gradient(135deg, #2d8fa3, #1f6f80);
    color: white;
    border: none;
    padding: 7px 15px;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s;
}

.reserve-btn:hover {
    transform: scale(1.05);
}

/* MOBILE */
@media(max-width:768px) {
    .shop-card {
        flex-direction: column;
    }

    .shop-img img {
        width: 100%;
        height: 200px;
    }
}

</style>

<div class="custom-container">

    <h1>✨ Tous les salons</h1>

    {{-- CATEGORIES --}}
    <div class="categories-bar">
        @foreach($children as $category)
            <button class="category-chip {{ request('categorie_id') == $category->id ? 'active' : '' }}"
                onclick="window.location='?categorie_id={{ $category->id }}'">
                {{ $category->nom_categorie }}
            </button>
        @endforeach
    </div>

    {{-- SHOPS --}}
    @forelse($shops as $shop)

    <div class="shop-card">

        {{-- IMAGE --}}
        <div class="shop-img">
            <a href="{{ route('detailShop', [
                'nom' => $categorie->nom_categorie ?? 'all',
                'nom_shop' => urlencode($shop->nom_salon)
            ]) }}">
                <img src="{{ $shop->profilePhoto ? asset($shop->profilePhoto->path) : asset('images/default.png') }}">
            </a>

            <div class="shop-rating">
                <strong>5.0</strong>
                avis
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="shop-content">

            <div class="shop-title">
                <a href="{{ route('detailShop', [
                    'nom' => $categorie->nom_categorie ?? 'all',
                    'nom_shop' => urlencode($shop->nom_salon)
                ]) }}" class="shop-link">
                    {{ $shop->nom_salon }}
                </a>
            </div>

            <div class="shop-adresse">
                📍 {{ $shop->adresse }}
            </div>

            {{-- PRESTATIONS --}}
            @foreach($shop->prestations->take(3) as $prestation)

            <div class="prestation">

                <div>
                    <div class="prestation-name">
                        {{ $prestation->nom_prestation }}
                    </div>
                    <div style="font-size:12px; color:#aaa;">
                        ⏱ {{ $prestation->duree ?? '30min' }}
                    </div>
                </div>

                <div class="prestation-right">
                    <span class="old-price">50 DH</span>
                    <span class="new-price">
                        {{ $prestation->prix }} DH
                    </span>

                    <button class="reserve-btn">
                        Réserver
                    </button>
                </div>

            </div>

            @endforeach

        </div>

    </div>

    @empty
        <p>Aucun salon trouvé</p>
    @endforelse

</div>

@endsection
