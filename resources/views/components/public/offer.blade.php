@props(['offer'])

@php
    $url = route('offers.show', $offer->id);

    $imageUrl = $offer->image_path
        ? route('offers.image', $offer->id)
        : asset('images/oferta-comodin.png');
@endphp

<div class="col-xl-4 col-lg-6 col-sm-6">
    <div class="package-style1">
        <div class="package-img">
            <a href="{{ $url }}" class="offer-card-media">
                <img src="{{ $imageUrl }}"
                     alt="{{ $offer->title }}"
                     width="423" height="300"
                     loading="lazy">
            </a>
        </div>

        <div class="package-content">
            <h3 class="package-title">
                <a href="{{ $url }}">{{ $offer->title }}</a>
            </h3>

            <p class="package-text">{{ $offer->scope->label() }}</p>

            @if ($offer->continent || $offer->youtube_video_id || !$offer->continent)
                <div class="package-meta">
                    @if ($offer->continent)
                        <span>
                            <i class="fas fa-globe" aria-hidden="true"></i>
                            {{ $offer->continent->label() }}
                        </span>
                    @endif

                    @if (!$offer->continent)
                        <span>
                            <i class="fas fa-globe" aria-hidden="true"></i>
                            México
                        </span>
                    @endif

                    @if ($offer->youtube_video_id)
                        <span>
                            |
                            <i class="fas fa-play-circle" aria-hidden="true"></i>
                            Video
                        </span>
                    @endif
                </div>
            @endif

            <div class="package-footer">
                <a href="{{ $url }}" class="vs-btn">Ver más</a>
            </div>
        </div>
    </div>
</div>