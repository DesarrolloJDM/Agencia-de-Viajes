@extends('layouts.public')
    @section('seo_title', 'Ofertas de viaje nacionales e internacionales | Viaja Tus Sueños')
    @section('seo_description', 'Consulta las ofertas vigentes de Viaja Tus Sueños y revisa los detalles de cada promoción antes de planear tu viaje.')
@section('content')
    <x-public.breadcumb title="ofertas" />

    <section class="space-bottom">
        <div class="outer-wrap">
            <form action="{{ route('offers.index') }}" method="GET"
                  class="filter-menu1 wow fadeInUp wow-animated"
                  aria-label="Ordenar ofertas">

                @foreach ($filters as $name => $value)
                    @if ($name !== 'orden')
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endif
                @endforeach

                <button type="submit" name="orden" value="nombre"
                        @class(['tab-button', 'active' => $order === 'nombre'])
                        aria-pressed="{{ $order === 'nombre' ? 'true' : 'false' }}">
                    <i class="fas fa-sort-alpha-up" aria-hidden="true"></i>
                    Nombre (A–Z)
                </button>

                <button type="submit" name="orden" value="fecha"
                        @class(['tab-button', 'active' => $order === 'fecha'])
                        aria-pressed="{{ $order === 'fecha' ? 'true' : 'false' }}">
                    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                    Fecha
                </button>
            </form>

            <div class="container">
                <div class="shadow-content1">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="row">
                                @forelse ($offers as $offer)
                                    <x-public.offer :offer="$offer" />
                                @empty
                                    <div class="col-12">
                                        <p>No hay ofertas vigentes con esos filtros.</p>
                                    </div>
                                @endforelse
                            </div>

                            {{ $offers->onEachSide(1)->links('components.public.offers-pagination') }}
                        </div>

                        <div class="col-lg-3">
                            <div class="sidebar-area tours-sidebar">
                                <div class="widget">
                                    <h3 class="widget_title">Buscador</h3>

                                    <form action="{{ route('offers.index') }}" method="GET"
                                          class="booking-form" id="offers-filter-form">
                                        <input type="hidden" name="orden" value="{{ $order }}">

                                        <div class="form-group">
                                            <label for="offer-scope">Alcance</label>
                                            <select class="form-select" name="alcance" id="offer-scope"
                                                    data-national="{{ $nationalScope->value }}">
                                                <option value="" @selected($scope === null)>Ambas</option>

                                                @foreach ($scopes as $option)
                                                    <option value="{{ $option->value }}" @selected($scope === $option)>
                                                        {{ $option->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div id="offer-continent-group"
                                             @class(['form-group', 'd-none' => $scope === $nationalScope])>
                                            <label for="offer-continent">Continente</label>
                                            <select class="form-select" name="continente" id="offer-continent"
                                                    @disabled($scope === $nationalScope)>
                                                <option value="">Todos los continentes</option>

                                                @foreach ($continents as $option)
                                                    <option value="{{ $option->value }}" @selected($continent === $option)>
                                                        {{ $option->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <button type="submit" class="vs-btn">Aplicar filtros</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (() => {
            const form = document.getElementById('offers-filter-form');
            const scope = document.getElementById('offer-scope');
            const continent = document.getElementById('offer-continent');
            const continentGroup = document.getElementById('offer-continent-group');

            function syncContinent() {
                const isNational = scope.value === scope.dataset.national;

                continentGroup.classList.toggle('d-none', isNational);
                continent.disabled = isNational;

                if (isNational) continent.value = '';
            }

            scope.addEventListener('change', () => {
                syncContinent();
                form.requestSubmit();
            });

            continent.addEventListener('change', () => form.requestSubmit());
            syncContinent();
        })();
    </script>
@endsection