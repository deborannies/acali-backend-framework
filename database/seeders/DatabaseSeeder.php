<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $professor = User::updateOrCreate(
            ['email' => 'elena.machado@acali.edu.br'],
            [
                'name' => 'Dra. Elena Machado',
                'password' => Hash::make('password'),
                'role' => 'professor',
            ]
        );

        $otherProfessor = User::updateOrCreate(
            ['email' => 'ricardo.almeida@acali.edu.br'],
            [
                'name' => 'Dr. Ricardo Almeida',
                'password' => Hash::make('password'),
                'role' => 'professor',
            ]
        );

        $studentsData = [
            ['name' => 'Marcos da Silva', 'email' => 'marcos.silva@acali.edu.br'],
            ['name' => 'Letícia da Rocha', 'email' => 'leticia.rocha@acali.edu.br'],
            ['name' => 'Ana Maria da Luz', 'email' => 'ana.luz@acali.edu.br'],
            ['name' => 'Gabriel Pontes', 'email' => 'gabriel.pontes@acali.edu.br'],
            ['name' => 'Sarah de Oliveira', 'email' => 'sarah.oliveira@acali.edu.br'],
        ];

        $students = [];
        foreach ($studentsData as $data) {
            $students[$data['email']] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]
            );
        }

        $project1 = Project::updateOrCreate(
            ['title' => 'Gamificação em Sistemas E-learning'],
            [
                'description' => "Investigando o impacto de elementos de gamificação na motivação de usuários em plataformas de ensino a distância (EAD) por meio de análise comportamental.\n\nEsta pesquisa visa entender como o design de interação pode tornar o aprendizado mais atrativo. Nossa abordagem utiliza testes A/B em tempo real para avaliar como a inclusão de sistemas de pontuação, rankings e recompensas virtuais altera a frequência de acesso dos alunos.",
                'status' => 'active',
                'professor_id' => $professor->id,
                'start_date' => '2026-03-01',
                'end_date' => '2028-06-30',
            ]
        );

        $project1->members()->sync([
            $students['marcos.silva@acali.edu.br']->id => ['joined_at' => now()->subDays(25)],
            $students['leticia.rocha@acali.edu.br']->id => ['joined_at' => now()->subDays(20)],
            $students['ana.luz@acali.edu.br']->id => ['joined_at' => now()->subDays(18)],
            $students['gabriel.pontes@acali.edu.br']->id => ['joined_at' => now()->subDays(10)],
        ]);

        $act1 = Activity::updateOrCreate(
            ['project_id' => $project1->id, 'title' => 'Refinamento do Design System'],
            [
                'assigned_to' => $students['marcos.silva@acali.edu.br']->id,
                'category' => 'Modelagem',
                'description' => 'Criação de telas de alta fidelidade aplicando heurísticas de usabilidade para o novo sistema de conquistas e emblemas.',
                'deadline' => '2026-12-14 23:59:00',
                'status' => 'delivered',
                'feedback' => 'Ótima evolução visual! Aguardando validação final dos componentes.',
            ]
        );

        $act2 = Activity::updateOrCreate(
            ['project_id' => $project1->id, 'title' => 'Análise Heurística de Concorrentes'],
            [
                'assigned_to' => $students['leticia.rocha@acali.edu.br']->id,
                'category' => 'Fundamentação',
                'description' => 'Levantamento comparativo das principais plataformas EAD gamificadas do mercado.',
                'deadline' => '2026-11-10 23:59:00',
                'status' => 'completed',
                'feedback' => 'Relatório aprovado com excelência e incorporado ao referencial teórico.',
            ]
        );

        Activity::updateOrCreate(
            ['project_id' => $project1->id, 'title' => 'Prototipagem Interativa no Figma'],
            [
                'assigned_to' => $students['marcos.silva@acali.edu.br']->id,
                'category' => 'Modelagem',
                'description' => 'Construção dos fluxos interativos para o teste de usabilidade com voluntários.',
                'deadline' => '2026-12-22 23:59:00',
                'status' => 'todo',
            ]
        );

        Activity::updateOrCreate(
            ['project_id' => $project1->id, 'title' => 'Documentação do Fluxo de Navegação'],
            [
                'assigned_to' => $students['leticia.rocha@acali.edu.br']->id,
                'category' => 'Documentação',
                'description' => 'Especificação técnica das jornadas de usuário e critérios de aceitação.',
                'deadline' => '2026-12-05 23:59:00',
                'status' => 'in_review',
                'feedback' => 'Revisar a seção 3.2 sobre o cálculo de ranking semanal.',
            ]
        );

        Storage::disk('public')->put(
            "submissions/project_{$project1->id}/protocolo_v3_hash.pdf",
            "%PDF-1.4\n% Documento de Pesquisa ACALI - Protocolo Experimental V3"
        );

        Submission::updateOrCreate(
            ['activity_id' => $act1->id, 'original_name' => 'Protocolo_Design_System_V3.pdf'],
            [
                'student_id' => $students['marcos.silva@acali.edu.br']->id,
                'file_url' => "submissions/project_{$project1->id}/protocolo_v3_hash.pdf",
                'mime_type' => 'application/pdf',
                'file_size' => 418200,
                'notes' => 'Incluídos os tokens de cores do tema escuro e componentes de badges.',
                'submitted_at' => now()->subHours(3),
            ]
        );

        Storage::disk('public')->put(
            "submissions/project_{$project1->id}/analise_heuristica_hash.pdf",
            "%PDF-1.4\n% Documento de Pesquisa ACALI - Analise Heuristica"
        );

        Submission::updateOrCreate(
            ['activity_id' => $act2->id, 'original_name' => 'Analise_Heuristica_EAD_Final.pdf'],
            [
                'student_id' => $students['leticia.rocha@acali.edu.br']->id,
                'file_url' => "submissions/project_{$project1->id}/analise_heuristica_hash.pdf",
                'mime_type' => 'application/pdf',
                'file_size' => 842100,
                'notes' => 'Fichamento completo das 10 heurísticas de Nielsen aplicadas.',
                'submitted_at' => now()->subDays(2),
            ]
        );

        $project2 = Project::updateOrCreate(
            ['title' => 'Impacto do Dark Mode na UX'],
            [
                'description' => 'Análise da fadiga visual e do consumo de energia em interfaces web escuras voltadas para ambientes acadêmicos.',
                'status' => 'active',
                'professor_id' => $professor->id,
                'start_date' => '2026-04-10',
                'end_date' => '2027-04-10',
            ]
        );
        $project2->members()->sync([$students['ana.luz@acali.edu.br']->id, $students['marcos.silva@acali.edu.br']->id]);

        Activity::updateOrCreate(
            ['project_id' => $project2->id, 'title' => 'Coleta de Métricas de Contraste WCAG'],
            [
                'assigned_to' => $students['ana.luz@acali.edu.br']->id,
                'category' => 'Fundamentação',
                'description' => 'Avaliação de contraste AAA em telas de leitura prolongada.',
                'deadline' => '2026-12-18 23:59:00',
                'status' => 'completed',
            ]
        );

        $project3 = Project::updateOrCreate(
            ['title' => 'Autenticação sem Senha (Passwordless)'],
            [
                'description' => 'Avaliação da experiência do usuário ao utilizar biometria WebAuthn e links mágicos em portais universitários.',
                'status' => 'active',
                'professor_id' => $professor->id,
                'start_date' => '2026-06-01',
                'end_date' => '2027-08-01',
            ]
        );
        $project3->members()->sync([$students['gabriel.pontes@acali.edu.br']->id]);

        Activity::updateOrCreate(
            ['project_id' => $project3->id, 'title' => 'Modelagem do Fluxo WebAuthn'],
            [
                'assigned_to' => $students['gabriel.pontes@acali.edu.br']->id,
                'category' => 'Modelagem',
                'description' => 'Diagrama de sequência da autenticação por chave pública.',
                'deadline' => '2026-12-28 23:59:00',
                'status' => 'in_progress',
            ]
        );

        $project4 = Project::updateOrCreate(
            ['title' => 'Otimização de Performance Web'],
            [
                'description' => 'Técnicas de compressão de imagens e código para acelerar o carregamento em redes móveis de baixa largura de banda.',
                'status' => 'finished',
                'professor_id' => $professor->id,
                'start_date' => '2025-02-01',
                'end_date' => '2026-02-01',
            ]
        );
        $project4->members()->sync([$students['marcos.silva@acali.edu.br']->id]);
    }
}
