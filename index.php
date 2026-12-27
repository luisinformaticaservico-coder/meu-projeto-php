<?php
date_default_timezone_set('America/Sao_Paulo');

$appName = getenv('APP_NAME') ?: ($_ENV['APP_NAME'] ?? 'Bom Demais Marmitaria');
$whatsappNumber = getenv('WHATSAPP_NUMBER') ?: ($_ENV['WHATSAPP_NUMBER'] ?? '5511999999999'); // DDI + DDD + Número (só números)

$cardapio = [
    [
        'id' => 1,
        'nome' => 'Marmitex Executiva',
        'descricao' => 'Arroz, feijão carioca, bife acebolado, batata frita e salada fresca.',
        'tamanhos' => [
            'Media' => 22.00,
            'Grande' => 27.00,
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

// Regiões / bairros e respectivas taxas de entrega (edite conforme sua área)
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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> — Cardápio Online</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topo">
    <h1><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Marmitex caseiras feitas sob encomenda • Entrega em domicílio</p>
  </header>

  <main class="container">
    <section class="cardapio">
      <h2>Nosso Cardápio</h2>
      <div class="grid-pratos">
        <?php foreach ($cardapio as $prato): ?>
          <?php $primeiraChave = array_key_first($prato['tamanhos']); ?>
          <article class="card-prato">
            <div class="info">
              <h3><?= htmlspecialchars($prato['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($prato['descricao'], ENT_QUOTES, 'UTF-8') ?></p>

              <label class="label-tamanho">
                Tamanho:
                <select id="tam-<?= $prato['id'] ?>" onchange="atualizarPrecoCard(<?= $prato['id'] ?>)">
                  <?php foreach ($prato['tamanhos'] as $tamanho => $preco): ?>
                    <option value="<?= htmlspecialchars($tamanho, ENT_QUOTES, 'UTF-8') ?>">
                      <?= htmlspecialchars($tamanho, ENT_QUOTES, 'UTF-8') ?> — R$ <?= number_format($preco, 2, ',', '.') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>

              <strong class="preco" id="preco-card-<?= $prato['id'] ?>">
                R$ <?= number_format($prato['tamanhos'][$primeiraChave], 2, ',', '.') ?>
              </strong>
            </div>
            <div class="controles">
              <button type="button" onclick="alterarQtdPrato(<?= $prato['id'] ?>, -1)">−</button>
              <span id="qtd-prato-<?= $prato['id'] ?>">0</span>
              <button type="button" onclick="alterarQtdPrato(<?= $prato['id'] ?>, 1)">+</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <h2 class="titulo-extras">Bebidas e Extras</h2>
      <div class="grid-pratos">
        <?php foreach ($extras as $extra): ?>
          <article class="card-prato">
            <div class="info">
              <h3><?= htmlspecialchars($extra['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
              <strong class="preco">R$ <?= number_format($extra['preco'], 2, ',', '.') ?></strong>
            </div>
            <div class="controles">
              <button type="button" onclick="alterarQtdExtra('<?= htmlspecialchars($extra['id'], ENT_QUOTES, 'UTF-8') ?>', -1)">−</button>
              <span id="qtd-extra-<?= htmlspecialchars($extra['id']) ?>">0</span>
              <button type="button" onclick="alterarQtdExtra('<?= htmlspecialchars($extra['id'], ENT_QUOTES, 'UTF-8') ?>', 1)">+</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="pedido">
      <h2>Finalizar Pedido</h2>
      <div id="resumo-itens" class="resumo">Nenhum item selecionado ainda.</div>

      <div class="valores-resumo">
        <p>Subtotal dos itens: <strong id="valor-subtotal">R$ 0,00</strong></p>
        <p>Taxa de entrega: <strong id="valor-entrega">R$ 0,00</strong></p>
        <p class="total">Total: <strong id="valor-total">R$ 0,00</strong></p>
      </div>

      <form onsubmit="enviarWhatsApp(event)">
        <label>Seu nome:
          <input type="text" id="cliente-nome" placeholder="Ex.: João Silva" required>
        </label>

        <label>Região / bairro para entrega:
          <select id="cliente-regiao" onchange="atualizarResumo()" required>
            <?php foreach ($taxasEntrega as $itemTaxa): ?>
              <option value="<?= htmlspecialchars($itemTaxa['id'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($itemTaxa['regiao'], ENT_QUOTES, 'UTF-8') ?>
                (<?= $itemTaxa['taxa'] > 0 ? 'R$ ' . number_format($itemTaxa['taxa'], 2, ',', '.') : 'Grátis' ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Endereço completo:
          <input type="text" id="cliente-endereco" placeholder="Rua, número, bairro, complemento" required>
        </label>

        <label>Forma de pagamento:
          <select id="cliente-pagamento" required>
            <option value="Pix">Pix</option>
            <option value="Cartão na entrega">Cartão na entrega</option>
            <option value="Dinheiro">Dinheiro</option>
          </select>
        </label>

        <label>Observações (opcional):
          <textarea id="cliente-obs" rows="2" placeholder="Ex.: Sem cebola, talher descartável, troco para R$ 50..."></textarea>
        </label>

        <button type="submit" class="btn-whatsapp">Enviar Pedido pelo WhatsApp</button>
      </form>
    </section>
  </main>

  <footer class="rodape">
    <p><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> • <?= date('d/m/Y H:i') ?></p>
  </footer>

  <script>
    const cardapio = <?= json_encode($cardapio, JSON_UNESCAPED_UNICODE) ?>;
    const extras = <?= json_encode($extras, JSON_UNESCAPED_UNICODE) ?>;
    const taxasEntrega = <?= json_encode($taxasEntrega, JSON_UNESCAPED_UNICODE) ?>;
    const whatsappNumber = <?= json_encode($whatsappNumber) ?>;

    const carrinho = {};

    function formatarMoeda(valor) {
      return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    function obterRegiaoSelecionada() {
      const regiaoId = document.getElementById('cliente-regiao').value;
      return taxasEntrega.find(r => r.id === regiaoId) || taxasEntrega[0];
    }

    function atualizarPrecoCard(pratoId) {
      const prato = cardapio.find(p => p.id === pratoId);
      const tamanho = document.getElementById(`tam-${pratoId}`).value;
      const preco = prato.tamanhos[tamanho];
      document.getElementById(`preco-card-${pratoId}`).textContent = formatarMoeda(preco);
    }

    function alterarQtdPrato(pratoId, delta) {
      const prato = cardapio.find(p => p.id === pratoId);
      const tamanho = document.getElementById(`tam-${pratoId}`).value;
      const preco = prato.tamanhos[tamanho];
      const chave = `prato-${pratoId}-${tamanho}`;
      const label = `${prato.nome} (${tamanho})`;

      const atual = carrinho[chave] ? carrinho[chave].qtd : 0;
      const novo = Math.max(0, atual + delta);

      if (novo === 0) {
        delete carrinho[chave];
      } else {
        carrinho[chave] = { nome: label, preco: preco, qtd: novo };
      }

      document.getElementById(`qtd-prato-${pratoId}`).textContent = novo;
      atualizarResumo();
    }

    function alterarQtdExtra(extraId, delta) {
      const extra = extras.find(e => e.id === extraId);
      const chave = `extra-${extraId}`;

      const atual = carrinho[chave] ? carrinho[chave].qtd : 0;
      const novo = Math.max(0, atual + delta);

      if (novo === 0) {
        delete carrinho[chave];
      } else {
        carrinho[chave] = { nome: extra.nome, preco: extra.preco, qtd: novo };
      }

      document.getElementById(`qtd-extra-${extraId}`).textContent = novo;
      atualizarResumo();
    }

    function atualizarResumo() {
      const resumoEl = document.getElementById('resumo-itens');
      const subtotalEl = document.getElementById('valor-subtotal');
      const entregaEl = document.getElementById('valor-entrega');
      const totalEl = document.getElementById('valor-total');

      const itens = Object.values(carrinho);
      const regiao = obterRegiaoSelecionada();
      const taxaEntrega = itens.length > 0 ? Number(regiao.taxa) : 0;

      if (itens.length === 0) {
        resumoEl.innerHTML = 'Nenhum item selecionado ainda.';
        subtotalEl.textContent = formatarMoeda(0);
        entregaEl.textContent = formatarMoeda(taxaEntrega);
        totalEl.textContent = formatarMoeda(0);
        return;
      }

      let subtotal = 0;
      let html = '<ul>';
      itens.forEach(item => {
        const itemSubtotal = item.preco * item.qtd;
        subtotal += itemSubtotal;
        html += `<li>${item.qtd}x ${item.nome} — ${formatarMoeda(itemSubtotal)}</li>`;
      });
      html += '</ul>';

      const totalGeral = subtotal + taxaEntrega;

      resumoEl.innerHTML = html;
      subtotalEl.textContent = formatarMoeda(subtotal);
      entregaEl.textContent = taxaEntrega > 0 ? formatarMoeda(taxaEntrega) : 'Grátis';
      totalEl.textContent = formatarMoeda(totalGeral);
    }

    function enviarWhatsApp(event) {
      event.preventDefault();
      const itens = Object.values(carrinho);
      if (itens.length === 0) {
        alert('Escolha pelo menos um item antes de enviar o pedido.');
        return;
      }

      const nome = document.getElementById('cliente-nome').value.trim();
      const regiao = obterRegiaoSelecionada();
      const endereco = document.getElementById('cliente-endereco').value.trim();
      const pagamento = document.getElementById('cliente-pagamento').value;
      const obs = document.getElementById('cliente-obs').value.trim();

      let subtotal = 0;
      let linhas = [
        `*Novo Pedido - ${document.title.split(' — ')[0]}*`,
        '',
        '*Itens:*'
      ];

      itens.forEach(item => {
        const itemSubtotal = item.preco * item.qtd;
        subtotal += itemSubtotal;
        linhas.push(`• ${item.qtd}x ${item.nome} (${formatarMoeda(itemSubtotal)})`);
      });

      const taxaEntrega = Number(regiao.taxa);
      const totalGeral = subtotal + taxaEntrega;

      linhas.push('');
      linhas.push(`*Subtotal:* ${formatarMoeda(subtotal)}`);
      linhas.push(`*Entrega (${regiao.regiao}):* ${taxaEntrega > 0 ? formatarMoeda(taxaEntrega) : 'Grátis'}`);
      linhas.push(`*Total:* ${formatarMoeda(totalGeral)}`);
      linhas.push(`*Cliente:* ${nome}`);
      linhas.push(`*Endereço:* ${endereco}`);
      linhas.push(`*Pagamento:* ${pagamento}`);
      if (obs) linhas.push(`*Observações:* ${obs}`);

      const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(linhas.join('\n'))}`;
      window.open(url, '_blank');
    }

    atualizarResumo();
  </script>
</body>
</html>
