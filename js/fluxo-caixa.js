// =====================================================
// FLUXO DE CAIXA - integração com backend/fluxo_caixa.php
// Entradas = receitas recebidas + manuais; saídas = despesas pagas + manuais.
// Só movimentações MANUAL podem ser excluídas aqui.
// =====================================================

const API = "backend/fluxo_caixa.php";
const { el, esc, dinheiro, dataBR } = Finza;

let movimentacoes = [];
let paginaAtual = 1;

const ROTULO_ORIGEM = { RECEITA: "Receita", DESPESA: "Despesa", MANUAL: "Manual" };
const ROTULO_TIPO = { ENTRADA: "Entrada", SAIDA: "Saída" };

async function carregar() {
    try {
        const r = await Finza.get(API, "listar");
        movimentacoes = r.movimentacoes || [];
        atualizarResumo(r);
        renderizar();
    } catch (e) {
        console.error(e);
        Finza.mensagem("Erro ao carregar o fluxo de caixa.", false);
    }
}

function atualizarResumo(r) {
    el("totalEntradas").textContent = dinheiro(r.entradas);
    el("totalSaidas").textContent = dinheiro(r.saidas);
    el("totalSaldo").textContent = dinheiro(r.saldo);
    el("cardSaldo").classList.toggle("negativo", Number(r.saldo) < 0);
}

function filtradas() {
    const busca = el("buscar").value.trim().toLowerCase();
    const tipo = el("filtroTipo").value;
    const origem = el("filtroOrigem").value;
    const data = el("filtroData").value;

    return movimentacoes.filter(m => {
        if (busca && !(m.descricao || "").toLowerCase().includes(busca)) return false;
        if (tipo && m.tipo !== tipo) return false;
        if (origem && m.origem !== origem) return false;
        if (data && m.data !== data) return false;
        return true;
    });
}

function renderizar() {
    const lista = filtradas();
    const p = Finza.paginar(lista, paginaAtual);
    paginaAtual = p.pagina;

    el("listaVazia").style.display = lista.length === 0 ? "block" : "none";

    el("listaMov").innerHTML = p.itens.map(m => {
        const entrada = m.tipo === "ENTRADA";
        return `<tr>
            <td>${dataBR(m.data)}</td>
            <td>${esc(m.descricao)}</td>
            <td><span class="badge origem">${ROTULO_ORIGEM[m.origem] || esc(m.origem)}</span></td>
            <td><span class="badge ${entrada ? "tipo-entrada" : "tipo-saida"}">${ROTULO_TIPO[m.tipo] || esc(m.tipo)}</span></td>
            <td class="${entrada ? "valor-entrada" : "valor-saida"}">${entrada ? "" : "− "}${dinheiro(m.valor)}</td>
            <td class="acoes-celula">
                ${m.origem === "MANUAL"
                    ? `<button class="btn btn-cancelar" data-acao="excluir" data-id="${esc(m.id)}">Excluir</button>`
                    : "—"}
            </td>
        </tr>`;
    }).join("");

    Finza.desenharPaginacao(el("paginacao"), p.pagina, p.totalPaginas);
}

["buscar", "filtroTipo", "filtroOrigem", "filtroData"].forEach(id =>
    el(id).addEventListener("input", () => { paginaAtual = 1; renderizar(); })
);

el("btnAtualizar").addEventListener("click", carregar);

el("paginacao").addEventListener("click", e => {
    const b = e.target.closest("button[data-pagina]");
    if (!b) return;
    paginaAtual = Number(b.dataset.pagina);
    renderizar();
});

el("formMov").addEventListener("submit", async e => {
    e.preventDefault();
    const r = await Finza.enviar(API, "cadastrar", new FormData(el("formMov")));
    if (r && r.sucesso) {
        el("formMov").reset();
        carregar();
    }
});

el("listaMov").addEventListener("click", async e => {
    const botao = e.target.closest("button[data-acao='excluir']");
    if (!botao) return;
    if (!confirm("Excluir esta movimentação?")) return;

    await Finza.enviar(API, "excluir", { id: botao.dataset.id });
    carregar();
});

el("data").value = new Date().toISOString().slice(0, 10);
carregar();
