@extends('layouts.public')
    @section('seo_title', 'Viajes y paquetes internacionales | Viaja Tus Sueños')
    @section('seo_description', 'Explora opciones de viaje al extranjero y encuentra paquetes para tus próximas vacaciones.')
@section('content')
    <x-public.breadcumb title="internacionales" />

    @php
        $megaTravelDestinations = [
            1 => 'Europa',
            2 => 'Medio Oriente',
            3 => 'Canadá',
            4 => 'Asia',
            5 => 'África',
            6 => 'Pacífico',
            7 => 'Sudamérica',
            8 => 'Estados Unidos',
            9 => 'Centroamérica',
            10 => 'Cuba y el Caribe',
            11 => 'Nacionales',
            12 => 'Eventos especiales',
            13 => 'Cruceros',
        ];
    @endphp

    <div class="container py-5">
        <section class="mb-5" aria-labelledby="mega-travel-heading">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 id="mega-travel-heading" class="h3 mb-0">Explora viajes internacionales</h2>

                <a href="#nefertari-travel">Ver más opciones de viaje ↓</a>
            </div>

            <div class="row mb-4">
                <div class="col-12 col-md-7 col-lg-5">
                    <label for="mega-travel-destination" class="form-label">
                        ¿Qué destino te interesa?
                    </label>

                    <select id="mega-travel-destination"
                            class="form-select"
                            aria-controls="mega-travel-frame">
                        <option value="">Promociones vigentes</option>

                        @foreach ($megaTravelDestinations as $id => $destination)
                            <option value="{{ $id }}">{{ $destination }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <iframe
                id="mega-travel-frame"
                src="https://www.megatravel.com.mx/tools/vi.php?txtColor=333333&amp;aColor=37d4d9&amp;ahColor=FF6600&amp;thBG=28B1DF&amp;thTxColor=333333&amp;ff=9"
                title="Mega Travel: Promociones vigentes"
                style="display: block; width: 100%; height: 1200px; border: 0;"
            ></iframe>
        </section>

        <section id="nefertari-travel" class="pt-4 border-top"
                 aria-labelledby="nefertari-travel-heading">
            <h2 id="nefertari-travel-heading" class="h3 mb-3">Otras opciones</h2>

            <iframe
                src="https://iframe.nefertaritravel.com.mx/"
                title="Catálogo de Nefertari Travel"
                style="display: block; width: 100%; height: 900px; border: 0;"
                loading="lazy"
            ></iframe>
        </section>
    </div>

    <script>
        (() => {
            const select = document.getElementById('mega-travel-destination');
            const frame = document.getElementById('mega-travel-frame');
            const baseUrl = frame.src;

            function updateDestination() {
                const url = new URL(baseUrl);

                if (select.value !== '') {
                    url.searchParams.set('Dest', select.value);
                }

                frame.title = `Mega Travel: ${select.selectedOptions[0].textContent.trim()}`;

                if (frame.src !== url.href) {
                    frame.src = url.href;
                }
            }

            select.addEventListener('change', updateDestination);
            updateDestination();
        })();
    </script>
@endsection