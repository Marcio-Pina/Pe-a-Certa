<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peça Certa | Componentes auto e informáticos</title>
  <link rel="stylesheet" href="ficheiros.css">
</head>
<body>
<div id="veu"></div>
<header>
  <div class="marca"><h1>PeçaCerta</h1><span>Componentes auto e informáticos</span></div>
  <div id="conta" hidden><span id="quem"></span> <button type="button" id="abrirCarrinho">Carrinho (<span id="nCarrinho">0</span>)</button> <button id="sair">Sair</button></div>
</header>
<main>
  <p id="aviso" role="status"></p>

  <section id="visitante" class="colunas" hidden>
    <div id="hero">
      <span class="etiqueta">Componentes auto e informáticos</span>
      <h2>A peça certa para o seu carro e para o seu computador</h2>
      <p>Catálogo profissional de peças para automóveis, portáteis e torres. Crie a sua conta para consultar o stock, os preços e encomendar com entrega em casa.</p>
      <ul>
        <li>Automóvel</li><li>Portátil</li><li>Torre</li><li>Entrega em todo o país</li>
      </ul>
    </div>
    <form class="caixa" data-acao="login">
      <h2>Iniciar sessão</h2>
      <label>Email <input type="email" name="email" required></label>
      <label>Password <input type="password" name="password" minlength="8" maxlength="72" required></label>
      <button>Entrar</button>
    </form>
    <form class="caixa" data-acao="registar">
      <h2>Criar conta</h2>
      <label>Nome <input name="nome" minlength="2" maxlength="80" required></label>
      <label>Email <input type="email" name="email" required></label>
      <label>Password <input type="password" name="password" minlength="8" maxlength="72" required></label>
      <button>Registar</button>
    </form>
  </section>

  <section id="area" hidden>
    <section id="carrossel" aria-roledescription="carrossel" aria-label="Produtos em destaque" hidden>
      <figure>
        <img id="slideImg" alt="">
        <figcaption><span>Em destaque</span><h2 id="slideNome"></h2><p id="slideInfo"></p></figcaption>
      </figure>
      <button type="button" id="anterior" aria-label="Imagem anterior">&#10094;</button>
      <button type="button" id="seguinte" aria-label="Imagem seguinte">&#10095;</button>
      <div id="pontos"></div>
    </section>
    <form class="caixa" id="formPeca" data-acao="criar">
      <h2 id="tituloForm">Adicionar peça</h2>
      <input type="hidden" name="id">
      <label>Nome <input name="nome" minlength="2" maxlength="100" required></label>
      <label>Categoria <select name="categoria" required>
        <option value="carro">Carro</option><option value="portatil">Computador portátil</option><option value="torre">Computador torre</option>
      </select></label>
      <label>Marca <input name="marca" maxlength="60" required></label>
      <label>Descrição e compatibilidade <textarea name="descricao" maxlength="500"></textarea></label>
      <label>Preço (€) <input type="number" name="preco" min="0" max="9999999" step="0.01" required></label>
      <label>Stock <input type="number" name="stock" min="0" max="999999" step="1" required></label>
      <fieldset>
        <legend>Características disponíveis para o cliente escolher</legend>
        <p class="ajuda">Indique cada característica e os valores disponíveis, separados por vírgula. Exemplo: <strong>Capacidade</strong> · <strong>GB</strong> · <strong>8, 16, 32, 64, 128</strong>. Pode partir de um modelo e ajustá-lo.</p>
        <label>Modelo pré-definido <select id="modelo">
          <option value="">Escolher um modelo...</option>
          <option value="ram">Memória RAM</option><option value="portatil">Computador portátil</option>
          <option value="torre">Computador torre</option><option value="carro">Peça de automóvel</option>
        </select></label>
        <div id="opcoesEditor"></div>
        <button type="button" id="maisOpcao">+ Adicionar característica</button>
        <input type="hidden" name="opcoes" value="[]">
      </fieldset>
      <label id="campoImagem">Imagem JPG, PNG ou WEBP (máx. 5 MB)
        <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required></label>
      <button>Guardar</button>
      <button type="button" id="cancelar" hidden>Cancelar</button>
    </form>
    <form class="caixa" id="formCheckout" novalidate hidden>
      <h2>Carrinho e encomenda</h2>
      <ol class="passos" aria-label="Passos da encomenda">
        <li data-passo="1" class="ativo">Morada</li>
        <li data-passo="2">Características</li>
        <li data-passo="3">Pagamento</li>
      </ol>

      <div class="passo" data-passo="1">
        <p class="ajuda">Indique onde quer receber a encomenda.</p>
        <div class="grelha2">
          <label>Nome do destinatário <input name="destinatario" minlength="2" maxlength="80" required></label>
          <label>Telefone <input name="telefone" inputmode="numeric" pattern="[29][0-9]{8}" maxlength="9" required></label>
          <label>Rua <input name="rua" minlength="3" maxlength="120" required></label>
          <label>Número do prédio <input name="numero" maxlength="10" required></label>
          <label>Andar / porta (opcional) <input name="andar" maxlength="20"></label>
          <label>Código postal <input name="codigo_postal" placeholder="1000-001" pattern="[0-9]{4}-[0-9]{3}" maxlength="8" required></label>
          <label>Localidade <input name="localidade" minlength="2" maxlength="60" required></label>
        </div>
      </div>

      <div class="passo" data-passo="2" hidden>
        <p class="ajuda">Confirme os produtos do carrinho, ajuste a quantidade e escolha as características de cada um.</p>
        <div id="itensCarrinho"></div>
      </div>

      <div class="passo" data-passo="3" hidden>
        <label>Pagamento (simulação) <select name="pagamento" required>
          <option value="mbway">MB WAY</option><option value="multibanco">Multibanco</option><option value="cobranca">À cobrança</option>
        </select></label>
        <div id="resumo" class="resumo"></div>
      </div>

      <div class="navegacao">
        <div>
          <button type="button" id="voltar" class="secundario" hidden>&#10094; Voltar</button>
          <button type="button" id="avancar">Seguinte &#10095;</button>
          <button type="submit" id="confirmar" hidden>Confirmar encomenda</button>
        </div>
        <button type="button" id="fecharCheckout" class="perigo">Fechar</button>
      </div>
    </form>
    <h2>Catálogo</h2>
    <div class="filtros">
      <input type="search" id="pesquisa" placeholder="Pesquisar por nome, marca ou modelo" aria-label="Pesquisar">
      <select id="filtro" aria-label="Categoria">
        <option value="">Todas as categorias</option><option value="carro">Carro</option><option value="portatil">Computador portátil</option><option value="torre">Computador torre</option>
      </select>
    </div>
    <div id="galeria" class="grelha"></div>
  </section>

  <section id="secEncomendas" class="caixa" hidden>
    <h2>Encomendas</h2>
    <p><small>Pagamentos em modo de demonstração: nenhum valor é cobrado.</small></p>
    <div id="encomendas"></div>
  </section>

  <section id="admin" class="caixa" hidden>
    <h2>Gestão de utilizadores</h2>
    <div id="utilizadores"></div>
  </section>
