@extends('layouts.app2')

@section('title', $shop->nom_salon)

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
body{
    background:#f6f8fb;
    font-family:'Inter', sans-serif;
    margin:0;
}

*{
    box-sizing:border-box;
}

/* ===== HEADER SCROLL ===== */
.shop-header{
    position: fixed;
    top: 70px;
    left: 0;
    width: 100%;
    z-index: 999;

    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(12px);

    border-bottom: 1px solid rgba(0,0,0,0.05);

    transform: translateY(-120%);
    opacity: 0;
    transition: 0.4s;
}

.shop-header.show{
    transform: translateY(0);
    opacity: 1;
}

.shop-header .container{
    width:92%;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.shop-center{
    text-align:center;
    flex:1;
}

.shop-title{
    font-size:15px;
    font-weight:600;
}

.shop-address{
    font-size:12px;
    color:#888;
}

.btn-book{
    background:#00a0a0;
    color:#fff;
    padding:8px 16px;
    border-radius:8px;
    text-decoration:none;
}

/* ===== CONTAINER ===== */
.shop-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    gap:30px;
    padding:30px 20px;
}

.left{ flex:2; }
.right{ flex:1; }

/* ===== ALBUM ===== */
.album{
    position:relative;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.main-photo{
    width:100%;
    height:420px;
    object-fit:cover;
    transition:0.4s;
}

.main-photo:hover{
    transform:scale(1.05);
}

/* overlay */
.album::after{
    content:"";
    position:absolute;
    bottom:0;
    width:100%;
    height:120px;
    background:linear-gradient(to top, rgba(0,0,0,0.4), transparent);
}

.top-actions{
    position:absolute;
    top:15px;
    right:15px;
    display:flex;
    gap:10px;
}

.top-actions div{
    background:rgba(255,255,255,0.8);
    padding:8px;
    border-radius:12px;
    cursor:pointer;
}

/* thumbs */
.thumbs{
    position:absolute;
    bottom:10px;
    left:10px;
    right:10px;
    display:flex;
    gap:8px;
    overflow-x:auto;
}

.thumbs img{
    width:65px;
    height:55px;
    border-radius:10px;
    opacity:0.6;
    border:2px solid transparent;
    cursor:pointer;
}

.thumbs img.active{
    opacity:1;
    border:2px solid #00a0a0;
}

/* ===== INFOS ===== */
.shop-title-box{
    margin-top:20px;
}

.rating{
    color:#ffaa00;
}

/* ===== SEARCH ===== */
.search-box{
    margin:20px 0;
}

.search-box input{
    width:100%;
    padding:12px;
    border-radius:25px;
    border:none;
    background:#eef2f7;
}

/* ===== PRESTATIONS ===== */
.section-title{
    font-weight:600;
    margin-top:20px;
}

/* ===== MENU CARD ===== */
.menu-item{
    display:flex;
    justify-content:space-between;
    gap:15px;
    padding:15px;
    margin-top:10px;

    background:white;
    border-radius:14px;
    box-shadow:0 5px 15px rgba(0,0,0,0.04);
}

.menu-left{
    flex:1;
}

.menu-title{
    font-weight:600;
}

.menu-photos{
    display:flex;
    gap:5px;
    margin-top:6px;
}

.menu-photos img{
    width:38px;
    height:38px;
    border-radius:8px;
}

.menu-right{
    text-align:right;
}

.price{
    font-weight:700;
}

.btn-reserver{
    margin-top:6px;
    background:linear-gradient(135deg,#00bfa6,#00a0a0);
    color:white;
    border:none;
    padding:6px 14px;
    border-radius:20px;
}

/* ===== MAP ===== */
.map-container iframe{
    width:100%;
    height:200px;
    border-radius:12px;
}

/* ===== CARD ===== */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* ===== LIGHTBOX ===== */
.lightbox{
    display:none;
    position:fixed;
    z-index:9999;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.95);
    justify-content:center;
    align-items:center;
}

.lightbox img{
    max-width:90%;
    max-height:90%;
}
/* MAP */
.map-container{
    position:relative;
    margin-bottom:20px;
}

.map-container iframe{
    width:100%;
    height:200px;
    border-radius:14px;
    border:0;
}

.map-card{
    position:absolute;
    bottom:10px;
    left:10px;
    right:10px;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(10px);
    padding:12px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    font-size:13px;
}

/* CARD */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* HOURS */
.hours-row{
    display:flex;
    justify-content:space-between;
    padding:8px 10px;
    border-radius:10px;
    margin-bottom:5px;
    font-size:14px;
    transition:0.2s;
}

.hours-row:hover{
    background:#f5f7fa;
}

/* ACTIVE DAY */
.hours-row.active{
    background:#00a0a0;
    color:white;
    font-weight:600;
}

/* CLOSED */
.hours-row.closed{
    color:#aaa;
}

/* STATUS */
.open-status{
    padding:8px 12px;
    border-radius:20px;
    font-size:13px;
    display:inline-block;
    margin-bottom:10px;
}

.open-status.open{
    background:#e6fff5;
    color:#00a86b;
}

.open-status.closed{
    background:#ffeaea;
    color:#e74c3c;
}


/* ===== RESPONSIVE ===== */
@media(max-width:900px){
    .shop-container{
        flex-direction:column;
    }

    .main-photo{
        height:250px;
    }
}

</style>

<!-- HEADER -->
<header class="shop-header" id="shopHeader">
    <div class="container">
        <div>←</div>

        <div class="shop-center">
            <div class="shop-title">{{ $shop->nom_salon }}</div>
            <div class="shop-address">{{ $shop->adresse }}</div>
        </div>

        <a href="#" class="btn-book">Réserver</a>
    </div>
</header>

<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox" onclick="this.style.display='none'">
    <img id="lightbox-img">
</div>

<div class="shop-container">

<!-- LEFT -->
<div class="left">

<div class="album">
    <img id="mainImage" src="{{ asset($photos->first()->path)}}" class="main-photo">

    <div class="top-actions">
        <div>🔗</div>
        <div>❤️</div>
    </div>

    <div class="thumbs">
        @foreach($photos as $index => $photo)
            <img src="{{ $photo->path }}" onclick="showSlide({{ $index }})">
        @endforeach
    </div>
</div>

<div class="shop-title-box">
    <h2>{{ $shop->nom_salon }}</h2>
    <p>{{ $shop->adresse }}</p>
    <div class="rating">⭐ 5.0</div>
</div>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="Rechercher une prestation">
</div>

@foreach($shop->prestations as $prestation)
    <h3 class="section-title">{{ $prestation->nom_prestation }}</h3>

    @foreach($prestation->menus as $menu)
        <div class="menu-item searchable">

            <div class="menu-left">
                <div class="menu-title">{{ $menu->nom_menu }}</div>

                <div class="menu-photos">
                    @foreach($menu->photos->take(3) as $photo)
                        <img src="{{ asset($photo->path) }}">
                    @endforeach
                </div>
            </div>

            <div class="menu-right">
                <div class="price">{{ $menu->prix }} DH</div>
                <div>{{ $menu->duree ?? 30 }} min</div>
                <button class="btn-reserver">Réserver</button>
            </div>

        </div>
    @endforeach
@endforeach

</div>

<!-- RIGHT -->
<div class="right">

    <!-- MAP -->
    <div class="map-container">
        <iframe
            loading="lazy"
            src="https://www.google.com/maps?q={{ urlencode($shop->adresse) }}&output=embed">
        </iframe>

        <div class="map-card">
            <strong>{{ $shop->nom_salon }}</strong><br>
            <small>{{ $shop->adresse }}</small>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="card">

        <!-- STATUS -->
        <div id="openStatus" class="open-status"></div>

        <h4>🕒 Heures d'ouverture</h4>

        <div class="hours-row" data-day="1" data-open="10:00" data-close="19:00">
            <span>Lundi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row" data-day="2" data-open="10:00" data-close="19:00">
            <span>Mardi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row" data-day="3" data-open="10:00" data-close="19:00">
            <span>Mercredi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row" data-day="4" data-open="10:00" data-close="19:00">
            <span>Jeudi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row" data-day="5" data-open="10:00" data-close="19:00">
            <span>Vendredi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row" data-day="6" data-open="10:00" data-close="19:00">
            <span>Samedi</span><span>10:00 - 19:00</span>
        </div>

        <div class="hours-row closed" data-day="0">
            <span>Dimanche</span><span>Fermé</span>
        </div>

        <hr>

        <h4>ℹ️ Informations</h4>
        <p><strong>{{ $shop->nom_salon }}</strong></p>
        <p>📞 {{ $shop->telephone }}</p>

    </div>

</div>

<script>

/* SLIDER */
let images = [
@foreach($photos as $photo)
"{{ asset($photo->path) }}",
@endforeach
];

let current = 0;

function showSlide(index){
    current = index;
    document.getElementById('mainImage').src = images[index];

    document.querySelectorAll('.thumbs img').forEach((img,i)=>{
        img.classList.toggle('active', i===index);
    });
}

setInterval(()=>{
    current = (current+1)%images.length;
    showSlide(current);
},3000);

/* LIGHTBOX */
document.getElementById('mainImage').onclick = function(){
    document.getElementById('lightbox').style.display="flex";
    document.getElementById('lightbox-img').src=this.src;
}

/* SEARCH */
document.getElementById('searchInput').addEventListener('keyup', function(){
    let v=this.value.toLowerCase();

    document.querySelectorAll('.searchable').forEach(el=>{
        el.style.display = el.innerText.toLowerCase().includes(v) ? "flex":"none";
    });
});

/* HEADER SCROLL */
const mainHeader = document.querySelector('.header');
const shopHeader = document.getElementById('shopHeader');

window.addEventListener('scroll', function () {

    let headerHeight = mainHeader.offsetHeight;
    shopHeader.style.top = headerHeight + "px";

    if (window.scrollY > 100) {
        shopHeader.classList.add('show');
    } else {
        shopHeader.classList.remove('show');
    }
});

</script>

@endsection
