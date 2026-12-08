@php
    $socialLinks = [
        'Facebook' => [$siteSettings?->facebook_url, 'facebook'],
        'Instagram' => [$siteSettings?->instagram_url, 'instagram'],
        'WhatsApp' => [$siteSettings?->whatsapp_url, 'whatsapp'],
        'TikTok' => [$siteSettings?->tiktok_url, 'tiktok'],
    ];
@endphp

<div class="widget widget-social">
    <h3 class="widget_title">Síguenos</h3>
    <div class="social-style widget_social_style">
        @foreach ($socialLinks as $label => [$url, $icon])
            @php($url = trim((string) $url))
            @continue(! preg_match('~^https?://~i', $url))

            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
               aria-label="{{ $label }}">
                <x-dynamic-component :component="'icons.' . $icon" />
            </a>
        @endforeach
    </div>
</div>