</main>
<footer>&copy; <?= date('Y') ?> PeçaCerta · Componentes para automóveis, portáteis e torres</footer>

<script>
const $ = s => document.querySelector(s);
let csrf = '', eu = null, pecas = [];
const CATEGORIAS = { carro: 'Carro', portatil: 'Computador portátil', torre: 'Computador torre' };

async function api(acao, dados) {
  const op = dados ? { method: 'POST', body: dados, headers: { 'X-CSRF-Token': csrf } } : {};
  const r = await fetch('api.php?acao=' + acao, op);
  const j = await r.json().catch(() => ({ erro: 'Resposta inválida do servidor.' }));
  if (!r.ok || j.erro) throw new Error(j.erro || 'Erro.');
  return j;
}
function avisar(msg, mau) { $('#aviso').textContent = msg; $('#aviso').className = mau ? 'mau' : 'bom'; }

// textContent evita XSS: o texto do utilizador nunca é interpretado como HTML
function el(tag, props = {}, ...filhos) {
  const e = Object.assign(document.createElement(tag), props);
  e.append(...filhos);
  return e;
}
function dadosDe(obj) { const f = new FormData(); for (const k in obj) f.append(k, obj[k]); return f; }

async function executar(fn) { try { await fn(); } catch (e) { avisar(e.message, true); } }

