@extends('layouts.admin') 

@section('main')
  <main class="app-main">
    <x-admin.title title="Reseñas" />
        
    {{-- Inicio App Content--> --}}
    <div class="app-content">
        {{-- Inicio Contenedor --}}
        <div class="container-fluid">
            {{-- Widget Inicio --}}
            <div class="row">
                <div class="list-group list-group-horizontal" id="list-tab" role="tablist">

                    <div class="col-lx-3 col-sm-6 col-md-3">
                        <a id="reviews-pending-list" data-bs-toggle="list" href="#pending" role="tab" aria-controls="pending-reviews">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-warning shadow-sm">
                                    <i class="bi bi-clock"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">
                                        Reseñas Pendientes
                                    </span>
                                    <span class="info-box-number">
                                        {{ $totalPendingReviews }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
            
                    <div class="col-lx-3 col-sm-6 col-md-3">
                        {{-- class="list-group-item list-group-item-action" --}}
                        <a id="reviews-accepted-list" data-bs-toggle="list" href="#accepted" role="tab" aria-controls="accepted-reviews">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-success shadow-sm">
                                    <i class="bi bi-check-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">
                                        Reseñas Aprobadas
                                    </span>
                                    <span class="info-box-number">
                                        {{ $totalAcceptedReviews }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lx-3 col-sm-6 col-md-3">
                        <a id="reviews-rejected-list" data-bs-toggle="list" href="#rejected" role="tab" aria-controls="rejected-reviews">
                            <div class="info-box">
                                <span class="info-box-icon text-bg-danger shadow-sm">
                                    <i class="bi bi-x-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">
                                        Reseñas Rechazadas
                                    </span>
                                    <span class="info-box-number">
                                        {{ $totalRejectedReviews }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lx-3 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon text-bg-primary shadow-sm">
                                <i class="bi bi-bar-chart"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">
                                    Reseñas Totales
                                </span>
                                <span class="info-box-number">
                                    {{ $totalReviews }}
                                </span>
                            </div>
                        </div>    
                    </div>

                </div>
            </div>
            {{-- Widget Fin --}}

            {{-- <div class="row g-4"> --}}
                {{-- @yield('admin-reviews') --}}
                {{-- @if($totalPendingReviews)
                    @foreach($PendingReviews as $PendingReview)
                        <x-admin.review :review="$PendingReview" />
                    @endforeach
                @else
                    <h2 class="sec-title h2">
                        Sin reseñas pendientes...
                    </h2>
                @endif --}}
            {{-- </div> --}}

            <div class="row g-4 tab-content" id="nav-tabContent"">
                {{-- Pending Reviews 1st to show --}}
                <div class="tab-pane fade show active align-items-center" id="pending" role="tabpanel" aria-labelledby="reviews-pending-list">
                    @if($totalPendingReviews === 0)
                        <h2 class="sec-title h2">
                            No hay reseñas pendientes aún...
                        </h2>
                    @else
                        @foreach($PendingReviews as $PendingReview)
                            <x-admin.review-pending :review="$PendingReview" />
                        @endforeach
                    @endif
                </div>

                {{-- Accepted Reviews --}}
                <div class="tab-pane fade align-items-center" id="accepted" role="tabpanel" aria-labelledby="reviews-accepted-list">
                    @if($totalAcceptedReviews === 0)
                        <h2 class="sec-title h2">
                            No hay reseñas acceptadas aún...
                        </h2>
                    @else
                        @foreach($AcceptedReviews as $AcceptedReview)
                            <x-admin.review-accepted :review="$AcceptedReview" />
                        @endforeach
                    @endif
                </div>

                {{-- Rejected Reviews --}}
                <div class="tab-pane fade align-items-center" id="rejected" role="tabpanel" aria-labelledby="reviews-rejected-list">
                    @if($totalRejectedReviews === 0)
                        <h2 class="sec-title h2">
                            No hay reseñas rechazadas aún...
                        </h2>
                    @else
                        @foreach($RejectedReviews as $RejectedReview)
                            <x-admin.review-rejected :review="$RejectedReview" />
                        @endforeach
                    @endif
                </div>
                {{-- Total Reviews may not be implemented--}}
                {{-- <div class="tab-pane fade" id="total" role="tabpanel">

                </div> --}}
            </div>

      </div>
      {{-- Fin Contenedor --}}
    </div>
    {{-- Fin App Content --}}
  </main>    
@endsection