@props([
    'account' => null
])

@php
    $editing = $account !== null;
    $modalId = $editing ? 'modal-edit-user-' . $account->id : 'modal-add-user';
    $ownAccount = $editing && auth()->user()->is($account);
    $canManageAccess = auth()->user()->can('create', \App\Models\User::class)
        && ! $ownAccount;

    $modalErrors = $errors->getBag($modalId);
    $value = fn ($key, $default = '') =>
        $modalErrors->any() ? old($key, $default) : $default;
@endphp

<div
    class="modal fade"
    id="{{ $modalId }}"
    tabindex="-1"
    aria-labelledby="{{ $modalId }}-label"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form
                method="POST"
                enctype="multipart/form-data"
                action="{{ $editing ? route('admin.users.update', $account) : route('admin.users.store') }}"
            >
                @csrf

                @if ($editing)
                    @method('PATCH')
                @endif

                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}-label">
                        {{ $editing ? 'Editar Usuario' : 'Nuevo Usuario' }}
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>
                </div>
                    
                <div class="modal-body">
                    @if ($modalErrors->any())
                        <ul class="alert alert-danger ps-4">
                            @foreach ($modalErrors->all() as $message)
                                <li>
                                    {{ $message }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @foreach (['name' => 'Nombre', 'last_name' => 'Apellido', 'email' => 'Correo'] as $field => $label)
                        <div class="mb-3">
                            <label 
                                for="{{ $modalId }}-{{ $field }}" 
                                class="form-label"
                            > 
                                {{ $label }} 
                            </label>
                            <input
                                class="form-control"
                                id="{{ $modalId }}-{{ $field }}"
                                name="{{ $field }}"
                                type="{{ $field === 'email' ? 'email' : 'text' }}"
                                value="{{ $value($field, $account?->getAttribute($field) ?? '') }}"
                                required
                            />
                        </div>
                    @endforeach

                    @if ($canManageAccess)
                        <div class="mb-3">
                            <label 
                                class="form-label"
                                for="{{ $modalId }}-role"
                                required 
                            > 
                                Rol
                            </label>
                            <select 
                                class="form-select"
                                id="{{ $modalId }}-role"
                                name="role"
                                required 
                            >
                                @unless ($editing)
                                    <option value="" disabled @selected((string) $value('role', '') === '')>
                                        Seleccionar rol
                                    </option>
                                @endunless
                                
                                @foreach (\App\Enums\UserRole::cases() as $role)
                                    <option 
                                        value="{{ $role->value }}"
                                        @selected((string) $value('role', $account?->role?->value) === (string) $role->value)
                                    >
                                        {{ $role === \App\Enums\UserRole::Admin ? 'Administrador' : 'Usuario'}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label 
                                class="form-label"
                                for="{{ $modalId }}-status"
                                required 
                            > 
                                Estatus
                            </label>
                            <select 
                                class="form-select"
                                id="{{ $modalId }}-status"
                                name="status"
                                required 
                            >
                                @foreach (\App\Enums\UserStatus::cases() as $status)
                                    <option 
                                        value="{{ $status->value }}"
                                        @selected((string) $value('status', $account?->status?->value ?? \App\Enums\UserStatus::Active->value) === (string) $status->value)
                                    >
                                        {{ $status === \App\Enums\UserStatus::Active ? 'Activo' : 'Suspendido'}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label 
                            class="form-label" 
                            for="{{ $modalId }}-avatar"
                        >
                            Foto de perfil (Tamaño recomendado 160x160px)
                        </label>
                        <input 
                            type="file" 
                            class="form-control" 
                            id="{{ $modalId }}-avatar"
                            name="avatar" 
                            accept=".jpg,.jpeg,.png,.webp"
                        />
                        @if($editing)
                            <div class="form-text">Déjalo vacío para conservar la foto actual.</div>
                        @endif
                    </div>

                    @if($ownAccount)
                        <div class="mb-3">
                            <label 
                                class="form-label" 
                                for="{{ $modalId }}-current-password"
                            >
                                Contraseña actual
                            </label>
                            <input 
                                type="password" 
                                class="form-control"
                                id="{{ $modalId }}-current-password"
                                name="current_password" 
                                autocomplete="current-password"
                            />
                            <div class="form-text">
                                Solo para cambiar tu correo o contraseña
                            </div>
                        </div>
                    @endif

                    @foreach (['password' => $editing ? 'Nueva contraseña' : 'Contraseña', 'password_confirmation' => 'Confirmar contraseña'] as $field => $label)
                        <div class="mb-3">
                            <label 
                                class="form-label" 
                                for="{{ $modalId }}-{{ $field }}"
                            >
                                {{ $label }}
                            </label>
                            <input 
                                type="password" 
                                class="form-control"
                                id="{{ $modalId }}-{{ $field }}" 
                                name="{{ $field }}"
                                autocomplete="new-password" 
                                @required(! $editing)
                            />
                        </div>
                    @endforeach

                    <div class="form-text">
                        {{ $editing ? 'Deja la nueva contraseña vacía si no quieres cambiarla.' : 'Usa al menos 12 caracteres.' }}
                    </div>
                </div>

                <div class="modal-footer">
                    <button 
                        type="button" 
                        class="btn btn-secondary" 
                        data-bs-dismiss="modal"
                    >
                        Cancelar
                    </button>
                    <button 
                        type="submit" 
                        class="btn btn-primary"
                    >
                        {{ $editing ? 'Guardar cambios' : 'Crear usuario' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($modalErrors->any())
    @push('scripts')
        <script>
            window.addEventListener('load', () => {
                document.querySelector('[data-bs-target="#{{ $modalId }}"]')?.click();
            });
        </script>
    @endpush
@endif