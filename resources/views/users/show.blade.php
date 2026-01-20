@extends('layouts.admin')

@section('content')

        <div class="content">
            <div class="content-title">
                <h1 class="page-title">Detalhes do Usuário</h1>
                <span>
                    <a href="{{ route('user.generatePdf', ['user' => $user->id]) }}" class="btn-warning">Gerar PDF</a>
                    <a href="{{ route('user.index') }}" class="btn-secondary">Listar</a>
                    <a href="{{ route('user.edit', ['user' => $user->id]) }}" class="btn-warning">Editar</a>
                    <a href="{{ route('user.password', ['user' => $user->id]) }}" class="btn-warning">Alterar Senha</a>
                    <form id="delete-form-{{ $user->id }}" action="{{ route('user.destroy', ['user' => $user->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn-danger" onclick="confirmDelete('{{ $user->id }}')">Excluir</button>
                    </form>
                </span>
            </div>

            <x-alert />

            <div class="card">
                <h2 class="card-title">Informações do Usuário</h2>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $user->id }}</p>
                    <p><strong>Nome:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Criado em:</strong> {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i:s') }}</p>
                    <p><strong>Atualizado em:</strong> {{ \Carbon\Carbon::parse($user->updated_at)->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

@endsection