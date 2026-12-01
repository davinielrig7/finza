<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "simulador";
$titulo = "Simulador";
$css_extra = ["css/simulador.css"];
$body_class = "pagina-simulador";
include __DIR__ . "/partials/topo.php";
?>


    <!-- 1 -->
    <section class="sim-card">
        <div class="sec-h"><span class="n">1</span>
            <div><h2>O que você quer avaliar?</h2></div>
        </div>
        <div class="decisoes" id="decisoes"></div>
    </section>

    <!-- 2 e 3 -->
    <div class="grid-2">

        <section class="sim-card">
            <div class="sec-h"><span class="n">2</span>
                <div><h2>Dados da decisão</h2><p id="etapa2Desc"></p></div>
                <span class="tag tag-informado">informado por você</span>
            </div>
            <div class="form-grid" id="camposDecisao"></div>
        </section>

        <section class="sim-card">
            <div class="sec-h"><span class="n">3</span>
                <div><h2>Dados reais da empresa</h2><p>Só leitura. Nada é alterado.</p></div>
                <span class="tag tag-banco">banco de dados</span>
            </div>
            <div id="dadosReais" class="dados-reais">Carregando...</div>

            <div class="base-projecao">
                <label for="baseProj">Base para projetar o saldo de caixa</label>
                <select id="baseProj">
                    <option value="compromissos">Compromissos já cadastrados</option>
                    <option value="media">Média histórica mensal</option>
                    <option value="nenhuma">Só o impacto da decisão</option>
                </select>
            </div>
        </section>
    </div>

    <!-- 4 + 5 -->
    <section class="sim-card" style="margin-top:18px">
        <div class="sec-h"><span class="n">4</span>
            <div><h2>Resultado</h2><p>Estimativas calculadas a partir dos dados acima. Não são previsões garantidas.</p></div>
            <span class="tag tag-estimado">estimado</span>
        </div>

        <div id="recomendacao" class="recomendacao"></div>

        <div class="cenarios" id="cenarios"></div>

        <details>
            <summary>Ajustar premissas dos cenários <small>(editáveis, são hipóteses e não previsões)</small></summary>
            <div class="tabela-scroll">
            <table class="tabela-premissas">
                <thead>
                    <tr>
                        <th>Cenário</th>
                        <th>Receita realizada (% do informado)</th>
                        <th>Custos realizados (% do informado)</th>
                        <th>Atraso extra da receita (meses)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-cen="pessimista"><td><span class="pill pill-pess">Pessimista</span></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="70" class="ass-receita" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="115" class="ass-custo" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="60" step="1" placeholder="0" value="1" class="ass-atraso" data-min="0" data-max="60" data-kind="int"></td></tr>
                    <tr data-cen="esperado"><td><span class="pill pill-esp">Esperado</span></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="100" class="ass-receita" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="100" class="ass-custo" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="60" step="1" placeholder="0" value="0" class="ass-atraso" data-min="0" data-max="60" data-kind="int"></td></tr>
                    <tr data-cen="otimista"><td><span class="pill pill-otim">Otimista</span></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="115" class="ass-receita" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="500" step="1" placeholder="0" value="95" class="ass-custo" data-min="0" data-max="500" data-kind="int"></td>
                        <td><input type="number" min="0" max="60" step="1" placeholder="0" value="0" class="ass-atraso" data-min="0" data-max="60" data-kind="int"></td></tr>
                </tbody>
            </table>
            </div>
            <p class="nota">Esses percentuais são pontos de partida sugeridos. Altere-os para testar outras hipóteses.</p>
        </details>

        <details>
            <summary>Ver todos os números</summary>
            <div class="tabela-scroll"><table class="tabela-resultado" id="tabelaResultado"></table></div>
        </details>

        <div class="bloco">
            <h3 class="sub">Resultado incremental acumulado por mês</h3>
            <div id="grafico" class="grafico"></div>
        </div>

        <div class="duas-colunas">
            <div>
                <h3 class="sub">O que precisa acontecer para ser viável</h3>
                <ul id="condicoes" class="lista"></ul>
            </div>
            <div>
                <h3 class="sub">Principais riscos</h3>
                <ul id="riscos" class="lista lista-risco"></ul>
                <h3 class="sub" style="margin-top:18px">Ainda precisa ser confirmado</h3>
                <ul id="confirmar" class="lista"></ul>
            </div>
        </div>

        <p class="nota" style="margin-top:22px">
            <b>Resultado incremental</b>: efeito só da decisão (receita adicional − custos adicionais − investimento).
            <b>Lucro estimado</b>: receita − custos do período, sem o investimento.
            <b>Saldo de caixa projetado</b>: saldo conhecido + base escolhida + resultado incremental.
            Impostos e custos não informados não estão incluídos.
        </p>
    </section>

