<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Atendimento;
use App\Models\Equipamento;
use App\Models\Equipe;
use App\Models\Ocorrencia;
use App\Models\Viatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AtendimentoController extends Controller
{
    // Só duas fases: a guarnição em campo normalmente não tem internet pra atualizar um
    // status intermediário como "No Local" — o atendimento nasce "Em Deslocamento" e some
    // operador marca "Concluído" quando volta a ter acesso ao sistema.
    public const STATUS_OPCOES = ['Em Deslocamento', 'Concluído'];

    public function store(Request $request, Ocorrencia $ocorrencia)
    {
        if (! in_array($ocorrencia->status, ['Triada', 'Em Atendimento'])) {
            return back()->with('error', 'A ocorrência precisa estar triada para ser despachada.');
        }

        if (! $ocorrencia->prioridade_id) {
            return back()->with('error', 'A ocorrência precisa ser classificada (prioridade definida) antes de ser despachada.');
        }

        $data = $request->validate([
            'equipe_id' => [
                'required',
                Rule::exists('equipes', 'id')->where('ativo', true)->where('status', 'Disponível'),
            ],
            'viatura_id' => [
                'nullable',
                Rule::exists('viaturas', 'id')->where('ativo', true)->where('status', 'Disponível'),
            ],
            'equipamentos' => ['nullable', 'array'],
            'equipamentos.*' => [Rule::exists('equipamentos', 'id')->where('ativo', true)->where('status', 'Disponível')],
            'quantidades' => ['nullable', 'array'],
            'quantidades.*' => ['integer', 'min:1'],
            'observacoes' => ['nullable', 'string'],
        ], [], ['equipe_id' => 'equipe', 'viatura_id' => 'viatura']);

        $atendimento = null;

        DB::transaction(function () use ($data, $ocorrencia, &$atendimento) {
            $atendimento = $ocorrencia->atendimentos()->create([
                'equipe_id' => $data['equipe_id'],
                'viatura_id' => $data['viatura_id'] ?? null,
                'data_hora_saida' => now(),
                'status' => 'Em Deslocamento',
                'observacoes' => $data['observacoes'] ?? null,
            ]);

            if (! empty($data['equipamentos'])) {
                $quantidades = $data['quantidades'] ?? [];

                $atendimento->equipamentos()->sync(
                    collect($data['equipamentos'])->mapWithKeys(fn ($id) => [
                        $id => ['quantidade_utilizada' => $quantidades[$id] ?? 1],
                    ])
                );

                Equipamento::whereIn('id', $data['equipamentos'])->update(['status' => 'Em Uso']);
            }

            if ($ocorrencia->status === 'Triada') {
                $ocorrencia->update(['status' => 'Em Atendimento']);
            }

            Equipe::where('id', $data['equipe_id'])->update(['status' => 'Em Serviço']);

            if (! empty($data['viatura_id'])) {
                Viatura::where('id', $data['viatura_id'])->update(['status' => 'Em Atendimento']);
            }
        });

        $atendimento->load('equipe', 'viatura');

        ActivityLog::registrar(
            'atendimento.despachado',
            "Atendimento despachado para a ocorrência #{$ocorrencia->id} — equipe: {$atendimento->equipe->nome}".
                ($atendimento->viatura ? ", viatura: {$atendimento->viatura->identificacao}" : '').'.',
            $atendimento
        );

        return redirect()->route('ocorrencias.show', $ocorrencia)->with('success', 'Atendimento despachado com sucesso.');
    }

    public function status(Request $request, Ocorrencia $ocorrencia, Atendimento $atendimento)
    {
        abort_unless($atendimento->ocorrencia_id === $ocorrencia->id, 404);

        if ($atendimento->status === 'Concluído') {
            return back()->with('error', 'Este atendimento já foi concluído.');
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUS_OPCOES)],
        ]);

        $ocorrenciaEncerrada = false;

        DB::transaction(function () use ($data, $ocorrencia, $atendimento, &$ocorrenciaEncerrada) {
            $updates = ['status' => $data['status']];

            if ($data['status'] === 'Concluído') {
                $updates['data_hora_retorno'] = now();
            }

            $atendimento->update($updates);

            if ($data['status'] === 'Concluído') {
                if ($atendimento->equipe && $atendimento->equipe->ativo) {
                    $atendimento->equipe->update(['status' => 'Disponível']);
                }

                if ($atendimento->viatura && $atendimento->viatura->ativo) {
                    $atendimento->viatura->update(['status' => 'Disponível']);
                }

                foreach ($atendimento->equipamentos as $equipamento) {
                    if ($equipamento->ativo) {
                        $equipamento->update(['status' => 'Disponível']);
                    }
                }

                // Se não sobrou nenhum atendimento em aberto, o trabalho na ocorrência
                // acabou — encerra automaticamente, sem depender de alguém lembrar de
                // clicar em "Encerrar" separadamente.
                $temAtendimentoAberto = $ocorrencia->atendimentos()->where('status', '!=', 'Concluído')->exists();

                if (! $temAtendimentoAberto && $ocorrencia->status === 'Em Atendimento') {
                    $ocorrencia->update(['status' => 'Encerrada']);
                    $ocorrenciaEncerrada = true;
                }
            }
        });

        ActivityLog::registrar(
            'atendimento.status_alterado',
            "Status do atendimento da ocorrência #{$ocorrencia->id} alterado para \"{$data['status']}\".",
            $atendimento
        );

        if ($ocorrenciaEncerrada) {
            ActivityLog::registrar(
                'ocorrencia.encerrada',
                "Ocorrência #{$ocorrencia->id} encerrada automaticamente — último atendimento concluído.",
                $ocorrencia
            );

            return back()->with('success', 'Status do atendimento atualizado. Sem mais atendimentos em aberto, a ocorrência foi encerrada.');
        }

        return back()->with('success', 'Status do atendimento atualizado.');
    }
}
