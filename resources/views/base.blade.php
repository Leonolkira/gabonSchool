<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($meta_title) ? $meta_title : '' }} - School </title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>

<body>
    @include('layouts.navbar')

    @if(Auth::user()->role === 'Super_admin' || Auth::user()->role === 'school_admin')
        @include('layouts.sidebar')
    @elseif(Auth::user()->role === 'teacher')
        @include('teacher.sidebar')
    @elseif(Auth::user()->role === 'student')
        @include('student.sidebar')
    @elseif(Auth::user()->role === 'parent')
        @include('parent.sidebar')
    @endif

    @yield('content')

    @include('script')
</body>

</html>