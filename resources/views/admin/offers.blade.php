@extends('layouts.admin')

@section('main')
<main class="app-main">
    <x-admin.title 
        title="Ofertas" 
    />
        
    {{-- Inicio App Content--> --}}
    <div class="app-content">
        {{-- Inicio Contenedor --}}
        <div class="container-fluid">
            <x-admin.alerta />
            {{-- Inicio Widget --}}
            <div class="row">
                <div class="col-12">
                    {{-- Inicio Tabla --}}
                    <div class="card mb-4">
                        {{-- Inicio Tabla Header --}}
                        <div class="card-header">
                            <div class="row g-2 align-items-center">
                                <div class="col-12 col-md-4">
                                    <h3 class="card-title">
                                        Ofertas registradas
                                    </h3>
                                </div>
                                <div class="col-12 col-md-8">
                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                        <a
                                            href="{{ route('admin.ofertas.create') }}" 
                                            class="btn btn-sm btn-primary"
                                        >
                                            <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i>
                                            Añadir oferta
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Fin Tabla Header --}}

                        {{-- Inicio Tabla Body --}}
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Vista previa</th>
                                            <th>Título</th>
                                            <th>Tipo</th>
                                            <th>Alcance</th>
                                            <th>Válida hasta</th>
                                            <th>Estado</th>
                                            <th>Creado por</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($offers as $offer)
                                            @php
                                                $published = $offer->status === \App\Enums\OfferStatus::Published;
                                                $expired = $published && $offer->isExpired();
                                                $expiringSoon = $offer->isExpiringSoon();
                                                $videoEmbedUrl = $offer->youtubeEmbedUrl();
                                            @endphp

                                            <tr>
                                                <td>
                                                    @if ($offer->image_path)
                                                        <button type="button"
                                                                class="btn btn-link p-0 border-0"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modal-offer-preview"
                                                                data-preview-type="image"
                                                                data-preview-title="{{ $offer->title }}"
                                                                data-preview-src="{{ route('admin.ofertas.image', $offer) }}"
                                                                aria-label="Ampliar imagen de {{ $offer->title }}">
                                                            <img src="{{ route('admin.ofertas.image', $offer) }}"
                                                                alt="" width="52" height="64" loading="lazy"
                                                                class="rounded" style="object-fit: contain;">
                                                        </button>
                                                    @elseif ($videoEmbedUrl)
                                                        <button type="button"
                                                                class="btn btn-link btn-sm p-0"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modal-offer-preview"
                                                                data-preview-type="video"
                                                                data-preview-title="{{ $offer->title }}"
                                                                data-preview-src="{{ $videoEmbedUrl }}">
                                                            Ver video
                                                        </button>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $offer->title }}
                                                </td>
                                                <td>
                                                    {{ $offer->media_type->label() }}
                                                </td>
                                                <td>
                                                    {{ $offer->scope->label() }}
                                                    @if ($offer->continent)
                                                        - {{ $offer->continent->label() }}
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $offer->expires_on->format('d/m/Y') }}
                                                </td>
                                                <td>
                                                    <span @class([
                                                        'badge',
                                                        'text-bg-danger' => $expired,
                                                        'text-bg-warning' => $expiringSoon,
                                                        'text-bg-success' => $published && ! $expired && ! $expiringSoon,
                                                        'text-bg-secondary' => ! $published,
                                                    ])>
                                                        {{ $expired ? 'Vencida' : ($expiringSoon ? 'Por vencer' : $offer->status->label()) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $offer->creator?->full_name ?? $offer->creator?->name ?? '—' }}
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('admin.ofertas.edit', $offer) }}"
                                                        class="btn btn-outline-secondary"
                                                        aria-label="Editar {{ $offer->title }}">
                                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                                        </a>

                                                        <button type="button" class="btn btn-outline-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modal-delete-offer-{{ $offer->id }}"
                                                                aria-label="Eliminar {{ $offer->title }}">
                                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    No hay ofertas en esta página.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        {{-- Fin Tabla Body --}}

                        {{-- Inicio Filtros  --}}
                        <nav 
                            class="d-flex flex-wrap gap-2 px-3 py-2 border-bottom" 
                            aria-label="Filtrar ofertas por estado"
                        >
                            @foreach ($filtros as $clave => $etiqueta)
                                <a href="{{ route('admin.ofertas.index', $clave === 'todas' ? [] : ['estado' => $clave]) }}"
                                    @class([
                                        'btn btn-sm',
                                        'btn-primary' => $filtro === $clave,
                                        'btn-outline-secondary' => $filtro !== $clave,
                                    ])
                                    @if ($filtro === $clave) aria-current="page" @endif>
                                        {{ $etiqueta }}
                                </a>
                            @endforeach
                        </nav>

                        {{-- Inicio Tabla Footer --}}
                        <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="small text-body-secondary">
                                @if ($offers->count() > 0)
                                    Mostrando del {{ $offers->firstItem() }}
                                    al {{ $offers->lastItem() }}
                                    de {{ $offers->total() }} 
                                    @if ($offers->count() === 1)
                                        oferta
                                    @else
                                        ofertas
                                    @endif
                                @else
                                    No hay ofertas en esta página.
                                @endif
                            </div>
                            {{ $offers->onEachSide(1)->links('components.admin.pagination') }}
                        </div>
                        {{-- FIn Tabla Footer --}}
                    </div>
                    {{-- Fin Tabla --}}
                </div>
            </div>
            {{-- Fin Widget --}}

            @foreach ($offers as $offer)
                <x-admin.delete-modal
                    title="Oferta"
                    :modal-id="'modal-delete-offer-' . $offer->id"
                    :item-name="$offer->title"
                    :delete-action="route('admin.ofertas.destroy', $offer)"
                />
            @endforeach

            {{-- Incio Modal Vista Previa --}}
            <div 
                class="modal fade" 
                id="modal-offer-preview" 
                tabindex="-1"
                aria-labelledby="offer-preview-title" 
                aria-hidden="true"
            >
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 
                                class="modal-title" 
                                id="offer-preview-title"
                            >
                                Vista previa
                            </h5>
                            <button 
                                type="button" 
                                class="btn-close"
                                data-bs-dismiss="modal" 
                                aria-label="Cerrar"
                            ></button>
                        </div>
                        <div class="modal-body">
                            <div data-preview-image class="d-none">
                                <img 
                                    class="img-fluid d-block mx-auto rounded" 
                                    alt=""
                                    style="max-height: 75vh; object-fit: contain;"
                                />
                            </div>
                            <div 
                                data-preview-video class="ratio ratio-16x9 d-none"
                                style="min-height: 200px;"
                            >
                                <iframe 
                                    title="Video de la oferta"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Fin Modal Vista Previa --}}
       
        </div>
        {{-- Fin Contenedor --}}
    </div>
    {{-- Fin App Content --}}
</main>  

<script>
    (() => {
        const modal = document.getElementById('modal-offer-preview');
        const title = modal.querySelector('.modal-title');
        const imageBox = modal.querySelector('[data-preview-image]');
        const videoBox = modal.querySelector('[data-preview-video]');
        const image = imageBox.querySelector('img');
        const video = videoBox.querySelector('iframe');

        modal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const { previewType, previewTitle, previewSrc } = trigger.dataset;
            const isVideo = previewType === 'video';

            title.textContent = previewTitle;
            imageBox.classList.toggle('d-none', isVideo);
            videoBox.classList.toggle('d-none', !isVideo);

            if (isVideo) {
                video.title = `Video de la oferta: ${previewTitle}`;
                video.src = previewSrc;
            } else {
                image.alt = previewTitle;
                image.src = previewSrc;
            }
        });

        modal.addEventListener('hidden.bs.modal', () => {
            image.removeAttribute('src');
            video.removeAttribute('src');
        });
    })();
</script>
@endsection