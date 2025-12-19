<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    @stack('styles')
</head>
<body>

    {{-- Header Include --}}
    @include('partials.header')

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Include --}}
    @include('partials.footer')

    {{-- JS --}}
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
