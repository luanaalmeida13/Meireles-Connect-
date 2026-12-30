<?php

function obterReceitasSeed(): array {
    return [
        [
            'slug'   => 'lombinho-porco-recheado',
            'titulo' => 'Lombinho de porco recheado',
            'meta'   => 'Forno · 60 min · Médio',
            'video'  => 'img/receitas/lombinho_porco_recheado.mp4',
            'imagem' => 'img/receitas/lombinho_porco_recheado.jpg',
            'ingredientes' => [
                '1 lombinho de porco (cerca de 800 g)',
                '100 g de presunto fatiado',
                '100 g de queijo (flamengo ou mozzarella)',
                '2 dentes de alho picados',
                '1 colher de sopa de mostarda',
                'Sal, pimenta e orégãos q.b.',
                'Fio de azeite',
                'Fio de vinho branco',
            ],
            'passos' => [
                'Abre o lombinho ao meio, no sentido do comprimento, sem cortar por completo (efeito borboleta).',
                'Tempera o interior com sal, pimenta, alho picado e mostarda.',
                'Cobre com as fatias de presunto e o queijo, depois enrola e ata com fio de cozinha.',
                'Numa assadeira, rega com azeite e vinho branco e polvilha com orégãos.',
                'Leva ao forno pré-aquecido a 180 °C durante cerca de 45-50 minutos, virando a meio para dourar por igual.',
                'Deixa repousar 5 minutos antes de cortar às rodelas e servir.',
            ],
        ],
        [
            'slug'   => 'peito-frango-recheado',
            'titulo' => 'Peito de frango recheado',
            'meta'   => 'Forno · 45 min · Fácil',
            'video'  => 'img/receitas/peito_frango_recheado.mp4',
            'imagem' => 'img/receitas/peito_frango_recheado.jpg',
            'ingredientes' => [
                '2 peitos de frango grandes',
                '100 g de fiambre',
                '100 g de queijo fatiado',
                '1 colher de chá de alho em pó',
                'Sal e pimenta q.b.',
                'Azeite q.b.',
                'Palitos para fechar',
            ],
            'passos' => [
                'Corta os peitos de frango ao meio, no sentido horizontal, formando uma espécie de "livro".',
                'Tempera com sal, pimenta e alho em pó dos dois lados.',
                'Recheia cada peito com fiambre e queijo, dobra e fecha com palitos.',
                'Coloca numa assadeira, rega com azeite e leva ao forno a 190 °C durante 30-35 minutos, até o frango estar bem cozinhado e dourado.',
                'Remove os palitos antes de servir, acompanhado de arroz ou salada.',
            ],
        ],
        [
            'slug'   => 'folhado-queijo',
            'titulo' => 'Folhado de queijo',
            'meta'   => 'Forno · 30 min · Fácil',
            'video'  => 'img/receitas/folhado_queijo.mp4',
            'imagem' => 'img/receitas/folhado_queijo.jpg',
            'ingredientes' => [
                '1 placa de massa folhada',
                '200 g de queijo (flamengo, mozzarella ou mistura)',
                '1 gema de ovo para pincelar',
                'Orégãos ou sementes de sésamo q.b. (opcional)',
            ],
            'passos' => [
                'Estende a massa folhada e corta em retângulos ou triângulos, consoante o formato pretendido.',
                'Coloca uma porção de queijo em cada pedaço de massa e fecha bem as pontas para o queijo não sair durante a cozedura.',
                'Pincela com gema de ovo batida e polvilha com orégãos ou sementes de sésamo.',
                'Leva ao forno pré-aquecido a 200 °C durante cerca de 15-20 minutos, até estarem dourados e estaladiços.',
                'Serve morno, ideal como entrada ou petisco.',
            ],
        ],
        [
            'slug'   => 'hamburguer-alheira',
            'titulo' => 'Hambúrguer de alheira',
            'meta'   => 'Placa/Grelhador · 25 min · Fácil',
            'video'  => 'img/receitas/hamburguer_alheira.mp4',
            'imagem' => 'img/receitas/hamburguer_alheira.jpg',
            'ingredientes' => [
                '2 alheiras',
                '2 pães de hambúrguer',
                'Folhas de alface',
                '1 tomate em rodelas',
                'Molho à escolha (mostarda, maionese ou molho picante)',
                'Fio de azeite',
            ],
            'passos' => [
                'Retira a pele às alheiras e molda a carne em forma de hambúrguer.',
                'Aquece a placa ou o grelhador com um fio de azeite e grelha os hambúrgueres de alheira uns 4-5 minutos de cada lado, até estarem bem cozinhados e dourados.',
                'Tosta ligeiramente os pães na placa.',
                'Monta o hambúrguer com alface, tomate, o hambúrguer de alheira e o molho à escolha.',
                'Serve de imediato, bem quente.',
            ],
        ],
    ];
}
?>
