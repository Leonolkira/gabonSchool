<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($meta_title) ? $meta_title : 'Accueil' }} Dashboard </title>

    <link rel="icon" href="{{ asset('Sadmin/assets/img/favicon.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('Sadmin/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Sadmin/assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Sadmin/assets/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Sadmin/assets/plugins/morris/morris.css') }}">
    <link rel="stylesheet" href="{{ asset('Sadmin/assets/css/style.css') }}">

</head>

<body>
    <div class="main-wrapper">
    @include('superAdmin.navbar')
    @include('superAdmin.sidebar')

    <!-- Contenu principal -->
    <div class="page-wrapper">
        <div class="content">
            @yield('content')
        </div>
    </div>

    @include('superAdmin.script')
</div>

</body>

</html>