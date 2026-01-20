@extends('layouts.admin')

@section('content')

        <div class="content">
            <div class="content-title">
                <h1 class="page-title">Cadastrar Usuário</h1>
                <a href="{{ route('user.index') }}" class="btn-secondary">Listar</a>
            </div>

            <x-alert />

            <form action="{{ route('user.store') }}" method="POST" class="form-container">
                @csrf

                <div class="mb-4">
                    <label for="name" class="form-label">Nome:</label>
                    <input type="text" id="name" class="form-input" name="name" placeholder="Nome Completo" value="{{ old('name') }}">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" id="email" class="form-input" name="email" placeholder="Email" value="{{ old('email') }}">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Senha:</label>
                    <input type="password" id="password" class="form-input" name="password" placeholder="Senha">
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirme a senha:</label>
                    <input type="password" id="password_confirmation" class="form-input" name="password_confirmation" placeholder="Confirme a senha">
                </div>

                <button type="submit" class="btn-success">Cadastrar</button>
            </form>
        </div>

@endsection