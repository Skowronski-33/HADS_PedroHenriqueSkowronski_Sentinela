<?php

namespace App\Http\Controllers;

use App\Models\FuncaoEquipe;
use Illuminate\Http\Request;

class FuncaoEquipeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validateWithBag('nova_funcao', [
            'nome' => ['required', 'string', 'max:100'],
        ]);

        $nome = trim($data['nome']);

        $jaExiste = FuncaoEquipe::whereRaw('lower(nome) = ?', [mb_strtolower($nome)])->exists();

        if ($jaExiste) {
            return redirect()->route('equipes.index')
                ->with('error', "Já existe uma função chamada \"{$nome}\".")
                ->with('reabrir_modal_funcoes', true);
        }

        FuncaoEquipe::create(['nome' => $nome, 'ativo' => true]);

        return redirect()->route('equipes.index')->with('success', "Função \"{$nome}\" cadastrada com sucesso.");
    }

    public function update(Request $request, FuncaoEquipe $funcao)
    {
        $data = $request->validateWithBag('funcao', [
            'nome' => ['required', 'string', 'max:100'],
        ]);

        $jaExiste = FuncaoEquipe::whereRaw('lower(nome) = ?', [mb_strtolower(trim($data['nome']))])
            ->where('id', '!=', $funcao->id)
            ->exists();

        if ($jaExiste) {
            return redirect()->route('equipes.index')
                ->with('error', "Já existe uma função chamada \"{$data['nome']}\".")
                ->with('reabrir_modal_funcoes', true);
        }

        $funcao->update(['nome' => trim($data['nome'])]);

        return redirect()->route('equipes.index')->with('success', 'Função renomeada com sucesso.');
    }

    public function destroy(FuncaoEquipe $funcao)
    {
        $nome = $funcao->nome;
        $funcao->delete();

        return redirect()->route('equipes.index')->with('success', "Função \"{$nome}\" excluída com sucesso.");
    }
}
