<section class="space bg-light shape-mockup-wrap" data-bg-src="{{ asset('images/bg.png') }}">
    <div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="20%" data-left="5%">
        <img src="{{ asset('images/dot.png') }}" alt="Dots">
    </div>
    <div class="shape-mockup d-none d-xl-block spin z-index-negative" data-bottom="-5%" data-right="-5%">
        <img src="{{ asset('images/circle1.png') }}" alt="Circle">
    </div>
    <div 
        class="shape-mockup d-none d-xl-block ripple-animation z-index-negative" 
        data-top="10%" 
        data-left="10%"
    >
        <img src="{{ asset('images/plane.png') }}" alt="plane">
    </div>
    <div class="container ">
        <div class="row justify-content-center text-center">
            <div class="col-xl-6 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                <div class="title-area">
                    <span class="sec-subtitle">Las reseñas</span>
                    <h2 class="sec-title h1">Nos respaldan</h2>
                    <p class="sec-text">
                        La opinión de nuestros clientes sobre Viaja tus Sueños!
                    </p>
                </div>
            </div>
        </div>
        <div 
            class="row vs-carousel" 
            data-slide-show="4" 
            data-arrows="false" 
            data-lg-slide-show="3" 
            data-md-slide-show="2"
            data-sm-slide-show="1"
        >
            <!-- Paquete 1 Inicio -->
            {{-- @forelse($reviews as $review) --}}
            @foreach ($reviews as $review)
                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="package-style1">
                        <div class="package-img">
                            {{-- <img class="w-100" src="{{ asset('images/paquete-1.png') }}" alt="Package Image"> --}}
                            <img
                                src="{{ $review->image_path 
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($review->image_path) 
                                    : asset('images/paquete-3.png') }}"
                                alt="Review Image"
                                class="img-size-128"
                            />
                        </div>
                        <div class="package-content">
                            <h3 class="package-title">
                                <p>
                                    {{ $review->username }}
                                </p>
                            </h3>
                            <div class="package-review">
                                <p>
                                    Recomendación:
                                    {{ $review->rate }}
                                    <i class="fas fa-star"></i>
                                </p>
                            </div>
                            <p class="package-text">
                                {{ $review->comment }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
            <!-- Paquete 1 Fin -->
        </div>
        <div class="text-center pt-lg-2">
            <a href="{{ route('review') }}" class="vs-btn">
                Ver más reseñas
            </a>
        </div>
    </div>
</section>