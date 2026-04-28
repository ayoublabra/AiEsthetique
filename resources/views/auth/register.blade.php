@extends('layouts.guest')

@section('content')

<style>
/* CARD STYLE */
.type-card {
    cursor: pointer;
    border: 2px solid #eee;
    border-radius: 12px;
    transition: 0.3s;
    padding: 20px;
}

.type-card:hover {
    border-color: #007bff;
    transform: translateY(-5px);
}

/* ACTIVE */
.type-card.active {
    border: 2px solid #007bff;
    background-color: #f0f8ff;
}
</style>

<section class="sign-in-page">
    <div class="container mt-5 p-0 bg-white shadow rounded">
        <div class="row no-gutters">

            <!-- FORM -->
            <div class="col-md-6 p-5">

                <h2 class="mb-2">Créer un compte</h2>
                <p class="text-muted">Choisissez votre type de compte</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- TYPE -->
                    <div class="form-group">
                        <label class="d-block mb-3">Type de compte</label>

                        <div class="row">

                            <!-- CLIENT -->
                            <div class="col-md-6">
                                <label class="type-card text-center w-100" id="card-client">
                                    <input type="radio" id="role_id" name="role_id" value="3" class="d-none"
                                        {{ old('role_id') == 'client' ? 'checked' : '' }}
                                        onclick="selectType('client')">

                                    <img src="{{ asset('images/client.jpg') }}"class="img-fluid mb-3" style="max-height:120px;">

                                    <h5>Client</h5>
                                    <p class="text-muted small">Utilisateur simple</p>
                                </label>
                            </div>

                            <!-- PARTICULIER -->
                            <div class="col-md-6">
                                <label class="type-card text-center w-100" id="card-particulier">
                                    <input type="radio" id="role_id" name="role_id" value="2" class="d-none"
                                        {{ old('role_id') == 'particulier' ? 'checked' : '' }}
                                        onclick="selectType('particulier')">

                                    <img src="{{ asset('images/particulier.jpg') }}" class="img-fluid mb-3" style="max-height:120px;">

                                    <h5>Particulier</h5>
                                    <p class="text-muted small">Entreprise / Business</p>
                                </label>
                            </div>

                        </div>

                        @error('role_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- NOM -->
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                        @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- PRENOM -->
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                        @error('prenom') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- USERNAME -->
                    <div class="form-group">
                        <label>Nom d'utilisateur</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        @error('username') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Telephone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" required>
                        @error('telephone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <!-- EMAIL -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- CONFIRM -->
                    <div class="form-group">
                        <label>Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>



                    <!-- TERMS -->
                    <div class="form-check mt-3">
                        <input type="checkbox" class="form-check-input" required>
                        <label class="form-check-label">
                            J'accepte les conditions
                        </label>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="btn btn-primary w-100 mt-4">
                        S'inscrire
                    </button>

                    <!-- LOGIN -->
                    <div class="text-center mt-3">
                        Déjà inscrit ?
                        <a href="{{ route('login') }}">Se connecter</a>
                    </div>

                </form>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-primary text-white">
                <div class="text-center p-4">
                    <img src="{{ asset('images/logo-white.png') }}" width="120" class="mb-3">
                    <h3>Bienvenue 👋</h3>
                    <p>Rejoignez notre plateforme et profitez de nos services</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- JS -->
<script>
function selectType(type) {

    const clientCard = document.getElementById('card-client');
    const particulierCard = document.getElementById('card-particulier');

    // reset
    clientCard.classList.remove('active');
    particulierCard.classList.remove('active');

    // activate selected
    if (type === 'client') {
        clientCard.classList.add('active');
    } else {
        particulierCard.classList.add('active');
    }
}

// reload state
document.addEventListener("DOMContentLoaded", function () {

    let oldRole = "{{ old('role_id') }}";

    if (oldRole == 3) {
        selectType('client');
    } else if (oldRole == 2) {
        selectType('particulier');
    }
});
</script>

@endsection
