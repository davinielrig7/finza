// =====================================================
// CRUD GENÉRICO - clientes, fornecedores e funcionários
// Configuração vem de window.CRUD (montada em partials/crud-pagina.php):
//   api, chave, singular,
//   campos:  [{ name, label, type, max, required, full, step, placeholder, mascara? ("documento" | "telefone") }]
//   colunas: [{ campo, rotulo, tipo? ("moeda") }]
// =====================================================

const C = window.CRUD;
const { el, esc, dinheiro } = Finza;

let registros = [];
let paginaAtual = 1;

// ---------- formulário e modal ----------

function htmlCampo(c, prefixo) {
    const id = prefixo + c.name;
    const comum = `id="${id}" name="${c.name}"` +
        (c.max ? ` maxlength="${c.max}"` : "") +
        (c.required ? " required" : "") +
        (c.placeholder ? ` placeholder="${esc(c.placeholder)}"` : "");
    const extra = c.type === "number" ? ` min="0" step="${c.step || "0.01"}"` :
        c.type === "email" ? ` pattern="[^\\s@]+@[^\\s@]+\\.[A-Za-z]{2,}" title="Informe um e-mail completo, ex.: nome@gmail.com"` : "";

    return `<div class="campo${c.full ? " campo-full" : ""}">
        <label for="${id}">${esc(c.label)}</label>
        <input type="${c.type || "text"}" ${comum}${extra}>
    </div>`;
}

el("camposCadastro").innerHTML = C.campos.map(c => htmlCampo(c, "novo_")).join("");
el("camposEditar").innerHTML = C.campos.map(c => htmlCampo(c, "editar_")).join("");
// máscaras (CPF/CNPJ, telefone) nos campos do cadastro e da edição
C.campos.filter(c => c.mascara).forEach(c => {
    ["novo_", "editar_"].forEach(p => Finza.ligarMascara(el(p + c.name), c.mascara));
});

// valida antes de enviar; devolve true se estiver tudo certo
function validar(form) {
    for (const c of C.campos) {
        const valor = form.elements[c.name].value.trim();
        if (valor === "") continue;

        if (c.type === "email" && !Finza.emailValido(valor)) {
            Finza.mensagem("Informe um e-mail completo, ex.: nome@gmail.com.", false);
            return false;
        }
        if (c.mascara === "documento" && !Finza.documentoValido(valor)) {
            Finza.mensagem("Informe um CPF (11 dígitos) ou CNPJ (14 dígitos) completo.", false);
            return false;
        }
        if (c.mascara === "telefone" && !Finza.telefoneValido(valor)) {
            Finza.mensagem("Informe o telefone completo, com DDD.", false);
            return false;
        }
    }
    return true;
}

el("cabecalhoTabela").innerHTML =
    C.colunas.map(c => `<th>${esc(c.rotulo)}</th>`).join("") + "<th>Ações</th>";

// ---------- listagem ----------

async function carregar() {
    try {
        const r = await Finza.get(C.api, "listar");
        registros = r[C.chave] || [];
        renderizar();
    } catch (e) {
        console.error(e);
        Finza.mensagem("Erro ao carregar os dados.", false);
    }
}

function valorCelula(reg, col) {
    const v = reg[col.campo];
    if (col.tipo === "moeda") return v === null || v === "" || v === undefined ? "—" : dinheiro(v);
    return v === null || v === "" || v === undefined ? "—" : esc(v);
}

function filtrados() {
    const busca = el("buscar").value.trim().toLowerCase();
    if (!busca) return registros;
    return registros.filter(r =>
        C.campos.some(c => String(r[c.name] ?? "").toLowerCase().includes(busca))
    );
}

function renderizar() {
    el("totalGeral").textContent = registros.length;

    const lista = filtrados();
    const p = Finza.paginar(lista, paginaAtual);
    paginaAtual = p.pagina;

    el("listaVazia").style.display = lista.length === 0 ? "block" : "none";

    el("listaRegistros").innerHTML = p.itens.map(r => `<tr>
        ${C.colunas.map(c => `<td>${valorCelula(r, c)}</td>`).join("")}
        <td class="acoes-celula">
            <button class="btn btn-outline" data-acao="editar" data-id="${esc(r.id)}">Editar</button>
            <button class="btn btn-cancelar" data-acao="excluir" data-id="${esc(r.id)}">Excluir</button>
        </td>
    </tr>`).join("");

    Finza.desenharPaginacao(el("paginacao"), p.pagina, p.totalPaginas);
}

// ---------- eventos ----------

el("buscar").addEventListener("input", () => { paginaAtual = 1; renderizar(); });
el("btnAtualizar").addEventListener("click", carregar);

el("paginacao").addEventListener("click", e => {
    const b = e.target.closest("button[data-pagina]");
    if (!b) return;
    paginaAtual = Number(b.dataset.pagina);
    renderizar();
});

el("formCadastro").addEventListener("submit", async e => {
    e.preventDefault();
    if (!validar(el("formCadastro"))) return;

    // os inputs do cadastro têm id "novo_*", mas o name é o do campo
    const r = await Finza.enviar(C.api, "cadastrar", new FormData(el("formCadastro")));
    if (r && r.sucesso) {
        el("formCadastro").reset();
        carregar();
    }
});

el("listaRegistros").addEventListener("click", async e => {
    const botao = e.target.closest("button[data-acao]");
    if (!botao) return;

    const { id, acao } = botao.dataset;

    if (acao === "editar") {
        const reg = registros.find(x => x.id === id);
        if (!reg) return;
        el("editarId").value = reg.id;
        C.campos.forEach(c => {
            const input = el("editar_" + c.name);
            const valor = reg[c.name] ?? "";
            input.value = c.mascara ? Finza.MASCARAS[c.mascara].formatar(valor) : valor;
        });
        Finza.abrirModal("modalEditar");
        return;
    }

    if (!confirm("Excluir este registro?")) return;
    await Finza.enviar(C.api, "excluir", { id });
    carregar();
});

Finza.ligarModal("modalEditar", "btnFecharModal", "btnCancelarEdicao");

el("formEditar").addEventListener("submit", async e => {
    e.preventDefault();
    if (!validar(el("formEditar"))) return;
    const r = await Finza.enviar(C.api, "editar", new FormData(el("formEditar")));
    if (r && r.sucesso) {
        Finza.fecharModal("modalEditar");
        carregar();
    }
});

carregar();