function limparForm() {
  const f = $('#formPeca');
  f.reset(); f.elements.id.value = ''; f.dataset.acao = 'criar';
  $('#tituloForm').textContent = 'Adicionar peça';
  $('#campoImagem').hidden = false; f.elements.imagem.required = true;
  $('#cancelar').hidden = true;
  carregarEditor([]);
}
function editar(p) {
  const f = $('#formPeca');
  limparForm(); f.dataset.acao = 'editar';
  for (const k of ['id', 'nome', 'categoria', 'marca', 'descricao', 'preco', 'stock']) f.elements[k].value = p[k];
  carregarEditor(opcoesDe(p));
  $('#tituloForm').textContent = 'Editar peça';
  $('#campoImagem').hidden = true; f.elements.imagem.required = false;
  $('#cancelar').hidden = false; f.scrollIntoView({ behavior: 'smooth' });
}
function cartao(p) {
  const c = el('article', { className: 'cartao' },
    el('div', { className: 'foto' }, el('img', { src: 'api.php?acao=ver&id=' + p.id, alt: p.nome })),
    el('h3', { textContent: p.nome }),
    el('small', { textContent: `${CATEGORIAS[p.categoria]} · ${p.marca}` }),
    el('p', { textContent: p.descricao }),
    opcoesDe(p).length ? el('p', { className: 'conf', textContent: 'Configurável: ' + opcoesDe(p).map(o => o.nome).join(' · ') }) : '',
    el('strong', { textContent: Number(p.preco).toLocaleString('pt-PT', { style: 'currency', currency: 'EUR' }) }),
    el('p', { textContent: p.stock > 0 ? `Em stock: ${p.stock}` : 'Esgotado' }));
  if (p.stock > 0) c.append(el('button', { textContent: 'Adicionar ao carrinho', onclick: () => adicionarAoCarrinho(p) }));
  if (eu.perfil === 'admin') {
    c.append(el('div', {},
      el('button', { textContent: 'Editar', onclick: () => editar(p) }),
      el('button', { textContent: 'Apagar', className: 'perigo', onclick: () => confirm('Apagar peça?') &&
        executar(async () => { await api('apagar', dadosDe({ id: p.id })); limparForm(); await atualizar(); }) })));
  }
  return c;
}
function opcoesDe(p) { return Array.isArray(p.opcoes) ? p.opcoes : []; }
const MODELOS = {
  ram: [['Capacidade', 'GB', '8, 16, 24, 32, 48, 64, 96, 128'], ['Densidade', 'Gbit', '8, 16'], ['Velocidade', 'MT/s', '4800, 5200, 5600, 6000, 6400, 7200']],
  portatil: [['Processador', '', 'Intel Core i5, Intel Core i7, AMD Ryzen 5, AMD Ryzen 7'], ['Memória RAM', 'GB', '8, 16, 32, 64'],
    ['Armazenamento SSD', 'GB', '256, 512, 1024, 2048'], ['Ecrã', 'polegadas', '13.3, 14, 15.6, 17.3'], ['Velocidade da RAM', 'MT/s', '3200, 4800, 5600']],
  torre: [['Processador', '', 'Intel Core i5, Intel Core i7, AMD Ryzen 5, AMD Ryzen 7'], ['Memória RAM', 'GB', '16, 32, 64, 128'], ['Velocidade da RAM', 'MT/s', '3200, 4800, 5600, 6000'],
    ['Armazenamento SSD', 'GB', '512, 1024, 2048, 4096'], ['Placa gráfica', '', 'Integrada, GeForce RTX 4060, GeForce RTX 4070, Radeon RX 7700']],
  carro: [['Posição', '', 'Dianteira, Traseira'], ['Estado', '', 'Nova, Recondicionada'], ['Garantia', 'meses', '12, 24, 36']],
};
function linhaOpcao(nome = '', unidade = '', valores = '') {
  const campo = (cls, ph, v, max) => el('input', { className: cls, placeholder: ph, value: v, maxLength: max, ariaLabel: ph });
  return el('div', { className: 'opcao' },
    campo('o-nome', 'Característica (ex.: Capacidade)', nome, 40), campo('o-un', 'Unidade', unidade, 10),
    campo('o-val', 'Valores separados por vírgula', valores, 400),
    el('button', { type: 'button', className: 'perigo', textContent: 'Remover', onclick: ev => ev.currentTarget.parentNode.remove() }));
}
function carregarEditor(lista) {
  $('#opcoesEditor').replaceChildren(...lista.map(o => Array.isArray(o)
    ? linhaOpcao(...o) : linhaOpcao(o.nome, o.unidade, Array.isArray(o.valores) ? o.valores.join(', ') : o.valores)));
}
function lerEditor() {
  const lista = [...document.querySelectorAll('#opcoesEditor .opcao')].map(r => ({
    nome: r.querySelector('.o-nome').value.trim(), unidade: r.querySelector('.o-un').value.trim(),
    valores: r.querySelector('.o-val').value.split(',').map(v => v.trim()).filter(Boolean) }));
  for (const o of lista) if (!o.nome || !o.valores.length) throw new Error('Preencha o nome e pelo menos um valor em cada característica (ou remova a linha).');
  return lista;
}
const euros = v => Number(v).toLocaleString('pt-PT', { style: 'currency', currency: 'EUR' });
// ---- Carrinho: guardado no navegador (um por utilizador). O servidor volta a validar tudo ao finalizar ----
let carrinho = [], carrinhoDe = null, passo = 1;
const chaveCarrinho = () => 'pecacerta_carrinho_' + eu.id;
const pecaDe = id => pecas.find(p => p.id === id);
const maxQtd = p => Math.min(p.stock, 100);
const subtotal = i => pecaDe(i.id).preco * i.quantidade;
const totalCarrinho = () => carrinho.reduce((s, i) => s + subtotal(i), 0);

