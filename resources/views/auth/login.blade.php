@extends('layouts.guest')

@section('content')

<section class="sign-in-page">
    <div class="container bg-white mt-5 p-0">
        <div class="row no-gutters">

            <!-- LEFT FORM -->
            <div class="col-sm-6 align-self-center">
                <div class="sign-in-from">

                    <h1 class="mb-0">Sign in</h1>
                    <p>Enter your email and password to access admin panel.</p>

                    <form method="POST" action="{{ route('login') }}" class="mt-4">
                        @csrf

                        <!-- Email -->
                        <div class="form-group">
                            <label>Email address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}"
                                   required>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <!-- Remember -->
                        <div class="form-group form-check">
                            <input type="checkbox" name="remember" class="form-check-input">
                            <label class="form-check-label">Remember me</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Sign in
                        </button>
                    </form>

                </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-sm-6 text-center">
                <div class="sign-in-detail text-white">
                    <a class="sign-in-logo mb-5" href="#"><img src="{{ asset('images/logo-white.png') }}" class="img-fluid" alt="logo"></a>
                    <div class="slick-slider11" data-autoplay="true" data-loop="true" data-nav="false" data-dots="true" data-items="1" data-items-laptop="1" data-items-tab="1" data-items-mobile="1" data-items-mobile-sm="1" data-margin="0">
                        <div class="item">
                            <img src="{{ asset('images/barbershop.jpg') }}" class="img-fluid mb-4" alt="logo">
                            <h4 class="mb-1 text-white">Manage your orders</h4>
                            <p>It is a long established fact that a reader will be distracted by the readable content.</p>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
