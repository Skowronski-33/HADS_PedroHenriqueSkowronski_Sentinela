@extends('layouts.app')

@section('title', 'Editar Equipe')

@section('content')
    <x-page-header title="Editar Equipe" icon="bi-pencil-square" />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('equipes.update', $equipe) }}">
                @csrf
                @method('PUT')
                @include('equipes._form', ['equipe' => $equipe])

                <button type="submit" class="btn btn-primary">Salvar</button>
                <a data-href="{{ route('equipes.index') }}" class="btn btn-outline-secondary" role="link" tabindex="0">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
