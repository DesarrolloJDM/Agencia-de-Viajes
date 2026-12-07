@extends('layouts.admin')

@section('main')
    @php
        $editing = $offer->exists;

        $value = function (string $field, ?string $default = null): string {
            $input = old($field, $default);

            return is_string($input) ? $input : '';
        };
    @endphp

    <main class="app-main">
        <x-admin.title :title="$editing ? 'Editar oferta' : 'Nueva oferta'" />

        <div class="app-content">
            <div class="container-fluid">
                <div class="card mb-4">
                    <form
                        id="offer-form"
                        method="POST"
                        enctype="multipart/form-data"
                        action="{{ $editing
                            ? route('admin.ofertas.update', $offer)
                            : route('admin.ofertas.store') }}"
                    >
                        @csrf

                        @if ($editing)
                            @method('PATCH')
                        @endif

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="title" class="form-label">Título</label>
                                    <input id="title" name="title" class="form-control"
                                           value="{{ $value('title', $offer->title) }}"
                                           maxlength="150" required>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Descripción breve</label>
                                    <textarea id="description" name="description" class="form-control"
                                              rows="3" maxlength="350" required>{{ $value('description', $offer->description) }}</textarea>
                                    <div class="form-text">Máximo 350 caracteres.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="media_type" class="form-label">Tipo de contenido</label>
                                    <select id="media_type" name="media_type" class="form-select" required>
                                        @foreach (\App\Enums\OfferMediaType::cases() as $type)
                                            <option value="{{ $type->value }}"
                                                @selected($value('media_type', $offer->media_type?->value ?? 'image') === $type->value)>
                                                {{ $type->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="scope" class="form-label">Alcance</label>
                                    <select id="scope" name="scope" class="form-select" required>
                                        @foreach (\App\Enums\OfferScope::cases() as $scope)
                                            <option value="{{ $scope->value }}"
                                                @selected($value('scope', $offer->scope?->value ?? 'domestic') === $scope->value)>
                                                {{ $scope->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6" id="continent-group">
                                    <label for="continent" class="form-label">Continente</label>
                                    <select id="continent" name="continent" class="form-select">
                                        <option value="">Selecciona un continente</option>

                                        @foreach (\App\Enums\OfferContinent::cases() as $continent)
                                            <option value="{{ $continent->value }}"
                                                @selected($value('continent', $offer->continent?->value) === $continent->value)>
                                                {{ $continent->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12" id="image-group">
                                    <label for="image" class="form-label">
                                        Imagen del anuncio (Recomendado: 1200x1600px)
                                    </label>
                                    <input type="file" id="image" name="image" class="form-control"
                                           accept="image/jpeg,image/png,image/webp">

                                    <div class="form-text">
                                        JPG, PNG o WebP de hasta 5 MB.
                                        @if ($offer->image_path)
                                            Déjalo vacío para conservar la imagen actual.
                                        @endif
                                    </div>

                                    <img id="offer-image-preview" alt="Vista previa del anuncio"
                                         class="img-fluid rounded mt-2"
                                         style="max-height: 360px; object-fit: contain;"
                                         @if ($offer->image_path)
                                             src="{{ route('admin.ofertas.image', $offer) }}"
                                         @else
                                             hidden
                                         @endif>
                                </div>

                                <div class="col-12" id="youtube-group">
                                    <label for="youtube_url" class="form-label">Enlace de YouTube</label>
                                    <input type="url" id="youtube_url" name="youtube_url"
                                           class="form-control" maxlength="2048"
                                           value="{{ $value('youtube_url', $offer->youtubeUrl()) }}"
                                           placeholder="Pega el enlace del video">
                                </div>

                                <div class="col-md-6">
                                    <label for="expires_on" class="form-label">Válida para reservar hasta</label>
                                    <input type="date" id="expires_on" name="expires_on"
                                           class="form-control" required
                                           value="{{ $value('expires_on', $offer->expires_on?->toDateString()) }}">
                                    <div class="form-text">La oferta sigue vigente durante ese día.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Publicación</label>
                                    <select id="status" name="status" class="form-select" required>
                                        @foreach (\App\Enums\OfferStatus::cases() as $status)
                                            <option value="{{ $status->value }}"
                                                @selected($value('status', $offer->status?->value ?? 'draft') === $status->value)>
                                                {{ $status->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.ofertas.index') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                {{ $editing ? 'Guardar cambios' : 'Crear oferta' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('offer-form');
            const media = form.querySelector('#media_type');
            const scope = form.querySelector('#scope');
            const image = form.querySelector('#image');
            const preview = form.querySelector('#offer-image-preview');
            const savedImage = preview.getAttribute('src');
            let previewUrl = null;

            function showGroup(id, visible) {
                const group = form.querySelector('#' + id);
                group.hidden = !visible;
                group.querySelector('input, select').disabled = !visible;
            }

            function syncFields() {
                showGroup('image-group', media.value === 'image');
                showGroup('youtube-group', media.value === 'youtube');
                showGroup('continent-group', scope.value === 'international');
            }

            image.addEventListener('change', () => {
                if (previewUrl) URL.revokeObjectURL(previewUrl);

                previewUrl = image.files[0] ? URL.createObjectURL(image.files[0]) : null;
                const src = previewUrl || savedImage;

                if (src) preview.setAttribute('src', src);
                else preview.removeAttribute('src');

                preview.hidden = !src;
            });

            media.addEventListener('change', syncFields);
            scope.addEventListener('change', syncFields);
            syncFields();
        })();
    </script>
@endpush