// =====================================================
// RECEITAS - integração com backend/receita.php
// Colunas do banco: categoria_id, cliente_id, recebido_em,
// tipo (FIXA|VARIAVEL), status (PENDENTE|RECEBIDA|CANCELADA)
// "Atrasada" não existe no banco: é PENDENTE com vencimento passado.
// =====================================================

const API = "backend/receita.php";
const POR_PAGINA = 10;

const el = id => document.getElementById(id);

let receitas = [];
let paginaAtual = 1;

const ROTULO_TIPO = { FIXA: "Fixa", VARIAVEL: "Variável" };

// ---------- utilidades ----------

function esc(v) {
    return String(v ?? "").replace(/[&<>"']/g, c => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    }[c]));
}

function dinheiro(v) {
    return Number(v).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function dataBR(iso) {
    if (!iso) return "—";
    const [a, m, d] = iso.split("-");
    return d + "/" + m + "/" + a;
}

let timerMensagem;
function mostrarMensagem(texto, sucesso = true) {
    const box = el("mensagem");
    box.textContent = texto;
    box.style.display = "block";
    box.style.color = sucesso ? "" : "#ff4148";
    clearTimeout(timerMensagem);
    timerMensagem = setTimeout(() => { box.textContent = ""; }, 4000);
}

async function requisitar(url, opcoes) {
    const resposta = await fetch(url, opcoes);
    if (resposta.status === 401) {
        window.location.href = "login-usuario.php";
        throw new Error("Sessão expirada.");
    }
    return resposta.json();
}

function post(acao, campos) {
    const dados = new FormData();
    dados.append("acao", acao);
    Object.entries(campos).forEach(([k, v]) => dados.append(k, v ?? ""));
    return requisitar(API, { method: "POST", body: dados });
}

// status exibido: PENDENTE vencida vira "atrasada"
function statusExibido(r) {
    if (r.status === "PENDENTE" && r.atrasada) return "ATRASADA";
    return r.status;
}

const ROTULO_STATUS = {
    PENDENTE: "Pendente", RECEBIDA: "Recebida",
    ATRASADA: "Atrasada", CANCELADA: "Cancelada"
};

// ---------- selects (categorias RECEITA e clientes do banco) ----------

async function carregarOpcoes() {
    try {
        const r = await requisitar(API + "?acao=opcoes");

        const optCategorias = r.categorias.length
            ? '<option value="">Selecione a categoria</option>' +
              r.categorias.map(c => `<option value="${esc(c.id)}">${esc(c.nome)}</option>`).join("")
            : '<option value="">Cadastre uma categoria de receita primeiro</option>';

        const optClientes = '<option value="">Sem cliente</option>' +
            r.clientes.map(c => `<option value="${esc(c.id)}">${esc(c.nome)}</option>`).join("");

        ["categoria", "editarCategoria"].forEach(id => el(id).innerHTML = optCategorias);
        ["cliente", "editarCliente"].forEach(id => el(id).innerHTML = optClientes);
    } catch (e) {
        console.error(e);
    }
}

// ---------- listagem ----------

async function carregarReceitas() {
    try {
        const r = await requisitar(API + "?acao=listar");
        receitas = r.receitas || [];
        renderizar();
    } catch (e) {
        console.error(e);
        mostrarMensagem("Erro ao carregar as receitas.", false);
    }
}

function filtradas() {
    const busca = el("buscar").value.trim().toLowerCase();
    const tipo = el("filtroTipo").value;
    const status = el("filtroStatus").value;
    const data = el("filtroData").value;

    return receitas.filter(r => {
        if (busca &&
            !(r.descricao || "").toLowerCase().includes(busca) &&
            !(r.cliente || "").toLowerCase().includes(busca)) return false;
        if (tipo && r.tipo !== tipo) return false;
        if (status && statusExibido(r) !== status) return false;
        if (data && r.data_vencimento !== data) return false;
        return true;
    });
}

function atualizarResumo() {
    const soma = filtro => receitas.filter(filtro).reduce((t, r) => t + Number(r.valor), 0);

    el("totalRecebido").textContent = dinheiro(soma(r => r.status === "RECEBIDA"));
    el("totalPendente").textContent = dinheiro(soma(r => r.status === "PENDENTE" && !r.atrasada));
    el("totalAtrasado").textContent = dinheiro(soma(r => r.status === "PENDENTE" && r.atrasada));
    el("totalCancelado").textContent = dinheiro(soma(r => r.status === "CANCELADA"));
}

function renderizar() {
    atualizarResumo();

    const lista = filtradas();
    const totalPaginas = Math.max(1, Math.ceil(lista.length / POR_PAGINA));
    if (paginaAtual > totalPaginas) paginaAtual = totalPaginas;

    const pagina = lista.slice((paginaAtual - 1) * POR_PAGINA, paginaAtual * POR_PAGINA);

    el("listaVazia").style.display = lista.length === 0 ? "block" : "none";

    el("listaReceitas").innerHTML = pagina.map(r => {
        const st = statusExibido(r);
        return `<tr>
            <td>${esc(r.descricao)}</td>
            <td>${esc(r.categoria ?? "—")}</td>
            <td>${esc(r.cliente ?? "—")}</td>
            <td>${dinheiro(r.valor)}</td>
            <td>${dataBR(r.data_vencimento)}</td>
            <td>${dataBR(r.recebido_em)}</td>
            <td>${ROTULO_TIPO[r.tipo] || esc(r.tipo)}</td>
            <td><span class="badge status-${st.toLowerCase()}">${ROTULO_STATUS[st] || esc(st)}</span></td>
            <td>
                ${r.status === "PENDENTE" ? `<button class="btn btn-outline" data-acao="receber" data-id="${esc(r.id)}">Receber</button>` : ""}
                <button class="btn btn-outline" data-acao="editar" data-id="${esc(r.id)}">Editar</button>
                <button class="btn btn-cancelar" data-acao="excluir" data-id="${esc(r.id)}">Excluir</button>
            </td>
        </tr>`;
    }).join("");

    // paginação
    const pag = el("paginacao");
    pag.innerHTML = totalPaginas <= 1 ? "" :
        Array.from({ length: totalPaginas }, (_, i) =>
            `<button type="button" class="${i + 1 === paginaAtual ? "active" : ""}" data-pagina="${i + 1}">${i + 1}</button>`
        ).join("");
}

// ---------- eventos ----------

["buscar", "filtroTipo", "filtroStatus", "filtroData"].forEach(id =>
    el(id).addEventListener("input", () => { paginaAtual = 1; renderizar(); })
);

el("btnAtualizar").addEventListener("click", carregarReceitas);

el("paginacao").addEventListener("click", e => {
    const b = e.target.closest("button[data-pagina]");
    if (!b) return;
    paginaAtual = Number(b.dataset.pagina);
    renderizar();
});

el("formReceita").addEventListener("submit", async e => {
    e.preventDefault();

    const dados = new FormData(el("formReceita"));
    dados.append("acao", "cadastrar");

    try {
        const r = await requisitar(API, { method: "POST", body: dados });
        mostrarMensagem(r.mensagem, r.sucesso);
        if (r.sucesso) {
            el("formReceita").reset();
            carregarReceitas();
        }
    } catch (erro) {
        console.error(erro);
        mostrarMensagem("Erro ao comunicar com o servidor.", false);
    }
});

el("listaReceitas").addEventListener("click", async e => {
    const botao = e.target.closest("button[data-acao]");
    if (!botao) return;

    const id = botao.dataset.id;
    const acao = botao.dataset.acao;

    if (acao === "editar") {
        abrirEdicao(id);
        return;
    }

    const textos = {
        receber: "Marcar esta receita como recebida?",
        excluir: "Excluir esta receita?"
    };
    if (!confirm(textos[acao])) return;

    try {
        const r = await post(acao, { id });
        mostrarMensagem(r.mensagem, r.sucesso);
        carregarReceitas();
    } catch (erro) {
        console.error(erro);
        mostrarMensagem("Erro ao comunicar com o servidor.", false);
    }
});

// ---------- edição ----------

function abrirEdicao(id) {
    const r = receitas.find(x => x.id === id);
    if (!r) return;

    el("editarId").value = r.id;
    el("editarDescricao").value = r.descricao;
    el("editarCategoria").value = r.categoria_id ?? "";
    el("editarCliente").value = r.cliente_id ?? "";
    el("editarValor").value = r.valor;
    el("editarVencimento").value = r.data_vencimento;
    el("editarRecebimento").value = r.recebido_em ?? "";
    el("editarTipo").value = r.tipo;
    el("editarStatus").value = r.status;

    el("modalEditar").classList.add("active");
}

function fecharModal() {
    el("modalEditar").classList.remove("active");
}

el("btnFecharModal").addEventListener("click", fecharModal);
el("btnCancelarEdicao").addEventListener("click", fecharModal);
el("modalEditar").addEventListener("click", e => {
    if (e.target === el("modalEditar")) fecharModal();
});

el("formEditar").addEventListener("submit", async e => {
    e.preventDefault();

    const dados = new FormData(el("formEditar"));
    dados.append("acao", "editar");

    try {
        const r = await requisitar(API, { method: "POST", body: dados });
        mostrarMensagem(r.mensagem, r.sucesso);
        if (r.sucesso) {
            fecharModal();
            carregarReceitas();
        }
    } catch (erro) {
        console.error(erro);
        mostrarMensagem("Erro ao comunicar com o servidor.", false);
    }
});

// ---------- início ----------

carregarOpcoes();
carregarReceitas();
