@extends('layouts.admin')

@section('main')
<main class="app-main">
    
<x-admin.title 
    title="Proveedores" 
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
                                    Nuestros Proveedores
                                </h3>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-add-supplier"
                                    >
                                        <i class="bi bi-plus me-1" aria-hidden="true"></i>
                                        Añadir Proveedor
                                    </button>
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
                                        <th>Nombre</th>
                                        <th>Página Web</th>
                                        <th>Teléfono</th>
                                        <th>E-mail</th>
                                        <th>Creado por</th>
                                        <th>Creado fecha</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($suppliers as $supplier) 
                                        <tr>
                                            <td>
                                                {{ $supplier->name }}
                                            </td>
                                            <td>
                                                {{ $supplier->website ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $supplier->phone ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $supplier->email ?? '-' }}
                                            </td>
                                            <td>
                                                @if($supplier->creator)
                                                    {{ $supplier->creator->name }}
                                                    {{ $supplier->creator->last_name }}
                                                @else
                                                    Usuario Eliminado
                                                @endif    
                                            </td>
                                            <td>
                                                {{ $supplier->created_at?->format('d/m/Y') ?? '-' }}                                          
                                            </td>
                                            <td>
                                                <span class="badge {{ $supplier->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                    {{ $supplier->is_active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-secondary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modal-edit-supplier-{{ $supplier->id }}"
                                                        aria-label="Editar {{ $supplier->name }}"
                                                    >
                                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                                    </button>
                                                    
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modal-delete-supplier-{{ $supplier->id }}"
                                                        aria-label="Eliminar {{ $supplier->name }}"
                                                    >
                                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                No hay proveedores registrados.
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
                            @if ($suppliers->count() > 0)
                                Mostrando del {{ $suppliers->firstItem() }}
                                al {{ $suppliers->lastItem() }}
                                de {{ $suppliers->total() }} 
                                @if ($suppliers->count() === 1)
                                    proveedor
                                @else
                                    proveedores
                                @endif
                            @else
                                No hay proveedores en esta página.
                            @endif
                        </div>
                        {{ $suppliers->onEachSide(1)->links('components.admin.pagination') }}
                    </div>
                    {{-- FIn Tabla Footer --}}
                </div>
            </div>
        </div>
        {{-- Fin Widget --}}

        <x-admin.addsupplier-modal />

        @foreach ($suppliers as $supplier)
            <x-admin.addsupplier-modal 
                :supplier="$supplier" 
            />

            <x-admin.delete-modal
                title="Proveedor"
                :modal-id="'modal-delete-supplier-' . $supplier->id"
                :item-name="$supplier->name"
                :delete-action="route('admin.proveedores.destroy', $supplier)"
            />
        @endforeach

    </div>
</div>
{{-- Fin App Content --}}
       
</main>

@endsection