<?php
// Página genérica de cadastro (clientes, fornecedores, funcionários).
// Variáveis esperadas: $titulo, $singular, $crud (array de configuração).
// Os campos do formulário e do modal são montados pelo js/crud.js.
include __DIR__ . "/topo.php";
?>

        <section class="resumo-grid um">
            <div class="resumo-card total">
                <h3>Total</h3>
                <strong id="totalGeral">0</strong>
                <span><?= h($titulo) ?> cadastrados</span>
            </div>
        </section>

        <section class="card">
            <div class="section-title">
                <h2>Cadastrar <?= h($singular) ?></h2>
                <p>Informe os dados do novo registro.</p>
            </div>

            <form id="formCadastro">
                <div class="form-grid" id="camposCadastro"></div>

                <div class="form-acoes">
                    <button type="reset" class="btn btn-cancelar">Limpar</button>
                    <button type="submit" class="btn btn-primary">Cadastrar <?= h($singular) ?></button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="lista-header">
                <div>
                    <h2><?= h($titulo) ?> Cadastrados</h2>
                    <p>Consulte, edite e remova seus registros.</p>
                </div>
                <button type="button" class="btn btn-outline" id="btnAtualizar">Atualizar</button>
            </div>

            <div class="filtros">
                <div class="filtro">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" placeholder="Digite para buscar...">
                </div>
            </div>

            <div class="tabela-container">
                <table class="tabela">
                    <thead><tr id="cabecalhoTabela"></tr></thead>
                    <tbody id="listaRegistros"></tbody>
                </table>

                <div id="listaVazia" class="lista-vazia" style="display: none;">
                    <div class="icone">+</div>
                    <h3>Nenhum registro encontrado</h3>
                    <p>Cadastre um registro ou altere a busca.</p>
                </div>
            </div>

            <div id="paginacao" class="paginacao"></div>
        </section>
    </main>

    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar <?= h($singular) ?></h2>
                <button type="button" class="btn-fechar" id="btnFecharModal">×</button>
            </div>

            <form id="formEditar">
                <input type="hidden" id="editarId" name="id">
                <div class="form-grid" id="camposEditar"></div>

                <div class="form-acoes">
                    <button type="button" class="btn btn-cancelar" id="btnCancelarEdicao">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script>window.CRUD = <?= json_encode($crud, JSON_UNESCAPED_UNICODE) ?>;</script>
    <script src="js/finza.js"></script>
    <script src="js/crud.js"></script>
</body>
</html>
