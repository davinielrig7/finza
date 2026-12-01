// =====================================================
// FINZA - utilidades compartilhadas por todas as telas
// Uso: <script src="js/finza.js"></script> antes do JS da página.
// =====================================================

const Finza = (() => {

    const el = id => document.getElementById(id);

    function esc(v) {
        return String(v ?? "").replace(/[&<>"']/g, c => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
        }[c]));
    }

    function dinheiro(v) {
        return Number(v || 0).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
    }

    function dataBR(iso) {
        if (!iso) return "—";
        const [a, m, d] = String(iso).split("-");
        return d + "/" + m + "/" + a;
    }

    // ---------- mensagem no topo da página ----------
    let timerMensagem;
    function mensagem(texto, sucesso = true) {
        const box = el("mensagem");
        if (!box) return;
        box.textContent = texto;
        box.style.display = "block";
        box.style.color = sucesso ? "" : "#ff4148";
        clearTimeout(timerMensagem);
        timerMensagem = setTimeout(() => { box.textContent = ""; }, 4000);
    }

    // ---------- requisições ----------
    async function requisitar(url, opcoes) {
        const resposta = await fetch(url, opcoes);
        if (resposta.status === 401) {
            window.location.href = "login-usuario.php";
            throw new Error("Sessão expirada.");
        }
        return resposta.json();
    }

    function get(api, acao) {
        return requisitar(api + "?acao=" + encodeURIComponent(acao));
    }

    // campos: objeto simples ou FormData
    function post(api, acao, campos = {}) {
        const dados = campos instanceof FormData ? campos : new FormData();
        if (!(campos instanceof FormData)) {
            Object.entries(campos).forEach(([k, v]) => dados.append(k, v ?? ""));
        }
        dados.set("acao", acao);
        return requisitar(api, { method: "POST", body: dados });
    }

    // envia e já mostra a mensagem do servidor; devolve a resposta (ou null em erro de rede)
    async function enviar(api, acao, campos) {
        try {
            const r = await post(api, acao, campos);
            mensagem(r.mensagem, r.sucesso);
            return r;
        } catch (e) {
            console.error(e);
            mensagem("Erro ao comunicar com o servidor.", false);
            return null;
        }
    }

    // ---------- paginação ----------
    function paginar(lista, pagina, porPagina = 10) {
        const totalPaginas = Math.max(1, Math.ceil(lista.length / porPagina));
        const atual = Math.min(Math.max(1, pagina), totalPaginas);
        return {
            itens: lista.slice((atual - 1) * porPagina, atual * porPagina),
            pagina: atual,
            totalPaginas
        };
    }

    function desenharPaginacao(container, pagina, totalPaginas) {
        container.innerHTML = totalPaginas <= 1 ? "" :
            Array.from({ length: totalPaginas }, (_, i) =>
                `<button type="button" class="${i + 1 === pagina ? "active" : ""}" data-pagina="${i + 1}">${i + 1}</button>`
            ).join("");
    }

    // ---------- modal ----------
    function abrirModal(id) { el(id).classList.add("active"); }
    function fecharModal(id) { el(id).classList.remove("active"); }

    // liga botões de fechar e clique no fundo
    function ligarModal(id, ...idsBotoesFechar) {
        const modal = el(id);
        idsBotoesFechar.forEach(b => el(b) && el(b).addEventListener("click", () => fecharModal(id)));
        modal.addEventListener("click", e => { if (e.target === modal) fecharModal(id); });
    }

    function opcoes(lista, vazio) {
        return `<option value="">${esc(vazio)}</option>` +
            lista.map(i => `<option value="${esc(i.id)}">${esc(i.nome)}</option>`).join("");
    }

    // ---------- máscaras e validações de campos ----------
    const digitos = v => String(v ?? "").replace(/\D/g, "");

    // CPF até 11 dígitos (000.000.000-00); acima disso vira CNPJ (00.000.000/0000-00)
    function formatarDocumento(v) {
        const d = digitos(v).slice(0, 14);
        if (d.length <= 11) {
            return d
                .replace(/^(\d{3})(\d)/, "$1.$2")
                .replace(/^(\d{3})\.(\d{3})(\d)/, "$1.$2.$3")
                .replace(/\.(\d{3})(\d)/, ".$1-$2");
        }
        return d
            .replace(/^(\d{2})(\d)/, "$1.$2")
            .replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3")
            .replace(/\.(\d{3})(\d)/, ".$1/$2")
            .replace(/(\d{4})(\d)/, "$1-$2");
    }

    // (00) 0000-0000 ou (00) 00000-0000
    function formatarTelefone(v) {
        const d = digitos(v).slice(0, 11);
        if (d.length <= 2) return d ? "(" + d : "";
        if (d.length <= 6) return d.replace(/^(\d{2})(\d+)/, "($1) $2");
        if (d.length <= 10) return d.replace(/^(\d{2})(\d{4})(\d+)/, "($1) $2-$3");
        return d.replace(/^(\d{2})(\d{5})(\d+)/, "($1) $2-$3");
    }

    const MASCARAS = {
        documento: { formatar: formatarDocumento, max: 18, modo: "numeric" },
        telefone:  { formatar: formatarTelefone,  max: 15, modo: "tel" }
    };

    // aplica a máscara enquanto a pessoa digita/cola
    function ligarMascara(input, tipo) {
        const m = MASCARAS[tipo];
        if (!m) return;
        input.maxLength = m.max;
        input.inputMode = m.modo;
        input.addEventListener("input", () => { input.value = m.formatar(input.value); });
        input.value = m.formatar(input.value);
    }

    const emailValido = v => /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(String(v).trim());
    const documentoValido = v => [11, 14].includes(digitos(v).length);
    const telefoneValido = v => [10, 11].includes(digitos(v).length);

    return { el, esc, dinheiro, dataBR, mensagem, requisitar, get, post, enviar,
             paginar, desenharPaginacao, abrirModal, fecharModal, ligarModal, opcoes,
             MASCARAS, formatarDocumento, formatarTelefone, ligarMascara,
             emailValido, documentoValido, telefoneValido };
})();
