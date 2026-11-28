<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FuncaoEquipe extends Model
{
    public $timestamps = false;

    protected $table = 'funcoes_equipe';

    protected $fillable = ['nome', 'ativo'];

    protected function casts(): array
    {
        return ['ativo' => 'boolean'];
    }

    /**
     * Voluntários que têm essa função atribuída em alguma equipe — usado só pra contar
     * quantos membros ficariam sem função definida se ela fosse excluída.
     */
    public function membros(): BelongsToMany
    {
        return $this->belongsToMany(Voluntario::class, 'equipe_voluntario', 'funcao_equipe_id', 'voluntario_id');
    }
}
