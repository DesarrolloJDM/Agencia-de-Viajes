@props([
    'logoUrl'
])

<a 
    href="{{ route('home') }}"
>
    <img 
        src="{{ $logoUrl }}" 
        alt="Viaja tus Sueños" 
    />
</a>