@props([
    'title',
    'modalId' => 'modal-delete',
    'itemName' => null,
    'deleteAction' => null,
])

<div
    class="modal fade"
    id="{{ $modalId }}"
    tabindex="-1"
    aria-labelledby="{{ $modalId }}-label"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}">
                    Eliminar {{ $title }}
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    ¿Está seguro de que desea eliminar el <span class="text-lowercase">{{ $title }}</span>
                    @if ($itemName !== null)
                        <strong>"{{ $itemName }}"</strong>
                    @endif
                    ? 
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                @if($deleteAction)
                    <form method="POST" action="{{ $deleteAction }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Eliminar {{ $title }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>    