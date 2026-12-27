<?php
date_default_timezone_set('America/Sao_Paulo');

$appName = getenv('APP_NAME') ?: ($_ENV['APP_NAME'] ?? 'Bom Demais Marmitaria');
$whatsappNumber = getenv('WHATSAPP_NUMBER') ?: ($_ENV['WHATSAPP_NUMBER'] ?? '5511970141821'); // DDI + DDD + Número (só números)

// Cardápio organizado em PHP (fácil de editar e adicionar novos pratos!)
$cardapio = [
    [
        'id' => 1,
        'nome' => 'Marmitex Executiva',
        'descricao' => 'Arroz, feijão carioca, bife acebolado, batata frita e salada fresca.',
        'preco' => 22.00,
    ],
    [
        'id' => 2,
        'nome' => 'Frango Grelhado Fitness',
        'descricao' => 'Filé de frango grelhado, arroz integral, feijão, legumes no vapor e salada.',
        'preco' => 20.00,
    ],
    [
        'id' => 3,
        'nome' => 'Strogonoff de Frango',
        'descricao' => 'Strogonoff cremoso com champignon, arroz branco e batata palha crocante.',
        'preco' => 23.00,
    ],
    [
        'id' => 4,
        'nome' => 'Feijoada Completa',
        'descricao' => 'Feijoada caseira com arroz branco, couve refogada, farofa e laranja.',
        'preco' => 26.00,
    ],
    [
        'id' => 5,
        'nome' => 'Marmitex Vegetariana',
        'descricao' => 'Escondidinho de legumes, arroz, feijão, salada colorida e farofa.',
        'preco' => 21.00,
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
          <article class="card-prato">
            <div class="info">
              <h3><?= htmlspecialchars($prato['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($prato['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
              <strong class="preco">R$ <?= number_format($prato['preco'], 2, ',', '.') ?></strong>
            </div>
            <div class="controles">
              <button type="button" onclick="alterarQtd(<?= $prato['id'] ?>, -1)">−</button>
              <span id="qtd-<?= $prato['id'] ?>">0</span>
              <button type="button" onclick="alterarQtd(<?= $prato['id'] ?>, 1)">+</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="pedido">
      <h2>Finalizar Pedido</h2>
      <div id="resumo-itens" class="resumo">Nenhum item selecionado ainda.</div>
      <p class="total">Total: <strong id="valor-total">R$ 0,00</strong></p>

      <form onsubmit="enviarWhatsApp(event)">
        <label>Seu nome:
          <input type="text" id="cliente-nome" placeholder="Ex.: João Silva" required>
        </label>

        <label>Endereço de entrega:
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
    const whatsappNumber = <?= json_encode($whatsappNumber) ?>;
    const carrinho = {};

    function formatarMoeda(valor) {
      return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    function alterarQtd(id, delta) {
      const atual = carrinho[id] || 0;
      const novo = Math.max(0, atual + delta);
      if (novo === 0) {
        delete carrinho[id];
      } else {
        carrinho[id] = novo;
      }
      document.getElementById(`qtd-${id}`).textContent = novo;
      atualizarResumo();
    }

    function atualizarResumo() {
      const resumoEl = document.getElementById('resumo-itens');
      const totalEl = document.getElementById('valor-total');
      const ids = Object.keys(carrinho);

      if (ids.length === 0) {
        resumoEl.innerHTML = 'Nenhum item selecionado ainda.';
        totalEl.textContent = 'R$ 0,00';
        return;
      }

      let total = 0;
      let html = '<ul>';
      ids.forEach(id => {
        const prato = cardapio.find(p => p.id == id);
        const qtd = carrinho[id];
        const subtotal = prato.preco * qtd;
        total += subtotal;
        html += `<li>${qtd}x ${prato.nome} — ${formatarMoeda(subtotal)}</li>`;
      });
      html += '</ul>';

      resumoEl.innerHTML = html;
      totalEl.textContent = formatarMoeda(total);
    }

    function enviarWhatsApp(event) {
      event.preventDefault();
      const ids = Object.keys(carrinho);
      if (ids.length === 0) {
        alert('Escolha pelo menos uma marmitex antes de enviar o pedido.');
        return;
      }

      const nome = document.getElementById('cliente-nome').value.trim();
      const endereco = document.getElementById('cliente-endereco').value.trim();
      const pagamento = document.getElementById('cliente-pagamento').value;
      const obs = document.getElementById('cliente-obs').value.trim();

      let total = 0;
      let linhas = [
        `*Novo Pedido - ${document.title.split(' — ')[0]}*`,
        '',
        '*Itens:*'
      ];

      ids.forEach(id => {
        const prato = cardapio.find(p => p.id == id);
        const qtd = carrinho[id];
        const subtotal = prato.preco * qtd;
        total += subtotal;
        linhas.push(`• ${qtd}x ${prato.nome} (${formatarMoeda(subtotal)})`);
      });

      linhas.push('');
      linhas.push(`*Total:* ${formatarMoeda(total)}`);
      linhas.push(`*Cliente:* ${nome}`);
      linhas.push(`*Endereço:* ${endereco}`);
      linhas.push(`*Pagamento:* ${pagamento}`);
      if (obs) linhas.push(`*Observações:* ${obs}`);

      const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(linhas.join('\n'))}`;
      window.open(url, '_blank');
    }
  </script>
</body>
</html>
