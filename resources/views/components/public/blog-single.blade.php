@props(['post'])

@php
    $url = route('blog.show', $post->id);
    $excerpt = \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(strip_tags((string) ($post->excerpt ?: $post->content))),
        200,
        preserveWords: true,
    );
@endphp

<article class="vs-blog blog-single">
    <div class="blog-img">
        <a href="{{ $url }}">
            <x-public.blog-image :post="$post" variant="list" />
        </a>
    </div>

    <div class="blog-content">
        <h2 class="blog-title"><a href="{{ $url }}">{{ $post->title }}</a></h2>
        <p>{{ $excerpt }}</p>

        <div class="blog-bottom">
            <ul class="blog-meta">
                <li><i class="fas fa-calendar-alt" aria-hidden="true"></i> {{ $post->published_at->format('d/m/Y') }}</li>
                <li><i class="fal fa-user" aria-hidden="true"></i> {{ $post->author?->full_name ?? 'Viaja tus Sueños' }}</li>
            </ul>

            <a class="vs-btn has-arrow style4" href="{{ $url }}">
                Leer más <i class="fal fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>