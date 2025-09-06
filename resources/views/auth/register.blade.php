<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title> Register </title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>

    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left">
                        <img class="img-fluid" src="res/assets/img/login.png" alt="Logo">
                    </div>
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1 class="text-center">S'inscrire</h1>
                            <p class="account-subtitle">Entrez les détails pour créer votre compte</p>

                            <form action="{{ route('register.submit') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nom d'utilisateur <span class="login-danger">*</span></label>

                                    <input class="form-control" name="name" type="text" value="{{ old('name') }}">
                                </div>
                                @error('name')
                                    <p class="error-box">{{ $message }}</p>
                                @enderror

                                <div class="form-group">
                                    <label for="email">Email <span class="login-danger">*</span></label>

                                    <input class="form-control" name="email" type="email" value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <p class="error-box">{{ $message }}</p>
                                @enderror

                                <div class="form-group">
                                    <label for="password">Mot de passe <span class="login-danger">*</span></label>

                                    <input class="form-control pass-input" name="password" type="password">
                                </div>
                                @error('password')
                                    <p class="error-box">{{ $message }}</p>
                                @enderror

                                <div class="form-group">
                                    <label>Confirmez le mot de passe  <span class="login-danger">*</span></label>

                                    <input class="form-control pass-confirm" name="password_confirmation"
                                        type="password">
                                </div>
                                @error('password_confirmation')
                                    <p class="error-box">{{ $message }}</p>
                                @enderror

                                <div class="form-group mb-0">
                                    <button class="btn btn-primary btn-block" type="submit">S'inscrire</button>
                                </div>
                            </form>


                            <div class="card-footer text-center mt-4 account-subtitle">
                                <small>Pas encore de compte ?
                                    <a href="{{ route('login') }}">Se connecter</a>
                                </small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>