<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Login</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>

<body>

    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left">
                        <img class="img-fluid" src="{{ asset('res/assets/img/login.png') }}" alt="Logo">
                    </div>
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1 class="mb-4">Bienvenue à GabonSchool</h1>

                            <h2 class="text-center">Se connecter</h2>
                            
                            {{-- Message de succès après inscription --}}
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            {{-- Erreurs globales d'authentification --}}
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                           
                            <form action="{{ route('login.submit') }}" method="post">
                                @csrf
                                
                                <div class="form-group">
                                    <label>E-mail <span class="login-danger">*</span></label>
                                    <input class="form-control @error('email') is-invalid @enderror" 
                                           type="email" 
                                           name="email" 
                                           value="{{ old('email') }}"
                                           required
                                           autocomplete="email">
                                    <span class="profile-views"><i class="fas fa-user-circle"></i></span>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Mot de passe <span class="login-danger">*</span></label>
                                    <input class="form-control pass-input @error('password') is-invalid @enderror" 
                                           type="password" 
                                           name="password"
                                           required
                                           autocomplete="current-password">
                                    <span class="profile-views feather-eye toggle-password"></span>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="forgotpass">
                                    <div class="remember-me">
                                        <label class="custom_check mr-2 mb-0 d-inline-flex remember-me"> Souviens-toi de moi
                                            <input type="checkbox" name="remember" value="1">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <a href="">Mot de passe oublié?</a>
                                </div>
                                
                                <div class="form-group">
                                    <button class="btn btn-primary btn-block" type="submit">Login</button>
                                </div>
                            </form>
                            
                            <div class="card-footer text-center account-subtitle">
                                <small>Pas encore de compte ?
                                    <a href="{{ route('register') }}">S'inscrire</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('script')

</body>

</html>