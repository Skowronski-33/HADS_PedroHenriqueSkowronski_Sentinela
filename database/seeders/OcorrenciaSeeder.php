<?php

namespace Database\Seeders;

use App\Models\Equipe;
use App\Models\Ocorrencia;
use App\Models\Prioridade;
use App\Models\TipoOcorrencia;
use App\Models\User;
use App\Models\Viatura;
use Illuminate\Database\Seeder;

class OcorrenciaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@sentinela.local')->first();

        if (! $admin) {
            $this->command->warn('Usuário admin não encontrado — pulando seed de ocorrências.');

            return;
        }

        $aberta = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua das Palmeiras, 120', 'descricao' => 'Alagamento com risco a residências próximas ao córrego.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Enchente/Alagamento')->value('id'),
                'bairro' => 'Vila Esperança',
                'cidade' => 'São Leopoldo',
                'status' => 'Aberta',
                'data_hora' => now()->subHours(2),
            ]
        );

        $triada = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua dos Andradas, 310', 'descricao' => 'Árvore de grande porte caída bloqueando parte da via após temporal.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Outros')->value('id'),
                'bairro' => 'Rio Branco',
                'cidade' => 'São Leopoldo',
                'status' => 'Triada',
                'data_hora' => now()->subHour(),
            ]
        );

        $descartada = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Fictícia, 999', 'descricao' => 'Chamado via rádio sem confirmação de outra fonte; não foi possível validar a informação.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Outros')->value('id'),
                'bairro' => 'Centro',
                'cidade' => 'São Leopoldo',
                'status' => 'Descartada',
                'data_hora' => now()->subHours(3),
            ]
        );

        $emAtendimento = Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. Dois Irmãos, 450', 'descricao' => 'Deslizamento de terra atingindo parte do talude da via.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Deslizamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Alta')->value('id'),
                'bairro' => 'Morro do Espelho',
                'cidade' => 'São Leopoldo',
                'status' => 'Em Atendimento',
                'data_hora' => now()->subHours(5),
            ]
        );

        if ($emAtendimento->atendimentos()->count() === 0) {
            $equipeCharlie = Equipe::where('nome', 'Charlie')->first();
            $viaturaResgate = Viatura::where('placa', 'ABC2D34')->first();

            if ($equipeCharlie && $viaturaResgate) {
                $emAtendimento->atendimentos()->create([
                    'equipe_id' => $equipeCharlie->id,
                    'viatura_id' => $viaturaResgate->id,
                    'data_hora_saida' => now()->subHours(4),
                    'status' => 'Em Deslocamento',
                ]);
            }
        }

        $encerrada = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Marechal Deodoro, 980', 'descricao' => 'Princípio de incêndio em estabelecimento comercial, controlado sem vítimas.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Incêndio')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Média')->value('id'),
                'bairro' => 'Centro',
                'cidade' => 'São Leopoldo',
                'status' => 'Encerrada',
                'data_hora' => now()->subDay(),
            ]
        );

        if ($encerrada->atendimentos()->count() === 0) {
            $equipeAlfa = Equipe::where('nome', 'Alfa')->first();

            if ($equipeAlfa) {
                $encerrada->atendimentos()->create([
                    'equipe_id' => $equipeAlfa->id,
                    'data_hora_saida' => now()->subDay()->addMinutes(10),
                    'data_hora_retorno' => now()->subDay()->addHours(2),
                    'status' => 'Concluído',
                ]);
            }
        }

        // Lote adicional para enriquecer a demonstração.
        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Erico Verissimo, 210', 'descricao' => 'Vazamento de gás em residência, moradores evacuados preventivamente.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Outros')->value('id'),
                'bairro' => 'Scharlau',
                'cidade' => 'São Leopoldo',
                'status' => 'Aberta',
                'data_hora' => now()->subHours(1),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. João Corrêa, 540', 'descricao' => 'Poste de energia caído sobre a via após ventania.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Risco Estrutural')->value('id'),
                'bairro' => 'Rio dos Sinos',
                'cidade' => 'São Leopoldo',
                'status' => 'Aberta',
                'data_hora' => now()->subMinutes(40),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua 20 de Setembro, 88', 'descricao' => 'Deslizamento de pequena encosta atrás de conjunto habitacional.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Deslizamento')->value('id'),
                'bairro' => 'Feitoria',
                'cidade' => 'São Leopoldo',
                'status' => 'Aberta',
                'data_hora' => now()->subMinutes(25),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Independência, 1200', 'descricao' => 'Princípio de incêndio em terreno baldio, próximo a residências.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Incêndio')->value('id'),
                'bairro' => 'Duque de Caxias',
                'cidade' => 'São Leopoldo',
                'status' => 'Aberta',
                'data_hora' => now()->subMinutes(10),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Venâncio Aires, 75', 'descricao' => 'Família com idoso acamado isolada por alagamento da rua de acesso.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Enchente/Alagamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Alta')->value('id'),
                'bairro' => 'Campina',
                'cidade' => 'São Leopoldo',
                'status' => 'Triada',
                'data_hora' => now()->subHours(3),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. Dolores Alcaraz Caldas, 300', 'descricao' => 'Muro de contenção apresentando rachaduras após chuva intensa.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Risco Estrutural')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Média')->value('id'),
                'bairro' => 'Boa Vista',
                'cidade' => 'São Leopoldo',
                'status' => 'Triada',
                'data_hora' => now()->subHours(4),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Marcílio Dias, 410', 'descricao' => 'Pessoa em situação de risco próxima à margem do arroio.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Resgate/Salvamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Crítica')->value('id'),
                'bairro' => 'Scharlau',
                'cidade' => 'São Leopoldo',
                'status' => 'Triada',
                'data_hora' => now()->subHours(2),
            ]
        );

        $emAtendimentoEcho = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua São Joaquim, 150', 'descricao' => 'Residência parcialmente alagada, família aguardando retirada de móveis.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Enchente/Alagamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Alta')->value('id'),
                'bairro' => 'Fião',
                'cidade' => 'São Leopoldo',
                'status' => 'Em Atendimento',
                'data_hora' => now()->subHours(6),
            ]
        );

        if ($emAtendimentoEcho->atendimentos()->count() === 0) {
            $equipeEcho = Equipe::where('nome', 'Echo')->first();
            $viatura07 = Viatura::where('placa', 'ABC7D89')->first();

            if ($equipeEcho && $viatura07) {
                $emAtendimentoEcho->atendimentos()->create([
                    'equipe_id' => $equipeEcho->id,
                    'viatura_id' => $viatura07->id,
                    'data_hora_saida' => now()->subHours(5),
                    'status' => 'Em Deslocamento',
                ]);
            }
        }

        $emAtendimentoGolf = Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. Imperatriz Leopoldina, 980', 'descricao' => 'Pessoa passando mal durante atendimento em abrigo, necessita avaliação médica.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Atendimento Médico')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Alta')->value('id'),
                'bairro' => 'Centro',
                'cidade' => 'São Leopoldo',
                'status' => 'Em Atendimento',
                'data_hora' => now()->subHours(1),
            ]
        );

        if ($emAtendimentoGolf->atendimentos()->count() === 0) {
            $equipeGolf = Equipe::where('nome', 'Golf')->first();
            $viatura08 = Viatura::where('placa', 'ABC8D90')->first();

            if ($equipeGolf && $viatura08) {
                $emAtendimentoGolf->atendimentos()->create([
                    'equipe_id' => $equipeGolf->id,
                    'viatura_id' => $viatura08->id,
                    'data_hora_saida' => now()->subMinutes(45),
                    'status' => 'Em Deslocamento',
                ]);
            }
        }

        $emAtendimentoFoxtrot = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua General Osório, 60', 'descricao' => 'Incêndio em vegetação às margens da rodovia, risco de alastramento.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Incêndio')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Crítica')->value('id'),
                'bairro' => 'Rio Branco',
                'cidade' => 'São Leopoldo',
                'status' => 'Em Atendimento',
                'data_hora' => now()->subHours(3),
            ]
        );

        if ($emAtendimentoFoxtrot->atendimentos()->count() === 0) {
            $equipeFoxtrot = Equipe::where('nome', 'Foxtrot')->first();
            $viatura09 = Viatura::where('placa', 'ABC9D01')->first();

            if ($equipeFoxtrot && $viatura09) {
                $emAtendimentoFoxtrot->atendimentos()->create([
                    'equipe_id' => $equipeFoxtrot->id,
                    'viatura_id' => $viatura09->id,
                    'data_hora_saida' => now()->subHours(2),
                    'status' => 'Em Deslocamento',
                ]);
            }
        }

        $encerradaResgate = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Bento Gonçalves, 500', 'descricao' => 'Resgate de cães e gatos em residência abandonada durante a enchente.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Resgate/Salvamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Média')->value('id'),
                'bairro' => 'Vila Esperança',
                'cidade' => 'São Leopoldo',
                'status' => 'Encerrada',
                'data_hora' => now()->subDays(2),
            ]
        );

        if ($encerradaResgate->atendimentos()->count() === 0) {
            $equipeAlfa = Equipe::where('nome', 'Alfa')->first();
            $viatura10 = Viatura::where('placa', 'ABC0D12')->first();

            if ($equipeAlfa && $viatura10) {
                $encerradaResgate->atendimentos()->create([
                    'equipe_id' => $equipeAlfa->id,
                    'viatura_id' => $viatura10->id,
                    'data_hora_saida' => now()->subDays(2)->addMinutes(15),
                    'data_hora_retorno' => now()->subDays(2)->addHours(3),
                    'status' => 'Concluído',
                ]);
            }
        }

        $encerradaMuro = Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. Dr. Nilo Peçanha, 320', 'descricao' => 'Queda de muro sem vítimas, via interditada e liberada após remoção de entulho.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Risco Estrutural')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Baixa')->value('id'),
                'bairro' => 'Rio dos Sinos',
                'cidade' => 'São Leopoldo',
                'status' => 'Encerrada',
                'data_hora' => now()->subDays(3),
            ]
        );

        if ($encerradaMuro->atendimentos()->count() === 0) {
            $equipeBravo = Equipe::where('nome', 'Bravo')->first();
            $viatura03 = Viatura::where('placa', 'ABC3D45')->first();

            if ($equipeBravo && $viatura03) {
                $encerradaMuro->atendimentos()->create([
                    'equipe_id' => $equipeBravo->id,
                    'viatura_id' => $viatura03->id,
                    'data_hora_saida' => now()->subDays(3)->addMinutes(20),
                    'data_hora_retorno' => now()->subDays(3)->addHours(2),
                    'status' => 'Concluído',
                ]);
            }
        }

        $encerradaVazamento = Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Doutor Mário Simch, 212', 'descricao' => 'Vazamento de água tratada causando pequeno alagamento pontual, reparado pela concessionária.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Enchente/Alagamento')->value('id'),
                'prioridade_id' => Prioridade::where('nome', 'Baixa')->value('id'),
                'bairro' => 'Campina',
                'cidade' => 'São Leopoldo',
                'status' => 'Encerrada',
                'data_hora' => now()->subDay(),
            ]
        );

        if ($encerradaVazamento->atendimentos()->count() === 0) {
            $equipeDelta = Equipe::where('nome', 'Delta')->first();
            $viatura05 = Viatura::where('placa', 'ABC5D67')->first();

            if ($equipeDelta && $viatura05) {
                $encerradaVazamento->atendimentos()->create([
                    'equipe_id' => $equipeDelta->id,
                    'viatura_id' => $viatura05->id,
                    'data_hora_saida' => now()->subDay()->addMinutes(30),
                    'data_hora_retorno' => now()->subDay()->addHours(2),
                    'status' => 'Concluído',
                ]);
            }
        }

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Rua Visconde do Rio Branco, 10', 'descricao' => 'Chamado anônimo sobre incêndio não confirmado por nenhuma equipe ou morador local.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Outros')->value('id'),
                'bairro' => 'Centro',
                'cidade' => 'São Leopoldo',
                'status' => 'Descartada',
                'data_hora' => now()->subDays(4),
            ]
        );

        Ocorrencia::firstOrCreate(
            ['endereco' => 'Av. Unisinos, 2000', 'descricao' => 'Relato de deslizamento que não foi confirmado após vistoria; terreno estável.'],
            [
                'user_id' => $admin->id,
                'tipo_ocorrencia_id' => TipoOcorrencia::where('nome', 'Deslizamento')->value('id'),
                'bairro' => 'Feitoria',
                'cidade' => 'São Leopoldo',
                'status' => 'Descartada',
                'data_hora' => now()->subDays(5),
            ]
        );

        $this->command->info('Ocorrências de exemplo cadastradas.');
    }
}
