<?php
//Guarda apenas os dados do negócio (marmitex, tamanhos, bebidas/extras e bairros/taxas). 
//Quando quiser atualizar valores ou incluir novos itens, você mexe só aqui:

$cardapio = [
    [
        'id' => 1,
        'nome' => 'Marmitex Executiva',
        'descricao' => 'Arroz, feijão carioca, bife acebolado, batata frita e salada fresca.',
        'tamanhos' => [
            'Media' => 72.00,
            'Grande' => 102.00,
        ],
    ],
    [
        'id' => 2,
        'nome' => 'Frango Grelhado Fitness',
        'descricao' => 'Filé de frango grelhado, arroz integral, feijão, legumes no vapor e salada.',
        'tamanhos' => [
            'Media' => 20.00,
            'Grande' => 25.00,
        ],
    ],
    [
        'id' => 3,
        'nome' => 'Strogonoff de Frango',
        'descricao' => 'Strogonoff cremoso com champignon, arroz branco e batata palha crocante.',
        'tamanhos' => [
            'Media' => 23.00,
            'Grande' => 28.00,
        ],
    ],
    [
        'id' => 4,
        'nome' => 'Feijoada Completa',
        'descricao' => 'Feijoada caseira com arroz branco, couve refogada, farofa e laranja.',
        'tamanhos' => [
            'Media' => 26.00,
            'Grande' => 32.00,
        ],
    ],
    [
        'id' => 5,
        'nome' => 'Marmitex Vegetariana',
        'descricao' => 'Escondidinho de legumes, arroz, feijão, salada colorida e farofa.',
        'tamanhos' => [
            'Media' => 21.00,
            'Grande' => 26.00,
        ],
    ],
];

$extras = [
    [
        'id' => 'refri-lata',
        'nome' => 'Refrigerante Lata',
        'preco' => 6.00,
    ],
    [
        'id' => 'suco-natural',
        'nome' => 'Suco Natural (300ml)',
        'preco' => 8.00,
    ],
    [
        'id' => 'ovo-frito',
        'nome' => 'Ovo Frito Extra',
        'preco' => 3.00,
    ],
];

$taxasEntrega = [
    [
        'id' => 'retirada',
        'regiao' => 'Retirada no local',
        'taxa' => 0.00,
    ],
    [
        'id' => 'centro',
        'regiao' => 'Centro / Próximo',
        'taxa' => 5.00,
    ],
    [
        'id' => 'intermediario',
        'regiao' => 'Bairros vizinhos',
        'taxa' => 8.00,
    ],
    [
        'id' => 'distante',
        'regiao' => 'Região mais afastada',
        'taxa' => 12.00,
    ],
];
