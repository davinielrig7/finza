// =====================================================
// DESPESAS - integração com backend/despesa.php
// tipo: FIXA|VARIAVEL   status: PENDENTE|PAGO|CANCELADO
// "Atrasada" não existe no banco: é PENDENTE com vencimento passado.
// =====================================================

const API = "backend/despesa.php";
const { el, esc, dinheiro, dataBR } = Finza;

let despesas = [];
let paginaAtual = 1;

const ROTULO_TIPO = { FIXA: "Fixa", VARIAVEL: "Variável" };
const ROTULO_STATUS = { PENDENTE: "Pendente", PAGO: "Paga", ATRASADA: "Atrasada", CANCELADO: "Cancelada" };

function statusExibido(d) {
    return d.status === "PENDENTE" && d.atrasada ? "ATRASADA" : d.status;
}

// ---------- selects ----------

async function carregarOpcoes() {
    try {
        const r = await Finza.get(API, "opcoes");

        const optCategorias = r.categorias.length
            ? Finza.opcoes(r.categorias, "Selecione a categoria")
            : '<option value="">Cadastre uma categoria de despesa primeiro</option>';
        const optFornecedores = Finza.opcoes(r.fornecedores, "Sem fornecedor");

        ["categoria", "editarCategoria"].forEach(id => el(id).innerHTML = optCategorias);
        ["fornecedor", "editarFornecedor"].forEach(id => el(id).innerHTML = optFornecedores);
    } catch (e) {
        console.error(e);
    }
}

// ---------- listagem ----------

async function carregarDespesas() {
    try {
        const r = await Finza.get(API, "listar");
        despesas = r.despesas || [];
        renderizar();
    } catch (e) {
        console.error(e);
        Finza.mensagem("Erro ao carregar as despesas.", false);
    }
}

function filtradas() {
    const busca = el("buscar").value.trim().toLowerCase();
    const tipo = el("filtroTipo").value;
    const status = el("filtroStatus").value;
    const data = el("filtroData").value;

    return despesas.filter(d => {
        if (busca &&
            !(d.descricao || "").toLowerCase().includes(busca) &&
            !(d.fornecedor || "").toLowerCase().includes(busca)) return false;
        if (tipo && d.tipo !== tipo) return false;
        if (status && statusExibido(d) !== status) return false;
        if (data && d.data_vencimento !== data) return false;
        return true;
    });
}

function atualizarResumo() {
    const soma = f => despesas.filter(f).reduce((t, d) => t + Number(d.valor), 0);

    el("totalPago").textContent = dinheiro(soma(d => d.status === "PAGO"));
    el("totalPendente").textContent = dinheiro(soma(d => d.status === "PENDENTE" && !d.atrasada));
    el("totalAtrasado").textContent = dinheiro(soma(d => d.status === "PENDENTE" && d.atrasada));
    el("totalCancelado").textContent = dinheiro(soma(d => d.status === "CANCELADO"));
}

function renderizar() {
    atualizarResumo();

    const lista = filtradas();
    const p = Finza.paginar(lista, paginaAtual);
    paginaAtual = p.pagina;

    el("listaVazia").style.display = lista.length === 0 ? "block" : "none";

    el("listaDespesas").innerHTML = p.itens.map(d => {
        const st = statusExibido(d);
        return `<tr>
            <td>${esc(d.descricao)}</td>
            <td>${esc(d.categoria ?? "—")}</td>
            <td>${esc(d.fornecedor ?? "—")}</td>
            <td>${dinheiro(d.valor)}</td>
            <td>${dataBR(d.data_vencimento)}</td>
            <td>${dataBR(d.pago_em)}</td>
            <td>${ROTULO_TIPO[d.tipo] || esc(d.tipo)}</td>
            <td><span class="badge status-${st.toLowerCase()}">${ROTULO_STATUS[st] || esc(st)}</span></td>
            <td class="acoes-celula">
                ${d.status === "PENDENTE" ? `<button class="btn btn-outline" data-acao="pagar" data-id="${esc(d.id)}">Pagar</button>` : ""}
                <button class="btn btn-outline" data-acao="editar" data-id="${esc(d.id)}">Editar</button>
                <button class="btn btn-cancelar" data-acao="excluir" data-id="${esc(d.id)}">Excluir</button>
            </td>
        </tr>`;
    }).join("");

    Finza.desenharPaginacao(el("paginacao"), p.pagina, p.totalPaginas);
}

// ---------- eventos ----------

["buscar", "filtroTipo", "filtroStatus", "filtroData"].forEach(id =>
    el(id).addEventListener("input", () => { paginaAtual = 1; renderizar(); })
);

el("btnAtualizar").addEventListener("click", carregarDespesas);

el("paginacao").addEventListener("click", e => {
    const b = e.target.closest("button[data-pagina]");
    if (!b) return;
    paginaAtual = Number(b.dataset.pagina);
    renderizar();
});

el("formDespesa").addEventListener("submit", async e => {
    e.preventDefault();
    const r = await Finza.enviar(API, "cadastrar", new FormData(el("formDespesa")));
    if (r && r.sucesso) {
        el("formDespesa").reset();
        carregarDespesas();
    }
});

el("listaDespesas").addEventListener("click", async e => {
    const botao = e.target.closest("button[data-acao]");
    if (!botao) return;

    const { id, acao } = botao.dataset;

    if (acao === "editar") {
        abrirEdicao(id);
        return;
    }

    const textos = {
        pagar: "Marcar esta despesa como paga?",
        excluir: "Excluir esta despesa?"
    };
    if (!confirm(textos[acao])) return;

    await Finza.enviar(API, acao, { id });
    carregarDespesas();
});

// ---------- edição ----------

function abrirEdicao(id) {
    const d = despesas.find(x => x.id === id);
    if (!d) return;

    el("editarId").value = d.id;
    el("editarDescricao").value = d.descricao;
    el("editarCategoria").value = d.categoria_id ?? "";
    el("editarFornecedor").value = d.fornecedor_id ?? "";
    el("editarValor").value = d.valor;
    el("editarVencimento").value = d.data_vencimento;
    el("editarPagamento").value = d.pago_em ?? "";
    el("editarTipo").value = d.tipo;
    el("editarStatus").value = d.status;

    Finza.abrirModal("modalEditar");
}

Finza.ligarModal("modalEditar", "btnFecharModal", "btnCancelarEdicao");

el("formEditar").addEventListener("submit", async e => {
    e.preventDefault();
    const r = await Finza.enviar(API, "editar", new FormData(el("formEditar")));
    if (r && r.sucesso) {
        Finza.fecharModal("modalEditar");
        carregarDespesas();
    }
});

// ---------- início ----------

carregarOpcoes();
carregarDespesas();
