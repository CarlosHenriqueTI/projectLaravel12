@extends('layouts.admin')

@section('content')



        <div class="content">
            <div class="content-title">
                <h1 class="page-title">Editar Senha do Usuário</h1>
                    <span>
                    <a href="{{ route('user.index') }}" class="btn-secondary">Listar</a>
                    <a href="{{ route('user.show', ['user' => $user->id]) }}" class="btn-primary">Detalhes do Usuário</a>
                </span>
            </div>

            <x-alert />

            <form action="{{ route('user.password.update', ['user' => $user->id]) }}" method="POST" class="form-container">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="password" class="form-label">Senha:</label>
                    <input type="password" id="password" class="form-input" name="password" placeholder="Senha">
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirme a senha:</label>
                    <input type="password" id="password_confirmation" class="form-input" name="password_confirmation" placeholder="Confirme a senha">
                </div>

                <button type="submit" class="btn-warning">Atualizar</button>
            </form>
        </div>

@endsection