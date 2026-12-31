<!DOCTYPE html>
<html lang="es-MX">
    <head>
        @php
            $tituloBase = 'Viaja Tus Sueños | Agencia de viajes';
            $descripcionBase = 'Agencia de viajes especializada en paquetes nacionales e internacionales. Te ayudamos a planear tus próximas vacaciones.';
            $canonical = rtrim(config('app.url'), '/') . request()->getPathInfo();
        @endphp

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('seo_title', $tituloBase)</title>
        <meta name="description" content="@yield('seo_description', $descripcionBase)">
        <meta name="robots" content="index, follow">

        <link rel="canonical" href="@yield('seo_canonical', $canonical)">

        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:title" content="@yield('seo_title', $tituloBase)">
        <meta property="og:description" content="@yield('seo_description', $descripcionBase)">
        <meta property="og:url" content="@yield('seo_canonical', $canonical)">
        <meta property="og:site_name" content="Viaja Tus Sueños">

        @fonts
        @vite(['resources/public/css/app.css'])
    </head>
    <body>
        <x-public.header />

        @yield('content')

        <x-public.footer />
    </body>
</html>