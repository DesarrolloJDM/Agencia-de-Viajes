@extends('layouts.public')
    @section('seo_title', 'Paquetes de viaje en México y el extranjero | Viaja Tus Sueños')
    @section('seo_description', 'Explora paquetes nacionales e internacionales, consulta ofertas y recibe asesoría de Viaja Tus Sueños para planear tus próximas vacaciones.')
@section('content')
    <x-public.hero />
    <x-public.about />
    <x-public.blog />
    {{-- <x-public.tour /> --}}
    <x-public.offers-home />
@endsection