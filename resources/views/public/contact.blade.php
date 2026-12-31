@extends('layouts.public')
    @section('seo_title', 'Contacto y asesoría de viajes | Viaja Tus Sueños')
    @section('seo_description', 'Comunícate con Viaja Tus Sueños para cotizar un viaje, resolver dudas sobre un paquete o recibir asesoría para tus vacaciones.')
@section('content')
    @php
        $street = trim(($siteSettings?->street ?? '') . ' ' . ($siteSettings?->street_number ?? ''));
        $postalCode = $siteSettings?->postal_code;

        $address = collect([
            $street,
            $siteSettings?->city,
            $siteSettings?->state,
            filled($postalCode) ? 'C.P. ' . $postalCode : null,
        ])->filter(fn ($part) => filled($part))->implode(', ');

        $phone = trim((string) $siteSettings?->phone);
        $phoneDigits = preg_replace('/\D/', '', $phone);
        $phoneHref = (str_starts_with($phone, '+') ? '+' : '') . $phoneDigits;

        $phone_secondary = trim((string) $siteSettings?->phone_secondary);
        $phoneDigits_secondary = preg_replace('/\D/', '', $phone_secondary);
        $phoneHref_secondary = (str_starts_with($phone_secondary, '+') ? '+' : '') . $phoneDigits_secondary;

        $email = trim((string) $siteSettings?->email);
        $whatsappUrl = trim((string) $siteSettings?->whatsapp_url);
        $whatsappUrl_secondary = trim((string) $siteSettings?->whatsapp_url_secondary);
        $mapsUrl = trim((string) $siteSettings?->google_maps_url);

        $isWebUrl = fn ($url) => filter_var($url, FILTER_VALIDATE_URL) !== false
            && preg_match('~\Ahttps?://~i', $url);

        $hasWhatsApp = $isWebUrl($whatsappUrl);
        $hasWhatsApp_secondary = $isWebUrl($whatsappUrl_secondary);
        $hasMap = $isWebUrl($mapsUrl);
        $canEmbedMap = $hasMap && str_starts_with($mapsUrl, 'https://www.google.com/maps/embed?');
    @endphp

    <x-public.breadcumb title="contacto" />

    <section class="space contact-box_wrapper">
        <div class="outer-wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-box">
                            <div class="contact-box_icon">
                                <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-box__title h5">Dirección</h3>
                            <p class="contact-box__text">
                                {{ $address !== '' ? $address : 'Dirección no disponible.' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="contact-box">
                            <div class="contact-box_icon">
                                <i class="fas fa-address-card" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-box__title h5">Contacto</h3>

                            @if ($phoneDigits !== '' || $email !== '' || $hasWhatsApp)
                                <ul class="contact-box_list">
                                    @if ($phoneDigits !== '')
                                        <li>Teléfono Principal: <a href="tel:{{ $phoneHref }}">{{ $phone }}</a></li>
                                    @endif

                                    @if ($phoneDigits_secondary !== '')
                                        <li>Teléfono: <a href="tel:{{ $phoneHref_secondary }}">{{ $phone_secondary }}</a></li>
                                    @endif

                                    @if ($email !== '')
                                        <li>Correo: <a href="mailto:{{ $email }}">{{ $email }}</a></li>
                                    @endif

                                    @if ($hasWhatsApp)
                                        <li>
                                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                                WhatsApp Principal
                                            </a>
                                        </li>
                                    @endif

                                    @if ($hasWhatsApp)
                                        <li>
                                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                                WhatsApp
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            @else
                                <p class="contact-box__text">Datos de contacto no disponibles.</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="contact-box">
                            <div class="contact-box_icon">
                                <i class="fas fa-clock" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-box__title h5">Horario</h3>
                            <ul class="contact-box_list">
                                <li>Lunes a sábado: 11:00 a.m. – 7:00 p.m.</li>
                                <li>Domingo: Cerrado</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($hasMap)
        <section class="space bg-light">
            <div class="container">
                <div class="title-area text-center">
                    <h2 class="sec-title h1">Nuestra ubicación</h2>
                </div>

                @if ($canEmbedMap)
                    <iframe
                        src="{{ $mapsUrl }}"
                        title="Ubicación de Viaja tus Sueños en Google Maps"
                        height="450"
                        style="display: block; width: 100%; border: 0;"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="text-center">
                        <a href="{{ $mapsUrl }}" class="vs-btn"
                           target="_blank" rel="noopener noreferrer">
                            Ver en Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </section>
    @endif
@endsection