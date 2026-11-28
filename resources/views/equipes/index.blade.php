@extends('layouts.app')

@section('title', 'Equipes')

@php
    $statusSlug = [
        'Disponível' => 'disponivel',
        'Em Serviço' => 'uso',
        'Indisponível' => 'indisponivel',
    ];
@endphp

@section('content')
    <x-page-header title="Equipes" icon="bi-people-fill" action-route="equipes.create" action-text="Nova Equipe">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary btn-pill" data-bs-toggle="modal" data-bs-target="#modalGerenciarFuncoes">
                <i class="bi bi-person-badge"></i> Gerenciar Funções
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-filter-bar
        route-name="equipes.index"
        :search="$busca"
        :status="$status"
        search-placeholder="Buscar por nome..."
        label="Mostrando {{ $equipes->count() }} de {{ $equipes->total() }} equipes"
    />

    @if ($equipes->isEmpty())
        <div class="equip-card">
            <div class="text-center text-muted py-5">
                <i class="bi bi-people" style="font-size: 2.5rem; color: #cbd5e1;"></i>
                <p class="mt-2 mb-0">
                    @if ($busca && $status)
                        Nenhuma equipe {{ $status === 'ativos' ? 'ativa' : 'inativa' }} encontrada para "{{ $busca }}".
                    @elseif ($busca)
                        Nenhuma equipe encontrada para "{{ $busca }}".
                    @elseif ($status)
                        Nenhuma equipe {{ $status === 'ativos' ? 'ativa' : 'inativa' }} encontrada.
                    @else
                        Nenhuma equipe cadastrada ainda.
                    @endif
                </p>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($equipes as $equipe)
                <div class="col-md-6 col-lg-4">
                    <x-resource-card
                        :title="$equipe->nome"
                        :subtitle="$equipe->tipoEquipe->nome"
                        :border-color="!$equipe->ativo ? 'indisponivel' : ($statusSlug[$equipe->status] ?? 'indisponivel')"
                    >
                        <x-slot:actions>
                            <li>
                                <button type="button" class="dropdown-item" data-href="{{ route('equipes.edit', $equipe) }}">
                                    <i class="bi bi-pencil me-2"></i> Editar
                                </button>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('equipes.toggle-ativo', $equipe) }}"
                                      @if ($equipe->ativo) data-confirm="Inativar '{{ $equipe->nome }}'? Ela deixará de aparecer como disponível para despacho." @endif>
                                    @csrf
                                    @method('PATCH')
                                    @if ($equipe->ativo)
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-slash-circle me-2"></i> Inativar
                                        </button>
                                    @else
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-check-circle me-2"></i> Reativar
                                        </button>
                                    @endif
                                </form>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('equipes.destroy', $equipe) }}"
                                      data-confirm="Excluir '{{ $equipe->nome }}'? Essa ação não pode ser desfeita.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-trash me-2"></i> Excluir
                                    </button>
                                </form>
                            </li>
                        </x-slot:actions>

                        <a data-href="{{ route('equipes.edit', $equipe) }}" class="stretched-link" role="link" tabindex="0"
                           aria-label="Editar equipe {{ $equipe->nome }}"></a>

                        <div class="equip-card-meta">
                            <span class="row-item"><i class="bi bi-person-check"></i> {{ $equipe->voluntarios->count() }} membro(s)</span>
                        </div>

                        @if (!$equipe->ativo)
                            <x-slot:footer>
                                <x-status-badge text="Inativo" color="indisponivel" icon="bi-slash-circle" />
                            </x-slot:footer>
                        @else
                            <x-slot:footer>
                                <form method="POST" action="{{ route('equipes.status', $equipe) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="status-pill-select status-pill-{{ $statusSlug[$equipe->status] ?? 'indisponivel' }}">
                                        @foreach ($statusOpcoes as $opcao)
                                            <option value="{{ $opcao }}" {{ $equipe->status === $opcao ? 'selected' : '' }}>{{ $opcao }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </x-slot:footer>
                        @endif
                    </x-resource-card>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-3">
        {{ $equipes->links() }}
    </div>

    <div class="modal fade" id="modalGerenciarFuncoes" tabindex="-1" aria-labelledby="modalGerenciarFuncoesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalGerenciarFuncoesLabel"><i class="bi bi-person-badge"></i> Gerenciar Funções de Equipe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('funcoes-equipe.store') }}" class="d-flex gap-2 mb-3">
                        @csrf
                        <input type="text" name="nome" placeholder="Nome da nova função" autofocus
                               class="form-control @error('nome', 'nova_funcao') is-invalid @enderror">
                        <button type="submit" class="btn btn-primary text-nowrap"><i class="bi bi-plus-lg"></i> Adicionar</button>
                        @error('nome', 'nova_funcao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </form>

                    <div class="manage-list">
                        @forelse ($funcoesComContagem as $funcao)
                            <div class="manage-list-item">
                                <form method="POST" action="{{ route('funcoes-equipe.update', $funcao) }}" class="manage-list-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="nome" value="{{ $funcao->nome }}" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap" title="Salvar novo nome">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <span class="badge {{ $funcao->membros_count > 0 ? 'bg-info' : 'bg-secondary' }}"
                                      title="Membros com esta função atribuída atualmente">
                                    {{ $funcao->membros_count }}
                                </span>
                                <form method="POST" action="{{ route('funcoes-equipe.destroy', $funcao) }}"
                                      data-confirm="{{ $funcao->membros_count > 0
                                            ? "Excluir a função '{$funcao->nome}'? {$funcao->membros_count} membro(s) que a usam ficarão sem função definida."
                                            : "Excluir a função '{$funcao->nome}'?" }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3 mb-0">Nenhuma função cadastrada.</p>
                        @endforelse
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->nova_funcao->any() || $errors->funcao->any() || session('reabrir_modal_funcoes'))
        <script>
            new bootstrap.Modal(document.getElementById('modalGerenciarFuncoes')).show();
        </script>
    @endif
@endsection
