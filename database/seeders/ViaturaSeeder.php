<?php

namespace Database\Seeders;

use App\Models\Viatura;
use Illuminate\Database\Seeder;

class ViaturaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['placa' => 'ABC1D23', 'identificacao' => 'Viatura 01', 'tipo' => 'Comando', 'modelo' => 'Toyota Hilux', 'status' => 'Disponível'],
            ['placa' => 'ABC2D34', 'identificacao' => 'Viatura 02', 'tipo' => 'Resgate', 'modelo' => 'Mercedes-Benz Sprinter', 'status' => 'Em Atendimento'],
            ['placa' => 'ABC3D45', 'identificacao' => 'Viatura 03', 'tipo' => 'Ambulância', 'modelo' => 'Fiat Ducato', 'status' => 'Disponível'],
            ['placa' => 'ABC4D56', 'identificacao' => 'Viatura 04', 'tipo' => 'Caminhão-Pipa', 'modelo' => 'Volkswagen Constellation', 'status' => 'Em Manutenção'],
            ['placa' => 'ABC5D67', 'identificacao' => 'Viatura 05', 'tipo' => 'Apoio 4x4', 'modelo' => 'Ford Ranger', 'status' => 'Disponível'],
            ['placa' => 'ABC6D78', 'identificacao' => 'Viatura 06', 'tipo' => 'Transporte', 'modelo' => 'Mercedes-Benz Sprinter', 'status' => 'Disponível'],
            ['placa' => 'ABC7D89', 'identificacao' => 'Viatura 07', 'tipo' => 'Resgate', 'modelo' => 'Ford F-4000', 'status' => 'Em Atendimento'],
            ['placa' => 'ABC8D90', 'identificacao' => 'Viatura 08', 'tipo' => 'Ambulância', 'modelo' => 'Renault Master', 'status' => 'Em Atendimento'],
            ['placa' => 'ABC9D01', 'identificacao' => 'Viatura 09', 'tipo' => 'Comando', 'modelo' => 'Chevrolet S10', 'status' => 'Em Atendimento'],
            ['placa' => 'ABC0D12', 'identificacao' => 'Viatura 10', 'tipo' => 'Apoio 4x4', 'modelo' => 'Toyota Hilux', 'status' => 'Disponível'],
        ] as $viatura) {
            Viatura::firstOrCreate(
                ['placa' => $viatura['placa']],
                [
                    'identificacao' => $viatura['identificacao'],
                    'tipo' => $viatura['tipo'],
                    'modelo' => $viatura['modelo'],
                    'status' => $viatura['status'],
                    'disponibilidade' => $viatura['status'] === 'Disponível' ? 'Sim' : 'Não',
                    'ativo' => true,
                ]
            );
        }

        $this->command->info('Viaturas de exemplo cadastradas.');
    }
}
