@extends('layout')

@section('title', 'Editar Forma de Pagamento')

@section('content')
<h2 class="mb-4">Editar Forma de Pagamento</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nome *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" required>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" @checked(old('is_active', $paymentMethod->is_active))>
                <label class="form-check-label" for="is_active">Forma de pagamento ativa</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Atualizar
                </button>
                <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
