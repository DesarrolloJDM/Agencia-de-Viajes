@php
    $logoPath = $siteSettings?->logo_path;

    $logoUrl = $logoPath
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
        : asset('images/logo.png');

    $email = $siteSettings?->email;
    $phone = $siteSettings?->phone;
    $phoneHref = preg_replace('/[^\d+]/', '', (string) $phone);
@endphp

<footer 
    class="footer-wrapper footer-layout1" 
    data-bg-src="{{ asset('images/footer-bg.jpg') }}"
>
    <div class="widget-area">
        <div class="container">
            <div class="row g-5 justify-content-between">
                <div class="col-md-6 col-xl-3">
                    <div class="widget footer-widget">
                        <div class="vs-widget-about">
                            <div class="footer-logo">
                                <a href="{{ route('home') }}">
                                    <x-public.logo 
                                        :logo-url="$logoUrl"
                                    />
                                </a>
                            </div>
                            <p class="footer-text">
                                En Viaja Tus Sueños creemos que cada viaje comienza 
                                con una ilusión. Por eso, te ayudamos a encontrar 
                                destinos, paquetes y experiencias que se adapten a 
                                tu estilo, presupuesto y forma de viajar.
                            </p>
                            <div class="social-style1">
                                @php
                                    $socialLinks = [
                                        'Facebook'  => [$siteSettings?->facebook_url, 'facebook'],
                                        'Instagram' => [$siteSettings?->instagram_url, 'instagram'],
                                        'WhatsApp'  => [$siteSettings?->whatsapp_url, 'whatsapp'],
                                        'TikTok'    => [$siteSettings?->tiktok_url, 'tiktok'],
                                    ];
                                @endphp

                                @foreach ($socialLinks as $label => [$url, $icon])
                                    @php($url = trim((string) $url))
                                    @continue(! preg_match('~^https?://~i', $url))

                                    <a 
                                        href="{{ $url }}" 
                                        target="_blank" 
                                        rel="noopener noreferrer"
                                        aria-label="{{ $label }}"
                                    >
                                        <x-dynamic-component :component="'icons.' . $icon" />
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-2">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">
                            Sitio
                        </h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li>
                                    <a href="{{ route('home') }}"><i class="far fa-angle-right"></i> 
                                        Inicio
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('about') }}"><i class="far fa-angle-right"></i> 
                                        Nosotros
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('national') }}"><i class="far fa-angle-right"></i> 
                                        Nacional
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('international') }}"><i class="far fa-angle-right"></i> 
                                        Internacional
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('offers.index') }}"><i class="far fa-angle-right"></i> 
                                        Ofertas
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}"><i class="far fa-angle-right"></i> 
                                        Contacto
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright-wrap">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-auto">
                    <p class="copyright-text">Copyright <i class="fal fa-copyright"></i>
                        <?php echo date('Y'); ?>
                        <a href="{{ route('home') }}">
                            Viaja tus Sueños
                        </a>.
                        Desarrollada por
                        <a 
                            href="https://juarezdigimark.com"
                            target="_blank"
                        >
                            Juarezdigimark
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>

<!-- Jquery -->
<script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
<!-- Slick Slider -->
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<!-- Magnific Popup -->
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<!-- jquery Ui -->
<script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
<!-- Circle Progress -->
<script src="{{ asset('assets/js/circle-progress.min.js') }}"></script>
<!-- isotope -->
<script src="{{ asset('assets/js/imagesLoaded.js') }}"></script>
<script src="{{ asset('assets/js/isotope.js') }}"></script>
<!-- Wow.js -->
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<!-- Main Js File -->
<script src="{{ asset('assets/js/main.js') }}"></script>