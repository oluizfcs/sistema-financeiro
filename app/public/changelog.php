<?php

return [
    [
        'data' => '2026-11-06 15:20',
        'versao' => '1.5.0',
        'resumo' => 'Pagamentos parciais',
        'novidades' => [
            'Pagamentos parciais.',
            'Separação entre cadastro de conta e lançamento a vista.',
            'Usuários sem ADMIN podem cadastrar parcelado.'
        ],
        'correcoes' => [
            'Parcelas inativadas na dashboard filtradas.'
        ]
    ],
    [
        'data' => '2026-11-01 10:07',
        'versao' => '1.4.4',
        'resumo' => 'Filtrar movimentações por mês',
        'novidades' => [
            'Seletor de mês na página do banco, permitindo ver depósitos e contas pagas de meses anteriores.'
        ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-30 16:34',
        'versao' => '1.4.3',
        'resumo' => 'Novo relatório',
        'novidades' => [
            'Relatório sintético geral: ver gastos por centro de custo independente de natureza.',
            'Exibir total (R$) das contas exibidas na listagem de contas.'
        ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-21 20:50',
        'versao' => '1.4.2',
        'resumo' => 'Excluir depósito',
        'novidades' => [
            'Nova ação: excluir depósito.'
        ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-21 20:00',
        'versao' => '1.4.1',
        'resumo' => 'Correções de extrato e depósitos',
        'novidades' => [],
        'correcoes' => [
            'Cálculo do saldo inicial em relatórios bancários.',
            'Erro na página bancos/detalhar impedindo carregamento completo da página.'
        ],
    ],
    [
        'data' => '2026-10-10 10:31',
        'versao' => '1.4.0',
        'resumo' => 'Permissões',
        'novidades' => [
            'Usuários podem ter múltiplas permissões diferentes.',
            'Permissão: Cadastrar lançamentos futuros.'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-09 16:30',
        'versao' => '1.3.3',
        'resumo' => 'Relatório bancário atualizado',
        'novidades' => [
            'Agora os relatórios bancários se parecem mais com os relatórios analíticos.',
            'Contas pagas este mês ordenadas por data de pagamento (bancos/detalhar).'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-07 11:03',
        'versao' => '1.3.2',
        'resumo' => 'Nova coluna em relatório analítico',
        'novidades' => [
            'A coluna Centro foi adicionada e a Centro de custo foi renomeada por Sub centro.'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-06 21:20',
        'versao' => '1.3.1',
        'resumo' => 'Escolher data de depósito',
        'novidades' => [
            'Depósitos podem ser lançados no passado (limite de 3 dias para não administradores).',
            'Relatório de entradas e saídas com mais campos.'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-03 14:37',
        'versao' => '1.3.0',
        'resumo' => 'Editar contas e depósitos',
        'novidades' => [
            'Administradores podem editar algumas informações das contas sem precisar estornar parcelas.',
            'Administradores podem editar depósitos.'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-10-02 14:02',
        'versao' => '1.2.2',
        'resumo' => 'Alterações de autorização',
        'novidades' => [
            'Usuários não administradores podem fazer depósitos.',
            'Apenas administradores podem ver auditoria.'
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-09-28 23:41',
        'versao' => '1.2.1',
        'resumo' => 'Melhorias de usabilidade',
        'novidades' => [
            'Cadastrar ou editar contas preserva o filtro das contas.',
            'Confirmação de cadastro de vencimentos a mais de 3 dias no passado.',
            'Botões de contas atrasadas/vencimentos hoje/próximos 7 dias na dashboard agora aplicam filtros quando clicados.',
            ],
        'correcoes' => [],
    ],
    [
        'data' => '2026-09-28 13:36',
        'versao' => '1.2.0',
        'resumo' => 'Relatório sintético',
        'novidades' => [
            'Relatório sintético.',
            ],
        'correcoes' => [
            'Edição de sub centro de custo corrigida.',
        ],
    ],
    [
        'data' => '2026-09-24 09:50',
        'versao' => '1.1.0',
        'resumo' => 'Correções e melhorias',
        'novidades' => [
            'Agora é possível ter mais de um administrador.',
            'Histórico de atualizações adicionado.',
            ],
        'correcoes' => [
            'Adicionada proteção contra envio duplicado de formulários.',
            'Filtrar por usuário na auditoria.',
        ],
    ],
    [
        'data' => '2026-09-23 20:40',
        'versao' => '1.0.0',
        'resumo' => 'Sistema entregue',
        'novidades' => [],
        'correcoes' => [],
    ],
];