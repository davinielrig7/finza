<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "categoria";
$titulo = "Categorias";
include __DIR__ . "/partials/topo.php";
?>

        <section class="resumo-grid">
            <div class="resumo-card total">
                <h3>Total</h3>
                <strong id="totalGeral">0</strong>
                <span>Categorias cadastradas</span>
            </div>
            <div class="resumo-card entradas">
                <h3>Receitas</h3>
                <strong id="totalReceitas">0</strong>
                <span>Categorias de receita</span>
            </div>
            <div class="resumo-card saidas">
                <h3>Despesas</h3>
                <strong id="totalDespesas">0</strong>
                <span>Categorias de despesa</span>
            </div>
        </section>

        <section class="card">
            <div class="section-title">
                <h2>Cadastrar Categoria</h2>
                <p>Use categorias para organizar suas receitas e despesas.</p>
            </div>

            <form id="formCategoria">
                <div class="form-grid">
                    <div class="campo">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" maxlength="100" placeholder="Ex: Vendas" required>
                    </div>
                    <div class="campo">
                        <label for="tipo">Tipo</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="RECEITA">Receita</option>
                            <option value="DESPESA">Despesa</option>
                        </select>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="reset" class="btn btn-cancelar">Limpar</button>
                    <button type="submit" class="btn btn-primary">Cadastrar Categoria</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="lista-header">
                <div>
                    <h2>Categorias Cadastradas</h2>
                    <p>Consulte, edite e remova suas categorias.</p>
                </div>
                <button type="button" class="btn btn-outline" id="btnAtualizar">Atualizar</button>
            </div>

            <div class="filtros">
                <div class="filtro">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" placeholder="Nome da categoria...">
                </div>
                <div class="filtro">
                    <label for="filtroTipo">Tipo</label>
                    <select id="filtroTipo">
                        <option value="">Todos</option>
                        <option value="RECEITA">Receita</option>
                        <option value="DESPESA">Despesa</option>
                    </select>
                </div>
            </div>

            <div class="tabela-container">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="listaCategorias"></tbody>
                </table>

                <div id="listaVazia" class="lista-vazia" style="display: none;">
                    <div class="icone">+</div>
                    <h3>Nenhuma categoria encontrada</h3>
                    <p>Cadastre uma categoria ou altere os filtros.</p>
                </div>
            </div>

            <div id="paginacao" class="paginacao"></div>
        </section>
    </main>

    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Categoria</h2>
                <button type="button" class="btn-fechar" id="btnFecharModal">×</button>
            </div>

            <form id="formEditar">
                <input type="hidden" id="editarId" name="id">
                <div class="form-grid">
                    <div class="campo">
                        <label for="editarNome">Nome</label>
                        <input type="text" id="editarNome" name="nome" maxlength="100" required>
                    </div>
                    <div class="campo">
                        <label for="editarTipo">Tipo</label>
                        <select id="editarTipo" name="tipo" required>
                            <option value="RECEITA">Receita</option>
                            <option value="DESPESA">Despesa</option>
                        </select>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="button" class="btn btn-cancelar" id="btnCancelarEdicao">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/finza.js"></script>
    <script src="js/categorias.js"></script>
</body>
</html>