function gravarCarrinho() {
  try { localStorage.setItem(chaveCarrinho(), JSON.stringify(carrinho)); } catch { /* sem armazenamento: o carrinho vive só nesta página */ }
  $('#nCarrinho').textContent = carrinho.reduce((s, i) => s + i.quantidade, 0);
}
function carregarCarrinho() {
  try {
    const l = JSON.parse(localStorage.getItem(chaveCarrinho()) || '[]');
    return Array.isArray(l) ? l.filter(i => i && Number.isInteger(i.id) && Number.isInteger(i.quantidade))
      .map(i => ({ id: i.id, quantidade: i.quantidade, cfg: i.cfg && typeof i.cfg === 'object' ? i.cfg : {} })) : [];
  } catch { return []; }
}
// Remove produtos apagados, limita ao stock atual e descarta escolhas que já não existem
function sincronizarCarrinho() {
  const vistos = new Set();
  carrinho = carrinho.filter(i => {
    const p = pecaDe(i.id);
    if (!p || vistos.has(i.id)) return false;
    vistos.add(i.id);
    i.quantidade = Math.min(i.quantidade, maxQtd(p));
    const cfg = {};
    for (const o of opcoesDe(p)) if (o.valores.includes(i.cfg[o.nome])) cfg[o.nome] = i.cfg[o.nome];
    i.cfg = cfg;
    return i.quantidade >= 1;
  });
}
function adicionarAoCarrinho(p) {
  const linha = carrinho.find(i => i.id === p.id);
  if (linha) {
    if (linha.quantidade >= maxQtd(p)) return avisar('Já tem no carrinho todo o stock disponível deste produto.', true);
    linha.quantidade++;
  } else carrinho.push({ id: p.id, quantidade: 1, cfg: {} });
  gravarCarrinho();
  if (!$('#formCheckout').hidden) { renderItens(); if (passo === 3) renderResumo(); }
  avisar(`"${p.nome}" adicionado ao carrinho.`);
}

