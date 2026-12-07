@extends('layouts.public')

@section('content')
<section class="space">
    <div class="container">
        <div class="row align-items-center">
            <h2 class="sec-title h1 text-center">
                Blog
            </h2>
        </div>

        <div class="container pt-5">
            <div class="row">
                @forelse($posts as $post)
                    <div class="card border-1 border-info rounded p-2 shadow-lg mb-5 d-flex flex-row ">
                        <div class="card-title px-3">
                            <img
                                src="{{ $post->featured_image_path 
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image_path) 
                                    : asset('images/paquete-3.png') }}"
                                alt="{{ $post->featured_image_alt }}"
                            />
                            {{ $post->featured_image_path }}
                        </div>
                        <div class="card-body d-flex bd-highlight flex-column">
                            <h3 class="card-title">
                                {{ $post->title }}
                            </h3>
                                
                            <p class="sec-text flex-grow-1 p-2 bd-highlight">
                                {{ $post->excerpt }}
                            </p>

                            <p class="blockquote-footer">
                                Fecha de publicación: {{ $post->published_at }}
                            </p>
                        </div>
                    </div>
                @empty
                    <h2 class="sec-title h2">
                        Sin blogs por el momento...
                    </h2>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection