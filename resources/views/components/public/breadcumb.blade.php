@props([
    'title'
])

{{-- Breadcumb Inicio --}}
<div class="breadcumb-wrapper" data-bg-src="{{ asset('images/ofertas-bread.png') }}">
    <div class="container z-index-common">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title text-capitalize">{{ $title }}</h1>
        </div>
    </div>
</div>
{{-- Breadcumb Fin --}}