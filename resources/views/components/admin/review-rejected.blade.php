<div class="d-flex flex-column col-lx-6 col-sm-3 col-md-4">
    <div class="card card-secondary card-outline mb-4 flex-fill">
        {{-- <form method="POST" action="{{ route('admin.change.status.review', $review->id) }}" >
            @csrf
            @method('PUT') --}}
            <div class="card-header">
                <div class="card-title">
                    <span class="badge text-bg-danger">Reseña Rechazada</span>
                </div>
            </div>
            <div class="card-body">

                <div class="form-floating mb-3">
                    <img
                        src="{{ $review->image_path 
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($review->image_path) 
                                : asset('images/admin/logo.png') }}"
                        alt="Review Image"
                        class="img-size-256 justify-content-center align-items-center"
                    />
                </div>

                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        id="floatingEmail"
                        value="{{ $review->username }}"
                        readonly
                    />
                    <label for="floatingEmail"> 
                        Usuario
                    </label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        id="floatingPwd"
                        value="{{ $review->rate }} Estrella(s)"
                        readonly
                    />
                    <label for="floatingPwd">
                        Calificación
                    </label>
                </div>
                <div class="form-floating">
                    <textarea
                        class="form-control"
                        id="floatingTextarea"
                        style="height: 6rem"
                        readonly
                    >
                        {{ $review->comment }}
                    </textarea>
                    <label for="floatingTextarea">
                        Comentario:
                    </label>
                </div>
            </div>
            <div class="card-footer">
                <form method="POST" action="{{ route('admin.review.destroy', $review->id) }}" >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" name="status" value="deleted">Borrar</button>
                </form>
            </div>
    </div>
</div>