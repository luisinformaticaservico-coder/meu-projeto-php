<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/dados.php';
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
          <select id="cliente-pagamento" onchange="alternarCampoTroco()" required>
            <option value="Pix">Pix</option>
            <option value="Cartão na entrega">Cartão na entrega</option>
            <option value="Dinheiro">Dinheiro</option>
          </select>
        </label>

        <div id="campo-troco" class="campo-troco" style="display: none;">
          <label>Troco para quanto? (R$):
            <input type="number" id="cliente-troco-para" step="0.01" min="0" placeholder="Ex.: 50.00" oninput="atualizarTroco()">
          </label>
          <p id="preview-troco" class="preview-troco"></p>
        </div>

        <label>Observações (opcional):
          <textarea id="cliente-obs" rows="2" placeholder="Ex.: Sem cebola, talher descartável..."></textarea>
        </label>

        <button type="submit" class="btn-whatsapp">Enviar Pedido pelo WhatsApp</button>
      </form>
    </section>
  </main>

  <footer class="rodape">
    <p><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> • <?= date('d/m/Y H:i') ?></p>
  </footer>

  <script>
    window.APP_CONFIG = {
      cardapio: <?= json_encode($cardapio, JSON_UNESCAPED_UNICODE) ?>,
      extras: <?= json_encode($extras, JSON_UNESCAPED_UNICODE) ?>,
      taxasEntrega: <?= json_encode($taxasEntrega, JSON_UNESCAPED_UNICODE) ?>,
      whatsappNumber: <?= json_encode($whatsappNumber) ?>,
      appName: <?= json_encode($appName, JSON_UNESCAPED_UNICODE) ?>
    };
  </script>
  <script src="app.js"></script>
</body>
</html>