function atualizarTotalItens() {
  const t = $('#totalItens');
  if (t) t.textContent = 'Total: ' + euros(totalCarrinho());
}
function linhaCarrinho(i) {
  const p = pecaDe(i.id), ops = opcoesDe(p);
  const sub = el('strong', { textContent: euros(subtotal(i)) });
  const qtd = el('input', { type: 'number', min: 1, max: maxQtd(p), step: 1, value: i.quantidade, required: true, ariaLabel: 'Quantidade de ' + p.nome });
  qtd.oninput = () => {
    const v = Number(qtd.value);
    if (Number.isInteger(v) && v >= 1 && v <= maxQtd(p)) {
      i.quantidade = v; gravarCarrinho(); sub.textContent = euros(subtotal(i)); atualizarTotalItens();
    }
  };
  const campos = ops.map(o => {
    const s = el('select', { required: true }, el('option', { value: '', textContent: 'Selecione...', disabled: true }),
      ...o.valores.map(v => el('option', { value: v, textContent: o.unidade ? `${v} ${o.unidade}` : v })));
    s.value = i.cfg[o.nome] ?? '';
    s.onchange = () => { i.cfg[o.nome] = s.value; gravarCarrinho(); };
    return el('label', {}, o.nome, s);
  });
  return el('div', { className: 'item' },
    el('div', { className: 'item-topo' },
      el('div', {}, el('h3', { textContent: p.nome }), el('small', { textContent: `${euros(p.preco)} por unidade · stock ${p.stock}` })),
      el('button', { type: 'button', className: 'perigo', textContent: 'Remover',
        onclick: () => { carrinho = carrinho.filter(x => x !== i); gravarCarrinho(); renderItens(); } })),
    el('div', { className: 'grelha2' }, el('label', {}, 'Quantidade', qtd), ...campos),
    ops.length ? '' : el('p', { className: 'ajuda', textContent: 'Este produto não tem características para escolher.' }),
    el('p', {}, 'Subtotal: ', sub));
}
function renderItens() {
  const caixa = $('#itensCarrinho');
  if (!carrinho.length) {
    caixa.replaceChildren(el('p', { textContent: 'O carrinho está vazio. Feche esta janela e adicione produtos do catálogo.' }));
    return;
  }
  caixa.replaceChildren(...carrinho.map(linhaCarrinho), el('p', { className: 'total', id: 'totalItens' }));
  atualizarTotalItens();
}
function renderResumo() {
  const f = $('#formCheckout').elements, cp = f.codigo_postal.value, ilhas = cp[0] === '9';
  $('#resumo').replaceChildren(
    el('h3', { textContent: 'Resumo da encomenda' }),
    ...carrinho.map(i => {
      const p = pecaDe(i.id);
      const cfg = opcoesDe(p).map(o => `${o.nome}: ${i.cfg[o.nome]}${o.unidade ? ' ' + o.unidade : ''}`).join(' · ');
      return el('p', { textContent: `${i.quantidade} × ${p.nome}${cfg ? ' (' + cfg + ')' : ''} · ${euros(subtotal(i))}` });
    }),
    el('p', { textContent: `Entrega para: ${f.destinatario.value}, ${f.rua.value}, n.º ${f.numero.value} ${f.andar.value}, ${cp} ${f.localidade.value}` }),
    el('p', { textContent: `Entrega estimada: ${ilhas ? 7 : 3} dias (${ilhas ? 'ilhas' : 'continente'})` }),
    el('p', { className: 'total', textContent: 'Total a pagar: ' + euros(totalCarrinho()) }));
}

