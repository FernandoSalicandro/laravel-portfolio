<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <title>@yield('pagetitle')</title>
</head>

<body>
    @include('partials.header')
    @yield('content')
    @include('Partials.footer')
</body>

</html>