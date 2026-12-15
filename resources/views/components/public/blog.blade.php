<div class="space-top space-extra-bottom blog-wrapper1 shape-mockup-wrap">
    <div class="shape-mockup d-none d-xl-block spin z-index-negative" data-top="-5%" data-left="-5%">
        <img src="{{ asset('images/circle1.png') }}" alt="circle">
    </div>
    <div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="5%" data-right="5%">
        <img src="{{ asset('images/dot.png') }}" alt="Dots">
    </div>
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-xxl-6 col-xl-7 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                <div class="title-area">
                    <span class="sec-subtitle">Tips para viajar mejor</span>
                    <h2 class="sec-title h1">
                        Consejos esenciales para disfrutar cada destino sin preocupaciones
                    </h2>
                </div>
            </div>
        </div>
        @foreach ($homeBlogPosts as $post) 
    @php
        $articleUrl = route('blog.show', $post->id);
        $excerpt = \Illuminate\Support\Str::limit(
            \Illuminate\Support\Str::squish(
                strip_tags((string) ($post->excerpt ?: $post->content))
            ),
            180,
            preserveWords: true,
        );
    @endphp

    <div class="blog-style4">
        <div class="blog-image">
            <x-public.blog-image :post="$post" variant="home" />

            <div class="category-tag">
                <a href="{{ route('blog') }}">
                    <i class="fas fa-tag" aria-hidden="true"></i> Blog
                </a>
            </div>
        </div>

        <div class="blog-content" data-bg-src="{{ asset('images/blog-bg.png') }}">
            <a class="blog-date" href="{{ $articleUrl }}">
                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                {{ $post->published_at->locale('es')->translatedFormat('j \d\e F \d\e Y') }}
            </a>

            <h3 class="blog-title">
                <a href="{{ $articleUrl }}">{{ $post->title }}</a>
            </h3>

            @if ($excerpt !== '')
                <p class="blog-text">{{ $excerpt }}</p>
            @endif

            <a class="vs-btn style4" href="{{ $articleUrl }}">Leer más</a>
        </div>
    </div>
@endforeach
    </div>
    <div class="container justify-content-center text-center">
        <a class="vs-btn" href="{{ route('blog.entry') }}">
            Ver Blogs
        </a>
    </div>
</div>