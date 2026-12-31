@extends('layouts.public')
    @php
        $textoSeo = \Illuminate\Support\Str::squish((string) $offer->description);
        $descripcionSeo = \Illuminate\Support\Str::limit($textoSeo, 155, '…');
    @endphp

    @section('seo_title', $offer->title . ' | Viaja Tus Sueños')
    @section('seo_description', $descripcionSeo ?: 'Consulta los detalles y la vigencia de esta oferta de viaje.')
@section('content')
    <section class="container py-5">
        <a href="{{ route('home') }}" class="d-inline-block mb-4">
            Volver al inicio
        </a>

        <div class="row g-4 align-items-start">
            @php
    $videoEmbedUrl = $offer->youtubeEmbedUrl();
@endphp

@if ($videoEmbedUrl || $offer->image_path)
    <div class="col-12 col-md-5">
        @if ($videoEmbedUrl)
            <div class="ratio ratio-16x9" style="max-width: 480px; min-height: 200px;">
                <iframe
                    src="{{ $videoEmbedUrl }}"
                    title="Video de la oferta: {{ $offer->title }}"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allow="encrypted-media; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        @else
            <img src="{{ route('offers.image', $offer->id) }}"
                 alt="{{ $offer->title }}"
                 class="d-block"
                 style="width: auto; max-width: min(100%, 480px); height: auto;">
        @endif
    </div>
@endif

            <div class="col-12 col-md">
                <h1 class="mb-3">{{ $offer->title }}</h1>

                <p class="mb-3">
                    <strong>
                        {{ $offer->scope->label() }}
                        - Válida hasta el {{ $offer->expires_on->format('d/m/Y') }}
                    </strong>
                </p>

                <p class="mb-0" style="white-space: pre-line;">{{ $offer->description }}</p>
            </div>
        </div>
    </section>
@endsection