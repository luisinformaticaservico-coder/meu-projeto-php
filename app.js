const { cardapio, extras, taxasEntrega, whatsappNumber, appName } = window.APP_CONFIG;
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
    `*Novo Pedido - ${appName}*`,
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
