<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AtividadeController extends Controller
{
    private const ORDENAR_OPCOES = ['data_hora', 'usuario', 'acao', 'descricao'];

    public function index(Request $request)
    {
        $usuarioId = $request->query('usuario_id');
        $busca = $request->query('busca');
        $dataInicio = $request->query('data_inicio');
        $dataFim = $request->query('data_fim');

        $ordenar = $request->query('ordenar', 'data_hora');
        if (! in_array($ordenar, self::ORDENAR_OPCOES, true)) {
            $ordenar = 'data_hora';
        }
        $direcao = $request->query('direcao') === 'asc' ? 'asc' : 'desc';

        $atividades = ActivityLog::with('usuario')
            ->when($usuarioId, fn ($q) => $q->where('user_id', $usuarioId))
            ->when($busca, fn ($q) => $q->where('descricao', 'ilike', "%{$busca}%"))
            ->when($dataInicio, fn ($q) => $q->whereDate('created_at', '>=', $dataInicio))
            ->when($dataFim, fn ($q) => $q->whereDate('created_at', '<=', $dataFim))
            ->when($ordenar === 'usuario', fn ($q) => $q->orderBy(
                User::select('name')->whereColumn('id', 'activity_logs.user_id'),
                $direcao
            ))
            ->when($ordenar === 'acao', fn ($q) => $q->orderBy('acao', $direcao))
            ->when($ordenar === 'descricao', fn ($q) => $q->orderBy('descricao', $direcao))
            ->when($ordenar === 'data_hora', fn ($q) => $q->orderBy('created_at', $direcao))
            ->paginate(20)
            ->withQueryString();

        return view('atividades.index', [
            'atividades' => $atividades,
            'usuarios' => User::orderBy('name')->get(['id', 'name']),
            'usuarioId' => $usuarioId,
            'busca' => $busca,
            'dataInicio' => $dataInicio,
            'dataFim' => $dataFim,
            'ordenar' => $ordenar,
            'direcao' => $direcao,
        ]);
    }
}
