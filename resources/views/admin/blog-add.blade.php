@extends('layouts.admin')

@section('main')
<main class="app-main">
 
@php($editing = isset($post)) 
<x-admin.title 
    :title="$editing ? 'Editar Artículo' : 'Crear Artículo'" 
/>

{{-- App Content Inicio --}}
<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    @if ($editing)
                        Editando
                    @elseif (!$editing)
                        Creando
                    @endif
                </h3>
            </div>
            <div class="card-body">
                {{-- Formulario Inicio --}}
                <form 
                    method="POST"
                    action="{{ $editing ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
                    enctype="multipart/form-data"
                    class="row g-3"
                >
                    @csrf
                    @if($editing)
                        @method('PATCH')
                    @endif
                    <div class="col-12">
                        <label for="title" class="form-label">
                            Título
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $post->title ?? '') }}"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="Ej. 10 lugares que debes visitar en Italia"
                        />

                        <x-admin.alerta-input name="title" />
                    </div>

                    <div class="col-12">
                        <label for="excerpt" class="form-label">
                            Extracto
                        </label>

                        <textarea
                            id="excerpt"
                            name="excerpt"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            rows="3"
                            maxlength="500"
                            placeholder="Resumen corto del artículo..."
                        >
                            {{ old('excerpt', $post->excerpt ?? '') }}
                        </textarea>

                        <x-admin.alerta-input name="excerpt" />
                    </div>

                    <div class="col-12">
                        <label for="content" class="form-label">
                            Contenido
                        </label>

                        <textarea
                            id="content"
                            name="content"
                        >
                            {{ old('content', $post->content ?? '') }}
                        </textarea>

                        <x-admin.alerta-input name="content" />
                    </div>

                    <div class="col-md-6">
                        <label
                            for="featured_image"
                            class="form-label"
                        >
                            Imagen destacada
                        </label>

                        <input
                            type="file"
                            id="featured_image"
                            name="featured_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('featured_image') is-invalid @enderror"
                        >

                        <x-admin.alerta-input name="featured_image" />
                    </div>

                    <div class="col-md-6">
                        <label
                            for="featured_image_alt"
                            class="form-label"
                        >
                            Texto alternativo de la imagen
                        </label>

                        <input
                            type="text"
                            id="featured_image_alt"
                            name="featured_image_alt"
                            value="{{ old('featured_image_alt', $post->featured_image_alt ?? '') }}"
                            class="form-control @error('featured_image_alt') is-invalid @enderror"
                            placeholder="Ej. Vista panorámica de Roma"
                        >

                        <x-admin.alerta-input name="featured_image_alt" />
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label">
                            Estado
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >
                            <option
                                value="draft"
                                @selected(old('status', $post->status ?? 'draft') === 'draft')
                            >
                                Borrador
                            </option>

                            <option
                                value="published"
                                @selected(old('status', $post->status ?? 'draft') === 'published')
                            >
                                Publicado
                            </option>
                        </select>

                        <x-admin.alerta-input name="status" />
                    </div>

                    <div class="col-md-6">
                        <label for="seo_title" class="form-label">
                            Título SEO
                        </label>

                        <input
                            type="text"
                            id="seo_title"
                            name="seo_title"
                            maxlength="60"
                            value="{{ old('seo_title', $post->seo_title ?? '') }}"
                            class="form-control @error('seo_title') is-invalid @enderror"
                        >

                        <x-admin.alerta-input name="seo_title" />
                    </div>

                    <div class="col-md-6">
                        <label
                            for="seo_description"
                            class="form-label"
                        >
                            Descripción SEO
                        </label>

                        <textarea
                            id="seo_description"
                            name="seo_description"
                            maxlength="160"
                            rows="3"
                            class="form-control @error('seo_description') is-invalid @enderror"
                        >
                            {{ old('seo_description', $post->seo_description ?? '') }}
                        </textarea>

                        <x-admin.alerta-input name="seo_description" />
                    </div>

                    
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a
                            href="{{ route('admin.blog.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            {{ $editing ? 'Guardar cambios' : 'Crear artículo' }}
                        </button>
                    </div>
                </form>
                {{-- Formulario Fin  --}}
            </div>
            <div class="card-footer d-flex gap-2">
                <a 
                    href="{{ route('admin.blog.index') }}"
                    class="btn btn-outline-danger ms-auto"
                >
                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</div>
{{-- App Content Fin --}}

</main>

@push('scripts')
<script
    src="https://cdn.tiny.cloud/1/{{ config('services.tinymce.api_key') }}/tinymce/8/tinymce.min.js"
    referrerpolicy="origin"
    crossorigin="anonymous"
></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    tinymce.init({
        selector: '#content',
        height: 500,

        plugins: [
            'advlist',
            'autolink',
            'lists',
            'link',
            'preview',
            'code',
            'fullscreen',
            'table',
            'wordcount'
        ],

        toolbar: [
            'undo redo',
            'blocks',
            'bold italic underline',
            'alignleft aligncenter alignright',
            'bullist numlist',
            'link table',
            'code preview fullscreen'
        ].join(' | '),

        menubar: 'edit view insert format tools table',
        branding: false,
        promotion: false
    });
});
</script>
@endpush
    
@endsection