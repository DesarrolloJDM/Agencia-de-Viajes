<section 
    class="space space-extra-bottom bg-light shape-mockup-wrap" 
    data-bg-src="{{ asset('images/bg.png') }}"
>
    <div 
        class="shape-mockup d-none d-xl-block spin z-index-negative" 
        data-top="-20%" 
        data-right="-8%"
    >
        <img src="{{ asset('images/circle1.png') }}" alt="circle">
    </div>
    <div 
        class="shape-mockup d-none d-xl-block z-index-negative" 
        data-bottom="13%" 
        data-left="0%"
    >  
    </div>
    @use('Illuminate\Support\Str')

    @if ($offers->isNotEmpty())
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5 col-md-8">
                    <div class="title-area">
                        <span class="sec-subtitle">Ofertas de viaje</span>
                        <h2 class="sec-title h1">Ofertas destacadas</h2>
                        <p class="sec-text">
                            Encuentra promociones para viajar por México o al extranjero.
                        </p>
                    </div>
                </div>

                @if ($offers->count() > 1)
                    <div class="col-auto">
                        <div class="sec-btns">
                            <button type="button" class="icon-btn"
                                    data-slick-prev=".destinationSlide"
                                    aria-label="Oferta anterior">
                                <i class="fas fa-chevron-left" aria-hidden="true"></i>
                            </button>

                            <button type="button" class="icon-btn"
                                    data-slick-next=".destinationSlide"
                                    aria-label="Siguiente oferta">
                                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row destinationSlide vs-carousel"
                data-slide-show="3"
                data-arrows="false"
                data-lg-slide-show="2"
                data-md-slide-show="2"
                data-sm-slide-show="1"
            >

                @foreach ($offers as $offer)
                    @php
                        $offerUrl = route('offers.show', $offer->id);
                        $excerpt = Str::limit(
                            Str::squish(strip_tags((string) $offer->description)),
                            110,
                            '...',
                            preserveWords: true,
                        );
                    @endphp

                    <div class="col-xl-4">
                        <div class="destination-style1">
                            <a href="{{ $offerUrl }}">
                                <img src="{{ route('offers.image', $offer->id) }}"
                                    alt="{{ $offer->title }}"
                                    loading="lazy">
                            </a>

                            <span class="destination-price">
                                {{ $offer->scope->label() }}
                            </span>

                            <div class="destination-info">
                                <h4 class="destination-name">
                                    <a href="{{ $offerUrl }}">{{ $offer->title }}</a>
                                </h4>

                                @if ($excerpt !== '')
                                    <p class="destination-text">{{ $excerpt }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>