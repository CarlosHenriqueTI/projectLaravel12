@extends('layouts.admin')

@section('content')



        <div class="content">
            <div class="content-title">
                <h1 class="page-title">Editar Usuário</h1>
                <span>
                    <a href="{{ route('user.index') }}" class="btn-secondary">Listar</a>
                    <a href="{{ route('user.show', ['user' => $user->id]) }}" class="btn-primary">Detalhes do Usuário</a>
                </span>
            </div>

            <x-alert />

            <form action="{{ route('user.update', ['user' => $user->id]) }}" method="POST" class="form-container">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label">Nome:</label>
                    <input type="text" id="name" class="form-input" name="name" placeholder="Nome Completo" value="{{ old('name', $user->name) }}">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" id="email" class="form-input" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
                </div>

                <button type="submit" class="btn-warning">Atualizar</button>
            </form>
        </div>

@endsection