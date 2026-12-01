// =====================================================
// CATEGORIAS - integração com backend/categoria.php
// Esse backend usa o parâmetro "operacao" (criar|editar|excluir|listar).
// =====================================================

const API = "backend/categoria.php";
const { el, esc } = Finza;

let categorias = [];
let paginaAtual = 1;

const ROTULO_TIPO = { RECEITA: "Receita", DESPESA: "Despesa" };

// o backend lê "operacao"; Finza.enviar mostra a mensagem e devolve a resposta
function operar(operacao, campos) {
    const dados = campos instanceof FormData ? campos : new FormData();
    if (!(campos instanceof FormData)) {
        Object.entries(campos || {}).forEach(([k, v]) => dados.append(k, v ?? ""));
    }
    dados.set("operacao", operacao);
    return Finza.enviar(API, operacao, dados);
}

async function carregar() {
    try {
        const dados = new FormData();
        dados.append("operacao", "listar");
        const r = await Finza.requisitar(API, { method: "POST", body: dados });
        categorias = r.categorias || [];
        renderizar();
    } catch (e) {
        console.error(e);
        Finza.mensagem("Erro ao carregar as categorias.", false);
    }
}

function filtradas() {
    const busca = el("buscar").value.trim().toLowerCase();
    const tipo = el("filtroTipo").value;

    return categorias.filter(c => {
        if (busca && !(c.nome || "").toLowerCase().includes(busca)) return false;
        if (tipo && c.tipo !== tipo) return false;
        return true;
    });
}

function renderizar() {
    el("totalGeral").textContent = categorias.length;
    el("totalReceitas").textContent = categorias.filter(c => c.tipo === "RECEITA").length;
    el("totalDespesas").textContent = categorias.filter(c => c.tipo === "DESPESA").length;

    const lista = filtradas();
    const p = Finza.paginar(lista, paginaAtual);
    paginaAtual = p.pagina;

    el("listaVazia").style.display = lista.length === 0 ? "block" : "none";

    el("listaCategorias").innerHTML = p.itens.map(c => {
        const receita = c.tipo === "RECEITA";
        return `<tr>
            <td>${esc(c.nome)}</td>
            <td><span class="badge ${receita ? "tipo-entrada" : "tipo-saida"}">${ROTULO_TIPO[c.tipo] || esc(c.tipo)}</span></td>
            <td class="acoes-celula">
                <button class="btn btn-outline" data-acao="editar" data-id="${esc(c.id)}">Editar</button>
                <button class="btn btn-cancelar" data-acao="excluir" data-id="${esc(c.id)}">Excluir</button>
            </td>
        </tr>`;
    }).join("");

    Finza.desenharPaginacao(el("paginacao"), p.pagina, p.totalPaginas);
}

["buscar", "filtroTipo"].forEach(id =>
    el(id).addEventListener("input", () => { paginaAtual = 1; renderizar(); })
);

el("btnAtualizar").addEventListener("click", carregar);

el("paginacao").addEventListener("click", e => {
    const b = e.target.closest("button[data-pagina]");
    if (!b) return;
    paginaAtual = Number(b.dataset.pagina);
    renderizar();
});

el("formCategoria").addEventListener("submit", async e => {
    e.preventDefault();
    const r = await operar("criar", new FormData(el("formCategoria")));
    if (r && r.sucesso) {
        el("formCategoria").reset();
        carregar();
    }
});

el("listaCategorias").addEventListener("click", async e => {
    const botao = e.target.closest("button[data-acao]");
    if (!botao) return;

    const { id, acao } = botao.dataset;

    if (acao === "editar") {
        const c = categorias.find(x => x.id === id);
        if (!c) return;
        el("editarId").value = c.id;
        el("editarNome").value = c.nome;
        el("editarTipo").value = c.tipo;
        Finza.abrirModal("modalEditar");
        return;
    }

    if (!confirm("Excluir esta categoria?")) return;
    await operar("excluir", { id });
    carregar();
});

Finza.ligarModal("modalEditar", "btnFecharModal", "btnCancelarEdicao");

el("formEditar").addEventListener("submit", async e => {
    e.preventDefault();
    const r = await operar("editar", new FormData(el("formEditar")));
    if (r && r.sucesso) {
        Finza.fecharModal("modalEditar");
        carregar();
    }
});

carregar();