// ---- Passos do checkout: 1 Morada · 2 Características · 3 Pagamento ----
function mostrarPasso(n) {
  passo = n;
  document.querySelectorAll('#formCheckout .passo').forEach(p => p.hidden = Number(p.dataset.passo) !== n);
  document.querySelectorAll('#formCheckout .passos li').forEach(li => {
    const k = Number(li.dataset.passo);
    li.classList.toggle('ativo', k === n); li.classList.toggle('feito', k < n);
  });
  $('#voltar').hidden = n === 1; $('#avancar').hidden = n === 3; $('#confirmar').hidden = n !== 3;
  if (n === 3) renderResumo();
  $('#formCheckout').scrollIntoView({ behavior: 'smooth' });
}
// Valida só os campos do passo indicado; se algum falhar, mostra esse passo e o aviso do navegador
function validarPasso(n) {
  if (n === 2 && !carrinho.length) { mostrarPasso(2); avisar('O carrinho está vazio.', true); return false; }
  const campo = [...document.querySelectorAll(`#formCheckout .passo[data-passo="${n}"] :is(input, select)`)].find(c => !c.checkValidity());
  if (!campo) return true;
  if (passo !== n) mostrarPasso(n);
  campo.reportValidity();
  return false;
}
function abrirCheckout() {
  if (!carrinho.length) return avisar('O carrinho está vazio. Adicione produtos do catálogo.', true);
  $('#formCheckout').hidden = false; renderItens(); mostrarPasso(1);
}
function tempoRestante(e) {
  if (e.estado === 'entregue') return 'Entregue';
  if (e.estado === 'cancelada') return 'Cancelada';
  const ms = new Date(e.entrega_prevista.replace(' ', 'T') + 'Z') - Date.now();
  if (ms <= 0) return 'Prazo previsto terminado, a aguardar confirmação da entrega';
  const m = Math.floor(ms / 60000);
  return `Chega em ${Math.floor(m / 1440)} dias, ${Math.floor(m / 60) % 24} horas e ${m % 60} minutos (estimativa)`;
}
function atualizarTempos() {
  document.querySelectorAll('.tempo').forEach(x => x.textContent = tempoRestante(x.dados));
}
const METODOS = { mbway: 'MB WAY', multibanco: 'Multibanco', cobranca: 'À cobrança' };
function linhaEncomenda(e) {
  const tempo = el('strong', { className: 'tempo', textContent: tempoRestante(e) });
  tempo.dados = e;
  const cfg = Array.isArray(e.configuracao) ? e.configuracao : [];
  const linha = el('div', { className: 'utilizador' },
    el('p', { textContent: `#${e.id} · ${e.quantidade} × ${e.peca_nome} · ${euros(e.total)} · ${METODOS[e.pagamento]} · ${e.estado}` }),
    el('p', { textContent: `${e.destinatario}, ${e.rua}, n.º ${e.numero} ${e.andar}, ${e.codigo_postal} ${e.localidade} · Tel. ${e.telefone}` }),
    cfg.length ? el('p', { className: 'cfg', textContent: cfg.map(c => `${c.nome}: ${c.valor}${c.unidade ? ' ' + c.unidade : ''}`).join(' · ') }) : '',
    tempo, el('br'));
  const accao = (nome, dados) => executar(async () => { const r = await api(nome, dadosDe(dados)); await atualizar(); avisar(r.ok); });
  if (e.utilizador_id == eu.id && e.estado === 'pendente' && e.pagamento !== 'cobranca') {
    linha.append(el('button', { textContent: 'Pagar (simulação)', onclick: () => accao('pagar', { id: e.id }) }));
  }
  if (eu.perfil === 'admin' && !['entregue', 'cancelada'].includes(e.estado)) {
    for (const [estado, texto] of [['enviada', 'Marcar enviada'], ['entregue', 'Marcar entregue'], ['cancelada', 'Cancelar']]) {
      linha.append(el('button', { textContent: texto, onclick: () => accao('estado_encomenda', { id: e.id, estado }) }));
    }
  }
  return linha;
}
// Carrossel: 5 produtos ao acaso, novo sorteio quando o catálogo ganha ou perde produtos
let destaques = [], indice = 0, assinatura = '', relogio;
function sortear(lista, n) {
  const c = [...lista];
  for (let i = c.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [c[i], c[j]] = [c[j], c[i]];
  }
  return c.slice(0, n).map(p => p.id);
}
function verSlide(i) {
  const lista = destaques.map(id => pecas.find(p => p.id === id)).filter(Boolean);
  $('#carrossel').hidden = !lista.length;
  if (!lista.length) return;
  indice = (i + lista.length) % lista.length;
  const p = lista[indice];
  const fig = $('#carrossel figure');
  fig.classList.remove('troca'); void fig.offsetWidth; fig.classList.add('troca');
  $('#slideImg').src = 'api.php?acao=ver&id=' + p.id; $('#slideImg').alt = p.nome;
  $('#slideNome').textContent = p.nome;
  $('#slideInfo').textContent = `${CATEGORIAS[p.categoria]} · ${p.marca} · ${euros(p.preco)}`;
  $('#pontos').replaceChildren(...lista.map((_, n) => el('button', { type: 'button', className: n === indice ? 'ativo' : '',
    ariaLabel: 'Imagem ' + (n + 1), onclick: () => rodar(n) })));
}
function rodar(i) {
  verSlide(i);
  clearInterval(relogio);
  relogio = setInterval(() => verSlide(indice + 1), 5000);
}
function atualizarCarrossel() {
  const atual = pecas.map(p => p.id).join();
  if (atual !== assinatura) { assinatura = atual; destaques = sortear(pecas, 5); indice = 0; }
  rodar(indice);
}
function mostrar() {
  const t = $('#pesquisa').value.trim().toLowerCase(), cat = $('#filtro').value;
  const lista = pecas.filter(p => (!cat || p.categoria === cat) && `${p.nome} ${p.marca} ${p.descricao}`.toLowerCase().includes(t));
  $('#galeria').replaceChildren(...(lista.length ? lista.map(cartao) : [el('p', { textContent: 'Nenhuma peça encontrada.' })]));
}
function linhaUtilizador(u) {
  const linha = el('div', { className: 'utilizador' }, el('span', { textContent: `${u.nome} (${u.email}): ${u.perfil}` }));
  if (u.id != eu.id) {
    const novo = u.perfil === 'admin' ? 'utilizador' : 'admin';
    linha.append(
      el('button', { textContent: 'Tornar ' + novo, onclick: () =>
        executar(async () => { await api('perfil', dadosDe({ id: u.id, perfil: novo })); await atualizar(); }) }),
      el('button', { textContent: 'Apagar', className: 'perigo', onclick: () => confirm('Apagar conta?') &&
        executar(async () => { await api('apagar_utilizador', dadosDe({ id: u.id })); await atualizar(); }) }));
  }
  return linha;
}

