@extends('layouts.app')

@section('title', 'Novo Abrigo')

@section('content')
    <x-page-header title="Novo Abrigo" icon="bi-house-add-fill" />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('abrigos.store') }}">
                @csrf
                @include('abrigos._form', ['abrigo' => null])

                <button type="submit" class="btn btn-primary">Salvar</button>
                <a data-href="{{ route('abrigos.index') }}" class="btn btn-outline-secondary" role="link" tabindex="0">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
