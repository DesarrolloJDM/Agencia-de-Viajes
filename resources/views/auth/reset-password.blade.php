@extends('layouts.auth')

@section('main')
<main class="login-box">
    <div class="card">
        <div class="card-body login-card-body">
            <h3 class="login-box-msg">
                <a href="{{ route('home') }}">Viaja tus Sueños</a>
            </h3>

            @if ($errors->any())
            <div class="alert alert-danger text-center" role="alert">
                <div class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                    <p>
                        {{ $error }}
                    </p>
                    @endforeach
                </div>
            </div>
            @endif
            
            {{-- Formulario Contraseña --}}
            <form 
                action="{{ route('login.update') }}" 
                method="POST"
            >
                @csrf
                @method('PUT')
                <label class="visually-hidden" for="email">
                    Correo electrónico
                </label>
                <div class="input-group mb-3">
                    <input 
                        id="email"
                        name="email" 
                        type="email"
                        value="{{ old('email') }}" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="Correo electrónico" 
                        autocomplete="email"
                        required
                        autofocus
                    />
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>
                <label class="visually-hidden" for="password">
                    Contraseña
                </label>
                <div class="input-group mb-3">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Contraseña"
                        autocomplete="current-password"
                        required
                    />
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                Iniciar Sesión
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            {{-- Formulario Fin --}}
        </div>
    </div>
</main>
@endsection