async function atualizar() {
  const e = await api('estado');
  csrf = e.csrf; eu = e.utilizador;
  $('#visitante').hidden = !!eu;
  $('#area').hidden = $('#conta').hidden = !eu;
  $('#admin').hidden = eu?.perfil !== 'admin';
  $('#secEncomendas').hidden = !eu;
  $('#galeria').replaceChildren(); $('#utilizadores').replaceChildren(); $('#encomendas').replaceChildren();
  $('#formCheckout').hidden = true;
  if (!eu) { carrinho = []; carrinhoDe = null; return; }
  $('#quem').textContent = `${eu.nome} (${eu.perfil})`;
  $('#formPeca').hidden = eu.perfil !== 'admin';
  pecas = (await api('listar')).pecas;
  if (carrinhoDe !== eu.id) { carrinhoDe = eu.id; carrinho = carregarCarrinho(); }
  sincronizarCarrinho(); gravarCarrinho();
  $('#galeria').classList.add('anim');
  mostrar();
  atualizarCarrossel();
  const enc = (await api('encomendas')).encomendas;
  $('#encomendas').append(...(enc.length ? enc.map(linhaEncomenda) : [el('p', { textContent: 'Ainda não há encomendas.' })]));
  if (eu.perfil === 'admin') $('#utilizadores').append(...(await api('utilizadores')).utilizadores.map(linhaUtilizador));
}

