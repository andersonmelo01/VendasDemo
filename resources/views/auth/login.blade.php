@extends('layout')

@section('title', 'Login - Sistema de Controle de Vendas')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card" style="width: 100%; max-width: 400px;">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4">
                <i class="bi bi-cart-check"></i> Sistema de Vendas
            </h3>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Manter conectado</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>

            @unless(app()->environment('production'))
            <hr>
            <p class="text-center text-muted small">Credenciais de teste:</p>
            <p class="text-center small">
                Email: <code>admin@vendas.local</code><br>
                Senha: <code>password</code>
            </p>
            @endunless
        </div>
    </div>
</div>
@endsection
