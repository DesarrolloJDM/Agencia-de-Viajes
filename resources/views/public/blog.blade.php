@extends('layouts.public')
    @php
        $textoSeo = html_entity_decode(strip_tags((string) $post->content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $descripcionSeo = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($textoSeo), 155, '…');
    @endphp

    @section('seo_title', $post->title . ' | Viaja Tus Sueños')
    @section('seo_description', $descripcionSeo ?: 'Lee este artículo de viajes en Viaja Tus Sueños.')
    @section('og_type', 'article')
@section('content')
    <x-public.breadcumb title="Blog" />

    <div class="vs-blog-wrapper vs-blog-details space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-30">
                <div class="col-lg-8 order-lg-2">
                    <article class="vs-blog blog-single">
                        <div class="blog-img">
                            <x-public.blog-image :post="$post" />
                        </div>

                        <div class="blog-content">
                            <h1 class="blog-title">{{ $post->title }}</h1>

                            <div class="blog-meta">
                                <span><i class="far fa-calendar" aria-hidden="true"></i> {{ $post->published_at->format('d/m/Y') }}</span>
                                <span><i class="fal fa-user" aria-hidden="true"></i> {{ $post->author?->full_name ?? 'Viaja tus Sueños' }}</span>
                            </div>

                            <div class="blog-article-body">{!! $articleHtml !!}</div>

                            <nav class="post-pagination" aria-label="Navegación de artículos">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col">
                                        @if ($previousPost)
                                            <a href="{{ route('blog.show', $previousPost->id) }}"
                                               class="post-pagi-box prev" rel="prev">
                                                <x-public.blog-image :post="$previousPost" variant="neighbor" />
                                                <span class="pagi-title">Anterior</span>
                                            </a>
                                        @endif
                                    </div>

                                    <div class="col-auto">
                                        <a href="{{ route('blog') }}" class="pagi-icon"
                                           aria-label="Volver a todos los artículos">
                                            <i class="fas fa-th" aria-hidden="true"></i>
                                        </a>
                                    </div>

                                    <div class="col">
                                        @if ($nextPost)
                                            <a href="{{ route('blog.show', $nextPost->id) }}"
                                               class="post-pagi-box next" rel="next">
                                                <x-public.blog-image :post="$nextPost" variant="neighbor" />
                                                <span class="pagi-title">Siguiente</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </article>
                </div>

                <aside class="col-lg-4 order-lg-1">
                    <div class="sidebar-area">
                        <x-public.search-blog :posts="$otherPosts" />
                        <x-public.socialmedia-blogs />
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection