<?php

namespace Database\Seeders;

use App\Models\Voluntario;
use Illuminate\Database\Seeder;

class VoluntarioSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nome' => 'Ana Carolina Ferreira', 'telefone' => '(54) 99101-2233', 'habilidade' => 'Primeiros socorros', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Bruno Costa Lima', 'telefone' => '(54) 99202-3344', 'habilidade' => 'Condução de veículos', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Camila Rodrigues Souza', 'telefone' => '(54) 99303-4455', 'habilidade' => 'Resgate aquático', 'disponibilidade' => 'Indisponível', 'ativo' => true],
            ['nome' => 'Diego Martins Oliveira', 'telefone' => '(54) 99404-5566', 'habilidade' => 'Comunicação por rádio', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Eduarda Santos Pereira', 'telefone' => '(54) 99505-6677', 'habilidade' => 'Apoio logístico', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Felipe Almeida Barros', 'telefone' => '(54) 99606-7788', 'habilidade' => null, 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Gabriela Nunes Teixeira', 'telefone' => '(54) 99707-8899', 'habilidade' => 'Culinária em massa', 'disponibilidade' => 'Indisponível', 'ativo' => true],
            ['nome' => 'Henrique Ribeiro Dias', 'telefone' => '(54) 99808-9900', 'habilidade' => 'Primeiros socorros', 'disponibilidade' => 'Indisponível', 'ativo' => false],
            ['nome' => 'Isabela Monteiro Rocha', 'telefone' => '(54) 99909-0011', 'habilidade' => 'Resgate aquático', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'João Victor Carvalho', 'telefone' => '(54) 99010-1122', 'habilidade' => 'Condução de veículos', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Larissa Mendes Azevedo', 'telefone' => '(54) 99121-2233', 'habilidade' => 'Primeiros socorros', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Marcelo Augusto Pires', 'telefone' => '(54) 99232-3344', 'habilidade' => null, 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Natália Cristina Borges', 'telefone' => '(54) 99343-4455', 'habilidade' => 'Apoio logístico', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Otávio Fernandes Rezende', 'telefone' => '(54) 99454-5566', 'habilidade' => 'Comunicação por rádio', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Patrícia Helena Gonçalves', 'telefone' => '(54) 99565-6677', 'habilidade' => 'Apoio logístico', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Rafael Souza Cardoso', 'telefone' => '(54) 99676-7788', 'habilidade' => 'Primeiros socorros', 'disponibilidade' => 'Disponível', 'ativo' => true],
            ['nome' => 'Simone Aparecida Rocha', 'telefone' => '(54) 99787-8899', 'habilidade' => null, 'disponibilidade' => 'Indisponível', 'ativo' => true],
            ['nome' => 'Thiago Barbosa Nascimento', 'telefone' => '(54) 99898-9900', 'habilidade' => 'Condução de veículos', 'disponibilidade' => 'Disponível', 'ativo' => false],
        ] as $voluntario) {
            Voluntario::firstOrCreate(['nome' => $voluntario['nome']], $voluntario);
        }

        $this->command->info('Voluntários de exemplo cadastrados.');
    }
}
