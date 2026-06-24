@extends('layouts.app')
@section('title','Nueva contraseña')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card" data-aos="zoom-in">
        <div class="auth-logo">
            <div class="brand-logo">FR</div>
            <h3 class="serif mt-3">Nueva contraseña</h3>
            <p class="text-muted">Elige una contraseña segura (mínimo 8 caracteres)</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('password.reset.post') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label>Nueva contraseña</label>
                <input class="form-control @error('contrasena') is-invalid @enderror"
                       type="password" name="contrasena" required minlength="8" autocomplete="new-password">
                @error('contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label>Confirmar contraseña</label>
                <input class="form-control" type="password" name="contrasena_confirmation"
                       required minlength="8" autocomplete="new-password">
            </div>

            <button class="btn btn-gold w-100">Guardar contraseña</button>
            <p class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-muted small">Volver al login</a>
            </p>
        </form>
    </div>
</div>
@endsection
