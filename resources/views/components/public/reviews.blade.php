@extends('layouts.public')
    @section('seo_title', 'Reseñas de viajeros | Viaja Tus Sueños')
    @section('seo_description', 'Lee las opiniones de quienes han viajado con Viaja Tus Sueños y conoce su experiencia con nuestro servicio.')
@section('content')
<section class="space">
    <div class="container">
        <div class="row align-items-center">
            <h2 class="sec-title h1 text-center">
                Reseñas de nuestros clientes
            </h2>
            
            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                @guest
                    <button
                        type="button"
                        class="btn btn-sm vs-btn style4"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-add-review"
                    >
                        <i class="bi bi-person-plus-fill me-1" aria-hidden="true"> </i>
                        Dejanos una reseña
                    </button>
                @endguest
            </div>

            <div class="container pt-5">
                <div class="row">
                    @forelse ($reviews as $review)
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="package-style1 shadow-lg">
                            <div class="package-img">
                                <img
                                    src="{{ $review->image_path 
                                            ? \Illuminate\Support\Facades\Storage::disk('public')->url($review->image_path) 
                                            : asset('images/paquete-3.png') }}"
                                    alt="Review Image"
                                    class="img-size-256"
                                />
                            </div>
                            <div class="card border-0 p-2">
                                <div class="card-title d-flex">
                                    <div class="ps-2">
                                        <h3 class="package-title">{{ $review->username }}</h3>
                                        <span class="package-review">Nivel de Satisfacción: {{ $review->rate }} <i class="fas fa-star"></i></span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <span class="sec-text">
                                        {{ $review->comment }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                         <h2 class="sec-title h2">
                            No hay reseñas aún...
                        </h2>
                    @endforelse
                </div>
            </div>
        </div>
</section>
<x-public.addreview-modal />
@endsection