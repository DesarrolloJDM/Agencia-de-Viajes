@php
    $logoPath = $siteSettings?->logo_path;

    $logoUrl = $logoPath
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
        : asset('images/logo.png');

    $email = $siteSettings?->email;
    $phone = $siteSettings?->phone;
    $phone_secondary = $siteSettings?->phone_secondary;
    $phoneHref = preg_replace('/[^\d+]/', '', (string) $phone);
    $phoneHref_secondary = preg_replace('/[^\d+]/', '', (string) $phone_secondary);
@endphp

<div class="vs-menu-wrapper">
    <div class="vs-menu-area text-center">
        <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
           <x-public.logo 
                :logo-url="$logoUrl"
           />
        </div>
        <div class="vs-mobile-menu">
            <x-public.menu-header />    
        </div>
    </div>
</div>

<header class="vs-header header-layout1">
    <div class="container">
        <div class="header-top">
            <div class="row justify-content-between align-items-center">
                <div class="col d-none d-lg-block">
                    <ul class="header-contact">
                        @if (filled($email))
                            <li>
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                <a href="mailto:{{ $email }}">{{ $email }}</a>
                            </li>
                        @endif

                        @if (filled($phoneHref))
                            <li>
                                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                            </li>
                        @endif

                        @if (filled($phoneHref_secondary))
                            <li>
                                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                <a href="tel:{{ $phoneHref_secondary }}">{{ $phone_secondary }}</a>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="col-auto">
                    <div class="header-social">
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
    </div>
    <div class="sticky-wrapper">
        <div class="sticky-active">
            <div class="container position-relative z-index-common">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="vs-logo">
                            <x-public.logo 
                                :logo-url="$logoUrl"
                            />
                        </div>
                    </div>
                    <div class="col text-end text-xl-center">
                        <nav class="main-menu  menu-style1 d-none d-lg-block">
                            <x-public.menu-header />
                        </nav>
                        <button class="vs-menu-toggle d-inline-block d-lg-none"><i class="fal fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>