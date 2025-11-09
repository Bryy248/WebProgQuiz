<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @include('layout.bootstrap')
</head>
<body>
    <div class="container-fluid">
        @include('layout.header')

        @yield('list')
        @yield('konten')

        @include('layout.footer')
    </div>
</body>
</html>