@extends('layouts.admin')

@section('main')
<main class="app-main">
    
<x-admin.title 
    title="Artículos" 
/>

{{-- Inicio App Content --}}
<div class="app-content">

    <x-admin.alerta />
    
    <div class="container-fluid">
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
                                    Articulos Escritos
                                </h3>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                    <a
                                        href="{{ route('admin.blog.create') }}"
                                        class="btn btn-sm btn-primary"
                                    >
                                        <i class="bi bi-plus me-1" aria-hidden="true"> </i>
                                            Crear Artículo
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
                                        <th>Título</th>
                                        <th>Autor</th>
                                        <th>Estatus</th>
                                        <th>Publicado Fecha</th>
                                        <th>Creado fecha</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($posts as $post)
                                        <tr>
                                            <td>{{ $post->title }}</td>

                                            <td>
                                                {{ $post->author?->name }}
                                                {{ $post->author?->last_name }}
                                            </td>

                                            <td>
                                                @if ($post->status === 'published')
                                                    <span class="badge text-bg-success">
                                                        Publicado
                                                    </span>
                                                @else
                                                    <span class="badge text-bg-warning">
                                                        Borrador
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $post->published_at?->format('d/m/Y') ?? '—' }}
                                            </td>

                                            <td>
                                                {{ $post->created_at->format('d/m/Y') }}
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a
                                                        href="{{ route('admin.blog.edit', $post) }}"
                                                        class="btn btn-outline-secondary"
                                                        aria-label="Editar {{ $post->title }}"
                                                    >
                                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                                    </a>
                                                    
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modal-delete-{{ $post->id }}"
                                                        aria-label="Eliminar {{ $post->id }}"
                                                    >
                                                        <i class="bi bi-trash" aria-hidden="true"> </i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                No hay artículos registrados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Fin Tabla Body --}}

                    {{-- Inicio Tabla Footer --}}
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="small text-body-secondary">
                            @if ($posts->count() > 0)
                                Mostrando del {{ $posts->firstItem() }}
                                al {{ $posts->lastItem() }}
                                de {{ $posts->total() }}
                                @if ($posts->count() === 1)
                                    artículo
                                @else
                                    artículos
                            @endif
                            @else
                                No hay artículos en esta página.
                            @endif
                        </div>
                        {{ $posts->onEachSide(1)->links('components.admin.pagination') }}
                    </div>
                    {{-- FIn Tabla Footer --}}
                </div>
            </div>
        </div>
        {{-- Fin Widget --}}

    </div>

    @foreach ($posts as $post)
        <x-admin.delete-modal
            title="Artículo"
            :modal-id="'modal-delete-'.$post->id"
            :item-name="$post->title"
            :delete-action="route('admin.blog.destroy', $post)"
        />
    @endforeach

</div>
{{-- Fin App Content --}}
       
</main>

@endsection