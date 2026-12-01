<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "receita";
$titulo = "Receitas";
include __DIR__ . "/partials/topo.php";
?>

        <section class="resumo-grid">
            <div class="resumo-card recebidas">
                <h3>Total Recebido</h3>
                <strong id="totalRecebido">R$ 0,00</strong>
                <span>Receitas já recebidas</span>
            </div>
            <div class="resumo-card pendentes">
                <h3>Pendente</h3>
                <strong id="totalPendente">R$ 0,00</strong>
                <span>Aguardando recebimento</span>
            </div>
            <div class="resumo-card atrasadas">
                <h3>Atrasado</h3>
                <strong id="totalAtrasado">R$ 0,00</strong>
                <span>Receitas em atraso</span>
            </div>
            <div class="resumo-card canceladas">
                <h3>Cancelado</h3>
                <strong id="totalCancelado">R$ 0,00</strong>
                <span>Receitas canceladas</span>
            </div>
        </section>

        <section class="card">
            <div class="section-title">
                <h2>Cadastrar Receita</h2>
                <p>Informe os dados da nova receita.</p>
            </div>

            <form id="formReceita">
                <div class="form-grid">
                    <div class="campo campo-full">
                        <label for="descricao">Descrição</label>
                        <input type="text" id="descricao" name="descricao" maxlength="255" placeholder="Ex: Venda de produtos" required>
                    </div>
                    <div class="campo">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria_id" required>
                            <option value="">Selecione a categoria</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="cliente">Cliente</label>
                        <select id="cliente" name="cliente_id">
                            <option value="">Sem cliente</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" placeholder="0,00" min="0" step="0.01" required>
                    </div>
                    <div class="campo">
                        <label for="data_vencimento">Data de vencimento</label>
                        <input type="date" id="data_vencimento" name="data_vencimento" required>
                    </div>
                    <div class="campo">
                        <label for="data_recebimento">Data de recebimento</label>
                        <input type="date" id="data_recebimento" name="recebido_em">
                    </div>
                    <div class="campo">
                        <label for="tipo">Tipo de receita</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="FIXA">Fixa</option>
                            <option value="VARIAVEL">Variável</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="">Selecione o status</option>
                            <option value="PENDENTE">Pendente</option>
                            <option value="RECEBIDA">Recebida</option>
                            <option value="CANCELADA">Cancelada</option>
                        </select>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="reset" class="btn btn-cancelar">Limpar</button>
                    <button type="submit" class="btn btn-primary">Cadastrar Receita</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="lista-header">
                <div>
                    <h2>Receitas Cadastradas</h2>
                    <p>Consulte, edite e acompanhe suas receitas.</p>
                </div>
                <button type="button" class="btn btn-outline" id="btnAtualizar">Atualizar</button>
            </div>

            <div class="filtros">
                <div class="filtro">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" placeholder="Descrição ou cliente...">
                </div>
                <div class="filtro">
                    <label for="filtroTipo">Tipo</label>
                    <select id="filtroTipo">
                        <option value="">Todos</option>
                        <option value="FIXA">Fixa</option>
                        <option value="VARIAVEL">Variável</option>
                    </select>
                </div>
                <div class="filtro">
                    <label for="filtroStatus">Status</label>
                    <select id="filtroStatus">
                        <option value="">Todos</option>
                        <option value="PENDENTE">Pendente</option>
                        <option value="RECEBIDA">Recebida</option>
                        <option value="ATRASADA">Atrasada</option>
                        <option value="CANCELADA">Cancelada</option>
                    </select>
                </div>
                <div class="filtro">
                    <label for="filtroData">Data</label>
                    <input type="date" id="filtroData">
                </div>
            </div>

            <div class="tabela-container">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Descrição</th>
                            <th>Categoria</th>
                            <th>Cliente</th>
                            <th>Valor</th>
                            <th>Vencimento</th>
                            <th>Recebimento</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="listaReceitas"></tbody>
                </table>

                <div id="listaVazia" class="lista-vazia" style="display: none;">
                    <div class="icone">+</div>
                    <h3>Nenhuma receita encontrada</h3>
                    <p>Cadastre uma receita ou altere os filtros.</p>
                </div>
            </div>

            <div id="paginacao" class="paginacao"></div>
        </section>
    </main>

    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Receita</h2>
                <button type="button" class="btn-fechar" id="btnFecharModal">×</button>
            </div>

            <form id="formEditar">
                <input type="hidden" id="editarId" name="id">
                <div class="form-grid">
                    <div class="campo campo-full">
                        <label for="editarDescricao">Descrição</label>
                        <input type="text" id="editarDescricao" name="descricao" maxlength="255" required>
                    </div>
                    <div class="campo">
                        <label for="editarCategoria">Categoria</label>
                        <select id="editarCategoria" name="categoria_id" required>
                            <option value="">Selecione a categoria</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="editarCliente">Cliente</label>
                        <select id="editarCliente" name="cliente_id">
                            <option value="">Sem cliente</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="editarValor">Valor</label>
                        <input type="number" id="editarValor" name="valor" min="0" step="0.01" required>
                    </div>
                    <div class="campo">
                        <label for="editarVencimento">Data de vencimento</label>
                        <input type="date" id="editarVencimento" name="data_vencimento" required>
                    </div>
                    <div class="campo">
                        <label for="editarRecebimento">Data de recebimento</label>
                        <input type="date" id="editarRecebimento" name="recebido_em">
                    </div>
                    <div class="campo">
                        <label for="editarTipo">Tipo</label>
                        <select id="editarTipo" name="tipo" required>
                            <option value="FIXA">Fixa</option>
                            <option value="VARIAVEL">Variável</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="editarStatus">Status</label>
                        <select id="editarStatus" name="status" required>
                            <option value="PENDENTE">Pendente</option>
                            <option value="RECEBIDA">Recebida</option>
                            <option value="CANCELADA">Cancelada</option>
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
    <script src="js/receitas.js"></script>
</body>
</html>
