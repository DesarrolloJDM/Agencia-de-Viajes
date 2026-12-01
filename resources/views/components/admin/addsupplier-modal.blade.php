@props([
    'supplier' => null
])

@php
    $editing = $supplier !== null;
    $modalId = $editing ? 'modal-edit-supplier-' . $supplier->id : 'modal-add-supplier';
    $bag = $editing ? 'supplier-edit-' . $supplier->id : 'supplier';
    $modalErrors = $errors->getBag($bag);

    $value = function ($field, $default = '') use ($modalErrors) {
        $input = $modalErrors->any() ? old($field, $default) : $default;
        return is_scalar($input) ? (string) $input : '';
    };

    $status = $value('is_active', $editing ? (int) $supplier->is_active : 1);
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
                action="{{ $editing ? route('admin.proveedores.update', $supplier) : route('admin.proveedores.store') }}"
            >
                @csrf

                @if ($editing)
                    @method('PATCH')
                @endif

                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}-label">
                        {{ $editing ? 'Editar proveedor' : 'Añadir proveedor' }}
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
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($modalErrors->all() as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @foreach([
                        'name' => ['Nombre', 'text', 255],
                        'website' => ['Página web', 'url', 255],
                        'phone' => ['Teléfono', 'tel', 30],
                        'email' => ['Correo electrónico', 'email', 255],
                    ] as $field => [$label, $type, $max])
                        <div class="mb-3">
                            <label for="{{ $modalId }}-{{ $field }}" class="form-label">
                                {{ $label }}
                            </label>

                            <input
                                type="{{ $type }}"
                                class="form-control {{ $modalErrors->has($field) ? 'is-invalid' : '' }}"
                                id="{{ $modalId }}-{{ $field }}"
                                name="{{ $field }}"
                                value="{{ $value($field, $supplier?->getAttribute($field) ?? '') }}"
                                maxlength="{{ $max }}"
                                @required($field === 'name')
                            />
                        </div>
                    @endforeach

                    <label for="{{ $modalId }}-status" class="form-label">
                        Estado
                    </label>

                    <select
                        class="form-select {{ $modalErrors->has('is_active') ? 'is-invalid' : '' }}"
                        id="{{ $modalId }}-status"
                        name="is_active"
                        required
                    >
                        <option value="1" @selected($status === '1')>Activo</option>
                        <option value="0" @selected($status === '0')>Inactivo</option>
                    </select>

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
                        {{ $editing ? 'Guardar cambios' : 'Añadir proveedor' }}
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