document.querySelectorAll('form[data-acao]').forEach(f => f.addEventListener('submit', ev => {
  ev.preventDefault();
  executar(async () => {
    const ficheiro = f.elements.imagem?.files[0];
    if (ficheiro && ficheiro.size > 5 * 1024 * 1024) throw new Error('A imagem excede 5 MB.');
    if (f.getAttribute('id') === 'formPeca') f.elements.opcoes.value = JSON.stringify(lerEditor());
    const r = await api(f.dataset.acao, new FormData(f));
    if (f.getAttribute('id') === 'formPeca') limparForm(); else f.reset();
    await atualizar(); avisar(r.ok);
  });
}));
$('#cancelar').onclick = limparForm;
$('#maisOpcao').onclick = () => $('#opcoesEditor').append(linhaOpcao());
$('#modelo').onchange = ev => {
  const m = MODELOS[ev.target.value]; ev.target.value = '';
  if (m && (!$('#opcoesEditor').children.length || confirm('Substituir as características atuais pelo modelo?'))) carregarEditor(m);
};
$('#abrirCarrinho').onclick = abrirCheckout;
$('#fecharCheckout').onclick = () => $('#formCheckout').hidden = true;
$('#voltar').onclick = () => mostrarPasso(passo - 1);
$('#avancar').onclick = () => { if (validarPasso(passo)) mostrarPasso(passo + 1); };
$('#formCheckout').addEventListener('submit', ev => {
  ev.preventDefault();
  executar(async () => {
    // Enter nos passos 1 e 2 avança em vez de submeter
    if (passo < 3) { if (validarPasso(passo)) mostrarPasso(passo + 1); return; }
    for (const n of [1, 2, 3]) if (!validarPasso(n)) return;
    const f = ev.currentTarget;
    const dados = new FormData(f);
    dados.append('itens', JSON.stringify(carrinho.map(i => ({ id: i.id, quantidade: i.quantidade, configuracao: i.cfg }))));
    const r = await api('encomendar', dados);
    carrinho = []; gravarCarrinho(); f.reset(); f.hidden = true;
    await atualizar(); avisar(r.ok);
  });
});
setInterval(atualizarTempos, 30000);
$('#anterior').onclick = () => rodar(indice - 1);
$('#seguinte').onclick = () => rodar(indice + 1);
$('#pesquisa').oninput = $('#filtro').onchange = () => { $('#galeria').classList.remove('anim'); mostrar(); };
if (matchMedia('(prefers-reduced-motion: reduce)').matches) $('#fundo')?.pause();
$('#sair').onclick = () => executar(async () => { await api('logout', new FormData()); limparForm(); await atualizar(); avisar('Sessão terminada.'); });
executar(atualizar);
</script>
</body>
</html>