</main>

<script>
/* =========================================================
   FINZA - SIMULADOR
   - Lê dados reais (somente leitura) em backend/simulacao.php
   - Calcula tudo no navegador; nada é gravado no banco
========================================================= */

let REAL = null;          // dados do banco
let decisaoAtual = 'contratar';

const $ = (id) => document.getElementById(id);

function moeda(v) {
    return Number(v || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function esc(t) {
    const d = document.createElement('div');
    d.textContent = t == null ? '' : String(t);
    return d.innerHTML;
}

function nomeMes(ym) {
    const [a, m] = ym.split('-');
    const n = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    return n[Number(m) - 1] + '/' + a.slice(2);
}

function tag(tipo) {
    const t = {
        banco: ['tag-banco', 'banco de dados'],
        informado: ['tag-informado', 'informado'],
        estimado: ['tag-estimado', 'estimado']
    }[tipo];
    return `<span class="tag ${t[0]}">${t[1]}</span>`;
}

/* =========================================================
   CONFIGURAÇÃO DAS DECISÕES
========================================================= */

/* Limites dos campos (ajuste aqui se precisar de outros valores) */
const LIMITE_MENSAL = 10_000_000;     // custos e receitas mensais (R$)
const LIMITE_UNICO  = 100_000_000;    // investimento, valor unitário, outros custos (R$)
const LIMITE_QTD    = 1000;           // quantidade de funcionários/equipamentos
const IDS_UNICOS    = ['invest', 'valorUn', 'outrosInv'];

function limiteMax(c) {
    if (c.max != null) return c.max;
    if (c.kind === 'money') return IDS_UNICOS.includes(c.id) ? LIMITE_UNICO : LIMITE_MENSAL;
    return LIMITE_QTD;
}

const COMUNS = [
    { id: 'meses', label: 'Período da análise (meses)', kind: 'int', def: 12, min: 1, max: 60 },
    { id: 'atraso', label: 'Meses até a receita começar', kind: 'int', def: 0, min: 0, max: 60, hint: 'Use 0 se a receita começa já no primeiro mês.' }
];

const DECISOES = {
    contratar: {
        nome: 'Contratar funcionários',
        desc: 'Informe o custo da nova equipe e, se houver, a receita adicional que ela deve gerar.',
        campos: [
            { id: 'qtd', label: 'Quantidade de funcionários', kind: 'int', def: 1, min: 1 },
            { id: 'custoUn', label: 'Custo mensal estimado por funcionário', kind: 'money', hint: 'Salário + encargos + benefícios.' },
            { id: 'custosAd', label: 'Custos adicionais mensais', kind: 'money', hint: 'Ferramentas, transporte, treinamento recorrente etc.' },
            { id: 'receita', label: 'Receita adicional esperada por mês (se houver)', kind: 'money' },
            { id: 'invest', label: 'Investimento inicial', kind: 'money', hint: 'Recrutamento, equipamentos, admissão.' }
        ],
        calc: v => ({ invest: v.invest, custo: v.qtd * v.custoUn + v.custosAd, receita: v.receita })
    },
    expandir: {
        nome: 'Expandir o negócio',
        desc: 'Informe o investimento, o custo mensal adicional e a receita incremental esperada.',
        campos: [
            { id: 'invest', label: 'Investimento inicial', kind: 'money' },
            { id: 'custo', label: 'Custo mensal adicional', kind: 'money' },
            { id: 'receita', label: 'Receita incremental esperada por mês', kind: 'money' }
        ],
        calc: v => ({ invest: v.invest, custo: v.custo, receita: v.receita })
    },
    equipamentos: {
        nome: 'Comprar equipamentos',
        desc: 'Informe o valor dos equipamentos, o custo de mantê-los e o ganho mensal esperado (receita ou economia).',
        campos: [
            { id: 'qtd', label: 'Quantidade de equipamentos', kind: 'int', def: 1, min: 1 },
            { id: 'valorUn', label: 'Valor unitário', kind: 'money' },
            { id: 'outrosInv', label: 'Outros custos de aquisição', kind: 'money', hint: 'Frete, instalação, impostos de compra.' },
            { id: 'custo', label: 'Custo mensal de uso/manutenção', kind: 'money' },
            { id: 'receita', label: 'Receita adicional ou economia por mês', kind: 'money' }
        ],
        calc: v => ({ invest: v.qtd * v.valorUn + v.outrosInv, custo: v.custo, receita: v.receita })
    },
    marketing: {
        nome: 'Investir em marketing',
        desc: 'Informe a verba da campanha e a receita adicional que você acredita que ela trará.',
        campos: [
            { id: 'invest', label: 'Investimento inicial (criação, setup, campanha pontual)', kind: 'money' },
            { id: 'custo', label: 'Verba mensal recorrente', kind: 'money' },
            { id: 'receita', label: 'Receita adicional esperada por mês', kind: 'money' }
        ],
        calc: v => ({ invest: v.invest, custo: v.custo, receita: v.receita })
    },
    unidade: {
        nome: 'Abrir uma nova unidade',
        desc: 'Informe o investimento de abertura, os custos mensais da unidade e a receita esperada.',
        campos: [
            { id: 'invest', label: 'Investimento inicial', kind: 'money', hint: 'Reforma, estoque inicial, licenças, caução.' },
            { id: 'custo', label: 'Custo mensal da unidade', kind: 'money', hint: 'Aluguel, equipe, contas, insumos.' },
            { id: 'receita', label: 'Receita esperada por mês da unidade', kind: 'money' }
        ],
        calc: v => ({ invest: v.invest, custo: v.custo, receita: v.receita })
    },
    custom: {
        nome: 'Simulação personalizada',
        desc: 'Defina livremente os valores da sua hipótese.',
        campos: [
            { id: 'rotulo', label: 'Nome da simulação', kind: 'text', def: '' },
            { id: 'invest', label: 'Investimento inicial', kind: 'money' },
            { id: 'custo', label: 'Custo adicional por mês', kind: 'money' },
            { id: 'receita', label: 'Receita adicional por mês', kind: 'money' }
        ],
        calc: v => ({ invest: v.invest, custo: v.custo, receita: v.receita })
    }
};

/* =========================================================
   ETAPA 1 e 2
========================================================= */

function montarDecisoes() {
    $('decisoes').innerHTML = Object.entries(DECISOES).map(([k, d]) =>
        `<button type="button" class="decisao${k === decisaoAtual ? ' ativa' : ''}" data-k="${k}">${esc(d.nome)}</button>`
    ).join('');

    $('decisoes').querySelectorAll('.decisao').forEach(b =>
        b.addEventListener('click', () => {
            decisaoAtual = b.dataset.k;
            montarDecisoes();
            montarCampos();
            renderDadosReais();
            calcular();
        })
    );
}

function campoHTML(c) {
    const max = limiteMax(c), min = c.min ?? 0;
    const fmtMax = c.kind === 'money'
        ? 'R$ ' + max.toLocaleString('pt-BR')
        : max.toLocaleString('pt-BR');
    const textoDica = [c.hint, c.kind === 'text' ? '' : `Máx.: ${fmtMax}`].filter(Boolean).join(' ');
    const dica = textoDica ? `<small class="dica">${esc(textoDica)}</small>` : '';
    const valor = c.def ? c.def : '';                 // zero aparece vazio (placeholder "0")

    if (c.kind === 'money') {
        return `<div class="campo"><label>${esc(c.label)}</label>
            <div class="input-money"><span>R$</span>
            <input type="number" inputmode="decimal" min="0" max="${max}" step="0.01" placeholder="0" value="${valor}"
                   data-campo="${c.id}" data-kind="money" data-min="0" data-max="${max}"></div>${dica}</div>`;
    }
    if (c.kind === 'text') {
        return `<div class="campo campo-full"><label>${esc(c.label)}</label>
            <input type="text" maxlength="60" value="${esc(c.def ?? '')}" data-campo="${c.id}" placeholder="Ex: Parceria com fornecedor X"></div>`;
    }
    return `<div class="campo"><label>${esc(c.label)}</label>
        <input type="number" inputmode="numeric" min="${min}" max="${max}" step="1" placeholder="${c.def ?? min}" value="${valor}"
               data-campo="${c.id}" data-kind="int" data-min="${min}" data-max="${max}">${dica}</div>`;
}

/* Proteções de todos os campos numéricos:
   - limite máximo (trava ao digitar/colar)
   - sem e, +, - ; inteiros sem decimais; dinheiro com no máx. 2 casas
   - campo com 0 abre vazio ao clicar; scroll do mouse não altera o valor */
function limitar(i) {
    let s = i.value;
    if (s === '') return;
    const max = Number(i.dataset.max);

    const semZeros = s.replace(/^0+(?=\d)/, '');          // 007 -> 7 ; 0000 -> 0
    if (semZeros !== s) { s = semZeros; i.value = s; }

    if (i.dataset.kind === 'money') {
        const [a, b = ''] = s.split('.');
        if (b.length > 2) { s = a + '.' + b.slice(0, 2); i.value = s; }
    } else if (s.includes('.')) {
        s = s.split('.')[0]; i.value = s;
    }

    const n = Number(s);
    if (!Number.isFinite(n) || n > max) {
        i.value = String(max);
        i.classList.add('limite');
        i.title = 'Valor máximo permitido: ' + max.toLocaleString('pt-BR');
        clearTimeout(i._t);
        i._t = setTimeout(() => i.classList.remove('limite'), 1500);
    } else if (n < 0) {
        i.value = '0';
    }
}

function prepararInput(i) {
    const min = Number(i.dataset.min || 0);

    i.addEventListener('keydown', e => {
        if (['e', 'E', '+', '-'].includes(e.key)) e.preventDefault();
        if (i.dataset.kind === 'int' && (e.key === '.' || e.key === ',')) e.preventDefault();
    });
    i.addEventListener('wheel', () => i.blur(), { passive: true });
    i.addEventListener('focus', () => {
        if (i.value !== '' && Number(i.value) === 0) i.value = '';
        else i.select();
    });
    i.addEventListener('input', () => limitar(i));
    i.addEventListener('blur', () => {
        if (i.value !== '' && Number(i.value) < min) { i.value = String(min); calcular(); }
    });
}

function montarCampos() {
    const d = DECISOES[decisaoAtual];
    $('etapa2Desc').textContent = d.desc;
    $('camposDecisao').innerHTML = [...d.campos, ...COMUNS].map(campoHTML).join('');
    $('camposDecisao').querySelectorAll('input[type=number]').forEach(prepararInput);
    $('camposDecisao').querySelectorAll('input').forEach(i => i.addEventListener('input', calcular));
}

function lerValores() {
    const v = {};
    $('camposDecisao').querySelectorAll('[data-campo]').forEach(i => {
        if (i.type === 'text') { v[i.dataset.campo] = i.value; return; }
        const min = Number(i.dataset.min || 0), max = Number(i.dataset.max);
        let n = Number(i.value);
        if (!Number.isFinite(n)) n = 0;
        v[i.dataset.campo] = Math.min(Math.max(n, min), max);   // garante coerência mesmo se o input for burlado
    });
    v.meses = Math.max(1, Math.round(v.meses || 1));
    v.atraso = Math.max(0, Math.round(v.atraso || 0));
    return v;
}

/* =========================================================
   ETAPA 3 - DADOS REAIS
========================================================= */

async function carregarReal() {
    try {
        const r = await fetch('backend/simulacao.php', { credentials: 'same-origin' });
        const j = await r.json();
        if (!j.sucesso) throw new Error(j.mensagem || 'Não foi possível carregar os dados.');
        REAL = j.dados;
    } catch (e) {
        REAL = null;
        $('dadosReais').innerHTML =
            `<div class="aviso">Não foi possível carregar os dados da empresa (${esc(e.message)}). ` +
            `A simulação continua funcionando apenas com os valores informados, sem saldo projetado.</div>`;
    }
    renderDadosReais();
    calcular();
}

function item(rotulo, valor, origem, obs) {
    return `<div class="real-item"><div class="real-linha"><span>${esc(rotulo)}</span><strong>${valor}</strong></div>
        ${obs ? `<small>${esc(obs)}</small>` : ''}</div>`;
}

function renderDadosReais() {
    if (!REAL) return;
    const R = REAL, h = [];

    if (!R.tem_movimento) {
        h.push(`<div class="aviso">Ainda não há receitas recebidas nem despesas pagas cadastradas. Sem esse histórico não é possível calcular o saldo de caixa projetado.</div>`);
    }

    h.push('<div class="real-grid">');
    h.push(item('Saldo de caixa conhecido',
        R.saldo_conhecido === null ? 'Indisponível' : moeda(R.saldo_conhecido), 'banco',
        'Total recebido − total pago cadastrados. Não inclui saldo bancário inicial.'));
    h.push(item('Receita média mensal',
        R.media_receita === null ? 'Sem histórico' : moeda(R.media_receita), 'banco',
        R.meses_historico ? `Média de ${R.meses_historico} mês(es) fechado(s) com movimento.` : 'Nenhum mês fechado com receita recebida.'));
    h.push(item('Despesa média mensal',
        R.media_despesa === null ? 'Sem histórico' : moeda(R.media_despesa), 'banco',
        R.meses_historico ? `Média de ${R.meses_historico} mês(es) fechado(s) com movimento.` : 'Nenhum mês fechado com despesa paga.'));
    h.push(item('A receber (pendente)', moeda(R.a_receber.total), 'banco',
        R.a_receber.qtd_vencidas ? `${R.a_receber.qtd_vencidas} vencida(s): ${moeda(R.a_receber.vencido)}.` : `${R.a_receber.qtd} lançamento(s).`));
    h.push(item('A pagar (pendente)', moeda(R.a_pagar.total), 'banco',
        R.a_pagar.qtd_vencidas ? `${R.a_pagar.qtd_vencidas} vencida(s): ${moeda(R.a_pagar.vencido)}.` : `${R.a_pagar.qtd} lançamento(s).`));

    if (R.funcionarios.disponivel) {
        h.push(item('Folha de funcionários cadastrada', moeda(R.funcionarios.custo_mensal), 'banco',
            `${R.funcionarios.quantidade} funcionário(s) ativo(s).`));
    } else {
        h.push(item('Folha de funcionários cadastrada', 'Não disponível', 'banco',
            'O cadastro de funcionários ainda não foi encontrado; informe os custos manualmente.'));
    }
    h.push('</div>');

    $('dadosReais').innerHTML = h.join('');
}

/* =========================================================
   ETAPA 4/5 - CÁLCULO
========================================================= */

function premissas() {
    const o = {};
    const lim = (el) => {
        const n = Number(el.value);
        return Math.min(Math.max(Number.isFinite(n) ? n : 0, 0), Number(el.dataset.max));
    };
    document.querySelectorAll('.tabela-premissas tbody tr').forEach(tr => {
        o[tr.dataset.cen] = {
            receita: lim(tr.querySelector('.ass-receita')) / 100,
            custo: lim(tr.querySelector('.ass-custo')) / 100,
            atraso: Math.round(lim(tr.querySelector('.ass-atraso')))
        };
    });
    return o;
}

function baseProjecao(meses) {
    const modo = $('baseProj').value;
    const out = new Array(meses).fill(0);
    if (!REAL || REAL.saldo_conhecido === null || modo === 'nenhuma') return { modo, vetor: out, ok: !!REAL && REAL.saldo_conhecido !== null };

    if (modo === 'media') {
        if (REAL.media_receita === null && REAL.media_despesa === null) return { modo, vetor: out, ok: false };
        const liq = (REAL.media_receita || 0) - (REAL.media_despesa || 0);
        for (let i = 0; i < meses; i++) out[i] = liq;
        return { modo, vetor: out, ok: true };
    }
    for (let i = 0; i < meses; i++) {
        const c = REAL.compromissos[i];
        out[i] = c ? (c.receber - c.pagar) : 0;
    }
    return { modo, vetor: out, ok: true };
}

function simular(p, ass, meses, atrasoBase, base) {
    const custoM = p.custo * ass.custo;
    const recM = p.receita * ass.receita;
    const atraso = atrasoBase + ass.atraso;

    let cum = 0, totRec = 0, totCusto = 0, payback = null;
    let saldo = REAL && REAL.saldo_conhecido !== null ? REAL.saldo_conhecido : null;
    let minSaldo = saldo, baseCum = 0;
    const curva = [], saldos = [];

    for (let m = 1; m <= meses; m++) {
        const rec = m > atraso ? recM : 0;
        const inv = m === 1 ? p.invest : 0;
        const fluxo = rec - custoM - inv;

        totRec += rec;
        totCusto += custoM;
        cum += fluxo;
        curva.push(cum);

        if (payback === null && cum >= 0 && (p.invest > 0 || totRec > 0)) payback = m;

        if (saldo !== null && base.ok) {
            baseCum += base.vetor[m - 1];
            const s = REAL.saldo_conhecido + baseCum + cum;
            saldos.push(s);
            if (minSaldo === null || s < minSaldo) minSaldo = s;
        }
    }

    const temSaldo = saldos.length > 0;
    return {
        invest: p.invest, custoM, recM, atraso,
        impactoMensal: recM - custoM,
        lucro: totRec - totCusto,
        acumulado: cum,
        payback,
        curva,
        saldoFinal: temSaldo ? saldos[saldos.length - 1] : null,
        saldoMin: temSaldo ? Math.min(...saldos) : null
    };
}

function calcular() {
    const v = lerValores();
    const d = DECISOES[decisaoAtual];
    const p = d.calc(v);
    const ass = premissas();
    const base = baseProjecao(v.meses);

    const res = {
        pessimista: simular(p, ass.pessimista, v.meses, v.atraso, base),
        esperado: simular(p, ass.esperado, v.meses, v.atraso, base),
        otimista: simular(p, ass.otimista, v.meses, v.atraso, base)
    };

    renderTabela(res, v, base, ass);
    renderGrafico(res, v.meses);
    renderRecomendacao(res, p, v, base);
    renderCondicoes(res, p, v, ass);
}

function cls(n) { return n > 0 ? 'positivo' : (n < 0 ? 'negativo' : ''); }

function renderTabela(res, v, base, ass) {
    const cols = [['pessimista', 'Pessimista', 'pess'], ['esperado', 'Esperado', 'esp'], ['otimista', 'Otimista', 'otim']];
    const semSaldo = 'Dados insuficientes';

    /* cartões resumo */
    $('cenarios').innerHTML = cols.map(([k, nome, c]) => {
        const r = res[k], a = ass[k];
        return `<div class="cen-card ${k === 'esperado' ? 'destaque' : ''}">
            <span class="pill pill-${c}">${nome}</span>
            <div class="cen-valor ${cls(r.acumulado)}">${moeda(r.acumulado)}</div>
            <div class="cen-rot">resultado incremental em ${v.meses} ${v.meses === 1 ? 'mês' : 'meses'}</div>
            <div class="cen-linha"><span>Impacto mensal</span><b class="${cls(r.impactoMensal)}">${moeda(r.impactoMensal)}</b></div>
            <div class="cen-linha"><span>Saldo projetado final</span><b class="${r.saldoFinal === null ? '' : cls(r.saldoFinal)}">${r.saldoFinal === null ? 'sem dados' : moeda(r.saldoFinal)}</b></div>
            <div class="cen-linha"><span>Investimento volta em</span><b>${r.payback ? 'mês ' + r.payback : 'não no período'}</b></div>
            <div class="cen-premissa">${Math.round(a.receita * 100)}% da receita · ${Math.round(a.custo * 100)}% dos custos${a.atraso ? ' · +' + a.atraso + ' mês(es) de atraso' : ''}</div>
        </div>`;
    }).join('');

    /* tabela completa */
    const linha = (rot, fn, colorir) =>
        `<tr><th>${esc(rot)}</th>` + cols.map(([k]) => {
            const r = fn(res[k]);
            const o = (r !== null && typeof r === 'object') ? r : { t: r, n: null };
            return `<td class="${colorir && o.n !== null ? cls(o.n) : ''}">${o.t}</td>`;
        }).join('') + '</tr>';
    const num = n => ({ t: moeda(n), n });

    let h = `<thead><tr><th></th><th>Pessimista</th><th>Esperado</th><th>Otimista</th></tr></thead><tbody>`;
    h += linha('Investimento inicial', r => moeda(r.invest));
    h += linha('Aumento dos custos mensais', r => moeda(r.custoM));
    h += linha('Receita adicional mensal', r => moeda(r.recM));
    h += linha('Receita começa no mês', r => r.recM > 0 ? String(r.atraso + 1) : '—');
    h += linha('Impacto mensal no caixa', r => num(r.impactoMensal), true);
    h += linha(`Lucro estimado (receita − custos, sem investimento)`, r => num(r.lucro), true);
    h += linha(`Resultado incremental acumulado (após investimento)`, r => num(r.acumulado), true);
    h += linha('Saldo de caixa projetado ao final', r => r.saldoFinal === null ? semSaldo : num(r.saldoFinal), true);
    h += linha('Menor saldo projetado no período', r => r.saldoMin === null ? semSaldo : num(r.saldoMin), true);
    h += '</tbody>';
    $('tabelaResultado').innerHTML = h;
}

function renderGrafico(res, meses) {
    const W = 760, H = 220, pl = 70, pr = 14, pt = 12, pb = 26;
    const series = [
        ['pessimista', '#ff4148'], ['esperado', '#ffffff'], ['otimista', '#00d084']
    ];
    let min = 0, max = 0;
    series.forEach(([k]) => res[k].curva.forEach(y => { min = Math.min(min, y); max = Math.max(max, y); }));
    if (max === min) { max += 1; min -= 1; }
    const x = i => pl + (meses === 1 ? 0 : i * (W - pl - pr) / (meses - 1));
    const y = val => pt + (max - val) * (H - pt - pb) / (max - min);

    let s = `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Resultado incremental acumulado">`;
    s += `<line x1="${pl}" x2="${W - pr}" y1="${y(0)}" y2="${y(0)}" stroke="rgba(255,255,255,.35)" stroke-dasharray="4 4"/>`;
    [max, 0, min].forEach(val => {
        s += `<text x="${pl - 6}" y="${y(val) + 4}" fill="#aaa" font-size="10" text-anchor="end">${esc(Math.round(val).toLocaleString('pt-BR'))}</text>`;
    });
    const passo = Math.max(1, Math.ceil(meses / 12));
    for (let i = 0; i < meses; i += passo) {
        s += `<text x="${x(i)}" y="${H - 8}" fill="#aaa" font-size="10" text-anchor="middle">${i + 1}</text>`;
    }
    series.forEach(([k, cor]) => {
        const pts = res[k].curva.map((val, i) => `${x(i)},${y(val)}`).join(' ');
        s += `<polyline points="${pts}" fill="none" stroke="${cor}" stroke-width="2"/>`;
    });
    s += '</svg>';
    s += `<div class="grafico-leg"><span><i style="background:#ff4148"></i>Pessimista</span><span><i style="background:#fff"></i>Esperado</span><span><i style="background:#00d084"></i>Otimista</span><span class="muted">Eixo X = mês · R$</span></div>`;
    $('grafico').innerHTML = s;
}

function renderRecomendacao(res, p, v, base) {
    const el = $('recomendacao');
    const { pessimista: pe, esperado: es, otimista: ot } = res;
    const temValores = p.invest > 0 || p.custo > 0 || p.receita > 0;
    const riscos = [], confirmar = [];

    if (!temValores) {
        el.className = 'recomendacao neutro';
        el.innerHTML = '<strong>Preencha os dados da decisão</strong><p>Informe valores no passo 2 para ver a análise.</p>';
        $('riscos').innerHTML = '';
        $('confirmar').innerHTML = '';
        return;
    }

    const caixaOk = es.saldoMin !== null;
    let nivel, titulo, texto;

    if (p.receita === 0) {
        nivel = 'alerta';
        titulo = 'Decisão sem receita associada';
        texto = 'Nenhuma receita adicional foi informada. O resultado será sempre um custo para a empresa; avalie se há benefícios não financeiros ou ganhos que ainda não foram quantificados.';
    } else if (es.acumulado < 0) {
        nivel = 'ruim';
        titulo = 'Não se sustenta com as premissas esperadas';
        texto = `No cenário esperado o resultado incremental em ${v.meses} meses é de ${moeda(es.acumulado)}. Veja abaixo o que precisaria mudar.`;
    } else if (caixaOk && pe.saldoMin < 0) {
        nivel = 'alerta';
        titulo = 'Viável no resultado, mas com risco de caixa';
        texto = 'O resultado esperado é positivo, porém no cenário pessimista o saldo projetado fica negativo em algum mês. Considere reduzir o investimento inicial, dividir o pagamento ou reservar caixa antes de assumir o compromisso.';
    } else if (pe.acumulado < 0) {
        nivel = 'alerta';
        titulo = 'Viável com cautela';
        texto = `O cenário esperado fecha positivo (${moeda(es.acumulado)}), mas o pessimista fecha em ${moeda(pe.acumulado)}. A decisão depende de a receita adicional se confirmar.`;
    } else {
        nivel = 'bom';
        titulo = 'Viável nas premissas informadas';
        texto = `Os três cenários fecham positivos no período (pessimista ${moeda(pe.acumulado)}). Isso vale apenas se as premissas se confirmarem; não é uma previsão garantida.`;
    }

    if (!caixaOk) {
        texto += ' Não foi possível projetar o saldo de caixa por falta de dados cadastrados; esta análise considera só o impacto da decisão.';
    }

    el.className = 'recomendacao ' + nivel;
    el.innerHTML = `<strong>${esc(titulo)}</strong><p>${esc(texto)}</p>`;

    /* ---------- riscos ---------- */
    if (p.receita > 0) riscos.push('A receita adicional é uma hipótese informada; se ela não se confirmar, o custo continua.');
    if (p.receita > 0 && v.atraso === 0) riscos.push('Assume que a receita começa já no primeiro mês; atrasos de início reduzem o resultado.');
    if (p.invest > 0 && es.payback === null && p.receita > 0) riscos.push(`O investimento não é recuperado dentro de ${v.meses} meses no cenário esperado.`);
    if (REAL) {
        if (REAL.a_pagar.qtd_vencidas > 0) riscos.push(`Já existem ${REAL.a_pagar.qtd_vencidas} despesa(s) vencida(s) (${moeda(REAL.a_pagar.vencido)}); novos compromissos aumentam a pressão sobre o caixa.`);
        if (REAL.a_receber.qtd_vencidas > 0) riscos.push(`Há ${REAL.a_receber.qtd_vencidas} receita(s) atrasada(s) (${moeda(REAL.a_receber.vencido)}); a empresa pode não receber tudo que conta receber.`);
        if (REAL.saldo_conhecido !== null && p.invest > 0 && p.invest > REAL.saldo_conhecido)
            riscos.push(`O investimento inicial (${moeda(p.invest)}) é maior que o saldo conhecido (${moeda(REAL.saldo_conhecido)}).`);
        if (REAL.media_receita && p.custo > 0 && p.custo > 0.2 * REAL.media_receita)
            riscos.push(`O custo mensal adicional equivale a ${Math.round(100 * p.custo / REAL.media_receita)}% da receita média mensal histórica.`);
        if (REAL.media_receita !== null && REAL.media_despesa !== null && REAL.media_receita - REAL.media_despesa <= 0)
            riscos.push('No histórico cadastrado, a empresa não gera sobra mensal; um novo custo fixo agrava essa situação.');
    }
    if (caixaOk && base.modo === 'compromissos')
        riscos.push('A projeção por compromissos cadastrados só enxerga lançamentos já registrados; receitas e despesas futuras ainda não lançadas não entram.');
    $('riscos').innerHTML = riscos.map(r => `<li>${esc(r)}</li>`).join('') || '<li>Nenhum risco específico identificado com os dados disponíveis.</li>';

    /* ---------- a confirmar ---------- */
    confirmar.push('Impostos e encargos sobre a receita adicional e sobre os custos.');
    confirmar.push('Se os custos informados estão completos (nenhum custo oculto).');
    if (p.receita > 0) confirmar.push('Que toda a receita adicional será de fato recebida (inadimplência e prazo de recebimento).');
    if (!REAL || REAL.saldo_conhecido === null) confirmar.push('Saldo de caixa real: cadastre receitas recebidas e despesas pagas para habilitar o saldo projetado.');
    else confirmar.push('Saldo bancário real: o saldo conhecido considera apenas o que foi cadastrado no Finza.');
    if (REAL && REAL.meses_historico < 3) confirmar.push(`Histórico curto (${REAL.meses_historico} mês(es) fechado(s)): médias mensais podem não representar a rotina da empresa.`);
    if (decisaoAtual === 'contratar' && REAL && !REAL.funcionarios.disponivel) confirmar.push('Folha atual de funcionários: o cadastro ainda não está disponível para comparação.');
    $('confirmar').innerHTML = confirmar.map(r => `<li>${esc(r)}</li>`).join('');
}

function renderCondicoes(res, p, v, ass) {
    const c = [];
    const es = res.esperado, a = ass.esperado;
    const mesesAtivos = v.meses - es.atraso;
    const fatorRec = a.receita || 1;

    if (p.custo > 0 || p.invest > 0) {
        if (mesesAtivos > 0) {
            const minRealizada = (es.custoM * v.meses + p.invest) / mesesAtivos;
            const minInformada = minRealizada / fatorRec;
            c.push(`Receita adicional mínima para empatar em ${v.meses} meses: ${moeda(minRealizada)} por mês (realizada)` +
                (fatorRec !== 1 ? `, o que equivale a ${moeda(minInformada)} nas premissas informadas.` : '.'));
            if (es.recM > 0) {
                const margem = (1 - minRealizada / es.recM) * 100;
                c.push(margem >= 0
                    ? `A receita realizada pode ficar até ${margem.toFixed(0)}% abaixo do esperado antes de o resultado no período ficar negativo.`
                    : `A receita esperada precisa aumentar cerca de ${Math.abs(margem).toFixed(0)}% para a decisão empatar no período.`);
            }
        } else {
            c.push(`A receita só começa depois do período analisado (${v.meses} meses). Amplie o período para avaliar o retorno.`);
        }
        const custoMax = mesesAtivos > 0 ? (es.recM * mesesAtivos - p.invest) / v.meses : null;
        if (custoMax !== null && es.recM > 0) {
            c.push(custoMax > 0
                ? `Com a receita esperada, o custo mensal pode chegar a ${moeda(custoMax)} sem gerar prejuízo no período (hoje: ${moeda(es.custoM)}).`
                : 'Com a receita esperada, não há custo mensal que compense o investimento dentro do período.');
        }
    }
    if (p.invest > 0 && es.payback === null && es.impactoMensal > 0) {
        c.push(`O investimento não é recuperado em ${v.meses} meses. Amplie o período ou reduza o investimento para testar.`);
    }
    if (es.impactoMensal <= 0 && p.receita > 0) {
        c.push('Em regime, a receita esperada não cobre o custo mensal; é preciso aumentar a receita ou reduzir o custo.');
    }
    if (res.pessimista.saldoMin !== null && res.pessimista.saldoMin < 0) {
        c.push(`Para suportar o cenário pessimista, seria necessário reforçar o caixa em pelo menos ${moeda(-res.pessimista.saldoMin)}.`);
    }
    if (!c.length) c.push('Informe valores de investimento, custo e receita para ver as condições de viabilidade.');
    $('condicoes').innerHTML = c.map(t => `<li>${esc(t)}</li>`).join('');
}

/* =========================================================
   MENSAGEM + INÍCIO
========================================================= */

document.querySelectorAll('.tabela-premissas input').forEach(i => { prepararInput(i); i.addEventListener('input', calcular); });
$('baseProj').addEventListener('change', calcular);

montarDecisoes();
montarCampos();
calcular();
carregarReal();

</script>

</body>
</html>
