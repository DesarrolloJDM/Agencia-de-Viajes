@props(['post', 'variant' => 'detail'])

@php
[$width, $height] = match ($variant) {
        'home' => [1049, 803],
        'list' => [1137, 960],
        'sidebar' => [135, 120],
        'neighbor' => [80, 80],
        default => [1242, 840],
    };
    $fallback = asset('images/blog-comodin.png');
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    $path = (string) $post->featured_image_path;

    // Compatibilidad con rutas antiguas como public/blog/archivo.jpg.
    $relativePath = str_starts_with($path, 'public/') ? substr($path, 7) : $path;

    $src = $fallback;

    if ($path !== '' && $disk->exists($path)) {
        $src = $disk->url($path);
    } elseif ($relativePath !== '' && $disk->exists($relativePath)) {
        $src = $disk->url($relativePath);
    }
@endphp

<img 
    src="{{ $src }}"
    alt="{{ $post->title }}"
    class="blog-photo blog-photo--{{ $variant }}"
    width="{{ $width }}" height="{{ $height }}"
    loading="{{ $variant === 'detail' ? 'eager' : 'lazy' }}"
    data-fallback="{{ $fallback }}"
    onerror="this.onerror = null; this.src = this.dataset.fallback;"
/>