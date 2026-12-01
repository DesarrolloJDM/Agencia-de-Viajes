@extends('layouts.admin')

@section('main')
  <main class="app-main">
    <x-admin.title 
      title="Usuarios" 
    />
        
    {{-- Inicio App Content--> --}}
    <div class="app-content">
      {{-- Inicio Contenedor --}}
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
                      Usuarios Registrados
                    </h3>
                  </div>
                  <div class="col-12 col-md-8">
                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                      @can('create', \App\Models\User::class)
                        <button
                          type="button"
                          class="btn btn-sm btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modal-add-user"
                        >
                          <i class="bi bi-person-plus-fill me-1" aria-hidden="true"> </i>
                          Nuevo Usuario
                        </button>
                      @endcan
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
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estatus</th>
                        <th>Creación</th>
                        <th class="text-end">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse ($users as $user)
                      <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <img
                              src="{{ $user->avatar_path 
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path) 
                                : asset('images/admin/usuario.png') }}"
                              alt="Imagen usuario"
                              class="img-size-32 rounded-circle me-2"
                            />
                            <span class="fw-medium text-capitalize">
                              {{ $user->full_name }}
                            </span>
                          </div>
                        </td>
                        <td>
                          {{ $user->email }}
                        </td>
                        <td>
                          <span
                            class="badge text-capitalize {{
                              $user->role === \App\Enums\UserRole::Admin
                              ? 'text-bg-primary'
                              : 'text-bg-info'
                            }}"
                          >
                            {{
                              $user->role === \App\Enums\UserRole::Admin
                              ? 'admin'
                              : 'usuario'
                            }}
                          </span>
                        </td>
                        <td>
                          <span
                            class="badge {{
                              $user->status === \App\Enums\UserStatus::Active
                              ? 'text-bg-success'
                              : 'text-bg-warning'
                            }}"
                          >
                            {{
                              $user->status === \App\Enums\UserStatus::Active
                              ? 'Activo'
                              : 'Suspendido'
                            }}
                          </span>
                        </td>
                        <td>
                          {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="text-end">
                          <div class="btn-group btn-group-sm">
                            @can('update', $user)
                              <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-edit-user-{{ $user->id }}"
                                aria-label="Editar {{ $user->full_name }}"
                              >
                                <i class="bi bi-pencil" aria-hidden="true"> </i>
                              </button>
                            @endcan

                            @can('delete', $user)
                              <button
                                type="button"
                                class="btn btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-delete-user-{{ $user->id }}"
                                aria-label="Eliminar {{ $user->full_name }}"
                              >
                                <i class="bi bi-trash" aria-hidden="true"> </i>
                              </button>
                            @endcan
                          </div>
                        </td>
                      </tr>
                      
                      @empty
                      <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">
                          No hay usuarios registrados.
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
                      @if ($users->count() > 0)
                          Mostrando del {{ $users->firstItem() }}
                          al {{ $users->lastItem() }}
                          de {{ $users->total() }} 
                          @if ($users->count() === 1)
                            usuario
                          @else
                            usuarios
                          @endif
                      @else
                          No hay usuarios en esta página.
                      @endif
                  </div>
                  {{ $users->onEachSide(1)->links('components.admin.pagination') }}
              </div>
              {{-- FIn Tabla Footer --}}
            </div>
            {{-- Fin Tabla --}}
          </div>
        </div>
        {{-- Fin Widget --}}

        
        @can('create', \App\Models\User::class)
          <x-admin.adduser-modal />
        @endcan

        @foreach ($users as $user)
          @can('update', $user)
            <x-admin.adduser-modal 
              :account="$user" 
            />
          @endcan

          @can('delete', $user)
            <x-admin.delete-modal
              title="Usuario"
              :modal-id="'modal-delete-user-' . $user->id"
              :item-name="$user->full_name"
              :delete-action="route('admin.users.destroy', $user)"
            />
          @endcan
        @endforeach
        
      </div>
      {{-- Fin Contenedor --}}
    </div>
    {{-- Fin App Content --}}
  </main>    
@endsection