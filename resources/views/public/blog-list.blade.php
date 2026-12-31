@extends('layouts.public')
    @section('seo_title', 'Guías y consejos de viaje | Viaja Tus Sueños')
    @section('seo_description', 'Encuentra guías de destinos, recomendaciones y consejos prácticos para preparar tu próximo viaje por México o el extranjero.')
@section('content')
    <x-public.breadcumb 
      title="artículos" 
    />

    <div class="vs-blog-wrapper space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-30">
                <div class="col-lg-8 order-lg-2">
                    @forelse ($posts as $post)
                        <x-public.blog-single :post="$post" />
                    @empty
                        <p>Todavía no hay artículos publicados.</p>
                    @endforelse

                    {{ $posts->onEachSide(1)->links('components.public.offers-pagination', [
                        'paginationLabel' => 'Paginación de artículos',
                    ]) }}
                </div>

                <aside class="col-lg-4 order-lg-2">
                    <div class="sidebar-area">
                        <x-public.search-blog :posts="$otherPosts" />
                        <x-public.socialmedia-blogs />
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection